<?php $__env->startSection('title', __('booking.page_title')); ?>
<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/tcmg-booking.css') . '?v=' . (@filemtime(public_path('css/tcmg-booking.css')) ?: 1)); ?>">
<?php if(app()->getLocale() === 'en'): ?><style>.booking-title,.booking-payment-note,.booking-payment-method .booking-payment-method-label,.booking-payment-terms,.booking-sector-button,.booking-client-category-button,.booking-sector-options li,.booking-client-category-options li{text-align:left}.booking-lawyer{flex-direction:row}.booking-phone-tooltip{text-align:left;right:auto;left:-6px}.booking-wrap img[src*="arrow-left"],.booking-modal img[src*="arrow-left"]{transform:scaleX(-1)}@media(max-width:768px){.booking-lawyer{flex-direction:column}}</style><?php endif; ?>
<?php
  $info = $flow['information'] ?? [];
  $lawyerStep = $clientType === 'company' ? 2 : 3;
  $infoStep = $clientType === 'company' ? 3 : 4;
  $paymentStep = $clientType === 'company' ? 4 : 5;
  $isEn = app()->getLocale() === 'en';
  $enPrefix = $isEn ? 'en.' : '';
  $specialtyLabel = collect($specialties)->firstWhere('title', $flow['specialty'] ?? null)['title_label'] ?? ($flow['specialty'] ?? '');
