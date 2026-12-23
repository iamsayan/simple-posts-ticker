/**
 * Settings screen: tabs, conditional fields, live preview and saving.
 * jQuery is used only for WordPress's color picker.
 */
( function ( $ ) {
	'use strict';

	const { ajaxUrl, action, nonce, editor, text } = window.sptAdmin;
	const form = document.getElementById( 'spt-form' );
	const stage = document.getElementById( 'spt-preview-stage' );
	const preview = stage.closest( '.spt-preview' );
	const saveBar = form.querySelector( '.spt-savebar' );
	const saveButton = document.getElementById( 'spt-save' );
	const status = form.querySelector( '.spt-savebar__status' );
	const tabs = [ ...document.querySelectorAll( '.spt-tab' ) ];
	const storageKey = 'spt_active_tab';
	// Addresses used before 2.0.
	const oldTabs = { post: 'content', configure: 'motion', styles: 'style', others: 'advanced' };

	let codeMirror = null;
	let dirty = false;
	let saving = false;

	/* Tabs. */

	function openTab( name, focus = false ) {
		const tab = tabs.find( ( item ) => item.dataset.tab === ( oldTabs[ name ] || name ) ) || tabs[ 0 ];
		const key = tab.dataset.tab;
		const panel = document.getElementById( `spt-panel-${ key }` );

		tabs.forEach( ( item ) => {
			const active = item === tab;
			item.setAttribute( 'aria-selected', String( active ) );
			item.tabIndex = active ? 0 : -1;
			document.getElementById( item.getAttribute( 'aria-controls' ) ).hidden = ! active;
		} );

		const hasSettings = form.contains( panel );
		saveBar.hidden = ! hasSettings;
		preview.hidden = ! hasSettings || key === 'advanced';

		if ( focus ) {
			tab.focus();
		}
		if ( codeMirror && key === 'advanced' ) {
			codeMirror.refresh();
		}
		try {
			window.localStorage.setItem( storageKey, key );
		} catch ( e ) {} // Storage can be blocked; the tab still opens.
		window.history.replaceState( null, '', `#${ key }` );
	}

	function storedTab() {
		try {
			return window.localStorage.getItem( storageKey );
		} catch ( e ) {
			return null;
		}
	}

	tabs.forEach( ( tab, index ) => {
		tab.addEventListener( 'click', ( event ) => {
			event.preventDefault();
			openTab( tab.dataset.tab );
		} );
		tab.addEventListener( 'keydown', ( event ) => {
			const step = { ArrowRight: 1, ArrowLeft: -1 }[ event.key ];
			if ( step ) {
				event.preventDefault();
				const direction = document.documentElement.dir === 'rtl' ? -step : step;
				openTab( tabs[ ( index + direction + tabs.length ) % tabs.length ].dataset.tab, true );
			}
		} );
	} );
	window.addEventListener( 'hashchange', () => {
		const name = window.location.hash.slice( 1 );
		// Other addresses are not tabs, such as WordPress's "Skip to main content".
		if ( oldTabs[ name ] || tabs.some( ( tab ) => tab.dataset.tab === name ) ) {
			openTab( name );
		}
	} );

	/* Fields that depend on another field. */

	function valueOf( field ) {
		return field.type === 'checkbox' && ! field.checked ? '' : field.value;
	}

	function updateConditions() {
		form.querySelectorAll( '[data-show-if]' ).forEach( ( row ) => {
			const field = document.getElementById( row.dataset.showIf );
			row.hidden = ! row.dataset.showValues.split( ',' ).includes( valueOf( field ) );
		} );
		form.querySelectorAll( '.spt-section' ).forEach( ( section ) => {
			section.hidden = ! section.querySelector( '.spt-field:not([hidden])' );
		} );
	}

	/* Preview. */

	let previewTimer = 0;
	let previewRequest = null;

	async function loadPreview() {
		if ( previewRequest ) {
			previewRequest.abort();
		}
		const request = new AbortController();
		previewRequest = request;

		const data = new FormData( form );
		data.set( 'action', action );
		data.set( 'nonce', nonce );
		stage.setAttribute( 'aria-busy', 'true' );

		try {
			const response = await fetch( ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin', signal: request.signal } );
			const result = await response.json();
			if ( ! result.success ) {
				throw new Error( 'Preview refused' );
			}
			stage.innerHTML = result.data;
			window.simplePostsTicker.init( stage );
		} catch ( error ) {
			if ( error.name === 'AbortError' ) {
				return;
			}
			stage.textContent = text.preview;
		}
		stage.removeAttribute( 'aria-busy' );
	}

	function schedulePreview() {
		clearTimeout( previewTimer );
		previewTimer = setTimeout( loadPreview, 400 );
	}

	// A click in the preview must not leave the screen.
	stage.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( 'a' ) ) {
			event.preventDefault();
		}
	} );
	document.getElementById( 'spt-replay' ).addEventListener( 'click', loadPreview );

	/* Saving. */

	function setStatus( message, state = '' ) {
		status.textContent = message;
		status.dataset.state = state;
	}

	function onChange() {
		dirty = true;
		if ( ! saving ) {
			setStatus( text.unsaved, 'unsaved' );
		}
		updateConditions();
		schedulePreview();
	}

	/**
	 * Show what was really saved: the server replaces values that are not valid.
	 *
	 * @param {string}   html Settings screen after saving.
	 * @param {FormData} sent Submitted values; a field changed since then is left alone.
	 * @return {boolean} Whether a value was replaced.
	 */
	function showSaved( html, sent ) {
		const page = new DOMParser().parseFromString( html, 'text/html' );
		let replaced = false;

		form.querySelectorAll( '.spt-field input:not([type="hidden"]):not([type="checkbox"]):not([type="button"])' ).forEach( ( field ) => {
			const fresh = field.id && page.getElementById( field.id );
			if ( ! fresh || field.value !== sent.get( field.name ) || field.value === fresh.value ) {
				return;
			}
			// Cleared fields get their default and lose outer spaces; no need to report that.
			replaced = replaced || ( field.value.trim() !== '' && field.value.trim() !== fresh.value );
			field.value = fresh.value;
			if ( field.classList.contains( 'spt-color' ) ) {
				field.classList.remove( 'iris-error' );
				field.closest( '.wp-picker-container' ).querySelector( '.wp-color-result' ).style.backgroundColor = fresh.value;
			}
		} );

		return replaced;
	}

	async function save() {
		if ( saving ) {
			return;
		}
		saving = true;
		dirty = false; // A change made while saving sets it again.
		saveButton.disabled = true;
		setStatus( text.saving );

		try {
			// Not form.action: the form has a field with that name.
			const sent = new FormData( form );
			const response = await fetch( form.getAttribute( 'action' ), { method: 'POST', body: sent, credentials: 'same-origin' } );
			// options.php redirects back with this argument only after it saved.
			if ( ! response.ok || ! new URL( response.url ).searchParams.has( 'settings-updated' ) ) {
				throw new Error( 'Not saved' );
			}
			const replaced = showSaved( await response.text(), sent );
			if ( dirty ) {
				setStatus( text.unsaved, 'unsaved' );
			} else {
				setStatus( replaced ? text.fixed : text.saved, 'saved' );
			}
		} catch ( error ) {
			dirty = true;
			setStatus( text.failed, 'error' );
		}
		saving = false;
		saveButton.disabled = false;
	}

	form.addEventListener( 'input', onChange );
	form.addEventListener( 'submit', ( event ) => {
		event.preventDefault();
		save();
	} );
	window.addEventListener( 'beforeunload', ( event ) => {
		if ( dirty ) {
			event.preventDefault();
			event.returnValue = ''; // Older browsers.
		}
	} );

	const isMac = /Mac|iPhone|iPad/.test( window.navigator.platform );
	const hint = form.querySelector( '.spt-savebar__hint' );
	if ( isMac ) {
		hint.textContent = hint.textContent.replace( 'Ctrl+S', '⌘S' );
	}
	hint.hidden = false;
	document.addEventListener( 'keydown', ( event ) => {
		if ( ( isMac ? event.metaKey : event.ctrlKey ) && ! event.shiftKey && ! event.altKey && event.key.toLowerCase() === 's' ) {
			event.preventDefault();
			if ( ! saveBar.hidden ) {
				form.requestSubmit();
			}
		}
	} );

	/* Color pickers and the CSS editor. */

	$( '.spt-color' ).wpColorPicker( {
		// The picker writes the value after this event.
		change: () => setTimeout( onChange ),
		clear: () => setTimeout( onChange ),
	} );

	if ( editor && window.wp.codeEditor ) {
		codeMirror = window.wp.codeEditor.initialize( 'spt-custom-css', editor ).codemirror;
		codeMirror.on( 'change', () => {
			codeMirror.save();
			onChange();
		} );
	}

	/* Shortcode and Tools tabs. */

	document.querySelectorAll( '.spt-copy' ).forEach( ( button ) => {
		const label = button.textContent;
		button.addEventListener( 'click', async () => {
			const code = button.parentElement.querySelector( 'code' );
			try {
				await window.navigator.clipboard.writeText( code.textContent );
				button.textContent = text.copied;
				setTimeout( () => ( button.textContent = label ), 1500 );
			} catch ( e ) {
				// No clipboard access (a site without HTTPS): select the text instead.
				window.getSelection().selectAllChildren( code );
			}
		} );
	} );

	document.querySelectorAll( 'form[data-confirm]' ).forEach( ( item ) => {
		item.addEventListener( 'submit', ( event ) => {
			// eslint-disable-next-line no-alert
			if ( ! window.confirm( item.dataset.confirm ) ) {
				event.preventDefault();
			}
		} );
	} );

	// The donation link follows the amount. Browsers may restore an earlier choice.
	const amount = document.getElementById( 'spt-coffee-amount' );
	const coffee = document.querySelector( '.spt-coffee__button' );
	const updateCoffee = () => {
		coffee.href = coffee.dataset.link + amount.value;
	};
	amount.addEventListener( 'change', updateCoffee );
	updateCoffee();

	// The sidebar is sticky. When it is taller than the window, let it scroll
	// until its end is in view, and keep it there.
	const sidebar = document.querySelector( '.spt-sidebar' );
	const placeSidebar = () => {
		const top = Math.min( 138, window.innerHeight - sidebar.offsetHeight );
		sidebar.style.setProperty( '--spt-sidebar-top', top + 'px' );
	};
	new ResizeObserver( placeSidebar ).observe( sidebar );
	window.addEventListener( 'resize', placeSidebar );

	updateConditions();
	openTab( window.location.hash.slice( 1 ) || storedTab() );
} )( window.jQuery );
