<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Article extends Model {
    protected $fillable = ['language','slug','title','excerpt','body_html','cover_image','published_at','sort_order','is_visible'];
    protected $casts = ['published_at'=>'date','is_visible'=>'boolean'];
    public static function visibleFor(string $lang) {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('articles')) return collect();
            return static::where('language',$lang)->where('is_visible',true)->orderBy('sort_order')->orderByDesc('published_at')->get();
        } catch (\Throwable $e) { return collect(); }
    }
}
