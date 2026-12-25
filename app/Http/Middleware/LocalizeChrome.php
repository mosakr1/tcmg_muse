<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
/**
 * English chrome localization + link routing QA fixes.
 * - AR: EN switcher -> same page /en; tcmglaw.com absolute internal links -> relative.
 * - EN: translate chrome, prefix internal links /en (incl. absolute same-host
 *   route() URLs), remap Arabic article slugs to English equivalents,
 *   switcher -> same Arabic page (articles without counterpart -> news list).
 */
class LocalizeChrome
{
    /** Arabic article slug => English article slug (null = no counterpart). */
    public const ARTICLE_MAP = [
        'b-ready-2026' => 'b-ready-2026',
        'bank-lawyer' => 'commercial-lawyer',
        'corporate-lawyer-egypt' => 'corporate-lawyer',
        'establishing-a-company' => 'corporate-lawyer',
        'establishing-a-company-in-saudi-arabia' => null,
        'establishing-a-company-in-the-united-emirates' => null,
        'establishment-of-a-limited-liability-company' => 'corporate-lawyer',
        'financial-lawyer' => 'commercial-lawyer',
        'foreign-marriage-lawyer' => null,
        'incorporation-of-a-joint-stock-company' => 'corporate-lawyer',
        'incorporation-of-a-sole-proprietorship' => 'corporate-lawyer',
        'intellectual-property-protection' => 'commercial-lawyer',
        'international-arbitration-lawyer' => 'arbitration-lawyer-in-egypt',
        'lawyer-in-egypt' => 'lawyers-in-egypt',
        'legal-consultant' => 'international-lawyer-in-egypt',
        'trademark-registration' => 'commercial-lawyer',
    ];
    /** English article slug => Arabic article slug (null = no Arabic counterpart). */
    public const EN_ARTICLE_MAP = [
        'arbitration-lawyer-in-egypt' => 'international-arbitration-lawyer',
        'b-ready-2026' => 'b-ready-2026',
        'commercial-lawyer' => 'bank-lawyer',
        'corporate-lawyer' => 'corporate-lawyer-egypt',
        'international-lawyer-in-egypt' => 'legal-consultant',
        'lawyers-in-egypt' => 'lawyer-in-egypt',
        'mergers-and-acquisition' => null,
        'tcmg-settlement-misr-travel-sld' => null,
    ];
    public const EN_ONLY_ARTICLES = ['arbitration-lawyer-in-egypt','commercial-lawyer','corporate-lawyer','international-lawyer-in-egypt','lawyers-in-egypt','mergers-and-acquisition','tcmg-settlement-misr-travel-sld'];

