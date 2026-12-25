<?php

namespace App\Http\Controllers;

use App\Support\SiteForms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PublicConsultationController extends Controller
{
    /** Subscription form sectors, in the reference order. */
    public const SUBSCRIPTION_SECTORS = [
        'أسواق المال', 'الإندماج والاستحواذ', 'التحكيم التجاري', 'التطوير العقاري والإنشاءات',
        'الخدمات البنكية والمالية', 'الرعاية الصحية', 'التجزئة والمستهلك', 'التقاضي',
    ];

    /** Subscription form practices, in the reference order. */
    public const SUBSCRIPTION_PRACTICES = [
        'تأسيس الشركات', 'التقاضي', 'الملكية الفكرية', 'التحكيم التجاري الدولي', 'الضرائب',
        'التأمين', 'العقارات', 'الأموال العامة', 'التوظيف',
    ];

    /** Careers form offices, in the reference order. */
    public const CAREER_OFFICES = [
        'القاهرة', 'دبى', 'الرياض', 'تشغندو', 'عمّان', 'جنين',
    ];

    /** English office labels (same order); accepted on /en and stored as the Arabic value. */
    public const CAREER_OFFICES_EN = [
        'Cairo', 'Dubai', 'Riyadh', 'Chengdu', 'Amman', 'Jenin',
    ];

    /** Careers form job titles, in the reference order. */
    public const CAREER_JOBS = [
        'محامي', 'موظف إداري', 'محاسب قانوني', 'سكرتاريه',
        'بحوث', 'تسويق', 'مترجم قانوني', 'تدريب',
    ];

    /** Internship form job titles, in the reference order. */
    public const INTERNSHIP_JOBS = [
        'تدريب صيفي', 'تدريب محامين حديث التخرج',
    ];

    /** English job labels (same order as CAREER_JOBS / INTERNSHIP_JOBS); accepted on /en and stored as the Arabic value. */
    public const CAREER_JOBS_EN = [
        'Lawyer', 'Administrative Officer', 'Certified Accountant', 'Secretary',
        'Research', 'Marketing', 'Legal Translator', 'Internship',
    ];

    public const INTERNSHIP_JOBS_EN = [
        'Summer Internship', 'Fresh Graduate Lawyer Internship',
    ];

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40', 'regex:'.SiteForms::PHONE_REGEX],
            'email' => ['nullable', 'email', 'max:190'],
            'service' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:5000'],
        ], app()->getLocale() === 'en' ? [
            'name.required' => 'Please enter your full name.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Please enter a valid phone number (7-15 digits, you may start with +).',
            'email.email' => 'Please enter a valid email address.',
        ] : [
            'name.required' => 'يرجى إدخال الاسم بالكامل.',
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
            'phone.regex' => 'يرجى إدخال رقم هاتف صحيح (من 7 إلى 15 رقمًا، ويمكن أن يبدأ بـ +).',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
        ]);

        $id = DB::table('public_consultations')->insertGetId([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'service' => $data['service'] ?? null,
            'message' => $data['message'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        SiteForms::notify('contact@tcmglaw.com', 'طلب استشارة جديد من موقع TCMG', [
            "طلب استشارة جديد #{$id}",
            'الاسم: '.$data['name'],
            'الهاتف: '.$data['phone'],
            'البريد: '.($data['email'] ?? '-'),
            'الخدمة: '.($data['service'] ?? '-'),
            'التفاصيل: '.($data['message'] ?? '-'),
        ], $data['email'] ?? null, $data['name']);

        return redirect()->to(route((app()->getLocale() === 'en' ? 'en.' : '') . 'public.home') . '#contact')
            ->with('consultation_success', app()->getLocale() === 'en' ? 'Your request has been received successfully, and the TCMG team will contact you.' : 'تم استلام طلبك بنجاح، وسيتواصل معك فريق TCMG.');
    }

    /** Lead coming from the establishing-companies simulator (step 5). Resubmission is allowed. */
    public function simulatorLead(Request $request)
    {
        $en = app()->getLocale() === 'en';
        // Client requires name/email/phone/nationality; server now matches.
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40', 'regex:'.SiteForms::PHONE_REGEX],
            'email' => ['required', 'email', 'max:190'],
            'nationality' => ['required', 'string', 'max:120'],
            'summary' => ['nullable', 'string', 'max:5000'],
        ], $en ? [
            'name.required' => 'Please enter your name.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Please enter a valid phone number (7-15 digits, you may start with +).',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'nationality.required' => 'Please enter your nationality.',
        ] : [
            'name.required' => 'يرجى إدخال الاسم.',
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
            'phone.regex' => 'يرجى إدخال رقم هاتف صحيح (من 7 إلى 15 رقمًا، ويمكن أن يبدأ بـ +).',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'nationality.required' => 'يرجى إدخال الجنسية.',
        ]);

        $message = trim(($data['summary'] ?? '')."\nالجنسية: ".$data['nationality']);

        $id = DB::table('public_consultations')->insertGetId([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'service' => 'محاكي تأسيس الشركات',
            'message' => $message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        SiteForms::notify('contact@tcmglaw.com', 'طلب جديد من محاكي تأسيس الشركات - TCMG', [
            "طلب محاكي تأسيس الشركات #{$id}",
            'الاسم: '.$data['name'],
            'الهاتف: '.$data['phone'],
            'البريد: '.$data['email'],
            'الجنسية: '.$data['nationality'],
            $data['summary'] ?? '',
        ], $data['email'], $data['name']);

        return response()->json(['ok' => true, 'id' => $id]);
    }

    /** Form labels (sent by the layout handler) whose page has a privacy/terms checkbox. */
    private const PRIVACY_FORMS = [
        'نموذج تواصل - الفروع', 'اسأل محامي', 'التقديم على وظيفة',
        'طلب تدريب', 'الاشتراك في القائمة البريدية', 'توكيل محامي',
    ];

    /** Generic handler for the public site forms (contact, ask-a-lawyer, careers, internship, subscription, POA, corporate). */
    public function siteForm(Request $request)
    {
        $en = app()->getLocale() === 'en';
        $formLabel = trim((string) $request->input('form', ''));
        $isCorporate = in_array($formLabel, ['أعمال الشركات', 'Corporate'], true)
            || $request->filled('firstName') || $request->filled('company');
        $isSubscription = $formLabel === 'الاشتراك في القائمة البريدية';
        $isCareers = in_array($formLabel, ['التقديم على وظيفة', 'طلب تدريب'], true);

        $rules = [
            'form' => ['nullable', 'string', 'max:120'],
            'first_name' => ['nullable', 'string', 'max:120'],
            'last_name' => ['nullable', 'string', 'max:120'],
            'f_name' => ['nullable', 'string', 'max:120'],
            'l_name' => ['nullable', 'string', 'max:120'],
            // Corporate form field names (camelCase in the original markup).
            'firstName' => ['nullable', 'string', 'max:120'],
            'lastName' => ['nullable', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:190'],
            'industry' => ['nullable', 'string', 'max:190'],
            'position' => ['nullable', 'string', 'max:190'],
            'client_category' => ['nullable', 'string', Rule::in(SiteForms::clientCategoryInputs())],
            'agree' => ['nullable', 'boolean'],
            'city' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'lawerSpecialization' => ['nullable', 'string', 'max:160'],
            'legalCase' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:'.SiteForms::PHONE_REGEX],
            'message' => ['nullable', 'string', 'max:5000'],
            'questionTitle' => ['nullable', 'string', 'max:300'],
            'question' => ['nullable', 'string', 'max:5000'],
            'howDidYouHearAboutUs' => ['nullable', 'string', 'max:300'],
            'address' => ['nullable', 'string', 'max:300'],
            'sectors' => ['nullable', 'array'],
            'sectors.*' => ['string', Rule::in(self::SUBSCRIPTION_SECTORS)],
            'practices' => ['nullable', 'array'],
            'practices.*' => ['string', Rule::in(self::SUBSCRIPTION_PRACTICES)],
            'office' => ['nullable', 'string', Rule::in(array_merge(self::CAREER_OFFICES, self::CAREER_OFFICES_EN, ['تشنغدو']))],
            'job' => ['nullable', 'string', Rule::in(array_merge(self::CAREER_JOBS, self::INTERNSHIP_JOBS, self::CAREER_JOBS_EN, self::INTERNSHIP_JOBS_EN))],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:15360'],
        ];
        if (in_array($formLabel, self::PRIVACY_FORMS, true)) {
            // Privacy/terms checkbox must be accepted server-side too.
            $rules['agree'] = ['required', 'accepted'];
        }
        if ($isCareers) {
            $rules['job'][0] = 'required';
            $rules['cv'][0] = 'required';
        }

        $data = $request->validate($rules, $en ? [
            'email.email' => 'Please enter a valid email address.',
            'phone.regex' => 'Please enter a valid phone number (7-15 digits, you may start with +).',
            'client_category.in' => 'Please choose a valid client category.',
            'agree.required' => 'Please agree to the privacy policy first.',
            'agree.accepted' => 'Please agree to the privacy policy first.',
            'sectors.*.in' => 'One of the selected sectors is not recognised.',
            'practices.*.in' => 'One of the selected practices is not recognised.',
            'office.in' => 'The selected office is not recognised.',
            'job.required' => 'Please choose the job title first (use the filter above, then View Results).',
            'job.in' => 'The selected job is not recognised.',
            'cv.required' => 'Please upload your CV.',
            'cv.file' => 'The file could not be uploaded, please try again.',
            'cv.mimes' => 'The CV must be a PDF or WORD file.',
            'cv.max' => 'The file is larger than the allowed size (15 MB).',
        ] : [
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'phone.regex' => 'يرجى إدخال رقم هاتف صحيح (من 7 إلى 15 رقمًا، ويمكن أن يبدأ بـ +).',
            'client_category.in' => 'يرجى اختيار فئة عميل صحيحة.',
            'agree.required' => 'يرجى الموافقة على سياسة الخصوصية أولاً.',
            'agree.accepted' => 'يرجى الموافقة على سياسة الخصوصية أولاً.',
            'sectors.*.in' => 'أحد القطاعات المختارة غير معروف.',
            'practices.*.in' => 'إحدى الممارسات المختارة غير معروفة.',
            'office.in' => 'المكتب المختار غير معروف.',
            'job.required' => 'يرجى اختيار المسمى الوظيفي أولاً (من الفلتر بالأعلى ثم عرض النتائج).',
            'job.in' => 'الوظيفة المختارة غير معروفة.',
            'cv.required' => 'يرجى رفع السيرة الذاتية.',
            'cv.file' => 'تعذر رفع الملف، حاول مرة أخرى.',
            'cv.mimes' => 'السيرة الذاتية يجب أن تكون بصيغة PDF أو WORD.',
            'cv.max' => 'حجم الملف أكبر من المسموح (15 ميجا).',
        ]);

        if ($isSubscription && empty($data['sectors']) && empty($data['practices'])) {
            throw ValidationException::withMessages([
                'sectors' => [$en
                    ? 'Please select at least one sector or practice.'
                    : 'يرجى اختيار قطاع أو ممارسة واحدة على الأقل.'],
            ]);
        }

        if (! empty($data['office'])) {
            $enIndex = array_search($data['office'], self::CAREER_OFFICES_EN, true);
            if ($enIndex !== false) {
                $data['office'] = self::CAREER_OFFICES[$enIndex];
            } elseif ($data['office'] === 'تشنغدو') {
                // Layout office list spelling; canonical stored value is تشغندو.
                $data['office'] = 'تشغندو';
            }
        }

        if (! empty($data['job'])) {
            $enIndex = array_search($data['job'], self::CAREER_JOBS_EN, true);
            if ($enIndex !== false) {
                $data['job'] = self::CAREER_JOBS[$enIndex];
            } else {
                $enIndex = array_search($data['job'], self::INTERNSHIP_JOBS_EN, true);
                if ($enIndex !== false) {
                    $data['job'] = self::INTERNSHIP_JOBS[$enIndex];
                }
            }
        }

        $data['client_category'] = SiteForms::normalizeClientCategory($data['client_category'] ?? null);

        $first = $data['first_name'] ?? ($data['f_name'] ?? ($data['firstName'] ?? ''));
        $last = $data['last_name'] ?? ($data['l_name'] ?? ($data['lastName'] ?? ''));
        $name = trim($first.' '.$last);
        $phone = $data['phone'] ?? '';
        $email = $data['email'] ?? null;

        $parts = [];
        foreach (['client_category' => 'فئة العميل', 'company' => 'الشركة', 'position' => 'المنصب',
                  'industry' => 'الصناعة / المجال',
                  'questionTitle' => 'عنوان الاستفسار', 'question' => 'الاستفسار', 'legalCase' => 'القضية',
                  'message' => 'الرسالة', 'lawerSpecialization' => 'التخصص', 'howDidYouHearAboutUs' => 'كيف سمع عنا',
                  'address' => $isCorporate ? 'عنوان الشركة' : 'منطقة السكن', 'city' => 'المدينة', 'country' => 'الدولة',
                  'office' => 'المكتب', 'job' => 'الوظيفة'] as $key => $label) {
            if (! empty($data[$key])) {
                $parts[] = $label.': '.$data[$key];
            }
        }
        if (! empty($data['sectors'])) {
            $parts[] = 'القطاعات: '.implode('، ', array_values(array_unique($data['sectors'])));
        }
        if (! empty($data['practices'])) {
            $parts[] = 'الممارسات: '.implode('، ', array_values(array_unique($data['practices'])));
        }
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $stored = $file->store('cvs', 'public');
            $parts[] = 'السيرة الذاتية: '.$stored.' ('.$file->getClientOriginalName().')';
        }

        if ($name === '' && $email === null && $phone === '') {
            return response()->json(['ok' => false, 'message' => $en ? 'Please enter your details.' : 'يرجى إدخال بياناتك.'], 422);
        }

        $service = $data['form'] ?? ($isCorporate ? 'أعمال الشركات' : 'نموذج الموقع');
        $id = DB::table('public_consultations')->insertGetId([
            'name' => $name !== '' ? $name : 'زائر الموقع',
            'phone' => $phone,
            'email' => $email,
            'service' => $service,
            'message' => implode("\n", $parts),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        SiteForms::notify('contact@tcmglaw.com', 'طلب جديد من موقع TCMG', array_merge([
            "طلب جديد #{$id} ({$service})",
            'الاسم: '.$name,
            'الهاتف: '.$phone,
            'البريد: '.($email ?? '-'),
        ], $parts), $email, $name ?: null);

        return response()->json(['ok' => true, 'id' => $id, 'message' => $en ? 'Your details have been received successfully, and the TCMG team will contact you.' : 'تم استلام بياناتك بنجاح، وسيتواصل معك فريق TCMG.']);
    }
}
