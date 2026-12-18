# Menu panel: the X and the search field stay at the top, the X hides on panel scroll (Dec 17)

## What the panel did before

The panel's whole content scrolled, header included. Measured at 1440x600: the
search field sat at y 30 and was at y -110 after scrolling the panel 140. Same on
the inner pages and in the mobile menu, where the logo row went from 20 to -120.

## What changed (both layouts)

- The panel's own header is pinned inside the panel: the content column's header
  (which holds the search field), the logo, and the mobile header row are
  `position:sticky;top:0`, so the links scroll underneath them.
- While the panel is scrolled, those pinned pieces get the panel's own background
  (#0d152c) so nothing shows through them. The logo and the mobile row keep their
  natural offset with `margin-top:-30px;padding-top:30px` (and -20/20 for the
  mobile row), so their position on screen does not change at all.
- At rest nothing is added: the background is only applied once the panel has
  scrolled, so the section looks exactly as before.
- The menu button (the X) hides when the panel is scrolled down more than 4px past
  the top and comes back when it is scrolled up more than 4px, or when the panel
  is back at the top. It is driven by the panel's own scroll, not the page's. On
  open and on close it is reset to visible.
- The page-level hide/return that the previous zip put on the bar button is gone;
  the button is always visible in the bar again.

## Measured (panel open)

1440x600, home and inner: at scrollTop 0 the field is at y 30 and the logo at y 30;
at scrollTop 140 the field is still at 30 and the logo still draws at 30 while the
first link moves from 145 to 5; the X is hidden (opacity 0, visibility hidden).
Scrolling back to 40 brings the X back; at 0 everything is back to its rest state.

390x600, home and inner: the mobile header stays at y 20 while the links scroll
under it; the X hides on the way down and returns on the way up.

1440x900 and 390x900, where the panel has nothing to scroll: scrollTop stays 0,
the header does not move, no background is applied and the X never hides.

Unchanged: the X is still 26x26 and centred on the field (50.5 against 50 on home,
53 against 53 on inner), the open/close timing, and the page scroll lock (re-checked
at 1440x900, 390x900 and 390x600 on both layouts).
