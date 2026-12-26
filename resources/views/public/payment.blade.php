@extends('layouts.public-home-reference')
@section('title', __('booking.page_title'))
@section('content')
<link rel="stylesheet" href="@vasset('css/tcmg-booking.css')">
@if(app()->getLocale() === 'en')<style>.booking-title,.booking-payment-note,.booking-payment-method .booking-payment-method-label,.booking-payment-terms,.booking-sector-button,.booking-client-category-button,.booking-sector-options li,.booking-client-category-options li{text-align:left}.booking-lawyer{flex-direction:row}.booking-phone-tooltip{text-align:left;right:auto;left:-6px}.booking-wrap img[src*="arrow-left"],.booking-modal img[src*="arrow-left"]{transform:scaleX(-1)}@media(max-width:768px){.booking-lawyer{flex-direction:column}}</style>@endif
@php
  $info = $flow['information'] ?? [];
  $lawyerStep = $clientType === 'company' ? 2 : 3;
  $infoStep = $clientType === 'company' ? 3 : 4;
  $paymentStep = $clientType === 'company' ? 4 : 5;
  $isEn = app()->getLocale() === 'en';
  $enPrefix = $isEn ? 'en.' : '';
  $specialtyLabel = \App\Support\BookingCatalog::specialtyLabel($flow['specialty'] ?? null);
