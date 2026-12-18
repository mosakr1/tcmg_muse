@extends('layouts.public-home-reference')
@section('title', 'إستشارة أعمال الشركات')
@section('content')
<link rel="stylesheet" href="@vasset('site-reference/b33b1580a97d616f.css')">
<link rel="stylesheet" href="@vasset('site-reference/8b4c85e3cfe72360.css')">
<link rel="stylesheet" href="@vasset('css/tcmg-legal.css')">
<style>
.biz-wrap{background:#0e152c;color:#fff;min-height:100vh;padding:56px 0 90px;font-family:"janna reg",sans-serif}
.biz-inner{max-width:760px;margin:0 auto;padding:0 24px}
.biz-title{font-size:40px;font-weight:700;text-align:center;margin:0 0 36px}
.biz-form{background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.12);border-radius:14px;padding:36px}
.biz-field{margin-bottom:20px;position:relative}
.biz-field label{display:block;font-size:15px;margin-bottom:8px;color:#e7e9f2}
.biz-input{width:100%;padding:16px 48px 16px 18px;border-radius:8px;border:1px solid rgba(255,255,255,.3);background:transparent;color:#fff;font-size:16px;outline:none}
.biz-input::placeholder{color:#9aa0b4}
.biz-ico{position:absolute;left:16px;bottom:16px;color:#cfd3e0;pointer-events:none;display:flex}
.biz-input:focus{border-color:#fff}
textarea.biz-input{min-height:120px;resize:vertical}
.biz-terms{display:flex;align-items:center;gap:10px;font-size:15px;margin:6px 0 20px}
.biz-terms a{color:#fff;text-decoration:underline}
.biz-submit{width:100%;padding:16px;border-radius:8px;border:0;background:#fff;color:#0e152c;font-size:18px;font-weight:700;cursor:pointer}
.biz-msg{margin-top:16px;text-align:center;font-size:15px}
@media(max-width:600px){.biz-title{font-size:26px}.biz-form{padding:20px}}
</style>
<nav class="Nav_nav__o8sSc Nav_transparent__9icSl" dir="rtl"><a aria-label="TCMG الصفحة الرئيسية" class="Nav_logo__98dCe" href="/"><img alt="شعار TCMG مكتب محاماة في مصر" decoding="async" fetchpriority="high" height="70" src="{{ asset('images/tcmg-logo.png') }}" style="color:transparent" width="200"/></a><div class="Nav_menu__wS9Y3"><a href="/about-us">من نحن</a><a href="/legal-services">الخدمات القانونية</a><a href="/practices">الممارسات</a><a href="/sectors">القطاعات</a><a href="/our-professionals">خبراؤنا</a><a href="/#desks">المستثمر الأجنبي</a><a href="/news-insights">المقالات</a><span aria-hidden="true" class="Nav_indicator__lIdmm" style="transform: translateX(0px); width: 56px; opacity: 0;"></span></div><div class="Nav_side__EwZt9"><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_hideM__GYUxT" type="button"><svg fill="none" height="24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M21.11 21.11 16.5 16.5m0 0a8.495 8.495 0 0 0-2.756-13.853 8.494 8.494 0 1 0 2.755 13.852" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg></button><a class="Nav_hideM__GYUxT" href="/offices">فروعنا</a><span class="Nav_sep__d7qGq Nav_hideM__GYUxT">|</span><span class="tcmg-lang" aria-disabled="true">EN</span><a class="Nav_ctaMini__sNsKM" href="/#contact">احجز استشارة</a><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_showM___1Ty8" type="button"><img alt="" decoding="async" height="22" loading="lazy" src="{{ asset('images/menu/searchwhite.svg') }}" style="color:transparent" width="22"/></button><button aria-expanded="false" aria-label="القائمة" class="Nav_iconBtn__C1GLi" type="button"><img alt="" decoding="async" height="26" loading="lazy" src="{{ asset('images/menu/hamburger.svg') }}" style="color:transparent" width="26"/></button></div></nav>
<div class="biz-wrap" style="padding-top:150px">
  <div class="biz-inner">
    <h1 class="biz-title">إستشارة أعمال الشركات</h1>
    <form class="biz-form" id="bizForm" novalidate>
      <div class="biz-field">
        <label>اسم الشركة</label>
        <input class="biz-input" type="text" name="company_name" placeholder="اسم الشركة">
        <span class="biz-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></span>
      </div>
      <div class="biz-field">
        <label>بريد إلكتروني الشركة</label>
        <input class="biz-input" type="email" name="email" placeholder="بريد إلكتروني الشركة">
        <span class="biz-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m2 7 10 7 10-7"/></svg></span>
      </div>
      <div class="biz-field">
        <label>رقم هاتف الشركة</label>
        <input class="biz-input" type="text" name="phone" placeholder="رقم هاتف الشركة">
        <span class="biz-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>
      </div>
      <div class="biz-field">
        <label>الصناعة</label>
        <input class="biz-input" type="text" name="industry" placeholder="الصناعة">
        <span class="biz-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 21V9l6 4V9l6 4V5l6 4v12z"/></svg></span>
      </div>
      <div class="biz-field">
        <label>الدولة</label>
        <input class="biz-input" type="text" name="country" placeholder="الدولة">
        <span class="biz-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 3 2.5 15 0 18M12 3c-2.5 3-2.5 15 0 18"/></svg></span>
      </div>
      <div class="biz-field">
        <label>القطاع</label>
        <input class="biz-input" type="text" name="sector" placeholder="اختر القطاع من القائمة" list="bizSectors" autocomplete="off">
        <datalist id="bizSectors"></datalist>
        <span class="biz-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 6h16M4 12h16M4 18h10"/></svg></span>
      </div>
      <div class="biz-field">
        <label>عدد الحاضرين</label>
        <input class="biz-input" type="text" name="num_of_attendance" placeholder="عدد الحاضرين">
        <span class="biz-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="9" cy="8" r="3.2"/><path d="M2.5 20c0-3.2 2.9-5 6.5-5s6.5 1.8 6.5 5"/><circle cx="17.5" cy="9" r="2.4"/><path d="M16 15.2c2.8.3 5.5 1.7 5.5 4.8"/></svg></span>
      </div>
      <div class="biz-field">
        <label>التخصص</label>
        <input class="biz-input" type="text" name="major" placeholder="التخصص">
        <span class="biz-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 3v18M5 7h14M7 7l-4 8h8L7 7zm10 0l-4 8h8l-4-8z"/></svg></span>
      </div>
      <div class="biz-field">
        <label>كيف سمعت عنا ؟</label>
        <textarea class="biz-input" name="message" placeholder="كيف سمعت عنا ؟"></textarea>
        <span class="biz-ico" style="bottom:auto;top:50px">؟</span>
      </div>
      <div class="biz-field">
        <label>موضوع الإستشارة</label>
        <textarea class="biz-input" name="how_did_you_hear_about_us" placeholder="اكتب استشارتك هنا"></textarea>
        <span class="biz-ico" style="bottom:auto;top:50px">؟</span>
      </div>
      <label class="biz-terms">
        <input type="checkbox" name="agree_to_privacy" id="bizAgree" checked>
        أوافق على <a href="{{ url('/privacy-policy') }}">سياسة الخصوصية</a>
      </label>
      <button type="submit" class="biz-submit">المتابعة &#8592;</button>
      <div class="biz-msg" id="bizMsg"></div>
    </form>
  </div>
</div>
<footer class="Footer_footer__pQtti"><div class="Footer_topSection__H15y8"><a href="/join-us"><h2>إنضم إلينا</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="50"/></a><a href="/legal-advice"><h2>الإستشارات القانونية</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="{{ asset('site-reference/arrow-left.svg') }}" style="color:transparent" width="50"/></a></div><div class="Footer_midSection__uZNAB"><div class="Footer_left__F3Git"><ul><li class="Footer_boldLink__O_6qK">خدماتنا</li><li><a href="/legal-services">الخدمات القانونية</a></li><li><a href="/legal-advice">الاستشارات القانونية</a></li><li><a href="/establishing-companies">تأسيس الشركات</a></li><li><a href="/corporate">أعمال الشركات</a></li><li><a href="/practices">الممارسات</a></li><li><a href="/sectors">القطاعات</a></li><li><a href="/power-of-attorney">توكيل محامي</a></li><li><a href="/ask-a-lawyer">إسأل محامي</a></li></ul></div><div class="Footer_centerContainer__Lh2uX"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">من نحن</span><a href="/about-us">تعرف علينا</a><a href="/our-professionals">خبراؤنا</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">إنضم إلينا</span><a href="/join-us">إبدأ رحلتك معنا</a><a href="/internship">المتدربين</a><a href="/careers">المحامين</a><a href="/protocol">العلاقات العامة</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">أخبار ورؤي</span><a href="/news-insights">المقالات</a></div></div><div class="Footer_right__s6ko6"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">تواصل معنا</span><a href="/offices">الفروع</a></div><div class="Footer_social__cGivK"><span class="Footer_boldLink__O_6qK">تابعنا علي</span><div class="Footer_socialIcons__PPLhr"><a href="https://www.linkedin.com/company/tcmglawco" target="_blank"><img alt="LinkedIn Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/linkedin.svg') }}" style="color:transparent" width="25"/></a><a href="https://x.com/tcmglaw" target="_blank"><img alt="Twitter Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/x.svg') }}" style="color:transparent" width="25"/></a><a href="https://youtube.com/@tcmglaw" target="_blank"><img alt="YouTube Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/youtube.svg') }}" style="color:transparent" width="25"/></a><a href="https://www.instagram.com/tcmglaw" target="_blank"><img alt="Instagram Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/instgram.svg') }}" style="color:transparent" width="25"/></a><a href="https://m.facebook.com/@tcmglaw/" target="_blank"><img alt="Facebook Icon" decoding="async" height="25" loading="lazy" src="{{ asset('site-reference/facebook.svg') }}" style="color:transparent" width="25"/></a></div></div></div></div><div class="Footer_centerLinks__IlzuP"><a href="/subscriptions"><span class="Footer_boldLink__O_6qK">إشترك</span></a><a href="/privacy-policy"><span class="Footer_boldLink__O_6qK">سياسة الخصوصية</span></a><a href="/sitemap.xml" target="blank"><span class="Footer_boldLink__O_6qK">خريطة الموقع</span></a></div><div class="Footer_info__uHPve"><p>تعد المجموعة التجارية والبحرية للمحاماة أكبر مكتب محاماة متكامل في تقديم الخدمات القانونية للأفراد والشركات.</p><p>جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027</p></div><div class="flex items-center justify-center flex-col gap-3 mt-6 mb-0 flex-wrap"><div class="font-bold ">نحن نقبل الدفع :</div><div class="flex items-center justify-center gap-3"><div><img alt="apple-pay" width="100" height="101" style="color:transparent" src="/assets/icons/footer/apple-pay.svg"></div><div><img alt="INsta" width="100" height="101" style="color:transparent" src="/assets/icons/footer/INsta.svg"></div><div><img alt="meza" width="100" height="101" style="color:transparent" src="/assets/icons/footer/meza.svg"></div><div><img alt="master" width="100" height="101" style="color:transparent" src="/assets/icons/footer/master.svg"></div><div><img alt="visa" width="100" height="101" style="color:transparent" src="/assets/icons/footer/visa.svg"></div><div><img alt="Vodafone" width="100" height="101" style="color:transparent" src="/assets/icons/footer/Vodafone.svg"></div></div></div></footer>
<script>
(function () {
  var form = document.getElementById('bizForm');
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var msg = document.getElementById('bizMsg');
    var fd = new FormData(form);
    if (!fd.get('company_name')) { msg.textContent = 'يرجى إدخال اسم الشركة.'; msg.style.color = '#ff9a9a'; return; }
    if (!fd.get('phone')) { msg.textContent = 'يرجى إدخال رقم هاتف الشركة.'; msg.style.color = '#ff9a9a'; return; }
    var token = document.querySelector('meta[name="csrf-token"]');
    fetch('{{ route('public.business-registration.store') }}', {
      method: 'POST', body: fd,
      headers: token ? { 'X-CSRF-TOKEN': token.getAttribute('content'), 'Accept': 'application/json' } : { 'Accept': 'application/json' }
    }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
      .then(function (res) {
        var ok = res.ok && res.j.ok;
        msg.textContent = ok ? res.j.message : ((res.j && (res.j.message || 'يرجى مراجعة البيانات.')) || 'يرجى مراجعة البيانات.');
        msg.style.color = ok ? '#7ee2a8' : '#ff9a9a';
        if (ok) form.reset();
      })
      .catch(function () { msg.textContent = 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.'; msg.style.color = '#ff9a9a'; });
  });
})();
</script>
@endsection
