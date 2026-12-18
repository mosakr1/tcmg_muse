# Typography + menu patterns (Dec 17)

Two jobs in one drop. Files are listed per job so they can be applied separately.

## Job 1 - the original site's type, everywhere

New files
- `public/fonts/Janna LT Regular.ttf`, `public/fonts/Janna LT Bold.ttf` - the two faces.
- `public/css/tcmg-type.css` - the whole type layer, in one file.

Changed files
- `resources/views/layouts/public.blade.php` - loads the stylesheet, body gets `class="tcmg-pub @yield('body_class')"`, Google Fonts Cairo removed.
- `resources/views/layouts/public-home-reference.blade.php` - loads the stylesheet, body family set to Janna.
- `resources/views/layouts/dashboard.blade.php` - loads the stylesheet, body class `tcmg-dash`, Cairo removed, family only.
- `resources/views/auth/login.blade.php` - same as the dashboard, body class `tcmg-login`.
- `resources/views/public/article.blade.php` - one line: `@section('body_class','tcmg-article')`.
- `public/site-reference/664027a1e466bacd.css` - the two dead `@font-face` rules removed. They pointed at `/_next/static/media/...` which does not exist here, so they could only 404. `:root{--main;--font}` is left in place because the home menu needs it.

What it does
- Families: `"janna reg"` for body and body text, `"janna bol"` for headings. No CDN, no Tajawal, plain `sans-serif` as the last resort only.
- Public pages: the sizes, weights and line-heights measured from the original at 1440 - top bar, hero, sections, cards, forms, footer, menu, service pages.
- Article pages take a different scale through `body.tcmg-article`, so an article's body copy does not inherit the service-page scale.
- Dashboard and login: **font family only**. Sizes, weights, spacing, tables, forms, buttons and the sidebar are untouched.

## Job 2 - the wavy background in the menu

New files
- `public/images/menu/sideleftpattern.svg`, `public/images/menu/siderightpattern.svg`.

Changed files
- `resources/views/layouts/public.blade.php` and `resources/views/layouts/public-home-reference.blade.php` - the three `::before` rules, scoped under `.tcmg-mobile-menu`.

What it does
- Wide panel gets the left pattern, narrow side panel and the mobile overlay get the right one, opacity .2, cover, no-repeat, behind the content (`z-index:-1`).

## One bar change that is not type

The measured 16px links need 1342px of row and the 1180px content column cannot hold them, so the bar row now uses the screen width (its background already spanned the screen) and the gaps tighten below 1400. The mobile bar now steps in at 1240 instead of 1050, because between those widths the links no longer fit. Nothing is hidden at 1440 and no size or gap value at 1440 changed.

## Known, not mine

`/news-insights` returns 500: `PublicSiteController::articles()` renders `public.articles`, and `resources/views/public/articles.blade.php` does not exist in the project. Pre-existing. The single article page (`/post/...`) works.
