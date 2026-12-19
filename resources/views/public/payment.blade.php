@extends('layouts.public-home-reference')
@section('title', 'قم بحجز موعد معنا، استفد من استشارتنا القانونية بسهولة')
@section('content')
<link rel="stylesheet" href="@vasset('css/tcmg-booking.css')">
@php
  $info = $flow['information'] ?? [];
  $lawyerStep = $clientType === 'company' ? 2 : 3;
  $infoStep = $clientType === 'company' ? 3 : 4;
  $paymentStep = $clientType === 'company' ? 4 : 5;
@endphp
<main class="booking-wrap {{ $clientType === 'individual' && $step === 2 ? 'is-specialty-step' : '' }} {{ $step === $lawyerStep ? 'is-lawyer-step' : '' }}" dir="rtl" lang="ar">
  <div class="booking-inner">
    <h1 class="booking-title" id="bookingTitle">{{ $titles[$step] }}</h1>

    <ol class="booking-steps" id="bookingSteps" aria-label="خطوات الحجز">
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
          <span class="page_header___1il5">التسجيل باستخدام حسابك</span>
          <form onsubmit="return false" autocomplete="off">
          <div class="booking-form-error" id="bookingSocialError" role="alert"></div>
          <div class="booking-social">
            <button class="page_registerWay__nc3ti" type="button" data-social="google"><span>التسجيل باستخدام جوجل</span><img src="{{ asset('assets/icons/payment/google.svg') }}" alt="" width="24" height="24">
            </button>
            <button class="page_registerWay__nc3ti" type="button" data-social="facebook"><span>التسجيل باستخدام فيسبوك</span><img src="{{ asset('assets/icons/payment/facebook.svg') }}" alt="" width="24" height="24">
            </button>
            <button class="page_registerWay__nc3ti" type="button" id="bookingEmailChoice"><span>التسجيل باستخدام البريد الإلكتروني</span><img src="{{ asset('assets/icons/payment/email.svg') }}" alt="" width="24" height="24">
            </button>
          </div>

          </form>
          <p class="booking-divider"><span>تابع كضيف</span></p>
          <form class="booking-guest" id="bookingGuestForm" novalidate autocomplete="off">
            <div class="page_inpContainer__RQmDn">
              <div class="page_inp__2OWrr">
                <input class="booking-input" type="email" name="email" placeholder="البريد الالكتروني" autocomplete="off" value="">
                <div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/ic_round-email.svg') }}"></div>
              </div>
              <div class="booking-error" data-error-for="email"></div>
            </div>
            <button class="page_registerWay__nc3ti" type="submit">المتابعة<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
          </form>
        </div></div>

        <div class="page_registerCard__ag1Aa" id="bookingEmailLogin" hidden><div>
          <span class="page_header__KJH0e">مرحبًا بك في المجموعة التجارية والبحرية للمحاماة</span>
          <div class="booking-form-error" id="bookingLoginError" role="alert"></div>
          <form id="bookingLoginForm" novalidate autocomplete="off">
            <div class="page_inpContainer__RQmDn">
              <div class="page_inp__2OWrr">
                <input class="booking-input" type="email" name="email" placeholder="البريد الالكتروني" autocomplete="off">
                <div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/ic_round-email.svg') }}"></div>
              </div>
              <div class="booking-error" data-error-for="email"></div>
            </div>
            <div class="page_inpContainer__RQmDn">
              <div class="page_inp__2OWrr">
                <input class="booking-input" type="password" name="password" placeholder="كلمة السر" autocomplete="off">
                <div><button class="booking-eye" type="button" data-toggle-password aria-label="إظهار كلمة السر"><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/eye-slash.svg') }}"></button></div>
              </div>
              <div class="booking-error" data-error-for="password"></div>
              <a class="self-start" href="{{ route('password.reset') }}">نسيت كلمة المرور؟</a>
            </div>
            <button class="page_registerWay__4e6DI" type="submit">المتابعة<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
            <p class="page_footer__GBX_b"><span>أول مرة لك هنا ؟</span><a class="mx-3" href="{{ route('signup') }}">تسجيل حساب جديد</a></p>
          </form>
        </div></div>
      </div>
    </section>

    @if($clientType === 'individual')
      {{-- 2) التخصص --}}
      <section class="booking-pane" data-pane="2" @if($step !== 2) hidden @endif>
        <div class="booking-specialties">
          @foreach($specialties as $specialty)
            <button type="button" class="booking-specialty {{ ($flow['specialty'] ?? null) === $specialty['title'] ? 'is-selected' : '' }}" data-specialty="{{ $specialty['title'] }}">
              <h2>{{ $specialty['title'] }}</h2>
              <span class="booking-specialty-desc"><span class="booking-radio" aria-hidden="true"></span><span>{{ $specialty['desc'] }}</span></span>
              <span class="booking-book-now"><span>احجز الان</span><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-white.png') }}"></span>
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
          <img src="{{ asset($lawyer['image']) }}" alt="{{ $lawyer['name'] }}">
          <div class="booking-lawyer-copy">
            <h2 class="booking-lawyer-name"><span class="booking-radio" aria-hidden="true"></span>{{ $lawyer['name'] }}</h2>
            <p class="booking-lawyer-bio">{{ $lawyer['bio'] }}</p>
          </div>
        </div>
        <div class="booking-form-error" id="bookingLawyerError" role="alert" ></div>
        <div class="booking-actions">
          <button class="page_registerWay__EGjtz booking-lawyer-next" type="button" id="bookingLawyerNext">المتابعة<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
        </div>
      </div>
    </section>

    {{-- معلومات --}}
    <section class="booking-pane" data-pane="{{ $infoStep }}" @if($step !== $infoStep) hidden @endif>
      <div class="page_additionalInfo__gHRSx">
        <div class="page_formPage__i0waQ"><form id="bookingInfoForm" novalidate autocomplete="off">
          <p>يرجى إدخال بياناتك بشكل صحيح وسيتم التواصل خلال ساعة من الحجز في خلال مواعيد العمل الرسمية من 9 صباحًا لـ 11 مساءًا</p>
          <div class="page_inpContainer__RQmDn">
            <label for="bookingName">الاسم بالكامل</label>
            <div class="page_inp__2OWrr"><input class="booking-input" id="bookingName" name="name" type="text" autocomplete="off" placeholder="الاسم بالكامل" value=""><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/solar_user-bold.svg') }}"></div></div>
            <div class="booking-error" data-error-for="name"></div>
          </div>
          <div class="page_inpContainer__RQmDn">
            <div class="booking-phone-label-row">
              <label for="bookingPhone">رقم الهاتف</label>
              @if($service === 'phone')
              <span class="booking-phone-help" data-phone-help>
                <button type="button" class="booking-phone-note" aria-label="تنبيه بخصوص التواصل عبر الهاتف" aria-describedby="bookingPhoneNote" aria-expanded="false">!</button>
                <span class="booking-phone-tooltip" id="bookingPhoneNote" role="tooltip">
                  <span>إذا كنت تواجه صعوبة في التواصل عبر الهاتف، يمكنك حجز اجتماع عبر الإنترنت بدلاً من ذلك.</span>
                  <a href="/payment?service=online&client_type=individual&step=1">حجز اجتماع اونلاين</a>
                </span>
              </span>
              @endif
            </div>
            <div class="page_inp__2OWrr"><input class="booking-input" id="bookingPhone" name="phone" type="tel" autocomplete="off" placeholder="رقم الهاتف" value=""><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/ic_round-phone.svg') }}"></div></div>
            <div class="booking-error" data-error-for="phone"></div>
          </div>
          @php $selectedClientCategory = ''; @endphp
          <div class="page_container__4_LSj booking-client-category-dropdown" data-client-category-dropdown>
            <span class="page_label__vuoWt" id="bookingClientCategoryLabel">فئة العميل (اختر النوع)</span>
            <div class="booking-sector-control booking-client-category-control">
              <button class="page_heading__OXF6h booking-sector-button booking-client-category-button" id="bookingClientCategoryButton" type="button" aria-haspopup="listbox" aria-expanded="false" aria-controls="bookingClientCategoryOptions" aria-labelledby="bookingClientCategoryLabel bookingClientCategoryValue"><h3 class="{{ $selectedClientCategory ? '' : 'is-placeholder' }}" id="bookingClientCategoryValue">{{ $selectedClientCategory ?: 'فئة العميل' }}</h3><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/mdi_arrow-down-drop.svg') }}"></button>
              <ul class="page_options__UpTYM booking-sector-options booking-client-category-options" id="bookingClientCategoryOptions" role="listbox" aria-labelledby="bookingClientCategoryLabel" hidden>@foreach(['أفراد', 'مؤسسات وشركات'] as $category)<li id="booking_client_category_option_{{ $loop->index }}" role="option" tabindex="-1" aria-selected="{{ $selectedClientCategory === $category ? 'true' : 'false' }}" data-value="{{ $category }}">{{ $category }}</li>@endforeach</ul>
            </div>
            <input id="bookingClientCategory" name="client_category" type="hidden" value="{{ $selectedClientCategory }}">
            <div class="booking-error" data-error-for="client_category"></div>
          </div>
          @if($clientType === 'individual')
          <div class="page_inpContainer__RQmDn">
            <label for="bookingSpecialty">التخصص</label>
            <div class="page_inp__2OWrr"><input id="bookingSpecialty" type="text" readonly value="{{ $flow['specialty'] ?? '' }}"><div><img alt="" width="24" height="24" src="{{ asset('assets/icons/form/category.png') }}"></div></div>
          </div>
          @endif
          @if($service === 'office')
          <div class="page_inpContainer__RQmDn"><label for="bookingConsultationAt">وقت الإستشارة</label><div class="page_inp__2OWrr"><input id="bookingConsultationAt" name="consultation_at" type="date" value="" autocomplete="off"></div><div class="booking-error" data-error-for="consultation_at"></div></div>
          <p>موقع المكتب: القاهرة الجديدة، التجمع الخامس، شارع التسعين، مبنى 17B، الدور الأول، القاهرة، مصر</p>
          @endif
          <div class="page_inpContainer__RQmDn">
            <label for="bookingTopic">موضوع الإستشارة</label>
            <div class="page_inp__zeXmY"><textarea class="booking-input" id="bookingTopic" name="topic" placeholder="اكتب استشاراتك هنا"></textarea><span>؟</span></div>
            <div class="booking-error" data-error-for="topic"></div>
          </div>
          <div class="page_checkWrapper__6Crll"><label class="page_checkBox__70lHC"><input type="checkbox" name="newsletter" value="1" checked><span>اود الأشتراك في القائمة البريدية</span></label></div>
          <div class="booking-actions">
            <button class="page_registerWay__EGjtz" type="submit">المتابعة<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-black.png') }}"></button>
          </div>
        </form></div>
        @include('public.partials.booking-summary')
      </div>
    </section>

    {{-- الدفع --}}
    <section class="booking-pane" data-pane="{{ $paymentStep }}" @if($step !== $paymentStep) hidden @endif>
      <div class="page_followPayment__IZ5u1 booking-payment-layout">
        <div class="page_formPage__MrfMm booking-payment-panel">
          <p class="booking-payment-note"><span class="booking-payment-note-strong">الدفع عن طريق</span> <span>(اختر الطريقة المفضلة لك)</span></p>
          <div class="page_paymentParent__dS_v2 booking-payment-methods">
          <div class="page_paymentLogo__yw7rW booking-payment-method"><div>
            <span class="booking-payment-method-label">الدفع بالبطاقة الائتمانية أو المحفظة الالكترونية</span><p>
            <button class="booking-pay-btn booking-pay-btn-card" type="button" data-payment-method="card" dir="ltr" aria-label="الدفع بالبطاقة أو المحفظة">
              <span class="booking-payment-logo booking-payment-logo-apple" aria-hidden="true"><img src="{{ asset('assets/icons/footer/apple-pay.svg') }}" alt=""></span>
              <span class="booking-payment-logo booking-payment-logo-master" aria-hidden="true"><span class="booking-payment-master-mark"><img src="{{ asset('assets/icons/footer/master.svg') }}" alt=""></span><span class="booking-payment-master-text">mastercard</span></span>
              <span class="booking-payment-logo booking-payment-logo-visa" aria-hidden="true"><img src="{{ asset('assets/icons/footer/visa.svg') }}" alt=""></span>
            </button></p></div>
          </div>
          <div class="page_paymentLogo__yw7rW booking-payment-method"><div>
            <span class="booking-payment-method-label">الدفع عن طريق انستا باي</span><p>
            <button class="booking-pay-btn booking-pay-btn-instapay" type="button" data-payment-method="instapay" aria-label="الدفع عن طريق انستا باي">
              <img class="instapay-logo" src="{{ asset('assets/icons/payment/instapay-logo.png') }}" alt="">
            </button></p></div>
          </div></div>
          <div class="page_checkWrapper__6Crll booking-payment-terms"><label class="page_checkBox__70lHC">
            <input type="checkbox" id="bookingTerms" checked>
            <span>أوافق على <a href="{{ url('/privacy-policy') }}">سياسة الخصوصية</a> و <a href="{{ url('/cookies') }}">شروط الخدمة</a></span>
          </label></div>
          <div class="booking-error" id="bookingTermsError"></div>
          <div class="booking-success" id="bookingPaymentSuccess" role="status"></div>
          <div class="booking-form-error" id="bookingPaymentError" role="alert"></div>
        </div>
        @include('public.partials.booking-summary')
      </div>
    </section>
  </div>
