# Fix: the panel's close X did not respond to a click (Dec 17)

## Cause

The page's top bar sits at z-index 10000, above the panel at 9990, and it spans
the full width of the top 85px. The panel's new close button was underneath that
strip, so a real click in that area landed on the bar instead of the button. The
button was drawn correctly, which is why it looked fine but did nothing. My
earlier check clicked the element directly from a script, which skips hit
testing, so it passed while a real click failed.

## Fix (both layouts)

- While the panel is open the panel is raised above the bar:
  `body.tcmg-menu-open .tcmg-mobile-menu{z-index:10001}`.
- And the bar stops taking clicks while the panel is open, since everything in it
  is hidden anyway: `pointer-events:none` on the bar (`.Nav_nav__o8sSc` on home,
  `.header` on inner pages).

Nothing else changed.

## Verified with real mouse clicks and touch taps

- Element under the X's centre is the close button itself
  (`BUTTON.tcmg-panel-close`), not the bar.
- 1440x900, 1440x600, 390x600 and 390x900, home and inner: open from the bar, real
  click on the panel X closes the panel, the scroll lock comes off, and the bar's
  button returns to opacity 1 and visible.
- Open, close, open again, close again: both closes work.
- Touch tap on the panel X also closes it.
- Clicking the panel's background still closes it as before.

The X still scrolls up with the panel content, so after scrolling it is off
screen and there is nothing to click, which is the behaviour he asked for.
