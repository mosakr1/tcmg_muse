<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Concerns\ManagesRecords;
use App\Services\DatabaseChartData;

class TaskController extends Controller
{
    use ManagesRecords;
    protected string $module = 'tasks';
    public function index(DatabaseChartData $charts)
    {
        $chartData = $charts->taskCharts();
        $tasksLineChart = $chartData['line'];
        $totalWorksChart = $chartData['total'];
        $completedRate = $chartData['rate'];

        $tasks = array_map(function ($row) {
            return ['id' => $row['id'], 'title' => $row['title'] ?? '', 'country' => $row['country'] ?? '',
                'category' => $row['category'] ?? '', 'day' => $row['day'] ?? '', 'status' => $row['status'] ?? 'معلقة'];
        }, $this->records('tasks'));

        $taskCategoryOptions = [
            'مراجعة مستندات',
            'متابعة جلسات',
            'إعداد مذكرة قانونية',
            'تواصل مع عميل',
            'إجراءات إدارية',
        ];

        $countries = ['مصر', 'السعودية', 'الإمارات'];

        return view('tasks.index', [
            'tasksLineChart' => $tasksLineChart,
            'completedRate' => $completedRate,
            'totalWorksChart' => $totalWorksChart,
            'tasks' => $tasks,
            'tasksTotal' => count($tasks),
            'tasksLastPage' => (int) ceil(count($tasks) / 5),
            'taskCategoryOptions' => $taskCategoryOptions,
            'countries' => $countries,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'category' => ['required', 'string', 'max:255'],
            'day' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:100'],
        ]);

        // هنا تربط الـ Model / قاعدة البيانات عند جاهزيتها (مثلاً Task::create($validated);)

        return $this->saveRecord($request, 'tasks', $validated);
    }
}