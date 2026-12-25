@extends('layouts.public-home-reference')
@section('title', __('join-us.title'))
@section('meta_description', __('join-us.meta'))
@section('content')
<link rel="stylesheet" href="@vasset('site-reference/1e29b7f28235f968.css')">
<link rel="stylesheet" href="@vasset('site-reference/664027a1e466bacd.css')">
<link rel="stylesheet" href="@vasset('site-reference/fb9a9af3f6f81ba5.css')">
<link rel="stylesheet" href="@vasset('site-reference/63395d65874b1668.css')">
<link rel="stylesheet" href="@vasset('site-reference/b33b1580a97d616f.css')">
<link rel="stylesheet" href="@vasset('site-reference/ef46db3751d8e999.css')">
<link rel="stylesheet" href="@vasset('site-reference/9bc1ffd3896e0178.css')">
<link rel="stylesheet" href="@vasset('site-reference/eeac754776ebfbfa.css')">
<link rel="stylesheet" href="@vasset('site-reference/2e85c571399b9690.css')">
<link rel="stylesheet" href="@vasset('site-reference/0c08578987d81386.css')">
<link rel="stylesheet" href="@vasset('site-reference/97bd8f037969ff3a.css')">
<link rel="stylesheet" href="@vasset('css/tcmg-legal.css')">
<nav class="Nav_nav__o8sSc Nav_transparent__9icSl" dir="rtl"><a aria-label="TCMG الصفحة الرئيسية" class="Nav_logo__98dCe" href="/"><img alt="شعار TCMG مكتب محاماة في مصر" decoding="async" fetchpriority="high" height="70" src="{{ asset('images/tcmg-logo.png') }}" style="color:transparent" width="200"/></a><div class="Nav_menu__wS9Y3"><a href="/about-us">من نحن</a><a href="/legal-services">الخدمات القانونية</a><a href="/practices">الممارسات</a><a href="/sectors">القطاعات</a><a href="/our-professionals">خبراؤنا</a><a href="/#desks">المستثمر الأجنبي</a><a href="/news-insights">المقالات</a><span aria-hidden="true" class="Nav_indicator__lIdmm" style="transform: translateX(0px); width: 56px; opacity: 0;"></span></div><div class="Nav_side__EwZt9"><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_hideM__GYUxT" type="button"><svg fill="none" height="24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M21.11 21.11 16.5 16.5m0 0a8.495 8.495 0 0 0-2.756-13.853 8.494 8.494 0 1 0 2.755 13.852" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg></button><a class="Nav_hideM__GYUxT" href="/offices">فروعنا</a><span class="Nav_sep__d7qGq Nav_hideM__GYUxT">|</span><a aria-disabled="true">EN</a><a class="Nav_ctaMini__sNsKM" href="/#contact">احجز استشارة</a><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_showM___1Ty8" type="button"><img alt="" decoding="async" height="22" loading="lazy" src="{{ asset('images/menu/searchwhite.svg') }}" style="color:transparent" width="22"/></button><button aria-expanded="false" aria-label="القائمة" class="Nav_iconBtn__C1GLi" type="button"><img alt="" decoding="async" height="26" loading="lazy" src="{{ asset('images/menu/hamburger.svg') }}" style="color:transparent" width="26"/></button></div></nav>
<main><div class="page_joinPage__WJlIi"><section class="page_hero__4MuYK text-right"><h1>{{ __('join-us.k001') }}</h1><p>{{ __('join-us.k002') }}</p></section><div class="page_links__Z_EW7 text-right"><a class="" href="/internship">{{ __('join-us.k003') }}</a><a class="" href="/careers">{{ __('join-us.k004') }}</a><a class="" href="/protocol">{{ __('join-us.k005') }}</a></div><section class="page_about__Y5abK text-right"><div class="page_parent__EeFEK"><div><h2>{{ __('join-us.k006') }}</h2><p>{{ __('join-us.k007') }}<!-- --> <a class="underline" href="/our-professionals">{{ __('join-us.k008') }}</a> <!-- -->{{ __('join-us.k009') }}</p><p class="page_child3__pDznh">{{ __('join-us.k010') }}</p><span class="page_linkContainer__o_N2Q"><a class="link" href="/about-us">{{ __('join-us.k011') }}<img alt="{{ __('join-us.k012') }}" loading="lazy" width="20" height="20" decoding="async" data-nimg="1" class="" style="color:transparent"  src="/assets/icons/joinus/arrow-left.png"/></a></span><img alt="{{ __('join-us.k013') }}" loading="lazy" width="100" height="100" decoding="async" data-nimg="1" class="page_img__C54gw" style="color:transparent"  src="/assets/images/joinus/bottomL.png"/></div><img alt="{{ __('join-us.k014') }}" loading="lazy" width="140" height="100" decoding="async" data-nimg="1" class="page_img__C54gw" style="color:transparent" src="/assets/images/joinus/topL.svg"/></div></section><section class="page_swiperOne__um7wl text-right"><h2>{{ __('join-us.k015') }}</h2><p>{{ __('join-us.k016') }}</p><div class="swiper" style="--swiper-navigation-color:#fff;--swiper-pagination-color:#fff;--swiper-pagination-bullet-width:12px;--swiper-pagination-bullet-height:12px"><div class="swiper-wrapper"><div class="swiper-slide page_swiperSlide__WTtRy"><div class="page_parent__NpGZW"><div class="page_content__kNY5r"><h3>{{ __('join-us.k017') }}</h3><p>{{ __('join-us.k018') }}<!-- --> <a class="underline" href="{{ app()->getLocale() === 'en' ? '/protocol' : 'https://tcmglaw.com/internship' }}">{{ __('join-us.k019') }}</a> <!-- -->{{ __('join-us.k020') }}</p></div><img alt="{{ __('join-us.k021') }}" loading="lazy" width="150" height="160" decoding="async" data-nimg="1" style="color:transparent"  src="{{ app()->getLocale() === 'en' ? '/assets/images/joinus/topleftL.png' : '/assets/images/joinus/toprightL.png' }}"/></div></div><div class="swiper-slide page_swiperSlide__WTtRy"><div class="page_parent__NpGZW"><div class="page_content__kNY5r"><h3>{{ __('join-us.k022') }}</h3><p>{{ __('join-us.k023') }}</p></div><img alt="{{ __('join-us.k024') }}" loading="lazy" width="150" height="160" decoding="async" data-nimg="1" style="color:transparent"  src="{{ app()->getLocale() === 'en' ? '/assets/images/joinus/bottomL.png' : '/assets/images/joinus/topleftL.png' }}"/></div></div><div class="swiper-slide page_swiperSlide__WTtRy"><div class="page_parent__NpGZW"><div class="page_content__kNY5r"><h3>{{ __('join-us.k025') }}</h3><p>{{ __('join-us.k026') }}<!-- --> <a class="underline" href="{{ app()->getLocale() === 'en' ? 'https://tcmglaw.com/internship' : '/careers' }}">{{ __('join-us.k027') }}</a> <!-- -->{{ __('join-us.k028') }}</p></div><img alt="{{ __('join-us.k029') }}" loading="lazy" width="150" height="160" decoding="async" data-nimg="1" style="color:transparent"  src="{{ app()->getLocale() === 'en' ? '/assets/images/joinus/toprightL.png' : '/assets/images/joinus/bottomL.png' }}"/></div></div></div><div class="swiper-pagination"></div></div></section><section class="page_values__rrSLQ text-right"><div class="page_topContent__rYG4_"><h2>{{ __('join-us.k030') }}</h2><p>{{ __('join-us.k031') }}</p></div><div class="page_accordionParent__s9JIq"><div><div class="page_accordionItem__TzwJ3"><div class="page_accordionItemHeader__jDZwM"><div class="page_headerContent__MqpSB"><div class=""><img alt="{{ __('join-us.k032') }}" loading="lazy" width="60" height="40" decoding="async" data-nimg="1" style="color:transparent" src="/assets/icons/joinus/file-8074372a.svg"/></div><span class="text-2xl">{{ __('join-us.k033') }}</span></div><img alt="{{ __('join-us.k034') }}" loading="lazy" width="11" height="6" decoding="async" data-nimg="1" class="page_accordionArrowIcon__8PGAl " style="color:transparent"  src="/assets/icons/strategicrelations/arrow-down.png"/></div><div class="page_accordionContent__bzJB3 "><p>{{ __('join-us.k035') }}</p><img alt="{{ __('join-us.k036') }}" loading="lazy" width="11" height="6" decoding="async" data-nimg="1" class="self-center m-8 rotate-180" style="color:transparent"  src="/assets/icons/strategicrelations/ep_arrow-down-bold.png"/></div></div></div><div><div class="page_accordionItem__TzwJ3"><div class="page_accordionItemHeader__jDZwM"><div class="page_headerContent__MqpSB"><div class=""><img alt="{{ __('join-us.k037') }}" loading="lazy" width="60" height="40" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/icons/joinus/file-273309c0.png"/></div><span class="text-2xl">{{ __('join-us.k038') }}</span></div><img alt="{{ __('join-us.k039') }}" loading="lazy" width="11" height="6" decoding="async" data-nimg="1" class="page_accordionArrowIcon__8PGAl " style="color:transparent"  src="/assets/icons/strategicrelations/arrow-down.png"/></div><div class="page_accordionContent__bzJB3 "><p>{{ __('join-us.k040') }}</p><img alt="{{ __('join-us.k041') }}" loading="lazy" width="11" height="6" decoding="async" data-nimg="1" class="self-center m-8 rotate-180" style="color:transparent"  src="/assets/icons/strategicrelations/ep_arrow-down-bold.png"/></div></div></div><div><div class="page_accordionItem__TzwJ3"><div class="page_accordionItemHeader__jDZwM"><div class="page_headerContent__MqpSB"><div class=""><img alt="{{ __('join-us.k042') }}" loading="lazy" width="60" height="40" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/icons/joinus/file-5584c8ce.png"/></div><span class="text-2xl">{{ __('join-us.k043') }}</span></div><img alt="{{ __('join-us.k044') }}" loading="lazy" width="11" height="6" decoding="async" data-nimg="1" class="page_accordionArrowIcon__8PGAl " style="color:transparent"  src="/assets/icons/strategicrelations/arrow-down.png"/></div><div class="page_accordionContent__bzJB3 "><p>{{ __('join-us.k045') }}<!-- --> <a class="underline" href="/legal-services">{{ __('join-us.k046') }}</a> <!-- -->{{ __('join-us.k047') }}</p><img alt="{{ __('join-us.k048') }}" loading="lazy" width="11" height="6" decoding="async" data-nimg="1" class="self-center m-8 rotate-180" style="color:transparent"  src="/assets/icons/strategicrelations/ep_arrow-down-bold.png"/></div></div></div><div><div class="page_accordionItem__TzwJ3"><div class="page_accordionItemHeader__jDZwM"><div class="page_headerContent__MqpSB"><div class=""><img alt="{{ __('join-us.k049') }}" loading="lazy" width="60" height="40" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/icons/joinus/file-5172b698.png"/></div><span class="text-2xl">{{ __('join-us.k050') }}</span></div><img alt="{{ __('join-us.k051') }}" loading="lazy" width="11" height="6" decoding="async" data-nimg="1" class="page_accordionArrowIcon__8PGAl " style="color:transparent"  src="/assets/icons/strategicrelations/arrow-down.png"/></div><div class="page_accordionContent__bzJB3 "><p>{{ __('join-us.k052') }}</p><img alt="{{ __('join-us.k053') }}" loading="lazy" width="11" height="6" decoding="async" data-nimg="1" class="self-center m-8 rotate-180" style="color:transparent"  src="/assets/icons/strategicrelations/ep_arrow-down-bold.png"/></div></div></div></div></section><section class="page_startInternship__C5HOs text-right"><div class="page_parent__PjkHl"><div class="page_content__tNmRM"><h2>{{ __('join-us.k054') }}</h2><p>{{ __('join-us.k055') }}</p></div><div class="page_imgContainer__1n_vo"><img alt="{{ __('join-us.k056') }}" loading="lazy" width="150" height="140" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/joinus/topleftL.png"/><img alt="{{ __('join-us.k057') }}" loading="lazy" width="150" height="140" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/joinus/bottomL.png"/></div></div><span class="page_linkContainer__MVESi"><a class="link" href="/internship">{{ __('join-us.k058') }}<img alt="{{ __('join-us.k059') }}" loading="lazy" width="20" height="20" decoding="async" data-nimg="1" class="" style="color:transparent"  src="/assets/icons/joinus/arrow-left.png"/></a></span></section><section class="flex flex-col gap-10"><div class=" flex items-center justify-between gap-28 w-full"><div class="flex flex-col gap-8 "><h2>{{ __('join-us.k060') }}</h2><p>{{ __('join-us.k061') }}</p></div><div class="sm:block hidden px-10 "><img alt="{{ __('join-us.k062') }}" loading="lazy" width="400" height="401" decoding="async" data-nimg="1" style="color:transparent" src="/assets/images/joinus/line.svg"/></div></div><span class="page_link__WqxIO"><a class="link self-start w-fit" href="/careers">{{ __('join-us.k063') }}<img alt="{{ __('join-us.k064') }}" loading="lazy" width="20" height="20" decoding="async" data-nimg="1" class="" style="color:transparent"  src="/assets/icons/joinus/arrow-left.png"/></a></span></section><section><div class="page_jobOpportunities__apfoh text-right"><div class="page_right__CMrzn"><h2>{{ __('join-us.k065') }}</h2><p>{{ __('join-us.k066') }}</p></div><div class="page_left__cp7_M"><div class="hidden md:block w-[88%]"><div class="swiper mySwiper"><div class="swiper-wrapper"><div class="swiper-slide page_swiperSlide__irM6s" style="transition:0.3s"><div class="page_content__NS0nU"><img alt="{{ __('join-us.k067') }}" loading="lazy" width="364" height="295" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/join-us/file-d7bfcd58.png"/><p class="page_jobTitle__yBPf0">{{ __('join-us.k068') }}</p></div></div><div class="swiper-slide page_swiperSlide__irM6s" style="transition:0.3s"><div class="page_content__NS0nU"><img alt="{{ __('join-us.k069') }}" loading="lazy" width="364" height="295" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/join-us/file-d04ebdb1.png"/><p class="page_jobTitle__yBPf0">{{ __('join-us.k070') }}</p></div></div><div class="swiper-slide page_swiperSlide__irM6s" style="transition:0.3s"><div class="page_content__NS0nU"><img alt="{{ __('join-us.k071') }}" loading="lazy" width="364" height="295" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/join-us/file-6ed82716.png"/><p class="page_jobTitle__yBPf0">{{ __('join-us.k072') }}</p></div></div><div class="swiper-slide page_swiperSlide__irM6s" style="transition:0.3s"><div class="page_content__NS0nU"><img alt="{{ __('join-us.k073') }}" loading="lazy" width="364" height="295" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/join-us/file-73f64ce7.png"/><p class="page_jobTitle__yBPf0">{{ __('join-us.k074') }}</p></div></div></div><div class="swiper-pagination"></div></div></div><div class="block md:hidden w-full"><div class="swiper mySwiper"><div class="swiper-wrapper"><div class="swiper-slide page_swiperSlide__irM6s" style="transition:0.3s"><div class="page_content__NS0nU"><img alt="{{ __('join-us.k075') }}" loading="lazy" width="364" height="295" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/join-us/file-d7bfcd58.png"/><p class="page_jobTitle__yBPf0">{{ __('join-us.k076') }}</p></div></div><div class="swiper-slide page_swiperSlide__irM6s" style="transition:0.3s"><div class="page_content__NS0nU"><img alt="{{ __('join-us.k077') }}" loading="lazy" width="364" height="295" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/join-us/file-d04ebdb1.png"/><p class="page_jobTitle__yBPf0">{{ __('join-us.k078') }}</p></div></div><div class="swiper-slide page_swiperSlide__irM6s" style="transition:0.3s"><div class="page_content__NS0nU"><img alt="{{ __('join-us.k079') }}" loading="lazy" width="364" height="295" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/join-us/file-6ed82716.png"/><p class="page_jobTitle__yBPf0">{{ __('join-us.k080') }}</p></div></div><div class="swiper-slide page_swiperSlide__irM6s" style="transition:0.3s"><div class="page_content__NS0nU"><img alt="{{ __('join-us.k081') }}" loading="lazy" width="364" height="295" decoding="async" data-nimg="1" style="color:transparent"  src="/assets/images/join-us/file-73f64ce7.png"/><p class="page_jobTitle__yBPf0">{{ __('join-us.k082') }}</p></div></div></div><div class="swiper-pagination"></div></div></div></div></div><span class="page_link__kdDVs"><a class="link" href="/offices">{{ __('join-us.k083') }}<img alt="{{ __('join-us.k084') }}" loading="lazy" width="20" height="20" decoding="async" data-nimg="1" class="" style="color:transparent"  src="/assets/icons/joinus/arrow-left.png"/></a></span></section><section class="page_ourJourney__8mBTF text-right"><div><h2>{{ __('join-us.k085') }}</h2><p>{{ __('join-us.k086') }}<!-- --> <a class="underline" href="https://tcmglaw.com/protocol">{{ __('join-us.k087') }}</a> <!-- -->{{ __('join-us.k088') }}</p><span class="page_linkContainer__RRQq2"><a class="link" href="/protocol">{{ __('join-us.k089') }}<img alt="{{ __('join-us.k090') }}" loading="lazy" width="20" height="20" decoding="async" data-nimg="1" class="" style="color:transparent"  src="/assets/icons/joinus/arrow-left.png"/></a></span></div></section></div></main>
<footer class="Footer_footer__pQtti"><div class="Footer_topSection__H15y8"><a href="/join-us"><h2>إنضم إلينا</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="50"/></a><a href="/legal-advice"><h2>الإستشارات القانونية</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="50"/></a></div><div class="Footer_midSection__uZNAB"><div class="Footer_left__F3Git"><ul><li class="Footer_boldLink__O_6qK">خدماتنا</li><li><a href="/legal-services">الخدمات القانونية</a></li><li><a href="/legal-advice">الاستشارات القانونية</a></li><li><a href="/establishing-companies">تأسيس الشركات</a></li><li><a href="/corporate">أعمال الشركات</a></li><li><a href="/practices">الممارسات</a></li><li><a href="/sectors">القطاعات</a></li><li><a href="/power-of-attorney">توكيل محامي</a></li><li><a href="/ask-a-lawyer">إسأل محامي</a></li></ul></div><div class="Footer_centerContainer__Lh2uX"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">من نحن</span><a href="/about-us">تعرف علينا</a><a href="/our-professionals">خبراؤنا</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">إنضم إلينا</span><a href="/join-us">إبدأ رحلتك معنا</a><a href="/internship">المتدربين</a><a href="/careers">المحامين</a><a href="/protocol">العلاقات العامة</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">أخبار ورؤي</span><a href="/news-insights">المقالات</a></div></div><div class="Footer_right__s6ko6"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">تواصل معنا</span><a href="/offices">الفروع</a></div><div class="Footer_social__cGivK"><span class="Footer_boldLink__O_6qK">تابعنا علي</span><div class="Footer_socialIcons__PPLhr"><a href="https://www.linkedin.com/company/tcmglawco" target="_blank"><img alt="LinkedIn Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/linkedin.svg') }}" style="color:transparent" width="25"/></a><a href="https://x.com/tcmglaw" target="_blank"><img alt="Twitter Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/x.svg') }}" style="color:transparent" width="25"/></a><a href="https://youtube.com/@tcmglaw" target="_blank"><img alt="YouTube Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/youtube.svg') }}" style="color:transparent" width="25"/></a><a href="https://www.instagram.com/tcmglaw" target="_blank"><img alt="Instagram Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/instgram.svg') }}" style="color:transparent" width="25"/></a><a href="https://www.facebook.com/tcmglaw" target="_blank"><img alt="Facebook Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/facebook.svg') }}" style="color:transparent" width="25"/></a></div></div></div></div><div class="Footer_centerLinks__IlzuP"><a href="/subscriptions"><span class="Footer_boldLink__O_6qK">إشترك</span></a><a href="/privacy-policy"><span class="Footer_boldLink__O_6qK">سياسة الخصوصية</span></a><a href="/sitemap.xml" target="blank"><span class="Footer_boldLink__O_6qK">خريطة الموقع</span></a></div><div class="Footer_info__uHPve"><p>تعد المجموعة التجارية والبحرية للمحاماة أكبر مكتب محاماة متكامل في تقديم الخدمات القانونية للأفراد والشركات.</p><p>جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027</p></div></footer>
<footer class="FooterMobile_footer__nR5df"><div class="FooterMobile_topIcons__xvFck"><a class="FooterMobile_mainLink__xvfVz" href="/join-us"><h2>إنضم إلينا</h2><img alt="Arrow Left" class="" decoding="async" height="16.36" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="16.36"/></a><a class="FooterMobile_mainLink__xvfVz" href="/legal-advice"><h2>الإستشارات القانونية</h2><img alt="Arrow Left" class="" decoding="async" height="16.36" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="16.36"/></a></div><div><div class="FooterMobile_bottomLinks__UcP3C"><ul><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">من نحن</span><ul><li><a href="/about-us">تعرف علينا</a></li><li><a href="/our-professionals">خبراؤنا</a></li></ul></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">خدماتنا</span><div class="FooterMobile_links__mS4Vx"><div><ul><li><a href="/legal-services">الخدمات القانونية</a></li><li><a href="/establishing-companies">تأسيس الشركات</a></li><li><a href="/practices">الممارسات</a></li><li><a href="/power-of-attorney">توكيل محامي</a></li></ul></div><div class="FooterMobile_leftLinks__qlha0"><ul><li><a href="/legal-advice">الاستشارات القانونية</a></li><li><a href="/corporate">أعمال الشركات</a></li><li><a href="/sectors">القطاعات</a></li><li><a href="/ask-a-lawyer">إسأل محامي</a></li></ul></div></div></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">إنضم إلينا</span><div class="FooterMobile_links__mS4Vx"><div><ul><li><a href="/join-us">إبدأ رحلتك معنا</a></li><li><a href="/careers">المحامين</a></li></ul></div><div class="FooterMobile_leftLinks__qlha0"><ul><li><a href="/internship">المتدربين</a></li><li><a href="/protocol">العلاقات العامة</a></li></ul></div></div></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">أخبار ورؤي</span><ul><li><a href="/news-insights">المقالات</a></li></ul></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">تواصل معنا</span><ul><li><a href="/offices">الفروع</a></li></ul></li></ul></div><div class="FooterMobile_social__alXaq"><span class="FooterMobile_boldLink__xb3cQ">تابعنا علي</span><div class="FooterMobile_socialIcons__9O30F"><a href="https://www.linkedin.com/company/tcmglawco" target="_blank"><img alt="LinkedIn Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/linkedin.svg') }}" style="color:transparent" width="25"/></a><a href="https://x.com/tcmglaw" target="_blank"><img alt="Twitter Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/x.svg') }}" style="color:transparent" width="25"/></a><a href="https://youtube.com/@tcmglaw" target="_blank"><img alt="YouTube Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/youtube.svg') }}" style="color:transparent" width="25"/></a><a href="https://www.instagram.com/tcmglaw" target="_blank"><img alt="Instagram Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/instgram.svg') }}" style="color:transparent" width="25"/></a><a href="https://www.facebook.com/tcmglaw" target="_blank"><img alt="Facebook Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/facebook.svg') }}" style="color:transparent" width="25"/></a></div></div></div><div class="FooterMobile_centerLinks__OVWoC"><a href="/subscriptions"><h2 class="FooterMobile_linkText__l6v0I">إشترك</h2></a><a href="/privacy-policy"><h2 class="FooterMobile_linkText__l6v0I">سياسة الخصوصية</h2></a><a href="/sitemap.xml" target="blank"><h2 class="FooterMobile_linkText__l6v0I">خريطة الموقع</h2></a></div><div class="FooterMobile_info__tyig8"><p>تعد المجموعة التجارية والبحرية للمحاماة أكبر مكتب محاماة متكامل في تقديم الخدمات القانونية للأفراد والشركات.</p><p>جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027</p></div></footer>
<div class="page_iconsChat__S3aq4 rtl"><div class="page_iconsChatOne__mtTNX"><img alt="chat icon" decoding="async" height="44" loading="lazy" src="{{ asset('site-reference/chat.svg') }}" style="color: transparent; cursor: pointer;" width="44"/></div></div>

