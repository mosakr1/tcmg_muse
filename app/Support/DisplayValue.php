<?php

namespace App\Support;

/**
 * Shows a stored choice value in the dashboard's selected language,
 * regardless of the language it was submitted in. Arabic values are
 * translated to English by the dashboard map middleware; this handles
 * the reverse (English-submitted values in the Arabic dashboard) for
 * known choice values only — free text and names are left untouched.
 */
class DisplayValue
{
    private static ?array $reverse = null;

    private static function reverseMap(): array
    {
        if (self::$reverse !== null) return self::$reverse;
        $map = trans('dashboard.map', [], 'en');
        $reverse = [];
        if (is_array($map)) {
            foreach ($map as $ar => $en) {
                if (is_string($en) && $en !== '' && !isset($reverse[$en])) {
                    $reverse[$en] = $ar;
                }
            }
        }
        // Stored keys / labels not in the dashboard map.
        $reverse += [
            'individual' => 'أفراد', 'company' => 'مؤسسات وشركات',
            'Individual' => 'أفراد', 'Companies' => 'شركات',
            'Institutions & Companies' => 'مؤسسات وشركات',
            'Institutions and Companies' => 'مؤسسات وشركات',
            'card' => 'بطاقة', 'Card' => 'بطاقة',
            'apple_pay' => 'Apple Pay', 'google_pay' => 'Google Pay',
            'wallet' => 'محفظة إلكترونية', 'instapay' => 'InstaPay',
            'hesham-mahmoud' => 'هشام محمود', 'Hesham Mahmoud' => 'هشام محمود',
            'Hisham Mahmoud' => 'هشام محمود',
            'UAE' => 'الإمارات', 'United Arab Emirates' => 'الإمارات',
            'KSA' => 'السعودية',
        ];
        return self::$reverse = $reverse;
    }

    /** Exact known value (or comma-separated list of them) in current locale. */
    public static function label(mixed $value): string
    {
        $value = trim((string) ($value ?? ''));
        if ($value === '' || app()->getLocale() !== 'ar') return $value;
        $reverse = self::reverseMap();
        if (isset($reverse[$value])) return $reverse[$value];
        foreach ($reverse as $en => $ar) {
            if (mb_strtolower($en) === mb_strtolower($value)) return $ar;
        }
        // Booking keys stored raw.
        $booking = BookingCatalog::serviceLabel($value, 'ar');
        if ($booking !== $value) return $booking;
        $specialty = BookingCatalog::specialtyLabel($value, 'ar');
        if ($specialty !== $value) return $specialty;
        // Lists: "Capital Markets, Litigation" / Arabic-comma lists.
        if (str_contains($value, ',') || str_contains($value, '،')) {
            $parts = preg_split('/\s*[,،]\s*/u', $value);
            $changed = false;
            $parts = array_map(function ($part) use (&$changed) {
                $translated = self::label($part);
                if ($translated !== $part) $changed = true;
                return $translated;
            }, $parts);
            if ($changed) return implode('، ', $parts);
        }
        return $value;
    }

    /**
     * Message body made of "label: value" lines: translate the value of
     * known-label lines; leave free-text lines exactly as written.
     */
    public static function message(mixed $value): string
    {
        $value = (string) ($value ?? '');
        if ($value === '' || app()->getLocale() !== 'ar') return $value;
        $lines = explode("\n", $value);
        foreach ($lines as &$line) {
            if (preg_match('/^([^:：]{2,40})[:：]\s*(.+)$/u', trim($line), $m)
                && preg_match('/\p{Arabic}/u', $m[1])) {
                $line = $m[1].': '.self::label(trim($m[2]));
            }
        }
        return implode("\n", $lines);
    }
}