?>
<main class="booking-wrap <?php echo e($clientType === 'individual' && $step === 2 ? 'is-specialty-step' : ''); ?> <?php echo e($step === $lawyerStep ? 'is-lawyer-step' : ''); ?>" dir="<?php echo e($isEn ? 'ltr' : 'rtl'); ?>" lang="<?php echo e(app()->getLocale()); ?>">
  <div class="booking-inner">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px"><h1 class="booking-title" id="bookingTitle"><?php echo e($titles[$step]); ?></h1></div>

    <ol class="booking-steps" id="bookingSteps" aria-label="<?php echo e(__('booking.steps_aria')); ?>">
      <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $number = $index + 1; ?>
        <li class="booking-step <?php echo e($step > $number ? 'is-done' : ($step === $number ? 'is-active' : '')); ?>" data-step="<?php echo e($number); ?>">
          <button type="button" data-step-button="<?php echo e($number); ?>" aria-label="<?php echo e($label); ?>" <?php if($step === $number): ?> aria-current="step" <?php endif; ?>>
            <?php if($step > $number): ?> <svg class="booking-step-check" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12.5 L9.5 18 L20 6" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg> <?php else: ?> <?php echo e($number); ?> <?php endif; ?>
          </button>
          <span class="booking-step-label"><?php echo e($label); ?></span>
        </li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ol>

    
    <section class="booking-pane" data-pane="1" <?php if($step !== 1): ?> hidden <?php endif; ?>>
      <div class="booking-auth-card">
        <div class="page_registerCard__ZSNDb" id="bookingAuthChoices"><div>
          <?php echo e(__('booking.register_with_account')); ?>

          <form onsubmit="return false" autocomplete="off">
          <div class="booking-form-error <?php echo e(session('social_error') ? 'is-visible' : ''); ?>" id="bookingSocialError" role="alert"><?php echo e(session('social_error')); ?></div>
          <div class="booking-social">
            <button class="page_registerWay__nc3ti" type="button" data-social="google"><?php echo e(__('booking.register_google')); ?><img src="<?php echo e(asset('assets/icons/payment/google.svg')); ?>" alt="" width="24" height="24">
            </button>
            <button class="page_registerWay__nc3ti" type="button" data-social="facebook"><?php echo e(__('booking.register_facebook')); ?><img src="<?php echo e(asset('assets/icons/payment/facebook.svg')); ?>" alt="" width="24" height="24">
            </button>
            <button class="page_registerWay__nc3ti" type="button" id="bookingEmailChoice"><?php echo e(__('booking.register_email')); ?><img src="<?php echo e(asset('assets/icons/payment/email.svg')); ?>" alt="" width="24" height="24">
            </button>
          </div>

          </form>
          <?php echo e(__('booking.continue_guest')); ?>

          <form class="booking-guest" id="bookingGuestForm" novalidate autocomplete="off">
            <div class="page_inpContainer__RQmDn">
              <div class="page_inp__2OWrr">
                <input class="booking-input" type="email" name="email" placeholder="<?php echo e(__('booking.email')); ?>" autocomplete="off" value="">
                <div><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/ic_round-email.svg')); ?>"></div>
              </div>
              <div class="booking-error" data-error-for="email"></div>
            </div>
            <button class="page_registerWay__nc3ti" type="submit"><?php echo e(__('booking.continue')); ?><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/arrow-left-black.png')); ?>"></button>
          </form>
        </div></div>

        <div class="page_registerCard__ag1Aa" id="bookingEmailLogin" hidden><div>
          <?php echo e(__('booking.welcome')); ?>

          <div class="booking-form-error" id="bookingLoginError" role="alert"></div>
          <form id="bookingLoginForm" novalidate autocomplete="off">
            <div class="page_inpContainer__RQmDn">
              <div class="page_inp__2OWrr">
                <input class="booking-input" type="email" name="email" placeholder="<?php echo e(__('booking.email')); ?>" autocomplete="off">
                <div><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/ic_round-email.svg')); ?>"></div>
              </div>
              <div class="booking-error" data-error-for="email"></div>
            </div>
            <div class="page_inpContainer__RQmDn">
              <div class="page_inp__2OWrr">
                <input class="booking-input" type="password" name="password" placeholder="<?php echo e(__('booking.password')); ?>" autocomplete="off">
                <div><button class="booking-eye" type="button" data-toggle-password aria-label="<?php echo e(__('booking.show_password')); ?>"><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/eye-slash.svg')); ?>"></button></div>
              </div>
              <div class="booking-error" data-error-for="password"></div>
              <a class="self-start" href="<?php echo e(route($enPrefix.'password.reset')); ?>"><?php echo e(__('booking.forgot_password')); ?></a>
            </div>
            <button class="page_registerWay__4e6DI" type="submit"><?php echo e(__('booking.continue')); ?><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/arrow-left-black.png')); ?>"></button>
            <p class="page_footer__GBX_b"><span><?php echo e(__('booking.first_time')); ?></span><a class="mx-3" href="<?php echo e(route($enPrefix.'signup')); ?>"><?php echo e(__('booking.create_account_link')); ?></a></p>
          </form>
        </div></div>
      </div>
    </section>

    <?php if($clientType === 'individual'): ?>
      
      <section class="booking-pane" data-pane="2" <?php if($step !== 2): ?> hidden <?php endif; ?>>
        <div class="booking-specialties">
          <?php $__currentLoopData = $specialties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $specialty): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button" class="booking-specialty <?php echo e(($flow['specialty'] ?? null) === $specialty['title'] ? 'is-selected' : ''); ?>" data-specialty="<?php echo e($specialty['title']); ?>" data-specialty-label="<?php echo e($specialty['title_label']); ?>">
              <h2><?php echo e($specialty['title_label']); ?></h2>
              <span class="booking-specialty-desc"><span class="booking-radio" aria-hidden="true"></span><span><?php echo e($specialty['desc_label']); ?></span></span>
              <span class="booking-book-now"><span><?php echo e(__('booking.book_now')); ?></span><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/arrow-left-white.png')); ?>"></span>
            </button>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="booking-form-error" id="bookingSpecialtyError" role="alert" ></div>
      </section>
    <?php endif; ?>

    
    <section class="booking-pane" data-pane="<?php echo e($lawyerStep); ?>" <?php if($step !== $lawyerStep): ?> hidden <?php endif; ?>>
      <div class="booking-lawyer-wrap">
        <div class="booking-lawyer">
          <img src="<?php echo e(asset($lawyer['image'])); ?>" alt="<?php echo e($lawyer['name_label']); ?>">
          <div class="booking-lawyer-copy">
            <h2 class="booking-lawyer-name"><span class="booking-radio" aria-hidden="true"></span><?php echo e($lawyer['name_label']); ?></h2>
            <p class="booking-lawyer-bio"><?php echo e($lawyer['bio_label']); ?></p>
          </div>
        </div>
        <div class="booking-form-error" id="bookingLawyerError" role="alert" ></div>
        <div class="booking-actions">
          <button class="page_registerWay__EGjtz booking-lawyer-next" type="button" id="bookingLawyerNext"><?php echo e(__('booking.continue')); ?><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/arrow-left-black.png')); ?>"></button>
        </div>
      </div>
    </section>

    
    <section class="booking-pane" data-pane="<?php echo e($infoStep); ?>" <?php if($step !== $infoStep): ?> hidden <?php endif; ?>>
      <div class="page_additionalInfo__gHRSx">
        <div class="page_formPage__i0waQ"><form id="bookingInfoForm" novalidate autocomplete="off">
          <?php echo e(__('booking.info_intro')); ?>

          <div class="page_inpContainer__RQmDn">
            <label for="bookingName"><?php echo e(__('booking.full_name')); ?></label>
            <div class="page_inp__2OWrr"><input class="booking-input" id="bookingName" name="name" type="text" autocomplete="off" placeholder="<?php echo e(__('booking.full_name')); ?>" value=""><div><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/solar_user-bold.svg')); ?>"></div></div>
            <div class="booking-error" data-error-for="name"></div>
          </div>
          <div class="page_inpContainer__RQmDn">
            <div class="booking-phone-label-row">
              <label for="bookingPhone"><?php echo e(__('booking.phone')); ?></label>
              <?php if($service === 'phone'): ?>
              <span class="booking-phone-help" data-phone-help>
                <button type="button" class="booking-phone-note" aria-label="<?php echo e(__('booking.phone_note_label')); ?>" aria-describedby="bookingPhoneNote" aria-expanded="false">!</button>
                <span class="booking-phone-tooltip" id="bookingPhoneNote" role="tooltip">
                  <?php echo e(__('booking.phone_note')); ?>

                  <a href="<?php echo e($isEn ? '/en' : ''); ?>/payment?service=online&client_type=individual&step=1"><?php echo e(__('booking.book_online')); ?></a>
                </span>
              </span>
              <?php endif; ?>
            </div>
            <div class="page_inp__2OWrr"><input class="booking-input" id="bookingPhone" name="phone" type="tel" autocomplete="off" placeholder="<?php echo e(__('booking.phone')); ?>" value=""><div><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/ic_round-phone.svg')); ?>"></div></div>
            <div class="booking-error" data-error-for="phone"></div>
          </div>
          <?php $selectedClientCategory = ''; ?>
          <div class="page_container__4_LSj booking-client-category-dropdown" data-client-category-dropdown>
            <span class="page_label__vuoWt" id="bookingClientCategoryLabel"><?php echo e(__('booking.client_category_label')); ?></span>
            <div class="booking-sector-control booking-client-category-control">
              <button class="page_heading__OXF6h booking-sector-button booking-client-category-button" id="bookingClientCategoryButton" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="bookingClientCategoryOptions" aria-labelledby="bookingClientCategoryLabel bookingClientCategoryValue"><h3 class="<?php echo e($selectedClientCategory ? '' : 'is-placeholder'); ?>" id="bookingClientCategoryValue"><?php echo e($selectedClientCategory ?: __('booking.client_category')); ?></h3><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/mdi_arrow-down-drop.svg')); ?>"></button>
              <ul class="page_options__UpTYM booking-sector-options booking-client-category-options" id="bookingClientCategoryOptions" role="listbox" aria-labelledby="bookingClientCategoryLabel" hidden><?php $__currentLoopData = [['أفراد', __('booking.category_individual')], ['مؤسسات وشركات', __('booking.category_company')]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$category, $categoryLabel]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li id="booking_client_category_option_<?php echo e($loop->index); ?>" role="option" tabindex="-1" aria-selected="<?php echo e($selectedClientCategory === $category ? 'true' : 'false'); ?>" data-value="<?php echo e($category); ?>"><?php echo e($categoryLabel); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
            <input id="bookingClientCategory" name="client_category" type="hidden" value="<?php echo e($selectedClientCategory); ?>">
            <div class="booking-error" data-error-for="client_category"></div>
          </div>
          <?php if($clientType === 'individual'): ?>
          <div class="page_inpContainer__RQmDn">
            <label for="bookingSpecialty"><?php echo e(__('booking.specialty')); ?></label>
            <div class="page_inp__2OWrr"><input id="bookingSpecialty" type="text" readonly value="<?php echo e($specialtyLabel); ?>"><div><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/category.png')); ?>"></div></div>
          </div>
          <?php endif; ?>
          <?php if($service === 'office'): ?>
          <div class="page_inpContainer__RQmDn"><label for="bookingConsultationAt"><?php echo e(__('booking.consultation_time')); ?></label><div class="page_inp__2OWrr"><input id="bookingConsultationAt" name="consultation_at" type="date" value="" autocomplete="off"></div><div class="booking-error" data-error-for="consultation_at"></div></div>
          <?php echo e(__('booking.office_location')); ?>

          <?php endif; ?>
          <div class="page_inpContainer__RQmDn">
            <label for="bookingTopic"><?php echo e(__('booking.topic')); ?></label>
            <div class="page_inp__zeXmY"><textarea class="booking-input" id="bookingTopic" name="topic" placeholder="<?php echo e(__('booking.topic_placeholder')); ?>"></textarea><span><?php echo e($isEn ? '?' : '؟'); ?></span></div>
            <div class="booking-error" data-error-for="topic"></div>
          </div>
          <div class="page_checkWrapper__6Crll"><label class="page_checkBox__70lHC"><input type="checkbox" name="newsletter" value="1" checked><span><?php echo e(__('booking.newsletter')); ?></span></label></div>
          <div class="booking-actions">
            <button class="page_registerWay__EGjtz" type="submit"><?php echo e(__('booking.continue')); ?><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/arrow-left-black.png')); ?>"></button>
          </div>
        </form></div>
        <?php echo $__env->make('public.partials.booking-summary', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
    </section>

    
    <section class="booking-pane" data-pane="<?php echo e($paymentStep); ?>" <?php if($step !== $paymentStep): ?> hidden <?php endif; ?>>
      <div class="page_followPayment__IZ5u1 booking-payment-layout">
        <div class="page_formPage__MrfMm booking-payment-panel">
          <p class="booking-payment-note"><span class="booking-payment-note-strong"><?php echo e(__('booking.pay_by')); ?></span> <span><?php echo e(__('booking.pay_by_hint')); ?></span></p>
          <div class="page_paymentParent__dS_v2 booking-payment-methods">
          <div class="page_paymentLogo__yw7rW booking-payment-method"><div>
            <span class="booking-payment-method-label"><?php echo e(__('booking.pay_card_label')); ?></span><p>
            <button class="booking-pay-btn booking-pay-btn-card" type="button" data-payment-method="card" dir="ltr" aria-label="<?php echo e(__('booking.pay_card_aria')); ?>">
              <span class="booking-payment-logo booking-payment-logo-apple" aria-hidden="true"><img src="<?php echo e(asset('assets/icons/footer/apple-pay.svg')); ?>" alt=""></span>
              <span class="booking-payment-logo booking-payment-logo-master" aria-hidden="true"><span class="booking-payment-master-mark"><img src="<?php echo e(asset('assets/icons/footer/master.svg')); ?>" alt=""></span><span class="booking-payment-master-text">mastercard</span></span>
              <span class="booking-payment-logo booking-payment-logo-visa" aria-hidden="true"><img src="<?php echo e(asset('assets/icons/footer/visa.svg')); ?>" alt=""></span>
            </button></p></div>
          </div>
          <div class="page_paymentLogo__yw7rW booking-payment-method"><div>
            <span class="booking-payment-method-label"><?php echo e(__('booking.pay_instapay')); ?></span><p>
            <button class="booking-pay-btn booking-pay-btn-instapay" type="button" data-payment-method="instapay" aria-label="<?php echo e(__('booking.pay_instapay')); ?>">
              <img class="instapay-logo" src="<?php echo e(asset('assets/icons/payment/instapay-logo.png')); ?>" alt="">
            </button></p></div>
          </div></div>
          <div class="page_checkWrapper__6Crll booking-payment-terms"><label class="page_checkBox__70lHC">
            <input type="checkbox" id="bookingTerms" checked>
            <span><?php echo e(__('booking.agree_prefix')); ?> <a href="<?php echo e(url(($isEn ? '/en' : '').'/privacy-policy')); ?>"><?php echo e(__('booking.privacy_policy')); ?></a> <?php echo e(__('booking.and')); ?> <a href="<?php echo e(url(($isEn ? '/en' : '').'/cookies')); ?>"><?php echo e(__('booking.terms_of_service')); ?></a></span>
          </label></div>
          <div class="booking-error" id="bookingTermsError"></div>
          <div class="booking-success" id="bookingPaymentSuccess" role="status"></div>
          <div class="booking-form-error" id="bookingPaymentError" role="alert"></div>
        </div>
        <?php echo $__env->make('public.partials.booking-summary', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
    </section>
  </div>
</main>

<div class="booking-notice" id="bookingNotice" role="dialog" aria-modal="true" aria-labelledby="bookingNoticeTitle" <?php if(!$showNotice): ?> hidden <?php endif; ?>>
  <div class="booking-notice-card">
    <h2 id="bookingNoticeTitle"><?php echo e(__('booking.notice_title')); ?></h2>
    <?php echo e(__('booking.notice_body')); ?>

    <button type="button" id="bookingNoticeContinue"><?php echo e(__('booking.notice_continue')); ?></button>
  </div>
</div>

<div class="booking-modal" id="bookingReceiptModal" role="dialog" aria-modal="true" aria-labelledby="bookingReceiptTitle">
  <div class="page_uploadImgModal__ZylE9">
    <button class="booking-modal-close" type="button" id="bookingReceiptClose" aria-label="<?php echo e(__('booking.close')); ?>">×</button>
    <h2 id="bookingReceiptTitle"><?php echo e(__('booking.receipt_title')); ?></h2>
    <?php echo e(__('booking.receipt_body')); ?>

    <label class="booking-receipt" for="bookingReceipt">
      <span style="font-size:64px" aria-hidden="true">▧</span>
      <span id="bookingReceiptLabel"><?php echo e(__('booking.receipt_label')); ?></span>
      <input type="file" id="bookingReceipt" accept="image/*">
    </label>
    <div class="booking-error" id="bookingReceiptError"></div>
    <button type="button" id="bookingReceiptNext"><?php echo e(__('booking.continue')); ?><img alt="" width="24" height="24" src="<?php echo e(asset('assets/icons/form/arrow-left-white.png')); ?>"></button>
    <div class="booking-success" id="bookingReceiptSuccess" role="status"></div>
  </div>
</div>

<script>
(function () {
  var config = {
    step: <?php echo e($step); ?>,
    maxStep: <?php echo e($maxStep); ?>,
    service: <?php echo json_encode($service, 15, 512) ?>,
    clientType: <?php echo json_encode($clientType, 15, 512) ?>,
    titles: <?php echo json_encode($titles, 15, 512) ?>,
    urls: {
      notice: <?php echo json_encode(route($enPrefix.'public.payment.notice'), 15, 512) ?>,
      guest: <?php echo json_encode(route($enPrefix.'public.payment.guest'), 15, 512) ?>,
      login: <?php echo json_encode(route($enPrefix.'public.payment.login'), 15, 512) ?>,
      social: <?php echo json_encode(url('/auth'), 15, 512) ?>,
      locale: <?php echo json_encode(app()->getLocale(), 15, 512) ?>,
      specialty: <?php echo json_encode(route($enPrefix.'public.payment.step.specialty'), 15, 512) ?>,
      lawyer: <?php echo json_encode(route($enPrefix.'public.payment.step.lawyer'), 15, 512) ?>,
      information: <?php echo json_encode(route($enPrefix.'public.payment.step.information'), 15, 512) ?>,
      confirm: <?php echo json_encode(route($enPrefix.'public.payment.confirm'), 15, 512) ?>,
      checkout: <?php echo json_encode(route($enPrefix.'public.payment.checkout'), 15, 512) ?>
    }
  };
  var currentStep = config.step;
  var maxStep = config.maxStep;
  var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  function saveLocal() {
    try {
      localStorage.setItem('tcmg_booking_flow', JSON.stringify({
        service: config.service,
        client_type: config.clientType,
        step: currentStep,
        specialty: document.querySelector('[data-summary-specialty]')?.textContent || null
      }));
    } catch (e) {}
  }

  function clearBookingFields(scope) {
    var root = scope || document;
    root.querySelectorAll('input, textarea, select').forEach(function (field) {
      if (field.name === '_token' || field.id === 'bookingSpecialty') return;
      if (field.type === 'checkbox' || field.type === 'radio') {
        field.checked = field.defaultChecked;
      } else if (field.tagName === 'SELECT') {
        field.selectedIndex = 0;
      } else {
        field.value = '';
      }
      field.classList.remove('is-invalid');
    });
    var categoryValue = root.querySelector('#bookingClientCategoryValue');
    var categoryButton = root.querySelector('#bookingClientCategoryButton');
    var categoryOptions = root.querySelector('#bookingClientCategoryOptions');
    if (categoryValue) {
      categoryValue.textContent = <?php echo json_encode(__('booking.client_category'), 15, 512) ?>;
      categoryValue.classList.add('is-placeholder');
    }
    if (categoryButton) {
      categoryButton.setAttribute('aria-expanded', 'false');
      categoryButton.classList.remove('is-invalid');
    }
    if (categoryOptions) {
      categoryOptions.hidden = true;
      categoryOptions.querySelectorAll('[role="option"]').forEach(function (option) {
        option.setAttribute('aria-selected', 'false');
      });
    }
    root.querySelectorAll('.booking-error, .booking-form-error').forEach(function (error) {
      error.textContent = '';
      error.classList.remove('is-visible');
    });
    var receiptLabel = document.getElementById('bookingReceiptLabel');
    if (receiptLabel && (!scope || scope === document)) {
      receiptLabel.textContent = <?php echo json_encode(__('booking.receipt_label'), 15, 512) ?>;
    }
    var specialtyInput = document.getElementById('bookingSpecialty');
    var selectedSpecialty = document.querySelector('[data-specialty].is-selected');
    if (specialtyInput && !specialtyInput.value && selectedSpecialty) {
      specialtyInput.value = selectedSpecialty.dataset.specialtyLabel || selectedSpecialty.dataset.specialty;
    }
  }

  function clearBookingFieldsFromStep(step) {
    document.querySelectorAll('.booking-pane').forEach(function (pane) {
      if (Number(pane.dataset.pane) >= step) clearBookingFields(pane);
    });
    var receipt = document.getElementById('bookingReceipt');
    if (receipt) receipt.value = '';
    var receiptLabel = document.getElementById('bookingReceiptLabel');
    if (receiptLabel) receiptLabel.textContent = <?php echo json_encode(__('booking.receipt_label'), 15, 512) ?>;
    var terms = document.getElementById('bookingTerms');
    if (terms) terms.checked = terms.defaultChecked;
  }

  function render(step) {
    if (step < currentStep) clearBookingFieldsFromStep(step);
    var specialtyInput = document.getElementById('bookingSpecialty');
    var selectedSpecialty = document.querySelector('[data-specialty].is-selected');
    if (specialtyInput && !specialtyInput.value && selectedSpecialty) {
      specialtyInput.value = selectedSpecialty.dataset.specialtyLabel || selectedSpecialty.dataset.specialty;
    }
    currentStep = step;
    maxStep = Math.max(maxStep, step);
    document.getElementById('bookingTitle').textContent = config.titles[step] || '';
    document.querySelector('.booking-wrap').classList.toggle('is-specialty-step', config.clientType === 'individual' && step === 2);
    document.querySelector('.booking-wrap').classList.toggle('is-lawyer-step', step === (config.clientType === 'company' ? 2 : 3));
    document.querySelectorAll('.booking-pane').forEach(function (pane) {
      pane.hidden = Number(pane.dataset.pane) !== step;
    });
    document.querySelectorAll('.booking-step').forEach(function (item) {
      var number = Number(item.dataset.step);
      item.classList.toggle('is-done', step > number);
      item.classList.toggle('is-active', step === number);
      var button = item.querySelector('button');
      if (step > number) { button.innerHTML = '<svg class="booking-step-check" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12.5 L9.5 18 L20 6" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'; } else { button.textContent = String(number); }
      if (step === number) button.setAttribute('aria-current', 'step');
      else button.removeAttribute('aria-current');
    });
    var url = new URL(window.location.href);
    url.searchParams.set('service', config.service);
    url.searchParams.set('client_type', config.clientType);
    url.searchParams.set('step', String(step));
    history.replaceState(null, '', url.toString());
    saveLocal();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function clearErrors(scope) {
    (scope || document).querySelectorAll('.booking-error').forEach(function (el) {
      el.textContent = '';
      el.classList.remove('is-visible');
    });
    (scope || document).querySelectorAll('.booking-input, .booking-client-category-button').forEach(function (el) {
      el.classList.remove('is-invalid');
    });
  }

  function showErrors(scope, errors) {
    clearErrors(scope);
    Object.keys(errors || {}).forEach(function (field) {
      var message = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
      var error = scope.querySelector('[data-error-for="' + field + '"]');
      var input = field === 'client_category'
        ? scope.querySelector('#bookingClientCategoryButton')
        : scope.querySelector('[name="' + field + '"]');
      if (error) {
        error.textContent = message;
        error.classList.add('is-visible');
      }
      if (input) input.classList.add('is-invalid');
    });
  }

  function setBusy(button, busy) {
    if (!button) return;
    button.disabled = busy;
    button.setAttribute('aria-busy', busy ? 'true' : 'false');
  }

  async function post(url, body, isFormData) {
    var response = await fetch(url, {
      method: 'POST',
      body: body,
      headers: isFormData
        ? { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
        : { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json' }
    });
    var data = {};
    try { data = await response.json(); } catch (e) {}
    return { ok: response.ok && data.ok !== false, status: response.status, data: data };
  }

  function jsonBody(data) { return JSON.stringify(data); }

  document.querySelectorAll('[data-step-button]').forEach(function (button) {
    button.addEventListener('click', function () {
      var target = Number(button.dataset.stepButton);
      if (target < currentStep) render(target);
    });
  });
  document.querySelectorAll('[data-back]').forEach(function (button) {
    button.addEventListener('click', function () {
      if (currentStep > 1) render(currentStep - 1);
    });
  });

  var notice = document.getElementById('bookingNotice');
  document.getElementById('bookingNoticeContinue')?.addEventListener('click', async function () {
    notice.hidden = true;
    try { await post(config.urls.notice, jsonBody({})); } catch (e) {}
  });

  document.getElementById('bookingEmailChoice')?.addEventListener('click', function () {
    document.getElementById('bookingAuthChoices').hidden = true;
    document.getElementById('bookingEmailLogin').hidden = false;
    document.querySelector('#bookingLoginForm [name="email"]')?.focus();
  });

  document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = button.closest('.page_inp__2OWrr,.booking-input-wrap').querySelector('input');
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.setAttribute('aria-label', show ? <?php echo json_encode(__('booking.hide_password'), 15, 512) ?> : <?php echo json_encode(__('booking.show_password'), 15, 512) ?>);
    });
  });

  document.querySelectorAll('[data-social]').forEach(function (button) {
    button.addEventListener('click', function () {
      setBusy(button, true);
      window.location.href = config.urls.social + '/' + button.dataset.social + '/redirect'
        + '?service=' + encodeURIComponent(config.service)
        + '&client_type=' + encodeURIComponent(config.clientType)
        + '&step=1&locale=' + encodeURIComponent(config.urls.locale || 'ar');
    });
  });

  document.getElementById('bookingGuestForm')?.addEventListener('submit', async function (event) {
    event.preventDefault();
    event.stopPropagation();
    event.stopImmediatePropagation();
    var form = event.currentTarget;
    var button = form.querySelector('[type="submit"]');
    var email = form.elements.email.value.trim();
    clearErrors(form);
    if (!email) {
      showErrors(form, { email: [<?php echo json_encode(__('booking.msg_required'), 15, 512) ?>] });
      form.elements.email.focus();
      return;
    }
    setBusy(button, true);
    try {
      var result = await post(config.urls.guest, jsonBody({ email: email }));
      if (!result.ok) {
        showErrors(form, result.data.errors || { email: [result.data.message || <?php echo json_encode(__('booking.msg_continue_fail'), 15, 512) ?>] });
        return;
      }
      var infoEmail = document.getElementById('bookingEmail');
      if (infoEmail && !infoEmail.value) infoEmail.value = email;
      render(result.data.next_step || 2);
    } catch (e) {
      showErrors(form, { email: [<?php echo json_encode(__('booking.msg_conn_error'), 15, 512) ?>] });
    } finally {
      setBusy(button, false);
    }
  });

  document.getElementById('bookingLoginForm')?.addEventListener('submit', async function (event) {
    event.preventDefault();
    var form = event.currentTarget;
    var button = form.querySelector('[type="submit"]');
    var error = document.getElementById('bookingLoginError');
    var email = form.elements.email.value.trim();
    var password = form.elements.password.value;
    clearErrors(form);
    error.textContent = '';
    error.classList.remove('is-visible');
    if (!email || !password) {
      error.textContent = <?php echo json_encode(__('booking.msg_fill_all'), 15, 512) ?>;
      error.classList.add('is-visible');
      return;
    }
    setBusy(button, true);
    try {
      var result = await post(config.urls.login, jsonBody({ email: email, password: password }));
      if (!result.ok) {
        error.textContent = result.data.message || <?php echo json_encode(__('booking.msg_login_fail'), 15, 512) ?>;
        error.classList.add('is-visible');
        return;
      }
      render(result.data.next_step || 2);
    } catch (e) {
      error.textContent = <?php echo json_encode(__('booking.msg_conn_error'), 15, 512) ?>;
      error.classList.add('is-visible');
    } finally {
      setBusy(button, false);
    }
  });

  document.querySelectorAll('[data-specialty]').forEach(function (card) {
    card.addEventListener('click', async function () {
      var error = document.getElementById('bookingSpecialtyError');
      error.textContent = '';
      error.classList.remove('is-visible');
      document.querySelectorAll('[data-specialty]').forEach(function (item) {
        item.classList.toggle('is-selected', item === card);
      });
      setBusy(card, true);
      try {
        var result = await post(config.urls.specialty, jsonBody({ specialty: card.dataset.specialty }));
        if (!result.ok) {
          error.textContent = result.data.message || <?php echo json_encode(__('booking.msg_specialty_fail'), 15, 512) ?>;
          error.classList.add('is-visible');
          if (result.data.next_step) render(result.data.next_step);
          return;
        }
        var specialtyInput=document.getElementById('bookingSpecialty'); if(specialtyInput) specialtyInput.value=card.dataset.specialtyLabel || card.dataset.specialty;
        document.querySelectorAll('[data-summary-specialty]').forEach(function (el) {
          el.textContent = card.dataset.specialtyLabel || card.dataset.specialty;
        });
        render(result.data.next_step || 3);
      } catch (e) {
        error.textContent = <?php echo json_encode(__('booking.msg_conn_error'), 15, 512) ?>;
        error.classList.add('is-visible');
      } finally {
        setBusy(card, false);
      }
    });
  });

  document.getElementById('bookingLawyerNext')?.addEventListener('click', async function (event) {
    var button = event.currentTarget;
    var error = document.getElementById('bookingLawyerError');
    error.textContent = '';
    error.classList.remove('is-visible');
    setBusy(button, true);
    try {
      var result = await post(config.urls.lawyer, jsonBody({ lawyer: <?php echo json_encode($lawyer['name'], 15, 512) ?> }));
      if (!result.ok) {
        error.textContent = result.data.message || <?php echo json_encode(__('booking.msg_continue_fail'), 15, 512) ?>;
        error.classList.add('is-visible');
        if (result.data.next_step) render(result.data.next_step);
        return;
      }
      render(result.data.next_step);
    } catch (e) {
      error.textContent = <?php echo json_encode(__('booking.msg_conn_error'), 15, 512) ?>;
      error.classList.add('is-visible');
    } finally {
      setBusy(button, false);
    }
  });

  /* Remove any duplicated legacy client-category list, keep only the current one */
  document.querySelectorAll('#bookingClientCategoryOptions').forEach(function (list, index, all) {
    if (index < all.length - 1) list.remove();
  });
  document.querySelectorAll('select[name="client_category"]').forEach(function (el) { el.remove(); });
  document.querySelectorAll('[data-client-category-dropdown] ul').forEach(function (list) {
    if (list.id !== 'bookingClientCategoryOptions') list.remove();
  });
  document.querySelectorAll('[data-client-category-dropdown] select').forEach(function (el) { el.remove(); });
  document.querySelectorAll('.booking-wrap select').forEach(function (el) { el.remove(); });
  var clientCategoryDropdown = document.querySelector('[data-client-category-dropdown]');
  var clientCategoryButton = document.getElementById('bookingClientCategoryButton');
  var clientCategoryValue = document.getElementById('bookingClientCategoryValue');
  var clientCategoryOptions = document.getElementById('bookingClientCategoryOptions');
  var clientCategoryInput = document.getElementById('bookingClientCategory');
  var clientCategoryItems = clientCategoryOptions
    ? Array.prototype.slice.call(clientCategoryOptions.querySelectorAll('[role="option"]'))
    : [];
  function setClientCategoryOpen(open, focusIndex) {
    if (!clientCategoryOptions || !clientCategoryButton) return;
    clientCategoryOptions.hidden = !open;
    clientCategoryButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open && typeof focusIndex === 'number' && clientCategoryItems[focusIndex]) {
      clientCategoryItems[focusIndex].focus();
    }
  }
  function selectedClientCategoryIndex() {
    var index = clientCategoryItems.findIndex(function (item) {
      return item.dataset.value === clientCategoryInput.value;
    });
    return index >= 0 ? index : 0;
  }
  function chooseClientCategory(item) {
    clientCategoryInput.value = item.dataset.value;
    clientCategoryValue.textContent = item.textContent.trim();
    clientCategoryValue.classList.remove('is-placeholder');
    clientCategoryItems.forEach(function (option) {
      option.setAttribute('aria-selected', option === item ? 'true' : 'false');
    });
    var error = clientCategoryDropdown.querySelector('[data-error-for="client_category"]');
    if (error) { error.textContent = ''; error.classList.remove('is-visible'); }
    clientCategoryButton.classList.remove('is-invalid');
    clientCategoryInput.dispatchEvent(new Event('input', { bubbles: true }));
    clientCategoryInput.dispatchEvent(new Event('change', { bubbles: true }));
    setClientCategoryOpen(false);
    clientCategoryButton.focus();
  }
  if (clientCategoryButton && clientCategoryOptions && clientCategoryInput) {
    clientCategoryButton.addEventListener('click', function () {
      setClientCategoryOpen(clientCategoryOptions.hidden);
    });
    clientCategoryButton.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        setClientCategoryOpen(true, event.key === 'ArrowUp' && !clientCategoryInput.value
          ? clientCategoryItems.length - 1
          : selectedClientCategoryIndex());
      } else if (event.key === 'Escape' && !clientCategoryOptions.hidden) {
        event.preventDefault();
        setClientCategoryOpen(false);
      }
    });
    clientCategoryItems.forEach(function (item, index) {
      item.addEventListener('click', function () { chooseClientCategory(item); });
      item.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
          event.preventDefault();
          var next = event.key === 'ArrowDown'
            ? Math.min(index + 1, clientCategoryItems.length - 1)
            : Math.max(index - 1, 0);
          clientCategoryItems[next].focus();
        } else if (event.key === 'Home' || event.key === 'End') {
          event.preventDefault();
          clientCategoryItems[event.key === 'Home' ? 0 : clientCategoryItems.length - 1].focus();
        } else if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          chooseClientCategory(item);
        } else if (event.key === 'Escape') {
          event.preventDefault();
          setClientCategoryOpen(false);
          clientCategoryButton.focus();
        } else if (event.key === 'Tab') {
          setClientCategoryOpen(false);
        }
      });
    });
    document.addEventListener('click', function (event) {
      if (!clientCategoryOptions.hidden && !clientCategoryDropdown.contains(event.target)) {
        setClientCategoryOpen(false);
      }
    });
  }

  var phoneHelp = document.querySelector('[data-phone-help]');
  if (phoneHelp) {
    var phoneHelpButton = phoneHelp.querySelector('.booking-phone-note');
    var setPhoneHelpOpen = function (open) {
      phoneHelp.classList.toggle('is-open', open);
      phoneHelpButton.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    phoneHelp.addEventListener('mouseenter', function () { setPhoneHelpOpen(true); });
    phoneHelp.addEventListener('mouseleave', function () {
      if (!phoneHelp.contains(document.activeElement)) setPhoneHelpOpen(false);
    });
    phoneHelp.addEventListener('focusin', function () { setPhoneHelpOpen(true); });
    phoneHelp.addEventListener('focusout', function (event) {
      if (!phoneHelp.contains(event.relatedTarget) && !phoneHelp.matches(':hover')) {
        setPhoneHelpOpen(false);
      }
    });
    phoneHelp.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        event.preventDefault();
        setPhoneHelpOpen(false);
        if (phoneHelp.contains(document.activeElement)) document.activeElement.blur();
      }
    });
  }

  document.getElementById('bookingInfoForm')?.addEventListener('submit', async function (event) {
    event.preventDefault();
    var form = event.currentTarget;
    var button = form.querySelector('[type="submit"]');
    var data = Object.fromEntries(new FormData(form).entries());
    var errors = {};
    if (!String(data.name || '').trim()) errors.name = [<?php echo json_encode(__('booking.msg_name_required'), 15, 512) ?>];
    if (!String(data.phone || '').trim()) errors.phone = [<?php echo json_encode(__('booking.msg_phone_required'), 15, 512) ?>];
    if (!String(data.client_category || '').trim()) errors.client_category = [<?php echo json_encode(__('booking.msg_category_required'), 15, 512) ?>];
    if (!String(data.topic || '').trim()) errors.topic = [<?php echo json_encode(__('booking.msg_topic_required'), 15, 512) ?>];
    if (Object.keys(errors).length) {
      showErrors(form, errors);
      form.querySelector('.is-invalid:not([type="hidden"])')?.focus();
      return;
    }

    clearErrors(form);
    setBusy(button, true);
    try {
      var result = await post(config.urls.information, jsonBody(data));
      if (!result.ok) {
        showErrors(form, result.data.errors || {});
        if (result.data.next_step && result.data.next_step < currentStep) render(result.data.next_step);
        return;
      }
      render(result.data.next_step);
    } catch (e) {
      showErrors(form, { topic: [<?php echo json_encode(__('booking.msg_conn_error'), 15, 512) ?>] });
    } finally {
      setBusy(button, false);
    }
  });

  function termsAccepted() {
    var terms = document.getElementById('bookingTerms');
    var error = document.getElementById('bookingTermsError');
    var accepted = !!(terms && terms.checked);
    error.textContent = accepted ? '' : <?php echo json_encode(__('booking.msg_terms_required'), 15, 512) ?>;
    error.classList.toggle('is-visible', !accepted);
    return accepted;
  }

  document.querySelectorAll('[data-payment-method]').forEach(function (button) {
    button.addEventListener('click', function () {
      if (!termsAccepted()) return;
      if (button.dataset.paymentMethod === 'instapay') {
        document.getElementById('bookingReceiptModal').classList.add('is-open');
        return;
      }
      window.location.href = config.urls.checkout;
    });
  });

  var receiptModal = document.getElementById('bookingReceiptModal');
  document.getElementById('bookingReceiptClose')?.addEventListener('click', function () {
    receiptModal.classList.remove('is-open');
  });
  document.getElementById('bookingReceipt')?.addEventListener('change', function () {
    var file = this.files && this.files[0];
    document.getElementById('bookingReceiptLabel').textContent = file
      ? file.name
      : <?php echo json_encode(__('booking.receipt_label'), 15, 512) ?>;
  });
  document.getElementById('bookingReceiptNext')?.addEventListener('click', async function (event) {
    var button = event.currentTarget;
    var input = document.getElementById('bookingReceipt');
    var error = document.getElementById('bookingReceiptError');
    var success = document.getElementById('bookingReceiptSuccess');
    error.textContent = '';
    error.classList.remove('is-visible');
    success.textContent = '';
    success.classList.remove('is-visible');
    if (!input.files || !input.files[0]) {
      error.textContent = <?php echo json_encode(__('booking.msg_receipt_required'), 15, 512) ?>;
      error.classList.add('is-visible');
      return;
    }
    var body = new FormData();
    body.append('payment_method', 'instapay');
    body.append('terms', '1');
    if (!window.__tcmgConfirmKey) window.__tcmgConfirmKey = 'ck-' + Date.now() + '-' + Math.random().toString(36).slice(2);
    body.append('idempotency_key', window.__tcmgConfirmKey);
    body.append('receipt', input.files[0]);
    setBusy(button, true);
    try {
      var result = await post(config.urls.confirm, body, true);
      if (!result.ok) {
        error.textContent = result.data.message || <?php echo json_encode(__('booking.msg_booking_fail'), 15, 512) ?>;
        error.classList.add('is-visible');
        return;
      }
      success.textContent = result.data.message;
      success.classList.add('is-visible');
      var paymentSuccess = document.getElementById('bookingPaymentSuccess');
      paymentSuccess.textContent = result.data.message;
      paymentSuccess.classList.add('is-visible');
    } catch (e) {
      error.textContent = <?php echo json_encode(__('booking.msg_conn_error'), 15, 512) ?>;
      error.classList.add('is-visible');
    } finally {
      setBusy(button, false);
    }
  });

  clearBookingFields(document);
  window.addEventListener('pageshow', function () { clearBookingFields(document); });
  window.addEventListener('popstate', function () { clearBookingFields(document); });
  render(currentStep);
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public-home-reference', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tcmg\resources\views/public/payment.blade.php ENDPATH**/ ?>