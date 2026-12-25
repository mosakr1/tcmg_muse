<?php $__env->startSection('title', __('home.title')); ?>
<?php $__env->startSection('meta_description', __('home.meta')); ?>
<?php $__env->startSection('content'); ?>
<?php if(session('consultation_success')): ?>
    <div class="tcmg-form-alert tcmg-form-success" role="status"><?php echo e(session('consultation_success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div class="tcmg-form-alert tcmg-form-error" role="alert"><?php echo e($errors->first()); ?></div>
<?php endif; ?>
<nav class="Nav_nav__o8sSc Nav_transparent__9icSl" dir="rtl"><a aria-label="TCMG الصفحة الرئيسية" class="Nav_logo__98dCe" href="/"><img alt="شعار TCMG مكتب محاماة في مصر" decoding="async" fetchpriority="high" height="70" src="<?php echo e(asset('images/tcmg-logo.png')); ?>" style="color:transparent" width="200"/></a><div class="Nav_menu__wS9Y3"><a href="/about-us">من نحن</a><a href="/legal-services">الخدمات القانونية</a><a href="/practices">الممارسات</a><a href="/sectors">القطاعات</a><a href="/our-professionals">خبراؤنا</a><a href="/#desks">المستثمر الأجنبي</a><a href="/news-insights">المقالات</a><span aria-hidden="true" class="Nav_indicator__lIdmm" style="transform: translateX(0px); width: 56px; opacity: 0;"></span></div><div class="Nav_side__EwZt9"><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_hideM__GYUxT" type="button"><svg fill="none" height="24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M21.11 21.11 16.5 16.5m0 0a8.495 8.495 0 0 0-2.756-13.853 8.494 8.494 0 1 0 2.755 13.852" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg></button><a class="Nav_hideM__GYUxT" href="/offices">فروعنا</a><span class="Nav_sep__d7qGq Nav_hideM__GYUxT">|</span><span class="tcmg-lang" aria-disabled="true">EN</span><a class="Nav_ctaMini__sNsKM" href="/#contact">احجز استشارة</a><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_showM___1Ty8" type="button"><img alt="" decoding="async" height="22" loading="lazy" src="<?php echo e(asset('images/menu/searchwhite.svg')); ?>" style="color:transparent" width="22"/></button><button aria-expanded="false" aria-label="القائمة" class="Nav_iconBtn__C1GLi" type="button"><img alt="" decoding="async" height="26" loading="lazy" src="<?php echo e(asset('images/menu/hamburger.svg')); ?>" style="color:transparent" width="26"/></button></div></nav>
<main><div class="hp" dir="rtl" lang="ar"><svg aria-hidden="true" height="0" style="position: absolute;" width="0"><symbol id="arr" viewbox="0 0 24 24"><path d="M19 12H5m0 0 6-6m-6 6 6 6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"></path></symbol></svg><section class="hero" id="top"><div class="content"><span class="eyebrow"><?php echo e(__('home.hero.content_eyebrow_1')); ?></span><h1><?php echo e(__('home.hero.content_h1_2')); ?><span><?php echo e(__('home.hero.h1_span_3')); ?></span></h1><p><?php echo e(__('home.hero.content_p_4')); ?></p><div class="actions"><a class="btn btn-white" href="/legal-advice#reserve"><?php echo e(__('home.hero.actions_btn_5')); ?></a><a class="btn btn-ghost" href="https://wa.me/201276299998" rel="noopener" target="_blank"><?php echo e(__('home.hero.actions_btn_6')); ?></a></div></div><div class="trust wrap" style="width: 100%;"><div><b><?php echo e(__('home.hero.div_b_7')); ?></b><small><?php echo e(__('home.hero.div_small_8')); ?></small></div><div><b><?php echo e(__('home.hero.div_b_9')); ?></b><small><?php echo e(__('home.hero.div_small_10')); ?></small></div><div><b><?php echo e(__('home.hero.div_b_11')); ?></b><small><?php echo e(__('home.hero.div_small_12')); ?></small></div><div><b><?php echo e(__('home.hero.div_b_13')); ?></b><small><?php echo e(__('home.hero.div_small_14')); ?></small></div></div><a class="scroll-cue" href="/#about"><svg fill="none" height="30" stroke="currentColor" stroke-linecap="round" stroke-width="2" viewbox="0 0 24 24" width="30"><polyline points="6 9 12 15 18 9"></polyline></svg><?php echo e(__('home.hero.scroll_cue_15')); ?></a></section><section class="about" id="about"><div class="wrap"><div class="slides"><article aria-hidden="false" class="slide active"><div><span class="eyebrow"><?php echo e(__('home.about.div_eyebrow_1')); ?></span><h2><?php echo e(__('home.about.div_h2_2')); ?></h2><p><?php echo e(__('home.about.div_p_3')); ?></p><a class="link" href="/about-us"><?php echo e(__('home.about.div_link_4')); ?><svg><use href="#arr"></use></svg></a></div><ul class="side-card"><li><?php echo e(__('home.about.side_card_li_5')); ?></li><li><?php echo e(__('home.about.side_card_li_6')); ?></li><li><?php echo e(__('home.about.side_card_li_7')); ?></li><li><?php echo e(__('home.about.side_card_li_8')); ?></li></ul></article><article aria-hidden="true" class="slide"><div><span class="eyebrow"><?php echo e(__('home.about.div_eyebrow_9')); ?></span><h2><?php echo e(__('home.about.div_h2_10')); ?></h2><p><?php echo e(__('home.about.div_p_11')); ?> <a href="<?php echo e(app()->getLocale()==='en' ? '/en/legal-advice' : '/post/legal-consultant'); ?>" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.about.p_a_12')); ?></a> <?php echo e(__('home.about.div_p_13')); ?></p><a class="link" href="/legal-advice#reserve"><?php echo e(__('home.about.div_link_14')); ?><svg><use href="#arr"></use></svg></a></div><ul class="side-card"><li><?php echo e(__('home.about.side_card_li_15')); ?></li><li><?php echo e(__('home.about.side_card_li_16')); ?></li><li><?php echo e(__('home.about.side_card_li_17')); ?></li><li><?php echo e(__('home.about.side_card_li_18')); ?></li></ul></article><article aria-hidden="true" class="slide"><div><span class="eyebrow"><?php echo e(__('home.about.div_eyebrow_19')); ?></span><h2><?php echo e(__('home.about.div_h2_20')); ?></h2><p><?php echo e(__('home.about.div_p_21')); ?></p><a class="link" href="/our-professionals"><?php echo e(__('home.about.div_link_22')); ?><svg><use href="#arr"></use></svg></a></div><ul class="side-card"><li><?php echo e(__('home.about.side_card_li_23')); ?></li><li><?php echo e(__('home.about.side_card_li_24')); ?></li><li><?php echo e(__('home.about.side_card_li_25')); ?></li><li><?php echo e(__('home.about.side_card_li_26')); ?></li></ul></article></div><div aria-label="<?php echo e(__('home.about.div_dots_aria_label_27')); ?>" class="dots" role="tablist"><button aria-label="<?php echo e(__('home.about.dots_button_aria_label_28')); ?>" aria-selected="false" class="" role="tab" type="button"></button><button aria-label="<?php echo e(__('home.about.dots_button_aria_label_29')); ?>" aria-selected="true" class="active" role="tab" type="button"></button><button aria-label="<?php echo e(__('home.about.dots_button_aria_label_30')); ?>" aria-selected="false" class="" role="tab" type="button"></button></div></div></section><section class="sec" id="recognition" style="padding-top: 30px;"><div class="wrap"><div class="rv in" style="display: flex; flex-direction: column; gap: 18px; align-items: flex-start;"><span class="eyebrow"><?php echo e(__('home.recognition.div_eyebrow_1')); ?></span><h2><?php echo e(__('home.recognition.div_h2_2')); ?></h2><p class="lead"><?php echo e(__('home.recognition.div_lead_3')); ?></p></div><div class="rec-grid"><article class="rec-card main rv in"><img alt="<?php echo e(__('home.recognition.rec_card_img_alt_4')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/world-bank-group.webp')); ?>"/><span class="rec-tag"><?php echo e(__('home.recognition.rec_card_rec_tag_5')); ?></span><h3><?php echo e(__('home.recognition.rec_card_h3_6')); ?></h3><p><?php echo e(__('home.recognition.rec_card_p_7')); ?></p><a class="link" href="/post/b-ready-2026"><?php echo e(__('home.recognition.rec_card_link_8')); ?><svg><use href="#arr"></use></svg></a></article><article class="rec-card rv in"><span class="rec-tag"><?php echo e(__('home.recognition.rec_card_rec_tag_9')); ?></span><h3><?php echo e(__('home.recognition.rec_card_h3_10')); ?></h3><p><?php echo e(__('home.recognition.rec_card_p_11')); ?></p></article><article class="rec-card rv in"><span class="rec-tag"><?php echo e(__('home.recognition.rec_card_rec_tag_12')); ?></span><h3><?php echo e(__('home.recognition.rec_card_h3_13')); ?></h3><p><?php echo e(__('home.recognition.rec_card_p_14')); ?></p></article><article class="rec-card wide rv in"><h3><?php echo e(__('home.recognition.rec_card_h3_15')); ?></h3><div class="logo-slots"><span><?php echo e(__('home.recognition.logo_slots_span_16')); ?></span><span><?php echo e(__('home.recognition.logo_slots_span_17')); ?></span><span><?php echo e(__('home.recognition.logo_slots_span_18')); ?></span><span><?php echo e(__('home.recognition.logo_slots_span_19')); ?></span><span><?php echo e(__('home.recognition.logo_slots_span_20')); ?></span><span><?php echo e(__('home.recognition.logo_slots_span_21')); ?></span></div><a class="link" href="/about-us"><?php echo e(__('home.recognition.rec_card_link_22')); ?><svg><use href="#arr"></use></svg></a></article></div></div></section><section class="sec why" id="why"><div class="wrap"><div class="heading rv in"><h2><?php echo e(__('home.why.heading_h2_1')); ?></h2><p><?php echo e(__('home.why.heading_p_2')); ?></p></div><div class="why-grid"><div class="why-card rv in"><span class="ico"><svg fill="none" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z"></path></svg></span><h3><?php echo e(__('home.why.why_card_h3_3')); ?></h3><p><?php echo e(__('home.why.why_card_p_4')); ?></p></div><div class="why-card rv in"><span class="ico"><svg fill="none" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24"><rect height="11" rx="2" width="16" x="4" y="10"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path></svg></span><h3><?php echo e(__('home.why.why_card_h3_5')); ?></h3><p><?php echo e(__('home.why.why_card_p_6')); ?></p></div><div class="why-card rv in"><span class="ico"><svg fill="none" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24"><circle cx="9" cy="8" r="3.5"></circle><path d="M2.5 20a6.5 6.5 0 0 1 13 0"></path><circle cx="17.5" cy="9" r="2.5"></circle><path d="M16 14.5a5 5 0 0 1 5.5 5"></path></svg></span><h3><?php echo e(__('home.why.why_card_h3_7')); ?></h3><p><?php echo e(__('home.why.why_card_p_8')); ?></p></div><div class="why-card rv in"><span class="ico"><svg fill="none" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24"><circle cx="12" cy="13" r="8"></circle><path d="M12 9v4l2.5 2M9 2h6"></path></svg></span><h3><?php echo e(__('home.why.why_card_h3_9')); ?></h3><p><?php echo e(__('home.why.why_card_p_10')); ?></p></div><div class="why-card rv in"><span class="ico"><svg fill="none" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24"><path d="M12 3v18M5 7h14M5 7l-3 7a3 3 0 0 0 6 0L5 7zm14 0-3 7a3 3 0 0 0 6 0l-3-7zM8 21h8"></path></svg></span><h3><?php echo e(__('home.why.why_card_h3_11')); ?></h3><p><?php echo e(__('home.why.why_card_p_12')); ?></p></div><div class="why-card rv in"><span class="ico"><svg fill="none" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24"><rect height="13" rx="2" width="18" x="3" y="7"></rect><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"></path></svg></span><h3><?php echo e(__('home.why.why_card_h3_13')); ?></h3><p><?php echo e(__('home.why.why_card_p_14')); ?></p></div><div class="why-card rv in"><span class="ico"><svg fill="none" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9l-6-6z"></path><path d="M14 3v6h6M8 13h8M8 17h5"></path></svg></span><h3><?php echo e(__('home.why.why_card_h3_15')); ?></h3><p><?php echo e(__('home.why.why_card_p_16')); ?></p></div><a class="why-card rv in" href="/#contact" style="justify-content: center; align-items: flex-start; background: rgb(255, 255, 255); color: rgb(0, 0, 0);"><h3 style="color: rgb(0, 0, 0);"><?php echo e(__('home.why.why_card_h3_17')); ?></h3><p style="color: rgb(51, 51, 51);"><?php echo e(__('home.why.why_card_p_18')); ?></p><span class="link" style="color: rgb(0, 0, 0);"><?php echo e(__('home.why.why_card_link_19')); ?><svg><use href="#arr"></use></svg></span></a></div></div></section><section class="scroll-sec" id="services"><div class="wrap scroll-grid"><div class="right rv in"><span class="eyebrow"><?php echo e(__('home.services.right_eyebrow_1')); ?></span><h2><?php echo e(__('home.services.right_h2_2')); ?></h2><p><?php echo e(__('home.services.right_p_3')); ?> <a href="/legal-services" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.services.p_a_4')); ?></a> <?php echo e(__('home.services.right_p_5')); ?></p><a class="link" href="/legal-services"><?php echo e(__('home.services.right_link_6')); ?><svg><use href="#arr"></use></svg></a></div><div class="left"><div class="svc rv in"><img alt="<?php echo e(__('home.services.svc_img_alt_7')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-15.webp')); ?>" width="600"/><h3><?php echo e(__('home.services.svc_h3_8')); ?></h3><p><?php echo e(__('home.services.svc_p_9')); ?></p><a class="link" href="/establishing-companies"><?php echo e(__('home.services.svc_link_10')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv"><img alt="<?php echo e(__('home.services.svc_img_alt_11')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-03.webp')); ?>" width="600"/><h3><?php echo e(__('home.services.svc_h3_12')); ?></h3><p><?php echo e(__('home.services.svc_p_13')); ?></p><a class="link" href="/legal-advice"><?php echo e(__('home.services.svc_link_14')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv"><img alt="<?php echo e(__('home.services.svc_img_alt_15')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-16.webp')); ?>" width="600"/><h3><?php echo e(__('home.services.svc_h3_16')); ?></h3><p><?php echo e(__('home.services.svc_p_17')); ?></p><a class="link" href="/power-of-attorney"><?php echo e(__('home.services.svc_link_18')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv in"><img alt="<?php echo e(__('home.services.svc_img_alt_19')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-02.webp')); ?>" width="600"/><h3><?php echo e(__('home.services.svc_h3_20')); ?></h3><p><?php echo e(__('home.services.svc_p_21')); ?> <a href="/post/corporate-lawyer-egypt"><?php echo e(__('home.services.p_a_22')); ?></a> <?php echo e(__('home.services.svc_p_23')); ?></p><a class="link" href="/corporate"><?php echo e(__('home.services.svc_link_24')); ?><svg><use href="#arr"></use></svg></a></div></div></div></section><section class="scroll-sec" id="practices"><div class="wrap scroll-grid"><div class="right rv in"><span class="eyebrow"><?php echo e(__('home.practices.right_eyebrow_1')); ?></span><h2><?php echo e(__('home.practices.right_h2_2')); ?></h2><p><?php echo e(__('home.practices.right_p_3')); ?></p><a class="link" href="/practices"><?php echo e(__('home.practices.right_link_4')); ?><svg><use href="#arr"></use></svg></a></div><div class="left"><div class="svc rv"><img alt="<?php echo e(__('home.practices.svc_img_alt_5')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-08.webp')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_6')); ?></h3><p><?php echo e(__('home.practices.svc_p_7')); ?></p><a class="link" href="/legal-services"><?php echo e(__('home.practices.svc_link_8')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv"><img alt="<?php echo e(__('home.practices.svc_img_alt_9')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-06.png')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_10')); ?></h3><span class="law"><?php echo e(__('home.practices.svc_law_11')); ?></span><p><?php echo e(__('home.practices.svc_p_12')); ?></p><a class="link" href="/post/international-arbitration-lawyer"><?php echo e(__('home.practices.svc_link_13')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv"><img alt="<?php echo e(__('home.practices.svc_img_alt_14')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-04.png')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_15')); ?></h3><p><?php echo e(__('home.practices.svc_p_16')); ?></p><a class="link" href="/legal-services"><?php echo e(__('home.practices.svc_link_17')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv in"><img alt="<?php echo e(__('home.practices.svc_img_alt_18')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-10.webp')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_19')); ?></h3><p><?php echo e(__('home.practices.svc_p_20')); ?> <a href="/post/bank-lawyer"><?php echo e(__('home.practices.p_a_21')); ?></a> <?php echo e(__('home.practices.svc_p_22')); ?></p><a class="link" href="/post/bank-lawyer"><?php echo e(__('home.practices.svc_link_23')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv in"><img alt="<?php echo e(__('home.practices.svc_img_alt_24')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-01.png')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_25')); ?></h3><p><?php echo e(__('home.practices.svc_p_26')); ?> <a href="/post/financial-lawyer"><?php echo e(__('home.practices.p_a_27')); ?></a> <?php echo e(__('home.practices.svc_p_28')); ?></p><a class="link" href="/post/financial-lawyer"><?php echo e(__('home.practices.svc_link_29')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv in"><img alt="<?php echo e(__('home.practices.svc_img_alt_30')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-07.webp')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_31')); ?></h3><p><?php echo e(__('home.practices.svc_p_32')); ?></p><a class="link" href="/legal-services"><?php echo e(__('home.practices.svc_link_33')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv in"><img alt="<?php echo e(__('home.practices.svc_img_alt_34')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-14.webp')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_35')); ?></h3><p><?php echo e(__('home.practices.svc_p_36')); ?></p><a class="link" href="/legal-services"><?php echo e(__('home.practices.svc_link_37')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv"><img alt="<?php echo e(__('home.practices.svc_img_alt_38')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-13.webp')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_39')); ?></h3><span class="law"><?php echo e(__('home.practices.svc_law_40')); ?></span><p><?php echo e(__('home.practices.svc_p_41')); ?></p><a class="link" href="/practices"><?php echo e(__('home.practices.svc_link_42')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv"><img alt="<?php echo e(__('home.practices.svc_img_alt_43')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-09.webp')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_44')); ?></h3><span class="law"><?php echo e(__('home.practices.svc_law_45')); ?></span><p><?php echo e(__('home.practices.svc_p_46')); ?></p><a class="link" href="/practices"><?php echo e(__('home.practices.svc_link_47')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv in"><img alt="<?php echo e(__('home.practices.svc_img_alt_48')); ?>" height="350" loading="lazy" src="<?php echo e(asset('site-reference/home-service-12.webp')); ?>" width="600"/><h3><?php echo e(__('home.practices.svc_h3_49')); ?></h3><p><?php echo e(__('home.practices.svc_p_50')); ?></p><a class="link" href="/practices"><?php echo e(__('home.practices.svc_link_51')); ?><svg><use href="#arr"></use></svg></a></div></div></div></section><section class="sec" id="sectors"><div class="wrap"><div class="rv in" style="display: flex; flex-direction: column; gap: 18px; align-items: flex-start;"><span class="eyebrow"><?php echo e(__('home.sectors.div_eyebrow_1')); ?></span><h2><?php echo e(__('home.sectors.div_h2_2')); ?></h2><p class="lead"><?php echo e(__('home.sectors.div_lead_3')); ?></p></div><div class="sec-grid"><a class="sector rv" href="/sectors"><img alt="" loading="lazy" src="<?php echo e(asset('site-reference/home-service-10.webp')); ?>"/><span class="ico"><svg fill="none" height="24" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24" width="24"><path d="M3 10h18L12 4zM5 10v8M9 10v8M15 10v8M19 10v8M3 20h18"></path></svg></span><h3><?php echo e(__('home.sectors.sector_h3_4')); ?></h3><p><?php echo e(__('home.sectors.sector_p_5')); ?></p></a><a class="sector rv" href="/sectors"><img alt="" loading="lazy" src="<?php echo e(asset('site-reference/home-service-01.png')); ?>"/><span class="ico"><svg fill="none" height="24" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24" width="24"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"></path></svg></span><h3><?php echo e(__('home.sectors.sector_h3_6')); ?></h3><p><?php echo e(__('home.sectors.sector_p_7')); ?></p></a><a class="sector rv" href="/sectors"><img alt="" loading="lazy" src="<?php echo e(asset('site-reference/home-service-07.webp')); ?>"/><span class="ico"><svg fill="none" height="24" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24" width="24"><path d="M4 21V9l8-5 8 5v12M9 21v-6h6v6"></path></svg></span><h3><?php echo e(__('home.sectors.sector_h3_8')); ?></h3><p><?php echo e(__('home.sectors.sector_p_9')); ?></p></a><a class="sector rv" href="/sectors"><img alt="" loading="lazy" src="<?php echo e(asset('site-reference/home-service-11.webp')); ?>"/><span class="ico"><svg fill="none" height="24" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24" width="24"><path d="M12 21s-8-4.5-8-11a5 5 0 0 1 8-4 5 5 0 0 1 8 4c0 6.5-8 11-8 11z"></path><path d="M12 9v5M9.5 11.5h5"></path></svg></span><h3><?php echo e(__('home.sectors.sector_h3_10')); ?></h3><p><?php echo e(__('home.sectors.sector_p_11')); ?></p></a><a class="sector rv" href="/sectors"><img alt="" loading="lazy" src="<?php echo e(asset('site-reference/home-service-05.webp')); ?>"/><span class="ico"><svg fill="none" height="24" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24" width="24"><path d="M5 7h14l-1 13H6zM9 7a3 3 0 0 1 6 0"></path></svg></span><h3><?php echo e(__('home.sectors.sector_h3_12')); ?></h3><p><?php echo e(__('home.sectors.sector_p_13')); ?></p></a><a class="sector rv" href="/legal-services"><img alt="" loading="lazy" src="<?php echo e(asset('site-reference/home-service-14.webp')); ?>"/><span class="ico"><svg fill="none" height="24" stroke="#fff" stroke-width="1.4" viewbox="0 0 24 24" width="24"><path d="M3 15h18l-2 4H5zM6 15V9h12v6M12 9V4"></path></svg></span><h3><?php echo e(__('home.sectors.sector_h3_14')); ?></h3><p><?php echo e(__('home.sectors.sector_p_15')); ?></p></a></div></div></section><section class="sec desks" id="desks"><div class="wrap"><div class="rv" style="display: flex; flex-direction: column; gap: 18px; align-items: flex-start;"><span class="eyebrow"><?php echo e(__('home.desks.div_eyebrow_1')); ?></span><h2><?php echo e(__('home.desks.div_h2_2')); ?></h2><p class="lead"><?php echo e(__('home.desks.div_lead_3')); ?></p></div><div class="desk-grid"><div class="desk rv"><span class="cities"><?php echo e(__('home.desks.desk_cities_4')); ?></span><h3><?php echo e(__('home.desks.desk_h3_5')); ?></h3><p><?php echo e(__('home.desks.desk_p_6')); ?></p></div><div class="desk rv"><span class="cities"><?php echo e(__('home.desks.desk_cities_7')); ?></span><h3><?php echo e(__('home.desks.desk_h3_8')); ?></h3><p><?php echo e(__('home.desks.desk_p_9')); ?></p></div><div class="desk rv"><span class="cities"><?php echo e(__('home.desks.desk_cities_10')); ?></span><h3><?php echo e(__('home.desks.desk_h3_11')); ?></h3><p><?php echo e(__('home.desks.desk_p_12')); ?></p></div><div class="desk rv"><span class="cities"><?php echo e(__('home.desks.desk_cities_13')); ?></span><h3><?php echo e(__('home.desks.desk_h3_14')); ?></h3><p><?php echo e(__('home.desks.desk_p_15')); ?></p></div></div><div class="inv rv"><div style="display: flex; flex-direction: column; gap: 16px; align-items: flex-start;"><h3 style="font-size: 24px;"><?php echo e(__('home.desks.div_h3_16')); ?></h3><p><?php echo e(__('home.desks.div_p_17')); ?></p><a class="btn btn-white" href="/#contact"><?php echo e(__('home.desks.div_btn_18')); ?></a></div><ul><li><?php echo e(__('home.desks.ul_li_19')); ?></li><li><?php echo e(__('home.desks.ul_li_20')); ?></li><li><?php echo e(__('home.desks.ul_li_21')); ?></li><li><?php echo e(__('home.desks.ul_li_22')); ?></li><li><?php echo e(__('home.desks.ul_li_23')); ?></li><li><?php echo e(__('home.desks.ul_li_24')); ?></li><li><?php echo e(__('home.desks.ul_li_25')); ?></li><li><?php echo e(__('home.desks.ul_li_26')); ?></li></ul></div></div></section><section class="sec" id="clients-we-serve" style="padding-top: 40px;"><div class="wrap"><div class="rv" style="display: flex; flex-direction: column; gap: 18px;"><span class="eyebrow"><?php echo e(__('home.clients_we_serve.div_eyebrow_1')); ?></span><h2><?php echo e(__('home.clients_we_serve.div_h2_2')); ?></h2></div><div class="aud-grid"><div class="aud rv in"><span class="num"><?php echo e(__('home.clients_we_serve.aud_num_3')); ?></span><h3><?php echo e(__('home.clients_we_serve.aud_h3_4')); ?></h3><p><?php echo e(__('home.clients_we_serve.aud_p_5')); ?></p></div><div class="aud rv in"><span class="num"><?php echo e(__('home.clients_we_serve.aud_num_6')); ?></span><h3><?php echo e(__('home.clients_we_serve.aud_h3_7')); ?></h3><p><?php echo e(__('home.clients_we_serve.aud_p_8')); ?></p></div><div class="aud rv in"><span class="num"><?php echo e(__('home.clients_we_serve.aud_num_9')); ?></span><h3><?php echo e(__('home.clients_we_serve.aud_h3_10')); ?></h3><p><?php echo e(__('home.clients_we_serve.aud_p_11')); ?></p></div><div class="aud rv in"><span class="num"><?php echo e(__('home.clients_we_serve.aud_num_12')); ?></span><h3><?php echo e(__('home.clients_we_serve.aud_h3_13')); ?></h3><p><?php echo e(__('home.clients_we_serve.aud_p_14')); ?></p></div></div></div></section><section class="sec" id="credentials" style="padding-top: 20px;"><div class="wrap"><div class="rv in" style="display: flex; flex-direction: column; gap: 18px; align-items: flex-start;"><span class="eyebrow"><?php echo e(__('home.credentials.div_eyebrow_1')); ?></span><h2><?php echo e(__('home.credentials.div_h2_2')); ?></h2><p class="lead"><?php echo e(__('home.credentials.div_lead_3')); ?></p></div><div class="cred-top rv in"><div><b><?php echo e(__('home.credentials.div_b_4')); ?></b><span><?php echo e(__('home.credentials.div_span_5')); ?></span></div><div><b><?php echo e(__('home.credentials.div_b_6')); ?></b><span><?php echo e(__('home.credentials.div_span_7')); ?></span></div><div><b><?php echo e(__('home.credentials.div_b_8')); ?></b><span><?php echo e(__('home.credentials.div_span_9')); ?></span></div><div><b><?php echo e(__('home.credentials.div_b_10')); ?></b><span><?php echo e(__('home.credentials.div_span_11')); ?></span></div></div><div class="matters"><article class="matter rv in"><div class="meta"><span><?php echo e(__('home.credentials.meta_span_12')); ?></span><span><?php echo e(__('home.credentials.meta_span_13')); ?></span></div><h3><?php echo e(__('home.credentials.matter_h3_14')); ?></h3><p><?php echo e(__('home.credentials.matter_p_15')); ?></p></article><article class="matter rv in"><div class="meta"><span><?php echo e(__('home.credentials.meta_span_16')); ?></span><span><?php echo e(__('home.credentials.meta_span_17')); ?></span></div><h3><?php echo e(__('home.credentials.matter_h3_18')); ?></h3><p><?php echo e(__('home.credentials.matter_p_19')); ?></p></article><article class="matter rv in"><div class="meta"><span><?php echo e(__('home.credentials.meta_span_20')); ?></span><span><?php echo e(__('home.credentials.meta_span_21')); ?></span></div><h3><?php echo e(__('home.credentials.matter_h3_22')); ?></h3><p><?php echo e(__('home.credentials.matter_p_23')); ?></p></article></div></div></section><section class="sec process-pin" id="process" style="background: linear-gradient(rgb(13, 21, 44), rgb(17, 25, 49) 50%, rgb(13, 21, 44)); --steps: 4; --pin-top: 120px; --pin-h: 438px; --p: 0.0000;"><div class="pin-inner"><div class="wrap"><div class="rv in" style="text-align: center; display: flex; flex-direction: column; gap: 18px; align-items: center;"><span class="eyebrow"><?php echo e(__('home.process.div_eyebrow_1')); ?></span><h2><?php echo e(__('home.process.div_h2_2')); ?></h2></div><div class="steps"><span aria-hidden="true" class="steps-progress"></span><div class="step rv is-on in is-current"><span class="n"><?php echo e(__('home.process.step_n_3')); ?></span><h3><?php echo e(__('home.process.step_h3_4')); ?></h3><p><?php echo e(__('home.process.step_p_5')); ?></p></div><div class="step rv in"><span class="n"><?php echo e(__('home.process.step_n_6')); ?></span><h3><?php echo e(__('home.process.step_h3_7')); ?></h3><p><?php echo e(__('home.process.step_p_8')); ?></p></div><div class="step rv in"><span class="n"><?php echo e(__('home.process.step_n_9')); ?></span><h3><?php echo e(__('home.process.step_h3_10')); ?></h3><p><?php echo e(__('home.process.step_p_11')); ?></p></div><div class="step rv in"><span class="n"><?php echo e(__('home.process.step_n_12')); ?></span><h3><?php echo e(__('home.process.step_h3_13')); ?></h3><p><?php echo e(__('home.process.step_p_14')); ?></p></div></div></div></div></section><section class="sec team" id="team-sec"><div class="wrap"><div class="heading rv in"><div class="title"><img alt="" src="<?php echo e(asset('site-reference/crown.svg')); ?>"/><h2><?php echo e(__('home.team.title_h2_1')); ?></h2></div><p class="lead"><?php echo e(__('home.team.heading_lead_2')); ?></p><a class="link" href="/our-professionals"><?php echo e(__('home.team.heading_link_3')); ?><svg><use href="#arr"></use></svg></a></div><div class="team-slider"><div class="page_swiperContainerWrapper__PS3ok" id="featureSlide"><div class="page_swiperContainer__DXR9v"><div class="sm:block hidden w-[88%]"><div class="swiper swiper-coverflow swiper-3d swiper-initialized swiper-horizontal swiper-rtl swiper-watch-progress"><div class="swiper-wrapper" style="cursor: grab; transition-duration: 0ms; transform: translate3d(1963.5px, 0px, 0px); transition-delay: 0ms;"><div class="swiper-slide page_swiperSlide__3l1Ob" style="transition-duration: 0ms; transform: translate3d(0px, 0px, -1219.3px) rotateX(0deg) rotateY(0deg) scale(1); z-index: -11; margin-left: 100px;"><div class="page_card__L6oNF bg-gradient-to-b from-[#dddddd00] to-[#dddddd15]"><img alt="<?php echo e(__('home.team.page_card_l6onf_img_alt_4')); ?>" decoding="async" height="400" loading="lazy" src="<?php echo e(asset('site-reference/1.png')); ?>" style="color: transparent;" width="350"/><div class="w-full flex items-center justify-center flex-col gap-1"><p><?php echo e(__('home.team.w_full_p_5')); ?></p><p><?php echo e(__('home.team.w_full_p_6')); ?></p></div></div></div><div class="swiper-slide page_swiperSlide__3l1Ob" style="transition-duration: 0ms; transform: translate3d(0px, 0px, -914.474px) rotateX(0deg) rotateY(0deg) scale(1); z-index: -8; margin-left: 100px;"><div class="page_card__L6oNF bg-gradient-to-b from-[#dddddd00] to-[#dddddd15]"><img alt="<?php echo e(__('home.team.page_card_l6onf_img_alt_7')); ?>" decoding="async" height="400" loading="lazy" src="<?php echo e(asset('site-reference/D985D8ADD985D8AF20D8A7D8A8D988D8B6D98AD981.png')); ?>" style="color: transparent;" width="350"/><div class="w-full flex items-center justify-center flex-col gap-1"><p><?php echo e(__('home.team.w_full_p_8')); ?></p><p><?php echo e(__('home.team.w_full_p_9')); ?></p></div></div></div><div class="swiper-slide page_swiperSlide__3l1Ob" style="transition-duration: 0ms; transform: translate3d(0px, 0px, -609.649px) rotateX(0deg) rotateY(0deg) scale(1); z-index: -5; margin-left: 100px;"><div class="page_card__L6oNF bg-gradient-to-b from-[#dddddd00] to-[#dddddd15]"><img alt="<?php echo e(__('home.team.page_card_l6onf_img_alt_10')); ?>" decoding="async" height="400" loading="lazy" src="<?php echo e(asset('site-reference/image(2).png')); ?>" style="color: transparent;" width="350"/><div class="w-full flex items-center justify-center flex-col gap-1"><p><?php echo e(__('home.team.w_full_p_11')); ?></p><p><?php echo e(__('home.team.w_full_p_12')); ?></p></div></div></div><div class="swiper-slide swiper-slide-visible swiper-slide-prev page_swiperSlide__3l1Ob" style="transition-duration: 0ms; transform: translate3d(0px, 0px, -304.825px) rotateX(0deg) rotateY(0deg) scale(1); z-index: -2; margin-left: 100px;"><div class="page_card__L6oNF bg-gradient-to-b from-[#dddddd00] to-[#dddddd15]"><img alt="<?php echo e(__('home.team.page_card_l6onf_img_alt_13')); ?>" decoding="async" height="400" loading="lazy" src="<?php echo e(asset('site-reference/image.png')); ?>" style="color: transparent;" width="350"/><div class="w-full flex items-center justify-center flex-col gap-1"><p><?php echo e(__('home.team.w_full_p_14')); ?></p><p><?php echo e(__('home.team.w_full_p_15')); ?></p></div></div></div><div class="swiper-slide swiper-slide-visible swiper-slide-fully-visible swiper-slide-active page_swiperSlide__3l1Ob" style="transition-duration: 0ms; transform: translate3d(0px, 0px, 0px) rotateX(0deg) rotateY(0deg) scale(1); z-index: 1; margin-left: 100px;"><div class="page_card__L6oNF bg-gradient-to-b from-[#dddddd00] to-[#dddddd15]"><img alt="<?php echo e(__('home.team.page_card_l6onf_img_alt_16')); ?>" decoding="async" height="400" loading="lazy" src="<?php echo e(asset('site-reference/image(1).png')); ?>" style="color: transparent;" width="350"/><div class="w-full flex items-center justify-center flex-col gap-1"><p><?php echo e(__('home.team.w_full_p_17')); ?></p><p><?php echo e(__('home.team.w_full_p_18')); ?></p></div></div></div><div class="swiper-slide swiper-slide-visible swiper-slide-next page_swiperSlide__3l1Ob" style="transition-duration: 0ms; transform: translate3d(0px, 0px, -304.825px) rotateX(0deg) rotateY(0deg) scale(1); z-index: -2; margin-left: 100px;"><div class="page_card__L6oNF bg-gradient-to-b from-[#dddddd00] to-[#dddddd15]"><img alt="<?php echo e(__('home.team.page_card_l6onf_img_alt_19')); ?>" decoding="async" height="400" loading="lazy" src="<?php echo e(asset('site-reference/D8AFD8B9D8A7D8A120D982D986D8AFD98AD984.png')); ?>" style="color: transparent;" width="350"/><div class="w-full flex items-center justify-center flex-col gap-1"><p><?php echo e(__('home.team.w_full_p_20')); ?></p><p><?php echo e(__('home.team.w_full_p_21')); ?></p></div></div></div></div></div></div><div class="sm:hidden h-[50vh] overflow-hidden flex items-center justify-center w-[100%]"><div class="swiper swiper-coverflow swiper-3d swiper-initialized swiper-horizontal swiper-rtl swiper-watch-progress"><div class="swiper-wrapper" style="cursor: grab; transition-duration: 300ms;"><div class="swiper-slide swiper-slide-prev page_swiperSlide__3l1Ob" style="transition-duration: 300ms;"><div class="h-[310px] page_card__L6oNF bg-opacity-0"><img alt="<?php echo e(__('home.team.h_310px_img_alt_22')); ?>" decoding="async" height="300" loading="lazy" src="<?php echo e(asset('site-reference/1(1).png')); ?>" style="color: transparent;" width="250"/><div class="hidden"><p><?php echo e(__('home.team.hidden_p_23')); ?></p><p><?php echo e(__('home.team.hidden_p_24')); ?></p></div></div></div><div class="swiper-slide swiper-slide-active page_swiperSlide__3l1Ob" style="transition-duration: 300ms;"><div class="h-[310px] page_card__L6oNF bg-gradient-to-b from-[#dddddd00] to-[#dddddd15]"><img alt="<?php echo e(__('home.team.h_310px_img_alt_25')); ?>" decoding="async" height="300" loading="lazy" src="<?php echo e(asset('site-reference/D985D8ADD985D8AF20D8A7D8A8D988D8B6D98AD981(1).png')); ?>" style="color: transparent;" width="250"/><div class="flex items-center justify-center w-full flex-col gap-1"><p><?php echo e(__('home.team.flex_p_26')); ?></p><p><?php echo e(__('home.team.flex_p_27')); ?></p></div></div></div><div class="swiper-slide swiper-slide-next page_swiperSlide__3l1Ob" style="transition-duration: 300ms;"><div class="h-[310px] page_card__L6oNF bg-opacity-0"><img alt="<?php echo e(__('home.team.h_310px_img_alt_28')); ?>" decoding="async" height="300" loading="lazy" src="<?php echo e(asset('site-reference/D8A3D8ADD985D8AF20D8B3D8B9D98AD8AF.png')); ?>" style="color: transparent;" width="250"/><div class="hidden"><p><?php echo e(__('home.team.hidden_p_29')); ?></p><p><?php echo e(__('home.team.hidden_p_30')); ?></p></div></div></div><div class="swiper-slide page_swiperSlide__3l1Ob" style="transition-duration: 300ms;"><div class="h-[310px] page_card__L6oNF bg-opacity-0"><img alt="<?php echo e(__('home.team.h_310px_img_alt_31')); ?>" decoding="async" height="300" loading="lazy" src="<?php echo e(asset('site-reference/image(3).png')); ?>" style="color: transparent;" width="250"/><div class="hidden"><p><?php echo e(__('home.team.hidden_p_32')); ?></p><p><?php echo e(__('home.team.hidden_p_33')); ?></p></div></div></div><div class="swiper-slide page_swiperSlide__3l1Ob" style="transition-duration: 300ms;"><div class="h-[310px] page_card__L6oNF bg-opacity-0"><img alt="<?php echo e(__('home.team.h_310px_img_alt_34')); ?>" decoding="async" height="300" loading="lazy" src="<?php echo e(asset('site-reference/D8B3D987D98A20D8AED98AD8B1D98A.png')); ?>" style="color: transparent;" width="250"/><div class="hidden"><p><?php echo e(__('home.team.hidden_p_35')); ?></p><p><?php echo e(__('home.team.hidden_p_36')); ?></p></div></div></div><div class="swiper-slide page_swiperSlide__3l1Ob" style="transition-duration: 300ms;"><div class="h-[310px] page_card__L6oNF bg-opacity-0"><img alt="<?php echo e(__('home.team.h_310px_img_alt_37')); ?>" decoding="async" height="300" loading="lazy" src="<?php echo e(asset('site-reference/D8AFD8B9D8A7D8A120D982D986D8AFD98AD984(1).png')); ?>" style="color: transparent;" width="250"/><div class="hidden"><p><?php echo e(__('home.team.hidden_p_38')); ?></p><p><?php echo e(__('home.team.hidden_p_39')); ?></p></div></div></div></div></div></div></div></div></div></div></section><section aria-label="<?php echo e(__('home.stats._aria_label_1')); ?>" class="stats" id="stats"><div class="item"><b data-count="1986" data-prefix="" data-plain="1"><?php echo e(__('home.stats.item_b_2')); ?></b><span><?php echo e(__('home.stats.item_span_3')); ?></span></div><div class="item"><b data-count="40" data-prefix="<?php echo e(__('home.stats.experience_prefix')); ?>" data-suffix="<?php echo e(__('home.stats.experience_suffix')); ?>"><?php echo e(__('home.stats.item_b_5')); ?></b><span><?php echo e(__('home.stats.item_span_6')); ?></span></div><div class="item"><b data-count="11" data-prefix=""><?php echo e(__('home.stats.item_b_7')); ?></b><span><?php echo e(__('home.stats.item_span_8')); ?></span></div><div class="item"><b data-count="7" data-prefix=""><?php echo e(__('home.stats.item_b_9')); ?></b><span><?php echo e(__('home.stats.item_span_10')); ?></span></div></section><section class="sec" id="clients" style="padding-top: 20px;"><div class="wrap"><div class="clients-title rv in"><h2><?php echo e(__('home.clients.clients_title_h2_1')); ?></h2><p style="margin-top: 10px;"><?php echo e(__('home.clients.clients_title_p_2')); ?></p></div></div><div class="clients"><div class="marquee"><img alt="<?php echo e(__('home.clients.marquee_img_alt_3')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/delta 1.png')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_4')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/Amer.jpg')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_5')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/Grolman.jpg')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_6')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/download (2).png')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_7')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/download (3).png')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_8')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/download.png')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_9')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/download (4).png')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_10')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/download (5).png')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_11')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/images.png')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_12')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/LOGO 1.png')); ?>"/><img alt="<?php echo e(__('home.clients.marquee_img_alt_13')); ?>" loading="lazy" src="<?php echo e(asset('site-reference/logo 1 (1).png')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/delta 1.png')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/Amer.jpg')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/Grolman.jpg')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/download (2).png')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/download (3).png')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/download.png')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/download (4).png')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/download (5).png')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/images.png')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/LOGO 1.png')); ?>"/><img alt="" aria-hidden="true" loading="lazy" src="<?php echo e(asset('site-reference/logo 1 (1).png')); ?>"/></div></div></section><section class="sec" id="guide"><div class="wrap guide-grid"><div class="right rv in"><span class="eyebrow"><?php echo e(__('home.guide.right_eyebrow_1')); ?></span><h2><?php echo e(__('home.guide.right_h2_2')); ?></h2><p><?php echo e(__('home.guide.right_p_3')); ?></p><p><?php echo e(__('home.guide.right_p_4')); ?></p><a class="btn btn-white" href="/#contact"><?php echo e(__('home.guide.right_btn_5')); ?></a></div><ol class="check"><li class="rv in"><span class="n"><?php echo e(__('home.guide.li_n_6')); ?></span><div><h3><?php echo e(__('home.guide.div_h3_7')); ?></h3><p><?php echo e(__('home.guide.div_p_8')); ?></p></div></li><li class="rv in"><span class="n"><?php echo e(__('home.guide.li_n_9')); ?></span><div><h3><?php echo e(__('home.guide.div_h3_10')); ?></h3><p><?php echo e(__('home.guide.div_p_11')); ?></p></div></li><li class="rv in"><span class="n"><?php echo e(__('home.guide.li_n_12')); ?></span><div><h3><?php echo e(__('home.guide.div_h3_13')); ?></h3><p><?php echo e(__('home.guide.div_p_14')); ?></p></div></li><li class="rv in"><span class="n"><?php echo e(__('home.guide.li_n_15')); ?></span><div><h3><?php echo e(__('home.guide.div_h3_16')); ?></h3><p><?php echo e(__('home.guide.div_p_17')); ?></p></div></li><li class="rv in"><span class="n"><?php echo e(__('home.guide.li_n_18')); ?></span><div><h3><?php echo e(__('home.guide.div_h3_19')); ?></h3><p><?php echo e(__('home.guide.div_p_20')); ?></p></div></li><li class="rv in"><span class="n"><?php echo e(__('home.guide.li_n_21')); ?></span><div><h3><?php echo e(__('home.guide.div_h3_22')); ?></h3><p><?php echo e(__('home.guide.div_p_23')); ?></p></div></li></ol></div></section><section class="scroll-sec art" id="insights"><div class="wrap scroll-grid"><div class="right rv in"><span class="eyebrow"><?php echo e(__('home.insights.right_eyebrow_1')); ?></span><h2><?php echo e(__('home.insights.right_h2_2')); ?></h2><p><?php echo e(__('home.insights.right_p_3')); ?></p><a class="link" href="/news-insights"><?php echo e(__('home.insights.right_link_4')); ?><svg><use href="#arr"></use></svg></a></div><div class="left"><div class="svc rv in"><img alt="<?php echo e(__('home.insights.svc_img_alt_5')); ?>" decoding="async" height="350" loading="lazy" src="<?php echo e(app()->getLocale()==='en' ? '/assets/images/ArticlesRecourses/covers/en/b-ready-2026.webp' : asset('site-reference/B-Ready-2026-TCMG-AR-v2.jpg')); ?>" style="color: transparent;" width="600"/><h3><?php echo e(__('home.insights.svc_h3_6')); ?></h3><span class="date"><?php echo e(__('home.insights.svc_date_7')); ?></span><a class="link" href="/post/b-ready-2026"><?php echo e(__('home.insights.svc_link_8')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv in"><img alt="<?php echo e(__('home.insights.svc_img_alt_9')); ?>" decoding="async" height="350" loading="lazy" src="<?php echo e(app()->getLocale()==='en' ? '/assets/images/ArticlesRecourses/covers/en/arbitration-lawyer.webp' : asset('site-reference/cover.png')); ?>" style="color: transparent;" width="600"/><h3><?php echo e(__('home.insights.svc_h3_10')); ?></h3><span class="date"><?php echo e(__('home.insights.svc_date_11')); ?></span><a class="link" href="<?php echo e(app()->getLocale()==='en' ? '/en/post/arbitration-lawyer-in-egypt' : '/post/bank-lawyer'); ?>"><?php echo e(__('home.insights.svc_link_12')); ?><svg><use href="#arr"></use></svg></a></div><div class="svc rv in"><img alt="<?php echo e(__('home.insights.svc_img_alt_13')); ?>" decoding="async" height="350" loading="lazy" src="<?php echo e(app()->getLocale()==='en' ? '/assets/images/ArticlesRecourses/covers/en/corporate-lawyer.webp' : asset('site-reference/D985D8ADD8A7D985D98A20D8B2D988D8A7D8AC20D8A7D8ACD8A7D986D8A8.jpg')); ?>" style="color: transparent;" width="600"/><h3><?php echo e(__('home.insights.svc_h3_14')); ?></h3><span class="date"><?php echo e(__('home.insights.svc_date_15')); ?></span><a class="link" href="<?php echo e(app()->getLocale()==='en' ? '/en/post/corporate-lawyer' : '/post/foreign-marriage-lawyer'); ?>"><?php echo e(__('home.insights.svc_link_16')); ?><svg><use href="#arr"></use></svg></a></div></div></div></section><section class="branches" id="offices"><div class="wrap heading rv in"><span class="eyebrow"><?php echo e(__('home.offices.heading_eyebrow_1')); ?></span><h2><?php echo e(__('home.offices.heading_h2_2')); ?></h2><p class="lead"><?php echo e(__('home.offices.heading_lead_3')); ?></p></div><div class="branches-slider">
<div class="offices-carousel">
<div class="branch">
<img alt="<?php echo e(__('home.offices.branch_img_alt_4')); ?>" decoding="async" height="853" loading="lazy" src="<?php echo e(asset('assets/images/homePage/cities/1-cairo.webp')); ?>" width="2560" />
<div class="inner">
<div class="name"><?php echo e(__('home.offices.inner_name_5')); ?><small><?php echo e(__('home.offices.name_small_6')); ?></small></div>
<address>
<span><b><?php echo e(__('home.offices.span_b_7')); ?></b> <?php echo e(__('home.offices.address_span_8')); ?></span>
<span><b><?php echo e(__('home.offices.span_b_9')); ?></b> <?php echo e(__('home.offices.address_span_10')); ?></span>
</address>
</div>
</div>
<div class="branch">
<img alt="<?php echo e(__('home.offices.branch_img_alt_11')); ?>" decoding="async" height="853" loading="lazy" src="<?php echo e(asset('assets/images/homePage/cities/2-riyadh.webp')); ?>" width="2560" />
<div class="inner">
<div class="name"><?php echo e(__('home.offices.inner_name_12')); ?><small><?php echo e(__('home.offices.name_small_13')); ?></small></div>
<address>
<span><?php echo e(__('home.offices.address_span_14')); ?></span>
<span><?php echo e(__('home.offices.address_span_15')); ?></span>
</address>
</div>
</div>
<div class="branch">
<img alt="<?php echo e(__('home.offices.branch_img_alt_16')); ?>" decoding="async" height="853" loading="lazy" src="<?php echo e(asset('assets/images/homePage/cities/3-dubai.webp')); ?>" width="2560" />
<div class="inner">
<div class="name"><?php echo e(__('home.offices.inner_name_17')); ?><small><?php echo e(__('home.offices.name_small_18')); ?></small></div>
<address>
<span><?php echo e(__('home.offices.address_span_19')); ?></span>
<span><?php echo e(__('home.offices.address_span_20')); ?></span>
</address>
</div>
</div>
<div class="branch">
<img alt="<?php echo e(__('home.offices.branch_img_alt_21')); ?>" decoding="async" height="853" loading="lazy" src="<?php echo e(asset('assets/images/homePage/cities/4-china.webp')); ?>" width="2560" />
<div class="inner">
<div class="name"><?php echo e(__('home.offices.inner_name_22')); ?><small><?php echo e(__('home.offices.name_small_23')); ?></small></div>
<address>
<span><?php echo e(__('home.offices.address_span_24')); ?></span>
</address>
</div>
</div>
<div class="branch">
<img alt="<?php echo e(__('home.offices.branch_img_alt_25')); ?>" decoding="async" height="853" loading="lazy" src="<?php echo e(asset('assets/images/homePage/cities/5-amman.webp')); ?>" width="2560" />
<div class="inner">
<div class="name"><?php echo e(__('home.offices.inner_name_26')); ?><small><?php echo e(__('home.offices.name_small_27')); ?></small></div>
<address>
<span><?php echo e(__('home.offices.address_span_28')); ?></span>
</address>
</div>
</div>
<div class="branch">
<img alt="<?php echo e(__('home.offices.branch_img_alt_29')); ?>" decoding="async" height="853" loading="lazy" src="<?php echo e(asset('assets/images/homePage/cities/6-jenin.webp')); ?>" width="2560" />
<div class="inner">
<div class="name"><?php echo e(__('home.offices.inner_name_30')); ?><small><?php echo e(__('home.offices.name_small_31')); ?></small></div>
<address>
<span><?php echo e(__('home.offices.address_span_32')); ?></span>
</address>
</div>
</div>
</div>
</div>
<div class="wrap more-offices one"><div class="rv in"><b><?php echo e(__('home.offices.div_b_33')); ?></b><?php echo e(__('home.offices.more_offices_div_34')); ?></div></div><div class="wrap" style="margin-top: 30px;"><a class="link" href="/offices"><?php echo e(__('home.offices.div_link_35')); ?><svg><use href="#arr"></use></svg></a></div></section><section class="sec" id="faq"><div class="wrap faq-grid"><div class="right rv in"><span class="eyebrow"><?php echo e(__('home.faq.right_eyebrow_1')); ?></span><h2><?php echo e(__('home.faq.right_h2_2')); ?></h2><p><?php echo e(__('home.faq.right_p_3')); ?> <a href="/ask-a-lawyer" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.faq.p_a_4')); ?></a> <?php echo e(__('home.faq.right_p_5')); ?></p></div><?php if(app()->getLocale()==='ar'): ?><div class="faq-list"><details open=""><summary><h3><?php echo e(__('home.faq.difference.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.difference.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.difference.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.cost.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.cost.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.cost.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.poa_how.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.poa_how.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.poa_how.a')); ?> <a href="/power-of-attorney" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.faq.poa_how.a_link')); ?></a></p></details><details><summary><h3><?php echo e(__('home.faq.online.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.online.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.online.a_before')); ?> <a href="/legal-advice" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.faq.online.a_link_1')); ?></a> <?php echo e(__('home.faq.online.a_mid')); ?> <a href="/ask-a-lawyer" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.faq.online.a_link_2')); ?></a><?php echo e(__('home.faq.online.a_after')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.individuals.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.individuals.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.individuals.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.setup_without_travel.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.setup_without_travel.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.setup_without_travel.a_before')); ?> <a href="/establishing-companies" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.faq.setup_without_travel.a_link')); ?></a> <?php echo e(__('home.faq.setup_without_travel.a_after')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.arbitration.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.arbitration.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.arbitration.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.china_gcc.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.china_gcc.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.china_gcc.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.where.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.where.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.where.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.contact.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.contact.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.contact.a_before')); ?> <bdi dir="ltr"><?php echo e(__('home.faq.contact.a_phone')); ?></bdi><?php echo e(__('home.faq.contact.a_after')); ?></p></details></div><?php else: ?><div class="faq-list"><details open=""><summary><h3><?php echo e(__('home.faq.foreign_ownership.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.foreign_ownership.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.foreign_ownership.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.setup_without_travel.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.setup_without_travel.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.setup_without_travel.a_before')); ?> <a href="/establishing-companies" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.faq.setup_without_travel.a_link')); ?></a> <?php echo e(__('home.faq.setup_without_travel.a_after')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.cost.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.cost.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.cost.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.china_gcc.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.china_gcc.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.china_gcc.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.arbitration.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.arbitration.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.arbitration.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.online.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.online.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.online.a_before')); ?> <a href="/legal-advice" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.faq.online.a_link_1')); ?></a> <?php echo e(__('home.faq.online.a_mid')); ?> <a href="/ask-a-lawyer" style="text-decoration: underline; color: rgb(255, 255, 255);"><?php echo e(__('home.faq.online.a_link_2')); ?></a> <?php echo e(__('home.faq.online.a_after')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.difference.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.difference.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.difference.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.where.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.where.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.where.a')); ?></p></details><details><summary><h3><?php echo e(__('home.faq.contact.q')); ?></h3><span class="pm"><?php echo e(__('home.faq.contact.pm')); ?></span></summary><p class="ans"><?php echo e(__('home.faq.contact.a_before')); ?> <bdi dir="ltr"><?php echo e(__('home.faq.contact.a_phone')); ?></bdi><?php echo e(__('home.faq.contact.a_after')); ?></p></details></div><?php endif; ?></div></section><section class="sec" id="contact" style="padding-top: 20px;"><div class="wrap"><div class="cta-box rv in"><div class="info"><span class="eyebrow"><?php echo e(__('home.contact.info_eyebrow_1')); ?></span><h2><?php echo e(__('home.contact.info_h2_2')); ?></h2><p><?php echo e(__('home.contact.info_p_3')); ?></p><?php if(app()->getLocale()==='ar'): ?><div class="contact-list"><a href="tel:+201276299998"><span class="ic"><svg fill="none" height="20" stroke="#fff" stroke-width="1.5" viewbox="0 0 24 24" width="20"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"></path></svg></span><span><?php echo e(__('home.contact.phone_label')); ?> <bdi><?php echo e(__('home.contact.phone_number')); ?></bdi></span></a><a href="mailto:contact@tcmglaw.com"><span class="ic"><svg fill="none" height="20" stroke="#fff" stroke-width="1.5" viewbox="0 0 24 24" width="20"><rect height="16" rx="2" width="20" x="2" y="4"></rect><path d="m2 6 10 7 10-7"></path></svg></span><span><?php echo e(__('home.contact.email')); ?></span></a></div><a class="btn btn-ghost" download="TCMG Company Profile AR.pdf" href="/assets/pdfs/tcmg-company-profile-ar.pdf" style="align-self: flex-start;"><?php echo e(__('home.contact.download')); ?></a><?php else: ?><a class="btn btn-ghost" download="TCMG Company Profile AR.pdf" href="/assets/pdfs/tcmg-company-profile-ar.pdf" style="align-self: flex-start;"><?php echo e(__('home.contact.download')); ?></a><p><?php echo e(__('home.contact.address')); ?></p><div class="contact-list"><a href="tel:+201276299998"><span class="ic"><svg fill="none" height="20" stroke="#fff" stroke-width="1.5" viewbox="0 0 24 24" width="20"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8.1 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"></path></svg></span><span><?php echo e(__('home.contact.phone_label')); ?> <bdi><?php echo e(__('home.contact.phone_number')); ?></bdi></span></a><a href="mailto:contact@tcmglaw.com"><span class="ic"><svg fill="none" height="20" stroke="#fff" stroke-width="1.5" viewbox="0 0 24 24" width="20"><rect height="16" rx="2" width="20" x="2" y="4"></rect><path d="m2 6 10 7 10-7"></path></svg></span><span><?php echo e(__('home.contact.email')); ?></span></a></div><?php endif; ?></div><form action="<?php echo e(route('public.consultation.store')); ?>" method="POST"><input name="_token" type="hidden" value="<?php echo e(csrf_token()); ?>"/><label><?php echo e(__('home.contact.form_label_8')); ?><input aria-invalid="false" autocomplete="name" name="name" required placeholder="<?php echo e(__('home.contact.label_input_placeholder_9')); ?>" value=""/></label><label><?php echo e(__('home.contact.form_label_10')); ?><input aria-invalid="false" autocomplete="tel" dir="ltr" inputmode="tel" name="phone" required placeholder="<?php echo e(__('home.contact.label_input_placeholder_11')); ?>" type="tel" value=""/></label><label class="full"><?php echo e(__('home.contact.form_full_12')); ?><input aria-invalid="false" autocomplete="email" dir="ltr" name="email" placeholder="<?php echo e(__('home.contact.full_input_placeholder_13')); ?>" type="email" value=""/></label><div class="field full sselect"><span class="field-label" id=":rb:-l"><?php echo e(__('home.contact.field_field_label_14')); ?></span><input name="service" type="hidden" value=""/><div class="sselect-box"><button aria-controls=":rb:-list" aria-expanded="false" aria-haspopup="listbox" aria-invalid="false" aria-labelledby=":rb:-l :rb:-v" class="sselect-btn" role="combobox" type="button"><span class="ph" id=":rb:-v"><?php echo e(__('home.contact.sselect_btn_ph_15')); ?></span><svg aria-hidden="true" class="chev" viewbox="0 0 24 24"><path d="M6 9l6 6 6-6"></path></svg></button><ul aria-labelledby=":rb:-l" class="sselect-list" hidden="" id=":rb:-list" role="listbox" tabindex="-1"><li aria-selected="false" class="" id=":rb:-o0" role="option"><span><?php echo e(__('home.contact.li_span_16')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o1" role="option"><span><?php echo e(__('home.contact.li_span_17')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o2" role="option"><span><?php echo e(__('home.contact.li_span_18')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o3" role="option"><span><?php echo e(__('home.contact.li_span_19')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o4" role="option"><span><?php echo e(__('home.contact.li_span_20')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o5" role="option"><span><?php echo e(__('home.contact.li_span_21')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o6" role="option"><span><?php echo e(__('home.contact.li_span_22')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o7" role="option"><span><?php echo e(__('home.contact.li_span_23')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o8" role="option"><span><?php echo e(__('home.contact.li_span_24')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o9" role="option"><span><?php echo e(__('home.contact.li_span_25')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li><li aria-selected="false" class="" id=":rb:-o10" role="option"><span><?php echo e(__('home.contact.li_span_26')); ?></span><svg aria-hidden="true" class="tick" viewbox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"></path></svg></li></ul></div></div><label class="full"><?php echo e(__('home.contact.form_full_27')); ?><textarea aria-invalid="false" name="message" placeholder="<?php echo e(__('home.contact.full_textarea_placeholder_28')); ?>"></textarea></label><button type="submit"><?php echo e(__('home.contact.form_button_29')); ?></button><p class="note"><?php echo e(__('home.contact.form_note_30')); ?> <a href="/privacy-policy" style="text-decoration: underline;"><?php echo e(__('home.contact.note_a_31')); ?></a><?php echo e(__('home.contact.form_note_32')); ?></p></form></div></div></section></div></main>
<footer class="Footer_footer__pQtti"><div class="Footer_topSection__H15y8"><a href="/join-us"><h2>إنضم إلينا</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="<?php echo e(asset('site-reference/arrow-left.svg')); ?>" style="color:transparent" width="50"/></a><a href="/legal-advice"><h2>الإستشارات القانونية</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="<?php echo e(asset('site-reference/arrow-left.svg')); ?>" style="color:transparent" width="50"/></a></div><div class="Footer_midSection__uZNAB"><div class="Footer_left__F3Git"><ul><li class="Footer_boldLink__O_6qK">خدماتنا</li><li><a href="/legal-services">الخدمات القانونية</a></li><li><a href="/legal-advice">الاستشارات القانونية</a></li><li><a href="/establishing-companies">تأسيس الشركات</a></li><li><a href="/corporate">أعمال الشركات</a></li><li><a href="/practices">الممارسات</a></li><li><a href="/sectors">القطاعات</a></li><li><a href="/power-of-attorney">توكيل محامي</a></li><li><a href="/ask-a-lawyer">إسأل محامي</a></li></ul></div><div class="Footer_centerContainer__Lh2uX"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">من نحن</span><a href="/about-us">تعرف علينا</a><a href="/our-professionals">خبراؤنا</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">إنضم إلينا</span><a href="/join-us">إبدأ رحلتك معنا</a><a href="/internship">المتدربين</a><a href="/careers">المحامين</a><a href="/protocol">العلاقات العامة</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">أخبار ورؤي</span><a href="/news-insights">المقالات</a></div></div><div class="Footer_right__s6ko6"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">تواصل معنا</span><a href="/offices">الفروع</a></div><div class="Footer_social__cGivK"><span class="Footer_boldLink__O_6qK">تابعنا علي</span><div class="Footer_socialIcons__PPLhr"><a href="https://www.linkedin.com/company/tcmglawco" target="_blank"><img alt="LinkedIn Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/linkedin.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://x.com/tcmglaw" target="_blank"><img alt="Twitter Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/x.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://youtube.com/@tcmglaw" target="_blank"><img alt="YouTube Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/youtube.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://www.instagram.com/tcmglaw" target="_blank"><img alt="Instagram Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/instgram.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://www.facebook.com/tcmglaw" target="_blank"><img alt="Facebook Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/facebook.svg')); ?>" style="color:transparent" width="25"/></a></div></div></div></div><div class="Footer_centerLinks__IlzuP"><a href="/subscriptions"><span class="Footer_boldLink__O_6qK">إشترك</span></a><a href="/privacy-policy"><span class="Footer_boldLink__O_6qK">سياسة الخصوصية</span></a><a href="/sitemap.xml" target="blank"><span class="Footer_boldLink__O_6qK">خريطة الموقع</span></a></div><div class="Footer_info__uHPve"><p>تعد المجموعة التجارية والبحرية للمحاماة أكبر مكتب محاماة متكامل في تقديم الخدمات القانونية للأفراد والشركات.</p><p>جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027</p></div></footer>
<footer class="FooterMobile_footer__nR5df"><div class="FooterMobile_topIcons__xvFck"><a class="FooterMobile_mainLink__xvfVz" href="/join-us"><h2>إنضم إلينا</h2><img alt="Arrow Left" class="" decoding="async" height="16.36" loading="lazy" src="<?php echo e(asset('site-reference/arrow-left.svg')); ?>" style="color:transparent" width="16.36"/></a><a class="FooterMobile_mainLink__xvfVz" href="/legal-advice"><h2>الإستشارات القانونية</h2><img alt="Arrow Left" class="" decoding="async" height="16.36" loading="lazy" src="<?php echo e(asset('site-reference/arrow-left.svg')); ?>" style="color:transparent" width="16.36"/></a></div><div><div class="FooterMobile_bottomLinks__UcP3C"><ul><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">من نحن</span><ul><li><a href="/about-us">تعرف علينا</a></li><li><a href="/our-professionals">خبراؤنا</a></li></ul></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">خدماتنا</span><div class="FooterMobile_links__mS4Vx"><div><ul><li><a href="/legal-services">الخدمات القانونية</a></li><li><a href="/establishing-companies">تأسيس الشركات</a></li><li><a href="/practices">الممارسات</a></li><li><a href="/power-of-attorney">توكيل محامي</a></li></ul></div><div class="FooterMobile_leftLinks__qlha0"><ul><li><a href="/legal-advice">الاستشارات القانونية</a></li><li><a href="/corporate">أعمال الشركات</a></li><li><a href="/sectors">القطاعات</a></li><li><a href="/ask-a-lawyer">إسأل محامي</a></li></ul></div></div></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">إنضم إلينا</span><div class="FooterMobile_links__mS4Vx"><div><ul><li><a href="/join-us">إبدأ رحلتك معنا</a></li><li><a href="/careers">المحامين</a></li></ul></div><div class="FooterMobile_leftLinks__qlha0"><ul><li><a href="/internship">المتدربين</a></li><li><a href="/protocol">العلاقات العامة</a></li></ul></div></div></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">أخبار ورؤي</span><ul><li><a href="/news-insights">المقالات</a></li></ul></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">تواصل معنا</span><ul><li><a href="/offices">الفروع</a></li></ul></li></ul></div><div class="FooterMobile_social__alXaq"><span class="FooterMobile_boldLink__xb3cQ">تابعنا علي</span><div class="FooterMobile_socialIcons__9O30F"><a href="https://www.linkedin.com/company/tcmglawco" target="_blank"><img alt="LinkedIn Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/linkedin.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://x.com/tcmglaw" target="_blank"><img alt="Twitter Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/x.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://youtube.com/@tcmglaw" target="_blank"><img alt="YouTube Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/youtube.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://www.instagram.com/tcmglaw" target="_blank"><img alt="Instagram Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/instgram.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://www.facebook.com/tcmglaw" target="_blank"><img alt="Facebook Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/facebook.svg')); ?>" style="color:transparent" width="25"/></a></div></div></div><div class="FooterMobile_centerLinks__OVWoC"><a href="/subscriptions"><h2 class="FooterMobile_linkText__l6v0I">إشترك</h2></a><a href="/privacy-policy"><h2 class="FooterMobile_linkText__l6v0I">سياسة الخصوصية</h2></a><a href="/sitemap.xml" target="blank"><h2 class="FooterMobile_linkText__l6v0I">خريطة الموقع</h2></a></div><div class="FooterMobile_info__tyig8"><p>تعد المجموعة التجارية والبحرية للمحاماة أكبر مكتب محاماة متكامل في تقديم الخدمات القانونية للأفراد والشركات.</p><p>جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027</p></div></footer>
<div class="page_iconsChat__S3aq4 rtl"><div class="page_iconsChatOne__mtTNX"><img alt="chat icon" decoding="async" height="44" loading="lazy" src="<?php echo e(asset('site-reference/chat.svg')); ?>" style="color: transparent; cursor: pointer;" width="44"/></div></div>

<script>
(function () {
    function initTcmgAboutCarousel() {
        const section = document.getElementById('about');
        if (!section) return;

        const slidesContainer = section.querySelector('.slides');
        const dotsContainer = section.querySelector('.dots[role="tablist"]');
        if (!slidesContainer || !dotsContainer) return;

        const slides = Array.from(slidesContainer.querySelectorAll(':scope > .slide'));
        const dots = Array.from(dotsContainer.querySelectorAll('button[role="tab"]'));
        if (slides.length !== 3 || dots.length !== slides.length) return;

        let currentIndex = 0;
        let autoAdvanceTimer = null;
        const AUTO_ADVANCE_DELAY = 4500;

        function activateSlide(index) {
            currentIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, i) => {
                const active = i === currentIndex;
                slide.classList.toggle('active', active);
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            });

            dots.forEach((dot, i) => {
                const active = i === currentIndex;
                dot.classList.toggle('active', active);
                dot.setAttribute('aria-selected', active ? 'true' : 'false');
                dot.setAttribute('tabindex', active ? '0' : '-1');
            });
        }

        function stopAutoAdvance() {
            if (autoAdvanceTimer !== null) {
                window.clearInterval(autoAdvanceTimer);
                autoAdvanceTimer = null;
            }
        }

        function startAutoAdvance() {
            stopAutoAdvance();
            autoAdvanceTimer = window.setInterval(function () {
                if (!document.hidden) {
                    activateSlide(currentIndex + 1);
                }
            }, AUTO_ADVANCE_DELAY);
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', function (event) {
                event.preventDefault();
                activateSlide(index);
                startAutoAdvance();
            });

            dot.addEventListener('keydown', function (event) {
                let nextIndex = null;
                if (event.key === 'ArrowLeft' || event.key === 'ArrowDown') {
                    nextIndex = (index + 1) % slides.length;
                } else if (event.key === 'ArrowRight' || event.key === 'ArrowUp') {
                    nextIndex = (index - 1 + slides.length) % slides.length;
                } else if (event.key === 'Home') {
                    nextIndex = 0;
                } else if (event.key === 'End') {
                    nextIndex = slides.length - 1;
                }

                if (nextIndex !== null) {
                    event.preventDefault();
                    activateSlide(nextIndex);
                    dots[nextIndex].focus();
                    startAutoAdvance();
                }
            });
        });

        const activeSlideIndex = slides.findIndex(slide => slide.classList.contains('active'));
        const activeDotIndex = dots.findIndex(dot => dot.classList.contains('active'));
        const initialIndex = activeSlideIndex >= 0 ? activeSlideIndex :
            (activeDotIndex >= 0 ? activeDotIndex : 0);
        activateSlide(initialIndex);
        startAutoAdvance();

        // Autoplay starts immediately on page load and continues without requiring interaction.
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) stopAutoAdvance();
            else startAutoAdvance();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTcmgAboutCarousel, { once: true });
    } else {
        initTcmgAboutCarousel();
    }
})();
</script>

