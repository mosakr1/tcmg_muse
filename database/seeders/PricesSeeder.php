<?php

namespace Database\Seeders;

use App\Models\Lawyer;
use App\Models\ServicePrice;
use App\Models\SiteSetting;
use App\Support\Prices;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PricesSeeder extends Seeder
{
    /** Slider lawyers in display order, with their exact slider photo/roles. */
    private const SLIDER = [
        ['name_ar' => 'عمر أبو ضيف', 'photo' => '/assets/images/about/1.png.webp'],
        ['name_ar' => 'محمد أبو ضيف', 'photo' => '/assets/images/homePage/lawyers/file-9c0c4276.png'],
        ['name_ar' => 'أحمد سعيد', 'photo' => '/assets/images/homePage/lawyers/file-35f93a04.png'],
        ['name_ar' => 'آية محمد', 'photo' => '/assets/images/homePage/lawyers/file-54db3080.png'],
        ['name_ar' => 'سهى خيري', 'photo' => '/assets/images/homePage/lawyers/file-c6b2b6fa.png'],
        ['name_ar' => 'دعاء قنديل', 'photo' => '/assets/images/homePage/lawyers/file-cb59b40b.png'],
    ];

    public function run(): void
    {
        if (Schema::hasTable('service_prices')) {
            foreach (Prices::DEFAULTS as $key => $row) {
                ServicePrice::firstOrCreate(['key' => $key], $row);
            }
        }
        if (Schema::hasTable('site_settings')) {
            SiteSetting::firstOrCreate(['key' => 'tax_percent'], ['value' => (string) Prices::DEFAULT_TAX_PERCENT]);
        }
        if (Schema::hasTable('lawyers') && Schema::hasColumn('lawyers', 'show_in_slider')) {
            $ar = trans('legal-advice.team.desktop', [], 'ar') ?: [];
            $en = trans('legal-advice.team.desktop', [], 'en') ?: [];
            foreach (self::SLIDER as $i => $item) {
                $lawyer = Lawyer::where('name_ar', $item['name_ar'])->first();
                if (!$lawyer) {
                    continue;
                }
                // Only fill slider fields once; never overwrite later CMS edits.
                if (!$lawyer->show_in_slider && empty($lawyer->slider_photo)) {
                    $lawyer->update([
                        'show_in_slider' => true,
                        'slider_order' => $i + 1,
                        'slider_photo' => $item['photo'],
                        'slider_role_ar' => $ar[$i]['role'] ?? null,
                        'slider_role_en' => $en[$i]['role'] ?? null,
                    ]);
                }
            }
        }
    }
}
