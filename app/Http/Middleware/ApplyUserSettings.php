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

        $response = $next($request);

        if (App::getLocale() === 'en' && str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            $html = $response->getContent();
            if ($html !== false && $html !== '') {
                $map = trans('dashboard.map');
                if (is_array($map)) {
                    uksort($map, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
                    $html = strtr($html, $map);
                }
                $html = str_replace(['lang="ar"', 'dir="rtl"', "dir='rtl'"], ['lang="en"', 'dir="ltr"', "dir='ltr'"], $html);
                $response->setContent($html);
            }
        }

        return $response;
    }
}
