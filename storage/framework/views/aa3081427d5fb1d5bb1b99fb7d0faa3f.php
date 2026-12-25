<!doctype html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() === 'en' ? 'ltr' : 'rtl'); ?>">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $__env->yieldContent('title', 'TCMG | المجموعة التجارية والبحرية للمحاماة'); ?></title>
<?php
    $siteLogo = is_file(public_path('images/tcmg-logo.png')) ? asset('images/tcmg-logo.png') : asset('images/tcmg-logo.png');
    $siteHeroImage = asset('images/tcmg-logo.png');
    $siteIcon = asset('favicon.ico');
?>
<link rel="icon" href="<?php echo e($siteIcon); ?>">
<meta name="description" content="<?php echo $__env->yieldContent('meta_description', app()->getLocale() === 'en' ? 'TCMG Law Firm - legal services for companies, investors and individuals since 1986.' : 'المجموعة التجارية والبحرية للمحاماة TCMG - خدمات قانونية للشركات والمستثمرين والأفراد منذ 1986.'); ?>">
<link rel="stylesheet" href="<?php echo e(asset('site-reference/1e29b7f28235f968.css') . '?v=' . (@filemtime(public_path('site-reference/1e29b7f28235f968.css')) ?: 1)); ?>">
<style>
:root{--navy:#101d32;--navy2:#172943;--gold:#b28a55;--gold2:#d0ad7b;--ink:#1b2738;--muted:#687486;--paper:#f7f5f1;--white:#fff;--line:#e8e2d8;--serif:Georgia,serif}*{box-sizing:border-box}html{scroll-behavior:smooth;scrollbar-width:thin;scrollbar-color:#2b3b57 #0b1429}html::-webkit-scrollbar{width:10px;height:10px}html::-webkit-scrollbar-track{background:#0b1429}html::-webkit-scrollbar-thumb{background:#2b3b57;border-radius:10px;border:2px solid #0b1429}html::-webkit-scrollbar-thumb:hover{background:#3a4e70}html::-webkit-scrollbar-corner{background:#0b1429}body{margin:0;font-family:'janna reg',sans-serif;font-size:16px;font-weight:500;color:var(--ink);background:#fff;line-height:1.85}button,input,select,textarea{font-family:'janna reg',sans-serif}a{color:inherit;text-decoration:none}img{max-width:100%;display:block}.container{width:min(1180px,calc(100% - 44px));margin:auto}.topline{background:var(--navy);color:#e9e5de;font-size:12px}.topline .container{display:flex;justify-content:space-between;align-items:center;padding:7px 0}.topline a{color:var(--gold2)}.header{position:sticky;top:0;z-index:50;background:var(--navy);backdrop-filter:blur(14px);border-bottom:1px solid #ffffff14}.nav{height:88px;display:flex;align-items:center;justify-content:space-between;gap:25px;flex-wrap:nowrap}.brand{display:flex;align-items:center;gap:12px;min-width:0;flex:0 0 auto}.brand-logo{width:155px;height:54px;object-fit:contain;object-position:right center}.drawer .brand-logo{width:155px;height:54px}.brand-name{font-size:15px;font-weight:900;color:#fff;line-height:1.25}.brand-name small{display:block;font-size:9px;letter-spacing:1.3px;color:var(--gold2);font-weight:700;direction:ltr;text-align:right}.navlinks{display:flex;align-items:center;gap:22px;font-size:13px;font-weight:700;color:#dfe6ef}.navlinks a{white-space:nowrap;transition:.2s}.navlinks a:hover,.navlinks a.active{color:var(--gold2)}.nav-actions{display:flex;align-items:center;gap:12px}.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:12px 21px;background:var(--gold);color:#fff;border:1px solid var(--gold);font-size:13px;font-weight:800;transition:.2s;cursor:pointer}.btn:hover{background:var(--navy);border-color:var(--navy);transform:translateY(-2px)}.btn.outline{background:transparent;color:var(--navy);border-color:#c9b99f}.menu-btn{display:block;background:none;border:0;font-size:26px;color:#fff;cursor:pointer;line-height:1;padding:0}
.nav-sep{display:inline-block;width:1px;height:22px;background:rgba(255,255,255,.28);margin:0 2px}
.lang{font-size:13px;font-weight:700;color:#dfe6ef;white-space:nowrap}
.nav-actions .btn{background:transparent;border:1px solid rgba(255,255,255,.42);border-radius:11px;color:#fff;padding:7px 14px;font-size:13px;font-weight:700;white-space:nowrap}
.nav-actions .btn:hover{background:rgba(255,255,255,.08);border-color:#fff;transform:none}.drawer{position:fixed;z-index:100;inset:0;width:100%;max-width:100%;background:var(--navy);color:white;padding:0 0 28px;transform:translateX(100%);transition:transform .6s cubic-bezier(.4,0,.2,1),visibility .6s;visibility:hidden;overflow:auto}
.drawer.open{visibility:visible}
.drawer-top{width:min(1180px,calc(100% - 44px));margin:0 auto;height:88px;display:flex;align-items:center;justify-content:space-between;gap:16px}
.drawer-x{display:none}
.drawer-top .brand{display:none}
body.nav-open .header{z-index:110}
body.nav-open .header .navlinks,body.nav-open .header .nav-sep,body.nav-open .header .lang{opacity:0;pointer-events:none}
body.nav-open .header .nav-actions > *:not(.menu-btn){opacity:0;pointer-events:none}
body.nav-open .menu-btn{position:relative;font-size:0;width:26px;height:26px}
body.nav-open .menu-btn::before,body.nav-open .menu-btn::after{content:'';position:absolute;left:50%;top:50%;width:36px;height:2px;background:#fff;border-radius:2px}
/* --tcmg-xdy is measured at open time so the X sits on the menu search field's centre */
body.nav-open .menu-btn::before{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(45deg)}
body.nav-open .menu-btn::after{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(-45deg)}.drawer.open{transform:none}.drawer-backdrop{position:fixed;inset:0;background:#08111dcc;z-index:99;display:none}.drawer-backdrop.open{display:block}.drawer .brand-name{color:white}.drawer-links{display:grid;gap:0;margin:30px auto;width:min(1180px,calc(100% - 44px))}.drawer-links a{padding:13px 0;border-bottom:1px solid #ffffff20;font-size:15px}.drawer-login{display:flex;align-items:center;justify-content:center;background:var(--gold);padding:14px;font-weight:800}.hero{background:linear-gradient(90deg,rgba(8,20,36,.91),rgba(8,20,36,.65)),url('<?php echo e($siteHeroImage); ?>') center/cover no-repeat;min-height:640px;display:flex;align-items:center;color:white;position:relative}.hero:after{content:'';position:absolute;bottom:0;right:0;width:34%;height:5px;background:var(--gold)}.hero-content{max-width:780px;padding:95px 0}.eyebrow{display:flex;align-items:center;gap:12px;color:var(--gold2);font-size:13px;font-weight:800;letter-spacing:.3px}.eyebrow:before{content:'';width:36px;height:1px;background:var(--gold)}h1,h2,h3,p{margin-top:0}.hero h1{font-size:clamp(34px,5vw,62px);line-height:1.35;margin:20px 0;font-weight:900;max-width:780px}.hero p{font-size:17px;line-height:2.1;color:#e3e7ed;max-width:700px}.hero-actions{display:flex;gap:13px;flex-wrap:wrap;margin-top:30px}.btn.light{background:transparent;border-color:#ffffff80;color:#fff}.stats{background:var(--navy);color:white}.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);padding:26px 0}.stat{padding:8px 28px;border-left:1px solid #ffffff20}.stat:last-child{border:0}.stat strong{display:block;color:var(--gold2);font-size:28px;font-weight:900}.stat span{font-size:12px;color:#d5dce5}.section{padding:90px 0}.section.soft{background:var(--paper)}.section.dark{background:var(--navy);color:white}.section-head{max-width:720px;margin-bottom:42px}.section-head.center{text-align:center;margin-left:auto;margin-right:auto}.section-head h2{font-size:clamp(27px,3.3vw,40px);line-height:1.5;color:var(--navy);margin:13px 0;font-weight:900}.dark .section-head h2{color:#fff}.section-head p{color:var(--muted);font-size:15px}.dark .section-head p{color:#c8d0da}.two-col{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center}.photo{min-height:410px;background:#d8d3c9;position:relative;overflow:hidden}.photo img{width:100%;height:100%;min-height:410px;object-fit:cover}.photo:after{content:'';position:absolute;inset:16px -16px -16px 16px;border:1px solid var(--gold);pointer-events:none}.checks{display:grid;gap:13px;margin:25px 0;padding:0;list-style:none}.checks li{position:relative;padding-right:27px;font-size:14px}.checks li:before{content:'✓';position:absolute;right:0;color:var(--gold);font-weight:900}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.card{background:white;border:1px solid var(--line);padding:28px;transition:.25s;min-height:210px}.card:hover{transform:translateY(-5px);box-shadow:0 18px 40px #17294312;border-color:#c9b18e}.card .num{font-family:var(--serif);font-size:32px;color:var(--gold);font-weight:bold}.card h3{font-size:19px;color:var(--navy);margin:12px 0}.card p{font-size:13px;color:var(--muted);margin:0}.card-link{display:inline-flex;margin-top:18px;color:var(--gold);font-weight:800;font-size:12px}.image-card{padding:0;overflow:hidden}.image-card img{width:100%;height:190px;object-fit:cover}.image-card .card-body{padding:22px}.feature-band{background:var(--navy2);color:white;padding:60px 0}.feature-band .container{display:flex;justify-content:space-between;gap:30px;align-items:center}.feature-band h2{font-size:29px;margin:0}.feature-band p{color:#d5dce5;margin:8px 0 0}.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.step{border-top:2px solid var(--gold);padding-top:20px}.step b{font-family:var(--serif);font-size:38px;color:var(--gold)}.step h3{color:var(--navy);font-size:18px}.step p{font-size:13px;color:var(--muted)}.people{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.person{background:#fff;border:1px solid var(--line);text-align:center;padding-bottom:20px}.person img{width:100%;height:250px;object-fit:cover;background:#e7e2d8}.person h3{margin:16px 0 0;color:var(--navy);font-size:17px}.person p{font-size:12px;color:var(--muted);margin:0}.article-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}.article-card{border:1px solid var(--line);background:white}.article-card img{width:100%;height:210px;object-fit:cover;background:#e7e2d8}.article-card .body{padding:22px}.article-card time{font-size:11px;color:var(--gold);font-weight:800}.article-card h3{font-size:17px;line-height:1.7;color:var(--navy);margin:10px 0}.article-card p{font-size:13px;color:var(--muted)}.offices{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.office{background:white;padding:25px;border:1px solid var(--line)}.office h3{color:var(--navy);margin-bottom:6px}.office p{font-size:13px;color:var(--muted);margin:0}.faq{max-width:850px;margin:auto}.faq details{border-bottom:1px solid var(--line);padding:18px 0}.faq summary{cursor:pointer;font-weight:800;color:var(--navy);list-style:none;display:flex;justify-content:space-between}.faq summary:after{content:'+';color:var(--gold);font-size:22px}.faq details[open] summary:after{content:'−'}.faq p{margin:12px 0 0;color:var(--muted);font-size:14px}.contact{display:grid;grid-template-columns:.8fr 1.2fr;gap:45px}.contact-info{background:var(--navy);color:white;padding:34px}.contact-info h3{font-size:24px}.contact-info p{color:#d3dbe5;font-size:14px}.contact-form{display:grid;grid-template-columns:1fr 1fr;gap:15px}.contact-form label{font-size:12px;font-weight:800;color:var(--navy)}.contact-form input,.contact-form select,.contact-form textarea{display:block;width:100%;margin-top:6px;padding:12px;border:1px solid var(--line);background:#fff;font:inherit;font-size:13px}.contact-form .full{grid-column:1/-1}.footer{background:#0b1729;color:white;padding:55px 0 20px}.footer-grid{display:grid;grid-template-columns:1.3fr 1fr 1fr 1fr;gap:35px}.footer h4{color:var(--gold2);margin:0 0 15px}.footer p,.footer a{font-size:12px;color:#c5ced9}.footer-links{display:grid;gap:8px}.copyright{border-top:1px solid #ffffff20;margin-top:35px;padding-top:17px;font-size:11px;color:#9da9b8}.page-hero{background:linear-gradient(90deg,#101d32ed,#101d32c9),url('<?php echo e($siteHeroImage); ?>') center/cover; color:white;padding:85px 0}.page-hero h1{font-size:42px;margin:10px 0}.page-hero p{color:#d8dfe8;max-width:760px}.page-content{padding:65px 0 90px}.content-section{padding:25px 0;border-bottom:1px solid var(--line);max-width:900px}.content-section h2{color:var(--navy);font-size:23px}.content-section p,.content-section li{color:var(--muted);font-size:15px}.content-section ul{padding-right:22px}.article-detail{max-width:900px;margin:auto}.article-detail .cover{width:100%;max-height:440px;object-fit:cover;margin-bottom:25px}.article-detail h1{font-size:34px;line-height:1.6;color:var(--navy)}.article-detail .meta{color:var(--gold);font-size:12px;margin-bottom:25px}.article-detail p{font-size:16px;color:#4f5b6c;line-height:2.2}.article-detail h2{color:var(--navy);margin-top:35px}.mobile-login{display:none}
@media(max-width:1050px){.navlinks{display:none}.nav{height:76px}.drawer-top{height:76px}.nav-sep{display:none}.brand-name{display:none}.nav{gap:12px}.mobile-login{display:inline-flex}.nav-actions>.btn{display:none}.hero{min-height:570px}.grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:700px){.container{width:min(100% - 30px,1180px)}.topline .container{font-size:10px}.hero{min-height:600px}.hero-content{padding:70px 0}.hero h1{font-size:34px}.hero p{font-size:14px}.stats-grid{grid-template-columns:repeat(2,1fr);gap:12px}.stat{padding:10px 12px}.stat:nth-child(2){border:0}.section{padding:62px 0}.two-col,.contact{grid-template-columns:1fr;gap:30px}.grid,.people,.article-grid,.offices{grid-template-columns:1fr}.steps{grid-template-columns:1fr 1fr}.feature-band .container{display:block}.feature-band .btn{margin-top:20px}.footer-grid{grid-template-columns:1fr 1fr}.contact-form{grid-template-columns:1fr}.contact-form .full{grid-column:auto}.page-hero{padding:65px 0}.page-hero h1{font-size:32px}.article-detail h1{font-size:27px}}

/* full-screen menu: their own component markup and class names, this page's bar */
.tcmg-mobile-menu{--main:#0d152c;--font:#fff;position:fixed;inset:0;z-index:9990;background:#0d152c;overflow:auto;transform:translateX(100%);visibility:hidden;transition:transform .6s cubic-bezier(.4,0,.2,1),visibility .6s;display:block;padding:0}
.tcmg-mobile-menu.open{transform:none;visibility:visible}

/* Menu open: the page behind is frozen so only the panel scrolls, and the page
   is put back exactly where it was when the panel closes. */
body.tcmg-scroll-lock{overflow:hidden!important;overscroll-behavior:none;padding-inline-end:var(--tcmg-sbw,0px)}
body.tcmg-menu-open .tcmg-mobile-menu{z-index:10001}
body.tcmg-menu-open .header{pointer-events:none}
/* the close X lives inside the panel, so it scrolls up with the panel's content */
.tcmg-panel-close{position:absolute;display:grid;place-items:center;background:none;border:0;padding:0;cursor:pointer;z-index:5}
.tcmg-panel-close::before,.tcmg-panel-close::after{content:'';position:absolute;left:50%;top:50%;width:36px;height:2px;background:#fff;border-radius:2px}
.tcmg-panel-close::before{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(45deg)}
.tcmg-panel-close::after{transform:translate(-50%,-50%) translateY(var(--tcmg-xdy,0px)) rotate(-45deg)}
.tcmg-mobile-close{display:none!important}
body.tcmg-menu-open .menu-btn,body.nav-open .menu-btn{opacity:0!important;visibility:hidden!important;pointer-events:none!important}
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
body.tcmg-menu-open .header{z-index:10000;background:transparent;border-bottom-color:transparent;backdrop-filter:none;-webkit-backdrop-filter:none}
body.tcmg-menu-open .topline,body.tcmg-menu-open .header .brand{opacity:0;pointer-events:none}
body.tcmg-menu-open .header .navlinks,body.tcmg-menu-open .header .nav-sep,body.tcmg-menu-open .header .lang{opacity:0;pointer-events:none}
body.tcmg-menu-open .header .nav-actions > *:not(.menu-btn){opacity:0;pointer-events:none}
body.tcmg-menu-open .tcmg-grow{padding-inline-end:90px}
.tcmg-mobile-menu .SideNav_top__DM8Zc{padding-inline-end:90px}
body.tcmg-menu-open .SideNavMob_header__dxHtH{padding-inline-end:56px}
.tcmg-bar-search{display:grid;place-items:center;background:none;border:0;padding:0;cursor:pointer;width:26px;height:26px;flex:0 0 auto}
.tcmg-bar-search img{width:24px;height:24px;display:block}
.nav-actions .tcmg-bar-search-m{display:none}
@media(max-width:1050px){.nav-actions .tcmg-bar-search-m{display:grid}.tcmg-bar-search-m img{width:22px;height:22px}}
.SideNav_logo__AAzFy img,.tcmg-menu-mob .SideNavMob_header__dxHtH img{object-fit:contain}
/* their menu background patterns: wide on the content column, narrow on the side column and on the mobile overlay */
.tcmg-mobile-menu .SideNav_content____PU8{position:relative;z-index:0}
.tcmg-mobile-menu .SideNav_content____PU8::before{content:"";position:absolute;top:0;left:0;right:0;bottom:0;background-image:url('<?php echo e(asset('images/menu/sideleftpattern.svg')); ?>');background-size:cover;background-repeat:no-repeat;width:100%;height:100%;opacity:.2;z-index:-1}
.tcmg-mobile-menu .SideNav_side__zTuxJ{position:relative;z-index:0}
.tcmg-mobile-menu .SideNav_side__zTuxJ::before{content:"";position:absolute;top:0;left:0;right:0;bottom:0;background-image:url('<?php echo e(asset('images/menu/siderightpattern.svg')); ?>');background-size:cover;background-repeat:no-repeat;width:100%;height:100%;opacity:.2;z-index:-1}
.tcmg-mobile-menu .SideNavMob_sideNav__4E3Xm{z-index:0}
.tcmg-mobile-menu .SideNavMob_sideNav__4E3Xm::before{content:"";position:absolute;top:0;left:0;right:0;bottom:0;background-image:url('<?php echo e(asset('images/menu/siderightpattern.svg')); ?>');background-size:cover;background-repeat:no-repeat;opacity:.2;z-index:-1}

/* Bar background and scroll state, measured from the original site:
   transparent at the top so the hero shows through, then their dark state
   past 40px with a 0.3s transition. Layout, sizes and colours are unchanged. */
:root{--tcmg-barh:89px}
@media(max-width:1240px){:root{--tcmg-barh:77px}}
.header{background:transparent;backdrop-filter:none;-webkit-backdrop-filter:none;box-shadow:none;border-bottom-color:transparent;
 transition:background-color .3s, box-shadow .3s, backdrop-filter .3s, -webkit-backdrop-filter .3s}
.header.tcmg-bar-dark{background-color:rgba(13,21,44,.808);backdrop-filter:blur(50px);-webkit-backdrop-filter:blur(50px);box-shadow:0 4px 20px rgba(0,0,0,.1)}
.page-hero{margin-top:calc(-1 * var(--tcmg-barh));padding-top:calc(85px + var(--tcmg-barh))}
@media(max-width:700px){.page-hero{padding-top:calc(65px + var(--tcmg-barh))}}

/* Inline bar search, measured from the original site: the field takes the place
   of the links, the magnifier becomes the close X, everything else stays put. */
.tcmg-searchwrap{display:none;position:absolute;right:0;top:50%;transform:translateY(-50%);z-index:2}
body.tcmg-bar-searchopen .tcmg-searchwrap{display:block}
body.tcmg-bar-searchopen .Nav_menu__wS9Y3,
body.tcmg-bar-searchopen .navlinks{position:relative}
/* the links keep their space so the X and فروعنا do not move: they only go invisible */
body.tcmg-bar-searchopen .navlinks > a:not(:last-of-type){visibility:hidden}
.tcmg-search{position:relative;height:47px;display:flex;align-items:center}
.tcmg-search input{width:100%;height:47px;box-sizing:border-box;background:transparent;outline:none;border:1px solid rgba(255,255,255,.45);border-radius:10px;padding:10px 40px 10px 20px;
 font-family:"janna reg",sans-serif;font-size:18px;font-weight:400;line-height:27px;color:#fff;text-align:right}
.tcmg-search input::placeholder{color:#9ca3af;opacity:1}
.tcmg-bar-search img[src*="close.svg"]{width:26px;height:26px;max-width:none;transform:scale(1.2308)}
.tcmg-search .tcmg-search-ico{position:absolute;right:14px;top:50%;transform:translateY(-50%);width:20px;height:20px;pointer-events:none}
@media(max-width:1240px){.tcmg-searchwrap{width:100%}}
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
.tcmg-searchwrap--bar{position:absolute;top:0;bottom:0;right:14px;left:14px;display:none;align-items:center;gap:12px;z-index:4}
body.tcmg-bar-searchopen .tcmg-searchwrap--bar{display:flex}
.tcmg-searchwrap--bar .tcmg-search{flex:1 1 auto;height:47px;min-width:0}
.tcmg-searchwrap--bar .tcmg-search input{padding:10px 40px 10px 16px}
.tcmg-search-x{flex:0 0 auto;width:32px;height:32px;display:flex;align-items:center;justify-content:center;background:none;border:0;padding:0;cursor:pointer}
.tcmg-search-x img{width:32px;height:32px;max-width:none;display:block}
@media(max-width:1240px){
 body.tcmg-bar-searchopen .nav > *,
 body.tcmg-bar-searchopen .Nav_nav__o8sSc > *{visibility:hidden}
 body.tcmg-bar-searchopen .tcmg-searchwrap--bar,
 body.tcmg-bar-searchopen .tcmg-searchwrap--bar *{visibility:visible}
}
</style>
<link rel="stylesheet" href="<?php echo e(asset('css/tcmg-type.css') . '?v=' . (@filemtime(public_path('css/tcmg-type.css')) ?: 1)); ?>">
<?php echo $__env->yieldPushContent('styles'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/tcmg-ltr.css') . '?v=' . (@filemtime(public_path('css/tcmg-ltr.css')) ?: 1)); ?>">
</head>
<body class="tcmg-pub <?php echo $__env->yieldContent('body_class'); ?>">
<div class="topline"><div class="container"><span>المجموعة التجارية والبحرية للمحاماة · منذ 1986</span><span><a href="tel:+201276299998">+20 127 629 9998</a> &nbsp; | &nbsp; <a href="mailto:contact@tcmglaw.com">contact@tcmglaw.com</a></span></div></div>
<header class="header"><div class="container nav">
<a class="brand" href="<?php echo e(route('public.home')); ?>"><img class="brand-logo" src="<?php echo e($siteLogo); ?>" alt="TCMG Law Firm" loading="eager"><span class="brand-name">المجموعة التجارية والبحرية<small>LAW FIRM · TCMG</small></span></a>
<nav class="navlinks"><a href="<?php echo e(route('public.page','about-us')); ?>">من نحن</a><a href="<?php echo e(route('public.page','legal-services')); ?>">الخدمات القانونية</a><a href="<?php echo e(route('public.page','practices')); ?>">الممارسات</a><a href="<?php echo e(route('public.page','sectors')); ?>">القطاعات</a><a href="<?php echo e(route('public.page','our-professionals')); ?>">خبراؤنا</a><a href="/business-registration">المستثمر الأجنبي</a><a href="<?php echo e(route('public.articles')); ?>">المقالات</a><button type="button" class="tcmg-bar-search" aria-label="بحث"><img src="<?php echo e(asset('images/menu/searchwhite.svg')); ?>" alt="" width="24" height="24"></button><a href="<?php echo e(route('public.page','offices')); ?>">فروعنا</a></nav><span class="nav-sep" aria-hidden="true"></span><span class="lang" aria-disabled="true">EN</span>
<div class="nav-actions"><a class="btn" href="<?php echo e(route('public.home')); ?>#contact">احجز استشارة</a><a class="btn mobile-login" href="<?php echo e(route('login')); ?>">تسجيل الدخول</a><button type="button" class="tcmg-bar-search tcmg-bar-search-m" aria-label="بحث"><img src="<?php echo e(asset('images/menu/searchwhite.svg')); ?>" alt="" width="22" height="22"></button><button class="menu-btn" id="menuOpen" aria-label="فتح القائمة">☰</button></div>
</div></header>
<?php echo $__env->make('partials.tcmg-menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->yieldContent('content'); ?>
<footer class="footer"><div class="container"><div class="footer-grid"><div><div class="brand"><span class="brand-mark">TC</span><span class="brand-name" style="color:white">المجموعة التجارية والبحرية<small>LAW FIRM · TCMG</small></span></div><p style="margin-top:20px">خدمات قانونية متكاملة للشركات والمستثمرين والأفراد منذ عام 1986.</p><a href="tel:+201276299998">+20 127 629 9998</a><br><a href="mailto:contact@tcmglaw.com">contact@tcmglaw.com</a></div><div><h4>خدماتنا</h4><div class="footer-links"><a href="<?php echo e(route('public.page','legal-services')); ?>">الخدمات القانونية</a><a href="<?php echo e(route('public.page','practices')); ?>">الممارسات</a><a href="<?php echo e(route('public.page','sectors')); ?>">القطاعات</a><a href="/business-registration">المستثمر الأجنبي</a></div></div><div><h4>عن المجموعة</h4><div class="footer-links"><a href="<?php echo e(route('public.page','about-us')); ?>">من نحن</a><a href="<?php echo e(route('public.page','our-professionals')); ?>">خبراؤنا</a><a href="<?php echo e(route('public.page','offices')); ?>">فروعنا</a><a href="<?php echo e(route('public.page','join-us')); ?>">انضم إلينا</a></div></div><div><h4>الموارد</h4><div class="footer-links"><a href="<?php echo e(route('public.articles')); ?>">المقالات القانونية</a><a href="<?php echo e(route('public.page','privacy-policy')); ?>">سياسة الخصوصية</a><a href="<?php echo e(route('public.home')); ?>#contact">احجز استشارة</a><a href="<?php echo e(route('login')); ?>">تسجيل الدخول</a></div></div></div><div class="copyright">جميع حقوق النشر محفوظة للمجموعة التجارية والبحرية للمحاماة © 2019–2026</div></div></footer>
<script>
document.addEventListener('DOMContentLoaded',function(){
 const menu=document.getElementById('tcmgMobileMenu');
 const button=document.getElementById('menuOpen');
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
 function closeMenu(){if(menu){menu.classList.remove('open');menu.setAttribute('aria-hidden','true');}document.body.classList.remove('tcmg-menu-open','nav-open');unlockScroll();}
 // the close X is 32x32, centred on the menu's search field
 function tcmgAlignMenuX(){
  if(!button||!menu) return 0;
  var f=null;
  menu.querySelectorAll('input[type="text"],input[type="search"]').forEach(function(el){if(!f&&el.getBoundingClientRect().height>0) f=el;});
  var dy=0;
  if(f){var fr=f.getBoundingClientRect(), br=button.getBoundingClientRect();
   if(fr.height>0&&br.height>0) dy=Math.round(((fr.top+fr.bottom)/2-(br.top+br.bottom)/2)*10)/10;}
  button.style.setProperty('--tcmg-xdy',dy+'px');
  positionPanelX(dy);
  return dy;
 }
 /* the panel's own close X sits exactly where the bar's X is, then scrolls with the panel */
 function positionPanelX(dy){
  var px=menu?menu.querySelector('.tcmg-panel-close'):null;
  if(!px||!button) return;
  var br=button.getBoundingClientRect();
  px.style.width=br.width+'px'; px.style.height=br.height+'px';
  px.style.left=br.left+'px'; px.style.top=(br.top+menu.scrollTop)+'px';
  px.style.setProperty('--tcmg-xdy',(dy||0)+'px');
 }
 window.addEventListener('resize',function(){if(menu&&menu.classList.contains('open')) tcmgAlignMenuX();});
 if(button&&menu){button.addEventListener('click',function(){if(menu.classList.contains('open')){closeMenu();return;}menu.classList.add('open');menu.setAttribute('aria-hidden','false');document.body.classList.add('tcmg-menu-open','nav-open');tcmgAlignMenuX();});}

 if(menu){menu.addEventListener('click',function(e){if(e.target===menu)closeMenu();});menu.querySelectorAll('a').forEach(function(a){a.addEventListener('click',closeMenu);});
  var panelClose=menu.querySelector('.tcmg-panel-close');
  if(panelClose){panelClose.addEventListener('click',function(e){e.preventDefault();e.stopPropagation();closeMenu();});}}
 // bar background on scroll: transparent at the top, their dark state past 40px
 var tcmgBar=document.querySelector('header.header');
 if(tcmgBar){
  var tcmgBarState=function(){tcmgBar.classList.toggle('tcmg-bar-dark', window.scrollY>40);};
  tcmgBarState();
  window.addEventListener('scroll',tcmgBarState,{passive:true});
 }

// inline bar search: the field takes the links' place, the magnifier turns into the X
 (function(){
  var bar=null,wrap=null,btnEl=null,normalIcon='',wrapBar=null;
  var closeIcon='<img src="/images/menu/close.svg" alt="" width="26" height="26">';
  function ensure(){
   bar=bar||document.querySelector('nav.Nav_nav__o8sSc')||document.querySelector('header.header');
   if(!bar) return false;
   var host=bar.querySelector('.Nav_menu__wS9Y3')||bar.querySelector('.navlinks');
   if(!host) return false;
   if(!wrap||!wrap.isConnected){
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
   if(w>120) wrap.style.width=w+'px';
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
<script src="<?php echo e(asset('js/tcmg-nav.js') . '?v=' . (@filemtime(public_path('js/tcmg-nav.js')) ?: 1)); ?>" defer></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
<?php echo $__env->make('partials.cookies', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('partials.contact-widget', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<script>
(function(){
  function upd(){ document.querySelectorAll('.swiper').forEach(function(sw){ if(sw.swiper&&sw.swiper.update){ try{sw.swiper.update();}catch(e){} } }); }
  window.addEventListener('load',function(){ setTimeout(upd,250); setTimeout(upd,1200); });
  document.addEventListener('DOMContentLoaded',function(){ setTimeout(upd,600); });
})();
</script>
<style>
/* شريط السكرول: لون الموقع بتاعنا في كل صفحات الموقع، مش لون الأصل */
html,body,*{scrollbar-color:#2b3b57 #0d152c;scrollbar-width:thin}
html::-webkit-scrollbar,*::-webkit-scrollbar{background:#0d152c}
html::-webkit-scrollbar-track,*::-webkit-scrollbar-track{background:#0d152c!important}
html::-webkit-scrollbar-thumb,*::-webkit-scrollbar-thumb{background:#2b3b57!important;border-radius:10px;border:2px solid #0d152c}
html::-webkit-scrollbar-thumb:hover,*::-webkit-scrollbar-thumb:hover{background:#3a4e70!important}
html::-webkit-scrollbar-corner,*::-webkit-scrollbar-corner{background:#0d152c}
</style>
<?php echo $__env->make('partials.qa-fixes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body></html>
<?php /**PATH C:\xampp\htdocs\tcmg\resources\views/layouts/public.blade.php ENDPATH**/ ?>