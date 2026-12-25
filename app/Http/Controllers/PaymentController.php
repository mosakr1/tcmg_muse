<?php

namespace App\Http\Controllers;

use App\Support\BookingCatalog;
use App\Support\BranchContext;
use App\Support\SiteForms;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /** Kept for backwards compatibility with any existing references. */
    public const SERVICES = BookingCatalog::SERVICES;
    public const SPECIALTIES = BookingCatalog::SPECIALTIES;

    public function index(Request $request): View|RedirectResponse
    {
        $flow = $this->flow($request, true);
        $service = BookingCatalog::service($flow['service']);
        $maxStep = $this->maxStep($request, $flow);
        $requestedStep = (int) $request->query('step', $maxStep);
        $step = max(1, min($requestedStep, $maxStep));

        if ($request->has('service') && $requestedStep <= 1) {
            $step = $this->registrationComplete($request, $flow) ? 2 : 1;
        }

        $flow['current_step'] = $step;
        $this->saveFlow($request, $flow);

        return view('public.payment', [
            'step' => $step,
            'maxStep' => $maxStep,
            'service' => $flow['service'],
            'serviceData' => $service,
            'serviceLabel' => __('booking.services.'.$flow['service']),
            'clientType' => $service['client_type'],
            'steps' => array_values(__('booking.steps_'.($service['client_type'] === 'company' ? 'company' : 'individual'))),
            'titles' => __('booking.titles_'.($service['client_type'] === 'company' ? 'company' : 'individual')),
            'specialties' => array_map(fn ($s) => $s + [
                'title_label' => __('booking.specialty_titles.'.$s['key']),
                'desc_label' => __('booking.specialty_descs.'.$s['key']),
            ], BookingCatalog::SPECIALTIES),
            'companyCategories' => BookingCatalog::COMPANY_CATEGORIES,
            'lawyer' => BookingCatalog::lawyer($flow['service']) + [
                'name_label' => __('booking.lawyer_name'),
                'bio_label' => __('booking.lawyer_bio'),
            ],
            'flow' => $flow,
            'user' => $request->user(),
            'showNotice' => ! $request->session()->get('booking_notice_seen', false),
            ...BookingCatalog::totals($flow['service']),
        ]);
    }

    public function noticeSeen(Request $request): JsonResponse
    {
        $request->session()->put('booking_notice_seen', true);

        return response()->json(['ok' => true]);
    }

    public function guest(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
        ], [
            'email.required' => __('booking.msg_required'),
            'email.email' => __('booking.msg_email_valid'),
        ]);

        $flow = $this->flow($request);
        $flow['guest_email'] = mb_strtolower(trim($data['email']));
        $flow['registration_complete'] = true;
        $flow['current_step'] = 2;
        $this->saveFlow($request, $flow);

        return response()->json(['ok' => true, 'next_step' => 2, 'email' => $flow['guest_email']]);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => __('booking.msg_fill_all'),
            'password.required' => __('booking.msg_fill_all'),
            'email.email' => __('booking.msg_email_valid'),
        ]);

        $flow = $this->flow($request);

        if (! Auth::attempt([
            'email' => mb_strtolower(trim($data['email'] ?? $flow['guest_email'] ?? $request->user()?->email ?? '')),
            'password' => $data['password'],
            'is_active' => true,
        ], $request->boolean('remember'))) {
            return response()->json([
                'ok' => false,
                'message' => __('booking.msg_credentials_invalid'),
                'errors' => ['email' => [__('booking.msg_credentials_invalid')]],
            ], 422);
        }

        $request->session()->regenerate();
        $flow['guest_email'] = null;
        $flow['registration_complete'] = true;
        $flow['current_step'] = 2;
        $this->saveFlow($request, $flow);

        return response()->json([
            'ok' => true,
            'next_step' => 2,
            'user' => [
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'phone' => $request->user()->phone,
            ],
        ]);
    }

    public function specialty(Request $request): JsonResponse
    {
        $flow = $this->flow($request);
        if (! $this->registrationComplete($request, $flow)) {
            return $this->stepError(1);
        }
        if (BookingCatalog::service($flow['service'])['client_type'] !== 'individual') {
            return response()->json(['ok' => false, 'message' => __('booking.msg_step_unavailable')], 422);
        }

        $data = $request->validate([
            'specialty' => ['required', Rule::in(array_column(BookingCatalog::SPECIALTIES, 'title'))],
        ], [
            'specialty.required' => __('booking.msg_specialty_required'),
            'specialty.in' => __('booking.msg_specialty_invalid'),
        ]);

        $flow['specialty'] = $data['specialty'];
        $flow['current_step'] = 3;
        $this->saveFlow($request, $flow);

        return response()->json(['ok' => true, 'next_step' => 3, 'specialty' => $data['specialty']]);
    }

    public function lawyer(Request $request): JsonResponse
    {
        $flow = $this->flow($request);
        if (! $this->registrationComplete($request, $flow)) {
            return $this->stepError(1);
        }

        $isCompany = BookingCatalog::service($flow['service'])['client_type'] === 'company';
        if (! $isCompany && empty($flow['specialty'])) {
            return $this->stepError(2);
        }

        $data = $request->validate([
            'lawyer' => ['nullable', Rule::in([BookingCatalog::lawyer($flow['service'])['name']])],
        ]);

        $flow['lawyer'] = $data['lawyer'] ?? BookingCatalog::lawyer($flow['service'])['name'];
        $next = $isCompany ? 3 : 4;
        $flow['current_step'] = $next;
        $this->saveFlow($request, $flow);

        return response()->json(['ok' => true, 'next_step' => $next, 'lawyer' => $flow['lawyer']]);
    }

    public function information(Request $request): JsonResponse
    {
        $flow = $this->flow($request);
        if (! $this->registrationComplete($request, $flow)) {
            return $this->stepError(1);
        }

        $isCompany = BookingCatalog::service($flow['service'])['client_type'] === 'company';
        if (empty($flow['lawyer'])) {
            return $this->stepError($isCompany ? 2 : 3);
        }

        $rules = [
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40', 'regex:'.SiteForms::PHONE_REGEX],
            'topic' => ['required', 'string', 'min:5', 'max:5000'],
        ];
        $messages = [
            'name.required' => __('booking.msg_name_required'),
            'phone.required' => __('booking.msg_phone_required'),
            'phone.regex' => __('booking.msg_phone_invalid'),
            'email.required' => __('booking.msg_email_required'),
            'email.email' => __('booking.msg_email_valid'),
            'topic.required' => __('booking.msg_topic_required'),
            'topic.min' => __('booking.msg_topic_min'),
        ];

            $rules['client_category'] = ['required', Rule::in(SiteForms::clientCategoryInputs())];
            $rules['newsletter'] = ['nullable', 'boolean'];
            $messages['client_category.required'] = __('booking.msg_category_required');
            $messages['client_category.in'] = __('booking.msg_category_required');

        if ($flow['service'] === 'office') {
            $rules['consultation_at'] = ['required', 'date', 'after:now'];
            $messages['consultation_at.required'] = __('booking.msg_consultation_time_required');
            $messages['consultation_at.date'] = __('booking.msg_consultation_time_required');
            $messages['consultation_at.after'] = __('booking.msg_consultation_future');
        }
        $data = $request->validate($rules, $messages);
        $flow['information'] = [
            'name' => trim($data['name']),
            'phone' => trim($data['phone']),
            'email' => mb_strtolower(trim($data['email'] ?? $flow['guest_email'] ?? $request->user()?->email ?? '')),
            'topic' => trim($data['topic']),
            'company_name' => null,
            'company_category' => null,
            'client_category' => SiteForms::normalizeClientCategory($data['client_category']),
            'newsletter' => $request->boolean('newsletter'),
            'consultation_at' => $data['consultation_at'] ?? null,
            'whatsapp_notifications' => false,
        ];
        $flow['booking_id'] = null;
        $next = $isCompany ? 4 : 5;
        $flow['current_step'] = $next;
        $this->saveFlow($request, $flow);

        return response()->json(['ok' => true, 'next_step' => $next]);
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $flow = $this->flow($request);
        $maxStep = $this->maxStep($request, $flow);
        $finalStep = count(BookingCatalog::service($flow['service'])['steps']);

        if ($maxStep < $finalStep || empty($flow['information'])) {
            return redirect()->route(($request->segment(1) === 'en' ? 'en.' : '').'public.payment', [
                'service' => $flow['service'],
                'client_type' => BookingCatalog::service($flow['service'])['client_type'],
                'step' => $maxStep,
            ]);
        }

        return view('public.checkout', [
            'service' => $flow['service'],
            'serviceLabel' => __('booking.services.'.$flow['service']),
            'total' => BookingCatalog::totals($flow['service'])['total'],
            'applePayTimeout' => (int) env('APPLE_PAY_CODE_TIMEOUT', 300),
        ]);
    }

    public function confirm(Request $request): JsonResponse
    {
        $flow = $this->flow($request);
        $service = BookingCatalog::service($flow['service']);
        $finalStep = count($service['steps']);

        if (! $this->registrationComplete($request, $flow) || empty($flow['information']) || $this->maxStep($request, $flow) < $finalStep) {
            return response()->json([
                'ok' => false,
                'message' => __('booking.msg_complete_steps_first'),
                'next_step' => $this->maxStep($request, $flow),
            ], 422);
        }

        $data = $request->validate([
            'payment_method' => ['required', Rule::in(['card', 'wallet', 'apple_pay', 'instapay'])],
            'idempotency_key' => ['nullable', 'string', 'max:64'],
            'terms' => ['accepted'],
            'receipt' => [
                Rule::requiredIf(fn () => $request->input('payment_method') === 'instapay'),
                'nullable', 'image', 'max:10240',
            ],
        ], [
            'payment_method.required' => __('booking.msg_payment_method_required'),
            'payment_method.in' => __('booking.msg_payment_method_invalid'),
            'terms.accepted' => __('booking.msg_terms_required'),
            'receipt.required' => __('booking.msg_receipt_required'),
            'receipt.image' => __('booking.msg_receipt_image_invalid'),
        ]);

        // Duplicate-confirm guard: same session flow (or same idempotency key)
        // returns the already-created booking instead of inserting another.
        $idempotencyKey = $data['idempotency_key'] ?? null;
        $seenKeys = $request->session()->get('booking_idempotency', []);
        $existingId = ($idempotencyKey && isset($seenKeys[$idempotencyKey]))
            ? $seenKeys[$idempotencyKey]
            : ($flow['booking_id'] ?? null);
        if ($existingId && DB::table('bookings')->where('id', $existingId)->exists()) {
            return response()->json([
                'ok' => true,
                'id' => (int) $existingId,
                'duplicate' => true,
                'message' => __('booking.msg_booking_success'),
            ]);
        }

        $info = $flow['information'];
        $totals = BookingCatalog::totals($flow['service']);
        $receipt = $request->hasFile('receipt')
            ? $request->file('receipt')->store('receipts', 'local')
            : null;

        $booking = [
            'email' => $info['email'],
            'name' => $info['name'],
            'phone' => $info['phone'],
            'client_type' => $info['client_category'] ?? $service['client_label'],
            'specialty' => $flow['specialty'] ?? null,
            'lawyer' => $flow['lawyer'] ?? BookingCatalog::lawyer($flow['service'])['name'],
            'topic' => $info['topic'],
            'service' => $service['label'],
            'price' => $totals['price'],
            'subtotal' => $totals['subtotal'],
            'vat' => $totals['vat'],
            'total' => $totals['total'],
            'newsletter' => $info['newsletter'] ?? false,
            'payment_method' => $data['payment_method'],
            'receipt' => $receipt,
            'status' => 'pending_payment',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $columns = DB::getSchemaBuilder()->getColumnListing('bookings');
        foreach ([
            'user_id' => $request->user()?->id,
            'service_key' => $flow['service'],
            'duration' => $service['duration'],
            'company_name' => $info['company_name'] ?? null,
            'company_category' => $info['company_category'] ?? null,
            'whatsapp_notifications' => $info['whatsapp_notifications'] ?? false,
            'locale' => app()->getLocale(),
            'branch_country' => self::bookingBranch($request, $info['phone'] ?? ''),
            'consultation_at' => ! empty($info['consultation_at'])
                ? date('Y-m-d H:i:s', strtotime($info['consultation_at']))
                : null,
        ] as $column => $value) {
            if (in_array($column, $columns, true)) {
                $booking[$column] = $value;
            }
        }

        $id = DB::table('bookings')->insertGetId($booking);
        if ($idempotencyKey) {
            $seenKeys[$idempotencyKey] = $id;
            $request->session()->put('booking_idempotency', $seenKeys);
        }
        $lines = [
            "حجز جديد #{$id}",
            'الخدمة: '.$booking['service'],
            'الاسم: '.$booking['name'],
            'الهاتف: '.$booking['phone'],
            'البريد: '.$booking['email'],
            'فئة العميل: '.$booking['client_type'],
            'التخصص: '.($booking['specialty'] ?? '-'),
            'المحامي: '.$booking['lawyer'],
            'الموضوع: '.$booking['topic'],
            'موعد الاستشارة: '.($info['consultation_at'] ?? '-'),
            'طريقة الدفع: '.$booking['payment_method'],
            'الإجمالي: '.$booking['total'],
            'الحالة: '.$booking['status'],
        ];
        SiteForms::notify('contact@tcmglaw.com', 'حجز استشارة جديد - TCMG', $lines, $booking['email'] ?: null, $booking['name']);
        if (! empty($booking['email'])) {
            $clientLines = app()->getLocale() === 'en'
                ? ['Your booking has been received.', 'Booking: #'.$id, 'Service: '.$booking['service'], 'Lawyer: '.$booking['lawyer'], 'Appointment: '.($info['consultation_at'] ?? '-'), 'Total: '.$booking['total']]
                : ['تم استلام حجزك بنجاح.', 'رقم الحجز: #'.$id, 'الخدمة: '.$booking['service'], 'المحامي: '.$booking['lawyer'], 'الموعد: '.($info['consultation_at'] ?? '-'), 'الإجمالي: '.$booking['total']];
            SiteForms::notify($booking['email'], __('booking.msg_booking_success'), $clientLines);
        }
        $flow['booking_id'] = $id;
        $flow['current_step'] = $finalStep;
        $this->saveFlow($request, $flow);

        return response()->json([
            'ok' => true,
            'id' => $id,
            'message' => __('booking.msg_booking_success'),
        ]);
    }

    private function flow(Request $request, bool $allowQuerySelection = false): array
    {
        $flow = $request->session()->get('booking_flow', []);
        $requestedService = $allowQuerySelection && $request->has('service')
            ? BookingCatalog::normalizeService((string) $request->query('service'))
            : null;

        if ($requestedService !== null && ($flow['service'] ?? null) !== $requestedService) {
            $flow = [
                'service' => $requestedService,
                'guest_email' => $flow['guest_email'] ?? null,
                'registration_complete' => (bool) ($flow['registration_complete'] ?? false),
            ];
        }

        $flow['service'] = BookingCatalog::normalizeService($flow['service'] ?? 'online');
        $flow += [
            'guest_email' => null,
            'registration_complete' => false,
            'specialty' => null,
            'lawyer' => null,
            'information' => null,
            'current_step' => 1,
            'booking_id' => null,
        ];

        if ($request->user()) {
            $flow['registration_complete'] = true;
            $flow['guest_email'] = null;
        }

        $this->saveFlow($request, $flow);

        return $flow;
    }

    private function saveFlow(Request $request, array $flow): void
    {
        $request->session()->put('booking_flow', $flow);
    }

    private function registrationComplete(Request $request, array $flow): bool
    {
        return (bool) $request->user()
            || ! empty($flow['registration_complete'])
            || ! empty($flow['guest_email']);
    }

    private function maxStep(Request $request, array $flow): int
    {
        if (! $this->registrationComplete($request, $flow)) {
            return 1;
        }

        $isCompany = BookingCatalog::service($flow['service'])['client_type'] === 'company';
        if ($isCompany) {
            if (empty($flow['lawyer'])) {
                return 2;
            }

            return empty($flow['information']) ? 3 : 4;
        }

        if (empty($flow['specialty'])) {
            return 2;
        }
        if (empty($flow['lawyer'])) {
            return 3;
        }

        return empty($flow['information']) ? 4 : 5;
    }

    private function stepError(int $step): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'message' => __('booking.msg_current_step_first'),
            'next_step' => $step,
        ], 422);
    }

    /** Branch that owns a new booking: registered client's country, else phone country code, else Egypt. */
    private static function bookingBranch(Request $request, string $phone): string
    {
        $userCountry = $request->user()?->country;
        if (in_array($userCountry, BranchContext::COUNTRIES, true)) return $userCountry;
        $digits = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($digits, '966')) return 'السعودية';
        if (str_starts_with($digits, '971')) return 'الإمارات';
        return 'مصر';
    }
}
