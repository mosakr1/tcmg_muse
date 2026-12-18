<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Asset URLs carry the file's modification time, so a changed stylesheet or script is a
        // changed URL and the browser can never keep serving an old one after an update.
        Blade::directive('vasset', function (string $expression) {
            return "<?php echo e(asset($expression) . '?v=' . (@filemtime(public_path($expression)) ?: 1)); ?>";
        });
    }
}
