# The light band at the top of the page

## What was measured first
- Nothing light is painted at the top of the document at any width: no element with a light
  background touches the first 16px, at 320, 340, 350, 360, 375, 390, 480, 600, 768, 900, 1024,
  1100, 1150, 1200, 1250, 1280, 1366, 1440, 1600 and 1920.
- The page had no sideways overflow of the document itself (scrollWidth == clientWidth), but the
  fixed nav did not fit its own content at some widths: it was 4px wider than the viewport at
  1200px and 15px wider at 360px, and at those widths its items were clipped at both edges - which
  is what the screenshot he sent shows (the nav cut on the left and right).
- The only white element that existed in the top of the DOM was `div.route-progress`: a 2px white
  bar with an 8px white glow that their Next.js app uses for route transitions. On a server
  rendered page it can never animate, so it was pure leftover. Its idle state is opacity 0, but it
  is still the one thing in that area that is white by design.

## What changed
1. `resources/views/public/home.blade.php`: removed the dead `route-progress` div from the nav.
2. `resources/views/layouts/public-home-reference.blade.php`: the nav now fits at every width.
   Their bar keeps its 100px side padding only while there is room for it:

       .Nav_menu__wS9Y3{min-width:0}
       .Nav_side__EwZt9{flex-shrink:0}
       @media (max-width:1319px){ .Nav_nav__o8sSc{padding-left:40px;padding-right:40px;gap:16px} }
       @media (max-width:1099px){ .Nav_nav__o8sSc{padding-left:22px;padding-right:22px;gap:12px} }
       @media (max-width:399px){
         .Nav_nav__o8sSc{padding-left:10px;padding-right:10px;gap:6px}
         .Nav_side__EwZt9{gap:10px;font-size:14px}
         .Nav_ctaMini__sNsKM{padding:6px 10px;font-size:13px}
       }

   Above 1320 nothing changes: the bar keeps their exact 100px padding, so the look he already
   approved is untouched at desktop sizes.

## Verified
- Headless, every width from 320 to 1920: document overflow 0, nav overflow 0 (one 1px rounding
  case at 350), and no light element in the top 16px.
- Real Chrome (not headless), 1280x600 with --force-device-scale-factor=1.25 and classic
  scrollbars: clientWidth 1270 with a 10px vertical scrollbar, horizontal scrollbar 0px,
  document overflow 0, nav overflow 0, and the first painted row is the dark hero.
- Same browser at 360 wide: nav overflow 0.

## Honest note
The band itself did not reproduce in any render, headless or real, at his window size and scaling.
What the screenshot does show beyond doubt is the nav clipped at both edges, and that is fixed: the
bar can no longer be wider than the window at any width, so there is nothing left for the browser
to put a scrollbar around. If the band is still there after this, it is the browser's own
scrollbar and it will help to know his window width and page zoom (Ctrl+0 resets the zoom).
