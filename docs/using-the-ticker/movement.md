# Movement and speed

> [!TIP]
> **In short:** the **Motion** tab sets the direction and speed. Continuous
> flow with **Start in view** looks best on most sites.

## Direction

**Right to left** is the usual direction for languages written from left to
right: visitors read the start of a title first. The default is **Left to
right**.

## Continuous flow

- **Off** (default): all titles pass, the ticker is empty for a moment, and
  they start again.
- **On**: the titles repeat without a gap. The plugin adds as many copies as
  the width needs. **Copies** sets the fewest.

Screen readers and the Tab key skip the copies.

## Speed

Use one of these:

- **Duration** is the time a title needs to cross the ticker, in milliseconds.
  A higher number is slower. Wide screens move faster, because the distance is
  longer. With continuous flow the titles move up to twice as fast.
- **Fixed speed** is in pixels per second and is the same on every screen. Try
  `50` to `80`. It replaces **Duration**; `0` turns it off.

**Delay before start** is the wait before the first movement.

## Pausing

- **Pause on hover** stops the ticker while the mouse is over it. It is off by
  default. Turn it on to make titles easier to click.
- The ticker always stops while someone moves through the titles with the
  keyboard, and brings the chosen title into view.
- Some visitors turn off animations in their system settings. For them the
  ticker does not move; they can scroll it by hand.

---

**Related:** [Styling](styling.md) ·
[Settings reference](../settings/reference.md#motion-tab)
