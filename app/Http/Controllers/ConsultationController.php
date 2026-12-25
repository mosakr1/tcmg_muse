<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Concerns\ManagesRecords;
use App\Services\DatabaseChartData;
use App\Support\BranchContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Support\SiteForms;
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
                'lawyer' => $row['lawyer'] ?? '', 'channel' => $row['channel'] ?? ''];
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

    public function updateBookingStatus(Request $request, int $booking)
    {
        abort_unless(Schema::hasTable('bookings'), 404);
        $validated = $request->validate([
            'status' => ['required', 'in:pending_payment,confirmed,completed,cancelled'],
            'payment_status' => ['required', 'in:pending,confirmed,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $data = ['status' => $validated['status'], 'updated_at' => now()];
        if (Schema::hasColumn('bookings', 'payment_status')) {
            $data['payment_status'] = $validated['payment_status'];
        }
        if (Schema::hasColumn('bookings', 'admin_notes')) {
            $data['admin_notes'] = $validated['admin_notes'] ?? null;
        }
        $before = SiteRequests::authorizeRow('booking', 'bookings', $booking);
        DB::table('bookings')->where('id', $booking)->update($data);
        if ($before && ($before->payment_status ?? null) !== 'confirmed' && $validated['payment_status'] === 'confirmed' && !empty($before->email)) {
            $en = ($before->locale ?? 'ar') === 'en';
            SiteForms::notify($before->email, $en ? 'Payment confirmed - TCMG' : 'تم تأكيد الدفع - TCMG', $en ? ['Your payment has been confirmed.', 'Booking: #'.$booking, 'Service: '.($before->service ?? ''), 'Total: '.($before->total ?? ''), 'Appointment: '.($before->consultation_at ?? '-')] : ['تم تأكيد دفع حجزك بنجاح.', 'رقم الحجز: #'.$booking, 'الخدمة: '.($before->service ?? ''), 'الإجمالي: '.($before->total ?? ''), 'الموعد: '.($before->consultation_at ?? '-')]);
        }
        if ($validated['status'] === 'confirmed' && $validated['payment_status'] === 'confirmed' && Schema::hasTable('records')) {
            $row = DB::table('bookings')->where('id', $booking)->first();
            $exists = \App\Models\Record::where('module', 'consultations')->get()->contains(fn ($r) => ($r->data['booking_id'] ?? null) == $booking);
            if ($row && !$exists) {
                \App\Models\Record::create(['module' => 'consultations', 'data' => [
                    'booking_id' => $booking,
                    'consultation' => $row->topic ?? $row->specialty ?? 'استشارة',
                    'country' => SiteRequests::branchFor('booking', $row) ?? 'مصر',
                    'client' => $row->name ?? '',
                    'department' => $row->specialty ?? '',
                    'date' => $row->consultation_at ?? $row->created_at ?? '',
                    'lawyer' => $row->lawyer ?? '',
                    'channel' => str_contains((string) ($row->service ?? ''), 'office') ? 'مكتبية' : 'هاتفية',
                ]]);
            }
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
        SiteRequests::authorizeRow('business', 'business_registrations', $registration);
        DB::table('business_registrations')->where('id', $registration)->update($data);

        return back()->with('success', 'تم تحديث حالة طلب تأسيس الشركة بنجاح.');
    }

    public function updateRequestStatus(Request $request, int $id)
    {
        abort_unless(Schema::hasTable('public_consultations'), 404);
        $validated = $request->validate(['status' => ['required', 'in:new,reviewing,contacted,in_progress,completed,cancelled']]);
        SiteRequests::authorizeRow('request', 'public_consultations', $id);
        if (Schema::hasColumn('public_consultations', 'status')) {
            DB::table('public_consultations')->where('id', $id)->update(['status' => $validated['status'], 'updated_at' => now()]);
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
            'cases' => $base + ['title' => $title, 'category' => $row->specialty ?? $row->service ?? 'قانون تجاري وشركات', 'lawyer' => $row->lawyer ?? '', 'price' => $row->total ?? '', 'first_session' => '', 'status' => 'جديدة', 'last_session' => '', 'next_session' => substr((string) $date, 0, 10), 'last_action' => 'تم التحويل من طلب موقع', 'judgment_status' => '', 'expenses' => '', 'tasks_label' => '', 'report_status' => ''],
            default => $base + ['title' => $title, 'country' => 'مصر', 'meeting_date' => substr((string) $date, 0, 16)],
        };
        \App\Models\Record::create(['module' => $target, 'data' => $data]);
        $labels = ['tasks' => 'مهمة', 'cases' => 'قضية', 'meetings' => 'اجتماع'];
        return back()->with('success', 'تم تحويل الطلب إلى ' . $labels[$target] . ' بنجاح.');
    }
}