@endphp
<main class="booking-wrap {{ $clientType === 'individual' && $step === 2 ? 'is-specialty-step' : '' }} {{ $step === $lawyerStep ? 'is-lawyer-step' : '' }}" dir="{{ $isEn ? 'ltr' : 'rtl' }}" lang="{{ app()->getLocale() }}">
  <div class="booking-inner">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px"><h1 class="booking-title" id="bookingTitle">{{ $titles[$step] }}</h1></div>

    <ol class="booking-steps" id="bookingSteps" aria-label="{{ __('booking.steps_aria') }}">
      @foreach($steps as $index => $label)
        @php $number = $index + 1; @endphp
        <li class="booking-step {{ $step > $number ? 'is-done' : ($step === $number ? 'is-active' : '') }}" data-step="{{ $number }}">
          <button type="button" data-step-button="{{ $number }}" aria-label="{{ $label }}" @if($step === $number) aria-current="step" @endif>
            @if($step > $number) <svg class="booking-step-check" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12.5 L9.5 18 L20 6" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg> @else {{ $number }} @endif
          </button>
          <span class="booking-step-label">{{ $label }}</span>
        </li>
      @endforeach
    </ol>

    {{-- 1) التسجيل --}}
    <section class="booking-pane" data-pane="1" @if($step !== 1) hidden @endif>
      <div class="booking-auth-card">
        <div class="page_registerCard__ZSNDb" id="bookingAuthChoices"><div>
          {{ __('booking.register_with_account') }}
          <form onsubmit="return false" autocomplete="off">
          <div class="booking-form-error {{ session('social_error') ? 'is-visible' : '' }}" id="bookingSocialError" role="alert">{{ session('social_error') }}</div>
          <div class="booking-social">
            <button class="page_registerWay__nc3ti" type="button" data-social="google">{{ __('booking.register_google') }}<img src="{{ asset('assets/icons/payment/google.svg') }}" alt="" width="24" height="24">
            </button>
            <button class="page_registerWay__nc3ti" type="button" data-social="facebook">{{ __('booking.register_facebook') }}<img src="{{ asset('assets/icons/payment/facebook.svg') }}" alt="" width="24" height="24">
            </button>
            <button class="page_registerWay__nc3ti" type="button" id="bookingEmailChoice">{{ __('booking.register_email') }}<img src="{{ asset('assets/icons/payment/email.svg') }}" alt="" width="24" height="24">
            </button>
          </div>

          </form>
          {{ __('booking.continue_guest') }}
          <form class="booking-guest" id="bookingGuestForm" novalidate autocomplete="off">
            <div class="page_inpContainer__RQmDn">
              <div class="page_inp__2OWrr">
                <input class="booking-input" type="email" name="email" placeholder="{{ __('booking.email') }}" autocomplete="off" value="">
                <div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/ic_round-email.svg') }}"></div>
              </div>
              <div class="booking-error" data-error-for="email"></div>
            </div>
            <button class="page_registerWay__nc3ti" type="submit">{{ __('booking.continue') }}<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
          </form>
        </div></div>

        <div class="page_registerCard__ag1Aa" id="bookingEmailLogin" hidden><div>
          {{ __('booking.welcome') }}
          <div class="booking-form-error" id="bookingLoginError" role="alert"></div>
          <form id="bookingLoginForm" novalidate autocomplete="off">
            <div class="page_inpContainer__RQmDn">
              <div class="page_inp__2OWrr">
                <input class="booking-input" type="email" name="email" placeholder="{{ __('booking.email') }}" autocomplete="off">
                <div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/ic_round-email.svg') }}"></div>
              </div>
              <div class="booking-error" data-error-for="email"></div>
            </div>
            <div class="page_inpContainer__RQmDn">
              <div class="page_inp__2OWrr">
                <input class="booking-input" type="password" name="password" placeholder="{{ __('booking.password') }}" autocomplete="off">
                <div><button class="booking-eye" type="button" data-toggle-password aria-label="{{ __('booking.show_password') }}"><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/eye-slash.svg') }}"></button></div>
              </div>
              <div class="booking-error" data-error-for="password"></div>
              <a class="self-start" href="{{ route($enPrefix.'password.reset') }}">{{ __('booking.forgot_password') }}</a>
            </div>
            <button class="page_registerWay__4e6DI" type="submit">{{ __('booking.continue') }}<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
            <p class="page_footer__GBX_b"><span>{{ __('booking.first_time') }}</span><a class="mx-3" href="{{ route($enPrefix.'signup') }}">{{ __('booking.create_account_link') }}</a></p>
          </form>
        </div></div>
      </div>
    </section>

    @if($clientType === 'individual')
      {{-- 2) التخصص --}}
      <section class="booking-pane" data-pane="2" @if($step !== 2) hidden @endif>
        <div class="booking-specialties">
          @foreach($specialties as $specialty)
            <button type="button" class="booking-specialty {{ \App\Support\BookingCatalog::normalizeSpecialty($flow['specialty'] ?? null) === $specialty['key'] ? 'is-selected' : '' }}" data-specialty="{{ $specialty['key'] }}" data-specialty-label="{{ $specialty['title_label'] }}">
              <h2>{{ $specialty['title_label'] }}</h2>
              <span class="booking-specialty-desc"><span class="booking-radio" aria-hidden="true"></span><span>{{ $specialty['desc_label'] }}</span></span>
              <span class="booking-book-now"><span>{{ __('booking.book_now') }}</span><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-white.png') }}"></span>
            </button>
          @endforeach
        </div>
        <div class="booking-form-error" id="bookingSpecialtyError" role="alert" ></div>
      </section>
    @endif

    {{-- المحامي --}}
    <section class="booking-pane" data-pane="{{ $lawyerStep }}" @if($step !== $lawyerStep) hidden @endif>
      <div class="booking-lawyer-wrap">
        <div class="booking-lawyer">
          <img src="{{ asset($lawyer['image']) }}" alt="{{ $lawyer['name_label'] }}">
          <div class="booking-lawyer-copy">
            <h2 class="booking-lawyer-name"><span class="booking-radio" aria-hidden="true"></span>{{ $lawyer['name_label'] }}</h2>
            <p class="booking-lawyer-bio">{{ $lawyer['bio_label'] }}</p>
          </div>
        </div>
        <div class="booking-form-error" id="bookingLawyerError" role="alert" ></div>
        <div class="booking-actions">
          <button class="page_registerWay__EGjtz booking-lawyer-next" type="button" id="bookingLawyerNext">{{ __('booking.continue') }}<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
        </div>
      </div>
    </section>

    {{-- معلومات --}}
    <section class="booking-pane" data-pane="{{ $infoStep }}" @if($step !== $infoStep) hidden @endif>
      <div class="page_additionalInfo__gHRSx">
        <div class="page_formPage__i0waQ"><form id="bookingInfoForm" novalidate autocomplete="off">
          {{ __('booking.info_intro') }}
          <div class="page_inpContainer__RQmDn">
            <label for="bookingName">{{ __('booking.full_name') }}</label>
            <div class="page_inp__2OWrr"><input class="booking-input" id="bookingName" name="name" type="text" autocomplete="off" placeholder="{{ __('booking.full_name') }}" value=""><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/solar_user-bold.svg') }}"></div></div>
            <div class="booking-error" data-error-for="name"></div>
          </div>
          <div class="page_inpContainer__RQmDn">
            <div class="booking-phone-label-row">
              <label for="bookingPhone">{{ __('booking.phone') }}</label>
              @if($service === 'phone')
              <span class="booking-phone-help" data-phone-help>
                <button type="button" class="booking-phone-note" aria-label="{{ __('booking.phone_note_label') }}" aria-describedby="bookingPhoneNote" aria-expanded="false">!</button>
                <span class="booking-phone-tooltip" id="bookingPhoneNote" role="tooltip">
                  {{ __('booking.phone_note') }}
                  <a href="{{ $isEn ? '/en' : '' }}/payment?service=online&client_type=individual&step=1">{{ __('booking.book_online') }}</a>
                </span>
              </span>
              @endif
            </div>
            <div class="page_inp__2OWrr"><input class="booking-input" id="bookingPhone" name="phone" type="tel" autocomplete="off" placeholder="{{ __('booking.phone') }}" value=""><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/ic_round-phone.svg') }}"></div></div>
            <div class="booking-error" data-error-for="phone"></div>
          </div>
          @php $selectedClientCategory = ''; @endphp
          <div class="page_container__4_LSj booking-client-category-dropdown" data-client-category-dropdown>
            <span class="page_label__vuoWt" id="bookingClientCategoryLabel">{{ __('booking.client_category_label') }}</span>
            <div class="booking-sector-control booking-client-category-control">
              <button class="page_heading__OXF6h booking-sector-button booking-client-category-button" id="bookingClientCategoryButton" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="bookingClientCategoryOptions" aria-labelledby="bookingClientCategoryLabel bookingClientCategoryValue"><h3 class="{{ $selectedClientCategory ? '' : 'is-placeholder' }}" id="bookingClientCategoryValue">{{ $selectedClientCategory ?: __('booking.client_category') }}</h3><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/mdi_arrow-down-drop.svg') }}"></button>
              <ul class="page_options__UpTYM booking-sector-options booking-client-category-options" id="bookingClientCategoryOptions" role="listbox" aria-labelledby="bookingClientCategoryLabel" hidden>@foreach([['individual', __('booking.category_individual')], ['company', __('booking.category_company')]] as [$category, $categoryLabel])<li id="booking_client_category_option_{{ $loop->index }}" role="option" tabindex="-1" aria-selected="{{ $selectedClientCategory === $category ? 'true' : 'false' }}" data-value="{{ $category }}">{{ $categoryLabel }}</li>@endforeach</ul>
            </div>
            <input id="bookingClientCategory" name="client_category" type="hidden" value="{{ $selectedClientCategory }}">
            <div class="booking-error" data-error-for="client_category"></div>
          </div>
          @if($clientType === 'individual')
          <div class="page_inpContainer__RQmDn">
            <label for="bookingSpecialty">{{ __('booking.specialty') }}</label>
            <div class="page_inp__2OWrr"><input id="bookingSpecialty" type="text" readonly value="{{ $specialtyLabel }}"><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/category.png') }}"></div></div>
          </div>
          @endif
          @if($service === 'office')
          <div class="page_inpContainer__RQmDn"><label for="bookingConsultationAt">{{ __('booking.consultation_time') }}</label><div class="page_inp__2OWrr"><input id="bookingConsultationAt" name="consultation_at" type="date" value="" autocomplete="off"></div><div class="booking-error" data-error-for="consultation_at"></div></div>
          {{ __('booking.office_location') }}
          @endif
          <div class="page_inpContainer__RQmDn">
            <label for="bookingTopic">{{ __('booking.topic') }}</label>
            <div class="page_inp__zeXmY"><textarea class="booking-input" id="bookingTopic" name="topic" placeholder="{{ __('booking.topic_placeholder') }}"></textarea><span>{{ $isEn ? '?' : '؟' }}</span></div>
            <div class="booking-error" data-error-for="topic"></div>
          </div>
          <div class="page_checkWrapper__6Crll"><label class="page_checkBox__70lHC"><input type="checkbox" name="newsletter" value="1" checked><span>{{ __('booking.newsletter') }}</span></label></div>
          <div class="booking-actions">
            <button class="page_registerWay__EGjtz" type="submit">{{ __('booking.continue') }}<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
          </div>
        </form></div>
        @include('public.partials.booking-summary')
      </div>
    </section>

    {{-- الدفع --}}
    <section class="booking-pane" data-pane="{{ $paymentStep }}" @if($step !== $paymentStep) hidden @endif>
      <div class="page_followPayment__IZ5u1 booking-payment-layout">
        <div class="page_formPage__MrfMm booking-payment-panel">
          <p class="booking-payment-note"><span class="booking-payment-note-strong">{{ __('booking.pay_by') }}</span> <span>{{ __('booking.pay_by_hint') }}</span></p>
          <div class="page_paymentParent__dS_v2 booking-payment-methods">
          <div class="page_paymentLogo__yw7rW booking-payment-method"><div>
            <span class="booking-payment-method-label">{{ __('booking.pay_card_label') }}</span><p>
            <button class="booking-pay-btn booking-pay-btn-card" type="button" data-payment-method="card" dir="ltr" aria-label="{{ __('booking.pay_card_aria') }}">
              <span class="booking-payment-logo booking-payment-logo-apple" aria-hidden="true"><img src="{{ asset('assets/icons/footer/apple-pay.svg') }}" alt=""></span>
              <span class="booking-payment-logo booking-payment-logo-master" aria-hidden="true"><span class="booking-payment-master-mark"><img src="{{ asset('assets/icons/footer/master.svg') }}" alt=""></span><span class="booking-payment-master-text">mastercard</span></span>
              <span class="booking-payment-logo booking-payment-logo-visa" aria-hidden="true"><img src="{{ asset('assets/icons/footer/visa.svg') }}" alt=""></span>
            </button></p></div>
          </div>
          <div class="page_paymentLogo__yw7rW booking-payment-method"><div>
            <span class="booking-payment-method-label">{{ __('booking.pay_instapay') }}</span><p>
            <button class="booking-pay-btn booking-pay-btn-instapay" type="button" data-payment-method="instapay" aria-label="{{ __('booking.pay_instapay') }}">
              <img class="instapay-logo" src="{{ asset('assets/icons/payment/instapay-logo.png') }}" alt="">
            </button></p></div>
          </div></div>
          <div class="page_checkWrapper__6Crll booking-payment-terms"><label class="page_checkBox__70lHC">
            <input type="checkbox" id="bookingTerms" checked>
            <span>{{ __('booking.agree_prefix') }} <a href="{{ url(($isEn ? '/en' : '').'/privacy-policy') }}">{{ __('booking.privacy_policy') }}</a> {{ __('booking.and') }} <a href="{{ url(($isEn ? '/en' : '').'/cookies') }}">{{ __('booking.terms_of_service') }}</a></span>
          </label></div>
          <div class="booking-error" id="bookingTermsError"></div>
          <div class="booking-form-error" id="bookingPaymentError" role="alert"></div>
        </div>
        @include('public.partials.booking-summary')
      </div>
    </section>
  </div>
