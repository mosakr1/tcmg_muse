# Footer copyright year - home page only

## Their text, read off the live home page
`جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027`

Exactly that, character for character: two © signs, nothing between the years but a space, nothing
after 2027. Their desktop footer and their mobile footer carry the same string
(`Footer_footer__pQtti` and `FooterMobile_footer__nR5df`).

## What changed
`resources/views/public/home.blade.php` only - the home page footer, both the desktop and the mobile
copy. The line was identical to theirs except the year, so `©2019 ©2026` became `©2019 ©2027` in
those two places. Nothing else in the file was touched.

Deliberately not changed: the shared footer in `resources/views/layouts/public.blade.php` that every
inner page uses still reads `جميع حقوق النشر محفوظة للمجموعة التجارية والبحرية للمحاماة © 2019–2026`.
He asked for the home page footer only, so every other page is exactly as it was.

No other view has a copyright line or a hardcoded year: checked every file under resources/views for
©, "جميع حقوق" and date('Y'), and only these two files contain footers.

## Verified in his build
- Home, desktop: `جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027`
- Home, mobile: the same string.
