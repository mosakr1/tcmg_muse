<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Concerns\ManagesRecords;
use App\Services\DatabaseChartData;
use App\Support\BranchContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
            ? DB::table('public_consultations')->orderByDesc('created_at')->limit(100)->get()
            : collect();

        return view('consultations.index', [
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
}
