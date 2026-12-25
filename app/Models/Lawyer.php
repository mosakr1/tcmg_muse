<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lawyer extends Model
{
    protected $fillable = [
        'name_ar', 'name_en', 'title_ar', 'title_en', 'photo',
        'location_ar', 'location_en', 'city_ar', 'city_en',
        'practices_ar', 'practices_en', 'sectors_ar', 'sectors_en',
        'sort_order', 'is_active',
        'slider_role_ar', 'slider_role_en', 'slider_photo', 'show_in_slider', 'slider_order',
    ];

    protected function casts(): array
    {
        return [
            'practices_ar' => 'array',
            'practices_en' => 'array',
            'sectors_ar' => 'array',
            'sectors_en' => 'array',
            'is_active' => 'boolean',
            'show_in_slider' => 'boolean',
        ];
    }
}
