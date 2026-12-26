<?php

namespace App\Support;

class BookingCatalog
{
    public const LAWYER_KEY = 'hesham-mahmoud';

    public const CLIENT_CATEGORY_KEYS = [
        'individual' => ['أفراد', 'Individuals', 'Individual'],
        'company' => ['مؤسسات وشركات', 'شركات', 'Institutions & Companies', 'Institutions and Companies', 'Companies'],
    ];
    public const SERVICES = [
        'phone' => [
            'label' => 'استشارة هاتفية',
            'client_type' => 'individual',
            'client_label' => 'أفراد',
            'price' => 499,
            'duration' => 15,
            'steps' => ['التسجيل', 'التخصص', 'المحامي', 'معلومات', 'الدفع'],
        ],
        'online' => [
            'label' => 'اجتماع اونلاين',
            'client_type' => 'individual',
            'client_label' => 'أفراد',
            'price' => 999,
            'duration' => 30,
            'steps' => ['التسجيل', 'التخصص', 'المحامي', 'معلومات', 'الدفع'],
        ],
        'office' => [
            'label' => 'استشارة مكتبية',
            'client_type' => 'individual',
            'client_label' => 'أفراد',
            'price' => 1999,
            'duration' => 60,
            'steps' => ['التسجيل', 'التخصص', 'المحامي', 'معلومات', 'الدفع'],
        ],
        'corporate-formation' => [
            'label' => 'تأسيس شركات',
            'client_type' => 'company',
            'client_label' => 'شركات',
            'price' => 1999,
            'duration' => 60,
            'steps' => ['التسجيل', 'اختيار المحامي', 'معلومات', 'الدفع'],
        ],
    ];

    public const SERVICE_ALIASES = [
        'corporate' => 'corporate-formation',
        'company-formation' => 'corporate-formation',
        'establishing-companies' => 'corporate-formation',
    ];

    public const SPECIALTIES = [
        ['key' => 'civil', 'title' => 'مدني', 'desc' => 'القضايا المدنية'],
        ['key' => 'criminal', 'title' => 'جنائي', 'desc' => 'قضايا الجنايات'],
        ['key' => 'state', 'title' => 'مجلس الدولة', 'desc' => 'قضايا مجلس الدولة'],
        ['key' => 'foreign-marriage', 'title' => 'زواج الأجانب', 'desc' => 'إجراءات زواج الأجانب'],
        ['key' => 'family', 'title' => 'أسرة', 'desc' => 'قضايا أحوال شخصية'],
        ['key' => 'cybercrime', 'title' => 'جرائم إلكترونية', 'desc' => 'قضايا جرائم الإنترنت'],
        ['key' => 'labour', 'title' => 'عمال', 'desc' => 'قضايا عمال'],
        ['key' => 'other', 'title' => 'تخصصات أخري', 'desc' => 'تخصص أخر'],
    ];

    public const COMPANY_CATEGORIES = ['شركة ناشئة', 'شركة متوسطة', 'شركة كبيرة', 'مستثمر أجنبي'];

    public const BUSINESS_SECTORS = [
        'أسواق المال',
        'الإندماج والاستحواذ',
        'التحكيم التجاري',
        'التطوير العقاري والإنشاءات',
        'الخدمات البنكية والمالية',
        'الرعاية الصحية',
        'التجزئة والمستهلك',
        'التقاضي',
    ];

    public static function normalizeService(?string $service): string
    {
        $service = self::SERVICE_ALIASES[$service] ?? $service;

        return isset(self::SERVICES[$service]) ? $service : 'online';
    }

    public static function service(string $service): array
    {
        $key = self::normalizeService($service);
        $data = self::SERVICES[$key];
        $data['price'] = Prices::price($key);
        $data['old_price'] = Prices::oldPrice($key);
        return $data;
    }

    public static function totals(string $service): array
    {
        $price = self::service($service)['price'];
        $vat = (int) ceil($price * Prices::taxPercent() / 100);

        return ['price' => $price, 'subtotal' => $price, 'vat' => $vat, 'total' => $price + $vat];
    }

