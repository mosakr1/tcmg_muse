# Scrollbar on the public pages

The white strip at the right edge was Chrome's own scrollbar on Windows, not the page. It is now
styled to the design so it disappears into the navy.

## What changed
Two files, the two public layouts, so every public page gets the same scrollbar and the admin app is
untouched:

- `resources/views/layouts/public-home-reference.blade.php` (home page, body is #0b1429)
- `resources/views/layouts/public.blade.php` (the inner public pages)

The existing `html{scroll-behavior:smooth}` rule in each was extended with:

    html{scroll-behavior:smooth;scrollbar-width:thin;scrollbar-color:#2b3b57 #0b1429}
    html::-webkit-scrollbar{width:10px;height:10px}
    html::-webkit-scrollbar-track{background:#0b1429}
    html::-webkit-scrollbar-thumb{background:#2b3b57;border-radius:10px;border:2px solid #0b1429}
    html::-webkit-scrollbar-thumb:hover{background:#3a4e70}
    html::-webkit-scrollbar-corner{background:#0b1429}

Track #0b1429 is the body colour of the home page, so on the dark pages the track is invisible and
only a faint thumb shows. The `scrollbar-color` / `scrollbar-width` pair is the standard property
Chrome 121+ honours; the `::-webkit-scrollbar` rules cover older Chrome. Nothing is hidden and
scrolling is untouched - it is still a normal, draggable scrollbar, just thin and dark.

## Verified
- Home at 1440x900: computed scrollbar-color `rgb(43,59,87) rgb(11,20,41)`, scrollbar-width `thin`,
  10px reserved at the right edge.
- /about-us at 1440x900: the same computed values.
- Rendered in a real (non-headless) Chrome with the same two rules: the track paints #0b1429 and the
  thumb #2b3b57 as a thin rounded bar at the right edge. My local headless harness never paints
  scrollbars in screenshots, which is why the page-edge screenshot from the build shows the edge
  without the bar.

## Note
The inner public pages have a white body, so there the dark track reads as a thin navy strip at the
right edge, in line with the navy header and footer. If he would rather have a light scrollbar on
the light pages, it is one rule to change.
