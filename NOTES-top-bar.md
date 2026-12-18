# Top bar edit - files changed

Changed files (drop them into your project at the same paths):

- resources/views/layouts/public.blade.php
- resources/views/layouts/public-home-reference.blade.php
- resources/views/public/home.blade.php

Nothing else in the project was touched.

## What changed

1. Logo. The header now uses public/images/tcmg-logo.png (the transparent white artwork you already had) instead of site-reference/Logo.jpg on the home page and instead of the wixstatic fallback on the inner pages. The black box was the JPG / the wixstatic image, not a CSS background, so it is gone at the source. The bar itself is navy (#101d32), so the white logo reads on it.

2. Order across the bar, right to left: logo, من نحن, الخدمات القانونية, الممارسات, القطاعات, خبراؤنا, المستثمر الأجنبي, المقالات, فروعنا, a vertical separator, EN, احجز استشارة, then the hamburger last. There is no separator between EN and احجز استشارة. فروعنا moved from the side group into the link row so it sits after المقالات.

3. EN is deliberately inert. It is a link-styled item with no destination behind it, as agreed - the shape only for now. There is no English site to point it at yet, so nothing happens when it is clicked. Wire it when the English version exists.

4. The menu. The hamburger now opens a full-width menu that slides in from the right edge, with no page reload. The X is the same button in the same position in the bar (its icon swaps to an X), so it cannot drift. Clicking it again slides the menu back out to the right and it disappears. On the inner pages this replaced the 370px panel; on the home page it replaced the old full-screen menu that had no animation.

The menu keeps its own link list, which is not the bar's: الرئيسية, the eight bar links, انضم إلينا, سياسة الخصوصية, and the full-width تسجيل الدخول إلى النظام button at the foot. The bar and the menu are two separate lists that happen to share eight items, so adding a link to one does not change the other.

## What the reference has that this build does not

These were left out on purpose rather than invented:

- a search field inside the open menu (his bar has a search button, the menu has no field)
- a second, highlighted column of links (تعرف علينا, خبراؤنا) next to the main one
- the large heading above the menu links
- the تسجيل الدخول + احجز استشارتك الآن block in the menu

Tell me which of these you want and I will build them with your copy.


## The open menu, rebuilt to their design

The menu is now their menu, not a plain list: the search field with كيف يمكننا مساعدتك ؟ at the top, the logo at the far right, the column of primary links with their arrows and the first one highlighted, the تسجيل الدخول row with the user icon, the bordered احجز استشارتك الآن block with its button, and the heading with تعرف علينا and خبراؤنا. Text is theirs verbatim. The layout uses their own class names, so their stylesheet styles it; only the pieces their sheet does not cover are in the layout's style block.

Icons: public/images/menu/ now holds their search, hamburger, close, left-arrow, black and white arrows, language and user icons, fetched from their site, so there are no broken image boxes left in the bar or the menu. The bar's hamburger and mobile search now point at those files instead of the missing site-reference ones.

Two deliberate differences from their menu, both because of what you already approved: their own close icon is not there, because the bar's hamburger becomes the X in its exact position; and the five primary links are spans in their markup (they open submenus there), so here they carry a data-href and navigate on click - من نحن to /about-us, خدماتنا to /legal-services, إنضم الينا to /join-us, أخبار ورؤي to /news-insights, تواصل معنا to the contact section.

## Inner pages: same menu (17 Dec, 5:07 PM)

`resources/views/layouts/public.blade.php` is the layout that `page.blade.php` and `article.blade.php` extend, so every inner page renders through it. The bar edit had shipped there, but the menu rebuild went only into `public-home-reference.blade.php` (the home page's layout), so on inner pages the hamburger opened the old text drawer with no icons. It now carries the same menu, verbatim, with the same icons and behaviour.

What it needed that the home page did not:

- a link to `public/site-reference/1e29b7f28235f968.css`, the one file holding the menu's own component rules (already shipped in the 13-file CSS zip; the home page loads it too).
- `--main:#0d152c` and `--font:#fff` set on the menu root. The home page gets them from a `:root` block in `664027a1e466bacd.css`, which the inner page does not load, and without them the menu's text, the white active row, the search field outline and the login icon are invisible or dark on dark.
- the inner page's own bar (topline strip, logo, brand name) hidden while the menu is open, with its `backdrop-filter` turned off. The header paints above the menu and its blur smeared the menu's top row.

Search icon on inner pages (17 Dec, 5:09 PM)

The inner bar was missing the search icon the home bar has. It is now in the same position, between المقالات and فروعنا, using public/images/menu/searchwhite.svg, the same glyph as the home bar's inline svg. A second copy sits in the bar's action group, next to the hamburger, shown only at 1050px and below, which is where the home bar shows its mobile search. Both are plain buttons with aria-label بحث, the same as on the home page, and both are hidden while the menu is open.

Logo, 40th-anniversary mark (17 Dec, 5:21 PM)

public/images/tcmg-logo.png is replaced with a 1000x327 transparent PNG of their current artwork, which carries the 40th-anniversary mark above the G. Aspect is 3.058, against 2.88 for the file it replaces, so anything that gave it a fixed width and height without object-fit would have stretched it vertically.

What needed changing was only the menu logo, at both menu blocks and in both layouts: `.SideNav_logo__AAzFy img,.tcmg-menu-mob .SideNavMob_header__dxHtH img{object-fit:contain}`. Everywhere else already fitted: the home bar sets height:auto and paints 170x56 (130x43 at mobile), the inner bar's .brand-logo has object-fit:contain, and the sidebar (158x55) and login (146x48) both use object-contain in their Tailwind classes. None of them crop the mark, and none are distorted.

The four places it appears: home bar, inner bar, the menu header at both widths, the dashboard sidebar, and the login card. No other view references it.

Home hero: waves and page colour (17 Dec, 5:45 PM)

public/images/hero-waves.svg is their assets/images/homePage/hero.svg, 1440x953, a #0D152C rect with the wave paths in white at 26% opacity.

The hero background is now theirs, not ours: the three gradients we had invented (two radial at 32% and 42% plus a diagonal linear one) were what made the section read lighter than the page. In their place:

background: radial-gradient(ellipse at 15% 20%, rgba(149,171,244,.1), transparent 55%), url(images/hero-waves.svg) 0 0 / auto 100% no-repeat, #0d152c

with their own responsive sizes: cover at 1192px and up, the image at its intrinsic size below that. Their sheet anchors the image at 0 (left) in Arabic and at 100% (right) in English; this is the Arabic rule. The base colour is #0d152c, which is also what the page renders below the hero, so there is no seam.

The bar, its separator and its scroll shadow are untouched.

Floating chat icon (17 Dec, 5:47 PM)

public/site-reference/chat.svg is their assets/icons/chat.svg, 46x44, so the home page's floating chat button draws instead of showing a broken box. The img tag already pointed at that path; only the file was missing. The button's position and styling are untouched. This is the one site-reference image the page needs in the visible viewport; the rest of the site-reference images are page content further down and are not part of any delivered zip.
