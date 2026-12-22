# Styling

> [!TIP]
> **In short:** set colors, sizes and borders on the **Label** and **Style**
> tabs. For anything else, add **Custom CSS** on the **Advanced** tab.

## Without code

The **Preview** updates as you change a setting. Your theme can still change
the font and other details, so check your site too.

- An empty color uses the color of your theme. Linked titles are dark gray
  (`#333333`) unless you choose a **Text color**.
- An empty **Border color** uses the **Background color** of the label.
- Sizes such as `0 10px` mean: first top and bottom, then left and right.

## Custom CSS

Enter only the rules, without a `<style>` tag. The CSS loads on pages that show
a ticker. The preview does not use it.

```css
/* Underline titles only under the mouse. */
.spt-container .spt-item .spt-link { text-decoration: none; }
.spt-container .spt-item .spt-link:hover { text-decoration: underline; }

/* A line between titles. */
.spt-item + .spt-item { border-left: 1px solid #cccccc; }
```

## Classes

| Class | Element |
| --- | --- |
| `.spt-container` | The whole ticker. Also has `.spt-label-left` or `.spt-label-right`. |
| `.spt-label` | The label. |
| `.spt-marquee` | The moving area. `css_class` adds classes here. |
| `.spt-item` | One title with its info. |
| `.spt-link` | The link. `link_class` adds classes here. |
| `.spt-title` | The title text. |
| `.spt-separator` | The separator. |
| `.spt-postinfo` | The post info. |

## CSS variables

The chosen look is stored in variables on `.spt-container`. Change them with
`!important`, because they are set on the element itself:

```css
.spt-container { --spt-label-bg: #a4343a !important; }
```

`--spt-border`, `--spt-radius`, `--spt-label-size`, `--spt-label-margin`,
`--spt-label-padding`, `--spt-label-color`, `--spt-label-bg`, `--spt-size`,
`--spt-margin`, `--spt-padding`, `--spt-color`, `--spt-link-color`,
`--spt-bg`, `--spt-item-padding` and `--spt-info-color`.

---

**Related:** [Movement and speed](movement.md) ·
[Settings reference](../settings/reference.md#style-tab)
