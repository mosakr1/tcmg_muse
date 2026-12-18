<?php $__env->startSection('title', 'قم بحجز موعد معنا، استفد من استشارتنا القانونية بسهولة'); ?>
<?php $__env->startSection('content'); ?>
<style>
.pay-wrap{background:#0e152c;color:#fff;min-height:100vh;padding:48px 0 80px;font-family:"janna reg",sans-serif}
.pay-inner{max-width:none;margin:0 auto;padding:52px 80px 80px}
.pay-title{font-size:50px;font-weight:400;text-align:right;margin:0 0 80px;line-height:70px}
.pay-steps{display:flex;direction:ltr;align-items:flex-start;justify-content:center;gap:80px;margin:0 auto 56px;padding-top:50px;height:130px;max-width:1112px;position:relative}
.pay-step{display:flex;direction:rtl;flex-direction:column;align-items:center;gap:20px;position:relative;width:60px;height:60px;border-radius:50%;flex:0 0 auto;border:1px solid #808080;box-sizing:border-box}
.pay-step.active,.pay-step.done{border-color:transparent}
.pay-step.active .dot{color:#000}
.pay-step .dot{width:40px;height:40px;border-radius:9999px;display:flex;align-items:center;justify-content:center;font-size:25px;font-weight:700;color:#808080;background:transparent;z-index:2;line-height:1}
.pay-step.done{background:rgba(132,95,56,.5)}
.pay-step.active{background:#fff}
.pay-step .lbl{position:absolute;top:64px;left:50%;transform:translateX(-50%);font-size:12px;font-weight:700;color:#fff;white-space:nowrap;line-height:16px}

.pay-step:not(:last-child)::after{content:"";position:absolute;top:30px;left:60px;width:80px;border-top:1px dashed rgba(255,255,255,.55);z-index:0}
.pay-body{display:flex;gap:20px;align-items:flex-start}
.pay-main{flex:1 1 auto;min-width:0}
.pay-side{flex:0 0 335px;max-width:335px}
.pay-card{background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.114);border-radius:0;padding:30px 71px;width:70%;max-width:896px;margin:0 auto;box-sizing:border-box}
.pay-h{font-size:22px;font-weight:700;margin-bottom:24px;text-align:center}
.pay-way{display:flex;direction:ltr;align-items:center;justify-content:center;gap:10px;width:100%;min-height:62px;padding:15px;line-height:27px;text-align:center;border-radius:12px;background:#fff;color:#000;font-size:18px;font-weight:400;text-decoration:none;margin-bottom:20px;box-sizing:border-box}
.pay-way[hidden]{display:none!important}
.pay-way span br{display:none}
@media(max-width:1399px){.pay-way span br{display:inline}}
.pay-way img{width:32px;height:32px;flex:0 0 auto}
.pay-mailfield{position:relative;margin-top:8px}
.pay-mailfield .pay-input{height:49px;padding-left:52px}
.pay-mailico{position:absolute;left:16px;top:50%;transform:translateY(-50%);pointer-events:none}
.pay-guest{display:flex;align-items:center;justify-content:center;gap:14px;margin:18px 0 8px;color:#cfd3e0;cursor:pointer}
.pay-guest-line{flex:1 1 auto;height:1px;background:rgba(255,255,255,.35)}
.pay-guest-txt{white-space:nowrap}
.pay-next{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:10px;border-radius:12px;background:#fff;color:#000;font-size:18px;font-weight:400;border:0;cursor:pointer;margin-top:16px;min-height:47px}
.pay-input{width:100%;padding:16px 20px;border-radius:8px;border:1px solid rgba(255,255,255,.35);background:transparent;color:#fff;font-size:16px}
.pay-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
.pay-spec{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;height:148px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;cursor:pointer;padding:12px}
.pay-spec .t{font-size:20px;font-weight:700}
.pay-spec .d{font-size:14px;color:#cfd3e0;display:flex;align-items:center;gap:8px}
.pay-spec .book{margin-top:6px;font-size:15px;color:#fff}
.pay-lawyer{display:flex;flex-direction:row-reverse;gap:40px;border:1px solid rgba(255,255,255,.1);border-radius:17px;padding:0;align-items:center;height:250px;overflow:hidden}
.pay-lawyer img{width:231px;height:248px;object-fit:cover;border-radius:19px;border:2px solid #fff;flex:0 0 auto}
.pay-lawyer .nm{font-size:18px;font-weight:400;display:flex;align-items:center;gap:8px;justify-content:center;text-align:center;margin-bottom:10px}
.pay-lawyer .bio{font-size:14px;line-height:2;color:rgba(255,255,255,.937);text-align:center}
.pay-field{margin-bottom:20px}
.pay-ifield{position:relative}
.pay-ifield .pay-ico{position:absolute;top:50%;transform:translateY(-50%);left:16px;color:#cfd3e0;pointer-events:none;font-size:18px;display:flex;align-items:center}
.pay-ifield .pay-input{padding-left:48px;padding-right:16px}
select.pay-input{appearance:none;-webkit-appearance:none;background-image:none}
.pay-selwrap{position:relative}
.pay-selwrap::after{content:"";position:absolute;left:18px;top:50%;width:8px;height:8px;border-left:1.6px solid #cfd3e0;border-bottom:1.6px solid #cfd3e0;transform:translateY(-70%) rotate(-45deg);pointer-events:none}
.pay-field label{display:block;margin-bottom:8px;font-size:14px;color:rgba(255,255,255,.937)}
.pay-summary{background:#fff;color:#0e152c;border-radius:10px;padding:24px}
.pay-summary h3{font-size:18px;font-weight:700;margin-bottom:16px;text-align:center}
.pay-summary .row{display:flex;justify-content:space-between;align-items:center;font-size:15px;margin-bottom:10px}
.pay-summary .row.sub{border-top:1px solid #e5e5e5;padding-top:12px;margin-top:4px}
.pay-summary .total{font-size:20px;font-weight:700;border-top:1px solid #e5e5e5;padding-top:14px;margin-top:14px;color:#0e152c}
.pay-payblock{margin-bottom:26px}
.pay-payblock .sub{font-size:15px;margin-bottom:10px;color:#e7e9f2}
.pay-paybtn{display:flex;align-items:center;justify-content:center;gap:18px;background:#fff;border-radius:10px;padding:22px;border:0;width:100%;cursor:pointer}
.pay-paybtn img{height:34px}
.pay-terms{display:flex;align-items:center;justify-content:center;gap:10px;margin:18px 0;font-size:15px}
.pay-terms a{color:#fff;text-decoration:underline}
.pay-note{font-size:16px;line-height:1.9;margin-bottom:22px;text-align:right}
.pay-hide{display:none}
@media(max-width:900px){
 .pay-inner{padding:0 18px}
 .pay-title{font-size:26px}
 .pay-step .dot{width:40px;height:40px;font-size:15px}
 .pay-step .lbl{font-size:12px}
 .pay-step:not(:last-child)::after{top:20px}
 .pay-body{flex-direction:column-reverse}
 .pay-side{flex:1 1 auto;width:100%}
 .pay-grid{grid-template-columns:repeat(2,1fr);gap:12px}
 .pay-spec{height:130px}
 .pay-lawyer{flex-direction:column;align-items:center}
 .pay-lawyer img{width:100%;max-width:240px;height:auto}
}
@media(max-width:600px){
 .pay-steps{gap:20px;padding-top:20px;height:100px;max-width:380px}
 .pay-step{width:50px;height:50px}
 .pay-step .dot{font-size:20px}
 .pay-step .lbl{top:54px;font-size:10px;line-height:14px}
 .pay-step:not(:last-child)::after{left:50px;width:20px;top:25px}
 .pay-title{font-size:30px}
}
</style>
<div class="pay-wrap">
  <div class="pay-inner">
    <h1 class="pay-title" id="payTitle">تسجيل الدخول</h1>
    <div class="pay-steps" id="paySteps">
      <?php $__currentLoopData = ['التسجيل','التخصص','المحامي','معلومات','الدفع']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="pay-step <?php echo e($step > $i+1 ? 'done' : ($step === $i+1 ? 'active' : '')); ?>" data-step="<?php echo e($i+1); ?>">
          <div class="dot"><?php echo $step > $i+1 ? '&#10003;' : $i+1; ?></div>
          <div class="lbl"><?php echo e($label); ?></div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="pay-body">
      <div class="pay-main">
        
        <section class="pay-pane" data-pane="1">
          <div class="pay-card">
            <div class="pay-h">التسجيل باستخدام حسابك</div>
            <a class="pay-way" href="#" data-way="google"><img src="<?php echo e(asset('assets/icons/payment/google.svg')); ?>" alt="Google"><span>تسجيل الدخول بـــ <br>Google</span></a>
            <a class="pay-way" href="#" data-way="apple" data-apple hidden><img src="<?php echo e(asset('assets/icons/payment/apple.svg')); ?>" alt="Apple"><span>تسجيل الدخول بـــ <br>Apple</span></a>
            <a class="pay-way" href="#" data-way="facebook"><img src="<?php echo e(asset('assets/icons/payment/facebook.svg')); ?>" alt="Facebook"><span>تسجيل الدخول بـــ <br>Facebook</span></a>
            <a class="pay-way" href="#" data-way="email"><img src="<?php echo e(asset('assets/icons/payment/email.svg')); ?>" alt="Email"><span>تسجيل الدخول بـــ <br>Email</span></a>
            <div class="pay-mailfield">
              <input class="pay-input" type="email" id="payEmail" placeholder="البريد الالكتروني">
              <svg class="pay-mailico" width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="2.5" y="5" width="19" height="14" rx="2.5" stroke="#cfd3e0" stroke-width="1.6"/><path d="m3 7 8.1 5.6a1.6 1.6 0 0 0 1.8 0L21 7" stroke="#cfd3e0" stroke-width="1.6" stroke-linecap="round"/></svg>
            </div>
            <div class="pay-guest" id="payGuest"><span class="pay-guest-line"></span><span class="pay-guest-txt">تابع كضيف</span><span class="pay-guest-line"></span></div>
            <button type="button" class="pay-next" id="payNext1">المتابعة <span>&#8592;</span></button>
          </div>
        </section>

        
        <section class="pay-pane pay-hide" data-pane="2">
          <div class="pay-grid">
            <?php $__currentLoopData = $specialties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="pay-spec" data-spec="<?php echo e($s['title']); ?>">
                <div class="t"><?php echo e($s['title']); ?></div>
                <div class="d"><span class="radio">&#9711;</span> <?php echo e($s['desc']); ?></div>
                <div class="book">احجز الان &#8592;</div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </section>

        
        <section class="pay-pane pay-hide" data-pane="3">
          <div style="max-width:720px;margin:0 auto">
          <div class="pay-lawyer">
            <img src="<?php echo e(asset($lawyer['image'])); ?>" alt="<?php echo e($lawyer['name']); ?>">
            <div>
              <div class="nm"><span style="font-size:14px">&#9673;</span> <?php echo e($lawyer['name']); ?></div>
              <div class="bio"><?php echo e($lawyer['bio']); ?></div>
            </div>
          </div>
          <button type="button" class="pay-next" id="payNext3">المتابعة <span>&#8592;</span></button>
          </div>
        </section>

        
        <section class="pay-pane pay-hide" data-pane="4">
          <div class="pay-note">يرجى إدخال بيانات بشكل صحيح وسيتم التواصل خلال ساعة من الحجز في خلال مواعيد العمل الرسمية من 9 صباحًا لـ 11 مساءًا</div>
          <div class="pay-field">
            <label>الاسم بالكامل</label>
            <div class="pay-ifield">
              <input class="pay-input" type="text" name="name" placeholder="الاسم بالكامل">
              <span class="pay-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg></span>
            </div>
          </div>
          <div class="pay-field">
            <label>رقم الهاتف</label>
            <div class="pay-ifield">
              <input class="pay-input" type="text" name="phone" placeholder="رقم الهاتف">
              <span class="pay-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>
            </div>
          </div>
          <div class="pay-field">
            <label>فئة العميل (اختر النوع)</label>
            <div class="pay-selwrap"><select class="pay-input" name="client_type">
              <option value="">فئة العميل</option>
              <option value="أفراد">أفراد</option>
              <option value="مؤسسات وشركات">مؤسسات وشركات</option>
            </select></div>
          </div>
          <div class="pay-field">
            <label>التخصص</label>
            <div class="pay-ifield">
              <input class="pay-input" type="text" id="paySpec" value="جنائي" readonly>
              <span class="pay-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 3v18M5 7h14M7 7l-4 8h8L7 7zm10 0l-4 8h8l-4-8z"/></svg></span>
            </div>
          </div>
          <div class="pay-field">
            <label>موضوع الاستشارة</label>
            <div class="pay-ifield">
              <textarea class="pay-input" name="topic" rows="6" placeholder="اكتب استشارتك هنا"></textarea>
              <span class="pay-ico" style="top:18px">؟</span>
            </div>
          </div>
          <label class="pay-terms" style="justify-content:flex-start">
            <input type="checkbox" id="payNews" checked> اود الأشتراك في القائمة البريدية
          </label>
          <button type="button" class="pay-next" id="payNext4">المتابعة <span>&#8592;</span></button>
        </section>

        
        <section class="pay-pane pay-hide" data-pane="5">
          <div class="pay-note">الدفع عن طريق (اختر الطريقة المفضلة لك)</div>
          <div class="pay-payblock">
            <div class="sub">الدفع بالبطاقة الائتمانية أو المحفظة الإلكترونية</div>
            <button type="button" class="pay-paybtn" data-method="card" style="direction:ltr">
              <img src="<?php echo e(asset('assets/icons/footer/apple-pay.svg')); ?>" alt="Apple Pay">
              <img src="<?php echo e(asset('assets/icons/footer/master.svg')); ?>" alt="Mastercard">
              <img src="<?php echo e(asset('assets/icons/footer/visa.svg')); ?>" alt="VISA">
            </button>
          </div>
          <div class="pay-payblock">
            <div class="sub">الدفع عن طريق انستا باي</div>
            <button type="button" class="pay-paybtn" data-method="instapay">
              <img src="<?php echo e(asset('assets/icons/footer/INsta.svg')); ?>" alt="InstaPay" style="width:340px;height:auto;max-height:96px">
            </button>
          </div>
          <label class="pay-terms">
            <input type="checkbox" id="payTerms" checked>
            أوافق على <a href="<?php echo e(url('/privacy-policy')); ?>">سياسة الخصوصية</a> و <a href="<?php echo e(url('/terms')); ?>">شروط الخدمة</a>
          </label>
          <div id="payResult" class="pay-note" style="text-align:center"></div>
        </section>
      </div>

      <aside class="pay-side" id="paySide">
        <div class="pay-summary">
          <h3>ملخص الاستشارة</h3>
          <div class="row"><span><?php echo e($serviceLabel); ?></span><span>EGP <?php echo e($price); ?></span></div>
          <div class="row"><span>الجلسات : 1</span><span></span></div>
          <div class="row sub"><span>الاجمالي الجزئي</span><span>EGP <?php echo e($subtotal); ?></span></div>
          <div class="row"><span>ضريبة قيمة مضافة (10%)</span><span>EGP <?php echo e($vat); ?></span></div>
          <div class="row total"><span>الاجمالي</span><span>EGP <?php echo e($total); ?></span></div>
        </div>
      </aside>
    </div>
  </div>
</div>

<div id="payReceiptModal" style="display:none;position:fixed;inset:0;z-index:100000;background:rgba(10,15,35,.75);backdrop-filter:blur(6px);align-items:center;justify-content:center">
  <div style="background:#fff;color:#0e152c;border-radius:20px;padding:40px 32px 28px;width:min(420px,92vw);position:relative;text-align:center">
    <button type="button" id="payModalClose" style="position:absolute;top:14px;left:14px;border:0;background:transparent;font-size:26px;cursor:pointer;color:#0e152c;line-height:1">&#10005;</button>
    <div style="font-size:16px;margin-bottom:22px">يرجى إرفاق إيصال التحويل لتأكيد موعدك مع المحامي.</div>
    <label for="payReceipt" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;background:#f1f2f6;border-radius:10px;height:270px;cursor:pointer">
      <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="#9aa0b4" stroke-width="1.4"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.6"/><path d="M21 15l-5-5L5 20"/></svg>
      <div style="font-size:13px;color:#9aa0b4" id="payReceiptLabel">رجاء ارفاق صورة التحويل لتأكيد حجزك مع المحامي</div>
      <input type="file" id="payReceipt" accept="image/*" style="display:none">
    </label>
    <button type="button" id="payModalNext" style="margin-top:24px;background:#0e152c;color:#fff;border:0;border-radius:8px;padding:12px 28px;font-size:17px;font-weight:700;cursor:pointer">المتابعة &#8592;</button>
    <div id="payModalResult" style="margin-top:12px;font-size:14px"></div>
  </div>
</div>

<script>
(function () {
    var step = <?php echo e($step); ?>;
    var titles = {1:'تسجيل الدخول',2:'إختيار التخصص',3:'المحامي المتاح للتخصص المطلوب',4:'معلومات إضافية',5:'متابعة الدفع'};
    var state = {email:'', specialty:'جنائي', service:'<?php echo e($service); ?>', client_type:'', name:'', phone:'', topic:''};

    function render(n) {
        step = n;
        document.getElementById('payTitle').textContent = titles[n];
        document.querySelectorAll('.pay-pane').forEach(function (p) {
            p.classList.toggle('pay-hide', +p.dataset.pane !== n);
        });
        var side = document.getElementById('paySide');
        if (side) side.style.display = (n >= 4) ? '' : 'none';
        document.querySelectorAll('.pay-step').forEach(function (s) {
            var i = +s.dataset.step;
            s.classList.toggle('done', n > i);
            s.classList.toggle('active', n === i);
            s.querySelector('.dot').innerHTML = (n > i)
                ? '<img src="<?php echo e(asset('assets/icons/payment/correct.svg')); ?>" alt="Step ' + i + '" style="width:22px;height:22px">'
                : i;
        });
        try { history.replaceState(null, '', location.pathname + '?step=' + n); } catch (e) {}
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.getElementById('payNext1').addEventListener('click', function () {
        var e = document.getElementById('payEmail');
        state.email = e ? e.value.trim() : '';
        render(2);
    });
    document.getElementById('payGuest').addEventListener('click', function () { render(2); });
    document.querySelectorAll('.pay-spec').forEach(function (card) {
        card.addEventListener('click', function () {
            state.specialty = card.dataset.spec;
            var f = document.getElementById('paySpec');
            if (f) f.value = state.specialty || 'جنائي';
            render(3);
        });
    });
    document.getElementById('payNext3').addEventListener('click', function () { render(4); });
    document.getElementById('payNext4').addEventListener('click', function () {
        var nm = document.querySelector('[name=name]'), ph = document.querySelector('[name=phone]'),
            ct = document.querySelector('[name=client_type]'), tp = document.querySelector('[name=topic]');
        state.name = nm ? nm.value.trim() : '';
        state.phone = ph ? ph.value.trim() : '';
        state.client_type = ct ? ct.value : '';
        state.topic = tp ? tp.value.trim() : '';
        if (!state.name) { alert('يرجى إدخال الاسم بالكامل.'); return; }
        if (!state.phone) { alert('يرجى إدخال رقم الهاتف.'); return; }
        render(5);
    });

    function submit(method, file, cb) {
        var body = new FormData();
        body.append('email', state.email);
        body.append('name', state.name);
        body.append('phone', state.phone);
        body.append('client_type', state.client_type);
        body.append('specialty', state.specialty);
        body.append('topic', state.topic);
        body.append('service', state.service);
        body.append('payment_method', method);
        if (document.getElementById('payNews').checked) body.append('newsletter', '1');
        if (file) body.append('receipt', file);
        var token = document.querySelector('meta[name="csrf-token"]');
        fetch('<?php echo e(route('public.payment.confirm')); ?>', {
            method: 'POST', body: body,
            headers: token ? { 'X-CSRF-TOKEN': token.getAttribute('content'), 'Accept': 'application/json' } : { 'Accept': 'application/json' }
        }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
          .then(function (res) {
              var ok = res.ok && res.j.ok;
              var msg = ok ? res.j.message : ((res.j && res.j.message) || 'تعذر إتمام الحجز، حاول مرة أخرى.');
              if (cb) { cb(ok, msg); return; }
              var box = document.getElementById('payResult');
              box.textContent = msg;
              box.style.color = ok ? '#7ee2a8' : '#ff9a9a';
          })
          .catch(function () {
              if (cb) { cb(false, 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.'); return; }
              var box = document.getElementById('payResult');
              box.textContent = 'تعذر الاتصال بالسيرفر، حاول مرة أخرى.';
              box.style.color = '#ff9a9a';
          });
    }

    var modal = document.getElementById('payReceiptModal');
    document.getElementById('payModalClose').addEventListener('click', function () { modal.style.display = 'none'; });
    document.getElementById('payReceipt').addEventListener('change', function () {
        var f = this.files && this.files[0];
        document.getElementById('payReceiptLabel').textContent = f ? f.name : 'رجاء ارفاق صورة التحويل لتأكيد حجزك مع المحامي';
    });
    document.getElementById('payModalNext').addEventListener('click', function () {
        var f = document.getElementById('payReceipt');
        if (!f.files || !f.files[0]) {
            document.getElementById('payModalResult').textContent = 'يرجى إرفاق صورة التحويل أولاً.';
            document.getElementById('payModalResult').style.color = '#c0392b';
            return;
        }
        submit('instapay', f.files[0], function (ok, msg) {
            var box = document.getElementById('payModalResult');
            box.textContent = msg;
            box.style.color = ok ? '#17633a' : '#c0392b';
        });
    });
    document.querySelectorAll('.pay-paybtn').forEach(function (b) {
        b.addEventListener('click', function () {
            if (!document.getElementById('payTerms').checked) { alert('يرجى الموافقة على سياسة الخصوصية وشروط الخدمة.'); return; }
            if (b.dataset.method === 'instapay') { modal.style.display = 'flex'; return; }
            window.location.href = '<?php echo e(route('public.payment.checkout')); ?>?service=' + encodeURIComponent(state.service);
        });
    });

    render(step);
})();
</script>
<script>
(function(){
  if (/Mac|iPhone|iPad|iPod/.test(navigator.userAgent)) {
    document.querySelectorAll('[data-apple]').forEach(function(el){ el.hidden = false; });
  }
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public-home-reference', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tcmg\resources\views/public/payment.blade.php ENDPATH**/ ?>