    /** Visible CMS article with this slug in the given language? */
    private static function dbArticleExists(string $lang, string $slug): bool
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('articles')) return false;
            return \App\Models\Article::where('language', $lang)
                ->where('slug', $slug)->where('is_visible', true)->exists();
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function switcher(string $html, string $url, string $label): string
    {
        $html = preg_replace('#<span class="tcmg-lang" aria-disabled="true">EN</span>#',
            '<a class="tcmg-lang" href="' . $url . '">' . $label . '</a>', $html);
        $html = preg_replace('#<a aria-disabled="true">EN</a>#',
            '<a href="' . $url . '">' . $label . '</a>', $html);
        $html = preg_replace('#<span class="lang" aria-disabled="true">EN</span>#',
            '<a class="lang" href="' . $url . '">' . $label . '</a>', $html);
        return $html;
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if (!str_contains((string) $response->headers->get('Content-Type'), 'text/html')) return $response;
        $html = $response->getContent();
        if ($html === false || $html === '') return $response;
        $path = '/' . trim($request->path(), '/');
        $qs = $request->getQueryString() ? '?' . $request->getQueryString() : '';
        $isEn = $request->segment(1) === 'en';

        // Absolute links to the reference domain are internal links: relativize.
        $html = preg_replace_callback('~href="https://tcmglaw\.com(/en)?(/[^"]*)?"~', function ($m) use ($isEn) {
            $p = $m[2] ?? '/';
            if ($p === '') $p = '/';
            if ($isEn) {
                if (preg_match('~^/post/([a-z0-9-]+)~', $p, $mm) && array_key_exists($mm[1], self::ARTICLE_MAP)) {
                    $mapped = self::ARTICLE_MAP[$mm[1]];
                    $p = $mapped ? '/post/' . $mapped : '/news-insights';
                }
                return 'href="/en' . ($p === '/' ? '' : $p) . '"';
            }
            return 'href="' . $p . '"';
        }, $html);

        if (!$isEn) {
            $enUrl = $response->getStatusCode() === 404 ? '/en' : '/en' . ($path === '/' ? '' : $path) . $qs;
            if (preg_match('~^/post/([a-z0-9-]+)$~', $path, $m)) {
                if (array_key_exists($m[1], self::ARTICLE_MAP)) {
                    $mapped = self::ARTICLE_MAP[$m[1]];
                    $enUrl = $mapped ? '/en/post/' . $mapped : '/en/news-insights';
                } else {
                    // CMS article: same slug in English only if it exists.
                    $enUrl = self::dbArticleExists('en', $m[1]) ? '/en/post/' . $m[1] : '/en/news-insights';
                }
            }
            $html = $this->switcher($html, $enUrl, 'EN');
            // Overlay language icon: same page in English, not EN home.
            $html = preg_replace('~href="/en"([^>]*class="[^"]*tcmg-menu-lang)~', 'href="' . $enUrl . '"$1', $html);
            $response->setContent($html);
            return $response;
        }

        $html = str_replace(['lang="ar"', 'dir="rtl"', "dir='rtl'", 'class="tcmg-cw rtl"'],
            ['lang="en"', 'dir="ltr"', "dir='ltr'", 'class="tcmg-cw"'], $html);
        $map = trans('chrome.map');
        if (is_array($map)) {
            uksort($map, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
            $html = strtr($html, $map);
        }
        // Remap Arabic article links to English equivalents before prefixing.
        $html = preg_replace_callback('~href="(/en)?/post/([a-z0-9-]+)(#[^"]*)?"~', function ($m) {
            $slug = $m[2];
            if (array_key_exists($slug, self::ARTICLE_MAP)) {
                $mapped = self::ARTICLE_MAP[$slug];
                return 'href="' . ($mapped ? '/en/post/' . $mapped : '/en/news-insights') . '"';
            }
            return 'href="/en/post/' . $slug . ($m[3] ?? '') . '"';
        }, $html);
        // Absolute same-host route() URLs -> /en-prefixed path.
        $host = preg_quote($request->getSchemeAndHttpHost(), '~');
        $html = preg_replace_callback('~(href|action)="' . $host . '(/[^"]*|#[^"]*)?"~', function ($m) {
            $p = $m[2] ?? '/';
            if (str_starts_with($p, '#')) return $m[1] . '="/en' . $p . '"';
            if (preg_match('~^/(assets|images|site-reference|css|js|storage)/~', $p) || str_starts_with($p, '/en/') || $p === '/en' || str_starts_with($p, '/auth/') || $p === '/favicon.ico') {
                return $m[1] . '="' . $p . '"';
            }
            return $m[1] . '="/en' . ($p === '/' ? '' : $p) . '"';
        }, $html);
        // Relative internal links/forms -> /en (skip assets, auth; sitemap -> /en/sitemap.xml).
        $html = preg_replace_callback('~(href|action)="/(?!en(?:/|"|\?|#)|assets/|images/|site-reference/|css/|js/|favicon|storage/|auth/)~',
            fn ($m) => $m[1] . '="/en/', $html);
        $html = preg_replace('~href="/en/(#)~', 'href="/en$1', $html);
        foreach (['site-form','request-consultation','establishing-companies/lead','payment/notice-seen','payment/guest','payment/login','payment/step/specialty','payment/step/lawyer','payment/step/information','payment/confirm','business-registration','password-reset/code','password-reset/reset','signup','login','logout'] as $ep) {
            $html = str_replace(["'/$ep'", "\"/$ep\""], ["'/en/$ep'", "\"/en/$ep\""], $html);
        }
        // Footer + CTA labels exactly as original tcmglaw.com/en (bounded to
        // <footer> blocks so header/body labels like Industries/Lawyers/
        // Company Formation elsewhere are untouched). Covers hardcoded EN
        // views and chrome-translated Arabic footers alike.
        $html = preg_replace_callback('~<footer\b.*?</footer>~s', function ($m) {
            $f = strtr($m[0], [
                'Legal Consultations' => 'Legal Advice',
                'Company Formation' => 'Startups',
                'Corporate Work' => 'Corporate',
                '>Industries<' => '>Sectors<',
                '>Services<' => '>Legal Services<',
                '>About<' => '>About Us<',
                '>About us<' => '>Learn About Us<',
                '>Get to Know Us<' => '>Learn About Us<',
                '>Interns<' => '>Internships<',
                '>Insights<' => '>Articles<',
                '>Follow us<' => '>Follow Us On<',
                'TCMG is the largest integrated law firm providing legal services to individuals and companies.'
                    => 'TCMG is the largest full-service law firm providing legal services to individuals and corporate.',
                'All copyrights reserved to the Commercial & Maritime Law Firm (TCMG) ©2019 ©2027'
                    => 'All rights reserved to TCMG ©2019 ©2027',
            ]);
            $f = preg_replace('~(href="/en/our-professionals"[^>]*>)Lawyers<~', '$1Our Professionals<', $f);
            $f = preg_replace('~(href="/en/careers"[^>]*>)Lawyers<~', '$1Careers<', $f);
            $f = preg_replace('~(href="/en/our-professionals"[^>]*>)خبراؤنا<~', '$1Our Professionals<', $f);
            $f = preg_replace('~(href="/en/careers"[^>]*>)المحامين<~', '$1Careers<', $f);
            return $f;
        }, $html);
        $arUrl = $response->getStatusCode() === 404 ? '/' : (preg_replace('#^/en#', '', $path) ?: '/') . $qs;
        if (preg_match('~^/en/post/([a-z0-9-]+)$~', $path, $m)) {
            if (array_key_exists($m[1], self::EN_ARTICLE_MAP)) {
                $mapped = self::EN_ARTICLE_MAP[$m[1]];
                $arUrl = $mapped ? '/post/' . $mapped : '/news-insights';
            } else {
                // CMS article: Arabic same slug only if it exists, else list.
                $arUrl = self::dbArticleExists('ar', $m[1]) ? '/post/' . $m[1] : '/news-insights';
            }
        }
        $html = $this->switcher($html, $arUrl, 'عربي');
        $html = preg_replace('~(<a class="tcmg-lang" href=")[^"]*("[^>]*>عربي</a>)~', '$1' . $arUrl . '$2', $html);
        $html = preg_replace('~href="/en"([^>]*class="[^"]*tcmg-menu-lang)~', 'href="' . $arUrl . '"$1', $html);
        $response->setContent($html);
        return $response;
    }
}
