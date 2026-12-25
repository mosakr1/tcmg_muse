<?php

namespace App\Support;

use App\Models\ServicePrice;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;

class Prices
{
    public const DEFAULTS = [
        'phone' => ['label_ar' => 'استشارة هاتفية', 'label_en' => 'Phone consultation', 'old_price' => 999, 'price' => 499, 'sort_order' => 1],
        'online' => ['label_ar' => 'اجتماع اونلاين', 'label_en' => 'Online meeting', 'old_price' => 1999, 'price' => 999, 'sort_order' => 2],
        'office' => ['label_ar' => 'استشارة مكتبية', 'label_en' => 'Office consultation', 'old_price' => 2999, 'price' => 1999, 'sort_order' => 3],
        'corporate-formation' => ['label_ar' => 'تأسيس شركات', 'label_en' => 'Company formation', 'old_price' => 2999, 'price' => 1999, 'sort_order' => 4],
    ];

    public const DEFAULT_TAX_PERCENT = 10;

    /** All prices keyed by service key, DB values over defaults. */
    public static function all(): array
    {
        $rows = self::DEFAULTS;
        try {
            if (Schema::hasTable('service_prices')) {
                foreach (ServicePrice::orderBy('sort_order')->get() as $row) {
                    if (isset($rows[$row->key])) {
                        $rows[$row->key] = array_merge($rows[$row->key], [
                            'label_ar' => $row->label_ar ?: $rows[$row->key]['label_ar'],
                            'label_en' => $row->label_en ?: $rows[$row->key]['label_en'],
                            'old_price' => $row->old_price,
                            'price' => (int) $row->price,
                        ]);
                    }
                }
            }
        } catch (\Throwable $e) {
        }
        return $rows;
    }

    public static function price(string $key): int
    {
        return (int) (self::all()[$key]['price'] ?? 0);
    }

    public static function oldPrice(string $key): ?int
    {
        $old = self::all()[$key]['old_price'] ?? null;
        return $old === null ? null : (int) $old;
    }

    public static function taxPercent(): float
    {
        try {
            if (Schema::hasTable('site_settings')) {
                $value = SiteSetting::where('key', 'tax_percent')->value('value');
                if ($value !== null && is_numeric($value)) {
                    return (float) $value;
                }
            }
        } catch (\Throwable $e) {
        }
        return self::DEFAULT_TAX_PERCENT;
    }

    /** Fee text exactly as the legal-advice types cards display it. */
    public static function feeText(string $key, bool $withOld = true): string
    {
        $en = app()->getLocale() === 'en';
        $currency = $en ? 'EGP' : 'جنيه';
        $text = self::price($key) . ' ' . $currency;
        $old = self::oldPrice($key);
        if ($withOld && $old) {
            $text .= ($en ? ' instead of ' : ' بدلًا من ') . $old . ' ' . $currency;
        }
        return $text;
    }

    /** Types-card index => service key (English card order differs from Arabic). */
    public static function typesFeeText(int $index): string
    {
        $en = app()->getLocale() === 'en';
        $map = $en
            ? [0 => 'corporate-formation', 1 => 'office', 2 => 'online', 3 => 'phone']
            : [0 => 'corporate-formation', 1 => 'online', 2 => 'office', 3 => 'phone'];
        $key = $map[$index] ?? 'online';
        return self::feeText($key, $index !== 0);
    }
}
