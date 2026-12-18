# Top bar: background and scroll behaviour (Dec 17)

Two files changed: `resources/views/layouts/public.blade.php` (inner pages) and
`resources/views/layouts/public-home-reference.blade.php` (home page).
Layout, spacing, logo, icons, links and every size are untouched. Only the bar's
background and its state on scroll.

## What the original site actually does (measured on tcmglaw.com, 1440 and 390)

Bar: `position: fixed`, 85px tall at 1440 (70px at 390), z-index 1000,
transition `background-color .3s, box-shadow .3s, backdrop-filter .3s`.

- At the top (scrollY 0 to 40): `background-color: transparent`. No shadow, no
  backdrop blur. The hero, waves and everything else show through it.
- From scrollY 41: `background-color: rgba(13, 21, 44, 0.808)`,
  `backdrop-filter: blur(50px)`, `box-shadow: 0 4px 20px rgba(0,0,0,0.1)`.
- The switch is a class flip, not a scroll-linked gradient: the colour animates
  over 300ms, which is why a frame mid-transition reads part-way between the two
  (0.03, 0.18, 0.38, 0.54, 0.65, 0.72, 0.77, 0.80, 0.808).
- It flips back to transparent when you scroll above 40 again.
- The threshold is where the top edge of the hero (and its waves) passes the
  middle of the bar: bar 85px, middle 42.5px, hero top at 0 when scrollY is 0.
- Identical at 390: transparent to 40, dark from 41.

## What changed here

- The home bar no longer carries the forced `background:#101d32!important`; it
  keeps the real transparent state at the top and takes the original's dark state
  from the copied stylesheet, so the values are theirs, not a copy of them.
- Inner pages: the bar is transparent at the top and gets the same dark state
  past 40px. So the page hero has something to show through it, `.page-hero` now
  starts at the top of the bar and its top padding grows by the bar height. Its
  content sits at exactly the same place as before; only the hero's background
  extends up behind the bar.
- One scroll listener, passive, toggling a class at scrollY > 40.
