# Menu button: hides on the way down, comes back on the way up (Dec 17)

## What their site does

Measured on tcmglaw.com at 1440: the bar is `position:fixed` at top 0 and never
moves - transform none, top 0 at scroll 0, 100, 400, 800, 1200 and on the way
back. The only thing that changes is its class: transparent at the top,
`Nav_scrolled__3_vrA` above 40px. The menu button sits at top 28 the whole time
and never hides or returns. So their site has no hide-on-scroll at all, on the
bar or on the button.

His build already had the button pinned to the top with the bar (home bar is
fixed, inner pages' bar is sticky and sticks at 0 once scrolled), so what was
missing was only the hide and the return.

## What I added (both layouts)

- The button fades out and lifts 18px when the page scrolls down past 80px, and
  comes back on any upward scroll of more than 4px. At 80px or less from the top
  it is always shown.
- It is never hidden while the menu is open: the open handler's own guard clears
  it, so the close X is always there.
- Transition .25s on opacity, transform and visibility; while hidden it is
  `visibility:hidden` and `pointer-events:none`, so it cannot be clicked or
  tabbed to.
- Only the button moves. The rest of the bar, the 26px X, the menu, the scroll
  lock and the search field are untouched.

## Measured (button's own computed style)

- Home 1440 and 390, inner 1440 and 390, all four: at scroll 0 visible; after
  scrolling down to 200 / 450 / 700 hidden (opacity 0, visibility hidden,
  pointer-events none, body has `tcmg-xhidden`); after scrolling back up to 500
  and 250 visible again; a real mouse-wheel up shows it, a real wheel down hides
  it again.
- Opening the menu at the top: `tcmg-xhidden` is not present, the X is visible and
  the lock class is on; closing returns the page to 0 with nothing left over.
