<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1) === 'en' ? 'en' : 'ar';
        App::setLocale($locale);
        $path = '/' . trim($request->path(), '/');
        $arPath = $locale === 'en' ? (preg_replace('#^/en#', '', $path) ?: '/') : $path;
        $enPath = $locale === 'en' ? $path : ('/en' . ($path === '/' ? '' : $path));
        $qs = $request->getQueryString() ? '?' . $request->getQueryString() : '';
        View::share([
            'locale' => $locale,
            'dir' => $locale === 'en' ? 'ltr' : 'rtl',
            'switchUrl' => ($locale === 'en' ? $arPath : $enPath) . $qs,
            'switchLabel' => $locale === 'en' ? 'عربي' : 'EN',
        ]);
        return $next($request);
    }
}
