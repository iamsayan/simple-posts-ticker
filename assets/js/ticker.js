/**
 * Simple Posts Ticker: scrolls the strip. No libraries.
 *
 * Every .spt-marquee on the page gets its own Ticker, set up from its data
 * attributes. For tickers added to the page later, call
 * window.simplePostsTicker.init( element ).
 */
( function () {
	'use strict';

	const MAX_COPIES = 200;
	const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	const tickers = new WeakMap();

	class Ticker {
		constructor( root ) {
			const data = root.dataset;

			this.root = root;
			this.track = root.querySelector( '.spt-track' );
			this.group = root.querySelector( '.spt-group' );
			this.toLeft = data.direction === 'left';
			this.continuous = data.duplicated === 'true';
			this.minCopies = Number( data.loop ) || 1;
			this.duration = Number( data.duration ) || 5000;
			this.speed = Number( data.speed ) || 0;
			this.delay = Number( data.delaybeforestart ) || 0;
			this.startVisible = data.startvisible === 'true';
			this.pausedBy = new Set();
			this.animation = null;
			this.width = 0;
			this.box = 0;

			if ( data.pauseonhover === 'true' ) {
				root.addEventListener( 'mouseenter', () => this.pause( 'hover' ) );
				root.addEventListener( 'mouseleave', () => this.resume( 'hover' ) );
			}
			root.addEventListener( 'focusin', ( event ) => this.onFocus( event.target ) );
			root.addEventListener( 'focusout', () => this.resume( 'focus' ) );
			// The browser scrolls a focused link into view; the strip moves instead.
			root.addEventListener( 'scroll', () => {
				if ( this.animation ) {
					root.scrollLeft = 0;
				}
			} );
			reducedMotion.addEventListener( 'change', () => this.layout( true ) );

			// Also runs once at the start, and when a hidden ticker is shown.
			this.observer = new ResizeObserver( () => this.layout() );
			this.observer.observe( root );
			this.observer.observe( this.group );
		}

		/** Measure and (re)start, unless nothing changed. */
		layout( force = false ) {
			const style = getComputedStyle( this.root );
			const box = this.root.clientWidth - parseFloat( style.paddingLeft ) - parseFloat( style.paddingRight );
			const width = this.group.getBoundingClientRect().width;

			if ( ! force && Math.abs( box - this.box ) < 1 && Math.abs( width - this.width ) < 1 ) {
				return;
			}

			const first = ! this.width;
			const progress = this.animation && this.looping ? this.animation.effect.getComputedTiming().progress : 0;

			this.box = box;
			this.width = width;
			this.stop();

			if ( box <= 0 || width <= 0 ) {
				this.width = 0;
				return;
			}
			if ( reducedMotion.matches ) {
				return;
			}

			const copies = this.continuous
				? Math.min( MAX_COPIES, Math.max( this.minCopies, Math.ceil( box / width ) ) + 1 )
				: 1;
			this.addCopies( copies - 1 );
			this.total = width * copies;

			if ( first ) {
				this.playIntro();
			} else {
				this.playLoop();
				this.animation.currentTime = ( progress || 0 ) * this.animation.effect.getTiming().duration;
			}
		}

		/** Pixels per millisecond. */
		velocity() {
			if ( this.speed ) {
				return this.speed / 1000;
			}
			if ( ! this.continuous ) {
				return this.box / this.duration;
			}
			// How "duration" has always worked for a continuous ticker.
			const content = this.width * ( 1 + this.minCopies );
			return ( 2 * content * this.box ) / ( ( content + this.box ) * this.duration );
		}

		/** The first pass can start in view, or from the edge into the loop. */
		playIntro() {
			const end = this.toLeft ? -this.width : this.box;

			if ( this.continuous && this.startVisible ) {
				this.playLoop( this.delay );
			} else if ( this.continuous ) {
				this.play( this.toLeft ? this.box : -this.total, this.toLeft ? 0 : -this.width, 1, this.delay );
			} else if ( this.startVisible ) {
				this.play( 0, end, 1, this.delay );
			} else {
				this.playLoop( this.delay );
			}
		}

		playLoop( delay = 0 ) {
			const start = this.continuous ? 0 : this.box;

			this.play( this.toLeft ? start : -this.width, this.toLeft ? -this.width : start, Infinity, delay );
		}

		play( from, to, iterations, delay ) {
			this.cancel();
			this.from = from;
			this.to = to;
			this.looping = iterations === Infinity;
			this.animation = this.track.animate(
				[ { transform: `translateX(${ from }px)` }, { transform: `translateX(${ to }px)` } ],
				{ duration: Math.max( 1, Math.abs( to - from ) / this.velocity() ), iterations, delay, fill: 'both' }
			);
			if ( ! this.looping ) {
				this.animation.onfinish = () => this.playLoop();
			}
			if ( this.pausedBy.size ) {
				this.animation.pause();
			}
		}

		pause( reason ) {
			this.pausedBy.add( reason );
			if ( this.animation ) {
				this.animation.pause();
			}
		}

		resume( reason ) {
			this.pausedBy.delete( reason );
			if ( this.animation && ! this.pausedBy.size ) {
				this.animation.play();
			}
		}

		/** Keyboard focus: stop, and bring the link into view. */
		onFocus( link ) {
			if ( ! this.animation || ! link.matches( ':focus-visible' ) ) {
				return;
			}
			this.pause( 'focus' );
			this.root.scrollLeft = 0;

			const linkBox = link.getBoundingClientRect();
			const rootBox = this.root.getBoundingClientRect();
			if ( linkBox.left >= rootBox.left && linkBox.right <= rootBox.right ) {
				return;
			}
			if ( ! this.looping ) {
				this.playLoop();
			}
			const target = this.group.getBoundingClientRect().left - link.closest( '.spt-item' ).getBoundingClientRect().left;
			const timing = this.animation.effect.getTiming();
			const progress = ( target - this.from ) / ( this.to - this.from );
			this.animation.currentTime = timing.delay + Math.min( 0.999, Math.max( 0, progress ) ) * timing.duration;
		}

		/** Copies fill the strip; screen readers and the Tab key skip them. */
		addCopies( count ) {
			for ( let i = 0; i < count; i++ ) {
				const copy = this.group.cloneNode( true );
				copy.setAttribute( 'aria-hidden', 'true' );
				copy.querySelectorAll( '[id]' ).forEach( ( el ) => el.removeAttribute( 'id' ) );
				copy.querySelectorAll( 'a, button' ).forEach( ( el ) => el.setAttribute( 'tabindex', '-1' ) );
				this.track.appendChild( copy );
			}
		}

		cancel() {
			if ( this.animation ) {
				this.animation.onfinish = null;
				this.animation.cancel();
				this.animation = null;
			}
		}

		stop() {
			this.cancel();
			while ( this.group.nextSibling ) {
				this.group.nextSibling.remove();
			}
		}
	}

	function init( scope = document ) {
		scope.querySelectorAll( '.spt-container .spt-marquee' ).forEach( ( root ) => {
			if ( ! tickers.has( root ) && root.querySelector( '.spt-group' ) ) {
				tickers.set( root, new Ticker( root ) );
			}
		} );
	}

	window.simplePostsTicker = { init };

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', () => init() );
	} else {
		init();
	}
} )();
