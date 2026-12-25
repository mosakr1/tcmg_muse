{{-- QA fixes 2026-12-19: working search, copy-link, careers/internship
     View Results prefill, dropdown close behaviour, Escape handling. --}}
<style>
.tcmg-search-results{position:absolute;top:calc(100% + 8px);inset-inline-start:0;width:100%;max-height:320px;overflow:auto;background:#1a2137;border:1px solid rgba(255,255,255,.25);border-radius:10px;z-index:10002;list-style:none;margin:0;padding:8px 0;box-shadow:0 18px 40px rgba(0,0,0,.45)}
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
 var EN=document.documentElement.lang==='en';
 var P=EN?'/en':'';
 var PAGES=[
  ['/','الصفحة الرئيسية','Home','الرئيسية مكتب محاماة','law firm home',''],
  ['/about-us','من نحن','About Us','تعرف علينا قصتنا','about story',''],
  ['/legal-services','الخدمات القانونية','Legal Services','خدماتنا','services',''],
  ['/legal-advice','الاستشارات القانونية','Legal Advice','حجز استشارة احجز موعد','book consultation appointment',''],
  ['/ask-a-lawyer','اسأل محامي','Ask a Lawyer','سؤال استشارة سريعة','question ask',''],
  ['/power-of-attorney','توكيل محامي','Power of Attorney','توكيلات وكالة','poa mandate',''],
  ['/practices','الممارسات','Practices','تأسيس الشركات التقاضي الملكية الفكرية الضرائب التأمين العقارات الأموال العامة التوظيف التحكيم','company formation litigation intellectual property tax insurance real estate public funds employment arbitration',''],
  ['/sectors','القطاعات','Sectors','أسواق المال الاندماج والاستحواذ التحكيم التجاري التطوير العقاري الخدمات البنكية الرعاية الصحية التجزئة والمستهلك','capital markets mergers acquisitions commercial arbitration real estate banking financial healthcare retail consumer industries',''],
  ['/our-professionals','خبراؤنا','Our Professionals','المحامين الفريق الشركاء','lawyers team partners attorneys',''],
  ['/news-insights','أخبار ورؤى','News & Insights','المقالات الأخبار','articles news insights blog',''],
  ['/offices','فروعنا','Offices','المكاتب القاهرة دبي الرياض تشنغدو عمان جنين بغداد مصر الامارات السعودية الصين الاردن فلسطين العراق','branches cairo dubai riyadh chengdu amman jenin baghdad egypt uae saudi china jordan palestine iraq contact',''],
  ['/corporate','أعمال الشركات','Corporate','حوكمة عقود شركات','corporate governance contracts',''],
  ['/establishing-companies','تأسيس الشركات','Establishing Companies','تأسيس شركة محاكي خطة التأسيس سجل تجاري','company formation simulator incorporation',''],
  ['/business-registration','تسجيل الأعمال','Business Registration','المستثمر الأجنبي فعالية تسجيل','foreign investor event registration',''],
  ['/join-us','انضم إلينا','Join Us','ابدأ رحلتك معنا وظائف','start your journey careers',''],
  ['/careers','الوظائف','Careers','المحامين توظيف قدم سيرة ذاتية','jobs vacancies apply cv lawyers',''],
  ['/internship','التدريب','Internship','المتدربين تدريب صيفي','interns training',''],
  ['/protocol','بروتوكولات التعاون','Protocol','العلاقات العامة شراكات','cooperation partnerships public relations',''],
  ['/subscriptions','الاشتراكات','Subscriptions','القائمة البريدية النشرة البريدية اشترك','newsletter mailing list subscribe',''],
  ['/privacy-policy','سياسة الخصوصية','Privacy Policy','خصوصية بيانات','privacy data',''],
  ['/cookies','سياسة ملفات تعريف الارتباط','Cookies Policy','الكوكيز ملفات تعريف الارتباط','cookies',''],
  ['/payment','حجز استشارة','Book a Consultation','الدفع حجز موعد استشارة','payment booking checkout',''],
  ['/login','تسجيل الدخول','Login','دخول حساب','sign in account',''],
  ['/signup','إنشاء حساب','Sign Up','تسجيل حساب جديد','register create account',''],
  ['/password-reset','استعادة كلمة المرور','Reset Password','نسيت كلمة المرور','forgot password recovery',''],
  ['/post/b-ready-2026','مشروع جاهزية الأعمال B-READY 2026','B-READY 2026 Project','البنك الدولي جاهزية الأعمال','world bank b-ready',''],
  ['/post/bank-lawyer','محامي متخصص في قضايا البنوك','Bank Lawyer','تعثر القروض الشيك بدون رصيد بنوك','bank loans bounced cheque','ar'],
  ['/post/corporate-lawyer-egypt','أفضل محامي شركات في مصر','Corporate Lawyer in Egypt','محامي شركات رواد الأعمال','corporate lawyer entrepreneurs','ar'],
  ['/post/establishing-a-company-in-saudi-arabia','تأسيس شركة في السعودية','Establishing a Company in Saudi Arabia','السعودية تأسيس','saudi arabia formation','ar'],
  ['/post/establishing-a-company-in-the-united-emirates','تأسيس شركة في الإمارات','Establishing a Company in the UAE','الامارات دبي تأسيس','uae dubai formation','ar'],
  ['/post/establishing-a-company','تأسيس شركة في مصر','Establishing a Company in Egypt','تأسيس مصر','egypt formation','ar'],
  ['/post/establishment-of-a-limited-liability-company','تأسيس شركة ذات مسؤولية محدودة','Limited Liability Company','مسؤولية محدودة','llc limited liability','ar'],
  ['/post/financial-lawyer','محامي مالي','Financial Lawyer','تعويضات أموال عامة','compensation public funds','ar'],
  ['/post/foreign-marriage-lawyer','توثيق زواج الأجانب في مصر','Foreign Marriage Lawyer','زواج الاجانب توثيق','foreign marriage documentation','ar'],
  ['/post/incorporation-of-a-joint-stock-company','تأسيس شركة مساهمة','Joint Stock Company','شركة مساهمة','joint stock incorporation','ar'],
  ['/post/incorporation-of-a-sole-proprietorship','تأسيس شركة فردية','Sole Proprietorship','منشأة فردية شركة فردية','sole proprietorship','ar'],
  ['/post/intellectual-property-protection','حماية الملكية الفكرية','Intellectual Property Protection','ملكية فكرية حماية','intellectual property','ar'],
  ['/post/international-arbitration-lawyer','محامي تحكيم دولي','International Arbitration Lawyer','تحكيم تجاري دولي','international arbitration','ar'],
  ['/post/lawyer-in-egypt','محامي في مصر','Lawyer in Egypt','افضل المحامين مصر','best lawyers egypt','ar'],
  ['/post/legal-consultant','مستشار قانوني','Legal Consultant','استشارات قانونية مستشار','legal consultant advice','ar'],
  ['/post/trademark-registration','تسجيل العلامة التجارية','Trademark Registration','علامة تجارية تسجيل','trademark brand','ar'],
  ['/post/arbitration-lawyer-in-egypt','محامي تحكيم في مصر','Arbitration Lawyer in Egypt','تحكيم','arbitration','en'],
  ['/post/commercial-lawyer','محامي تجاري','Commercial Lawyer in Egypt','تجاري معاملات منازعات','commercial transactions disputes compliance','en'],
  ['/post/corporate-lawyer','محامي شركات','Corporate Lawyer in Egypt','شركات دورة حياة الشركة','corporate lifecycle','en'],
  ['/post/international-lawyer-in-egypt','محامي دولي في مصر','International Lawyer in Egypt','مغتربين شركات أجنبية','expats foreign companies','en'],
  ['/post/lawyers-in-egypt','محامي في مصر','Lawyer in Egypt','اختيار محامي توكيل','find choose hire lawyer','en'],
  ['/post/mergers-and-acquisition','الاندماج والاستحواذ','Mergers & Acquisitions','اندماج استحواذ','mergers acquisitions m&a','en'],
  ['/post/tcmg-settlement-misr-travel-sld','تسوية مصر للسياحة وSLD','Misr Travel & SLD Settlement','تسوية نزاع مصر للسياحة','settlement dispute misr travel','en']
 ];
 function norm(s){return (s||'').toLowerCase().replace(/[إأآ]/g,'ا').replace(/ة/g,'ه').replace(/ى/g,'ي').trim();}
 function closeOverlay(){
  var menu=document.getElementById('tcmgMobileMenu');
  if(!menu||!menu.classList.contains('open')) return;
  menu.classList.remove('open'); menu.setAttribute('aria-hidden','true');
  document.body.classList.remove('tcmg-menu-open','nav-open','tcmg-scroll-lock');
  document.documentElement.classList.remove('tcmg-scroll-lock');
 }
 function results(input){
  var box=input.closest('.tcmg-search')||input.closest('.Nav_search__rpVWQ')||input.parentElement; if(!box) return null;
  var ul=box.querySelector('.tcmg-search-results');
  if(!ul){ul=document.createElement('ul');ul.className='tcmg-search-results';ul.hidden=true;box.appendChild(ul);}
  return ul;
 }
 function search(input){
  var ul=results(input); if(!ul) return [];
  var q=norm(input.value);
  if(!q){ul.hidden=true;ul.innerHTML='';return [];}
  var words=q.split(/\s+/);
  var hits=PAGES.filter(function(p){
    if(p[5]&&p[5]!==(EN?'en':'ar')) return false;
    var hay=norm(p[1]+' '+p[2]+' '+(p[3]||'')+' '+(p[4]||''));
    return words.every(function(w){return hay.indexOf(w)>-1;});
  }).slice(0,8);
  ul.innerHTML=hits.length?hits.map(function(p){
    return '<li><a href="'+P+(p[0]==='/'?'':p[0])+'">'+(EN?p[2]:p[1])+'</a></li>';
  }).join(''):'<li class="none">'+(EN?'No results found':'لا توجد نتائج')+'</li>';
  ul.hidden=false;
  return hits;
 }
 document.addEventListener('input',function(e){
  if(e.target.matches&&e.target.matches('.tcmg-search input,#menu-search,#menu-search-mob')) search(e.target);
 });
 document.addEventListener('keydown',function(e){
  var input=e.target;
  if(input.matches&&input.matches('.tcmg-search input,#menu-search,#menu-search-mob')){
   if(e.key==='Enter'){e.preventDefault();var hits=search(input);
     if(hits.length) location.href=P+(hits[0][0]==='/'?'':hits[0][0]);}
   if(e.key==='Escape'){var ul=results(input);if(ul)ul.hidden=true;
     if(window.tcmgSearchClose)window.tcmgSearchClose();input.blur();closeOverlay();}
   return;
  }
  if(e.key==='Escape'){
   document.querySelectorAll('.page_options__zdOOG,.page_options__UpTYM').forEach(function(l){
     if(!l.id) l.remove(); else l.hidden=true;});
   var sb=document.querySelector('.sselect-list'); if(sb) sb.hidden=true;
   document.querySelectorAll('.tcmg-multi-options').forEach(function(l){l.hidden=true;});
   if(window.tcmgSearchClose)window.tcmgSearchClose();
   closeOverlay();
  }
 });
 document.addEventListener('click',function(e){
  if(!e.target.closest||!e.target.closest('.tcmg-search,.Nav_search__rpVWQ')){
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
