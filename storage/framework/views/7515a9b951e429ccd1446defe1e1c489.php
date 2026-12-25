<?php $__env->startSection('title', __('booking.signup_title')); ?>
<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/tcmg-booking.css') . '?v=' . (@filemtime(public_path('css/tcmg-booking.css')) ?: 1)); ?>">
<?php if(app()->getLocale() === 'en'): ?><style>main img[src*="arrow-left"]{transform:scaleX(-1)}</style><?php endif; ?>
<?php $isEn = app()->getLocale() === 'en'; $enPrefix = $isEn ? 'en.' : ''; ?>
<nav class="Nav_nav__o8sSc Nav_transparent__9icSl" dir="rtl"><a aria-label="TCMG الصفحة الرئيسية" class="Nav_logo__98dCe" href="/"><img alt="شعار TCMG مكتب محاماة في مصر" decoding="async" fetchpriority="high" height="70" src="<?php echo e(asset('images/tcmg-logo.png')); ?>" style="color:transparent" width="200"/></a><div class="Nav_menu__wS9Y3"><a href="/about-us">من نحن</a><a href="/legal-services">الخدمات القانونية</a><a href="/practices">الممارسات</a><a href="/sectors">القطاعات</a><a href="/our-professionals">خبراؤنا</a><a href="/#desks">المستثمر الأجنبي</a><a href="/news-insights">المقالات</a><span aria-hidden="true" class="Nav_indicator__lIdmm" style="transform: translateX(0px); width: 56px; opacity: 0;"></span></div><div class="Nav_side__EwZt9"><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_hideM__GYUxT" type="button"><svg fill="none" height="24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M21.11 21.11 16.5 16.5m0 0a8.495 8.495 0 0 0-2.756-13.853 8.494 8.494 0 1 0 2.755 13.852" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg></button><a class="Nav_hideM__GYUxT" href="/offices">فروعنا</a><span class="Nav_sep__d7qGq Nav_hideM__GYUxT">|</span><span class="tcmg-lang" aria-disabled="true">EN</span><a class="Nav_ctaMini__sNsKM" href="/legal-advice#reserve">احجز استشارة</a><button aria-label="بحث" class="Nav_iconBtn__C1GLi Nav_showM___1Ty8" type="button"><img alt="" decoding="async" height="22" loading="lazy" src="<?php echo e(asset('images/menu/searchwhite.svg')); ?>" style="color:transparent" width="22"/></button><button aria-expanded="false" aria-label="القائمة" class="Nav_iconBtn__C1GLi" type="button"><img alt="" decoding="async" height="26" loading="lazy" src="<?php echo e(asset('images/menu/hamburger.svg')); ?>" style="color:transparent" width="26"/></button></div></nav>
<main dir="<?php echo e($isEn ? 'ltr' : 'rtl'); ?>" lang="<?php echo e(app()->getLocale()); ?>">
<div class="page_registerCard__ZSNDb"><div>
<h1 style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap"><?php echo e(__('booking.signup_title')); ?></h1>
<span class="page_header___1il5"><?php echo e(__('booking.create_account')); ?></span>
<form method="POST" action="<?php echo e(route($enPrefix.'signup.store')); ?>" novalidate autocomplete="off">
<?php echo csrf_field(); ?>
<input type="hidden" name="client_category" value="<?php echo e($clientCategory ?? ''); ?>">
<div class="page_inpContainer__RQmDn">
<label style="display:none" for="signupName" class="page_hiddenLabel__evB8B"><?php echo e(__('booking.full_name')); ?></label>
<div class="page_inp__2OWrr"><input id="signupName" name="name" type="text" autocomplete="off" placeholder="<?php echo e(__('booking.full_name')); ?>"><div><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/solar_user-bold.svg')); ?>"></div></div>
<?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="page_error__EKMKE"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<div class="page_inpContainer__RQmDn">
<label style="display:none" for="signupEmail" class="page_hiddenLabel__evB8B"><?php echo e(__('booking.email')); ?></label>
<div class="page_inp__2OWrr"><input id="signupEmail" name="email" type="email" autocomplete="off" placeholder="<?php echo e(__('booking.email')); ?>"><div><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/ic_round-email.svg')); ?>"></div></div>
<?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="page_error__EKMKE"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<div class="page_inpContainer__RQmDn">
<label style="display:none" for="signupPhone" class="page_hiddenLabel__evB8B"><?php echo e(__('booking.phone')); ?></label>
<div class="page_inp__2OWrr"><input id="signupPhone" name="phone" type="tel" autocomplete="off" placeholder="<?php echo e(__('booking.phone')); ?>"><div><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/ic_round-phone.svg')); ?>"></div></div>
<?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="page_error__EKMKE"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<div class="page_inpContainer__RQmDn">
<label style="display:none" for="signupPassword" class="page_hiddenLabel__evB8B"><?php echo e(__('booking.password')); ?></label>
<div class="page_inp__2OWrr"><input id="signupPassword" name="password" type="password" autocomplete="off" placeholder="<?php echo e(__('booking.password')); ?>"><div><button class="booking-eye" type="button" data-toggle-password aria-label="<?php echo e(__('booking.show_password')); ?>"><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/eye-slash.svg')); ?>"></button></div></div>
<?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="page_error__EKMKE"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<div class="page_inpContainer__RQmDn">
<label style="display:none" for="signupPasswordConfirmation" class="page_hiddenLabel__evB8B"><?php echo e(__('booking.confirm_password')); ?></label>
<div class="page_inp__2OWrr"><input id="signupPasswordConfirmation" name="password_confirmation" type="password" autocomplete="off" placeholder="<?php echo e(__('booking.confirm_password')); ?>"><div><button class="booking-eye" type="button" data-toggle-password aria-label="<?php echo e(__('booking.show_password')); ?>"><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/eye-slash.svg')); ?>"></button></div></div>
<?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="page_error__EKMKE"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<button class="page_registerWay__nc3ti" type="submit"><?php echo e(__('booking.continue')); ?><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/arrow-left-black.png')); ?>"></button>
<p class="page_footer__PxXM9"><span><?php echo e(__('booking.have_account')); ?></span><a class="mx-3" href="<?php echo e(route($enPrefix.'login')); ?>"><?php echo e(__('booking.login_link')); ?></a></p>
</form>
</div></div>
</main>
<footer class="Footer_footer__pQtti"><div class="Footer_topSection__H15y8"><a href="/join-us"><h2>إنضم إلينا</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="<?php echo e(asset('site-reference/arrow-left.svg')); ?>" style="color:transparent" width="50"/></a><a href="/legal-advice#reserve"><h2>الإستشارات القانونية</h2><img alt="Arrow Left" class="" decoding="async" height="50" loading="lazy" src="<?php echo e(asset('site-reference/arrow-left.svg')); ?>" style="color:transparent" width="50"/></a></div><div class="Footer_midSection__uZNAB"><div class="Footer_left__F3Git"><ul><li class="Footer_boldLink__O_6qK">خدماتنا</li><li><a href="/legal-services">الخدمات القانونية</a></li><li><a href="/legal-advice#reserve">الاستشارات القانونية</a></li><li><a href="/establishing-companies">تأسيس الشركات</a></li><li><a href="/corporate">أعمال الشركات</a></li><li><a href="/practices">الممارسات</a></li><li><a href="/sectors">القطاعات</a></li><li><a href="/power-of-attorney">توكيل محامي</a></li><li><a href="/ask-a-lawyer">إسأل محامي</a></li></ul></div><div class="Footer_centerContainer__Lh2uX"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">من نحن</span><a href="/about-us">تعرف علينا</a><a href="/our-professionals">خبراؤنا</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">إنضم إلينا</span><a href="/join-us">إبدأ رحلتك معنا</a><a href="/internship">المتدربين</a><a href="/careers">المحامين</a><a href="/protocol">العلاقات العامة</a></div><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">أخبار ورؤي</span><a href="/news-insights">المقالات</a></div></div><div class="Footer_right__s6ko6"><div class="Footer_linkItem__iZlZR"><span class="Footer_boldLink__O_6qK">تواصل معنا</span><a href="/offices">الفروع</a></div><div class="Footer_social__cGivK"><span class="Footer_boldLink__O_6qK">تابعنا علي</span><div class="Footer_socialIcons__PPLhr"><a href="https://www.linkedin.com/company/tcmglawco" target="_blank"><img alt="LinkedIn Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/linkedin.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://x.com/tcmglaw" target="_blank"><img alt="Twitter Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/x.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://youtube.com/@tcmglaw" target="_blank"><img alt="YouTube Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/youtube.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://www.instagram.com/tcmglaw" target="_blank"><img alt="Instagram Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/instgram.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://www.facebook.com/tcmglaw" target="_blank"><img alt="Facebook Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/facebook.svg')); ?>" style="color:transparent" width="25"/></a></div></div></div></div><div class="Footer_centerLinks__IlzuP"><a href="/subscriptions"><span class="Footer_boldLink__O_6qK">إشترك</span></a><a href="/privacy-policy"><span class="Footer_boldLink__O_6qK">سياسة الخصوصية</span></a><a href="/sitemap.xml" target="blank"><span class="Footer_boldLink__O_6qK">خريطة الموقع</span></a></div><div class="Footer_info__uHPve"><p>تعد المجموعة التجارية والبحرية للمحاماة أكبر مكتب محاماة متكامل في تقديم الخدمات القانونية للأفراد والشركات.</p><p>جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027</p></div></footer><footer class="FooterMobile_footer__nR5df"><div class="FooterMobile_topIcons__xvFck"><a class="FooterMobile_mainLink__xvfVz" href="/join-us"><h2>إنضم إلينا</h2><img alt="Arrow Left" class="" decoding="async" height="16.36" loading="lazy" src="<?php echo e(asset('site-reference/arrow-left.svg')); ?>" style="color:transparent" width="16.36"/></a><a class="FooterMobile_mainLink__xvfVz" href="/legal-advice#reserve"><h2>الإستشارات القانونية</h2><img alt="Arrow Left" class="" decoding="async" height="16.36" loading="lazy" src="<?php echo e(asset('site-reference/arrow-left.svg')); ?>" style="color:transparent" width="16.36"/></a></div><div><div class="FooterMobile_bottomLinks__UcP3C"><ul><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">من نحن</span><ul><li><a href="/about-us">تعرف علينا</a></li><li><a href="/our-professionals">خبراؤنا</a></li></ul></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">خدماتنا</span><div class="FooterMobile_links__mS4Vx"><div><ul><li><a href="/legal-services">الخدمات القانونية</a></li><li><a href="/establishing-companies">تأسيس الشركات</a></li><li><a href="/practices">الممارسات</a></li><li><a href="/power-of-attorney">توكيل محامي</a></li></ul></div><div class="FooterMobile_leftLinks__qlha0"><ul><li><a href="/legal-advice#reserve">الاستشارات القانونية</a></li><li><a href="/corporate">أعمال الشركات</a></li><li><a href="/sectors">القطاعات</a></li><li><a href="/ask-a-lawyer">إسأل محامي</a></li></ul></div></div></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">إنضم إلينا</span><div class="FooterMobile_links__mS4Vx"><div><ul><li><a href="/join-us">إبدأ رحلتك معنا</a></li><li><a href="/careers">المحامين</a></li></ul></div><div class="FooterMobile_leftLinks__qlha0"><ul><li><a href="/internship">المتدربين</a></li><li><a href="/protocol">العلاقات العامة</a></li></ul></div></div></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">أخبار ورؤي</span><ul><li><a href="/news-insights">المقالات</a></li></ul></li><li class="FooterMobile_space__dIRLh"><span class="FooterMobile_boldLink__xb3cQ FooterMobile_space__dIRLh">تواصل معنا</span><ul><li><a href="/offices">الفروع</a></li></ul></li></ul></div><div class="FooterMobile_social__alXaq"><span class="FooterMobile_boldLink__xb3cQ">تابعنا علي</span><div class="FooterMobile_socialIcons__9O30F"><a href="https://www.linkedin.com/company/tcmglawco" target="_blank"><img alt="LinkedIn Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/linkedin.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://x.com/tcmglaw" target="_blank"><img alt="Twitter Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/x.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://youtube.com/@tcmglaw" target="_blank"><img alt="YouTube Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/youtube.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://www.instagram.com/tcmglaw" target="_blank"><img alt="Instagram Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/instgram.svg')); ?>" style="color:transparent" width="25"/></a><a href="https://www.facebook.com/tcmglaw" target="_blank"><img alt="Facebook Icon" decoding="async" height="25" loading="lazy" src="<?php echo e(asset('site-reference/facebook.svg')); ?>" style="color:transparent" width="25"/></a></div></div></div><div class="FooterMobile_centerLinks__OVWoC"><a href="/subscriptions"><h2 class="FooterMobile_linkText__l6v0I">إشترك</h2></a><a href="/privacy-policy"><h2 class="FooterMobile_linkText__l6v0I">سياسة الخصوصية</h2></a><a href="/sitemap.xml" target="blank"><h2 class="FooterMobile_linkText__l6v0I">خريطة الموقع</h2></a></div><div class="FooterMobile_info__tyig8"><p>تعد المجموعة التجارية والبحرية للمحاماة أكبر مكتب محاماة متكامل في تقديم الخدمات القانونية للأفراد والشركات.</p><p>جميع حقوق النسخ والنشر محفوظة المجموعة التجارية والبحرية للمحاماة ©2019 ©2027</p></div></footer>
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
    if (sectorValue) { sectorValue.textContent = <?php echo json_encode(__('booking.sector_placeholder'), 15, 512) ?>; sectorValue.classList.add('is-placeholder'); }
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
document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
  button.addEventListener('click', function () {
    var input = button.closest('.page_inp__2OWrr,.booking-input-wrap').querySelector('input');
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.setAttribute('aria-label', show ? <?php echo json_encode(__('booking.hide_password'), 15, 512) ?> : <?php echo json_encode(__('booking.show_password'), 15, 512) ?>);
  });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public-home-reference', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tcmg\resources\views/auth/signup.blade.php ENDPATH**/ ?>