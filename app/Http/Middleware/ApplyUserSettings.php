<?php

namespace App\Http\Middleware;

use App\Models\UserSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class ApplyUserSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            $settings = UserSetting::where('user_id', $request->user()->id)->first()?->settings ?? [];
            if (in_array($settings['language'] ?? 'ar', ['ar', 'en'], true)) {
                App::setLocale($settings['language'] ?? 'ar');
            }
            $timezone = $settings['timezone'] ?? config('app.timezone', 'UTC');
            if (in_array($timezone, ['Africa/Cairo', 'Asia/Riyadh', 'Asia/Dubai', 'Europe/Berlin'], true)) {
                config(['app.timezone' => $timezone]);
                date_default_timezone_set($timezone);
            }
        }

        return $next($request);
    }
}