</main>

<div class="booking-notice" id="bookingNotice" role="dialog" aria-modal="true" aria-labelledby="bookingNoticeTitle" @if(!$showNotice) hidden @endif>
  <div class="booking-notice-card">
    <h2 id="bookingNoticeTitle">{{ __('booking.notice_title') }}</h2>
    {{ __('booking.notice_body') }}
    <button type="button" id="bookingNoticeContinue">{{ __('booking.notice_continue') }}</button>
  </div>
</div>

<div class="booking-modal" id="bookingReceiptModal" role="dialog" aria-modal="true" aria-labelledby="bookingReceiptTitle">
  <div class="page_uploadImgModal__ZylE9">
    <button class="booking-modal-close" type="button" id="bookingReceiptClose" aria-label="{{ __('booking.close') }}">×</button>
    <h2 id="bookingReceiptTitle">{{ __('booking.receipt_title') }}</h2>
    {{ __('booking.receipt_body') }}
    <label class="booking-receipt" for="bookingReceipt">
      <span style="font-size:64px" aria-hidden="true">▧</span>
      <span id="bookingReceiptLabel">{{ __('booking.receipt_label') }}</span>
      <input type="file" id="bookingReceipt" accept="image/*">
    </label>
    <div class="booking-error" id="bookingReceiptError"></div>
    <button type="button" id="bookingReceiptNext">{{ __('booking.continue') }}<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-white.png') }}"></button>
  </div>
