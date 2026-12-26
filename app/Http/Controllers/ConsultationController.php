<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Concerns\ManagesRecords;
use App\Services\DatabaseChartData;
use App\Support\BranchContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Support\SiteForms;
use App\Support\BookingCatalog;
use App\Support\BusinessClients;
use App\Support\SiteRequests;

class ConsultationController extends Controller
{
    use ManagesRecords;
    protected string $module = 'consultations';
    public function index(DatabaseChartData $charts)
    {
        $consultationsList = array_map(function ($row) {
            return ['id' => $row['id'], 'consultation' => $row['consultation'] ?? '', 'country' => $row['country'] ?? '',
                'client' => $row['client'] ?? '', 'department' => $row['department'] ?? '', 'date' => $row['date'] ?? '',
                'lawyer' => $row['lawyer'] ?? '', 'channel' => $row['channel'] ?? '', 'booking_id' => $row['booking_id'] ?? null, 'request_id' => $row['request_id'] ?? null];
        }, $this->records('consultations'));

        $chartData = $charts->consultationCharts();

        $showPublicConsultations = auth()->user()?->role === 'admin'
            && BranchContext::current() === BranchContext::ALL
            && Schema::hasTable('public_consultations');

        $publicConsultations = $showPublicConsultations
            ? DB::table('public_consultations')->orderByDesc('created_at')->get()
            : collect();

        $siteBookings = Schema::hasTable('bookings')
            ? DB::table('bookings')->orderByDesc('created_at')->get()
                ->filter(fn ($row) => SiteRequests::allowed('booking', $row))->values()
            : collect();
        $businessRegistrations = Schema::hasTable('business_registrations')
            ? DB::table('business_registrations')->orderByDesc('created_at')->get()
                ->filter(fn ($row) => SiteRequests::allowed('business', $row))->values()
            : collect();

        return view('consultations.index', [
            'siteBookings' => $siteBookings,
            'businessRegistrations' => $businessRegistrations,
            'consultationsList' => $consultationsList,
            'consultationsTotal' => count($consultationsList),
            'showPublicConsultations' => $showPublicConsultations,
            'publicConsultations' => $publicConsultations,
            'yearlyChart' => $chartData['yearly'],
            'channelBreakdown' => $chartData['breakdown'],
            'countries' => ['مصر', 'السعودية', 'الإمارات'],
            'consultationTypes' => ['استشارة مكتبية', 'استشارة هاتفية', 'استشارة شركات', 'استشارة عبر واتس آب'],
            'consultationSpecialties' => ['قانون مدني', 'قانون تجاري وشركات', 'قانون جنائي', 'قانون عمل', 'أحوال شخصية'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'consultation' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'client' => ['nullable', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:100'],
            'date' => ['nullable', 'string', 'max:50'],
            'lawyer' => ['nullable', 'string', 'max:255'],
            'channel' => ['required', 'in:مكتبية,هاتفية,شركات,عبر واتس آب'],
        ]);

        return $this->saveRecord($request, 'consultations', $validated);
    }

    public function destroy(Request $request, int $record)
    {
        $item = \App\Models\Record::where('module', 'consultations')->findOrFail($record);
        $bookingId = $item->data['booking_id'] ?? null;
        $requestId = $item->data['request_id'] ?? null;
        $item->delete();
        if ($requestId && Schema::hasTable('public_consultations') && Schema::hasColumn('public_consultations', 'status')) {
            DB::table('public_consultations')->where('id', $requestId)->update(['status' => 'reviewing', 'updated_at' => now()]);
        }
        // Deleting a booking-linked consultation sends BOTH booking fields
        // back (status pending_payment + payment pending) so both tables
        // stay in sync.
        if ($bookingId && Schema::hasTable('bookings')) {
            $bookingData = ['status' => 'pending_payment', 'updated_at' => now()];
            if (Schema::hasColumn('bookings', 'payment_status')) {
                $bookingData['payment_status'] = 'pending';
            }
            DB::table('bookings')->where('id', $bookingId)->update($bookingData);
        }
        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'message' => 'تم الحذف بنجاح',
                'booking_id' => $bookingId ? (int) $bookingId : null,
                'booking_status' => $bookingId ? 'pending_payment' : null,
                'payment_status' => $bookingId ? 'pending' : null,
                'request_id' => $requestId ? (int) $requestId : null,
                'request_status' => $requestId ? 'reviewing' : null]);
        }
        return back()->with('status', 'تم حذف السجل بنجاح.');
    }

    public function updateBookingStatus(Request $request, int $booking)
    {
        abort_unless(Schema::hasTable('bookings'), 404);
        $validated = $request->validate([
            'status' => ['required', 'in:pending_payment,confirmed,completed,cancelled'],
            'payment_status' => ['required', 'in:pending,confirmed,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $before = SiteRequests::authorizeRow('booking', 'bookings', $booking);
        // Auto-sync both fields (mirrors the live sync in the view):
        // confirming either one confirms the other, reverting either one
        // reverts the other. The booking appears in the consultations
        // table only once BOTH are confirmed; reverting either removes it.
        $status = $validated['status'];
        $paymentStatus = $validated['payment_status'];
        $statusChanged = $before && ($before->status ?? null) !== $status;
        $paymentChanged = $before && ($before->payment_status ?? 'pending') !== $paymentStatus;
        if ($statusChanged && !$paymentChanged) {
            $paymentStatus = in_array($status, ['confirmed', 'completed'], true) ? 'confirmed' : 'pending';
        } elseif ($paymentChanged && !$statusChanged) {
            if ($paymentStatus === 'confirmed') {
                if ($status !== 'completed') $status = 'confirmed';
            } else {
                $status = 'pending_payment';
            }
        }
        $validated['status'] = $status;
        $validated['payment_status'] = $paymentStatus;
        $data = ['status' => $status, 'updated_at' => now()];
        if (Schema::hasColumn('bookings', 'payment_status')) {
            $data['payment_status'] = $paymentStatus;
        }
        if (Schema::hasColumn('bookings', 'admin_notes')) {
            $data['admin_notes'] = $validated['admin_notes'] ?? null;
        }
        DB::table('bookings')->where('id', $booking)->update($data);
        if ($before && ($before->payment_status ?? null) !== 'confirmed' && $validated['payment_status'] === 'confirmed' && !empty($before->email)) {
            $en = ($before->locale ?? 'ar') === 'en';
            $reference = $before->reference ?? ('#'.$booking);
            $appointment = BookingCatalog::isOffice($before->service ?? null, $before->service_key ?? null) ? BookingCatalog::formatDate($before->consultation_at ?? null) : null;
            SiteForms::notify($before->email, $en ? 'Payment confirmed - TCMG' : 'تم تأكيد الدفع - TCMG', $en ? ['Your payment has been confirmed.', 'Booking reference: '.$reference, 'Client type: '.BookingCatalog::clientTypeLabel($before->client_type ?? null, 'en'), 'Service: '.BookingCatalog::serviceLabel($before->service ?? null, 'en', $before->service_key ?? null), ...($before->specialty ? ['Specialization: '.BookingCatalog::specialtyLabel($before->specialty, 'en')] : []), 'Lawyer: '.BookingCatalog::lawyerLabel($before->lawyer ?? null, 'en'), ...($appointment ? ['Appointment date: '.$appointment] : []), 'Total: EGP '.number_format($before->total ?? 0)] : ['تم تأكيد دفع حجزك بنجاح.', 'رقم الحجز: '.$reference, 'فئة العميل: '.BookingCatalog::clientTypeLabel($before->client_type ?? null, 'ar'), 'الخدمة: '.BookingCatalog::serviceLabel($before->service ?? null, 'ar', $before->service_key ?? null), ...($before->specialty ? ['التخصص: '.BookingCatalog::specialtyLabel($before->specialty, 'ar')] : []), 'المحامي: '.BookingCatalog::lawyerLabel($before->lawyer ?? null, 'ar'), ...($appointment ? ['تاريخ الموعد: '.$appointment] : []), 'الإجمالي: EGP '.number_format($before->total ?? 0)]);
        }
        // Confirmed or completed bookings with confirmed payment belong in
        // the consultations table; completing a booking keeps its row.
        if (in_array($validated['status'], ['confirmed', 'completed'], true) && $validated['payment_status'] === 'confirmed' && Schema::hasTable('records')) {
            $row = DB::table('bookings')->where('id', $booking)->first();
            $exists = \App\Models\Record::where('module', 'consultations')->get()->contains(fn ($r) => ($r->data['booking_id'] ?? null) == $booking);
            if ($row && !$exists) {
                \App\Models\Record::create(['module' => 'consultations', 'data' => [
                    'booking_id' => $booking,
                    'consultation' => $row->topic ?? BookingCatalog::specialtyLabel($row->specialty ?? null, 'ar') ?: 'استشارة',
                    'country' => SiteRequests::branchFor('booking', $row) ?? 'مصر',
                    'client' => $row->name ?? '',
                    'department' => BookingCatalog::specialtyLabel($row->specialty ?? null, 'ar'),
                    'date' => BookingCatalog::isOffice($row->service ?? null, $row->service_key ?? null) ? BookingCatalog::formatDate($row->consultation_at ?? $row->created_at ?? null) : BookingCatalog::formatDate($row->created_at ?? null),
                    'lawyer' => BookingCatalog::lawyerLabel($row->lawyer ?? null, 'ar'),
                    'channel' => BookingCatalog::isOffice($row->service ?? null, $row->service_key ?? null) ? 'مكتبية' : 'هاتفية',
                ]]);
            }
        } elseif (Schema::hasTable('records')) {
            // Only reverting to pending/cancelled, or payment pending/rejected,
            // removes the linked consultations row so both tables stay in
            // sync; re-confirming recreates it once via the dedup check above.
            \App\Models\Record::where('module', 'consultations')->get()
                ->filter(fn ($r) => ($r->data['booking_id'] ?? null) == $booking)
                ->each(fn ($r) => $r->delete());
        }

        if ($request->expectsJson()) {
            $record = Schema::hasTable('records')
                ? \App\Models\Record::where('module', 'consultations')->get()->first(fn ($r) => ($r->data['booking_id'] ?? null) == $booking)
                : null;
            return response()->json([
                'message' => 'تم تحديث حالة الحجز بنجاح.',
                'booking_id' => $booking,
                'status' => $status,
                'payment_status' => $paymentStatus,
                'consultation' => $record ? [
                    'id' => $record->id,
                    'consultation' => $record->data['consultation'] ?? '',
                    'country' => $record->data['country'] ?? '',
                    'client' => $record->data['client'] ?? '',
                    'department' => $record->data['department'] ?? '',
                    'channel' => $record->data['channel'] ?? '',
                    'date' => $record->data['date'] ?? '',
                    'lawyer' => $record->data['lawyer'] ?? '',
                    'booking_id' => $booking,
                    'delete_url' => route('consultations.destroy', $record->id),
                    'update_url' => route('consultations.update', $record->id),
                ] : null,
            ]);
        }
        return back()->with('success', 'تم تحديث حالة الحجز بنجاح.');
    }

    public function updateBusinessStatus(Request $request, int $registration)
    {
        abort_unless(Schema::hasTable('business_registrations'), 404);
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,in_progress,completed,cancelled'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $data = ['status' => $validated['status'], 'updated_at' => now()];
        if (Schema::hasColumn('business_registrations', 'admin_notes')) {
            $data['admin_notes'] = $validated['admin_notes'] ?? null;
        }
        $row = SiteRequests::authorizeRow('business', 'business_registrations', $registration);
        DB::table('business_registrations')->where('id', $registration)->update($data);
        $taskCreated = false;
        // The requester becomes a client once the team accepts and starts
        // handling the request (contacted / in progress / completed), not
        // when the request is first opened (new). Reverting to new removes
        // the Clients record created from this request; cancelled keeps it
        // because the client was already dealt with. Registration
        // deduplicates by email/phone.
        $clientCreated = false;
        $clientRemoved = false;
        if (in_array($validated['status'], ['contacted', 'in_progress', 'completed'], true)) {
            $clientCreated = BusinessClients::register($row);
        } elseif ($validated['status'] === 'new') {
            $clientRemoved = BusinessClients::removeForBusiness($registration);
        }
        if (Schema::hasTable('records')) {
            if (in_array($validated['status'], ['in_progress', 'completed'], true)) {
                $exists = \App\Models\Record::where('module', 'tasks')->get()->contains(fn ($r) => ($r->data['business_id'] ?? null) == $registration);
                if (!$exists) {
                    $country = SiteRequests::branchFor('business', $row) ?? 'مصر';
                    \App\Models\Record::create(['module' => 'tasks', 'data' => [
                        'business_id' => $registration,
                        'title' => 'تأسيس شركة: ' . ($row->company_name ?? $row->name ?? ''),
                        'country' => $country, 'category' => 'إجراءات إدارية',
                        'day' => substr((string) ($row->created_at ?? now()), 0, 10),
                        'status' => $validated['status'] === 'completed' ? 'مكتملة' : 'معلقة',
                        'client' => $row->company_name ?? $row->name ?? '',
                        'phone' => $row->phone ?? '', 'email' => $row->email ?? '',
                    ]]);
                    $taskCreated = true;
                }
            } else {
                \App\Models\Record::where('module', 'tasks')->get()
                    ->filter(fn ($r) => ($r->data['business_id'] ?? null) == $registration)
                    ->each(fn ($r) => $r->delete());
            }
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'تم تحديث حالة طلب تأسيس الشركة بنجاح.', 'status' => $validated['status'], 'task_created' => $taskCreated, 'client_created' => $clientCreated, 'client_removed' => $clientRemoved]);
        }
        return back()->with('success', 'تم تحديث حالة طلب تأسيس الشركة بنجاح.');
    }

    public function updateRequestStatus(Request $request, int $id)
    {
        abort_unless(Schema::hasTable('public_consultations'), 404);
        $validated = $request->validate(['status' => ['required', 'in:new,reviewing,contacted,in_progress,completed,cancelled']]);
        $row = SiteRequests::authorizeRow('request', 'public_consultations', $id);
        if (Schema::hasColumn('public_consultations', 'status')) {
            DB::table('public_consultations')->where('id', $id)->update(['status' => $validated['status'], 'updated_at' => now()]);
        }
        $record = null;
        if (Schema::hasTable('records')) {
            if (in_array($validated['status'], ['contacted', 'in_progress', 'completed'], true)) {
                $record = \App\Models\Record::where('module', 'consultations')->get()->first(fn ($r) => ($r->data['request_id'] ?? null) == $id);
                if (!$record) {
                    $fields = SiteRequests::parse($row->message ?? '');
                    $record = \App\Models\Record::create(['module' => 'consultations', 'data' => [
                        'request_id' => $id,
                        'consultation' => $fields['موضوع الاستشارة'] ?? $fields['الموضوع'] ?? $row->service ?? 'استشارة',
                        'country' => SiteRequests::branchFor('request', $row) ?? 'مصر',
                        'client' => $row->name ?? '',
                        'department' => $fields['التخصص'] ?? $row->service ?? '',
                        'date' => BookingCatalog::formatDate($row->created_at ?? null),
                        'lawyer' => $fields['المحامي'] ?? '',
                        'channel' => 'هاتفية',
                    ]]);
                }
            } else {
                \App\Models\Record::where('module', 'consultations')->get()
                    ->filter(fn ($r) => ($r->data['request_id'] ?? null) == $id)
                    ->each(fn ($r) => $r->delete());
            }
        }
        if ($request->expectsJson()) {
            return response()->json(['message' => 'تم تحديث حالة الطلب بنجاح.', 'status' => $validated['status'], 'request_id' => $id,
                'consultation' => $record ? [
                    'id' => $record->id, 'consultation' => $record->data['consultation'] ?? '',
                    'country' => $record->data['country'] ?? '', 'client' => $record->data['client'] ?? '',
                    'department' => $record->data['department'] ?? '', 'channel' => $record->data['channel'] ?? '',
                    'date' => $record->data['date'] ?? '', 'lawyer' => $record->data['lawyer'] ?? '',
                    'request_id' => $id,
                    'delete_url' => route('consultations.destroy', $record->id),
                    'update_url' => route('consultations.update', $record->id),
                ] : null]);
        }
        return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }

    public function convert(Request $request, string $type, int $id, string $target)
    {
        abort_unless(in_array($target, ['tasks', 'cases', 'meetings'], true), 404);
        $tables = ['booking' => 'bookings', 'business' => 'business_registrations', 'request' => 'public_consultations'];
        abort_unless(isset($tables[$type]) && Schema::hasTable($tables[$type]) && Schema::hasTable('records'), 404);
        $row = SiteRequests::authorizeRow($type, $tables[$type], $id);
        $exists = \App\Models\Record::where('module', $target)->get()->contains(fn ($r) => ($r->data['source_type'] ?? null) === $type && ($r->data['source_id'] ?? null) == $id);
        if ($exists) {
            return back()->with('success', 'تم تحويل هذا الطلب من قبل.');
        }
        $name = $row->company_name ?? $row->name ?? '';
        $title = trim(($row->topic ?? $row->service ?? $row->company_name ?? 'طلب من الموقع') . ($name ? ' - ' . $name : ''));
        $date = $row->consultation_at ?? $row->created_at ?? now()->toDateTimeString();
        $base = ['source_type' => $type, 'source_id' => $id, 'client' => $name, 'phone' => $row->phone ?? '', 'email' => $row->email ?? ''];
        $data = match ($target) {
            'tasks' => $base + ['title' => $title, 'country' => 'مصر', 'category' => 'تواصل مع عميل', 'day' => substr((string) $date, 0, 10), 'status' => 'معلقة'],
            'cases' => $base + ['title' => $title, 'category' => $row->specialty ?? $row->service ?? 'قانون تجاري وشركات', 'lawyer' => BookingCatalog::lawyerLabel($row->lawyer ?? null, 'ar'), 'price' => $row->total ?? '', 'first_session' => '', 'status' => 'جديدة', 'last_session' => '', 'next_session' => substr((string) $date, 0, 10), 'last_action' => 'تم التحويل من طلب موقع', 'judgment_status' => '', 'expenses' => '', 'tasks_label' => '', 'report_status' => ''],
            default => $base + ['title' => $title, 'country' => 'مصر', 'meeting_date' => substr((string) $date, 0, 16)],
        };
        \App\Models\Record::create(['module' => $target, 'data' => $data]);
        $labels = ['tasks' => 'مهمة', 'cases' => 'قضية', 'meetings' => 'اجتماع'];
        return back()->with('success', 'تم تحويل الطلب إلى ' . $labels[$target] . ' بنجاح.');
    }
}
