# Menu panel: the close X lives inside the panel and scrolls with it (Dec 17)

## What changed (both layouts)

- A close button was added as the first child of the panel, positioned absolutely
  inside the panel's scrolling content. It is drawn with the same two 36x2px bars
  at +-45 degrees and the same 2px radius as the bar's X, so it paints the same
  26x26.
- When the panel opens, the button is placed at exactly the bar X's box (same x,
  same y, same width and height) and given the same vertical nudge that centres
  the bar X on the search field. Because it sits inside the scrolling content, it
  then travels up with the field, the logo and the links.
- The bar's menu button is hidden while the panel is open, so there is only one X
  on screen and nothing floats over the scrolling links.
- The panel's X closes the panel the same way the bar's button did, and the bar's
  button still opens it. The old hidden `.tcmg-mobile-close` element is suppressed
  so it cannot show a second X at small widths.

## Measured (panel open)

Panel X against the bar X at scroll 0:
- home 1440x900 and 1440x600: both at x 100, y 28, 30x30, centre 43.
- home 390x600: both at x 18, y 20, 30x30, centre 35.
- inner 1440x900 and 1440x600: both at x 22, y 69, 26x26, centre 82.
- inner 390x600: both at x 22, y 89, 26x26, centre 102.
The bar button reads opacity 0 and visibility hidden in all six, so only the panel
X is visible.

Scrolling the panel 140:
- home 1440x600: the panel X goes from y 28 to -112, the field from 30 to -110.
- home 390x600: the panel X goes from 20 to -120.
- inner 1440x600: from 69 to -71; inner 390x600: from 89 to -51.
- 1440x900, where the panel cannot scroll: the X stays at 28 (home) and 69 (inner).

Closing with the panel X: menu closes, the scroll lock comes off, the bar button
returns to opacity 1 and visible. Opening again from the bar works.

Unchanged: page scroll lock, the 26px size and the centring on the field, and the
open and close timing.
