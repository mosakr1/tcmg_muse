<?php

namespace App\Support;

use App\Models\Lawyer;
use Illuminate\Support\Facades\Schema;

class LawyersData
{
    /** Lawyers in the exact array shape the public page already uses. */
    public static function forLocale(?string $locale = null): array
    {
        $locale = $locale ?: app()->getLocale();
        $suffix = $locale === 'en' ? 'en' : 'ar';

        try {
            if (Schema::hasTable('lawyers')) {
                $rows = Lawyer::where('is_active', true)
                    ->orderBy('sort_order')->orderBy('id')->get();
                if ($rows->isNotEmpty()) {
                    return $rows->map(fn (Lawyer $l) => [
                        'name' => $l->{'name_'.$suffix} ?: $l->name_ar,
                        'title' => $l->{'title_'.$suffix} ?: $l->title_ar,
                        'data_name' => trim($l->{'name_'.$suffix} ?: $l->name_ar),
                        'data_major' => trim($l->{'title_'.$suffix} ?: $l->title_ar),
                        'location' => $l->{'location_'.$suffix} ?: $l->location_ar,
                        'city' => $l->{'city_'.$suffix} ?: $l->city_ar,
                        'practices' => $l->{'practices_'.$suffix} ?: ($l->practices_ar ?? []),
                        'sectors' => $l->{'sectors_'.$suffix} ?: ($l->sectors_ar ?? []),
                        'alt' => trim($l->{'name_'.$suffix} ?: $l->name_ar),
                        'photo' => $l->photo,
                    ])->all();
                }
            }
        } catch (\Throwable $e) {
            // Fall through to the hardcoded data below.
        }

        return __('our-professionals.lawyers') ?: [];
    }

    /** Slider lawyers from DB, or null to keep the hardcoded slider markup. */
    public static function slider(?string $locale = null): ?array
    {
        $locale = $locale ?: app()->getLocale();
        $suffix = $locale === 'en' ? 'en' : 'ar';
        try {
            if (Schema::hasTable('lawyers') && Schema::hasColumn('lawyers', 'show_in_slider')) {
                $rows = Lawyer::where('is_active', true)->where('show_in_slider', true)
                    ->orderBy('slider_order')->orderBy('id')->get();
                if ($rows->isNotEmpty()) {
                    return $rows->map(fn (Lawyer $l) => [
                        'name' => trim($l->{'name_'.$suffix} ?: $l->name_ar),
                        'role' => trim($l->{'slider_role_'.$suffix} ?: ($l->{'title_'.$suffix} ?: $l->title_ar)),
                        'photo' => $l->slider_photo ?: $l->photo,
                    ])->all();
                }
            }
        } catch (\Throwable $e) {
        }
        return null;
    }

    /** Current hardcoded lawyers merged Arabic+English, for seeding. */
    public static function seedRows(): array
    {
        $ar = trans('our-professionals.lawyers', [], 'ar') ?: [];
        $en = trans('our-professionals.lawyers', [], 'en') ?: [];
        $rows = [];
        foreach ($ar as $i => $a) {
            $e = $en[$i] ?? [];
            $rows[] = [
                'name_ar' => trim($a['name'] ?? ''),
                'name_en' => trim($e['name'] ?? ''),
                'title_ar' => trim($a['title'] ?? ''),
                'title_en' => trim($e['title'] ?? ''),
                'photo' => $a['photo'] ?? ($e['photo'] ?? null),
                'location_ar' => $a['location'] ?? null,
                'location_en' => $e['location'] ?? null,
                'city_ar' => $a['city'] ?? null,
                'city_en' => $e['city'] ?? null,
                'practices_ar' => $a['practices'] ?? [],
                'practices_en' => $e['practices'] ?? [],
                'sectors_ar' => $a['sectors'] ?? [],
                'sectors_en' => $e['sectors'] ?? [],
                'sort_order' => $i + 1,
                'is_active' => true,
            ];
        }
        return $rows;
    }
}
