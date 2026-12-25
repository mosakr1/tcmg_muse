<?php

namespace App\Support;

class BookingCatalog
{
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
}
