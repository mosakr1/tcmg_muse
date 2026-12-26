{{-- QA fixes 2026-12-19: working search, copy-link, careers/internship
     View Results prefill, dropdown close behaviour, Escape handling. --}}
<style>
.tcmg-search-results{position:fixed;z-index:2147483646;max-height:320px;overflow:auto;background:#1a2137;border:1px solid rgba(255,255,255,.25);border-radius:10px;list-style:none;margin:0;padding:8px 0;box-shadow:0 18px 40px rgba(0,0,0,.45)}
.tcmg-search-results li a{display:block;padding:10px 16px;color:#fff;text-decoration:none;font-size:16px;text-align:start}
.tcmg-search-results li a:hover,.tcmg-search-results li a.active{background:rgba(255,255,255,.1)}
.tcmg-search-results .none{padding:10px 16px;color:#cbd5e1;font-size:15px;text-align:start}
.tcmg-searchwrap--bar{width:min(560px,calc(100vw - 24px))!important}
.tcmg-searchwrap{max-width:calc(100vw - 24px)}
/* accordion close residual strip: 0fr grid track kept the child's
   min-content height (margins/padding) as an 8-26px strip */
.servicePages_chipBody__v5Zco>div,.servicePages_faqAnswer__s_srp>div{min-height:0;overflow:hidden}
.servicePages_chip__YXLdF:not(.servicePages_chipOpen__dSHov) .servicePages_chipBody__v5Zco,
.servicePages_faqItem__P_OyA:not(.servicePages_faqOpen__1yCue) .servicePages_faqAnswer__s_srp{grid-template-rows:0fr}
.Nav_search__rpVWQ{position:relative}
.Nav_search__rpVWQ .tcmg-search-results{top:calc(100% + 8px)}
</style>
<script>
(function(){
 if(window.__tcmgQaFixesInit) return; window.__tcmgQaFixesInit=1;
 var EN=document.documentElement.lang==='en'||location.pathname.indexOf('/en')===0;
 var P=EN?'/en':'';
 function closeOverlay(){
  var menu=document.getElementById('tcmgMobileMenu');
  if(!menu||!menu.classList.contains('open')) return;
  menu.classList.remove('open'); menu.setAttribute('aria-hidden','true');
  document.body.classList.remove('tcmg-menu-open','nav-open','tcmg-scroll-lock');
  document.documentElement.classList.remove('tcmg-scroll-lock');
 }
 function results(input){
  var ul=document.querySelector('.tcmg-search-results');
  if(!ul){ul=document.createElement('ul');ul.className='tcmg-search-results';ul.hidden=true;document.body.appendChild(ul);}
  var r=input.getBoundingClientRect();
  ul.style.top=(r.bottom+8)+'px';ul.style.left=r.left+'px';ul.style.width=r.width+'px';
  ul.style.direction=document.documentElement.dir||'rtl';
  return ul;
 }
 var searchTimer=null,searchSeq=0;
 /* قفل البحث وفتحه تاني يبدأ فاضي: نمسح الكلام والنتائج من كل
    الخانات (توب بار + هامبورجر ديسكتوب وموبايل) ونلغي أي طلب
    بحث لسه جاي عشان ما يرجّعش نتائج قديمة بعد المسح. */
 function clearSearchState(){
  searchSeq++; clearTimeout(searchTimer);
  document.querySelectorAll('.tcmg-search input,#menu-search,#menu-search-mob').forEach(function(i){i.value='';});
  document.querySelectorAll('.tcmg-search-results').forEach(function(u){u.hidden=true;u.innerHTML='';});
 }
 window.tcmgSearchClear=clearSearchState;
 /* أي قفل أو فتح لخانة البحث (عدسة، X، ضغطة بره، قفل الهامبورجر،
    إخفاء بحث الموبايل) يمسح الحالة، فإعادة الفتح تبقى فاضية دايمًا. */
 var wasBarOpen=document.body.classList.contains('tcmg-bar-searchopen');
 new MutationObserver(function(){
  var now=document.body.classList.contains('tcmg-bar-searchopen');
  if(now!==wasBarOpen){wasBarOpen=now;clearSearchState();}
 }).observe(document.body,{attributes:true,attributeFilter:['class']});
 var menuEl=document.getElementById('tcmgMobileMenu');
 if(menuEl){
  var wasMenuOpen=menuEl.classList.contains('open');
  new MutationObserver(function(){
   var now=menuEl.classList.contains('open');
   if(now!==wasMenuOpen){wasMenuOpen=now;clearSearchState();}
  }).observe(menuEl,{attributes:true,attributeFilter:['class']});
  var mobWrap=menuEl.querySelector('.tcmg-mob-searchwrap');
  if(mobWrap) new MutationObserver(clearSearchState)
   .observe(mobWrap,{attributes:true,attributeFilter:['hidden']});
 }
 function esc(t){return String(t).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
 /* البحث زي الأصلي: النتائج لستة جوه الهيدر نفسه، اللينك ما بيتغيرش
    ومفيش صفحة نتائج، ولو مفيش نتائج الخانة بتقفل من غير أي رسالة.
    فهرس محلي للصفحات بيظهر فورًا، ونتائج السيرفر (مقالات/محامين)
    بتندمج فوقه — فالبحث شغال حتى لو الـendpoint وقع أو الكاش قديم. */
 var LOCAL=EN?[
  ['About Us','/about-us','firm history since 1986'],['Legal Services','/legal-services','services'],
  ['Practices','/practices','arbitration litigation contracts mergers acquisitions'],
  ['Sectors','/sectors','banking real estate energy technology'],
  ['Our Professionals','/our-professionals','lawyers team experts attorneys'],
  ['Offices','/offices','branches locations address'],['Dubai — Offices','/offices#dubai','Dubai UAE branch'],['Riyadh — Offices','/offices#riyadh','Riyadh Saudi branch'],['Cairo — Offices','/offices#cairo','Cairo Egypt branch'],['Amman — Offices','/offices#amman','Amman Jordan branch'],['Jenin — Offices','/offices#jenin','Jenin Palestine branch'],['Chengdu — Offices','/offices#chengdu','Chengdu China branch'],['Baghdad — Offices','/offices#baghdad','Baghdad Iraq branch'],
  ['Articles','/news-insights','news insights blog'],['Legal Advice','/legal-advice','consultation booking lawyer price appointment'],
  ['Ask a Lawyer','/ask-a-lawyer','question legal advice'],['Establishing Companies','/establishing-companies','company formation setup registration business'],
  ['Power of Attorney','/power-of-attorney','poa authorization agent'],['Corporate','/corporate','companies contracts governance'],
  ['Careers','/careers','jobs vacancies hiring'],['Internship','/internship','training students'],
  ['Join Us','/join-us','careers internship protocol'],['Protocol','/protocol','public relations'],
  ['Business Registration','/business-registration','company formation register']
 ]:[
  ['من نحن','/about-us','المكتب تاريخ 1986'],['الخدمات القانونية','/legal-services','خدمات قانونية'],
  ['الممارسات','/practices','تحكيم تقاضي عقود اندماج استحواذ قضايا'],
  ['القطاعات','/sectors','بنوك عقارات طاقة تكنولوجيا'],
  ['خبراؤنا','/our-professionals','محامين محامون فريق خبراء محامي'],
  ['فروعنا','/offices','فروع عناوين مكاتب'],['دبي — فروعنا','/offices#dubai','دبي دبى الإمارات فرع'],['الرياض — فروعنا','/offices#riyadh','الرياض السعودية فرع'],['القاهرة — فروعنا','/offices#cairo','القاهرة مصر فرع'],['عمّان — فروعنا','/offices#amman','عمّان عمان الأردن فرع'],['جنين — فروعنا','/offices#jenin','جنين فلسطين فرع'],['تشنغدو — فروعنا','/offices#chengdu','تشنغدو الصين فرع'],['بغداد — فروعنا','/offices#baghdad','بغداد العراق فرع'],
  ['المقالات','/news-insights','مقالات أخبار'],['الاستشارات القانونية','/legal-advice','استشارة حجز محامي أسعار موعد'],
  ['اسأل محامي','/ask-a-lawyer','سؤال استشارة محامي'],['تأسيس الشركات','/establishing-companies','تأسيس شركة شركات تسجيل السعودية الإمارات مصر'],
  ['توكيل محامي','/power-of-attorney','توكيل وكالة تفويض محامي'],['أعمال الشركات','/corporate','شركات عقود حوكمة أعمال'],
  ['الوظائف','/careers','وظائف توظيف شغل'],['التدريب','/internship','تدريب طلاب متدربين'],
  ['انضم إلينا','/join-us','وظائف تدريب علاقات عامة'],['العلاقات العامة','/protocol','بروتوكول علاقات'],
  ['تسجيل الأعمال','/business-registration','تأسيس شركة تسجيل أعمال']
 ];
 function norm(s){return String(s).toLowerCase().replace(/[أإآ]/g,'ا').replace(/ة/g,'ه').replace(/ى/g,'ي').replace(/ؤ/g,'و').replace(/ئ/g,'ي');}
 function localHits(q){
  var toks=norm(q).split(/\s+/).filter(Boolean);
  return LOCAL.filter(function(p){
   var hay=norm(p[0]+' '+p[2]);
   return toks.some(function(t){return hay.indexOf(t)>-1;});
  }).map(function(p){return {title:p[0],url:P+p[1],type:EN?'Page':'صفحة'};});
 }
 function show(ul,hits){
  ul.innerHTML=hits.slice(0,8).map(function(r){
    return '<li><a href="'+esc(r.url)+'"><span style="color:#c9a45c;font-size:12px">'+esc(r.type)+'</span><br>'+esc(r.title)+'</a></li>';
  }).join('');
  ul.hidden=!hits.length;
 }
 function search(input,immediate){
  var ul=results(input); if(!ul) return;
  var q=input.value.trim();
  clearTimeout(searchTimer);
  if(q.length<2){ul.hidden=true;ul.innerHTML='';return;}
  var local=localHits(q);
  show(ul,local);
  var seq=++searchSeq;
  var run=function(){
   fetch(P+'/site-search?format=json&q='+encodeURIComponent(q),{headers:{'Accept':'application/json'}})
    .then(function(r){if(!r.ok)throw 0;return r.json();}).then(function(d){
     if(seq!==searchSeq) return; /* اتقفل/اتمسح أثناء الطلب */
     var hits=(d&&d.results)||[];
     var seen={},merged=[];
     hits.concat(local).forEach(function(h){if(!seen[h.url]){seen[h.url]=1;merged.push(h);}});
     if(!merged.length){ul.hidden=true;ul.innerHTML='';
       if(immediate){if(window.tcmgSearchClose)window.tcmgSearchClose();input.blur();closeOverlay();}
       return;}
     show(ul,merged);
    }).catch(function(){ /* النتائج المحلية معروضة أصلًا */ });
  };
  if(immediate) run(); else searchTimer=setTimeout(run,250);
 }
 document.addEventListener('input',function(e){
  if(e.target.matches&&e.target.matches('.tcmg-search input,#menu-search,#menu-search-mob')) search(e.target);
 });
 document.addEventListener('keydown',function(e){
  var input=e.target;
  if(input.matches&&input.matches('.tcmg-search input,#menu-search,#menu-search-mob')){
   if(e.key==='Enter'){e.preventDefault();search(input,true);}
   if(e.key==='Escape'){clearSearchState();
     if(window.tcmgSearchClose)window.tcmgSearchClose();input.blur();closeOverlay();}
   return;
  }
  if(e.key==='Escape'){
   document.querySelectorAll('.page_options__zdOOG,.page_options__UpTYM').forEach(function(l){
     if(!l.id) l.remove(); else l.hidden=true;});
   var sb=document.querySelector('.sselect-list'); if(sb) sb.hidden=true;
   document.querySelectorAll('.tcmg-multi-options').forEach(function(l){l.hidden=true;});
   clearSearchState();
   if(window.tcmgSearchClose)window.tcmgSearchClose();
   closeOverlay();
  }
 });
 function closeSearchFully(){
  clearSearchState();
  document.querySelectorAll('.tcmg-search input,#menu-search,#menu-search-mob').forEach(function(i){i.blur();});
  if(window.tcmgSearchClose)window.tcmgSearchClose();
  closeOverlay();
 }
 document.addEventListener('tcmg:page',closeSearchFully);
 document.addEventListener('click',function(e){
  var hit=e.target.closest?e.target.closest('.tcmg-search-results a'):null;
  if(hit){
   var href=hit.getAttribute('href')||'';
   closeSearchFully();
   /* نفس الصفحة + مرسى: قفزة فورية للحتة المقصودة من غير سحب */
   var hashAt=href.indexOf('#');
   if(hashAt>-1){
    var path=href.slice(0,hashAt)||location.pathname;
    var here=location.pathname.replace(/\/+$/,'')||'/';
    if((path.replace(/\/+$/,'')||'/')===here){
     var target=document.getElementById(decodeURIComponent(href.slice(hashAt+1)));
     if(target){e.preventDefault();
       try{history.pushState({tcmgNav:1,url:href,scroll:window.scrollY},'',href);}catch(_){}
       target.scrollIntoView({block:'start',behavior:'auto'});
       document.dispatchEvent(new CustomEvent('tcmg:anchor',{detail:{hash:href.slice(hashAt)}}));
       return;}
    }
   }
   return;
  }
  if(!e.target.closest||!e.target.closest('.tcmg-search,.Nav_search__rpVWQ,.tcmg-search-results,#menu-search,#menu-search-mob')){
   clearSearchState();
  }
  // copy-link buttons in article share rows
  var btn=e.target.closest?e.target.closest('button'):null;
  if(btn&&btn.querySelector('.lucide-copy')){
   e.preventDefault();
   var url=location.href;
   var done=function(){if(window.tcmgToast)window.tcmgToast(EN?'Link copied':'تم نسخ الرابط');};
   if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(url).then(done).catch(done);}
   else{var t=document.createElement('textarea');t.value=url;document.body.appendChild(t);t.select();
     try{document.execCommand('copy');}catch(_){} t.remove();done();}
  }
 });
 // English search placeholder/labels (field is created with Arabic text)
 if(EN){
  var fix=function(){document.querySelectorAll('.tcmg-search input,#menu-search,#menu-search-mob').forEach(function(i){
    i.placeholder='How can we help you?';i.setAttribute('aria-label','Search');});};
  fix(); new MutationObserver(fix).observe(document.body,{childList:true,subtree:true});
 }
 // Dropdown switching: opening any list closes the others (subscriptions
 // multi-selects, business sector, office/client-category, filter heads).
 // Capture phase because several heads stopPropagation on click.
 document.addEventListener('click',function(e){
  if(!e.target.closest) return;
  var head=e.target.closest('.tcmg-multi-button,#business_sector_button,[data-tcmg-office] [class*="heading__"],[data-tcmg-dd] .page_heading__Tlv_3,[data-prof-field],[data-news-field]');
  if(!head) return;
  var mine=head.closest('.tcmg-multi,[data-sector-dropdown],[data-tcmg-office],[data-tcmg-dd],[data-prof-field],[data-news-field]');
  document.querySelectorAll('.tcmg-multi').forEach(function(r){
    if(r!==mine){var o=r.querySelector('.tcmg-multi-options');if(o)o.hidden=true;
      var b=r.querySelector('.tcmg-multi-button');if(b)b.setAttribute('aria-expanded','false');}});
  var so=document.getElementById('business_sector_options');
  if(so&&(!mine||!mine.contains(so))){so.hidden=true;
    var sb2=document.getElementById('business_sector_button');if(sb2)sb2.setAttribute('aria-expanded','false');}
  document.querySelectorAll('.page_options__UpTYM,.page_options__zdOOG,.page_options__HUJht').forEach(function(l){
    if(!mine||!mine.contains(l)) l.remove();});
 },true);
 // Careers / internship: filter lists close each other + outside click;
 // View Results prefills the application form and scrolls to it (no reload).
 document.addEventListener('click',function(e){
  var head=e.target.closest?e.target.closest('[data-tcmg-search] [data-tcmg-dd] .page_heading__Tlv_3'):null;
  if(head){
   var mine=head.closest('[data-tcmg-dd]');
   document.querySelectorAll('[data-tcmg-search] [data-tcmg-dd]').forEach(function(b){
     if(b!==mine){var l=b.querySelector('.page_options__zdOOG');if(l)l.remove();}});
   return;
  }
  if(!e.target.closest||!e.target.closest('[data-tcmg-search]')){
   document.querySelectorAll('.page_options__zdOOG').forEach(function(l){l.remove();});
  }
 },true);
 function prefill(box,value){
  if(!box||!value) return;
  var h3=box.querySelector('h3');
  if(h3){h3.textContent=value;h3.classList.remove('is-placeholder');h3.style.color='';}
  var inp=box.querySelector('input[type=hidden]');
  if(!inp){inp=document.createElement('input');inp.type='hidden';inp.name='office';box.appendChild(inp);}
  inp.value=value;
 }
 document.querySelectorAll('[data-tcmg-search]').forEach(function(searchBox){
  var form=searchBox.closest('form')||searchBox;
  var btn=Array.prototype.filter.call(form.querySelectorAll('button'),function(b){
    return /عرض النتائج|View Results/.test(b.textContent);})[0];
  if(!btn) return;
  btn.type='button';
  btn.addEventListener('click',function(e){
   e.preventDefault();
   var jobBox=searchBox.querySelector('[data-tcmg-dd="job"]');
   var locBox=searchBox.querySelector('[data-tcmg-dd="location"]');
   var job=jobBox?jobBox.querySelector('h3').textContent.trim():'';
   var loc=locBox?locBox.querySelector('h3').textContent.trim():'';
   var defaults=['المسمى الوظيفى','الموقع','Job Title','Location'];
   var appForm=Array.prototype.filter.call(document.querySelectorAll('form'),function(f){
     return f.querySelector('[name="cv"]');})[0];
   if(appForm){
    if(loc&&defaults.indexOf(loc)===-1) prefill(appForm.querySelector('[data-tcmg-office]'),loc);
    if(job&&defaults.indexOf(job)===-1){
     var j=appForm.querySelector('input[name="job"]');
     if(!j){j=document.createElement('input');j.type='hidden';j.name='job';appForm.appendChild(j);}
     j.value=job;
     var jobField=appForm.querySelector('[data-tcmg-job]');
     if(jobField) prefill(jobField,job);
    }
    appForm.scrollIntoView({behavior:'smooth',block:'start'});
    var first=appForm.querySelector('input[name="first_name"]');
    if(first) setTimeout(function(){first.focus({preventScroll:true});},600);
   }
  });
 });
})();
</script>
