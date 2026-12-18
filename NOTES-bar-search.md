# Inline search in the top bar (Dec 17)

Files changed: `resources/views/layouts/public.blade.php` and
`resources/views/layouts/public-home-reference.blade.php`. The bar's structure,
spacing, logo, icons and links are untouched, and the scroll behaviour from the
previous drop still works.

## What the original site does (measured on tcmglaw.com)

1440:
- The magnifier is a 30x30 button in the side group.
- Clicking it swaps the links block for a search block: links 633x24 at x=482
  become the field 560x41 at x=518, y=22. The logo and the side group do not move.
- Field: 560x41, background transparent, no border, radius 10px, padding 7px 20px,
  font 18px, text #fff, placeholder #9ca3af, text right-aligned, 20x20 magnifier
  inside at the right.
- The magnifier button itself becomes the close X, in the same 30x30 box.
- No opening animation: 50ms after the click the field is already full width at
  full opacity. (The 0.2s transition on the input is for its own styles.)
- It does not autofocus: the active element stays the magnifier button.
- Close: the X, or a click outside. Escape does nothing.
- Submit: nothing happens. There is no search route - /search?search=, ?q=,
  ?query=, /search-result?q=, /search/x and /ar/search?q= all return 404, and
  /?s=x returns the homepage unchanged.

390:
- Bar 70px, logo 130 wide, magnifier 30x30 at x=60, hamburger at x=18.
- The magnifier opens the slide-in side panel, and the field lives inside it:
  315x41 at x=38, y=170, same 18px, radius 10px and placeholder, with a 1px light
  border around it.

## What is here

- Same values as above: 560x41 field, 18px, #fff text, #9ca3af placeholder,
  radius 10, padding 7px 20px, magnifier inside at the right, X in the
  magnifier's box.
- Desktop: the links step aside, فروعنا and the rest of the bar stay where they are.
- 390: the magnifier opens the menu panel and the field sits at the top of it,
  focused.
- Close: the X, or a click outside. Escape does nothing, same as theirs.
- Enter is inert, because there is nothing on the original to copy: it has no
  results route. Say the word and I will build a real search page instead.

## Revision: border, pinned X and فروعنا, bigger X

- The field now has a 1px border in rgba(255,255,255,.45) with the same 10px
  radius. Their desktop field has no border; this one is his ask.
- The hidden links are no longer removed from the flow: they only go invisible
  (visibility:hidden), so the block keeps its width. The field is absolutely
  positioned inside that block and its width is computed at open time as the
  distance from the block's start edge to the magnifier's start edge, minus a
  12px gap. Nothing else in the row can move.
- Measured at 1440, home: X at x=437 closed and x=437 open, فروعنا at x=373 in
  both. Inner pages: X at x=377 in both, فروعنا at x=315 in both.
- The X is now 26x26 instead of 24x24 (the magnifier it replaces is 24x24), so it
  grows 2px in the same 30x30 (home) / 26x26 (inner) button box.

## Nav side group type (فروعنا, the | separator, EN)

Measured on the original at 1440: all three are 16px, weight 400, #fff. فروعنا is
40px wide, the separator is the character "|" 4px wide, EN is 22px wide.

- EN was 13px / 700 here, and #dfe6ef on both bars; it is now 16px / 400 / #fff,
  measured 21.9px wide.
- The inner pages drew the separator as a 1px line at 28% white; it is now the
  same "|" character at 16px / #fff, measured 3.6px wide.
- The nav row's colour was #dfe6ef; it is #fff like theirs, which is what made
  those three read lighter and smaller than the original.
- The search geometry still holds: the magnifier and فروعنا do not move between
  the closed and open states (they sit a few px further along now only because EN
  got wider, the same amount in both states).

## One text row, equal gaps around the divider

The home bar's فروعنا used to sit at the end of the links block, so the distance to
the divider was the gap between two flex blocks (45.2px) while the divider to EN
was the side group's own gap (18px). فروعنا and the magnifier now sit in the same
group as the divider and EN, which is how the original site is built.

Measured at 1440, before and after:
- فروعنا to the divider: 45.2px -> 18px. Divider to EN: 18px -> 18px.
- فروعنا's box: 30px tall starting at y=27.5, so its text sat 3px above the other
  two; it is now 24px tall starting at y=30.5, the same box and baseline as the
  divider and EN.
