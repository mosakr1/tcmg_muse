@extends('layouts.public-home-reference')
@section('title', __('booking.reset_title'))
@section('content')
<link rel="stylesheet" href="@vasset('css/tcmg-booking.css')">
@if(app()->getLocale() === 'en')<style>main img[src*="arrow-left"]{transform:scaleX(-1)}</style>@endif
@php $isEn = app()->getLocale() === 'en'; $enPrefix = $isEn ? 'en.' : ''; @endphp
<nav class="Nav_nav__o8sSc Nav_transparent__9icSl" dir="rtl"><a aria-label="TCMG الصفحة الرئيسية" class="Nav_logo__98dCe" href="/"><img alt="شعار TCMG مكتب محاماة في مصر" decoding="async" fetchpriority="high" height="70" src="{{ asset('images/tcmg-logo.png') }}" style="color:transparent" width="200"/></a><div class="Nav_menu__wS9Y3"><a href="/about-us">من نحن</a><a href="/legal-services">الخدمات القانونية</a><a href="/practices">الممارسات</a><a href="/sectors">القطاعات</a><a href="/our-professionals">خبراؤنا</a><a href="/#desks">المستثمر الأجنبي</a><a href="/news-insights">المقالات</a><span aria-hidden="true" class="Nav_indicator__lIdmm" style="transform: translateX(0px); width: 56px; opacity: 0;"></span></div><div class="Nav_side__EwZt9"><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_hideM__GYUxT" type="button"><svg fill="none" height="24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M21.11 21.11 16.5 16.5m0 0a8.495 8.495 0 0 0-2.756-13.853 8.494 8.494 0 1 0 2.755 13.852" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg></button><a class="Nav_hideM__GYUxT" href="/offices">فروعنا</a><span class="Nav_sep__d7qGq Nav_hideM__GYUxT">|</span><span class="tcmg-lang" aria-disabled="true">EN</span><a class="Nav_ctaMini__sNsKM" href="/legal-advice#reserve">احجز استشارة</a><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_showM___1Ty8" type="button"><img alt="" decoding="async" height="22" loading="lazy" src="{{ asset('images/menu/searchwhite.svg') }}" style="color:transparent" width="22"/></button><button aria-expanded="false" aria-label="القائمة" class="Nav_iconBtn__C1GLi" type="button"><img alt="" decoding="async" height="26" loading="lazy" src="{{ asset('images/menu/hamburger.svg') }}" style="color:transparent" width="26"/></button></div></nav>
<main dir="{{ $isEn ? 'ltr' : 'rtl' }}" lang="{{ app()->getLocale() }}">
<div class="page_registerCard__ag1Aa"><div>
<h1 style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap">{{ __('booking.reset_title') }}</h1>
<span class="page_header__KJH0e booking-reset-head"><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/lock.svg') }}"> {{ __('booking.forgot_heading') }}</span><p>{{ __('booking.reset_intro') }}</p>
<form id="passwordCodeForm" novalidate autocomplete="off">
<div class="page_inpContainer__RQmDn">
<label style="display:none" for="resetEmail" class="page_hiddenLabel__evB8B">{{ __('booking.email') }}</label>
<div class="page_inp__2OWrr"><input id="resetEmail" name="email" type="email" autocomplete="off" placeholder="{{ __('booking.email') }}"><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/ic_round-email.svg') }}"></div></div>
<div class="booking-error" data-error-for="email"></div>
</div>
<button class="page_registerWay__4e6DI" type="submit">{{ __('booking.send_code') }}<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
</form>
<form id="passwordResetForm" hidden novalidate autocomplete="off">
<div class="page_inpContainer__RQmDn">
<label style="display:none" for="resetCode" class="page_hiddenLabel__evB8B">{{ __('booking.reset_code') }}</label>
<div class="page_inp__2OWrr"><input id="resetCode" name="code" type="text" inputmode="numeric" autocomplete="off" maxlength="6" placeholder="{{ __('booking.reset_code') }}"></div>
<div class="booking-error" data-error-for="code"></div>
</div>
<div class="page_inpContainer__RQmDn">
<label style="display:none" for="resetPassword" class="page_hiddenLabel__evB8B">{{ __('booking.new_password') }}</label>
<div class="page_inp__2OWrr"><input id="resetPassword" name="password" type="password" autocomplete="off" placeholder="{{ __('booking.new_password') }}"><div><button class="booking-eye" type="button" data-toggle-password aria-label="{{ __('booking.show_password') }}"><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/eye-slash.svg') }}"></button></div></div>
<div class="booking-error" data-error-for="password"></div>
</div>
<div class="page_inpContainer__RQmDn">
<label style="display:none" for="resetPasswordConfirmation" class="page_hiddenLabel__evB8B">{{ __('booking.confirm_password') }}</label>
<div class="page_inp__2OWrr"><input id="resetPasswordConfirmation" name="password_confirmation" type="password" autocomplete="off" placeholder="{{ __('booking.confirm_password') }}"><div><button class="booking-eye" type="button" data-toggle-password aria-label="{{ __('booking.show_password') }}"><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/eye-slash.svg') }}"></button></div></div>
</div>
<button class="page_registerWay__4e6DI" type="submit">{{ __('booking.change_password') }}<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
</form>
<div class="booking-success" id="passwordResetSuccess" role="status"></div>
<div class="booking-form-error" id="passwordResetError" role="alert"></div>
<p class="page_footer__GBX_b"><a href="{{ route($enPrefix.'login') }}">{{ __('booking.back_to_login') }}</a></p>
</div></div>
</main>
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
  var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  var success = document.getElementById('passwordResetSuccess');
  var formError = document.getElementById('passwordResetError');
  function showError(form, field, message) {
    var error = form.querySelector('[data-error-for="' + field + '"]');
    var input = form.querySelector('[name="' + field + '"]');
    if (error) { error.textContent = message; error.classList.add('is-visible'); }
    if (input) input.classList.add('is-invalid');
  }
  function clear(form) {
    form.querySelectorAll('.booking-error').forEach(function (el) { el.textContent=''; el.classList.remove('is-visible'); });
    form.querySelectorAll('.booking-input').forEach(function (el) { el.classList.remove('is-invalid'); });
    success.classList.remove('is-visible'); formError.classList.remove('is-visible');
  }
  async function post(url, data) {
    var response = await fetch(url, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    var result = {};
    try { result = await response.json(); } catch (e) {}
    return { ok: response.ok && result.ok !== false, result: result };
  }
  document.getElementById('passwordCodeForm').addEventListener('submit', async function (event) {
    event.preventDefault();
    var form = event.currentTarget;
    var email = form.elements.email.value.trim();
    clear(form);
    if (!email) { showError(form, 'email', @json(__('booking.msg_email_required'))); form.elements.email.focus(); return; }
    var button = form.querySelector('[type="submit"]');
    button.disabled = true;
    try {
      var response = await post(@json(route($enPrefix.'password.reset.code')), { email: email });
      if (!response.ok) {
        showError(form, 'email', response.result.errors?.email?.[0] || response.result.message || @json(__('booking.msg_code_send_fail')));
        return;
      }
      success.textContent = response.result.message;
      success.classList.add('is-visible');
      document.getElementById('passwordResetForm').hidden = false;
      document.getElementById('resetCode').focus();
    } catch (e) {
      formError.textContent = @json(__('booking.msg_conn_error'));
      formError.classList.add('is-visible');
    } finally { button.disabled = false; }
  });
  document.getElementById('passwordResetForm').addEventListener('submit', async function (event) {
    event.preventDefault();
    var form = event.currentTarget;
    var email = document.getElementById('resetEmail').value.trim();
    var data = Object.fromEntries(new FormData(form).entries());
    data.email = email;
    clear(form);
    var invalid = false;
    if (!String(data.code || '').trim()) { showError(form, 'code', @json(__('booking.msg_required'))); invalid = true; }
    if (!String(data.password || '')) { showError(form, 'password', @json(__('booking.msg_required'))); invalid = true; }
    if (invalid) return;
    var button = form.querySelector('[type="submit"]');
    button.disabled = true;
    try {
      var response = await post(@json(route($enPrefix.'password.reset.update')), data);
      if (!response.ok) {
        Object.keys(response.result.errors || {}).forEach(function (field) {
          showError(form, field, response.result.errors[field][0]);
        });
        formError.textContent = response.result.message || @json(__('booking.msg_password_change_fail'));
        formError.classList.add('is-visible');
        return;
      }
      success.textContent = response.result.message;
      success.classList.add('is-visible');
      if (response.result.redirect) window.location.href = response.result.redirect;
    } catch (e) {
      formError.textContent = @json(__('booking.msg_conn_error'));
      formError.classList.add('is-visible');
    } finally { button.disabled = false; }
  });
  document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = button.closest('.page_inp__2OWrr,.booking-input-wrap').querySelector('input');
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.setAttribute('aria-label', show ? @json(__('booking.hide_password')) : @json(__('booking.show_password')));
    });
  });
})();
</script>
@endsection
