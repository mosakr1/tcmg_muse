# فروعنا slider - six country slides

## Source
Their live home page, the section `section.branches#offices` > `.branches-slider` > `.offices-carousel`
(a Flickity carousel: 6 cells, 6 dots, two arrows). Everything below was read from that page.

## The six photos
Original files, downloaded from `https://tcmglaw.com/assets/images/homePage/cities/<name>`:

| # | original file on their server | intrinsic size | format | bytes | file in this project |
|---|---|---|---|---|---|
| 1 | `1-القاهرة.webp` | 4096x1364 | WebP | 5,674,250 | `public/assets/images/homePage/cities/1-cairo.webp` |
| 2 | `2- الرياض.webp` | 4096x1365 | WebP | 5,956,372 | `public/assets/images/homePage/cities/2-riyadh.webp` |
| 3 | `3- دبي.webp` | 4096x1365 | WebP | 6,367,282 | `public/assets/images/homePage/cities/3-dubai.webp` |
| 4 | `4-الصين.webp` | 4096x1365 | WebP | 6,320,218 | `public/assets/images/homePage/cities/4-china.webp` |
| 5 | `5- عمان.webp` | 4096x1365 | WebP | 6,498,474 | `public/assets/images/homePage/cities/5-amman.webp` |
| 6 | `6- جنين.webp` | 4096x1364 | WebP | 6,288,602 | `public/assets/images/homePage/cities/6-jenin.webp` |

They are the same images, resized to 2560px wide at the same aspect ratio (2560x852/853),
WebP quality 88. The originals are 4096px wide, ~6 MB each, 36 MB for six, which is too heavy
to ship. The Arabic filenames were replaced with these ASCII names so the URLs stay clean;
the pixels and the crop are unchanged.

Crop, exactly as theirs: the slide img is `object-fit: cover; object-position: 100% 50%`
(their computed style), and the cell is a fixed 480px tall. At a 1440 viewport the image box is
1440x480, at their 1270 viewport it is 1270x480 - so the photo is cropped on the left and pinned
to the right edge, at every width.

## The six slides, text verbatim from their page
Order on their page (and the order in the build): القاهرة, الرياض, دبي, تشنغدو, عمّان, جنين.

1. القاهرة - جمهورية مصر العربية · مكتبان
   - العباسية (الفرع الرئيسي): 5 أبراج الملتقى، ميدان العباسية، بجانب محكمة شمال القاهرة الابتدائية 11517
   - رمسيس: 83 برج مصر للتأمين، شارع رمسيس، أمام سنترال رمسيس 11522
2. الرياض - المملكة العربية السعودية · مكتبان
   - مخرج 7 طريق عثمان بن عفان - 11536
   - طريق التخصصي الفرعي، حي الياسمين، مقابل مستشفى المملكة - 13322
3. دبي - الإمارات العربية المتحدة · مكتبان
   - مبنى المسعود، شارع آل مكتوم، بورسعيد
   - 48 مبنى بروج، محور الشيخ زايد
4. تشنغدو - جمهورية الصين الشعبية
   - الطابق 26، مبنى تشنغوا للعلوم والتكنولوجيا، رقم 157، القسم 2، طريق جيانشي الشمالي، منطقة تشنغهوا، مقاطعة سيتشوان
5. عمّان - المملكة الأردنية الهاشمية
   - خلدا، بالقرب من إشارات البنك العربي، مجمع رقم 116
6. جنين - دولة فلسطين
   - برج فريحات ط1، شارع حيفا، بجانب بنك القاهرة عمان

Only القاهرة has branch names, and only there is one marked as the main branch
(العباسية (الفرع الرئيسي)). That is how their page is; nothing was added.

## Timing and motion, measured on their live slider
- Autoplay: advances every 6000ms (measured select changes at 2589, 8589, 14589ms).
- The transition is a horizontal slide, not a cross-fade: the whole strip of cells translates.
  No CSS transition is involved (computed transition-duration is 0s); the movement is scripted.
- Length and shape: ~0.7-0.9s to settle, decelerating - 38% of the distance in the first 100ms,
  55% by 150ms, 69% by 200ms, 87% by 300ms, 95% by 400ms, then a long tail to a stop.
- The country name, the line under it and the branch card all sit inside the cell and travel with
  the photo; their opacity stays 1 throughout, so nothing fades or animates separately.
- Hover: the pointer over the slider pauses the autoplay. Leaving it restarts the full 6000ms.
- Arrows: the right arrow is previous, the left arrow is next (RTL). Both wrap: previous from
  القاهرة goes to جنين, next from جنين goes back to القاهرة.
- Dots: six, in RTL order, so dot 1 is at the right and belongs to القاهرة, dot 6 at the left is
  جنين. The current one gets `is-selected` and `aria-current="step"`.

## What changed in the project
- `resources/views/public/home.blade.php`: the six slides' images now point at the six files
  above; the markup was cleaned back to plain Flickity source (the six `.branch` cells directly
  inside `.offices-carousel`, no saved viewport/slider wrapper, no saved inline transforms), so
  the carousel is live instead of a frozen snapshot. A Flickity init was added at the end of the
  file with their measured settings: wrapAround, autoPlay 6000, pause on hover, dots, arrows,
  draggable, RTL, starting on القاهرة.
- `public/js/flickity.pkgd.min.js`: added, Flickity 2.3.0, served locally like the Swiper bundle.
  Their slide and dot styling already comes from their own stylesheet in the project.

## Flagged, not filled
- No postcode on four of the six: دبي, عمّان, جنين and تشنغدو have no postcode on their page.
  Only القاهرة (11517, 11522) and الرياض (11536, 13322) carry one, inside the address line.
- الرياض and دبي each say مكتبان but their two addresses have no branch names, unlike القاهرة.
- On their site a click on an arrow stops the autoplay for the rest of the visit: no advance in
  the 10-13s after the click, even with the pointer moved away. In this build the autoplay keeps
  running after a click, 6000ms from it, because he asked for auto-flip and the arrows together.
  If he wants their behaviour exactly, it is one option: set autoPlay to false on user select.