<script>
/* Work-steps section: pinned while the white line fills along the connector from
   the first circle to the last, then the page scrolls on normally. Measured from
   the original site: the section is as tall as the pinned block plus
   100vh * steps * 0.6; the line fills over exactly that distance; a circle turns
   white once the line reaches it (step k at k/steps); the pinned block sits
   centred in the space below the nav. Only active above 768px and when the
   visitor has not asked for reduced motion, same as the original. */
(function () {
    var sec = document.getElementById('process');
    if (!sec) return;
    var inner = sec.querySelector('.pin-inner');
    var steps = [].slice.call(sec.querySelectorAll('.step'));
    if (!inner || !steps.length) return;
    var mq = window.matchMedia('(min-width:769px) and (prefers-reduced-motion:no-preference)');
    var nav = document.querySelector('nav.Nav_nav__o8sSc') || document.querySelector('header');
    var n = steps.length, vh = 0, pinH = 0, pinTop = 0, range = 1, ticking = false;

    function navH() { return nav ? nav.offsetHeight : 0; }

    function measure() {
        vh = window.innerHeight || document.documentElement.clientHeight;
        pinH = inner.offsetHeight;
        pinTop = Math.round(navH() + Math.max(0, (vh - navH() - pinH) / 2));
        range = Math.max(1, vh * n * 0.6);
        sec.style.setProperty('--pin-h', pinH + 'px');
        sec.style.setProperty('--pin-top', pinTop + 'px');
    }

    function paint(p) {
        sec.style.setProperty('--p', p.toFixed(4));
        var lastOn = 0;
        for (var i = 0; i < steps.length; i++) {
            var on = p >= i / n;
            steps[i].classList.toggle('is-on', on);
            steps[i].classList.remove('is-current');
            if (on) lastOn = i;
        }
        steps[lastOn].classList.add('is-current');
    }

    function apply() {
        ticking = false;
        if (!mq.matches) return;
        /* read the section's own position each frame, so late-loading images above it cannot leave the start point stale */
        var p = (pinTop - sec.getBoundingClientRect().top) / range;
        paint(p < 0 ? 0 : (p > 1 ? 1 : p));
    }

    function onScroll() {
        if (!ticking) { ticking = true; requestAnimationFrame(apply); }
    }

    function reset() {
        if (!mq.matches) {
            sec.style.setProperty('--p', '0');
            for (var i = 0; i < steps.length; i++) {
                steps[i].classList.toggle('is-on', i === 0);
                steps[i].classList.toggle('is-current', i === 0);
            }
            return;
        }
        measure();
        apply();
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', reset);
    if (mq.addEventListener) mq.addEventListener('change', reset);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { measure(); apply(); });
    window.addEventListener('load', function () { measure(); apply(); });
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', reset, { once: true });
    } else {
        reset();
    }
})();
</script>