- فروعنا now lands at x=348.1, which is where the original has it (x=348).
- Same at 1000px wide: 18px and 18px.
- Inner pages were already equal (39.6px and 39.7px) and all on one baseline; they
  are unchanged.

The magnifier moved into that group too, so it stays exactly where it was
(x=406) and the search field still opens without moving it or فروعنا.

## Taller field and X

Both raised by the same 6px, on both bars:
- The search field: 41px tall -> 47px (padding 7px -> 10px so the text stays centred).
- The close X: rendered 26x26 -> 32x32. The icon is scaled inside its existing button
  box, so the box, its position and every neighbouring item stay exactly where they
  were.
- One line: the field's centre and the X's centre both sit at y=42.5 on the home bar
  (85px tall) and at y=82 on inner pages, so the two are on the same horizontal line.
- Nothing else moved: فروعنا still at x=348.1 with 18px either side of the divider on
  the home bar, and the inner bar's row is unchanged.

## Search geometry at every width

The inline field only exists above 1240px; below that the links are hidden and the
search used to open the side panel, whose field was 41px and had no X beside it.
That is the state in the screenshot he sent.

Now the search opens inside the bar at every width below 1241 too: one row of
[field][X] with the same 47px field and 32px X, centred in the bar, and the bar's
other items step out of the way while it is open. The X sits in the same flex row
as the field, so their centres cannot drift apart.

Swept widths, open state, home bar (field height / X size / field centre y / X
centre y / difference):
1440 47/32/42.5/42.5/0 - 1366 47/32/42.5/42.5/0 - 1300 47/32/42.5/42.5/0 -
1280 47/32/42.5/42.5/0 - 1241 47/32/42.5/42.5/0 - 1240 47/32/42.5/42.5/0 -
1200 47/32/42.5/42.5/0 - 1140 47/32/42.5/42.5/0 - 1100 47/32/42.5/42.5/0 -
1051 47/32/42.5/42.5/0 - 1050 47/32/42.5/42.5/0 - 900 47/32/42.5/42.5/0 -
768 47/32/35/35/0 - 600 47/32/35/35/0 - 390 47/32/35/35/0.
Inner page at 390: field and X both centred at y=102, difference 0.

## Nothing from the bar inside the open field

While the search is open below 1241px, every direct child of the bar is hidden and
only the search row is shown, so the row is exactly [field][X]. That catches the EN
toggle and the logo, which sit directly in the bar rather than inside the actions
group and were still rendering inside the field at 390 and 600.

Checked at 390, 600 and 768 on the home bar and on an inner page: the field is 47px
and the X is 32px with their centres on the same y (35 / 35 at 390, 77 / 77 at 600,
76 / 76 at 768 on the inner bar), and a DOM sweep found nothing but the field and
its icon rendering inside the field's box.

## The menu's close X

The X he has been pointing at is the menu's own close button, not a search X: on
inner pages the hamburger turns into an X made of two bars while the drawer is open.

- Before: two 20px bars, so the X drew at about 15x14 inside a 26px box.
- Now: two 45px bars, 2.5px thick, so the X draws at 32x32 - the same size as the
  search X.
- Its centre: the bars are centred in the 26px button, which is centred in the bar,
  and the search field is centred in the bar too. Measured with the menu and the
  field both open at 1280: X box centre y=82, X drawn pixels y=66..97 (centre 81.5),
  field centre y=82.
- The menu and the search still open independently, as before.

## Side menu open/close speed

Measured on tcmglaw.com/about-us at 1440 by sampling the panel's transform every
60ms: the panel is fixed, 1430 wide, closed at translateX(1430px) and open at
translateX(0), taking about 540ms. Sampled progress 0.15 / 0.35 / 0.48 / 0.64 /
0.78 / 0.87 / 0.95 / 0.99 at 60..480ms, which is cubic-bezier(.4,0,.2,1) to within
about 1%. Only transform animates; visibility flips at the end. No stagger on the
links (their 0.1s transition is hover only), and closing takes the same time with
the same curve.

Ours was transform .32s - that is the "too fast" he was seeing. Now:
transform .54s cubic-bezier(.4,0,.2,1), visibility .54s, on both the home page's
menu and the inner pages' drawer. Measured after the change: 1440 -> 0 in about
550ms opening, and the same closing, so the two directions are symmetric.
