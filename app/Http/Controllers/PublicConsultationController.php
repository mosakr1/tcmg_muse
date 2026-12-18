<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class PublicConsultationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:190'],
            'service' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:5000'],
        ], [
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

        return redirect()->to(route('public.home') . '#contact')
            ->with('consultation_success', 'تم استلام طلبك بنجاح، وسيتواصل معك فريق TCMG.');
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
            'cv' => ['nullable', 'file', 'max:10240'],
        ], [
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'cv.file' => 'تعذر رفع الملف، حاول مرة أخرى.',
            'cv.max' => 'حجم الملف أكبر من المسموح (10 ميجا).',
        ]);

        $first = $data['first_name'] ?? ($data['f_name'] ?? '');
        $last = $data['last_name'] ?? ($data['l_name'] ?? '');
        $name = trim($first . ' ' . $last);
        $phone = $data['phone'] ?? '';
        $email = $data['email'] ?? null;

        $parts = [];
        foreach (['questionTitle' => 'عنوان الاستفسار', 'question' => 'الاستفسار', 'legalCase' => 'القضية',
                  'message' => 'الرسالة', 'lawerSpecialization' => 'التخصص', 'howDidYouHearAboutUs' => 'كيف سمع عنا',
                  'address' => 'منطقة السكن', 'city' => 'المدينة', 'country' => 'الدولة'] as $key => $label) {
            if (!empty($data[$key])) {
                $parts[] = $label . ': ' . $data[$key];
            }
        }
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $stored = $file->store('cvs', 'public');
            $parts[] = 'السيرة الذاتية: ' . $stored . ' (' . $file->getClientOriginalName() . ')';
        }

        if ($name === '' && $email === null && $phone === '') {
            return response()->json(['ok' => false, 'message' => 'يرجى إدخال بياناتك.'], 422);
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

        return response()->json(['ok' => true, 'id' => $id, 'message' => 'تم استلام بياناتك بنجاح، وسيتواصل معك فريق TCMG.']);
    }
}
