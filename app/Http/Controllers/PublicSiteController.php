<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicSiteController extends Controller
{
    /** English view if it exists (public/en/{slug}), else Arabic fallback. */
    /** Pages migrated to one Blade + lang/ar + lang/en files (pilot: sectors). */
    private array $unifiedPages = ['sectors', 'practices', 'cookies', 'privacy-policy', 'protocol', 'subscriptions', 'corporate', 'business-registration', 'our-professionals', 'news-insights', 'about-us', 'ask-a-lawyer', 'join-us', 'careers', 'internship', 'offices', 'home', 'legal-services', 'legal-advice', 'power-of-attorney', 'establishing-companies'];

    private function localized(string $slug, string $arabicView, array $data = [])
    {
        if (app()->getLocale() === 'en' && !in_array($slug, $this->unifiedPages, true) && view()->exists('public.en.' . $slug)) {
            return view('public.en.' . $slug, $data);
        }
        return view($arabicView, $data);
    }

    public function home()
    {
        return $this->localized('home', 'public.home', ['articles' => $this->getArticles()]);
    }

    public function page(string $slug)
    {
        if ($slug === 'about-us') {
            return $this->localized('about-us', 'public.about');
        }
        if ($slug === 'legal-services') {
            return $this->localized('legal-services', 'public.legal-services');
        }
        $built = ['sectors', 'establishing-companies', 'legal-advice', 'ask-a-lawyer', 'power-of-attorney', 'cookies', 'privacy-policy', 'offices', 'corporate', 'subscriptions', 'our-professionals', 'practices', 'join-us', 'internship', 'careers', 'protocol'];
        if (in_array($slug, $built, true) && view()->exists('public.' . $slug)) {
            return $this->localized($slug, 'public.' . $slug);
        }
        $pages = $this->pages();
        abort_unless(isset($pages[$slug]), 404);
        return $this->localized($slug, 'public.page', ['page' => $pages[$slug], 'slug' => $slug]);
    }

    public function articles()
    {
        if (view()->exists('public.news-insights')) {
            $lang = app()->getLocale() === 'en' ? 'en' : 'ar';
            $db = \App\Models\Article::visibleFor($lang);
            $data = [];
            if ($db->isNotEmpty()) {
                $data['dbCards'] = $db->map(fn($a) => [
                    'link' => ($lang === 'en' ? '/en/post/' : '/post/') . $a->slug,
                    'date' => $a->published_at?->format('Y-m-d') ?? '',
                    'author' => 'By TCMG - RESEARCH DEPARTMENT ',
                    'alt' => $a->title,
                    'image' => $a->cover_image ?: '/assets/images/ArticlesRecourses/covers/B-Ready-2026-TCMG-AR-v2.jpeg',
                    'title' => $a->title,
                ])->all();
            }
            return $this->localized('news-insights', 'public.news-insights', $data);
        }
        return view('public.articles', ['articles' => $this->getArticles()]);
    }

    public function article(string $slug)
    {
        $lang = app()->getLocale() === 'en' ? 'en' : 'ar';
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('articles')) {
                $dbArticle = \App\Models\Article::where('language', $lang)->where('slug', $slug)->first();
                if ($dbArticle && !$dbArticle->is_visible) abort(404);
                if ($dbArticle && $dbArticle->body_html) {
                    return view('public.article-db', ['article' => $dbArticle]);
                }
            }
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) { throw $e; }
        catch (\Throwable $e) {}
        // English-only articles (e.g. mergers-and-acquisition) have no Arabic
        // view, so check the English view before the Arabic one.
        if (app()->getLocale() === 'en' && view()->exists('public.en.post-' . $slug)) {
            return view('public.en.post-' . $slug);
        }
        // Arabic-only article under /en: go to its English counterpart (or the
        // English article list) instead of serving Arabic under an EN URL.
        if (app()->getLocale() === 'en' && array_key_exists($slug, \App\Http\Middleware\LocalizeChrome::ARTICLE_MAP)) {
            $mapped = \App\Http\Middleware\LocalizeChrome::ARTICLE_MAP[$slug];
            return redirect($mapped ? '/en/post/' . $mapped : '/en/news-insights');
        }
        // English-only article under Arabic: go to the Arabic article list.
        if (app()->getLocale() !== 'en' && in_array($slug, \App\Http\Middleware\LocalizeChrome::EN_ONLY_ARTICLES, true)) {
            return redirect('/news-insights');
        }
        $built = 'public.post-' . $slug;
        if (view()->exists($built)) {
            return $this->localized('post-' . $slug, $built);
        }
        $articles = $this->getArticles();
        abort_unless(isset($articles[$slug]), 404);
        return $this->localized('post-' . $slug, 'public.article', ['article' => $articles[$slug], 'slug' => $slug]);
    }

    private function getArticles(): array
    {
        return [
            'b-ready-2026' => [
                'title' => 'مجموعة TCMG القانونية تساهم في مشروع جاهزية الأعمال (B-READY 2026) التابع لمجموعة البنك الدولي في مصر والأردن',
                'date' => '2026-10-17', 'author' => 'TCMG - RESEARCH DEPARTMENT',
                'excerpt' => 'مساهمة مجموعة TCMG القانونية في مشروع جاهزية الأعمال B-READY 2026 التابع لمجموعة البنك الدولي، اعتمادًا على خبرتها في القانون التجاري وقانون الشركات والاستثمار في مصر والأردن.',
                'image_file' => 'article-b-ready.jpeg',
                'image' => 'https://tcmglaw.com/_next/image?dpl=dpl_94t8b7vgT1YzKVKYUYwfgBYrUVEq&q=75&url=%2Fassets%2Fimages%2FArticlesRecourses%2Fcovers%2FB-Ready-2026-TCMG-AR-v2.jpeg&w=1600',
                'body' => [
                    ['title'=>'مساهمة TCMG في مشروع B-READY 2026','text'=>'اختيرت مجموعة TCMG القانونية ودُعيت للمساهمة في مشروع جاهزية الأعمال (B-READY) 2026 التابع لمجموعة البنك الدولي، استنادًا إلى خبرتها في القانون التجاري وقانون الشركات والاستثمار في مصر والأردن.'],
                    ['title'=>'ما هو مشروع جاهزية الأعمال؟','text'=>'يقيّم مشروع B-READY بيئات الأعمال من خلال دراسة الأطر التنظيمية والخدمات العامة وكفاءة الإجراءات التي تؤثر في القطاع الخاص. ويغطي محاور من بينها دخول الأعمال وموقعها والعمل والخدمات المالية والتجارة الدولية والضرائب وتسوية المنازعات والمنافسة وإعسار الأعمال.'],
                    ['title'=>'مساهمة فرق TCMG في مصر والأردن','text'=>'ساهم محامون من مكتبي المجموعة في مصر والأردن في إعداد الإصدار الثالث من التقرير الرئيسي للمشروع. وتستند المساهمة إلى تحليل التشريعات واللوائح والإجراءات المؤسسية وأثرها على تأسيس الشركات وممارسة الأعمال.'],
                    ['title'=>'عن المجموعة','text'=>'تأسست TCMG في مصر عام 1986، وتعمل في القانون التجاري وقانون الشركات والاستثمار والتحكيم وتسوية المنازعات، مع خبرة في الملفات العابرة للحدود.']
                ]
            ],
            'bank-lawyer' => [
                'title' => 'محامي متخصص في قضايا البنوك: تعثر القروض والشيك بدون رصيد',
                'date' => '2026-10-01', 'author' => 'TCMG - RESEARCH DEPARTMENT',
                'excerpt' => 'تعرف على الجوانب القانونية لقضايا البنوك وتعثر القروض والشيكات بدون رصيد، وكيفية تقييم الموقف واختيار المسار القانوني المناسب.',
                'image_file' => 'article-bank-lawyer.png',
                'image' => 'https://tcmglaw.com/_next/image?dpl=dpl_94t8b7vgT1YzKVKYUYwfgBYrUVEq&q=75&url=%2Fassets%2Fimages%2FArticlesRecourses%2F%25D9%2585%25D8%25AD%25D8%25A7%25D9%2585%25D9%258A%2520%25D8%25A8%25D9%2586%25D9%2588%25D9%2583%2Fcover.png&w=1600',
                'body' => [
                    ['title'=>'خدمات محامي القروض وتعثر السداد','text'=>'تشمل مراجعة عقود القروض والتمويل وجداول السداد وكشوف الحساب والضمانات، ودراسة الإنذارات والمطالبات، ثم بحث التفاوض أو التسوية أو إعادة الجدولة عندما تكون مناسبة، والتمثيل في المنازعات القضائية المرتبطة بالقروض.'],
                    ['title'=>'خدمات محامي الشيكات بدون رصيد','text'=>'تبدأ المراجعة بفحص أصل الشيك ومستند البنك والعلاقة التي صدر بسببها، ثم تحديد الإجراء القانوني المناسب أو بحث التسوية والصلح بحسب الوقائع، سواء كان العميل مستفيدًا من الشيك أو طرفًا في دعوى.'],
                    ['title'=>'الخدمات البنكية والمالية للشركات','text'=>'تتضمن الدعم القانوني في ملفات التمويل والتسهيلات الائتمانية والضمانات والمعاملات البنكية والامتثال للقواعد المصرفية، إلى جانب مراجعة شروط التمويل قبل التوقيع والتمثيل في المنازعات.']
                ]
            ],
            'foreign-marriage-lawyer' => [
                'title' => 'إجراءات توثيق زواج الأجانب في مصر خطوة بخطوة',
                'date' => '2026-01-01', 'author' => 'TCMG - RESEARCH DEPARTMENT',
                'excerpt' => 'دليل عن إجراءات توثيق زواج الأجانب في مصر، والمستندات والخطوات القانونية التي قد يحتاج إليها الزوجان بحسب الحالة.',
                'image_file' => 'article-foreign-marriage.webp',
                'image' => 'https://tcmglaw.com/_next/image?dpl=dpl_94t8b7vgT1YzKVKYUYwfgBYrUVEq&q=75&url=%2Fassets%2Fimages%2FArticlesRecourses%2Fcovers%2F%25D9%2585%25D8%25AD%25D8%25A7%25D9%2585%25D9%258A%2520%25D8%25B2%25D9%2588%25D8%25A7%25D8%25AC%2520%25D8%25A7%25D8%25AC%25D8%25A7%25D9%2586%25D8%25A8.webp&w=1600',
                'body' => [
                    ['title'=>'من هو محامي زواج الأجانب؟','text'=>'محامي زواج الأجانب هو مستشار قانوني يتابع إجراءات توثيق عقود الزواج ذات العنصر الأجنبي، ويساعد في فهم المتطلبات وتجهيز المستندات والتعامل مع الجهات المختصة بحسب الحالة.'],
                    ['title'=>'المستندات والإجراءات','text'=>'تختلف المستندات المطلوبة وفق جنسية الطرفين وحالتهما الاجتماعية وظروف الإقامة. وقد تشمل وثائق الهوية وشهادات الحالة الاجتماعية وشهادة عدم الممانعة والتصديقات والترجمات المعتمدة.'],
                    ['title'=>'مراجعة الحالة قبل البدء','text'=>'من المهم مراجعة المتطلبات الحالية لدى الجهات المختصة والسفارات المعنية قبل تقديم الطلب، لأن المتطلبات قد تختلف من حالة إلى أخرى وتتغير بمرور الوقت.']
                ]
            ],
        ];
    }

    private function pages(): array
    {
        return [
            'about-us' => ['eyebrow'=>'من نحن','title'=>'مكتب محاماة مصري بمعايير أداء عالمية','intro'=>'بدأت TCMG مكتب محاماة في القاهرة عام 1986، وكبرت لتصبح شركة محاماة متكاملة تخدم الشركات والمستثمرين والأفراد في مصر والمنطقة.','sections'=>[
                ['title'=>'مسيرتنا','text'=>'منذ انطلاق العمل عام 1986، تطورت المجموعة لتقدم خدمات قانونية في تأسيس الشركات والعقود والتقاضي والتحكيم، مع متابعة الملفات محليًا وعبر الحدود.'],
                ['title'=>'ما الذي نقدمه؟','items'=>['تأسيس الشركات وأعمالها في مصر والخليج','التقاضي أمام درجات المحاكم حتى محكمة النقض','التحكيم التجاري المحلي والدولي','محامٍ مسؤول لكل ملف ومتابعة مستمرة']],
                ['title'=>'رؤيتنا في العمل','text'=>'نعمل على تقديم حلول قانونية عملية، مع فهم طبيعة نشاط العميل ومخاطره وأهدافه، والتواصل معه بشأن تطورات ملفه.']]],
            'legal-services' => ['eyebrow'=>'خدماتنا','title'=>'خدمات قانونية متكاملة تدعم أعمالك وتحمي حقوقك','intro'=>'تغطي خدمات TCMG دورة حياة الشركة وتدعم الأفراد في معاملاتهم ونزاعاتهم.','sections'=>[
                ['title'=>'تأسيس الشركات','text'=>'اختيار الكيان القانوني وإعداد مستندات التأسيس والقيد والتراخيص اللازمة وفق طبيعة النشاط والجهة المختصة.'],
                ['title'=>'الاستشارات القانونية','text'=>'مراجعة المواقف والعقود وتوضيح المخاطر والخيارات المتاحة للشركات والأفراد، حضوريًا أو عن بُعد.'],
                ['title'=>'توكيل محامي والتقاضي','text'=>'التمثيل أمام المحاكم والنيابات والجهات الحكومية ومتابعة الإجراءات القانونية.'],
                ['title'=>'أعمال الشركات والعقود','text'=>'صياغة ومراجعة العقود والحوكمة والجمعيات العامة وتعديل الأنظمة والاندماج والاستحواذ.'],
                ['title'=>'التحكيم التجاري','text'=>'صياغة شروط التحكيم والتمثيل أمام هيئات التحكيم ومتابعة تنفيذ الأحكام.']]],
            'practices' => ['eyebrow'=>'الممارسات','title'=>'محامون متخصصون في مجالات القانون المختلفة','intro'=>'نظمنا خبراتنا حول مجالات ممارسة تساعد الأفراد والشركات على الوصول إلى التخصص القانوني المناسب.','sections'=>[
                ['title'=>'مجالات الممارسة','items'=>['تأسيس الشركات','التقاضي','الملكية الفكرية','الضرائب','التأمين','العقارات','الأموال العامة','التوظيف','التحكيم التجاري','الخدمات البنكية والمالية','النقل والشحن البحري','الاندماج والاستحواذ']]]],
            'sectors' => ['eyebrow'=>'القطاعات','title'=>'قطاعات نفهم أعمالها وبيئتها التنظيمية','intro'=>'نفهم قواعد القطاع الذي تعمل فيه شركتك، لا القانون وحده؛ لذلك ننظم فرقنا حول القطاعات الأكثر تنظيمًا في مصر والمنطقة.','sections'=>[
                ['title'=>'القطاعات التي نخدمها','items'=>['الخدمات البنكية والمالية','أسواق المال','التطوير العقاري والإنشاءات','الرعاية الصحية','التجزئة والسلع الاستهلاكية','النقل البحري والخدمات اللوجستية']]]],
            'our-professionals' => ['eyebrow'=>'خبراؤنا','title'=>'نخبة من المحامين والمستشارين القانونيين','intro'=>'يجمع فريق TCMG بين خبرة التقاضي وخبرة أعمال الشركات، ويضم متخصصين في مجالات ممارسة متعددة.','sections'=>[
                ['title'=>'فريق العمل','items'=>['عمر أبو ضيف — الرئيس التنفيذي','محمد أبو ضيف — رئيس مجلس الإدارة','أحمد سعيد — التحكيم التجاري وقانون الشركات','آية محمد — النقل والشحن','سهى خيري — التمويل والبنوك','دعاء قنديل — صياغة العقود وقانون الشركات']]]],
            'offices' => ['eyebrow'=>'فروعنا','title'=>'فروع TCMG في مصر والعالم العربي','intro'=>'تضم شبكة المجموعة مكاتب في مصر والسعودية والإمارات والأردن وفلسطين والعراق والصين.','sections'=>[
                ['title'=>'القاهرة – مصر','text'=>'العباسية: 5 أبراج الملتقى، ميدان العباسية، بجانب محكمة شمال القاهرة الابتدائية. رمسيس: 83 برج مصر للتأمين، شارع رمسيس.'],
                ['title'=>'الرياض – السعودية','text'=>'مخرج 7 طريق عثمان بن عفان، وطريق التخصصي الفرعي، حي الياسمين.'],
                ['title'=>'دبي – الإمارات','text'=>'مبنى المسعود، شارع آل مكتوم، بورسعيد، ومبنى بروج، محور الشيخ زايد.'],
                ['title'=>'مكاتب وشبكة المنطقة','text'=>'عمّان، جنين، بغداد، وتشنغدو بالصين.']]],
            'join-us' => ['eyebrow'=>'انضم إلينا','title'=>'ابدأ رحلتك المهنية مع TCMG','intro'=>'اكتشف فرص التطور المهني والعمل ضمن فريق قانوني يقدم خدمات للأفراد والشركات داخل مصر وخارجها.','sections'=>[
                ['title'=>'مسارات الانضمام','items'=>['المتدربون','المحامون','العلاقات العامة','الشراكات المهنية']]]],
            'internship' => ['eyebrow'=>'التدريب','title'=>'برنامج تدريب المحامين','intro'=>'فرصة للتعلم العملي والتعرف على بيئة العمل القانوني ومتابعة الملفات تحت إشراف الفريق المختص.','sections'=>[['title'=>'التقديم','text'=>'يمكنك إرسال بياناتك وسيرتك الذاتية من خلال نموذج التواصل ليتسنى لفريقنا مراجعة طلبك.']]],
            'careers' => ['eyebrow'=>'الوظائف','title'=>'فرص العمل في TCMG','intro'=>'نبحث عن كفاءات قانونية وإدارية تسهم في تقديم خدمات قانونية احترافية.','sections'=>[['title'=>'انضم إلى الفريق','text'=>'أرسل سيرتك الذاتية والمجال الذي ترغب في العمل به عبر نموذج التواصل.']]],
            'protocol' => ['eyebrow'=>'بروتوكولات التعاون','title'=>'شراكات قانونية دولية','intro'=>'تعمل TCMG مع شبكة من مكاتب المحاماة والشركاء القانونيين لمتابعة ملفات العملاء خارج حدود الدولة.','sections'=>[['title'=>'شبكة الشركاء','text'=>'تشمل شبكة التعاون شركاء في الإمارات والسعودية والصين وفلسطين والأردن والعراق.']]],
            'privacy-policy' => ['eyebrow'=>'الخصوصية','title'=>'سياسة الخصوصية','intro'=>'نحترم خصوصية زوار الموقع ونتعامل مع البيانات التي يقدمونها عبر نماذج التواصل بسرية ومهنية.','sections'=>[['title'=>'البيانات المقدمة','text'=>'قد نستخدم بيانات التواصل التي يرسلها الزائر للرد على طلبه ومتابعة الاستشارة المطلوبة.'],['title'=>'التواصل','text'=>'للاستفسارات المتعلقة بالخصوصية، يمكن التواصل عبر contact@tcmglaw.com.']]],
        ];
    }
}
