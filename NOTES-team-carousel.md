# خبراؤنا carousel: autoplay and swipe (Dec 17)

## Measured on the live site

Their slider is Swiper with these settings: effect coverflow (rotate 0, stretch 0,
depth 100, modifier 2.5, scale 1, no slide shadows), slidesPerView auto,
centred slides, 100px between slides, loop on, speed 300ms with the CSS easing
`ease`, grab cursor, watchSlidesProgress, autoplay delay 5000ms with
waitForTransition on, disableOnInteraction off, pauseOnMouseEnter off,
stopOnLastSlide off. No pagination, no arrows: it advances by itself and by drag.

Timing sampled on their page: advances came 5305ms apart (5000ms after the 300ms
transition ends), transition duration 0.3s with `ease`.

Slide order and rendered sizes at 1440: the centre card 456x480, the two beside it
364x383, then 302x318, 259x272, 226x238 - the sizes fall off with the 3D depth
under a 1200px perspective. Index 0 is عمر أبو ضيف, الرئيس التنفيذي, so their
carousel already starts on the CEO.

## What was added to his build

- `public/js/swiper-bundle.min.js` (Swiper 11.2.10, 154,597 bytes) so there is no
  CDN dependency at runtime.
- One script at the end of the home view that initialises the existing markup with
  exactly the settings above, starting on slide 0, the CEO. The markup and the
  stylesheet were already there; only the initialisation was missing, which is why
  the section was frozen in one position.

## Measured in his build at 1440

- Instance up, 6 slides, looping.
- Rendered sizes: centre 456x480, then 364x383, 302x318, 259x272 - the same
  numbers as their site.
- Autoplay gaps 5305ms; transition 0.3s `ease`.
- Starts on slide 0, عمر أبو ضيف (الرئيس التنفيذي), centred.
- Loop: from the sixth it returns to the first (real index 5 -> 0).
- Drag: a 420px mouse drag and a 120px fast flick both advance it.

Note: this copy of the project does not carry the six team photos, so screenshots
taken here show empty cards; the photos on his machine are unaffected.