<script>
/* سكشن خطوات التعاقد: الكورة البيضاء على الخط بتنوّر لما الخطوة توصل لمسافة 170 بكسل
   من أعلى الشاشة، وبتطفي تاني لو رجعت فوق — نفس سلوك الموقع الأصلي (مقيس 1440 و390). */
(function () {
    var TRIGGER = 170;
    function update() {
        var steps = document.querySelectorAll('[data-step]');
        for (var i = 0; i < steps.length; i++) {
            var ball = steps[i].querySelector('[class*=railBall]');
            if (!ball) continue;
            if (i === 0) { ball.style.opacity = '1'; continue; }
            ball.style.opacity = steps[i].getBoundingClientRect().top <= TRIGGER ? '1' : '0';
        }
    }
    function bind() {
        update();
        if (window.__tcmgTimelineBound) return;
        window.__tcmgTimelineBound = true;
        var ticking = false;
        window.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () { ticking = false; update(); });
        }, { passive: true });
        window.addEventListener('resize', update);
    }
    document.addEventListener('tcmg:page', bind);
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bind);
    else bind();
})();
</script>
<script>
/* العناصر القابلة للفتح في صفحة الخدمات: كروت الأرقام (4 مجموعات) + كروت القطاعات + الأسئلة الشائعة.
   كل مجموعة بتفتح عنصر واحد بس في نفس الوقت، والضغط على المفتوح بيقفله — زي موقعهم بالظبط. */