</div>

<script>
(function () {
  var config = {
    step: {{ $step }},
    maxStep: {{ $maxStep }},
    service: @json($service),
    clientType: @json($clientType),
    titles: @json($titles),
    urls: {
      notice: @json(route($enPrefix.'public.payment.notice')),
      guest: @json(route($enPrefix.'public.payment.guest')),
      login: @json(route($enPrefix.'public.payment.login')),
      social: @json(url('/auth')),
      locale: @json(app()->getLocale()),
      specialty: @json(route($enPrefix.'public.payment.step.specialty')),
      lawyer: @json(route($enPrefix.'public.payment.step.lawyer')),
      information: @json(route($enPrefix.'public.payment.step.information')),
      confirm: @json(route($enPrefix.'public.payment.confirm')),
      checkout: @json(route($enPrefix.'public.payment.checkout'))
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
      categoryValue.textContent = @json(__('booking.client_category'));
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
      receiptLabel.textContent = @json(__('booking.receipt_label'));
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
    if (receiptLabel) receiptLabel.textContent = @json(__('booking.receipt_label'));
    var terms = document.getElementById('bookingTerms');
    if (terms) terms.checked = terms.defaultChecked;
  }

  /* كل خطوة ليها حالة في تاريخ المتصفح زي الأصلي: زرار الرجوع بيرجع
     خطوة لورا والتقديم بيرجعها، والبيانات المكتوبة بتفضل زي ما هي.
     التنقل جوه الصفحة (زرار الرجوع بتاع الخطوات) بيضيف حالة جديدة،
     والرجوع/التقديم بتاع المتصفح بيقرأ الحالة من غير ما يضيف ولا يمسح */
  function render(step, opts) {
    opts = opts || {};
    var prevStep = currentStep;
    if (step < currentStep && !opts.preserve) clearBookingFieldsFromStep(step);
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
    var state = { tcmgBooking: 1, step: step };
    if (opts.fromHistory) {
      /* الرجوع/التقديم: العنوان والحالة موجودين أصلًا في التاريخ */
    } else if (opts.replace || step === prevStep) {
      history.replaceState(state, '', url.toString());
    } else {
      history.pushState(state, '', url.toString());
    }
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
      button.setAttribute('aria-label', show ? @json(__('booking.hide_password')) : @json(__('booking.show_password')));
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
      showErrors(form, { email: [@json(__('booking.msg_required'))] });
      form.elements.email.focus();
      return;
    }
    setBusy(button, true);
    try {
      var result = await post(config.urls.guest, jsonBody({ email: email }));
      if (!result.ok) {
        showErrors(form, result.data.errors || { email: [result.data.message || @json(__('booking.msg_continue_fail'))] });
        return;
      }
      var infoEmail = document.getElementById('bookingEmail');
      if (infoEmail && !infoEmail.value) infoEmail.value = email;
      render(result.data.next_step || 2);
    } catch (e) {
      showErrors(form, { email: [@json(__('booking.msg_conn_error'))] });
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
      error.textContent = @json(__('booking.msg_fill_all'));
      error.classList.add('is-visible');
      return;
    }
    setBusy(button, true);
    try {
      var result = await post(config.urls.login, jsonBody({ email: email, password: password }));
      if (!result.ok) {
        error.textContent = result.data.message || @json(__('booking.msg_login_fail'));
        error.classList.add('is-visible');
        return;
      }
      render(result.data.next_step || 2);
    } catch (e) {
      error.textContent = @json(__('booking.msg_conn_error'));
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
          error.textContent = result.data.message || @json(__('booking.msg_specialty_fail'));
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
        error.textContent = @json(__('booking.msg_conn_error'));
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
      var result = await post(config.urls.lawyer, jsonBody({ lawyer: @json($lawyer['key']) }));
      if (!result.ok) {
        error.textContent = result.data.message || @json(__('booking.msg_continue_fail'));
        error.classList.add('is-visible');
        if (result.data.next_step) render(result.data.next_step);
        return;
      }
      render(result.data.next_step);
    } catch (e) {
      error.textContent = @json(__('booking.msg_conn_error'));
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
    if (!String(data.name || '').trim()) errors.name = [@json(__('booking.msg_name_required'))];
    if (!String(data.phone || '').trim()) errors.phone = [@json(__('booking.msg_phone_required'))];
    if (!String(data.client_category || '').trim()) errors.client_category = [@json(__('booking.msg_category_required'))];
    if (!String(data.topic || '').trim()) errors.topic = [@json(__('booking.msg_topic_required'))];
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
      showErrors(form, { topic: [@json(__('booking.msg_conn_error'))] });
    } finally {
      setBusy(button, false);
    }
  });

  function termsAccepted() {
    var terms = document.getElementById('bookingTerms');
    var error = document.getElementById('bookingTermsError');
    var accepted = !!(terms && terms.checked);
    error.textContent = accepted ? '' : @json(__('booking.msg_terms_required'));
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
      : @json(__('booking.receipt_label'));
  });
  document.getElementById('bookingReceiptNext')?.addEventListener('click', async function (event) {
    var button = event.currentTarget;
    var input = document.getElementById('bookingReceipt');
    var error = document.getElementById('bookingReceiptError');
    error.textContent = '';
    error.classList.remove('is-visible');
    if (!input.files || !input.files[0]) {
      error.textContent = @json(__('booking.msg_receipt_required'));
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
        error.textContent = result.data.message || @json(__('booking.msg_booking_fail'));
        error.classList.add('is-visible');
        return;
      }
      window.location.href = result.data.redirect_url;
    } catch (e) {
      error.textContent = @json(__('booking.msg_conn_error'));
      error.classList.add('is-visible');
    } finally {
      setBusy(button, false);
    }
  });

  function stepFromHistory(event) {
    var state = event ? event.state : window.history.state;
    if (state && state.tcmgBooking) return Number(state.step) || 1;
    var step = Number(new URL(window.location.href).searchParams.get('step'));
    return step >= 1 ? step : 1;
  }
  function onPaymentPage() {
    return /(^|\/)payment$/.test(window.location.pathname.replace(/\/+$/, ''));
  }
  window.addEventListener('popstate', function (event) {
    /* لو الرجوع خرج من صفحة الحجز لصفحة تانية، التنقل العام هو المسؤول */
    if (!onPaymentPage()) return;
    if (event.state && event.state.tcmgNav) return;
    if (!document.getElementById('bookingTitle')) { window.location.reload(); return; }
    render(stepFromHistory(event), { fromHistory: true, preserve: true });
  });
  window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
      /* رجوع من كاش المتصفح: نفس الخطوة والبيانات زي ما اتسابت */
      if (onPaymentPage()) render(stepFromHistory(null), { fromHistory: true, preserve: true });
    } else {
      clearBookingFields(document);
    }
  });
  clearBookingFields(document);
  render(currentStep, { replace: true });
})();
</script>
@endsection