<script src="<?php echo e(asset('js/swiper-bundle.min.js') . '?v=' . (@filemtime(public_path('js/swiper-bundle.min.js')) ?: 1)); ?>"></script>
<script>
/* خبراؤنا carousel: their own settings, measured from the live site - autoplay every
   5000ms after the 300ms transition finishes, coverflow with depth 100 and modifier 2.5,
   centred slides with 100px gaps, looping, draggable. Starts on the first slide, which is
   the CEO (عمر أبو ضيف, الرئيس التنفيذي). */
(function () {
    function init() {
        var els = document.querySelectorAll('.team-slider .swiper');
        if (!els.length || typeof Swiper === 'undefined') return;
        var DESKTOP = {
            effect: 'coverflow',
            coverflowEffect: { rotate: 0, stretch: 0, depth: 100, modifier: 2.5, slideShadows: false, scale: 1 },
            slidesPerView: 'auto',
            centeredSlides: true,
            spaceBetween: 100,
            loop: true,
            speed: 300,
            grabCursor: true,
            watchSlidesProgress: true,
            initialSlide: 0,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: false,
                stopOnLastSlide: false,
                waitForTransition: true
            }
        };
        var MOBILE = {
            effect: 'coverflow',
            coverflowEffect: { rotate: 0, stretch: 0, depth: 600, modifier: 3, slideShadows: false, scale: 1 },
            slidesPerView: 3,
            spaceBetween: 30,
            centeredSlides: true,
            loop: true,
            speed: 300,
            grabCursor: true,
            watchSlidesProgress: true,
            initialSlide: 0,
            breakpoints: {
                0: { slidesPerView: 1, spaceBetween: 10 },
                640: { slidesPerView: 2, spaceBetween: 20 },
                1024: { slidesPerView: 3, spaceBetween: 30 }
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: false,
                stopOnLastSlide: false,
                waitForTransition: true
            }
        };
        for (var i = 0; i < els.length; i++) {
            if (els[i].swiper) continue;
            try { new Swiper(els[i], i === 0 ? DESKTOP : MOBILE); } catch (e) {}
        }
        /* الموبايل: الاسم والمسمى بيظهروا على الكارت اللي في نص السلايدر بس (زي الأصل) */
        function syncCaptions(root) {
            var slides = root.querySelectorAll('.swiper-slide');
            if (!slides.length) return;
            var r = root.getBoundingClientRect();
            var cx = r.left + r.width / 2;
            var best = null, bd = 1e9;
            for (var j = 0; j < slides.length; j++) {
                var b = slides[j].getBoundingClientRect();
                var d = Math.abs((b.left + b.width / 2) - cx);
                if (d < bd) { bd = d; best = slides[j]; }
            }
            var CARD_ON = 'h-[310px] page_card__L6oNF bg-gradient-to-b from-[#dddddd00] to-[#dddddd15]';
            var CARD_OFF = 'h-[310px] page_card__L6oNF bg-opacity-0';
            for (var m = 0; m < slides.length; m++) {
                var card = slides[m].firstElementChild;
                if (!card) continue;
                var cap = card.lastElementChild;
                if (!cap || cap === card) continue;
                var on = (slides[m] === best);
                cap.className = on
                    ? 'flex items-center justify-center w-full flex-col gap-1'
                    : 'hidden';
                if (card.classList.contains('page_card__L6oNF')) {
                    card.className = on ? CARD_ON : CARD_OFF;
                }
            }
        }
        for (var k = 1; k < els.length; k++) {
            (function (root) {
                if (!root.swiper) return;
                var timers = [];
                function schedule() {
                    for (var q = 0; q < timers.length; q++) clearTimeout(timers[q]);
                    timers = [];
                    [60, 200, 450, 900].forEach(function (ms) {
                        timers.push(setTimeout(function () { syncCaptions(root); }, ms));
                    });
                }
                ['slideChange', 'slideChangeTransitionEnd', 'transitionEnd', 'transitionStart', 'resize', 'afterInit', 'touchEnd'].forEach(function (ev) {
                    root.addEventListener(ev, schedule);
                });
                if (root.swiper && root.swiper.on) {
                    root.swiper.on('slideChangeTransitionEnd', schedule);
                    root.swiper.on('loopFix', schedule);
                }
                schedule();
                window.addEventListener('load', schedule);
            })(els[k]);
        }
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
    else init();
})();
</script>