(function () {
    if (window.__tcmgLegalUI) return;
    window.__tcmgLegalUI = true;

    function closeSiblings(scope, sel, openCls) {
        Array.prototype.forEach.call(scope.querySelectorAll(sel), function (el) {
            el.classList.remove(openCls);
        });
    }

    document.addEventListener('click', function (e) {
        var t = e.target;
        if (!t || !t.closest) return;

        /* 1) كروت الخدمات المرقّمة */
        var cardBtn = t.closest('.servicePages_helpCard__bbuUL button');
        if (cardBtn) {
            var card = cardBtn.closest('.servicePages_helpCard__bbuUL');
            var grid = card.parentNode;
            var body = card.querySelector('.servicePages_chipBody__v5Zco');
            if (!body || !grid) return;
            var img = cardBtn.querySelector('img');
            var wasOpen = body.classList.contains('servicePages_helpOpen__PjOvl');
            Array.prototype.forEach.call(grid.querySelectorAll('.servicePages_chipBody__v5Zco'), function (b) {
                b.classList.remove('servicePages_helpOpen__PjOvl');
                b.removeAttribute('style');
                var holder = b.parentNode;
                if (!holder) return;
                var im = holder.querySelector('button img');
                if (im) im.classList.remove('servicePages_rotated__qxBZj');
                var bt = holder.querySelector('button');
                if (bt) bt.setAttribute('aria-expanded', 'false');
            });
            if (wasOpen) return;
            body.classList.add('servicePages_helpOpen__PjOvl');
            body.style.gridTemplateRows = '1fr';
            if (img) img.classList.add('servicePages_rotated__qxBZj');
            cardBtn.setAttribute('aria-expanded', 'true');
            return;
        }

        /* 2) كروت القطاعات */
        var chipHead = t.closest('.servicePages_chip__YXLdF .servicePages_chipHeader__rYp2x');
        if (chipHead) {
            var chip = chipHead.closest('.servicePages_chip__YXLdF');
            var wrap = chip.parentNode;
            if (!wrap) return;
            var wasOpenChip = chip.classList.contains('servicePages_chipOpen__dSHov');
            Array.prototype.forEach.call(wrap.querySelectorAll('.servicePages_chip__YXLdF'), function (c) {
                c.classList.remove('servicePages_chipOpen__dSHov');
                var bt = c.querySelector('button');
                if (bt) bt.setAttribute('aria-expanded', 'false');
            });
            if (wasOpenChip) return;
            chip.classList.add('servicePages_chipOpen__dSHov');
            chipHead.setAttribute('aria-expanded', 'true');
            return;
        }

        /* 3) الأسئلة الشائعة */
        var q = t.closest('.servicePages_faqQuestion__HOW7G');
        if (q) {
            var item = q.closest('.servicePages_faqItem__P_OyA');
            if (!item || !item.parentNode) return;
            var wasOpenFaq = item.classList.contains('servicePages_faqOpen__1yCue');
            Array.prototype.forEach.call(item.parentNode.querySelectorAll('.servicePages_faqItem__P_OyA'), function (it) {
                it.classList.remove('servicePages_faqOpen__1yCue');
                var bt = it.querySelector('button');
                if (bt) bt.setAttribute('aria-expanded', 'false');
            });
            if (wasOpenFaq) return;
            item.classList.add('servicePages_faqOpen__1yCue');
            q.setAttribute('aria-expanded', 'true');
        }
    }, false);
})();
</script>
<script src="@vasset('js/swiper-bundle.min.js')"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper === 'undefined') return;

    /* السلايدرز: الأول والثاني coverflow، والتالت شهادات العملاء */
    var swipers = Array.prototype.slice.call(document.querySelectorAll('.swiper'));
    var CONFIGS = [
        { effect: 'coverflow', slidesPerView: 'auto', spaceBetween: 100, loop: true, speed: 600, centeredSlides: true,
          autoplay: { delay: 5000, disableOnInteraction: false },
          coverflowEffect: { rotate: 0, stretch: 0, depth: 100, scale: 1, modifier: 2.5, slideShadows: false },
          navigation: { nextEl: '.servicePages_section__bTnMf .next', prevEl: '.servicePages_section__bTnMf .prev' } },
        { effect: 'coverflow', slidesPerView: 3, spaceBetween: 30, loop: true, speed: 600, centeredSlides: true,
          autoplay: { delay: 5000, disableOnInteraction: false },
          breakpoints: { 0: { slidesPerView: 1, spaceBetween: 10 }, 640: { slidesPerView: 2, spaceBetween: 20 }, 1024: { slidesPerView: 3, spaceBetween: 30 } },
          coverflowEffect: { rotate: 0, stretch: 0, depth: 600, scale: 1, modifier: 3, slideShadows: false },
          navigation: { nextEl: '.servicePages_section__bTnMf .next', prevEl: '.servicePages_section__bTnMf .prev' } },
        { slidesPerView: 1.15, spaceBetween: 29, loop: false, speed: 600,
          autoplay: { delay: 6000, disableOnInteraction: false },
          breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 3 }, 1200: { slidesPerView: 4 } },
          pagination: { el: '.testimonials_section__EHDNI .swiper-pagination', clickable: true } }
    ];
    swipers.forEach(function (el, i) {
        if (el.swiper || !CONFIGS[i]) return;
        var cfg = CONFIGS[i];
        if (el.closest('.testimonials_section__EHDNI')) cfg = CONFIGS[2];
        try { new Swiper(el, cfg); } catch (e) {}
    });
});
</script>
@endsection
