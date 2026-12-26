<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'TCMG Law Firm')</title>
<meta name="description" content="@yield('meta_description', app()->getLocale() === 'en' ? 'TCMG Law Firm - a law firm and legal consultancy in Egypt and the region since 1986.' : 'المجموعة التجارية والبحرية للمحاماة TCMG - مكتب محاماة واستشارات قانونية في مصر والمنطقة منذ 1986.')">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="stylesheet" href="@vasset('site-reference/1e29b7f28235f968.css')">
<link rel="stylesheet" href="@vasset('site-reference/664027a1e466bacd.css')">
<link rel="stylesheet" href="@vasset('site-reference/fb9a9af3f6f81ba5.css')">
<link rel="stylesheet" href="@vasset('site-reference/4e0addf6c219a7e0.css')">
<link rel="stylesheet" href="@vasset('site-reference/e86d6d6ce96f13c5.css')">
<link rel="stylesheet" href="@vasset('site-reference/9bc1ffd3896e0178.css')">
<link rel="stylesheet" href="@vasset('site-reference/15f327d555b121c1.css')">
<link rel="stylesheet" href="@vasset('site-reference/c4a92e60a2620f36.css')">
<link rel="stylesheet" href="@vasset('site-reference/98d132227fc2003f.css')">
<link rel="stylesheet" href="@vasset('site-reference/0583c6a16f164bfc.css')">
<link rel="stylesheet" href="@vasset('site-reference/832d70a15152fa83.css')">
<link rel="stylesheet" href="@vasset('site-reference/aea1067069299152.css')">
<link rel="stylesheet" href="@vasset('site-reference/e5e31263e17ad64c.css')">
<style>
html{scroll-behavior:smooth;scrollbar-width:thin;scrollbar-color:#2b3b57 #0d152c}html::-webkit-scrollbar{width:10px;height:10px}html::-webkit-scrollbar-track{background:#0d152c}html::-webkit-scrollbar-thumb{background:#2b3b57;border-radius:10px;border:2px solid #0d152c}html::-webkit-scrollbar-thumb:hover{background:#3a4e70}html::-webkit-scrollbar-corner{background:#0d152c}body{margin:0;background:#0d152c;color:#fff;font-family:'janna reg',sans-serif}.hp .hero{background-color:#0d152c!important;background-image:radial-gradient(ellipse at 15% 20%,rgba(149,171,244,.1),transparent 55%),url('{{ asset('images/hero-waves.svg') }}')!important;background-repeat:no-repeat!important;background-position:0 0!important;background-size:auto,cover!important}
@media(max-width:1191px){.hp .hero{background-size:auto,auto!important}}.tcmg-dashboard-link{font-size:13px;font-weight:700;color:#fff;padding:8px 12px;border:1px solid rgba(255,255,255,.42);border-radius:4px}.tcmg-form-alert{position:relative;z-index:1000;max-width:1100px;margin:16px auto;padding:14px 18px;border-radius:8px;text-align:center;font-weight:700}.tcmg-form-success{background:#e7f7ed;color:#17633a}.tcmg-form-error{background:#fff0f0;color:#8b1d1d}
@media(max-width:900px){.Nav_menu__wS9Y3{display:none!important}.tcmg-mobile-close{position:fixed;top:20px;left:20px;color:white;background:none;border:0;font-size:32px}}

/* top bar: navy, white transparent logo, menu sliding in from the right edge */
.Nav_nav__o8sSc.Nav_transparent__9icSl{background-color:transparent}
.tcmg-lang{font-size:13px;font-weight:700;color:#dfe6ef;white-space:nowrap;align-self:center}
.tcmg-mobile-menu{position:fixed;inset:0;z-index:9990;background:#0d152c;overflow:auto;transform:translateX(100%);visibility:hidden;transition:transform .6s cubic-bezier(.4,0,.2,1),visibility .6s;display:block;padding:0}
.tcmg-mobile-menu.open{transform:none;visibility:visible}

/* Menu open: the page behind is frozen so only the panel scrolls, and the page
   is put back exactly where it was when the panel closes. */
body.tcmg-scroll-lock{overflow:hidden!important;overscroll-behavior:none;padding-inline-end:var(--tcmg-sbw,0px)}
body.tcmg-menu-open .tcmg-mobile-menu{z-index:10001}
body.tcmg-menu-open .Nav_nav__o8sSc{pointer-events:none}
/* the close X lives inside the panel, so it scrolls up with the panel's content */
.tcmg-panel-close{position:absolute;display:grid;place-items:center;background:none;border:0;padding:0;cursor:pointer;z-index:5}
.tcmg-panel-close::before,.tcmg-panel-close::after{content:'';position:absolute;left:50%;top:50%;width:36px;height:2px;background:#fff;border-radius:2px}
.tcmg-panel-close::before{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(45deg)}
.tcmg-panel-close::after{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(-45deg)}
.tcmg-mobile-close{display:none!important}
body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]{opacity:0!important;visibility:hidden!important;pointer-events:none!important}
.tcmg-mobile-menu{overscroll-behavior:contain;-webkit-overflow-scrolling:touch;touch-action:pan-y}
.tcmg-mobile-menu .tcmg-menu-desk.SideNav_sideNav__5zLJI{position:static;display:block;height:auto;min-height:100%;background:transparent;overflow:visible}
.tcmg-mobile-menu .tcmg-menu-mob.SideNavMob_sideNav__4E3Xm{position:static;display:none;height:auto;min-height:100%;background:transparent;overflow:visible}
@media(max-width:1024px){
 .tcmg-mobile-menu .tcmg-menu-desk.SideNav_sideNav__5zLJI{display:none}
 .tcmg-mobile-menu .tcmg-menu-mob.SideNavMob_sideNav__4E3Xm{display:block}
}
.tcmg-grow{flex:1 1 auto;min-width:0}
.tcmg-mob-lang{display:grid;place-items:center;cursor:pointer}
.SideNav_sideLinks__sNw3G span,.SideNavMob_menuItem__MSAs2{cursor:pointer}
.SideNav_links__hQ8p8 a,.SideNav_login__CNviT,.SideNavMob_login__M0Ixt,.SideNavMob_registerLink__r7kcN{text-decoration:none}
.tcmg-mobile-close{display:none}
.tcmg-mobile-login{display:flex;align-items:center;justify-content:center;width:min(1180px,calc(100% - 44px));margin:26px auto 0;background:var(--gold,#b28a55);color:#fff;font-weight:800;font-size:16px;padding:16px;text-decoration:none;border-radius:2px}
body.tcmg-menu-open .Nav_menu__wS9Y3{opacity:0;pointer-events:none}
body.tcmg-menu-open .Nav_logo__98dCe{opacity:0;pointer-events:none}
body.tcmg-menu-open .page_iconsChat__S3aq4{display:none}
body.tcmg-menu-open .Nav_side__EwZt9 > *:not([aria-label="القائمة"]){opacity:0;pointer-events:none}
body.tcmg-menu-open .Nav_nav__o8sSc{z-index:10000;position:fixed;inset:0 0 auto 0;background:transparent!important;backdrop-filter:none!important;-webkit-backdrop-filter:none!important;box-shadow:none!important}
body.tcmg-menu-open .tcmg-grow{padding-inline-end:0}
.tcmg-mobile-menu .SideNav_top__DM8Zc{padding-inline-end:0}
body.tcmg-menu-open .SideNavMob_header__dxHtH{padding-inline-end:56px}
body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"] img{display:none}
body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]{position:relative}
body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]::before,
body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]::after{content:'';position:absolute;left:50%;top:50%;width:36px;height:2px;background:#fff;border-radius:2px}
/* --tcmg-xdy is measured at open time so the X sits on the search field's centre */
body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]::before{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(45deg)}
body.tcmg-menu-open .Nav_iconBtn__C1GLi[aria-label="القائمة"]::after{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(-45deg)}
.SideNav_logo__AAzFy img,.tcmg-menu-mob .SideNavMob_header__dxHtH img{object-fit:contain}
/* their menu background patterns: wide on the content column, narrow on the side column and on the mobile overlay */
.tcmg-mobile-menu .SideNav_content____PU8{position:relative;z-index:0}
.tcmg-mobile-menu .SideNav_content____PU8::before{content:"";position:absolute;top:0;left:0;right:0;bottom:0;background-image:url('{{ asset('images/menu/sideleftpattern.svg') }}');background-size:cover;background-repeat:no-repeat;width:100%;height:100%;opacity:.2;z-index:-1}
.tcmg-mobile-menu .SideNav_side__zTuxJ{position:relative;z-index:0}
.tcmg-mobile-menu .SideNav_side__zTuxJ::before{content:"";position:absolute;top:0;left:0;right:0;bottom:0;background-image:url('{{ asset('images/menu/siderightpattern.svg') }}');background-size:cover;background-repeat:no-repeat;width:100%;height:100%;opacity:.2;z-index:-1}
.tcmg-mobile-menu .SideNavMob_sideNav__4E3Xm{z-index:0}
.tcmg-mobile-menu .SideNavMob_sideNav__4E3Xm::before{content:"";position:absolute;top:0;left:0;right:0;bottom:0;background-image:url('{{ asset('images/menu/siderightpattern.svg') }}');background-size:cover;background-repeat:no-repeat;opacity:.2;z-index:-1}

/* Inline bar search, measured from the original site: the field takes the place
   of the links, the magnifier becomes the close X, everything else stays put. */
.tcmg-searchwrap{display:none;position:absolute;right:auto;left:50%;top:50%;transform:translate(-50%,-50%);width:560px;z-index:2}
body.tcmg-bar-searchopen .tcmg-searchwrap{display:block}
body.tcmg-bar-searchopen .Nav_menu__wS9Y3,
body.tcmg-bar-searchopen .navlinks{position:relative}
/* the links keep their space so the X and فروعنا do not move: they only go invisible */
body.tcmg-bar-searchopen .Nav_menu__wS9Y3 > a{visibility:hidden}
.tcmg-search{position:relative;height:41px;display:flex;align-items:center}
.tcmg-search input{width:100%;height:47px;box-sizing:border-box;background:transparent;outline:none;border:1px solid rgba(255,255,255,.45);border-radius:10px;padding:10px 40px 10px 20px;
 font-family:"janna reg",sans-serif;font-size:18px;font-weight:400;line-height:27px;color:#fff;text-align:right}
.tcmg-search input::placeholder{color:#9ca3af;opacity:1}
.Nav_iconBtn__C1GLi img[src*="close.svg"]{width:26px;height:26px;max-width:none;transform:scale(1.2308)}
.tcmg-search .tcmg-search-ico{position:absolute;right:14px;top:50%;transform:translateY(-50%);width:20px;height:20px;pointer-events:none}
@media(max-width:1240px){.tcmg-searchwrap{width:560px}}
.tcmg-searchwrap-mob{display:block;padding:16px 18px 4px}
.tcmg-searchwrap-mob .tcmg-search{height:47px;border:1px solid rgba(255,255,255,.45);border-radius:10px;padding:0 6px}
.tcmg-searchwrap-mob .tcmg-search input{width:100%}
/* Nav side group, measured on the original at 1440: فروعنا, the | separator and EN
   are 16px / weight 400 / #fff, and their separator is the character, not a rule. */
.navlinks, .Nav_menu__wS9Y3 { color:#fff; }
.lang, .tcmg-lang { font-size:16px; font-weight:400; color:#fff; }
.nav-sep { width:auto; height:auto; background:none; margin:0 2px; font-size:16px; font-weight:400; line-height:24px; color:#fff; }
.nav-sep::before { content:"|"; }/* search inside the bar at widths where the inline field cannot fit: the X lives
   in the same flex row as the field, so their centres always match */
.tcmg-searchwrap--bar{position:absolute;top:0;bottom:0;right:auto;left:50%;transform:translateX(-50%);width:560px;display:none;align-items:center;gap:12px;z-index:4}
body.tcmg-bar-searchopen .tcmg-searchwrap--bar{display:flex}
.tcmg-searchwrap--bar .tcmg-search{flex:1 1 auto;height:41px;min-width:0}
.tcmg-searchwrap--bar .tcmg-search input{padding:10px 40px 10px 16px}
.tcmg-search-x{flex:0 0 auto;width:32px;height:32px;display:flex;align-items:center;justify-content:center;background:none;border:0;padding:0;cursor:pointer}
.tcmg-search-x img{width:32px;height:32px;max-width:none;display:block}
@media(max-width:1240px){
 body.tcmg-bar-searchopen .nav > *,
 body.tcmg-bar-searchopen .Nav_nav__o8sSc > *{visibility:hidden}
 body.tcmg-bar-searchopen .tcmg-searchwrap--bar,
 body.tcmg-bar-searchopen .tcmg-searchwrap--bar *{visibility:visible}
}

/* Nav fits the window at every width: their bar keeps its 100px side padding only while
   there is room for it. Below 1320 the padding shrinks and the gaps tighten, so the bar
   can never be wider than the viewport (it was 4px wider at 1200px, which let the page
   overflow sideways). */
.Nav_menu__wS9Y3{min-width:0}
.Nav_side__EwZt9{flex-shrink:0}
@media (max-width:1319px){
.Nav_nav__o8sSc{padding-left:40px;padding-right:40px;gap:16px}
}
@media (max-width:1099px){
.Nav_nav__o8sSc{padding-left:22px;padding-right:22px;gap:12px}
}
@media (max-width:399px){
.Nav_nav__o8sSc{padding-left:10px;padding-right:10px;gap:6px}
.Nav_side__EwZt9{gap:10px;font-size:14px}
.Nav_ctaMini__sNsKM{padding:6px 10px;font-size:13px}
}
.tcmg-mobile-menu .SideNav_toggle__S4t1Q{width:40px;height:41px}
.tcmg-mobile-menu .SideNav_toggle__S4t1Q img{width:40px;height:40px}
.Footer_centerLinks__IlzuP .Footer_boldLink__O_6qK{font-size:25px!important;font-weight:700!important;line-height:37.5px!important}

main li strong, main li b, main p strong, main p b{font-size:16px!important;font-weight:700!important;line-height:28.8px!important}
main .text-white\/75{color:rgba(255,255,255,.75)!important}
@media(min-width:601px){a.underline[href="/privacy-policy"]:not(.flex):not(.cursor-pointer){font-size:25px!important;font-weight:700!important;line-height:37.5px!important}}

@media(min-width:601px){.page_heading__Tlv_3 h3, .page_heading__Tlv_3 h2{font-weight:100!important}}
main > .page_header__RiNiC h1, h1.pageTitle, .page_hero__XqF8Q h1{font-size:60px!important;line-height:84px!important}

@media(max-width:600px){
 .lang, .tcmg-lang{font-size:14px!important;line-height:21px!important}
 a[href="/privacy-policy"]:not(.flex):not(.cursor-pointer){font-size:14px!important;font-weight:700!important;line-height:19.6px!important}
}
</style>
<link rel="stylesheet" href="@vasset('css/tcmg-type.css')">
<link rel="stylesheet" href="@vasset('css/tcmg-ltr.css')">
</head>
<body>
@yield('content')
@include('partials.tcmg-menu')
<script>
document.addEventListener('DOMContentLoaded',function(){
 const nav=document.querySelector('nav.Nav_nav__o8sSc');
 const menu= document.getElementById('tcmgMobileMenu');
 const links=document.querySelector('.Nav_menu__wS9Y3');

 const mobileLinks=document.getElementById('tcmgMobileLinks');
 
 const menuButton=nav ? Array.from(nav.querySelectorAll('button')).find(b=>b.getAttribute('aria-label')==='القائمة') : null;
 const closeButton=menu ? menu.querySelector('.tcmg-mobile-close') : null;
 function tcmgLockY(){return Math.round(window.scrollY||window.pageYOffset||document.documentElement.scrollTop||0);}
 function tcmgJumpTo(y){var de=document.documentElement,pv=de.style.scrollBehavior;de.style.scrollBehavior='auto';window.scrollTo(0,y);de.style.scrollBehavior=pv;}
 var tcmgSavedY=0;
 // anything that still tries to move the page while the menu is open is put back
 function tcmgPinned(){if(!document.body.classList.contains('tcmg-scroll-lock'))return;if(Math.abs(tcmgLockY()-tcmgSavedY)>1)tcmgJumpTo(tcmgSavedY);}
 function tcmgPanelCanScroll(){return !!(menu&&menu.scrollHeight>menu.clientHeight+1);}
 function lockScroll(){
  if(document.body.classList.contains('tcmg-scroll-lock')) return;
  tcmgSavedY=tcmgLockY();
  var sbw=Math.max(0,window.innerWidth-document.documentElement.clientWidth);
  document.documentElement.style.setProperty('--tcmg-sbw',sbw+'px');
  document.documentElement.classList.add('tcmg-scroll-lock');
  document.body.classList.add('tcmg-scroll-lock');
  window.addEventListener('scroll',tcmgPinned,{passive:true});
 }
 function unlockScroll(){
  if(!document.body.classList.contains('tcmg-scroll-lock')) return;
  window.removeEventListener('scroll',tcmgPinned);
  document.documentElement.classList.remove('tcmg-scroll-lock');
  document.body.classList.remove('tcmg-scroll-lock');
  tcmgJumpTo(tcmgSavedY);
 }
 // touch: only the panel may pan, and only when it actually has something to scroll
 document.addEventListener('touchmove',function(e){
  if(!document.body.classList.contains('tcmg-scroll-lock')) return;
  if(tcmgPanelCanScroll()&&menu&&menu.contains(e.target)) return;
  var el=e.target;
  while(el&&el!==document.body){
   if(el!==menu&&el.scrollHeight>el.clientHeight+1&&/(auto|scroll)/.test(getComputedStyle(el).overflowY)) return;
   el=el.parentElement;
  }
  if(e.cancelable) e.preventDefault();
 },{passive:false});
 function closeMenu(){if(menu){menu.classList.remove('open');menu.setAttribute('aria-hidden','true');}document.body.classList.remove('tcmg-menu-open');unlockScroll();}
 // the close X is drawn 32x32 like the inner pages, centred on the menu's search field
 function tcmgAlignMenuX(){
  if(!menuButton||!menu) return 0;
  var f=null;
  menu.querySelectorAll('input[type="text"],input[type="search"]').forEach(function(el){if(!f&&el.getBoundingClientRect().height>0) f=el;});
  var dy=0;
  if(f){var fr=f.getBoundingClientRect(), br=menuButton.getBoundingClientRect();
   if(fr.height>0&&br.height>0) dy=Math.round(((fr.top+fr.bottom)/2-(br.top+br.bottom)/2)*10)/10;}
  menuButton.style.setProperty('--tcmg-xdy',dy+'px');
  positionPanelX(dy);
  return dy;
 }
 /* the panel's own close X sits exactly where the bar's X is, then scrolls with the panel */
 function positionPanelX(dy){
  var px=menu?menu.querySelector('.tcmg-panel-close'):null;
  if(!px||!menuButton) return;
  var br=menuButton.getBoundingClientRect();
  px.style.width=br.width+'px'; px.style.height=br.height+'px';
  px.style.left=br.left+'px'; px.style.top=(br.top+menu.scrollTop)+'px';
  px.style.setProperty('--tcmg-xdy',(dy||0)+'px');
 }
 window.addEventListener('resize',function(){if(menu&&menu.classList.contains('open')) tcmgAlignMenuX();});
 if(menuButton && menu){menuButton.addEventListener('click',()=>{if(menu.classList.contains('open')){closeMenu();return;}menu.classList.add('open');menu.setAttribute('aria-hidden','false');document.body.classList.add('tcmg-menu-open');tcmgAlignMenuX();});}
document.querySelectorAll('[data-href]').forEach(function(el){el.addEventListener('click',function(){window.location.href=el.getAttribute('data-href');});});
 if(closeButton){closeButton.addEventListener('click',closeMenu);}
 var panelClose=menu?menu.querySelector('.tcmg-panel-close'):null;
 if(panelClose){panelClose.addEventListener('click',function(e){e.preventDefault();e.stopPropagation();closeMenu();});}
 if(menu){menu.addEventListener('click',e=>{if(e.target===menu)closeMenu();});menu.querySelectorAll('a[href]').forEach(a=>a.addEventListener('click',closeMenu));}
 const selectButton=document.querySelector('.sselect-btn');
 const selectList=document.querySelector('.sselect-list');
 const selectValue=document.querySelector('input[name="service"]');
 const selectLabel=selectButton ? selectButton.querySelector('.ph') : null;
 if(selectButton && selectList){
   selectButton.addEventListener('click',()=>{selectList.hidden=!selectList.hidden;selectButton.setAttribute('aria-expanded',String(!selectList.hidden));});
   selectList.querySelectorAll('[role="option"]').forEach(option=>option.addEventListener('click',()=>{const value=option.textContent.trim();if(selectValue)selectValue.value=value;if(selectLabel)selectLabel.textContent=value;selectList.querySelectorAll('[role="option"]').forEach(item=>item.setAttribute('aria-selected',String(item===option)));selectList.hidden=true;selectButton.setAttribute('aria-expanded','false');}));
   document.addEventListener('click',e=>{if(!selectButton.contains(e.target)&&!selectList.contains(e.target)){selectList.hidden=true;selectButton.setAttribute('aria-expanded','false');}});
 }
 // bar background on scroll: transparent at the top, their dark state past 40px
 var tcmgBar=document.querySelector('.Nav_nav__o8sSc');
 if(tcmgBar){
  var tcmgBarState=function(){
   if(window.scrollY>40){tcmgBar.classList.add('Nav_scrolled__3_vrA');tcmgBar.classList.remove('Nav_transparent__9icSl');}
   else{tcmgBar.classList.remove('Nav_scrolled__3_vrA');tcmgBar.classList.add('Nav_transparent__9icSl');}
  };
  tcmgBarState();
  window.addEventListener('scroll',tcmgBarState,{passive:true});
 }

// inline bar search: the field takes the links' place, the magnifier turns into the X
 (function(){
  /* instant nav re-runs page scripts; a second copy would toggle the
     search open+closed on one click, so bind this only once */
  if(window.__tcmgBarSearchInit) return; window.__tcmgBarSearchInit=1;
  var bar=null,wrap=null,btnEl=null,normalIcon='',wrapBar=null;
  var closeIcon='<img src="/images/menu/close.svg" alt="" width="26" height="26">';
  function ensure(){
   bar=bar||document.querySelector('nav.Nav_nav__o8sSc')||document.querySelector('header.header');
   if(!bar) return false;
   var host=bar.querySelector('.Nav_menu__wS9Y3')||bar.querySelector('.navlinks');
   if(!host) return false;
   if(!wrap||!wrap.isConnected){
    wrap=host.querySelector('.tcmg-searchwrap');
    if(wrap) return true;
    wrap=document.createElement('div');
    wrap.className='tcmg-searchwrap';
    wrap.innerHTML='<div class="tcmg-search"><img class="tcmg-search-ico" src="/images/menu/searchwhite.svg" alt=""><input type="text" name="search" placeholder="كيف يمكننا مساعدتك ؟" aria-label="بحث"></div>';
    host.insertBefore(wrap,host.firstChild);
   }
   return true;
  }

  // mobile: the magnifier opens the panel and the panel carries the same field
  function ensureMob(){
   var mob=document.querySelector('#tcmgMobileMenu .tcmg-menu-mob')||document.querySelector('.drawer');
   if(!mob) return null;
   var hdr=mob.querySelector('[class*="SideNavMob_header"]')||mob.querySelector('.drawer-top');
   var w=mob.querySelector('.tcmg-searchwrap-mob');
   if(!w){
    w=document.createElement('div');
    w.className='tcmg-searchwrap-mob';
    w.innerHTML='<div class="tcmg-search"><img class="tcmg-search-ico" src="/images/menu/searchwhite.svg" alt=""><input type="text" name="search" placeholder="كيف يمكننا مساعدتك ؟" aria-label="بحث"></div>';
    if(hdr&&hdr.parentNode===mob){hdr.insertAdjacentElement('afterend',w);}else{mob.insertBefore(w,mob.firstChild);}
   }
   return w;
  }
  function hostVisible(){var h=bar.querySelector('.Nav_menu__wS9Y3')||bar.querySelector('.navlinks');return !!(h&&h.getBoundingClientRect().width>0);}
  function fitField(){
   var host=bar.querySelector('.Nav_menu__wS9Y3')||bar.querySelector('.navlinks');
   if(!host||!wrap) return;
   var b=host.querySelector('button[aria-label="بحث"]');
   var hr=host.getBoundingClientRect();
   var w=b?Math.round(hr.right-b.getBoundingClientRect().right)-12:Math.round(hr.width);
   if(w>120) wrap.style.width=Math.min(560,w)+'px';
  }

  // at widths where the inline field cannot fit, the search opens inside the bar
  function barWrap(){
   if(wrapBar) return wrapBar;
   wrapBar=document.createElement('div');
   wrapBar.className='tcmg-searchwrap--bar';
   wrapBar.innerHTML='<div class="tcmg-search"><img class="tcmg-search-ico" src="/images/menu/searchwhite.svg" alt=""><input type="text" name="search" placeholder="كيف يمكننا مساعدتك ؟" aria-label="بحث"></div><button type="button" class="tcmg-search-x" aria-label="إغلاق البحث"><img src="/images/menu/close.svg" alt="" width="32" height="32"></button>';
   bar.appendChild(wrapBar);
   wrapBar.querySelector('.tcmg-search-x').addEventListener('click',function(e){e.preventDefault();e.stopPropagation();setOpen(false);});
   return wrapBar;
  }
  window.tcmgSearchClose=function(){setOpen(false);};
  function closePanel(){var m=document.getElementById('tcmgMobileMenu')||document.querySelector('.drawer');if(m){m.classList.remove('open');m.setAttribute('aria-hidden','true');}document.body.classList.remove('tcmg-menu-open','nav-open');}
  function setOpen(v){
   document.body.classList.toggle('tcmg-bar-searchopen',v);
   if(btnEl){btnEl.innerHTML=v?closeIcon:normalIcon;btnEl.setAttribute('aria-expanded',v?'true':'false');}
   if(v){ if(window.innerWidth<=1240||!hostVisible()){ barWrap(); } fitField(); setTimeout(function(){var inp=document.querySelector('body.tcmg-bar-searchopen .tcmg-searchwrap--bar input, body.tcmg-bar-searchopen .tcmg-searchwrap input'); if(inp) inp.focus();},60); }
  }
  window.addEventListener('resize',function(){if(document.body.classList.contains('tcmg-bar-searchopen')) fitField();});
  document.addEventListener('click',function(e){
   if(!ensure()) return;
   var btn=e.target.closest?e.target.closest('button[aria-label="بحث"]'):null;
   var host=bar.querySelector('.Nav_menu__wS9Y3')||bar.querySelector('.navlinks');
   var isMob=btn?(btn.classList.contains('tcmg-bar-search-m')||/Nav_showM/.test(btn.className||'')):false;
   if(btn&&!isMob){
    e.preventDefault();
    if(btnEl!==btn){btnEl=btn;normalIcon=btn.innerHTML;btn.setAttribute('aria-expanded','false');}
    setOpen(!document.body.classList.contains('tcmg-bar-searchopen'));
    return;
   }
   if(btn&&isMob){
    e.preventDefault();
    setOpen(!document.body.classList.contains('tcmg-bar-searchopen'));
    return;
   }
   if(document.body.classList.contains('tcmg-bar-searchopen')&&!bar.contains(e.target)) setOpen(false);
  },true);
  if(document.readyState!=='loading') ensure(); else document.addEventListener('DOMContentLoaded',ensure);
 })();


});
</script>
<script src="@vasset('js/tcmg-nav.js')" defer></script>
@include('partials.cookies')
@include('partials.contact-widget')

<script>
(function(){
  function upd(){ document.querySelectorAll('.swiper').forEach(function(sw){ if(sw.swiper&&sw.swiper.update){ try{sw.swiper.update();}catch(e){} } }); }
  window.addEventListener('load',function(){ setTimeout(upd,250); setTimeout(upd,1200); });
  document.addEventListener('DOMContentLoaded',function(){ setTimeout(upd,600); });
})();
</script>
<script>
/* الأكورديون: الضغط على رأس العنصر بيفتح/يقفل المحتوى (نفس كلاس الأصل page_open) */
(function () {
    var st = document.createElement('style');
    st.textContent = '[class*="bottomIcon"],[class*="accordionContent"] img[alt="Up Icon"],[class*="accordionQuesContent"] img[alt="Up Icon"]{cursor:pointer}';
    document.head.appendChild(st);
    document.addEventListener('click', function (e) {
        var t = e.target;
        var up = t && t.closest ? t.closest('[class*="bottomIcon"],[class*="accordionContent"] img[alt="Up Icon"],[class*="accordionQuesContent"] img[alt="Up Icon"]') : null;
        if (up) {
            var c0 = up.closest('[class*="accordionContent"],[class*="accordionQuesContent"]');
            if (c0) {
                c0.classList.remove('page_open__FGu6K','page_open__P6iTO','page_open__p0vXB');
                if (c0.style && c0.style.maxHeight) c0.style.maxHeight = '0px';
                var item0 = c0.parentElement;
                if (item0) {
                    item0.classList.remove('tcmg-open');
                    var arrow0 = item0.querySelector('[class*="accordionArrowIcon"]');
                    if (arrow0) arrow0.style.transform = '';
                }
            }
            return;
        }
        var h = t && t.closest ? t.closest('[class*="accordionItemHeader"],[class*="accordionQuesHeader"]') : null;
        if (!h) return;
        var item = h.parentElement;
        var c = item ? item.querySelector('[class*="accordionContent"],[class*="accordionQuesContent"]') : null;
        if (!c) return;
        c.classList.toggle('page_open__FGu6K'); c.classList.toggle('page_open__P6iTO'); c.classList.toggle('page_open__p0vXB');
    });
})();
</script>
<!-- tcmg-accordion-toggle -->
<script>
/* الفورمات العامة: بتبعت البيانات للسيرفر وتحفظها في قاعدة البيانات */
(function () {
    function label() {
        var p = location.pathname.replace(/\/$/, '').replace(/^\/en(?=\/|$)/, '');
        var map = {
            '/offices': 'نموذج تواصل - الفروع',
            '/ask-a-lawyer': 'اسأل محامي',
            '/careers': 'التقديم على وظيفة',
            '/internship': 'طلب تدريب',
            '/subscriptions': 'الاشتراك في القائمة البريدية',
            '/power-of-attorney': 'توكيل محامي',
            '/corporate': 'أعمال الشركات'
        };
        return map[p] || 'نموذج الموقع';
    }
    function notice(form, text, ok) {
        var box = form.querySelector('.tcmg-form-note');
        if (!box) {
            box = document.createElement('div');
            box.className = 'tcmg-form-note';
            box.style.cssText = 'margin-top:10px;font-weight:700;font-size:14px;';
            form.appendChild(box);
        }
        box.textContent = text;
        box.style.color = ok ? '#7ee2a8' : '#ff9a9a';
    }
    var EN = document.documentElement.lang === 'en';
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || form.tagName !== 'FORM') return;
        /* Business-registration has its own handler; never double-submit it here. */
        if (form.id === 'businessForm') return;
        /* فورمات الموقع بس: أي فورم ليه action (زي تسجيل الدخول) بيسيب المتصفح يبعته عادي */
        if (form.getAttribute('action')) return;
        /* فورمات البحث/الفلترة المحلية في الصفحة: بتتعامل مع نفسها، مش فورم موقع */
        if (form.hasAttribute('data-no-site-form')) return;
        if (form.closest('[class*=dashboard],[class*=admin]')) return;
        if (location.pathname.replace(/\/$/, '').replace(/^\/en(?=\/|$)/, '') === '/payment') return;
        if (form.id && form.id.indexOf('booking') === 0) return;
        var named = form.querySelectorAll('input[name],select[name],textarea[name]');
        if (!named.length) return;
        e.preventDefault();
        var fd = new FormData();
        fd.append('form', label());
        var hasValue = false;
        var privacyBox = form.querySelector('#agreeToPrivacy');
        if (privacyBox) { fd.append('agree', privacyBox.checked ? '1' : '0'); }
        /* Careers/internship: if View Results was not used, take the job from the filter dropdown. */
        if (form.querySelector('[name="cv"]') && !form.querySelector('input[name="job"]')) {
            var jobHead = document.querySelector('[data-tcmg-dd="job"] h3');
            var jobVal = jobHead ? jobHead.textContent.trim() : '';
            if (jobVal && ['المسمى الوظيفى', 'Job Title'].indexOf(jobVal) === -1) { fd.append('job', jobVal); }
        }
        named.forEach(function (el) {
            if (el.type === 'checkbox') { if (el.checked) { fd.append(el.name, el.value || '1'); } return; }
            if (el.type === 'file') { if (el.files && el.files[0]) { fd.append(el.name, el.files[0]); hasValue = true; } return; }
            if (el.value) { fd.append(el.name, el.value); hasValue = true; }
        });
        if (!hasValue) { notice(form, EN ? 'Please enter your details first.' : 'يرجى إدخال بياناتك أولاً.', false); return; }
        var token = document.querySelector('meta[name="csrf-token"]');
        fetch((EN ? '/en' : '') + '/site-form', {
            method: 'POST',
            body: fd,
            headers: token ? { 'X-CSRF-TOKEN': token.getAttribute('content'), 'Accept': 'application/json' } : { 'Accept': 'application/json' }
        }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
          .then(function (res) {
              if (res.ok && res.j && res.j.ok) {
                  notice(form, res.j.message || (EN ? 'Received successfully.' : 'تم الاستلام بنجاح.'), true);
                  form.reset();
              } else {
                  var msg = '';
                  if (res.j && res.j.errors) { var firstErr = Object.values(res.j.errors)[0]; if (firstErr && firstErr[0]) msg = firstErr[0]; }
                  if (!msg) msg = (res.j && res.j.message) || '';
                  if (!msg || msg.indexOf('.') > -1 && msg.indexOf(' ') === -1) {
                      msg = EN ? 'Could not send your details — please check them and try again.' : 'تعذر إرسال البيانات — تأكد من البيانات وحاول مرة أخرى.';
                  }
                  notice(form, msg, false);
              }
          })
          .catch(function () { notice(form, EN ? 'Could not connect to the server, please try again.' : 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.', false); });
    }, true);
})();
</script>
<!-- tcmg-restored -->
<style>
.tcmg-toast{position:fixed;right:31px;bottom:36px;width:312px;height:64px;background:#fff;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,.22);display:flex;align-items:center;gap:10px;padding:0 16px;z-index:2147483647;overflow:hidden;font-family:'janna reg',sans-serif;opacity:0;transform:translateY(10px);transition:opacity .2s,transform .2s}
.tcmg-toast.show{opacity:1;transform:translateY(0)}
.tcmg-toast .tcmg-toast-icon{width:22px;height:22px;border-radius:50%;background:#03C107;display:flex;align-items:center;justify-content:center;flex:0 0 22px}
.tcmg-toast .tcmg-toast-icon svg{width:12px;height:12px;display:block}
.tcmg-toast .tcmg-toast-text{font-size:16px;font-weight:400;color:#666;line-height:1}
.tcmg-toast .tcmg-toast-x{position:absolute;top:5px;right:8px;background:none;border:0;padding:0;cursor:pointer;color:#C3C3C3;font-size:14px;line-height:1}
.tcmg-toast .tcmg-toast-track{position:absolute;left:0;right:0;bottom:0;height:5px;background:#D1F5CF}
.tcmg-toast .tcmg-toast-fill{position:absolute;left:0;top:0;bottom:0;width:100%;background:#45CE4A;animation:tcmgDrain 3s linear forwards}
@keyframes tcmgDrain{from{width:100%}to{width:0%}}
form .error{display:block;margin:0;padding:0;font-size:16px;line-height:24px;font-weight:400;color:#ff0000;text-align:start;background:none;border:0}
</style>
<script>
(function(){
  function toast(text){
    var old=document.querySelector('.tcmg-toast'); if(old) old.remove();
    var t=document.createElement('div'); t.className='tcmg-toast';
    t.innerHTML='<button class="tcmg-toast-x" type="button" aria-label="\u0625\u063a\u0644\u0627\u0642">\u00d7</button>'+
      '<span class="tcmg-toast-icon"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span>'+
      '<span class="tcmg-toast-text"></span><span class="tcmg-toast-track"><span class="tcmg-toast-fill"></span></span>';
    t.querySelector('.tcmg-toast-text').textContent=text;
    document.body.appendChild(t);
    requestAnimationFrame(function(){ t.classList.add('show'); });

    function hide(){ t.classList.remove('show'); setTimeout(function(){ t.remove(); },220); }
    t.querySelector('.tcmg-toast-x').addEventListener('click',hide);
    setTimeout(hide,3000);
  }
  window.tcmgToast=toast;
  window.tcmgToast=toast;
})();
</script>
<script>
(function(){
  var EN=document.documentElement.lang==='en';
  var MSG_REQ=EN?'Required':'مطلوب';
  var MSG_EMAIL=EN?'Please enter a valid email address':'الرجاء إدخال بريد إلكتروني صالح';
  var MSG_PHONE=EN?'Phone number must be 7 to 15 digits (you may start with +)':'رقم الهاتف يجب أن يكون من 7 إلى 15 رقمًا (ويمكن أن يبدأ بـ +)';
  var MSG_MIN20_A=EN?'Must be at least 20 characters':'يجب أن يكون على الاقل 20 أحرف';
  var MSG_MIN20_B=EN?'Must be at least 20 characters':'يجب أن يكون على الأقل 20 حرفًا';
  var MSG_MIN5=EN?'Must be at least 5 characters':'يجب أن يكون على الاقل 5 أحرف';
  function wrapper(el){
    var p=el;
    while(p&&p!==document.body){
      var c=(p.className||'').toString();
      if(c.indexOf('errorWrapper__')>-1) return p;
      p=p.parentElement;
    }
    return el.parentElement;
  }
  function errNode(el,create){
    var w=wrapper(el); if(!w) return null;
    var e=null;
    for(var i=0;i<w.children.length;i++){ if(w.children[i].classList&&w.children[i].classList.contains('error')){ e=w.children[i]; break; } }
    if(!e&&create){ e=document.createElement('div'); e.className='error'; w.appendChild(e); }
    return e;
  }
  function show(el,msg){ var e=errNode(el,true); if(e) e.textContent=msg; if(el.style) el.style.borderColor='#e11d48'; }
  function hide(el){ var e=errNode(el,false); if(e) e.remove(); if(el.style) el.style.borderColor=''; }
  function fieldMsg(el,min20){
    if(el.type==='hidden'||el.type==='checkbox'||el.type==='radio') return null;
    if(el.type==='file') return (el.files&&el.files.length)?null:MSG_REQ;
    var v=(el.value||'').trim();
    if(!v) return MSG_REQ;
    var n=el.name||'';
    if(n==='email'){ if(!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return MSG_EMAIL; }
    if(n==='phone'){ if(!/^\+?(?:[\s\-()]?\d){7,15}$/.test(v)) return MSG_PHONE; }
    if(n==='howDidYouHearAboutUs'&&v.length<5) return MSG_MIN5;
    if(n==='question'&&v.length<20) return MSG_MIN20_A;
    if(n==='legalCase'&&v.length<20) return min20;
    return null;
  }
  function validate(form){
    var bad=0;
    var isAsk=!!form.querySelector('[name="question"]');
    var min20=isAsk?MSG_MIN20_A:MSG_MIN20_B;
    var flds=form.querySelectorAll('input,textarea,select');
    for(var i=0;i<flds.length;i++){
      var el=flds[i];
      if(el.type==='hidden'&&!el.classList.contains('tcmg-select-value')) continue;
      var m=fieldMsg(el,min20);
      if(m){ show(el,m); bad++; } else { hide(el); }
    }
    var boxes=form.querySelectorAll('.page_container__4_LSj');
    for(var j=0;j<boxes.length;j++){
      var box=boxes[j];
      var hid=box.querySelector('input[type=hidden]');
      if(hid && (hid.value||'').trim()) { hide(box); }
      else { show(box,MSG_REQ); bad++; }
    }
    return bad;
  }
  document.addEventListener('submit',function(e){
    var form=e.target;
    if(!form||form.tagName!=='FORM') return;
    var needs=form.querySelector('[name="f_name"]')||form.querySelector('[name="question"]')||form.querySelector('[name="cv"]');
    if(!needs) return;
    var bad=validate(form);
    if(bad>0){ e.preventDefault(); e.stopPropagation(); if(e.stopImmediatePropagation) e.stopImmediatePropagation(); }
  },true);
  document.addEventListener('click',function(e){
    var btn=e.target&&e.target.closest?e.target.closest('button'):null;
    if(!btn) return;
    var t=(btn.getAttribute('type')||'submit').toLowerCase();
    if(t!=='submit') return;
    var form=btn.form||btn.closest('[class*="formPage__"]')||btn.closest('section');
    if(!form) return;
    if(!(form.querySelector('[name="f_name"]')||form.querySelector('[name="question"]')||form.querySelector('[name="cv"]'))) return;
    if(validate(form)>0){ e.preventDefault(); e.stopPropagation(); if(e.stopImmediatePropagation) e.stopImmediatePropagation(); }
  },true);
  document.addEventListener('input',function(e){
    var el=e.target; if(!el||!el.form) return;
    if(!(el.form.querySelector('[name="f_name"]')||el.form.querySelector('[name="question"]')||el.form.querySelector('[name="cv"]'))) return;
    if(el.type==='hidden'&&!el.classList.contains('tcmg-select-value')) return;
    if(fieldMsg(el,el.form.querySelector('[name="question"]')?MSG_MIN20_A:MSG_MIN20_B)) hide(el);
  },true);
  document.addEventListener('change',function(e){
    var el=e.target; if(!el||!el.form) return;
    if(!(el.form.querySelector('[name="f_name"]')||el.form.querySelector('[name="question"]')||el.form.querySelector('[name="cv"]'))) return;
    if(el.type==='hidden'&&!el.classList.contains('tcmg-select-value')) return;
    if(fieldMsg(el,el.form.querySelector('[name="question"]')?MSG_MIN20_A:MSG_MIN20_B)) hide(el);
  },true);
})();
</script>
<!-- tcmg-office-select -->
<style>
[data-tcmg-office]{position:relative}
[data-tcmg-office] .page_heading__OXF6h{border-bottom:1px solid #fff}
.page_options__UpTYM{position:absolute;left:0;right:0;top:100%;margin:0;padding:20px 0;list-style:none;background:#1A2137;border-radius:10px;z-index:20}
.page_options__UpTYM li{margin:3px 0;padding:10px;font-size:14px;line-height:21px;color:#fff;text-align:right;cursor:pointer}
.page_options__UpTYM li:last-child{margin-bottom:0}
</style>
<script>
(function(){
  var CITIES=['\u0627\u0644\u0642\u0627\u0647\u0631\u0629','\u062F\u0628\u0649','\u0627\u0644\u0631\u064A\u0627\u0636','\u062A\u0634\u0646\u063A\u062F\u0648','\u0639\u0645\u0651\u0627\u0646','\u062C\u0646\u064A\u0646'];
  function setup(box){
    if(box.getAttribute('data-tcmg-office-ready')) return;
    box.setAttribute('data-tcmg-office-ready','1');
    var opts=CITIES;
    try{ var raw=box.getAttribute('data-tcmg-options'); if(raw) opts=JSON.parse(raw); }catch(e){}
    var head=box.querySelector('[class*="heading__OXF6h"]');
    var h3=box.querySelector('h3');
    var list=null;
    function close(){ if(list){ list.remove(); list=null; } if(head) head.setAttribute('aria-expanded','false'); }
    function open(){
      if(list) return;
      list=document.createElement('ul'); list.className='page_options__UpTYM';
      opts.forEach(function(c){
        var li=document.createElement('li'); li.textContent=c;
        li.addEventListener('click',function(e){
          e.stopPropagation();
          if(h3){ h3.textContent=c; h3.classList.remove('is-placeholder'); }
          var inp=box.querySelector('input[type=hidden]');
          if(!inp){ inp=document.createElement('input'); inp.type='hidden'; inp.name=box.getAttribute('data-tcmg-name')||'office'; box.appendChild(inp); }
          inp.value=c;
          close();
        });
        list.appendChild(li);
      });
      box.appendChild(list); if(head) head.setAttribute('aria-expanded','true');
    }
    if(head){ head.setAttribute('role','button'); head.setAttribute('aria-haspopup','listbox'); head.setAttribute('aria-expanded','false'); head.addEventListener('click',function(e){ e.stopPropagation(); if(list){close();} else {open();} },true); }
    document.addEventListener('click',function(e){ if(list && !box.contains(e.target)) close(); });
  }
  Array.prototype.forEach.call(document.querySelectorAll('[data-tcmg-office]'),setup);
})();
</script>
<!-- tcmg-sidebar-tabs -->
<style>@media(max-width:900px){.tcmg-side-pane{width:100%!important;padding:24px!important;box-sizing:border-box}}</style>
<script>
(function(){
  var asides=document.querySelectorAll('.page_sideBar__p3KH_, .page_sideBar__aP5Q4');
  Array.prototype.forEach.call(asides,function(aside){
    var list=aside.querySelector('ol,ul');
    if(!list) return;
    var container=aside.parentElement;
    var panes=container.querySelectorAll('.tcmg-side-pane');
    if(!panes.length) return;
    var activeCls = aside.className.indexOf('p3KH_')>-1 ? 'page_activeItem__fQ8h8' : 'page_activeItem__YcKFZ';
    var items=[];
    Array.prototype.forEach.call(list.children,function(li){ if(li&&li.tagName==='LI') items.push(li); });
    if(window.innerWidth<=900 && panes[0]) panes[0].style.display='block';
    items.forEach(function(li,i){
      li.style.cursor='pointer';
      li.addEventListener('click',function(e){
        e.preventDefault();
        Array.prototype.forEach.call(panes,function(pane,j){
          pane.style.display = (j===i) ? 'block' : 'none';
        });
        items.forEach(function(o){ o.classList.remove('page_activeItem__fQ8h8','page_activeItem__YcKFZ'); });
        li.classList.add(activeCls);
      });
    });
  });
})();
</script>
<!-- tcmg-search-select -->
<style>
[data-tcmg-search] [data-tcmg-dd]{width:100%;position:relative;margin-top:30px;cursor:pointer}
[data-tcmg-search] [data-tcmg-dd] .page_heading__Tlv_3{border-bottom:1px solid #fff;padding:10px;width:100%;color:#fff;display:flex;justify-content:space-between;align-items:center;box-sizing:border-box}
[data-tcmg-search] [data-tcmg-dd] .page_heading__Tlv_3 h3{font-size:18px;font-weight:lighter;margin:0;line-height:27px;color:#fff;text-align:center}
[data-tcmg-search] .page_options__zdOOG{background-color:#dddddde3;color:#000;padding:8px 0;position:absolute;width:100%;margin:10px 0 0;list-style:none;z-index:9990;border-radius:10px;box-sizing:border-box}
[data-tcmg-search] .page_options__zdOOG li{padding:3px 20px;margin-top:5px;font-size:18px;line-height:27px;height:33px;box-sizing:border-box;color:#000;text-align:start;cursor:pointer}
[data-tcmg-search] .page_options__zdOOG li:hover{background-color:#47474733}
</style>
<script>
(function(){
  var boxes=document.querySelectorAll('[data-tcmg-search] [data-tcmg-dd]');
  for(var i=0;i<boxes.length;i++){
    (function(box){
      var head=box.querySelector('.page_heading__Tlv_3'); if(!head) return;
      var h3=head.querySelector('h3'); if(!h3) return;
      var opts=[]; try{opts=JSON.parse(box.getAttribute('data-tcmg-options')||'[]');}catch(e){opts=[];}
      var list=null;
      function close(){ if(list){ list.remove(); list=null; } if(head) head.setAttribute('aria-expanded','false'); }
      function open(){
        if(list) return;
        list=document.createElement('ul'); list.className='page_options__zdOOG';
        for(var j=0;j<opts.length;j++){
          (function(t){
            var li=document.createElement('li'); li.textContent=t;
            li.addEventListener('click',function(ev){ ev.stopPropagation(); h3.textContent=t; close(); });
            list.appendChild(li);
          })(opts[j]);
        }
        box.appendChild(list);
      }
      head.addEventListener('click',function(ev){
        ev.preventDefault(); ev.stopPropagation();
        if(list) close(); else open();
      });
    })(boxes[i]);
  }
})();
</script>
<!-- tcmg-site-forms -->
<style>
/* شريط السكرول: لون الموقع بتاعنا في كل صفحات الموقع، مش لون الأصل */
html,body,*{scrollbar-color:#2b3b57 #0d152c;scrollbar-width:thin}
html::-webkit-scrollbar,*::-webkit-scrollbar{background:#0d152c}
html::-webkit-scrollbar-track,*::-webkit-scrollbar-track{background:#0d152c!important}
html::-webkit-scrollbar-thumb,*::-webkit-scrollbar-thumb{background:#2b3b57!important;border-radius:10px;border:2px solid #0d152c}
html::-webkit-scrollbar-thumb:hover,*::-webkit-scrollbar-thumb:hover{background:#3a4e70!important}
html::-webkit-scrollbar-corner,*::-webkit-scrollbar-corner{background:#0d152c}
</style>
@include('partials.qa-fixes')
<style>[class*='options']>*:hover,[class*='Options']>*:hover,[role='option']:hover,[role='listbox']>*:hover,.tcmg-option:hover{background:#e8edf5!important;cursor:pointer}select option:hover{background:#eef2f7}</style><script>(function(){var EN=document.documentElement.lang==='en';function msg(el,text){var e=el.parentElement.querySelector('.tcmg-field-error');if(!e){e=document.createElement('div');e.className='tcmg-field-error';e.style.cssText='position:absolute;top:100%;left:0;right:0;color:#d92d20;font-size:13px;line-height:1.3;margin-top:2px;text-align:center;pointer-events:none';el.parentElement.style.position='relative';el.parentElement.appendChild(e);}e.textContent=text||'';el.style.borderColor=text?'#d92d20':'';return !text;}
function check(el){var v=(el.value||'').trim(),n=el.name||'';if(!v)return msg(el,'');
if(/name/.test(n)&&!/^\S+\s+\S+/.test(v))return msg(el,EN?'Enter first and last name':'اكتب الاسم الأول واسم العائلة');
if(n==='phone'&&!/^(?:01\d{9}|0\d{8,9}|\+\d{10,14})$/.test(v.replace(/[\s-]/g,'')))return msg(el,EN?'Enter a valid phone number, e.g. 01012345678 or +966501234567':'اكتب رقم هاتف صحيح، مثل 01012345678 أو +966501234567');
if(n==='email'&&!/^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/.test(v))return msg(el,EN?'Invalid email address':'البريد الإلكتروني غير صحيح');
return msg(el,'');}
document.addEventListener('submit',function(e){var f=e.target;if(!f.querySelector||!f.closest('#contact'))return;var bad=false;f.querySelectorAll('input[name="name"],input[name="phone"],input[name="email"]').forEach(function(el){if(el.value.trim()&&!check(el))bad=true;});if(bad){e.preventDefault();e.stopImmediatePropagation();}},true);
document.addEventListener('blur',function(e){if(e.target&&e.target.closest&&e.target.closest('#contact')&&['name','phone','email'].includes(e.target.name||''))check(e.target);},true);
document.addEventListener('input',function(e){if(e.target&&e.target.style)e.target.style.borderColor='';},true);})();</script></body></html>
