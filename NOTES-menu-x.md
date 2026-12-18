# Menu close X: 32px and centred on the search field, both layouts (Dec 17)

The home page's X was drawn from 20x2px bars (about 20px painted) and sat above
the middle of the menu's search field. The inner pages' X painted 32x32 but sat
about 9.5px above its field's centre.

## What changed (layouts/public-home-reference.blade.php and layouts/public.blade.php)

- Bars 45x2.5 in both layouts, same radius, same +-45deg rotation, so both paint
  32x32 the same way.
- Vertical position: the X is drawn around the button's centre, and the button
  sits above the field's centre. A small script measures the field's centre minus
  the button's centre when the menu opens (and again on resize while it is open)
  and passes the difference as `--tcmg-xdy`, used in the bar transform. No
  hard-coded offsets, so it stays centred if the bar height or field height
  changes.
- Where a menu has no search field (the 390 mobile menus), the offset is 0 and the
  X stays on its button.

## Measured (menu open, page scrolled to 700, from the rendered pixels)

- Home 1440: X 32x32, centre y 50.5. Field border box rows 29 to 71, centre 50.
- Inner 1440: X 32x32, centre y 53.5. Field border box rows 29 to 77, centre 53.
- Home 390: X 32x32, centre 34.5 (no field in that menu).
- Inner 390: X 32x32, centre 37.5 (no field in that menu).

## Not touched

Scroll lock, open/close timing, panel scroll and the bar's own behaviour are
unchanged; re-checked at 1440x900, 390x900 and 390x600 on both layouts (page
stays at 700 through wheel, keyboard, scripted scroll and touch; closing returns
to 700).
