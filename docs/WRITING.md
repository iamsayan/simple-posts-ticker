# Writing guide for the Simple Posts Ticker docs

Read this before you write or edit a page in `docs/`. The docs are plain GitHub
Markdown; there is no build step.

## Accuracy

1. **Every statement comes from the code.** Types, defaults and attribute names
   are in `inc/Settings/Schema.php`. Labels and help texts are in
   `inc/Admin/Layout.php`. The markup is in `inc/Frontend/Renderer.php` and the
   movement in `assets/js/ticker.js`. If you cannot confirm something, leave it out.
2. **Use the exact labels of the screen**, in **bold**: "Open the **Motion**
   tab and turn on **Pause on hover**."
3. Never write secrets, real e-mail addresses or customer data.

## Style

- Write for a site owner who may be new to WordPress. Only `developers/` may be
  technical.
- Start each page with an "In short" box:

  ```md
  > [!TIP]
  > **In short:** what this does for you, in one to three sentences.
  ```

- Tasks first, details later. Say where to click.
- Short sentences, US English, second person, present tense. No "simply",
  "just" or "easily". Attribute names keep their spelling (`label_colour`).
- One `#` heading per page, in sentence case.
- Use `> [!CAUTION]` before anything that deletes data.
- FAQ answers go in `<details><summary>…</summary>` blocks, with a blank line
  after the summary.
- Links are relative and end in `.md`. End each page with `---` and a
  **Related:** line.

## Add a page

Link it from `docs/README.md` and add it to `docs/_sidebar.md` (links there
start with `/`). Then run `python3 .github/scripts/check-docs-links.py`.

## Docs website

`docs/index.html` shows the same files as a website with
[Docsify](https://docsify.js.org/). To publish it, turn on GitHub Pages for the
`/docs` folder. Preview it with:

```bash
python3 -m http.server 8300 --directory docs
```
