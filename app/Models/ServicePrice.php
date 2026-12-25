<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePrice extends Model
{
    protected $fillable = ['key', 'label_ar', 'label_en', 'old_price', 'price', 'sort_order'];
}
