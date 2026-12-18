# Stats band background pattern (Dec 17)

Their stylesheet already asks for it: `.stats{background:var(--stats) url("/assets/images/homePage/Patterns%20(1).svg") center/cover}`.
The colour part was showing in his build, the image part was missing because that
file was never in the project - the rule points at an absolute path, so it was
looking for `public/assets/images/homePage/Patterns (1).svg`.

## What was added

- `public/assets/images/homePage/Patterns (1).svg` - 27,943 bytes, an SVG with an
  intrinsic size of 1438x262, downloaded from
  https://tcmglaw.com/assets/images/homePage/Patterns%20(1).svg
- No code change. The file sits exactly where their CSS points, so the existing
  rule does the rest: colour #1c243d underneath, image centred, size cover, and the
  SVG itself carries the 0.04 opacity that makes it faint.

## Verified

- Computed background-image on `.stats` in his build resolves to that file, with
  background-color rgb(28,36,61), background-position 50% 50%, background-size cover.
- The band renders 1440x251 with the contour pattern visible behind the numbers,
  matching their band.
