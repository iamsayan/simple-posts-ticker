# FAQ

> [!TIP]
> **In short:** short answers to common questions. If something does not work,
> see [Troubleshooting](troubleshooting.md).

<details>
<summary>How do I put the ticker in my header, footer or sidebar?</summary>

Add a **Shortcode** block with `[spt-posts-ticker]` under **Appearance →
Editor** or **Appearance → Widgets**. See
[Quick start](../getting-started/quick-start.md#add-it-to-every-page).

</details>

<details>
<summary>Can I use more than one ticker on a page?</summary>

Yes. Each shortcode is a separate ticker and can have its own attributes.

</details>

<details>
<summary>Does it work with custom post types?</summary>

Yes, with every public post type. Choose it under **Post type**, or use the
`post_type` attribute.

</details>

<details>
<summary>Can I show text that is not a post?</summary>

Yes. Write it under **Tickers** in the admin menu. See
[Your own messages](../using-the-ticker/own-messages.md).

</details>

<details>
<summary>Does the ticker slow down my site?</summary>

It adds one small script and one small stylesheet, only on pages that show a
ticker. It does not use jQuery.

</details>

<details>
<summary>Can search engines read the titles?</summary>

Yes. The titles and links are normal text in the page.

</details>

<details>
<summary>Can I translate the label with WPML?</summary>

Yes. The label, separator and "no posts" message are registered as admin texts
for WPML String Translation.

</details>

<details>
<summary>Does it work on multisite?</summary>

Yes. Each site has its own settings and Tickers.

</details>

---

**Related:** [Troubleshooting](troubleshooting.md) ·
[Shortcode](../using-the-ticker/shortcode.md)
