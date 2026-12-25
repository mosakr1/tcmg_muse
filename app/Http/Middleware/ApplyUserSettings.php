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
                    // Protect stored/user-entered content from the substring
                    // translation map: form field values (article title,
                    // excerpt, body, lawyer names, ...) and any element
                    // marked data-no-translate must render exactly as
                    // stored. Without this, Arabic article text shown in
                    // the English dashboard got mangled fragment by
                    // fragment (e.g. "Totala", "Jordang") and saving the
                    // form would have persisted the corruption. Option
                    // values are protected too so submitted values stay
                    // canonical while their labels still translate.
                    $protected = [];
                    $protect = function (string $content) use (&$protected): string {
                        $token = "\x00TCMGPROTECT" . count($protected) . "\x00";
                        $protected[$token] = $content;
                        return $token;
                    };
                    $html = preg_replace_callback(
                        '/(<textarea\b[^>]*>)(.*?)(<\/textarea>)/is',
                        fn ($m) => $m[1] . $protect($m[2]) . $m[3],
                        $html
                    );
                    $html = preg_replace_callback(
                        '/(<(?:input|option)\b[^>]*?\bvalue=")([^"]*)(")/i',
                        fn ($m) => $m[1] . $protect($m[2]) . $m[3],
                        $html
                    );
                    $html = preg_replace_callback(
                        "/(<(?:input|option)\\b[^>]*?\\bvalue=')([^']*)(')/i",
                        fn ($m) => $m[1] . $protect($m[2]) . $m[3],
                        $html
                    );
                    $html = preg_replace_callback(
                        '/(<[a-z][a-z0-9]*\b[^>]*\bdata-no-translate\b[^>]*>)(.*?)(<\/[a-z][a-z0-9]*>)/is',
                        fn ($m) => $m[1] . $protect($m[2]) . $m[3],
                        $html
                    );
                    $html = strtr($html, $map);
                    if ($protected) {
                        $html = strtr($html, $protected);
                    }
                }
                $html = str_replace(['lang="ar"', 'dir="rtl"', "dir='rtl'"], ['lang="en"', 'dir="ltr"', "dir='ltr'"], $html);
                $response->setContent($html);
            }
        }

        return $response;
    }
}
