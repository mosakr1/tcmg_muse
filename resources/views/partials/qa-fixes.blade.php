{{-- QA fixes 2026-12-19: working search, copy-link, careers/internship
     View Results prefill, dropdown close behaviour, Escape handling. --}}
<style>
.tcmg-search-results{position:absolute;top:calc(100% + 8px);inset-inline-start:0;width:100%;max-height:320px;overflow:auto;background:#1a2137;border:1px solid rgba(255,255,255,.25);border-radius:10px;z-index:10002;list-style:none;margin:0;padding:8px 0;box-shadow:0 18px 40px rgba(0,0,0,.45)}
.tcmg-search-results li a{display:block;padding:10px 16px;color:#fff;text-decoration:none;font-size:16px;text-align:start}
.tcmg-search-results li a:hover,.tcmg-search-results li a.active{background:rgba(255,255,255,.1)}
.tcmg-search-results .none{padding:10px 16px;color:#cbd5e1;font-size:15px;text-align:start}
.tcmg-searchwrap--bar{width:min(560px,calc(100vw - 24px))!important}
.tcmg-searchwrap{max-width:calc(100vw - 24px)}
</style>
<script>
(function(){
 var EN=document.documentElement.lang==='en';
 var P=EN?'/en':'';
 var PAGES=[
  ['/', 'الصفحة الرئيسية','Home'],['/about-us','من نحن','About Us'],
  ['/legal-services','الخدمات القانونية','Legal Services'],['/legal-advice','الاستشارات القانونية حجز استشارة','Legal Advice Book a Consultation'],
  ['/ask-a-lawyer','اسأل محامي','Ask a Lawyer'],['/practices','الممارسات','Practices'],
  ['/sectors','القطاعات الصناعات','Sectors Industries'],['/our-professionals','خبراؤنا المحامين','Our Professionals Lawyers'],
  ['/news-insights','الأخبار والمقالات','News & Insights Articles'],['/offices','فروعنا المكاتب','Offices'],
  ['/corporate','أعمال الشركات','Corporate'],['/business-registration','تسجيل الأعمال المستثمر الأجنبي','Business Registration Foreign Investor'],
  ['/establishing-companies','تأسيس الشركات','Establishing Companies Company Formation'],
  ['/power-of-attorney','توكيل محامي','Power of Attorney'],['/join-us','انضم إلينا ابدأ رحلتك معنا','Join Us Start Your Journey'],
  ['/careers','الوظائف','Careers Jobs'],['/internship','التدريب','Internship'],
  ['/protocol','بروتوكولات التعاون','Protocol'],['/foreign-investor','المستثمر الأجنبي','Foreign Investor'],
  ['/subscriptions','الاشتراكات القائمة البريدية','Subscriptions Newsletter'],
  ['/privacy-policy','سياسة الخصوصية','Privacy Policy'],['/cookies','سياسة ملفات تعريف الارتباط الكوكيز','Cookies Policy'],
  ['/payment','حجز استشارة الدفع','Book Consultation Payment']
 ];
 function norm(s){return (s||'').toLowerCase().replace(/[إأآ]/g,'ا').replace(/ة/g,'ه').replace(/ى/g,'ي').trim();}
 function results(input){
  var box=input.closest('.tcmg-search'); if(!box) return null;
  var ul=box.querySelector('.tcmg-search-results');
  if(!ul){ul=document.createElement('ul');ul.className='tcmg-search-results';ul.hidden=true;box.appendChild(ul);}
  return ul;
 }
 function search(input){
  var ul=results(input); if(!ul) return [];
  var q=norm(input.value);
  if(!q){ul.hidden=true;ul.innerHTML='';return [];}
  var hits=PAGES.filter(function(p){return norm(p[1]+' '+p[2]).indexOf(q)>-1;}).slice(0,8);
  ul.innerHTML=hits.length?hits.map(function(p){
    return '<li><a href="'+P+(p[0]==='/'?'':p[0])+'">'+(EN?p[2].split(' ').slice(0,4).join(' '):p[1])+'</a></li>';
  }).join(''):'<li class="none">'+(EN?'No results found':'لا توجد نتائج')+'</li>';
  ul.hidden=false;
  return hits;
 }
 document.addEventListener('input',function(e){
  if(e.target.matches&&e.target.matches('.tcmg-search input')) search(e.target);
 });
 document.addEventListener('keydown',function(e){
  var input=e.target;
  if(input.matches&&input.matches('.tcmg-search input')){
   if(e.key==='Enter'){e.preventDefault();var hits=search(input);
     if(hits.length) location.href=P+(hits[0][0]==='/'?'':hits[0][0]);}
   if(e.key==='Escape'){var ul=results(input);if(ul)ul.hidden=true;
     if(window.tcmgSearchClose)window.tcmgSearchClose();input.blur();}
   return;
  }
  if(e.key==='Escape'){
   document.querySelectorAll('.page_options__zdOOG,.page_options__UpTYM').forEach(function(l){
     if(!l.id) l.remove(); else l.hidden=true;});
   var sb=document.querySelector('.sselect-list'); if(sb) sb.hidden=true;
   if(window.tcmgSearchClose)window.tcmgSearchClose();
  }
 });
 document.addEventListener('click',function(e){
  if(!e.target.closest||!e.target.closest('.tcmg-search')){
   document.querySelectorAll('.tcmg-search-results').forEach(function(u){u.hidden=true;});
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
  var fix=function(){document.querySelectorAll('.tcmg-search input').forEach(function(i){
    i.placeholder='How can we help you?';i.setAttribute('aria-label','Search');});};
  fix(); new MutationObserver(fix).observe(document.body,{childList:true,subtree:true});
 }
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
