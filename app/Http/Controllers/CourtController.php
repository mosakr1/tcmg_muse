<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Concerns\ManagesRecords;

class CourtController extends Controller
{
    use ManagesRecords;
    protected string $module = 'courts';
    public function index()
    {
        $courts = array_map(function ($row) {
            return ['id' => $row['id'], 'name' => $row['name'] ?? '', 'country' => $row['country'] ?? '',
                'governorate' => $row['governorate'] ?? '', 'police_station' => $row['police_station'] ?? '',
                'category' => $row['category'] ?? '', 'city' => $row['city'] ?? ''];
        }, $this->records('courts'));

        $courtCategoryOptions = [
            'محكمة ابتدائية',
            'محكمة استئناف',
            'محكمة أسرة',
            'محكمة إدارية',
            'محكمة جنايات',
        ];

        $countries = ['مصر', 'السعودية', 'الإمارات'];

        return view('courts.index', [
            'courts' => $courts,
            'courtsTotal' => count($courts),
            'courtsLastPage' => (int) ceil(count($courts) / 5),
            'courtCategoryOptions' => $courtCategoryOptions,
            'countries' => $countries,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'country' => ['required', 'in:مصر,السعودية,الإمارات'],
            'governorate' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'police_station' => ['nullable', 'string', 'max:255'],
        ]);

        return $this->saveRecord($request, 'courts', $validated);
    }
}