<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Concerns\ManagesRecords;
use App\Services\DatabaseChartData;

class HrController extends Controller
{
    use ManagesRecords;
    protected string $module = 'hr';
    public function index(Request $request, DatabaseChartData $charts)
    {
        $effectivenessChart = $charts->hrEffectiveness();

        $employees = array_map(function ($row) {
            return ['id' => $row['id'], 'name' => $row['name'] ?? '', 'country' => $row['country'] ?? '',
                'role' => $row['role'] ?? '', 'effectiveness' => $row['effectiveness'] ?? '', 'salary' => $row['salary'] ?? ''];
        }, $this->records('hr'));
        $attendanceRecords = array_map(function ($row) {
            return ['id' => $row['id'], 'employee' => $row['employee'] ?? '', 'country' => $row['country'] ?? '', 'role' => $row['role'] ?? '', 'day' => $row['day'] ?? '', 'time' => $row['time'] ?? '', 'status' => $row['status'] ?? ''];
        }, $this->records('attendance'));

        $countries = ['مصر', 'السعودية', 'الإمارات'];
        $roles = ['محامي', 'مستشار قانوني', 'موظف إداري', 'محاسب', 'سكرتارية'];

        return view('hr.index', [
            'effectivenessChart' => $effectivenessChart,
            'attendanceRecords' => $attendanceRecords,
            'employees' => $employees,
            'hrTotal' => count($employees),
            'countries' => $countries,
            'roles' => $roles,
            'siteApplications' => \App\Support\SiteRequests::byService(['التقديم على وظيفة','طلب تدريب']),
        ]);
    }


    public function storeAttendance(Request $request)
    {
        $validated = $request->validate([
            'employee' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'role' => ['required', 'string', 'max:100'],
            'day' => ['required', 'date'],
            'time' => ['required', 'date_format:H:i'],
            'status' => ['required', 'in:حضور,انصراف'],
        ]);

        return $this->saveRecord($request, 'attendance', $validated);
    }

    public function updateAttendance(Request $request, int $record)
    {
        $item = \App\Models\Record::where('module', 'attendance')->findOrFail($record);
        $data = $request->validate(['employee'=>['required','string','max:255'],'country'=>['required','string','max:100'],'role'=>['nullable','string','max:255'],'day'=>['nullable','string','max:50'],'time'=>['nullable','string','max:50'],'status'=>['nullable','string','max:50']]);
        $item->update(['data' => $data]);
        return response()->json(['ok' => true, 'id' => $item->id, 'message' => 'تم تحديث سجل الحضور.']);
    }

    public function destroyAttendance(int $record)
    {
        \App\Models\Record::where('module', 'attendance')->findOrFail($record)->delete();
        return response()->json(['message' => 'تم حذف سجل الحضور.']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'role' => ['nullable', 'string', 'max:255'],
            'salary' => ['nullable', 'string', 'max:50'],
            'day' => ['nullable', 'string', 'max:50'],
            'time' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:50'],
            'effectiveness' => ['nullable', 'string', 'max:50'],
        ]);

        return $this->saveRecord($request, 'hr', $validated);
    }
    public function updateApplicationStatus(Request $request, int $application)
    {
        $validated = $request->validate(['status' => ['required','in:new,reviewing,interview,accepted,rejected']]);
        \App\Support\SiteRequests::authorizeRow('request', 'public_consultations', $application);
        \App\Support\SiteRequests::updateStatus($application, $validated['status']);
        return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }
}