</main>

<div class="booking-notice" id="bookingNotice" role="dialog" aria-modal="true" aria-labelledby="bookingNoticeTitle" @if(!$showNotice) hidden @endif>
  <div class="booking-notice-card">
    <h2 id="bookingNoticeTitle">تنبيه</h2>
    <p>نود لفت انتباهكم إلى أن الاستشارة القانونية التي ستتلقونها ستكون مبنية على القوانين المصرية السارية.</p>
    <button type="button" id="bookingNoticeContinue">متابعة</button>
  </div>
</div>

<div class="booking-modal" id="bookingReceiptModal" role="dialog" aria-modal="true" aria-labelledby="bookingReceiptTitle">
  <div class="page_uploadImgModal__ZylE9">
    <button class="booking-modal-close" type="button" id="bookingReceiptClose" aria-label="إغلاق">×</button>
    <h2 id="bookingReceiptTitle">إرفاق إيصال التحويل</h2>
    <p>يرجى إرفاق إيصال التحويل لتأكيد موعدك مع المحامي.</p>
    <label class="booking-receipt" for="bookingReceipt">
      <span style="font-size:64px" aria-hidden="true">▧</span>
      <span id="bookingReceiptLabel">رجاء ارفاق صورة التحويل لتأكيد حجزك مع المحامي</span>
      <input type="file" id="bookingReceipt" accept="image/*">
    </label>
    <div class="booking-error" id="bookingReceiptError"></div>
    <button type="button" id="bookingReceiptNext">المتابعة<img alt="" width="24" height="24" src="{{ asset('assets/icons/form/arrow-left-white.png') }}"></button>
    <div class="booking-success" id="bookingReceiptSuccess" role="status"></div>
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
      notice: @json(route('public.payment.notice')),
      guest: @json(route('public.payment.guest')),
      login: @json(route('public.payment.login')),
      social: @json(url('/payment/social')),
      specialty: @json(route('public.payment.step.specialty')),
      lawyer: @json(route('public.payment.step.lawyer')),
      information: @json(route('public.payment.step.information')),
      confirm: @json(route('public.payment.confirm')),
      checkout: @json(route('public.payment.checkout'))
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
      categoryValue.textContent = 'فئة العميل';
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
      receiptLabel.textContent = 'رجاء ارفاق صورة التحويل لتأكيد حجزك مع المحامي';
    }
    var specialtyInput = document.getElementById('bookingSpecialty');
    var selectedSpecialty = document.querySelector('[data-specialty].is-selected');
    if (specialtyInput && !specialtyInput.value && selectedSpecialty) {
      specialtyInput.value = selectedSpecialty.dataset.specialty;
    }
  }

  function clearBookingFieldsFromStep(step) {
    document.querySelectorAll('.booking-pane').forEach(function (pane) {
      if (Number(pane.dataset.pane) >= step) clearBookingFields(pane);
    });
    var receipt = document.getElementById('bookingReceipt');
    if (receipt) receipt.value = '';
    var receiptLabel = document.getElementById('bookingReceiptLabel');
    if (receiptLabel) receiptLabel.textContent = 'رجاء ارفاق صورة التحويل لتأكيد حجزك مع المحامي';
    var terms = document.getElementById('bookingTerms');
    if (terms) terms.checked = terms.defaultChecked;
  }

  function render(step) {
    if (step < currentStep) clearBookingFieldsFromStep(step);
    var specialtyInput = document.getElementById('bookingSpecialty');
    var selectedSpecialty = document.querySelector('[data-specialty].is-selected');
    if (specialtyInput && !specialtyInput.value && selectedSpecialty) {
      specialtyInput.value = selectedSpecialty.dataset.specialty;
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
      button.setAttribute('aria-label', show ? 'إخفاء كلمة السر' : 'إظهار كلمة السر');
    });
  });

  document.querySelectorAll('[data-social]').forEach(function (button) {
    button.addEventListener('click', async function () {
      var error = document.getElementById('bookingSocialError');
      error.textContent = '';
      error.classList.remove('is-visible');
      setBusy(button, true);
      try {
        var result = await post(config.urls.social + '/' + button.dataset.social, jsonBody({}));
        if (!result.ok) {
          error.textContent = result.data.message || 'تعذر تسجيل الدخول حاليًا.';
          error.classList.add('is-visible');
        }
      } catch (e) {
        error.textContent = 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.';
        error.classList.add('is-visible');
      } finally {
        setBusy(button, false);
      }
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
      showErrors(form, { email: ['مطلوب'] });
      form.elements.email.focus();
      return;
    }
    setBusy(button, true);
    try {
      var result = await post(config.urls.guest, jsonBody({ email: email }));
      if (!result.ok) {
        showErrors(form, result.data.errors || { email: [result.data.message || 'تعذر المتابعة.'] });
        return;
      }
      var infoEmail = document.getElementById('bookingEmail');
      if (infoEmail && !infoEmail.value) infoEmail.value = email;
      render(result.data.next_step || 2);
    } catch (e) {
      showErrors(form, { email: ['تعذر الاتصال بالسيرفر، حاول مرة أخرى.'] });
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
      error.textContent = 'الرجاء ملء جميع الحقول';
      error.classList.add('is-visible');
      return;
    }
    setBusy(button, true);
    try {
      var result = await post(config.urls.login, jsonBody({ email: email, password: password }));
      if (!result.ok) {
        error.textContent = result.data.message || 'تعذر تسجيل الدخول.';
        error.classList.add('is-visible');
        return;
      }
      render(result.data.next_step || 2);
    } catch (e) {
      error.textContent = 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.';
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
          error.textContent = result.data.message || 'تعذر اختيار التخصص.';
          error.classList.add('is-visible');
          if (result.data.next_step) render(result.data.next_step);
          return;
        }
        var specialtyInput=document.getElementById('bookingSpecialty'); if(specialtyInput) specialtyInput.value=card.dataset.specialty;
        document.querySelectorAll('[data-summary-specialty]').forEach(function (el) {
          el.textContent = card.dataset.specialty;
        });
        render(result.data.next_step || 3);
      } catch (e) {
        error.textContent = 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.';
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
      var result = await post(config.urls.lawyer, jsonBody({ lawyer: @json($lawyer['name']) }));
      if (!result.ok) {
        error.textContent = result.data.message || 'تعذر المتابعة.';
        error.classList.add('is-visible');
        if (result.data.next_step) render(result.data.next_step);
        return;
      }
      render(result.data.next_step);
    } catch (e) {
      error.textContent = 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.';
      error.classList.add('is-visible');
    } finally {
      setBusy(button, false);
    }
  });

  /* حذف أي قائمة فئة عميل قديمة مكررة والإبقاء على القائمة الحالية فقط */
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
    clientCategoryValue.textContent = item.dataset.value;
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
    if (!String(data.name || '').trim()) errors.name = ['اسم المستخدم مطلوب'];
    if (!String(data.phone || '').trim()) errors.phone = ['رقم الهاتف مطلوب'];
    if (!String(data.client_category || '').trim()) errors.client_category = ['نوع الاستشارة مطلوب'];
    if (!String(data.topic || '').trim()) errors.topic = ['موضوع الاستشارة مطلوب'];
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
      showErrors(form, { topic: ['تعذر الاتصال بالسيرفر، حاول مرة أخرى.'] });
    } finally {
      setBusy(button, false);
    }
  });

  function termsAccepted() {
    var terms = document.getElementById('bookingTerms');
    var error = document.getElementById('bookingTermsError');
    var accepted = !!(terms && terms.checked);
    error.textContent = accepted ? '' : 'يرجى الموافقة على سياسة الخصوصية وشروط الخدمة.';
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
      : 'رجاء ارفاق صورة التحويل لتأكيد حجزك مع المحامي';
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
      error.textContent = 'يرجى إرفاق صورة التحويل أولاً.';
      error.classList.add('is-visible');
      return;
    }
    var body = new FormData();
    body.append('payment_method', 'instapay');
    body.append('terms', '1');
    body.append('receipt', input.files[0]);
    setBusy(button, true);
    try {
      var result = await post(config.urls.confirm, body, true);
      if (!result.ok) {
        error.textContent = result.data.message || 'تعذر إتمام الحجز، حاول مرة أخرى.';
        error.classList.add('is-visible');
        return;
      }
      success.textContent = result.data.message;
      success.classList.add('is-visible');
      var paymentSuccess = document.getElementById('bookingPaymentSuccess');
      paymentSuccess.textContent = result.data.message;
      paymentSuccess.classList.add('is-visible');
    } catch (e) {
      error.textContent = 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.';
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
@endsection
