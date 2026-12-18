# Side menu: the page behind it no longer scrolls (Dec 17)

The long page kept scrolling while the menu was open, so the menu looked like it
was sitting inside the page instead of on top of it, and closing it dropped you
somewhere else in the page.

## What changed

Two files, both layouts (home uses layouts/public-home-reference.blade.php,
inner pages use layouts/public.blade.php):

1. CSS: `body.tcmg-scroll-lock{overflow:hidden!important;overscroll-behavior:none}`,
   plus `padding-inline-end:var(--tcmg-sbw)` so the 15px scrollbar disappearing
   does not shift the page sideways. The panel keeps its own `overflow:auto` and
   gets `overscroll-behavior:contain` so a scroll at its end cannot pass to the page.
2. JS: opening the menu remembers the scroll position and adds the lock class;
   closing it removes the lock and puts the page back at that exact position
   (scroll behaviour forced to auto for that one jump so it does not animate).
   A scroll listener puts the page back if anything else moves it while the menu
   is open, and a touchmove guard only lets a gesture pan when the panel itself
   has something to scroll.

## Home page bar while the menu is open

`body.tcmg-menu-open .Nav_nav__o8sSc` was `position:relative`, so the bar went up
with the page and the close X left the screen. It is `position:fixed` now, with
the blur and shadow switched off so it does not smear the menu behind it. The
close X is visible at every scroll position.

## Measured (Chrome, page scrolled to 700px, menu open)

Home 1440x900 / home 390x900 / about-us 1440x900 / about-us 390x900:
scroll stayed 700 and the footer's distance from the top of the window did not
move by a single pixel through: mouse wheel, wheel at the screen corner, PageDown
and Space and ArrowDown, a scripted scroll, and a touch swipe. Closing put the
page back at 700.

At 390x600 the panel content is taller than the screen: wheel and touch scrolled
the panel itself to its end (161px on home, 179px on about-us) and the page behind
stayed at 700.
