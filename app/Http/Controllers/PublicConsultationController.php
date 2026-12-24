<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use Throwable;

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
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:190'],
            'service' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:5000'],
        ], app()->getLocale() === 'en' ? [
            'name.required' => 'Please enter your full name.',
            'phone.required' => 'Please enter your phone number.',
            'email.email' => 'Please enter a valid email address.',
        ] : [
            'name.required' => 'يرجى إدخال الاسم بالكامل.',
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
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

        try {
            Mail::raw(
                "طلب استشارة جديد #{$id}\nالاسم: {$data['name']}\nالهاتف: {$data['phone']}\nالبريد: " . ($data['email'] ?? '-') . "\nالخدمة: " . ($data['service'] ?? '-') . "\nالتفاصيل: " . ($data['message'] ?? '-'),
                function ($mail) use ($data) {
                    $mail->to('contact@tcmglaw.com')->subject('طلب استشارة جديد من موقع TCMG');
                    if (!empty($data['email']))
                        $mail->replyTo($data['email'], $data['name']);
                }
            );
        } catch (Throwable $e) {
            report($e); // Keep the inquiry in the database even if SMTP is not configured.
        }

        return redirect()->to(route((app()->getLocale() === 'en' ? 'en.' : '') . 'public.home') . '#contact')
            ->with('consultation_success', app()->getLocale() === 'en' ? 'Your request has been received successfully, and the TCMG team will contact you.' : 'تم استلام طلبك بنجاح، وسيتواصل معك فريق TCMG.');
    }

    /** Lead coming from the establishing-companies simulator (step 5). */
    public function simulatorLead(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:190'],
            'nationality' => ['nullable', 'string', 'max:120'],
            'summary' => ['nullable', 'string', 'max:5000'],
        ]);

        $message = trim(($data['summary'] ?? '') . "\nالجنسية: " . ($data['nationality'] ?? '-'));

        $id = DB::table('public_consultations')->insertGetId([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'service' => 'محاكي تأسيس الشركات',
            'message' => $message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['ok' => true, 'id' => $id]);
    }

    /** Generic handler for the public site forms (contact, ask-a-lawyer, careers, internship, subscription, POA). */
    public function siteForm(Request $request)
    {
        $data = $request->validate([
            'form' => ['nullable', 'string', 'max:120'],
            'first_name' => ['nullable', 'string', 'max:120'],
            'last_name' => ['nullable', 'string', 'max:120'],
            'f_name' => ['nullable', 'string', 'max:120'],
            'l_name' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'lawerSpecialization' => ['nullable', 'string', 'max:160'],
            'legalCase' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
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
        ], app()->getLocale() === 'en' ? [
            'email.email' => 'Please enter a valid email address.',
            'sectors.*.in' => 'One of the selected sectors is not recognised.',
            'practices.*.in' => 'One of the selected practices is not recognised.',
            'office.in' => 'The selected office is not recognised.',
            'job.in' => 'The selected job is not recognised.',
            'cv.file' => 'The file could not be uploaded, please try again.',
            'cv.mimes' => 'The CV must be a PDF or WORD file.',
            'cv.max' => 'The file is larger than the allowed size (15 MB).',
        ] : [
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'sectors.*.in' => 'أحد القطاعات المختارة غير معروف.',
            'practices.*.in' => 'إحدى الممارسات المختارة غير معروفة.',
            'office.in' => 'المكتب المختار غير معروف.',
            'job.in' => 'الوظيفة المختارة غير معروفة.',
            'cv.file' => 'تعذر رفع الملف، حاول مرة أخرى.',
            'cv.mimes' => 'السيرة الذاتية يجب أن تكون بصيغة PDF أو WORD.',
            'cv.max' => 'حجم الملف أكبر من المسموح (15 ميجا).',
        ]);

        if (!empty($data['office'])) {
            $enIndex = array_search($data['office'], self::CAREER_OFFICES_EN, true);
            if ($enIndex !== false) {
                $data['office'] = self::CAREER_OFFICES[$enIndex];
            } elseif ($data['office'] === 'تشنغدو') {
                // Layout office list spelling; canonical stored value is تشغندو.
                $data['office'] = 'تشغندو';
            }
        }

        if (!empty($data['job'])) {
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

        $first = $data['first_name'] ?? ($data['f_name'] ?? '');
        $last = $data['last_name'] ?? ($data['l_name'] ?? '');
        $name = trim($first . ' ' . $last);
        $phone = $data['phone'] ?? '';
        $email = $data['email'] ?? null;

        $parts = [];
        foreach (['questionTitle' => 'عنوان الاستفسار', 'question' => 'الاستفسار', 'legalCase' => 'القضية',
                  'message' => 'الرسالة', 'lawerSpecialization' => 'التخصص', 'howDidYouHearAboutUs' => 'كيف سمع عنا',
                  'address' => 'منطقة السكن', 'city' => 'المدينة', 'country' => 'الدولة',
                  'office' => 'المكتب', 'job' => 'الوظيفة'] as $key => $label) {
            if (!empty($data[$key])) {
                $parts[] = $label . ': ' . $data[$key];
            }
        }
        if (!empty($data['sectors'])) {
            $parts[] = 'القطاعات: ' . implode('، ', array_values(array_unique($data['sectors'])));
        }
        if (!empty($data['practices'])) {
            $parts[] = 'الممارسات: ' . implode('، ', array_values(array_unique($data['practices'])));
        }
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $stored = $file->store('cvs', 'public');
            $parts[] = 'السيرة الذاتية: ' . $stored . ' (' . $file->getClientOriginalName() . ')';
        }

        if ($name === '' && $email === null && $phone === '') {
            return response()->json(['ok' => false, 'message' => app()->getLocale() === 'en' ? 'Please enter your details.' : 'يرجى إدخال بياناتك.'], 422);
        }

        $id = DB::table('public_consultations')->insertGetId([
            'name' => $name !== '' ? $name : 'زائر الموقع',
            'phone' => $phone,
            'email' => $email,
            'service' => $data['form'] ?? 'نموذج الموقع',
            'message' => implode("\n", $parts),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        try {
            Mail::raw(
                "طلب جديد #{$id} (" . ($data['form'] ?? 'نموذج الموقع') . ")\nالاسم: {$name}\nالهاتف: {$phone}\nالبريد: " . ($email ?? '-') . "\n" . implode("\n", $parts),
                function ($mail) use ($email, $name) {
                    $mail->to('contact@tcmglaw.com')->subject('طلب جديد من موقع TCMG');
                    if (!empty($email)) {
                        $mail->replyTo($email, $name ?: 'زائر');
                    }
                }
            );
        } catch (Throwable $e) {
            report($e);
        }

        return response()->json(['ok' => true, 'id' => $id, 'message' => app()->getLocale() === 'en' ? 'Your details have been received successfully, and the TCMG team will contact you.' : 'تم استلام بياناتك بنجاح، وسيتواصل معك فريق TCMG.']);
    }
}
