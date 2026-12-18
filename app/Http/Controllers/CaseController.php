<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\DatabaseChartData;
use App\Http\Controllers\Concerns\ManagesRecords;

class CaseController extends Controller
{
    use ManagesRecords;
    protected string $module = 'cases';
    public function index(Request $request, DatabaseChartData $charts)
    {
        $chartData = $charts->caseCharts();
        $casesLineChart = $chartData['line'];
        $caseCategoriesChart = $chartData['categories'];
        $caseIntakeChart = $chartData['intake'];
        $totalCases = array_sum($caseIntakeChart['values']);
        $closedCases = array_sum($casesLineChart['closed']);
        $closedRate = $totalCases === 0 ? 0 : round(($closedCases / $totalCases) * 100, 1);

        $cases = array_map(function ($row) {
            return [
                'id' => $row['id'], 'title' => $row['title'] ?? '', 'category' => $row['category'] ?? '',
                'lawyer' => $row['lawyer'] ?? '', 'client' => $row['client'] ?? '', 'price' => $row['price'] ?? '',
                'first_session' => $row['first_session'] ?? '', 'status' => $row['status'] ?? '',
                'last_session' => $row['last_session'] ?? '', 'next_session' => $row['next_session'] ?? '',
                'last_action' => $row['last_action'] ?? '', 'judgment_status' => $row['judgment_status'] ?? '',
                'expenses' => $row['expenses'] ?? '', 'tasks_label' => $row['tasks_label'] ?? '',
                'report_status' => $row['report_status'] ?? '',
            ];
        }, $this->records('cases'));

        $countries = ['مصر', 'السعودية', 'الإمارات'];
        $caseCategoryOptions = ['أحوال شخصية', 'قضايا عقارية', 'قضايا إدارية', 'قضايا جنائية'];

        return view('cases.index', [
            'casesLineChart' => $casesLineChart,
            'closedRate' => $closedRate,
            'caseCategoriesChart' => $caseCategoriesChart,
            'caseIntakeChart' => $caseIntakeChart,
            'cases' => $cases,
            'casesTotal' => count($cases),
            'casesLastPage' => (int) ceil(count($cases) / 5),
            'countries' => $countries,
            'caseCategoryOptions' => $caseCategoryOptions,
        ]);
    }

    public function update(Request $request, int $record)
    {
        $case = \App\Models\Record::where('module', 'cases')->findOrFail($record);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'client' => ['nullable', 'string', 'max:255'],
            'lawyer' => ['nullable', 'string', 'max:255'],
            'first_session' => ['nullable', 'string', 'max:50'],
            'last_session' => ['nullable', 'string', 'max:50'],
            'next_session' => ['nullable', 'string', 'max:50'],
            'last_action' => ['nullable', 'string', 'max:255'],
            'judgment_status' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:50'],
            'expenses' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:نشطة,مغلقة'],
            'tasks_label' => ['nullable', 'string', 'max:255'],
            'report_status' => ['nullable', 'string', 'max:255'],
        ]);
        $case->update(['data' => $validated]);

        return $this->saved($request, $case, 'تم تحديث بيانات القضية بنجاح.');
    }

    public function updateNextSession(Request $request, int $record)
    {
        $validated = $request->validate([
            'next_session' => ['required', 'date_format:Y-m-d\TH:i'],
        ]);

        $case = \App\Models\Record::where('module', 'cases')->findOrFail($record);
        $data = $case->data ?? [];
        $data['next_session'] = $validated['next_session'];
        $case->update(['data' => $data]);

        return response()->json([
            'id' => $case->id,
            'next_session' => $validated['next_session'],
            'message' => 'تم حفظ موعد الجلسة القادمة.',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'client' => ['nullable', 'string', 'max:255'],
            'lawyer' => ['nullable', 'string', 'max:255'],
            'first_session' => ['nullable', 'string', 'max:50'],
            'last_session' => ['nullable', 'string', 'max:50'],
            'next_session' => ['nullable', 'string', 'max:50'],
            'last_action' => ['nullable', 'string', 'max:255'],
            'judgment_status' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'string', 'max:50'],
            'expenses' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:نشطة,مغلقة'],
            'tasks_label' => ['nullable', 'string', 'max:255'],
            'report_status' => ['nullable', 'string', 'max:255'],
        ]);

        return $this->saveRecord($request, 'cases', $validated);
    }
}