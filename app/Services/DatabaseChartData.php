<?php

namespace App\Services;

use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/** Builds chart series exclusively from persisted application records. */
class DatabaseChartData
{
    private const MONTHS = 10;

    private function months(): array
    {
        $start = now()->startOfMonth()->subMonths(self::MONTHS - 1);
        $months = [];
        for ($i = 0; $i < self::MONTHS; $i++) {
            $date = $start->copy()->addMonths($i);
            $months[$date->format('Y-m')] = $date->locale(app()->getLocale())->translatedFormat('M Y');
        }
        return $months;
    }

    private function records(string $module): Collection
    {
        return Record::query()->where('module', $module)->get();
    }

    private function monthKey(Record $record): ?string
    {
        if (!$record->created_at) {
            return null;
        }

        $key = Carbon::parse($record->created_at)->format('Y-m');
        return array_key_exists($key, $this->months()) ? $key : null;
    }

    public function monthly(string $module, callable $classifier): array
    {
        $months = $this->months();
        $series = [];
        foreach ($months as $key => $label) {
            $series[$key] = [];
        }

        foreach ($this->records($module) as $record) {
            $key = $this->monthKey($record);
            if ($key === null) {
                continue;
            }
            $bucket = $classifier($record->data ?? []);
            if ($bucket === null || $bucket === '') {
                continue;
            }
            $series[$key][$bucket] = ($series[$key][$bucket] ?? 0) + 1;
        }

        return ['labels' => array_values($months), 'series' => $series, 'keys' => array_keys($months)];
    }

    public function caseCharts(): array
    {
        $monthly = $this->monthly('cases', function (array $data) {
            $status = mb_strtolower(trim((string) ($data['status'] ?? '')));
            return preg_match('/مغلق|مغلقة|منتهي|منتهية|محفوظ|حكم|محكوم|closed|complete|judg(e)?d/u', $status)
                ? 'closed'
                : 'active';
        });

        $categories = ['أحوال شخصية', 'قضايا عقارية', 'قضايا إدارية', 'قضايا جنائية'];
        $counts = array_fill_keys($categories, 0);
        foreach ($this->records('cases') as $record) {
            $category = trim((string) ($record->data['category'] ?? ''));
            if ($category !== '') {
                $counts[$category] = ($counts[$category] ?? 0) + 1;
            }
        }
        arsort($counts);

        $active = $closed = [];
        foreach ($monthly['keys'] as $key) {
            $active[] = $monthly['series'][$key]['active'] ?? 0;
            $closed[] = $monthly['series'][$key]['closed'] ?? 0;
        }

        $intakeValues = array_map(fn ($key) => ($monthly['series'][$key]['active'] ?? 0) + ($monthly['series'][$key]['closed'] ?? 0), $monthly['keys']);
        $highlightIndex = $intakeValues ? (int) array_search(max($intakeValues), $intakeValues, true) : 0;
        $intake = [
            'labels' => $monthly['labels'],
            'values' => $intakeValues,
            'highlightIndex' => $highlightIndex,
            'highlightMonth' => $monthly['labels'][$highlightIndex] ?? '',
            'highlightLabel' => ($intakeValues[$highlightIndex] ?? 0) . ' قضية',
        ];

        return [
            'line' => ['labels' => $monthly['labels'], 'active' => $active, 'closed' => $closed],
            'categories' => [
                'labels' => array_keys($counts),
                'values' => array_values($counts),
                'colors' => ['#9a6b2f', '#ffffff', '#0b1221', '#8b2635', '#5b8fb9', '#6d28d9', '#ea580c'],
            ],
            'intake' => $intake,
        ];
    }

