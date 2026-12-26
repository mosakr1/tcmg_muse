<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en' ? 'ltr' : 'rtl' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ app()->getLocale() === 'en' ? 'Payment' : 'الدفع' }}</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;background:#f4f5f7;color:#1b2333}
.wrap{max-width:1280px;margin:0 auto;padding:32px;display:flex;gap:40px;align-items:flex-start}
.left{flex:0 0 340px}
.brand{display:flex;align-items:center;gap:12px;margin-bottom:28px}
.brand .logo{width:44px;height:44px;background:#0b1230;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:10px;text-align:center;line-height:1.1}
.brand b{font-size:18px}
.due{color:#6b7280;font-size:14px;margin-bottom:4px}
.amount{font-size:22px;font-weight:700}
.right{flex:1 1 auto;background:#fff;border-radius:14px;padding:36px;box-shadow:0 1px 3px rgba(0,0,0,.06)}
.applepay{width:100%;height:48px;border-radius:6px;background:#000;color:#fff;border:0;font-size:18px;display:flex;align-items:center;justify-content:center;gap:6px;cursor:pointer;margin-bottom:26px}
.h{font-size:16px;font-weight:600;margin-bottom:14px;color:#374151}
.tabs{display:flex;gap:16px;margin-bottom:22px}
.tab{flex:1;border:1px solid #e5e7eb;border-radius:8px;padding:14px 16px;cursor:pointer;display:flex;flex-direction:column;gap:6px;background:#fff}
.tab.active{border-color:#5b7cfa;box-shadow:0 0 0 1px #5b7cfa inset}
.tab .t{display:flex;align-items:center;gap:8px;font-weight:600;font-size:14px}
.tab .s{font-size:12px;color:#6b7280}
.cardrow{border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;margin-bottom:16px}
.cardrow input{width:100%;border:0;padding:14px 16px;font-size:14px;outline:none;border-bottom:1px solid #e5e7eb}
.cardrow .half{display:flex}
.cardrow .half input{width:50%}
.cardrow .half input:first-child{border-right:1px solid #e5e7eb}
label.f{display:block;font-size:14px;font-weight:600;margin-bottom:8px;color:#374151}
.inp{width:100%;border:1px solid #e5e7eb;border-radius:8px;padding:14px 16px;font-size:14px;outline:none;margin-bottom:18px}
.paybtn{width:100%;height:52px;border-radius:8px;border:0;background:#a9b8d4;color:#fff;font-size:16px;font-weight:600;cursor:pointer}
.paybtn.ready{background:#2f6fed}
.secured{text-align:center;margin-top:18px;font-size:12px;color:#6b7280}
.err{background:#eef4ff;border:1px solid #cddffb;color:#1b2333;border-radius:8px;padding:12px 14px;font-size:13px;margin-bottom:16px;display:none}
.hide{display:none}
@media(max-width:860px){.wrap{flex-direction:column;padding:16px}.left{flex:1 1 auto}.right{padding:20px}}
</style>
</head>
<body>
<div class="wrap">
  <div class="left">
    <div class="brand"><div class="logo">TCMG</div><b>{{ app()->getLocale() === 'en' ? 'TCMG Law Firm' : 'المجموعة التجارية والبحرية للمحاماة' }}</b></div>
    <div style="margin-bottom:12px"><a href="{{ app()->getLocale() === 'en' ? '/payment' : '/en/payment' }}" style="color:#374151;font-weight:700">{{ app()->getLocale() === 'en' ? 'عربي' : 'EN' }}</a></div>
    <div class="due">{{ $serviceLabel ?? 'Consultation' }} — {{ app()->getLocale() === 'en' ? 'Total due' : 'الإجمالي المستحق' }}</div>
    <div class="amount">{{ number_format($total, 2) }} {{ app()->getLocale() === 'en' ? 'EGP' : 'جنيه' }}</div>
  </div>
  <div class="right">
    <button type="button" class="applepay" id="applePay">
      <svg width="18" height="20" viewBox="0 0 24 24" fill="#fff"><path d="M16.4 12.9c0-2.2 1.8-3.3 1.9-3.4-1-1.5-2.6-1.7-3.2-1.7-1.3-.1-2.6.8-3.3.8-.7 0-1.7-.8-2.8-.8-1.4 0-2.8.8-3.5 2.1-1.5 2.6-.4 6.5 1.1 8.6.7 1 1.6 2.2 2.7 2.1 1.1 0 1.5-.7 2.8-.7s1.6.7 2.7.7c1.1 0 1.9-1 2.6-2 .8-1.2 1.1-2.3 1.2-2.4-.1 0-2.2-.9-2.2-3.3zM14.3 5.9c.6-.7 1-1.7.9-2.7-.9 0-1.9.6-2.5 1.3-.6.6-1 1.6-.9 2.6 1 .1 2-.5 2.5-1.2z"/></svg>
      {{ app()->getLocale() === 'en' ? 'Pay' : 'ادفع' }}
    </button>
    <div class="h">{{ app()->getLocale() === 'en' ? 'Or choose a payment method' : 'أو اختر طريقة الدفع' }}</div>
    <div class="tabs">
      <div class="tab active" data-tab="card"><div class="t">&#128179; {{ app()->getLocale() === 'en' ? 'Card' : 'بطاقة' }}</div><div class="s">VISA · Mastercard · Amex</div></div>
      <div class="tab" data-tab="wallet"><div class="t">&#128241; {{ app()->getLocale() === 'en' ? 'Wallet' : 'محفظة' }}</div><div class="s">{{ app()->getLocale() === 'en' ? 'All Mobile Wallets.' : 'جميع محافظ الهاتف.' }}</div></div>
    </div>
    <div id="cardPane">
      <label class="f">{{ app()->getLocale() === 'en' ? 'Card information' : 'بيانات البطاقة' }}</label>
      <div class="cardrow">
        <input type="text" inputmode="numeric" placeholder="1234 1234 1234 1234" maxlength="19" id="cardNo">
        <div class="half">
          <input type="text" placeholder="MM/YY" maxlength="5" id="cardExp">
          <input type="text" placeholder="CVC" maxlength="4" id="cardCvc">
        </div>
      </div>
      <label class="f">{{ app()->getLocale() === 'en' ? 'Cardholder name' : 'اسم حامل البطاقة' }}</label>
      <input class="inp" type="text" placeholder="{{ app()->getLocale() === 'en' ? 'Type the name on your card' : 'اكتب الاسم على البطاقة' }}" id="cardName">
      <button type="button" class="paybtn" id="payCard">{{ app()->getLocale() === 'en' ? 'Pay' : 'ادفع' }} {{ number_format($total, 2) }} {{ app()->getLocale() === 'en' ? 'EGP' : 'جنيه' }}</button>
      <div class="secured">{{ app()->getLocale() === 'en' ? 'Secured by TCMG Pay' : 'دفع آمن بواسطة TCMG Pay' }}</div>
    </div>
    <div id="walletPane" class="hide">
      <label class="f">{{ app()->getLocale() === 'en' ? 'Mobile Number' : 'رقم الهاتف' }}</label>
      <input class="inp" type="text" placeholder="{{ app()->getLocale() === 'en' ? 'Enter mobile number' : 'أدخل رقم الهاتف' }}" id="walletNo">
      <div class="err" id="walletErr">{{ app()->getLocale() === 'en' ? 'Please enter a valid Egyptian phone number.' : 'يرجى إدخال رقم هاتف مصري صحيح.' }}</div>
      <button type="button" class="paybtn" id="payWallet">{{ app()->getLocale() === 'en' ? 'Pay' : 'ادفع' }} {{ number_format($total, 2) }} {{ app()->getLocale() === 'en' ? 'EGP' : 'جنيه' }}</button>
      <div class="secured">{{ app()->getLocale() === 'en' ? 'Secured by TCMG Pay' : 'دفع آمن بواسطة TCMG Pay' }}</div>
    </div>
    <div id="payDone" class="hide" style="margin-top:20px;font-size:15px"></div>
  </div>
</div>
<script>
(function () {
  var tabs = document.querySelectorAll('.tab');
  tabs.forEach(function (t) {
    t.addEventListener('click', function () {
      tabs.forEach(function (x) { x.classList.remove('active'); });
      t.classList.add('active');
      var w = t.dataset.tab === 'wallet';
      document.getElementById('cardPane').classList.toggle('hide', w);
      document.getElementById('walletPane').classList.toggle('hide', !w);
    });
  });

  function done(method) {
    var body = new FormData();
    body.append('payment_method', method);
    body.append('service', '{{ $service }}');
    body.append('amount', '{{ $total }}');
    body.append('terms', '1');
    if (!window.__tcmgConfirmKey) window.__tcmgConfirmKey = 'ck-' + Date.now() + '-' + Math.random().toString(36).slice(2);
    body.append('idempotency_key', window.__tcmgConfirmKey);
    var token = document.querySelector('meta[name="csrf-token"]');
    fetch('{{ route((app()->getLocale() === 'en' ? 'en.' : '').'public.payment.confirm') }}', {
      method: 'POST', body: body,
      headers: token ? { 'X-CSRF-TOKEN': token.getAttribute('content'), 'Accept': 'application/json' } : { 'Accept': 'application/json' }
    }).then(function (r) { return r.json(); }).then(function (j) {
      var box = document.getElementById('payDone');
      box.classList.remove('hide');
      if (j.ok && j.redirect_url) { window.location.href = j.redirect_url; return; }
      box.textContent = (j.errors && Object.values(j.errors).flat()[0]) || j.message || 'Could not complete the booking.';
      box.style.color = '#c0392b';
    }).catch(function () {
      var box = document.getElementById('payDone');
      box.classList.remove('hide');
      box.textContent = '{{ app()->getLocale() === 'en' ? 'Network error, please try again.' : 'خطأ في الاتصال، حاول مرة أخرى.' }}';
      box.style.color = '#c0392b';
    });
  }

  document.getElementById('payCard').addEventListener('click', function () {
    var no=document.getElementById('cardNo').value.replace(/\s+/g,''), exp=document.getElementById('cardExp').value.trim(), cvc=document.getElementById('cardCvc').value.trim(), name=document.getElementById('cardName').value.trim();
    var box=document.getElementById('payDone');
    if(!/^\d{12,19}$/.test(no)||!/^\d{2}\/\d{2}$/.test(exp)||!/^\d{3,4}$/.test(cvc)||!name){box.classList.remove('hide');box.textContent='{{ app()->getLocale() === 'en' ? 'Please complete the card details.' : 'يرجى استكمال بيانات البطاقة.' }}';box.style.color='#c0392b';return;}
    done('card');
  });
  document.getElementById('payWallet').addEventListener('click', function () {
    var v = (document.getElementById('walletNo').value || '').replace(/\s+/g, '');
    var ok = /^01[0125][0-9]{8}$/.test(v);
    document.getElementById('walletErr').style.display = ok ? 'none' : 'block';
    if (ok) done('wallet');
  });
  document.getElementById('applePay').addEventListener('click', function () { done('apple_pay'); });
})();
</script>

<div id="apModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.55);align-items:center;justify-content:center">
  <div style="width:min(560px,94vw);max-height:92vh;overflow:auto;background:#1c1c1e;border-radius:18px;padding:0;position:relative;color:#fff;text-align:center">
    <button type="button" id="apClose" style="position:absolute;top:14px;right:14px;width:32px;height:32px;border-radius:50%;border:0;background:#3a3a3c;color:#fff;font-size:16px;cursor:pointer">&#10005;</button>
    <div id="apQr" style="padding:34px 24px 0">
      <div style="display:flex;justify-content:center;margin-bottom:10px">
        <svg width="230" height="230" viewBox="0 0 200 200" id="apQrSvg"></svg>
      </div>
      <div style="font-size:24px;font-weight:600;margin-top:6px">Scan Code with iPhone</div>
      <div style="font-size:14px;color:#c7c7cc;margin:10px auto 26px;max-width:420px;line-height:1.5">Use the Camera app to continue your Apple Pay purchase on your iPhone. Requires iOS 18 or later.</div>
    </div>
    <div id="apTimeout" style="display:none;padding:60px 24px 0">
      <div style="font-size:44px;color:#8e8e93;margin-bottom:18px">&#9201;</div>
      <div style="font-size:26px;font-weight:600">Code Timed Out</div>
      <div style="font-size:15px;color:#c7c7cc;margin:12px 0 18px">A new Apple Pay code is required.</div>
      <a href="#" id="apNew" style="color:#5b9bf8;font-size:15px">Get New Code</a>
    </div>
    <div style="padding:26px 24px;font-size:12px;color:#8e8e93;margin-top:40px">Copyright © 2026 Apple Inc. All rights reserved. <a href="{{ app()->getLocale() === 'en' ? '/en/privacy-policy' : '/privacy-policy' }}" style="color:#8e8e93">{{ app()->getLocale() === 'en' ? 'Privacy Policy' : 'سياسة الخصوصية' }}</a></div>
  </div>
</div>


<script>
(function () {
  var AP_TIMEOUT = {{ $applePayTimeout ?? 300 }}; // ثواني — مدة صلاحية كود Apple Pay
  var modal = document.getElementById('apModal');
  var qr = document.getElementById('apQr');
  var to = document.getElementById('apTimeout');
  var timer = null;

  // QR: دوائر متحدة المركز زي كود Apple Pay
  (function drawQr() {
    var svg = document.getElementById('apQrSvg');
    var cx = 100, cy = 100, out = '';
    for (var i = 0; i < 11; i++) {
      var r = 22 + i * 7.4;
      var dash = (i % 2 === 0) ? (r * 0.42) + ' ' + (r * 0.2) : (r * 0.22) + ' ' + (r * 0.26);
      out += '<circle cx="' + cx + '" cy="' + cy + '" r="' + r + '" fill="none" stroke="' + (i % 3 === 0 ? '#ffffff' : '#9a9a9f') + '" stroke-width="' + (i % 2 === 0 ? 6 : 3.5) + '" stroke-dasharray="' + dash + '" transform="rotate(' + (i * 27) + ' ' + cx + ' ' + cy + ')"/>';
    }
    out += '<circle cx="100" cy="100" r="17" fill="#fff"/><text x="100" y="106" text-anchor="middle" font-size="13" fill="#000">Pay</text>';
    svg.innerHTML = out;
  })();

  function start() {
    qr.style.display = 'block';
    to.style.display = 'none';
    clearTimeout(timer);
    timer = setTimeout(function () {
      qr.style.display = 'none';
      to.style.display = 'block';
    }, AP_TIMEOUT * 1000);
  }

  document.getElementById('applePay').addEventListener('click', function () {
    modal.style.display = 'flex';
    start();
  });
  document.getElementById('apClose').addEventListener('click', function () {
    modal.style.display = 'none';
    clearTimeout(timer);
  });
  document.getElementById('apNew').addEventListener('click', function (e) {
    e.preventDefault();
    start();
  });
})();
</script>

</body>
</html>
