<?php
// Arabic validation messages (QA: AR forms must not fall back to English).
return [
    'accepted' => 'يجب قبول حقل :attribute.',
    'array' => 'يجب أن يكون حقل :attribute مصفوفة.',
    'boolean' => 'يجب أن يكون حقل :attribute صحيحًا أو خطأ.',
    'confirmed' => 'تأكيد حقل :attribute غير متطابق.',
    'date' => 'حقل :attribute ليس تاريخًا صحيحًا.',
    'email' => 'يجب أن يكون حقل :attribute بريدًا إلكترونيًا صحيحًا.',
    'file' => 'يجب أن يكون حقل :attribute ملفًا.',
    'in' => 'القيمة المختارة في حقل :attribute غير صحيحة.',
    'integer' => 'يجب أن يكون حقل :attribute عددًا صحيحًا.',
    'max' => [
        'array' => 'يجب ألا يحتوي حقل :attribute على أكثر من :max عناصر.',
        'file' => 'يجب ألا يكون حجم ملف :attribute أكبر من :max كيلوبايت.',
        'numeric' => 'يجب ألا تكون قيمة حقل :attribute أكبر من :max.',
        'string' => 'يجب ألا يكون حقل :attribute أكبر من :max حرفًا.',
    ],
    'mimes' => 'يجب أن يكون ملف :attribute من نوع: :values.',
    'min' => [
        'array' => 'يجب أن يحتوي حقل :attribute على :min عناصر على الأقل.',
        'file' => 'يجب ألا يكون حجم ملف :attribute أصغر من :min كيلوبايت.',
        'numeric' => 'يجب ألا تكون قيمة حقل :attribute أصغر من :min.',
        'string' => 'يجب ألا يكون حقل :attribute أصغر من :min حرفًا.',
    ],
    'numeric' => 'يجب أن يكون حقل :attribute رقمًا.',
    'required' => 'حقل :attribute مطلوب.',
    'required_if' => 'حقل :attribute مطلوب عند :other = :value.',
    'same' => 'يجب أن يتطابق حقلا :attribute و:other.',
    'string' => 'يجب أن يكون حقل :attribute نصًا.',
    'unique' => 'قيمة حقل :attribute مستخدمة من قبل.',
    'url' => 'تنسيق حقل :attribute غير صحيح.',
    'attributes' => [
        'name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'phone' => 'رقم الهاتف',
        'password' => 'كلمة المرور', 'message' => 'الرسالة', 'cv' => 'السيرة الذاتية',
        'office' => 'المكتب', 'job' => 'الوظيفة', 'sectors' => 'القطاعات', 'practices' => 'الممارسات',
    ],
];
