{{-- Floating contact widget (matches tcmglaw.com original markup/CSS):
     .page_iconsChat__S3aq4{position:fixed;bottom:5px;right:30px;height:200px;display:flex;align-items:center;justify-content:center;flex-direction:column;direction:rtl;z-index:9999;gap:5px}
     .page_iconsChat__S3aq4 a{margin:5px 0}
     .page_iconsChatOne__mtTNX{display:flex;gap:10px}
     Icons are the original 44x44 chat.svg-style images (navy disc + white glyph baked in). --}}
<style>
/* Hide the static (non-working) icon baked into each page; the widget below replicates it exactly. */
.page_iconsChat__S3aq4{display:none!important}
.tcmg-cw{position:fixed;bottom:5px;right:30px;height:200px;display:flex;align-items:flex-start;justify-content:center;flex-direction:column;direction:rtl;z-index:9999;gap:5px;transition:all .3s}
.tcmg-cw a{margin:5px 0;direction:rtl;line-height:0}
.tcmg-cw-row{display:flex;gap:10px;height:max-content;direction:rtl}
.tcmg-cw img{width:44px;height:44px;display:block;cursor:pointer}
.tcmg-cw .tcmg-cw-opt{display:none}
.tcmg-cw.is-open .tcmg-cw-opt{display:block}
.tcmg-cw.is-open .tcmg-cw-chat{display:none}
.tcmg-cw-card{display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);width:50%;background-color:#0d1837;z-index:9999;color:#fff;text-align:start;border-radius:32px;font-size:16px;line-height:1.8rem;padding:20px;border:2px solid #fff;direction:rtl;box-sizing:border-box;max-height:calc(100vh - 32px);overflow-y:auto}
.tcmg-cw-card.is-open{display:block}
.tcmg-cw-card h2{font-size:22px;font-weight:700;margin:0;color:#fff}
.tcmg-cw-card p{font-size:18px;color:#fff;text-align:start;margin-top:10px}
.tcmg-cw-card a{color:#fff;text-decoration:underline}
.tcmg-cw-next{display:block;margin:20px auto 0;background:none;border:none;color:#fff;font-size:18px;cursor:pointer;font-family:inherit;padding:6px 12px}
@media (max-width:1191px){
 .tcmg-cw-card{width:90%;font-size:14px;line-height:1.5rem}
 .tcmg-cw-card p{font-size:14px;margin-top:5px}
}
@media (max-width:768px){
 .tcmg-cw-card{top:55%;width:95%}
}
</style>
@unless(request()->is('join-us', 'payment', 'payment/*', 'login', 'signup', 'password-reset', 'en/join-us', 'en/payment', 'en/payment/*', 'en/login', 'en/signup', 'en/password-reset'))
<div class="tcmg-cw rtl" id="tcmgContactWidget">
  <a class="tcmg-cw-opt" href="tel:+201276299998" aria-label="اتصال هاتفي"><img alt="phone icon" decoding="async" height="44" loading="lazy" src="{{ asset('site-reference/phone.svg') }}" style="color: transparent; cursor: pointer;" width="44"/></a>
  <div class="tcmg-cw-row">
    <img class="tcmg-cw-chat" id="tcmgCwMain" alt="chat icon" decoding="async" height="44" loading="lazy" src="{{ asset('site-reference/chat.svg') }}" style="color: transparent; cursor: pointer;" width="44"/>
    <img class="tcmg-cw-opt" id="tcmgCwClose" alt="close icon" decoding="async" height="44" loading="lazy" src="{{ asset('site-reference/close.svg') }}" style="color: transparent; cursor: pointer;" width="44"/>
    <a class="tcmg-cw-opt" href="https://wa.me/201276299998" target="_blank" rel="noopener" aria-label="واتساب" style="margin:0"><img alt="whatsapp icon" decoding="async" height="44" loading="lazy" src="{{ asset('site-reference/whatsapp.svg') }}" style="color: transparent; cursor: pointer;" width="44"/></a>
  </div>
  <a class="tcmg-cw-opt" href="mailto:contact@tcmglaw.com" aria-label="البريد الإلكتروني"><img alt="mail icon" decoding="async" height="44" loading="lazy" src="{{ asset('site-reference/mail.svg') }}" style="color: transparent; cursor: pointer;" width="44"/></a>
</div>
<div class="tcmg-cw-card" id="tcmgCwCard" role="dialog" aria-label="مرحبًا بكم في مجموعة TCMG">
  <h2>مرحبًا بكم في مجموعة TCMG</h2>
  <p>تم تخصيص قنوات التواصل هذه حصريا لكم لتقديم خدماتنا بمستوى جديد من الحلول القانونية في نظام قانوني رقمي يتفاعل معك لحظة بلحظة، ويضع معيارا جديدا لخدمات المحاماة في المنطقة.</p>
  <p>إرسال أي طلبات تتعلق بالتوظيف أو التعاون عبر هذه القنوات لن يتم النظر فيها، وسيتم تجاهلها تلقائيًا دون رد. للتقديم، يرجى استخدام صفحة <a href="/join-us">&ldquo;ابدأ رحلتك معنا&rdquo;</a></p>
  <button type="button" class="tcmg-cw-next" id="tcmgCwNext">متابعة &#8592;</button>
</div>
<script>
(function(){
  var w=document.getElementById('tcmgContactWidget');
  var card=document.getElementById('tcmgCwCard');
  var main=document.getElementById('tcmgCwMain');
  var close=document.getElementById('tcmgCwClose');
  var next=document.getElementById('tcmgCwNext');
  if(!w||!card||!main||!close||!next) return;
  main.addEventListener('click',function(){
    if(!card.classList.contains('is-open')){
      card.classList.add('is-open');
    }
  });
  next.addEventListener('click',function(){
    card.classList.remove('is-open');
    w.classList.add('is-open');
  });
  close.addEventListener('click',function(){
    w.classList.remove('is-open');
  });
  var joinLink=card.querySelector('a[href="/join-us"],a[href="/en/join-us"]');
  if(joinLink){
    joinLink.addEventListener('click',function(){
      card.classList.remove('is-open');
      w.classList.remove('is-open');
    });
  }
  if(/(^|\/)join-us$/.test(location.pathname.replace(/\/$/,''))){w.style.display='none';card.style.display='none';}
  window.addEventListener('pageshow',function(){
    card.classList.remove('is-open');
    w.classList.remove('is-open');
  });
})();
</script>
@endunless
