<?php
namespace App\Http\Controllers;
use App\Models\Article;
use App\Models\Lawyer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicSearchController extends Controller
{
    private function normalize(string $s): string
    {
        $s = mb_strtolower(trim($s));
        return strtr($s, ['أ'=>'ا','إ'=>'ا','آ'=>'ا','ة'=>'ه','ى'=>'ي','ؤ'=>'و','ئ'=>'ي']);
    }
    private function index(string $lang): array
    {
        $en = $lang === 'en'; $p = $en ? '/en' : '';
        $pages = $en ? [
            ['About Us','/about-us'],['Legal Services','/legal-services'],['Practices','/practices'],
            ['Sectors','/sectors'],['Our Professionals','/our-professionals'],['Offices','/offices'],
            ['Articles','/news-insights'],['Legal Advice','/legal-advice'],['Ask a Lawyer','/ask-a-lawyer'],
            ['Establishing Companies','/establishing-companies'],['Power of Attorney','/power-of-attorney'],
            ['Corporate','/corporate'],['Careers','/careers'],['Internship','/internship'],['Join Us','/join-us'],
        ] : [
            ['من نحن','/about-us'],['الخدمات القانونية','/legal-services'],['الممارسات','/practices'],
            ['القطاعات','/sectors'],['خبراؤنا','/our-professionals'],['فروعنا','/offices'],
            ['المقالات','/news-insights'],['الاستشارات القانونية','/legal-advice'],['اسأل محامي','/ask-a-lawyer'],
            ['تأسيس الشركات','/establishing-companies'],['توكيل محامي','/power-of-attorney'],
            ['أعمال الشركات','/corporate'],['الوظائف','/careers'],['التدريب','/internship'],['انضم إلينا','/join-us'],
        ];
        $keywords = $en ? [
            '/offices'=>'Riyadh Dubai Cairo Amman Jenin Chengdu Saudi UAE Egypt branches locations address',
            '/establishing-companies'=>'company formation setup registration business Saudi UAE Egypt',
            '/legal-advice'=>'consultation booking lawyer advice price',
            '/our-professionals'=>'lawyers team experts attorneys',
            '/power-of-attorney'=>'poa authorization agent',
            '/careers'=>'jobs vacancies hiring lawyer',
            '/internship'=>'training students internship',
            '/corporate'=>'companies contracts governance',
            '/ask-a-lawyer'=>'question legal advice',
        ] : [
            '/offices'=>'الرياض دبي دبى القاهرة عمّان عمان جنين تشنغدو السعودية الإمارات مصر فروع عناوين مكاتب',
            '/establishing-companies'=>'تأسيس شركة شركات تسجيل السعودية الإمارات مصر بدء نشاط',
            '/legal-advice'=>'استشارة حجز محامي أسعار موعد',
            '/our-professionals'=>'محامين محامون فريق خبراء',
            '/power-of-attorney'=>'توكيل وكالة تفويض',
            '/careers'=>'وظائف توظيف محامي شغل',
            '/internship'=>'تدريب طلاب متدربين',
            '/corporate'=>'شركات عقود حوكمة أعمال',
            '/ask-a-lawyer'=>'سؤال استشارة محامي',
            '/practices'=>'تحكيم تقاضي عقود اندماج استحواذ',
            '/sectors'=>'قطاعات بنوك عقارات طاقة تكنولوجيا',
        ];
        $items = [];
        foreach ($pages as [$t,$u]) $items[] = ['title'=>$t,'url'=>$p.$u,'type'=>$en?'Page':'صفحة','text'=>$t.' '.($keywords[$u] ?? '')];
        /* روابط عميقة لأقسام بعينها جوه الصفحة، مش الصفحة بس */
        $cities = $en ? [
            ['Dubai','dubai','UAE United Arab Emirates'],['Riyadh','riyadh','Saudi Arabia'],
            ['Cairo','cairo','Egypt'],['Amman','amman','Jordan'],['Jenin','jenin','Palestine'],
            ['Chengdu','chengdu','China'],['Baghdad','baghdad','Iraq'],
        ] : [
            ['دبي','dubai','دبى الإمارات'],['الرياض','riyadh','السعودية'],['القاهرة','cairo','مصر'],
            ['عمّان','amman','عمان الأردن'],['جنين','jenin','فلسطين'],['تشنغدو','chengdu','الصين'],
            ['بغداد','baghdad','العراق'],
        ];
        foreach ($cities as [$t,$a,$k]) $items[] = ['title'=>$t.' — '.($en?'Offices':'فروعنا'),'url'=>$p.'/offices#'.$a,'type'=>$en?'Branch':'فرع','text'=>$t.' '.$k.' '.($en?'office branch':'فرع مكتب')];
        foreach ((array) trans('practices.items', [], $lang) as $i => $t)
            $items[] = ['title'=>$t,'url'=>$p.'/practices#practice-'.($i+1),'type'=>$en?'Practice':'ممارسة','text'=>$t];
        foreach ((array) trans('sectors.items', [], $lang) as $i => $t)
            $items[] = ['title'=>$t,'url'=>$p.'/sectors#sector-'.($i+1),'type'=>$en?'Sector':'قطاع','text'=>$t];
        foreach (['companies','individuals','foreigners'] as $k) {
            $t = trans('legal-services.'.$k.'.heading', [], $lang);
            if (is_string($t) && $t !== '') $items[] = ['title'=>$t,'url'=>$p.'/legal-services#'.$k,'type'=>$en?'Service':'خدمة','text'=>$t];
        }
        $arts = Article::visibleFor($lang);
        if ($arts->isNotEmpty()) {
            foreach ($arts as $a) $items[] = ['title'=>$a->title,'url'=>$p.'/post/'.$a->slug,'type'=>$en?'Article':'مقال','text'=>$a->title.' '.strip_tags($a->excerpt ?? '')];
        } else {
            foreach ((array) trans('news-insights.cards', [], $lang) as $c) {
                if (!empty($c['title'])) $items[] = ['title'=>$c['title'],'url'=>$c['link'] ?? $p.'/news-insights','type'=>$en?'Article':'مقال','text'=>$c['title']];
            }
        }
        try {
            if (Schema::hasTable('lawyers')) {
                foreach (Lawyer::where('is_active',true)->orderBy('sort_order')->orderBy('id')->get() as $i => $l) {
                    $name = $en ? ($l->name_en ?: $l->name_ar) : $l->name_ar;
                    $title = $en ? ($l->title_en ?: $l->title_ar) : $l->title_ar;
                    $items[] = ['title'=>$name,'url'=>$p.'/our-professionals#lawyer-'.($i+1),'type'=>$en?'Lawyer':'محامٍ','text'=>$name.' '.$title];
                }
            }
        } catch (\Throwable $e) {}
        return $items;
    }
    public function indexPage(Request $request)
    {
        $lang = app()->getLocale() === 'en' ? 'en' : 'ar';
        $q = trim((string) $request->query('q', ''));
        $results = $this->search($lang, $q);
        if ($request->wantsJson() || $request->query('format') === 'json') {
            return response()->json(['results' => array_slice($results, 0, 8)]);
        }
        return view('public.search-results', ['q'=>$q,'results'=>$results,'lang'=>$lang]);
    }
    private function search(string $lang, string $q): array
    {
        if ($q === '') return [];
        $nq = $this->normalize($q); $out = [];
        $tokens = array_values(array_filter(preg_split('/\s+/u', $nq)));
        foreach ($this->index($lang) as $it) {
            $hay = $this->normalize($it['text']);
            $title = $this->normalize($it['title']);
            $score = 0;
            foreach ($tokens as $t) {
                if (str_contains($hay, $t)) $score++;
                if (str_contains($title, $t)) $score += 2; /* القسم المقصود قبل الصفحة العامة */
            }
            if ($score > 0) { $it['_score'] = $score; $out[] = $it; }
        }
        usort($out, fn ($a, $b) => $b['_score'] <=> $a['_score']);
        foreach ($out as &$it) unset($it['_score']);
        return $out;
    }
}
