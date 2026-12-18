<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /** خدمات الاستشارة وأسعارها (نفس أسعار صفحة الاستشارات) */
    public const SERVICES = [
        'phone' => ['label' => 'استشارة هاتفية', 'price' => 499],
        'online' => ['label' => 'حجز اجتماع اونلاين', 'price' => 999],
        'office' => ['label' => 'استشارة مكتبية', 'price' => 1999],
        'corporate' => ['label' => 'تأسيس شركات', 'price' => 1999],
    ];

    public const SPECIALTIES = [
        ['key' => 'civil', 'title' => 'مدني', 'desc' => 'القضايا المدنية'],
        ['key' => 'criminal', 'title' => 'جنائي', 'desc' => 'قضايا الجنايات'],
        ['key' => 'state', 'title' => 'مجلس الدولة', 'desc' => 'قضايا مجلس الدولة'],
        ['key' => 'foreign-marriage', 'title' => 'زواج الأجانب', 'desc' => 'إجراءات زواج الأجانب'],
        ['key' => 'family', 'title' => 'أسرة', 'desc' => 'قضايا أحوال شخصية'],
        ['key' => 'cyber', 'title' => 'جرائم إلكترونية', 'desc' => 'قضايا جرائم الإنترنت'],
        ['key' => 'labour', 'title' => 'عمال', 'desc' => 'قضايا عمال'],
        ['key' => 'other', 'title' => 'تخصصات أخري', 'desc' => 'تخصص أخر'],
    ];

    public const LAWYER = [
        'name' => 'هشام محمود',
        'bio' => 'محامي بالاستئناف العالي ومجلس الدولة، مرخص من وزارة العدل لديه خبرة في القانون المدني والجنائي والأموال العامة وقانون الأحوال الشخصية وقضايا العمال في مصر والترافع أمام المحاكم المصرية بخبرة تتجاوز الـ ١٢ سنة',
        'image' => 'assets/images/payment/hesham.png',
    ];

    public function index(Request $request)
    {
        $step = (int) $request->query('step', 1);
        $step = max(1, min(5, $step));
        $service = $request->query('service', 'online');
        $service = isset(self::SERVICES[$service]) ? $service : 'online';

        $price = self::SERVICES[$service]['price'];
        $vat = (int) round($price * 0.10);

        return view('public.payment', [
            'step' => $step,
            'service' => $service,
            'serviceLabel' => self::SERVICES[$service]['label'],
            'price' => $price,
            'subtotal' => $price,
            'vat' => $vat,
            'total' => $price + $vat,
            'specialties' => self::SPECIALTIES,
            'lawyer' => self::LAWYER,
        ]);
    }

    public function checkout(Request $request)
    {
        $service = $request->query('service', 'online');
        $service = isset(self::SERVICES[$service]) ? $service : 'online';
        $price = self::SERVICES[$service]['price'];
        $vat = (int) round($price * 0.10);

        return view('public.checkout', [
            'service' => $service,
            'total' => round($price * 1.10, 2),
            'applePayTimeout' => (int) env('APPLE_PAY_CODE_TIMEOUT', 300),
        ]);
    }

    public function confirm(Request $request)
    {
        $data = $request->validate([
            'email' => ['nullable', 'email', 'max:190'],
            'name' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'client_type' => ['nullable', 'string', 'max:40'],
            'specialty' => ['nullable', 'string', 'max:120'],
            'topic' => ['nullable', 'string', 'max:5000'],
            'service' => ['nullable', 'string', 'max:40'],
            'payment_method' => ['nullable', 'string', 'max:40'],
            'newsletter' => ['nullable'],
            'receipt' => ['nullable', 'file', 'max:10240'],
        ], [
            'name.required' => 'يرجى إدخال الاسم بالكامل.',
            'phone.required' => 'يرجى إدخال رقم الهاتف.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
        ]);

        $service = $data['service'] ?? 'online';
        $price = self::SERVICES[$service]['price'] ?? 999;
        $vat = (int) round($price * 0.10);

        $receipt = null;
        if ($request->hasFile('receipt')) {
            $receipt = $request->file('receipt')->store('receipts', 'public');
        }

        $id = DB::table('bookings')->insertGetId([
            'email' => $data['email'] ?? null,
            'name' => $data['name'] ?? '',
            'phone' => $data['phone'] ?? '',
            'client_type' => $data['client_type'] ?? null,
            'specialty' => $data['specialty'] ?? null,
            'lawyer' => self::LAWYER['name'],
            'topic' => $data['topic'] ?? null,
            'service' => self::SERVICES[$service]['label'] ?? null,
            'price' => $price,
            'subtotal' => $price,
            'vat' => $vat,
            'total' => $price + $vat,
            'newsletter' => $request->boolean('newsletter'),
            'payment_method' => $data['payment_method'] ?? null,
            'receipt' => $receipt,
            'status' => ($data['payment_method'] ?? null) ? 'pending_payment' : 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'id' => $id,
            'message' => 'تم حفظ حجزك بنجاح. سيتم التواصل معك خلال ساعة من الحجز في مواعيد العمل الرسمية.',
        ]);
    }
}