<script src="<?php echo e(asset('js/flickity.pkgd.min.js') . '?v=' . (@filemtime(public_path('js/flickity.pkgd.min.js')) ?: 1)); ?>"></script>
<script>
/* فروعنا slider: their own settings, measured from their live site - wrapAround, autoplay
   advancing every 6007ms, does not pause on hover, dots and prev/next arrows, draggable, RTL.
   Starts on القاهرة. */
(function () {
    function init() {
        var el = document.querySelector('.offices-carousel');
        if (!el || typeof Flickity === 'undefined' || Flickity.data(el)) return;
        new Flickity(el, {
            wrapAround: true,
            autoPlay: 6000,
            pauseAutoPlayOnHover: true,
            prevNextButtons: true,
            pageDots: true,
            draggable: true,
            rightToLeft: true,
            initialIndex: 0,
            selectedAttraction: 0.025,
            friction: 0.28
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
    else init();
})();
</script>


<script>
/* أرقام البار في الصفحة الرئيسية: بتعد لوحدها أول ما تبان، مرة واحدة، زي موقعهم */
(function () {
    function initStats() {
    var box = document.getElementById('stats');
    if (!box) return;
    var items = Array.prototype.slice.call(box.querySelectorAll('[data-count]'));
    if (!items.length) return;
    if (box.__tcmgIO) { try { box.__tcmgIO.disconnect(); } catch (e) {} }
    /* الأرقام تفضل ظاهرة بقيمها النهائية لحد ما القسم يبان (زي الأصل) */
    var done = false;
    function fmt(n) { return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
    function run() {
        if (done) return;
        done = true;
        var targets = items.map(function (el) { return parseInt(el.getAttribute('data-count'), 10) || 0; });
        var prefixes = items.map(function (el) { return el.getAttribute('data-prefix') || ''; });
        var suffixes = items.map(function (el) { return el.getAttribute('data-suffix') || ''; });
        var start = null, DUR = 2000;
        function step(ts) {
            if (start === null) start = ts;
            var x = Math.min(1, (ts - start) / DUR);
            var e = 1 - (1 - x) * (1 - x);
            items.forEach(function (el, i) { var v = Math.round(targets[i] * e); el.textContent = prefixes[i] + (el.hasAttribute('data-plain') ? String(v) : fmt(v)) + suffixes[i]; });
            if (x < 1) requestAnimationFrame(step);
            else items.forEach(function (el, i) { el.textContent = prefixes[i] + (el.hasAttribute('data-plain') ? String(targets[i]) : fmt(targets[i])) + suffixes[i]; });
        }
        requestAnimationFrame(step);
    }
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            if (entries.some(function (e) { return e.isIntersecting; })) { run(); io.disconnect(); }
        }, { threshold: 0.25 });
        box.__tcmgIO = io;
        io.observe(box);
    } else { run(); }
    }
    function boot() { initStats(); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot, { once: true });
    else boot();
    document.addEventListener('tcmg:page', initStats);
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public-home-reference', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tcmg\resources\views/public/home.blade.php ENDPATH**/ ?>