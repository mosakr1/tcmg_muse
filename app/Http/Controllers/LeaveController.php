<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\Record;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeaveController extends Controller
{
    use ManagesRecords;

    protected string $module = 'leaves';

    public function index(): View
    {
        $leavesList = $this->records('leaves');
        $leavesList = array_map(fn ($row) => [
            'id' => $row['id'], 'employee' => $row['name'] ?? '', 'country' => $row['country'] ?? '',
            'role' => $row['role'] ?? '', 'status' => $row['status'] ?? '', 'leave' => $row['leave'] ?? $row['leave_type'] ?? '',
        ], $leavesList);

        return view('leaves.index', [
            'leavesList' => $leavesList, 'leavesTotal' => count($leavesList),
            'countries' => ['مصر', 'السعودية', 'الإمارات'],
            'roles' => ['محامي', 'مستشار قانوني', 'موظف إداري', 'محاسب', 'سكرتارية'],
            'leaveStatusOptions' => ['مقبولة', 'قيد المراجعة', 'مرفوضة'],
            'leaveTypeOptions' => ['إجازة سنوية', 'إجازة عارضة', 'إجازة مرضية', 'إجازة بدون راتب'],
        ]);
    }

    public function myRequests(Request $request): View
    {
        $requests = Record::where('module', 'leaves')->where('created_by', $request->user()->id)
            ->latest()->get()->map(fn (Record $record) => ['id' => $record->id] + ($record->data ?? []));
        return view('leaves.mine', ['requests' => $requests]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'إضافة سجلات الإجازات متاحة لمدير النظام فقط.');
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'], 'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'role' => ['required', 'string', 'max:100'], 'status' => ['required', 'in:مقبولة,قيد المراجعة,مرفوضة'],
            'leave' => ['required', 'string', 'max:100'], 'leave_type' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'string', 'max:50'], 'duration_days' => ['nullable', 'string', 'max:100'], 'report' => ['nullable', 'string'],
        ]);
        return $this->saveRecord($request, 'leaves', $validated);
    }

    public function requestLeave(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'leave_type' => ['required', 'string', 'in:إجازة سنوية,إجازة عارضة,إجازة مرضية,إجازة بدون راتب'],
            'start_date' => ['required', 'date'], 'duration_days' => ['required', 'integer', 'min:1', 'max:365'],
            'request_note' => ['nullable', 'string', 'max:5000'],
        ]);
        $user = $request->user();
        $validated += [
            'name' => $user->name, 'country' => $user->country ?? 'مصر', 'role' => $user->role,
            'status' => 'قيد المراجعة', 'leave' => $validated['leave_type'],
        ];
        $record = Record::create(['module' => 'leaves', 'data' => $validated, 'created_by' => $user->id]);
        $message = 'تم إرسال طلب الإجازة بنجاح، ويمكنك متابعة حالته من طلباتي.';
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $record->id, 'message' => $message]);
        }
        return redirect()->route('leaves.mine')->with('status', $message);
    }

    public function decide(Request $request, int $record): RedirectResponse|JsonResponse
    {
        $data = $request->validate(['status' => ['required', 'in:مقبولة,مرفوضة'], 'decision_note' => ['nullable', 'string', 'max:2000']]);
        $item = Record::where('module', 'leaves')->findOrFail($record);
        $payload = $item->data ?? [];
        abort_unless(($payload['status'] ?? '') === 'قيد المراجعة', 422, 'هذا الطلب تمت مراجعته بالفعل.');
        $payload['status'] = $data['status'];
        $payload['decision_note'] = $data['decision_note'] ?? null;
        $payload['decided_by'] = $request->user()->id;
        $item->update(['data' => $payload]);
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $item->id, 'message' => 'تم تحديث حالة طلب الإجازة.']);
        }
        return back()->with('status', 'تم تحديث حالة طلب الإجازة.');
    }

    public function update(Request $request, int $record): RedirectResponse|JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'تعديل بيانات الإجازات متاح لمدير النظام فقط.');
        $item = Record::where('module', 'leaves')->findOrFail($record);
        $payload = $request->except(['_token', '_method']);
        $validated = $request->validate(array_fill_keys(array_keys($payload), ['nullable', 'string', 'max:10000']));
        $item->update(['data' => $validated]);

        return $this->saved($request, $item, 'تم تحديث البيانات بنجاح.');
    }

    public function destroy(Request $request, int $record): RedirectResponse|JsonResponse
    {
        abort_unless($request->user()->role === 'admin', 403, 'حذف الإجازات متاح لمدير النظام فقط.');
        Record::where('module', 'leaves')->findOrFail($record)->delete();
        if ($request->expectsJson()) {
            return response()->json(['deleted' => true, 'message' => 'تم حذف السجل بنجاح.']);
        }
        return back()->with('status', 'تم حذف السجل بنجاح.');
    }
}
