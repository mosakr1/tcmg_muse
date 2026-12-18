<?php

namespace App\Http\Controllers;

use App\Models\Record;
use App\Models\User;
use App\Services\DatabaseChartData;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(DatabaseChartData $charts): View
    {
        $caseCharts = $charts->caseCharts();
        $clientCharts = $charts->clientCharts();
        $consultationCharts = $charts->consultationCharts();

        $activeBranch = \App\Support\BranchContext::current();
        $lawyersQuery = User::where('role', 'lawyer');
        if ($activeBranch !== \App\Support\BranchContext::ALL) {
            $lawyersQuery->where(function ($query) use ($activeBranch) {
                $query->where('country', $activeBranch);
                if ($activeBranch === 'مصر') $query->orWhereNull('country');
            });
        }
        $canManageUsers = auth()->user()->role === 'admin' && auth()->user()->canAccessModule('permissions');
        $canManageLeaves = auth()->user()->canAccessModule('leaves_management');
        $canRequestLeaves = auth()->user()->canAccessModule('leaves_request');
        $pendingLeavesQuery = Record::where('module', 'leaves')->where('data->status', 'قيد المراجعة');
        if (!$canManageLeaves) $pendingLeavesQuery->where('created_by', auth()->id());

        $kpis = [
            ['title' => 'مجموع المحامين', 'value' => (string) $lawyersQuery->count(), 'trend' => 'إجمالي الحسابات المسجلة', 'trend_type' => 'flat', 'link_label' => 'المحامين', 'link_url' => route('permissions.index', ['role' => 'lawyer']), 'can_view' => $canManageUsers, 'icon' => 'lawyer'],
            ['title' => 'مجموع الوحدات التابعة', 'value' => '0', 'trend' => 'لا توجد بيانات وحدات مسجلة', 'trend_type' => 'flat', 'link_label' => 'الوحدات التابعة', 'link_url' => null, 'can_view' => false, 'icon' => 'branch'],
            ['title' => 'مجموع جهات الاتصال', 'value' => (string) Record::where('module', 'contact')->count(), 'trend' => 'إجمالي جهات الاتصال المسجلة', 'trend_type' => 'flat', 'link_label' => 'جهات الاتصال', 'link_url' => route('contacts.index'), 'can_view' => auth()->user()->canAccessModule('contact'), 'icon' => 'contact'],
            ['title' => 'مجموع حالات الانتظار', 'value' => (string) $pendingLeavesQuery->count(), 'trend' => 'طلبات الاجازات قيد المراجعة', 'trend_type' => 'flat', 'link_label' => $canManageLeaves ? 'إدارة الإجازات' : 'طلباتي', 'link_url' => $canManageLeaves ? route('leaves.index') : route('leaves.mine'), 'can_view' => $canManageLeaves || $canRequestLeaves, 'icon' => 'pending'],
        ];

        return view('dashboard.index', [
            'kpis' => $kpis,
            'casesLineChart' => $caseCharts['line'],
            'caseCategoriesChart' => $caseCharts['categories'],
            'clientsBarChart' => $clientCharts['monthly'],
            'consultationsBarChart' => $consultationCharts['monthly'],
        ]);
    }
}
