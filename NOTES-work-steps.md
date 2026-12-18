# Work-steps section: the white line fills as you scroll (Dec 17)

## What the original site actually does

Measured on tcmglaw.com with the section on screen (viewport 1280x720):

- The section is tall on purpose: its height is the pinned block plus
  `100vh * steps * 0.6` (4 steps -> 1728px of scroll at 720 tall).
- The inner block is sticky, so the section holds still while you scroll through
  that distance.
- The white line over the connector fills from the first circle towards the last:
  its scale goes 0 to 1 across exactly that scroll distance, and it spans from the
  first circle's centre to the last circle's centre.
- A circle turns white when the line reaches it: step k (counting from 1) at
  k/steps of the way, so 0.25, 0.5 and 0.75 for four steps.
- After the line reaches the last circle the block unpins and the page scrolls on
  normally.
- The sticky block sits centred in the space below the nav: pin-top is
  nav height + (viewport - nav height - block height) / 2.
- Below 769px, or with reduced motion asked for, none of this runs: the steps are
  a plain stacked list with no line.

Their numbers at 1280x720: scroll through the section 0 -> 1728px, progress
0.1062 at the section top, 0.3377 at +400, 0.5691 at +800, 0.8006 at +1200,
1.0 at +1600; block pinned at 184px.

## What I added (resources/views/public/home.blade.php only)

One script at the end of the page. It measures the block height, sets `--pin-h`
and `--pin-top` on the section, and on scroll sets `--p` and the `is-on` /
`is-current` classes. The stylesheet already had all the rules (they came with
their CSS), so nothing about the look changed: at rest the section is exactly as
before - circle 1 white, dashed connector, no white line.

The progress is read from the section's own position each frame, so images above
it loading late cannot throw the start point off.

## Measured after the change, 1280x720

- pin-h 438px, pin-top 184px (theirs: 438 and 183.5).
- progress 0.1067 at the section top, 0.2225 at +200, 0.3382 at +400,
  0.4539 at +600, 0.5697 at +800, 0.6854 at +1000, 0.8012 at +1200,
  0.9169 at +1400, 1.0 at +1600. Theirs: 0.1062, 0.2219, 0.3377, 0.4534,
  0.5691, 0.6849, 0.8006, 0.9164, 1.0.
- Circles switch on at the same points as theirs: 2nd between +200 and +400,
  3rd between +600 and +800, 4th between +1000 and +1200.
- 1440x900: same curve over 2160px of scroll, block pinned at 287px.
- 390x844: progress stays 0, the line is not drawn, the steps stay static, same
  as their mobile.
- Scrolled 4000px past the section: progress 1, the section is off screen above,
  the page scrolls normally.
