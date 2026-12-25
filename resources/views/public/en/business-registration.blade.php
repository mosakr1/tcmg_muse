@extends('layouts.public-home-reference')
@section('title', 'Book a Corporate Legal Consultation in Egypt | TCMG')
@section('meta_description', "Book a corporate legal consultation in Egypt with TCMG: company formation, business registration and investor support since 1986.")
@section('content')
<link rel="stylesheet" href="@vasset('css/tcmg-booking.css')">
@if(app()->getLocale() === 'en')<style>.page_businessPage__5R0Qv{text-align:left}.booking-sector-button,.booking-sector-options li{text-align:left}main img[src*="arrow-left"]{transform:scaleX(-1)}</style>@endif
@php $isEn = app()->getLocale() === 'en'; $enPrefix = $isEn ? 'en.' : ''; @endphp
<nav class="Nav_nav__o8sSc Nav_transparent__9icSl" dir="rtl"><a aria-label="TCMG الصفحة الرئيسية" class="Nav_logo__98dCe" href="/"><img alt="شعار TCMG مكتب محاماة في مصر" decoding="async" fetchpriority="high" height="70" src="{{ asset('images/tcmg-logo.png') }}" style="color:transparent" width="200"/></a><div class="Nav_menu__wS9Y3"><a href="/about-us">من نحن</a><a href="/legal-services">الخدمات القانونية</a><a href="/practices">الممارسات</a><a href="/sectors">القطاعات</a><a href="/our-professionals">خبراؤنا</a><a href="/#desks">المستثمر الأجنبي</a><a href="/news-insights">المقالات</a><span aria-hidden="true" class="Nav_indicator__lIdmm" style="transform: translateX(0px); width: 56px; opacity: 0;"></span></div><div class="Nav_side__EwZt9"><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_hideM__GYUxT" type="button"><svg fill="none" height="24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M21.11 21.11 16.5 16.5m0 0a8.495 8.495 0 0 0-2.756-13.853 8.494 8.494 0 1 0 2.755 13.852" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg></button><a class="Nav_hideM__GYUxT" href="/offices">فروعنا</a><span class="Nav_sep__d7qGq Nav_hideM__GYUxT">|</span><span class="tcmg-lang" aria-disabled="true">EN</span><a class="Nav_ctaMini__sNsKM" href="/legal-advice#reserve">احجز استشارة</a><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_showM___1Ty8" type="button"><img alt="" decoding="async" height="22" loading="lazy" src="{{ asset('images/menu/searchwhite.svg') }}" style="color:transparent" width="22"/></button><button aria-expanded="false" aria-label="القائمة" class="Nav_iconBtn__C1GLi" type="button"><img alt="" decoding="async" height="26" loading="lazy" src="{{ asset('images/menu/hamburger.svg') }}" style="color:transparent" width="26"/></button></div></nav>
<main class="page_businessPage__5R0Qv" dir="{{ $isEn ? 'ltr' : 'rtl' }}" lang="{{ app()->getLocale() }}"><section>
<h1>Book a Corporate Legal Consultation</h1>
<div class="page_formPage__hIecy">
<form id="businessForm" novalidate autocomplete="off">
<div class="page_additionalInfo__MZQ3l">
<div class="page_inpContainer__RQmDn"><label for="business_company_name">{{ __('booking.company_name') }}</label><div class="page_inp__2OWrr"><input id="business_company_name" name="company_name" type="text" autocomplete="off" placeholder="{{ __('booking.company_name') }}"><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/solar_user-bold.svg') }}"></div></div><div class="booking-error" data-error-for="company_name"></div></div>
<div class="page_inpContainer__RQmDn"><label for="business_email">{{ __('booking.company_email') }}</label><div class="page_inp__2OWrr"><input id="business_email" name="email" type="email" autocomplete="off" placeholder="{{ __('booking.company_email') }}"><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/ic_round-email.svg') }}"></div></div><div class="booking-error" data-error-for="email"></div></div>
<div class="page_inpContainer__RQmDn"><label for="business_phone">{{ __('booking.company_phone') }}</label><div class="page_inp__2OWrr"><input id="business_phone" name="phone" type="tel" autocomplete="off" placeholder="{{ __('booking.company_phone') }}"><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/ic_round-phone.svg') }}"></div></div><div class="booking-error" data-error-for="phone"></div></div>
<div class="page_inpContainer__RQmDn"><label style="display:none" for="business_industry">{{ __('booking.industry') }}</label><div class="page_inp__2OWrr"><input id="business_industry" name="industry" type="text" placeholder="{{ __('booking.industry') }}"></div><div class="booking-error" data-error-for="industry"></div></div>
<div class="page_inpContainer__RQmDn"><label for="business_country">{{ __('booking.country') }}</label><div class="page_inp__2OWrr"><input id="business_country" name="country" type="text" autocomplete="off" placeholder="{{ __('booking.country') }}"><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/mdi_location.svg') }}"></div></div><div class="booking-error" data-error-for="country"></div></div>
<div class="page_container__4_LSj booking-sector-dropdown" data-sector-dropdown><span class="page_label__vuoWt" id="business_sector_label">{{ __('booking.sector') }}</span><div class="booking-sector-control"><button class="page_heading__OXF6h booking-sector-button" id="business_sector_button" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="business_sector_options" aria-labelledby="business_sector_label business_sector_value"><h3 class="is-placeholder" id="business_sector_value">{{ __('booking.sector_placeholder') }}</h3><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/mdi_arrow-down-drop.svg') }}"></button><ul class="page_options__UpTYM booking-sector-options" id="business_sector_options" role="listbox" aria-labelledby="business_sector_label" hidden><li id="business_sector_option_0" role="option" tabindex="-1" aria-selected="false" data-value="Capital Markets">Capital Markets</li><li id="business_sector_option_1" role="option" tabindex="-1" aria-selected="false" data-value="Mergers & Acquisitions">Mergers & Acquisitions</li><li id="business_sector_option_2" role="option" tabindex="-1" aria-selected="false" data-value="Commercial Arbitration">Commercial Arbitration</li><li id="business_sector_option_3" role="option" tabindex="-1" aria-selected="false" data-value="Real Estate Development & Construction">Real Estate Development & Construction</li><li id="business_sector_option_4" role="option" tabindex="-1" aria-selected="false" data-value="Banking & Finance">Banking & Finance</li><li id="business_sector_option_5" role="option" tabindex="-1" aria-selected="false" data-value="Healthcare">Healthcare</li><li id="business_sector_option_6" role="option" tabindex="-1" aria-selected="false" data-value="Retail & Consumer">Retail & Consumer</li><li id="business_sector_option_7" role="option" tabindex="-1" aria-selected="false" data-value="Litigation">Litigation</li></ul></div><input id="business_sector" name="sector" type="hidden" value=""><div class="booking-error" data-error-for="sector"></div></div>
<div class="page_inpContainer__RQmDn"><label for="business_attendees">{{ __('booking.attendees') }}</label><div class="page_inp__2OWrr"><input id="business_attendees" name="attendees" type="text" inputmode="numeric" placeholder="{{ __('booking.attendees') }}"><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/solar_user-bold.svg') }}"></div></div><div class="booking-error" data-error-for="attendees"></div></div>
<div class="page_inpContainer__RQmDn"><label for="business_specialty">{{ __('booking.specialty') }}</label><div class="page_inp__2OWrr"><input id="business_specialty" name="specialty" type="text" placeholder="{{ __('booking.specialty') }}"><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/category.png') }}"></div></div><div class="booking-error" data-error-for="specialty"></div></div>
<div class="page_message__9Awrb"><label for="business_how">{{ __('booking.how_heard') }}</label><div class="page_inp__zeXmY"><textarea id="business_how" name="how_did_you_hear" placeholder="{{ __('booking.how_heard_placeholder') }}"></textarea><span>{{ $isEn ? '?' : '?' }}</span></div><div class="booking-error" data-error-for="how_did_you_hear"></div></div>
<div class="page_topic__GnpOh"><label for="business_topic">{{ __('booking.topic') }}</label><div class="page_inp__zeXmY"><textarea id="business_topic" name="topic" placeholder="{{ __('booking.topic_placeholder_singular') }}"></textarea><span>{{ $isEn ? '?' : '?' }}</span></div><div class="booking-error" data-error-for="topic"></div></div>
</div>
<div class="page_terms__ldQIT"><input type="checkbox" name="newsletter" value="1" checked><span>{{ __('booking.newsletter_business') }}</span></div>
<button class="page_registerWay__EGjtz" type="submit">{{ __('booking.continue') }}<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
<div class="booking-success" id="businessSuccess" role="status"></div>
<div class="booking-form-error" id="businessError" role="alert"></div>
</form>
</div>
</section></main>
<div class="booking-success-overlay" id="businessSuccessModal" role="dialog" aria-modal="true" aria-labelledby="businessSuccessTitle" hidden><div class="page_successfulPaymentModal__qjWhl booking-success-card" tabindex="-1"><span class="booking-success-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5 12.5 9.2 16.7 19 7" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span id="businessSuccessTitle">{{ __('booking.sent_success') }}</span></div></div>
<footer class="Footer_footer__pQtti"><div class="Footer_topSection__H15y8"><a href="/join-us"><h2>إنضم إلينا</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="50"/></a><a href="/legal-advice#reserve"><h2>الإستشارات القانونية</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="50"/></a></div><div class="Footer_midSection__uZNAB"><div class="Footer_left__F3Git"><ul><li class="Footer_boldLink__O_6qK">خدماتنا</li><li><a href="/legal-services">الخدمات القانونية</a></li><li><a href="/legal-advice#reserve">الاستشارات القانونية</a></li><li><a href="/establishing-companies">تأسيس الشركات</a></li><li><a href="/corporate">أعمال الشركات</a></li><li><a href="/practices">الممارسات</a></li><li><a href="/sectors">القطاعات</a></li><li><a href="/power-of-attorney">توكيل محامي</a></li><li><a href="/ask-a-lawyer">إسأل محامي</a></li></ul></div><div class="Footer_centerContainer__Lh2uX"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">من نحن</span><a href="/about-us">تعرف علينا</a><a href="/our-professionals">خبراؤنا</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">إنضم إلينا</span><a href="/join-us">إبدأ رحلتك معنا</a><a href="/internship">المتدربين</a><a href="/careers">المحامين</a><a href="/protocol">العلاقات العامة</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">أخبار ورؤي</span><a href="/news-insights">المقالات</a></div></div><div class="Footer_right__s6ko6"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">تواصل معنا</span><a href="/offices">الفروع</a></div><div class="Footer_social__cGivK"><span class="Footer_boldLink__O_6qK">تابعنا علي</span><div class="Footer_socialIcons__PPLhr"><a href="https://www.linkedin.com/company/tcmglawco" target="_blank"><img alt="LinkedIn Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/linkedin.svg') }}" style="color:transparent" width="25"/></a><a href="https://x.com/tcmglaw" target="_blank"><img alt="Twitter Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/x.svg') }}" style="color:transparent" width="25"/></a><a href="https://youtube.com/@tcmglaw" target="_blank"><img alt="YouTube Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/youtube.svg') }}" style="color:transparent" width="25"/></a><a href="https://www.instagram.com/tcmglaw" target="_blank"><img alt="Instagram Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/instgram.svg') }}" style="color:transparent" width="25"/></a><a href="https://www.facebook.com/tcmglaw" target="_blank"><img alt="Facebook Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/facebook.svg') }}" style="color:transparent" width="25"/></a></div></div></div></div><div class="Footer_centerLinks__IlzuP"><a href="/subscriptions"><span class="Footer_boldLink__O_6qK">إشترك</span></a><a href="/privacy-policy"><span class="Footer_boldLink__O_6qK">سياسة الخصوصية</span></a><a href="/sitemap.xml" target="blank"><span class="Footer_boldLink__O_6qK">خريطة الموقع</span></a></div><div class="Footer_info__uHPve"><p>تعد المجموعة التجارية والبحرية للمحاماة أكبر مكتب محاماة متكامل في تقديم الخدمات القانونية للأفراد والشركات.</p><p>جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027</p></div></footer><footer class="FooterMobile_footer__nR5df"><div class="FooterMobile_topIcons__xvFck"><a class="FooterMobile_mainLink__xvfVz" href="/join-us"><h2>إنضم إلينا</h2><img alt="Arrow Left" class="" decoding="async" height="16.36" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="16.36"/></a><a class="FooterMobile_mainLink__xvfVz" href="/legal-advice#reserve"><h2>الإستشارات القانونية</h2><img alt="Arrow Left" class="" decoding="async" height="16.36" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="16.36"/></a></div><div><div class="FooterMobile_bottomLinks__UcP3C"><ul><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">من نحن</span><ul><li><a href="/about-us">تعرف علينا</a></li><li><a href="/our-professionals">خبراؤنا</a></li></ul></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">خدماتنا</span><div class="FooterMobile_links__mS4Vx"><div><ul><li><a href="/legal-services">الخدمات القانونية</a></li><li><a href="/establishing-companies">تأسيس الشركات</a></li><li><a href="/practices">الممارسات</a></li><li><a href="/power-of-attorney">توكيل محامي</a></li></ul></div><div class="FooterMobile_leftLinks__qlha0"><ul><li><a href="/legal-advice#reserve">الاستشارات القانونية</a></li><li><a href="/corporate">أعمال الشركات</a></li><li><a href="/sectors">القطاعات</a></li><li><a href="/ask-a-lawyer">إسأل محامي</a></li></ul></div></div></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">إنضم إلينا</span><div class="FooterMobile_links__mS4Vx"><div><ul><li><a href="/join-us">إبدأ رحلتك معنا</a></li><li><a href="/careers">المحامين</a></li></ul></div><div class="FooterMobile_leftLinks__qlha0"><ul><li><a href="/internship">المتدربين</a></li><li><a href="/protocol">العلاقات العامة</a></li></ul></div></div></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">أخبار ورؤي</span><ul><li><a href="/news-insights">المقالات</a></li></ul></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">تواصل معنا</span><ul><li><a href="/offices">الفروع</a></li></ul></li></ul></div><div class="FooterMobile_social__alXaq"><span class="FooterMobile_boldLink__xb3cQ">تابعنا علي</span><div class="FooterMobile_socialIcons__9O30F"><a href="https://www.linkedin.com/company/tcmglawco" target="_blank"><img alt="LinkedIn Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/linkedin.svg') }}" style="color:transparent" width="25"/></a><a href="https://x.com/tcmglaw" target="_blank"><img alt="Twitter Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/x.svg') }}" style="color:transparent" width="25"/></a><a href="https://youtube.com/@tcmglaw" target="_blank"><img alt="YouTube Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/youtube.svg') }}" style="color:transparent" width="25"/></a><a href="https://www.instagram.com/tcmglaw" target="_blank"><img alt="Instagram Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/instgram.svg') }}" style="color:transparent" width="25"/></a><a href="https://www.facebook.com/tcmglaw" target="_blank"><img alt="Facebook Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/facebook.svg') }}" style="color:transparent" width="25"/></a></div></div></div><div class="FooterMobile_centerLinks__OVWoC"><a href="/subscriptions"><h2 class="FooterMobile_linkText__l6v0I">إشترك</h2></a><a href="/privacy-policy"><h2 class="FooterMobile_linkText__l6v0I">سياسة الخصوصية</h2></a><a href="/sitemap.xml" target="blank"><h2 class="FooterMobile_linkText__l6v0I">خريطة الموقع</h2></a></div><div class="FooterMobile_info__tyig8"><p>تعد المجموعة التجارية والبحرية للمحاماة أكبر مكتب محاماة متكامل في تقديم الخدمات القانونية للأفراد والشركات.</p><p>جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027</p></div></footer>
<script>
(function () {
  function clearTransientFields() {
    document.querySelectorAll('form[autocomplete="off"] input, form[autocomplete="off"] textarea, form[autocomplete="off"] select').forEach(function (field) {
      if (field.name === '_token') return;
      if (field.type === 'checkbox' || field.type === 'radio') field.checked = field.defaultChecked;
      else if (field.tagName === 'SELECT') field.selectedIndex = 0;
      else field.value = '';
    });
    var sectorValue = document.getElementById('business_sector_value');
    var sectorButton = document.getElementById('business_sector_button');
    var sectorOptions = document.getElementById('business_sector_options');
    if (sectorValue) { sectorValue.textContent = @json(__('booking.sector_placeholder')); sectorValue.classList.add('is-placeholder'); }
    if (sectorButton) sectorButton.setAttribute('aria-expanded', 'false');
    if (sectorOptions) {
      sectorOptions.hidden = true;
      sectorOptions.querySelectorAll('[role="option"]').forEach(function (option) { option.setAttribute('aria-selected', 'false'); });
    }
    var codeForm = document.getElementById('passwordCodeForm');
    var resetForm = document.getElementById('passwordResetForm');
    if (codeForm && resetForm) { codeForm.hidden = false; resetForm.hidden = true; }
  }
  clearTransientFields();
  window.addEventListener('pageshow', clearTransientFields);
  window.addEventListener('popstate', clearTransientFields);
})();
</script>
<script>
(function () {
  var form = document.getElementById('businessForm');
  var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  var sectorDropdown = form.querySelector('[data-sector-dropdown]');
  var sectorButton = document.getElementById('business_sector_button');
  var sectorValue = document.getElementById('business_sector_value');
  var sectorOptions = document.getElementById('business_sector_options');
  var sectorInput = document.getElementById('business_sector');
  var sectorItems = Array.prototype.slice.call(sectorOptions.querySelectorAll('[role="option"]'));
  var successModal = document.getElementById('businessSuccessModal');
  var successCard = successModal.querySelector('.booking-success-card');
  var submitting = false;
  function openSuccessModal() {
    successModal.hidden = false;
    successModal.classList.add('is-open');
    successCard.focus();
  }
  function closeSuccessModal() {
    if (successModal.hidden) return;
    successModal.hidden = true;
    successModal.classList.remove('is-open');
    form.querySelector('[type="submit"]').focus();
  }
  successModal.addEventListener('click', function (event) {
    if (event.target === successModal) closeSuccessModal();
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !successModal.hidden) closeSuccessModal();
  });
  function clearErrors() {
    form.querySelectorAll('.booking-error').forEach(function (el) { el.textContent=''; el.classList.remove('is-visible'); });
    form.querySelectorAll('.booking-input, .booking-sector-button').forEach(function (el) { el.classList.remove('is-invalid'); });
  }
  function showErrors(errors) {
    clearErrors();
    Object.keys(errors || {}).forEach(function (field) {
      var message = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
      var error = form.querySelector('[data-error-for="' + field + '"]');
      var input = field === 'sector' ? sectorButton : form.querySelector('[name="' + field + '"]');
      if (error) { error.textContent = message; error.classList.add('is-visible'); }
      if (input) input.classList.add('is-invalid');
    });
  }
  function setSectorOpen(open, focusIndex) {
    sectorOptions.hidden = !open;
    sectorButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open && typeof focusIndex === 'number' && sectorItems[focusIndex]) {
      sectorItems[focusIndex].focus();
    }
  }
  function selectedSectorIndex() {
    var index = sectorItems.findIndex(function (item) { return item.dataset.value === sectorInput.value; });
    return index >= 0 ? index : 0;
  }
  function chooseSector(item) {
    sectorInput.value = item.dataset.value;
    sectorValue.textContent = item.textContent.trim();
    sectorValue.classList.remove('is-placeholder');
    sectorItems.forEach(function (option) {
      option.setAttribute('aria-selected', option === item ? 'true' : 'false');
    });
    var error = form.querySelector('[data-error-for="sector"]');
    if (error) { error.textContent = ''; error.classList.remove('is-visible'); }
    sectorButton.classList.remove('is-invalid');
    sectorInput.dispatchEvent(new Event('input', { bubbles: true }));
    sectorInput.dispatchEvent(new Event('change', { bubbles: true }));
    setSectorOpen(false);
    sectorButton.focus();
  }
  sectorButton.addEventListener('click', function () {
    setSectorOpen(sectorOptions.hidden);
  });
  sectorButton.addEventListener('keydown', function (event) {
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
      event.preventDefault();
      setSectorOpen(true, event.key === 'ArrowUp' && !sectorInput.value ? sectorItems.length - 1 : selectedSectorIndex());
    } else if (event.key === 'Escape' && !sectorOptions.hidden) {
      event.preventDefault();
      setSectorOpen(false);
    }
  });
  sectorItems.forEach(function (item, index) {
    item.addEventListener('click', function () { chooseSector(item); });
    item.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        var next = event.key === 'ArrowDown'
          ? Math.min(index + 1, sectorItems.length - 1)
          : Math.max(index - 1, 0);
        sectorItems[next].focus();
      } else if (event.key === 'Home' || event.key === 'End') {
        event.preventDefault();
        sectorItems[event.key === 'Home' ? 0 : sectorItems.length - 1].focus();
      } else if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        chooseSector(item);
      } else if (event.key === 'Escape') {
        event.preventDefault();
        setSectorOpen(false);
        sectorButton.focus();
      } else if (event.key === 'Tab') {
        setSectorOpen(false);
      }
    });
  });
  document.addEventListener('click', function (event) {
    if (!sectorOptions.hidden && !sectorDropdown.contains(event.target)) setSectorOpen(false);
  });
  form.addEventListener('reset', function () {
    window.setTimeout(function () {
      sectorValue.textContent = @json(__('booking.sector_placeholder'));
      sectorValue.classList.add('is-placeholder');
      sectorItems.forEach(function (option) { option.setAttribute('aria-selected', 'false'); });
      setSectorOpen(false);
    }, 0);
  });
  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    var data = Object.fromEntries(new FormData(form).entries());
    var errors = {};
    [['company_name'],['email'],['phone'],['industry'],['country'],['sector'],['attendees'],['specialty'],['how_did_you_hear'],['topic']].forEach(function(pair){ if(!String(data[pair[0]]||'').trim()) errors[pair[0]]=[@json(__('booking.msg_required'))]; });
    if (Object.keys(errors).length) {
      showErrors(errors);
      form.querySelector('.is-invalid:not([type="hidden"])')?.focus();
      return;
    }
    if (submitting) return;
    submitting = true;
    clearErrors();
    var button = form.querySelector('[type="submit"]');
    var success = document.getElementById('businessSuccess');
    var formError = document.getElementById('businessError');
    success.classList.remove('is-visible'); formError.classList.remove('is-visible');
    button.disabled = true;
    try {
      var response = await fetch(@json(route($enPrefix.'public.business-registration.store')), {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      });
      var result = await response.json();
      if (!response.ok || !result.ok) {
        showErrors(result.errors || {});
        formError.textContent = result.message || @json(__('booking.msg_review_data'));
        formError.classList.add('is-visible');
        return;
      }
      success.textContent = '';
      success.classList.remove('is-visible');
      form.reset();
      openSuccessModal();
    } catch (e) {
      formError.textContent = @json(__('booking.msg_conn_error'));
      formError.classList.add('is-visible');
    } finally {
      submitting = false;
      button.disabled = false;
    }
  });
})();
</script>
@endsection
