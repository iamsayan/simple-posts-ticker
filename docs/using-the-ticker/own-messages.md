# Your own messages

> [!TIP]
> **In short:** write messages under **Tickers** in the admin menu to show
> announcements that are not posts. Each can link to any address.

## Write a message

1. Go to **Tickers → Add New**.
2. Enter the message as the title.
3. To link it, enter an address under **Custom URL**. Leave it empty for a
   message without a link.
4. Click **Publish**.

The message has no page of its own. It appears only in tickers.

## Show the messages

For every ticker: open the **Content** tab under **Settings → Simple Posts
Ticker**, set **Post type** to **Tickers (your own messages)** and save.

For one ticker, use an attribute:

```text
[spt-posts-ticker post_type="spt_ticker" label_text="Notice"]
```

To mix messages with posts:

```text
[spt-posts-ticker post_type="post,spt_ticker"]
```

## Plan or end a message

- To publish later, set a date in the **Publish** box. The message appears then.
- To take it down, change it to a draft or move it to the trash.

---

**Related:** [Shortcode](shortcode.md) · [Choose the posts](choose-posts.md)