    public static function lawyer(string $service): array
    {
        $bio = 'محامي بالاستئناف العالي ومجلس الدولة، مرخص من وزارة العدل لديه خبرة في القانون المدني والجنائي والأموال العامة وقانون الأحوال الشخصية وقضايا العمال في مصر والترافع أمام المحاكم المصرية بخبرة تتجاوز ال ١٢ سنة.';

        return [
            'key' => self::LAWYER_KEY,
            'name' => 'هشام محمود',
            'bio' => $bio,
            'image' => 'assets/images/payment/hesham.png',
        ];
    }

    public static function titles(string $service): array
    {
        return self::normalizeService($service) === 'corporate-formation'
            ? [1 => 'تسجيل الدخول', 2 => 'المحامي المتاح للتخصص المطلوب', 3 => 'معلومات إضافية', 4 => 'متابعة الدفع']
            : [1 => 'تسجيل الدخول', 2 => 'إختيار التخصص', 3 => 'المحامي المتاح للتخصص المطلوب', 4 => 'معلومات إضافية', 5 => 'متابعة الدفع'];
    }

    public static function normalizeSpecialty(?string $value): ?string
    {
        $value = trim((string) $value);
        foreach (self::SPECIALTIES as $specialty) {
            if ($value === $specialty['key'] || $value === $specialty['title']
                || $value === trans('booking.specialty_titles.'.$specialty['key'], [], 'en')) {
                return $specialty['key'];
            }
        }
        return $value !== '' ? $value : null;
    }

    public static function normalizeLawyer(?string $value): string
    {
        return in_array(trim((string) $value), [self::LAWYER_KEY, 'هشام محمود', 'Hesham Mahmoud', 'Hisham Mahmoud', ''], true)
            ? self::LAWYER_KEY : trim((string) $value);
    }

    public static function normalizeClientCategory(?string $value): ?string
    {
        $value = trim((string) $value);
        foreach (self::CLIENT_CATEGORY_KEYS as $key => $labels) {
            if ($value === $key || in_array($value, $labels, true)) return $key;
        }
        return $value !== '' ? $value : null;
    }

    public static function serviceKey(?string $value, ?string $serviceKey = null): ?string
    {
        if ($serviceKey && isset(self::SERVICES[$serviceKey])) return $serviceKey;
        $value = trim((string) $value);
        if (isset(self::SERVICES[$value])) return $value;
        foreach (self::SERVICES as $key => $service) {
            if ($value === $service['label'] || $value === trans('booking.services.'.$key, [], 'en')) return $key;
        }
        return null;
    }

    public static function serviceLabel(?string $value, ?string $locale = null, ?string $serviceKey = null): string
    {
        $key = self::serviceKey($value, $serviceKey);
        return $key ? trans('booking.services.'.$key, [], $locale ?: app()->getLocale()) : (string) $value;
    }

    public static function specialtyLabel(?string $value, ?string $locale = null): string
    {
        $key = self::normalizeSpecialty($value);
        return $key && collect(self::SPECIALTIES)->contains('key', $key)
            ? trans('booking.specialty_titles.'.$key, [], $locale ?: app()->getLocale()) : (string) $value;
    }

    public static function lawyerLabel(?string $value, ?string $locale = null): string
    {
        return self::normalizeLawyer($value) === self::LAWYER_KEY
            ? trans('booking.lawyer_name', [], $locale ?: app()->getLocale()) : (string) $value;
    }

    public static function clientTypeLabel(?string $value, ?string $locale = null): string
    {
        $key = self::normalizeClientCategory($value);
        return match ($key) {
            'individual' => trans('booking.category_individual', [], $locale ?: app()->getLocale()),
            'company' => trans('booking.category_company', [], $locale ?: app()->getLocale()),
            default => (string) $value,
        };
    }

    public static function isOffice(?string $value, ?string $serviceKey = null): bool
    {
        return self::serviceKey($value, $serviceKey) === 'office';
    }

    public static function formatDate(mixed $value): string
    {
        if (!$value) return '-';
        $time = strtotime((string) $value);
        return $time ? date('d/m/Y', $time) : (string) $value;
    }

    public static function formatDateTime(mixed $value): string
    {
        if (!$value) return '-';
        $time = strtotime((string) $value);
        return $time ? date('d/m/Y H:i', $time) : (string) $value;
    }

    public static function generateReference(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 6; $i++) $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        return 'TCMG-'.$code;
    }
}
