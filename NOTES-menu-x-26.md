# Menu close X at 26px (Dec 17)

Both layouts, same rule as before, only the bar size changed. Centring on the
search field is measured at open time, so it still lands on the field's centre.

## The rule that draws it

Inner pages - resources/views/layouts/public.blade.php

  body.nav-open .menu-btn::before,body.nav-open .menu-btn::after{content:'';position:absolute;left:50%;top:50%;width:36px;height:2px;background:#fff;border-radius:2px}
  body.nav-open .menu-btn::before{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(45deg)}
  body.nav-open .menu-btn::after{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(-45deg)}

Home page - resources/views/layouts/public-home-reference.blade.php

  body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]::before,
  body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]::after{content:'';position:absolute;left:50%;top:50%;width:36px;height:2px;background:#fff;border-radius:2px}
  body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]::before{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(45deg)}
  body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]::after{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(-45deg)}

Was 45px wide, 2.5px thick; now 36px wide, 2px thick. Radius stays 2px,
rotation stays +-45deg, position stays left:50% / top:50% with
translate(-50%,-50%). A 36px bar at 45 degrees paints a 26px X.

## Measured after the change (menu open, page scrolled to 700)

- Home 1440: X 26x26, centre y 50.5, field border box 29 to 71, centre 50.
- Inner 1440: X 26x26, centre y 53, field border box 29 to 77, centre 53.
- Home 390: X 26x26, centre 34.5. Inner 390: X 26x26, centre 37.5. No search
  field in either menu at that width.

Scroll lock re-checked at 1440x900, 390x900 and 390x600 on both layouts: page
stays at 700 through wheel, corner wheel, keyboard, scripted scroll and touch;
closing returns to 700.