    public function clientCharts(): array
    {
        $monthly = $this->monthly('clients', fn (array $data) => trim((string) ($data['client_type'] ?? '')));
        $clients = $lawyers = [];
        foreach ($monthly['keys'] as $key) {
            $clients[] = $monthly['series'][$key]['شركات'] ?? 0;
            $lawyers[] = $monthly['series'][$key]['أفراد'] ?? 0;
        }

        $countries = [];
        foreach ($this->records('clients') as $record) {
            $country = trim((string) ($record->data['country'] ?? ''));
            if ($country !== '') {
                $countries[$country] = ($countries[$country] ?? 0) + 1;
            }
        }
        arsort($countries);
        $countries = array_slice($countries, 0, 7, true);

        return [
            'monthly' => ['labels' => $monthly['labels'], 'companies' => $clients, 'individuals' => $lawyers],
            'nationalities' => [
                'labels' => array_keys($countries),
                'values' => array_values($countries),
                'colors' => ['#9a6b2f', '#ffffff', '#e11d48', '#881337', '#6d28d9', '#ea580c', '#0891b2'],
                'pieColors' => ['#9a6b2f', '#ffffff', '#e11d48', '#881337', '#6d28d9', '#ea580c', '#0891b2'],
            ],
        ];
    }

    public function consultationCharts(): array
    {
        $monthly = $this->monthly('consultations', fn (array $data) => trim((string) ($data['channel'] ?? '')));
        $channels = ['مكتبية', 'هاتفية', 'شركات', 'عبر واتس آب'];
        $series = [];
        foreach ($channels as $channel) {
            $series[$channel] = [];
            foreach ($monthly['keys'] as $key) {
                $series[$channel][] = $monthly['series'][$key][$channel] ?? 0;
            }
        }

        $totals = array_map(fn ($channel) => array_sum($series[$channel]), $channels);
        return [
            'yearly' => ['labels' => $monthly['labels'], 'values' => array_map(fn ($key) => array_sum($monthly['series'][$key]), $monthly['keys'])],
            'breakdown' => ['labels' => $channels, 'values' => $totals],
            'monthly' => ['labels' => $monthly['labels'], 'office' => $series['مكتبية'], 'phone' => $series['هاتفية'], 'companies' => $series['شركات'], 'whatsapp' => $series['عبر واتس آب']],
        ];
    }

    public function taskCharts(): array
    {
        $monthly = $this->monthly('tasks', function (array $data) {
            $status = mb_strtolower(trim((string) ($data['status'] ?? 'معلقة')));
            return preg_match('/منجز|مكتمل|تمت|completed|done/u', $status) ? 'completed' : 'pending';
        });
        $completed = $pending = $totals = [];
        foreach ($monthly['keys'] as $key) {
            $completed[] = $monthly['series'][$key]['completed'] ?? 0;
            $pending[] = $monthly['series'][$key]['pending'] ?? 0;
            $totals[] = $completed[array_key_last($completed)] + $pending[array_key_last($pending)];
        }
        $all = $this->records('tasks');
        $done = $all->filter(fn (Record $record) => preg_match('/منجز|مكتمل|تمت|completed|done/u', mb_strtolower((string) ($record->data['status'] ?? ''))))->count();
        $rate = $all->isEmpty() ? 0 : round(($done / $all->count()) * 100, 1);

        return [
            'line' => ['labels' => $monthly['labels'], 'completed' => $completed, 'pending' => $pending],
            'total' => ['labels' => $monthly['labels'], 'values' => $totals],
            'rate' => $rate,
        ];
    }

    public function hrEffectiveness(): array
    {
        $months = $this->months();
        $totals = array_fill_keys(array_keys($months), 0.0);
        $counts = array_fill_keys(array_keys($months), 0);

        foreach ($this->records('hr') as $record) {
            $key = $this->monthKey($record);
            $effectiveness = $record->data['effectiveness'] ?? null;
            if ($key === null || $effectiveness === null) {
                continue;
            }
            $normalizedEffectiveness = str_replace(',', '.', preg_replace('/[^0-9,.\-]/u', '', (string) $effectiveness));
            if ($normalizedEffectiveness === '' || !is_numeric($normalizedEffectiveness)) {
                continue;
            }
            $totals[$key] += (float) $normalizedEffectiveness;
            $counts[$key]++;
        }

        $values = [];
        foreach ($months as $key => $label) {
            $values[] = $counts[$key] ? round($totals[$key] / $counts[$key], 1) : 0;
        }

        return ['labels' => array_values($months), 'values' => $values];
    }
}
