# Menu panel: back to plain scrolling (Dec 17)

Undone from the previous zip, in both layouts:

- The sticky header on the content column, the sticky logo and the sticky mobile
  header row.
- The background that was added to those pieces while the panel was scrolled.
- The panel scroll handler and the class it put on the body.
- The fade and the class that hid the menu button.

The panel scrolls as one column again: the search field, the logo, the links and
the CTA all move together.

## Measured (panel open, panel scrolled 0 -> 140)

1440x600, home: field y 30 -> -110, logo 30 -> -110, first link 145 -> 5.
1440x600, inner: field 30 -> -110, logo 30 -> -110, first link 150 -> 10.
390x600, home and inner: the mobile header row 20 -> -120.

Nothing is pinned, nothing fades, and the body keeps only its normal classes
(scroll lock and menu open).

## Not touched

Page scroll lock, the 26px X centred on the field, the open and close timing, and
the bar button being always visible.

## One thing that does not match his description

The X is not part of the panel: it is the menu button in the page's top bar, which
is fixed, so it stays at its bar position (y 28 on home, 69 on inner at 1440, 20
and 89 at 390) while the panel scrolls under it. Measured: opacity 1 and
visibility visible at both scroll positions. So the field and the logo go up with
the scroll, but the X does not. Making the X go up with the panel means either
moving the X inside the panel or moving it up by the panel's scroll amount - both
are a change of their own, so nothing was done about it here.
