<?php
namespace App\Support;

/**
 * Converts between the stored article page HTML and the plain text shown
 * in the dashboard. Only the article text container is touched; the hero,
 * contact/subscribe cards, tags, share row and footer stay exactly as-is,
 * and rebuilt blocks reuse the original classes so sizes/spacing are fixed.
 */
class ArticleBody
{
    private const CONTAINER_CLASS = 'flex flex-col gap-5';
    private const PROSE_CLASS = 'prose prose-base md:prose-lg prose-invert max-w-none rtl';
    private const H2_CLASS = 'text-xl sm:text-2xl md:text-3xl mb-4 font-bold undefined';
    private const H3_CLASS = 'text-lg sm:text-xl md:text-2xl font-bold mb-4 undefined';
    private const UL_CLASS = 'flex flex-col gap-5 list-disc mr-10 md:mr-16 mb-5 ps-10';

    public static function toPlain(?string $html): string
    {
        if (!$html) return '';
        $container = self::container($html);
        if (!$container) return trim(html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8'));
        [$doc, $node] = $container;
        $xpath = new \DOMXPath($doc);
        $lines = [];
        foreach ($xpath->query('.//h2|.//h3|.//p|.//li|.//blockquote', $node) as $el) {
            // Skip paragraphs nested inside list items (the li carries the text).
            if ($el->nodeName === 'p' && $xpath->query('ancestor::li', $el)->length) continue;
            if ($el->nodeName === 'p' && $xpath->query('ancestor::blockquote', $el)->length) continue;
            $text = trim(preg_replace('/\s+/u', ' ', $el->textContent));
            if ($text === '') continue;
            $lines[] = match ($el->nodeName) {
                'h2' => '## ' . $text,
                'h3' => '### ' . $text,
                'li' => '- ' . $text,
                'blockquote' => '> ' . $text,
                default => $text,
            };
        }
        return implode("\n\n", $lines);
    }

    public static function applyPlain(?string $existingHtml, ?string $plain, string $title = ''): ?string
    {
        $plain = trim((string) $plain);
        if ($plain === '') return $existingHtml;
        $images = self::existingImages($existingHtml);
        $blocks = self::buildBlocks($plain, $images);
        if ($existingHtml && ($range = self::containerRange($existingHtml))) {
            [$innerStart, $innerEnd] = $range;
            return substr($existingHtml, 0, $innerStart) . $blocks . substr($existingHtml, $innerEnd);
        }
        // New article: same section/hero/container structure and classes.
        $safeTitle = e($title);
        return '<section class="font-janna">'
            . '<div class="relative p-2 md:p-20 py-[120px] md:py-[200px] flex flex-col items-center justify-center gap-2 md:gap-7 text-center">'
            . '<img alt="hero background" fetchPriority="high" decoding="async" data-nimg="fill" class="object-cover -z-10" style="position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;color:transparent" src="/assets/images/article/articleHero.webp"/>'
            . '<h1 class="text-center text-2xl md:text-6xl font-bold md:my-10 my-6 z-10 relative"><span class="md:leading-[85px] leading-[40px]">' . $safeTitle . '</span></h1></div>'
            . '<div class="p-[10px] md:p-[80px]"><div class="' . self::CONTAINER_CLASS . '">' . $blocks . '</div></div></section>';
    }

    /**
     * Add the static articles' date/author line above the title and the
     * author block above the text, with the exact static classes, when a
     * CMS-created article body does not already carry them. Seeded/static
     * bodies (which contain the research-department byline) are untouched.
     */
    public static function withMeta(?string $html, ?string $date, string $lang = 'ar'): ?string
    {
        if (!$html || str_contains($html, 'TCMG - RESEARCH DEPARTMENT')) return $html;
        $date = $date ?: date('Y-m-d');
        $meta = '<div class="text-[#bbb] flex items-center justify-center gap-2 text-[12px] md:text-[20px] z-10 relative">'
            . '<span>' . e($date) . ' </span><span class="font-bold">|</span>'
            . '<span>By TCMG - RESEARCH DEPARTMENT</span></div>';
        $label = $lang === 'en' ? 'Author' : 'الكاتب';
        $author = '<div class="mb-10"><div class="text-[#bbb] font-bold mb-4 text-lg md:text-[20px]">'
            . $label . ' : <span>TCMG - RESEARCH DEPARTMENT</span></div></div>';
        $h1 = strpos($html, '<h1');
        if ($h1 !== false) $html = substr($html, 0, $h1) . $meta . substr($html, $h1);
        $container = strpos($html, '<div class="' . self::CONTAINER_CLASS . '">');
        if ($container !== false) $html = substr($html, 0, $container) . $author . substr($html, $container);
        return $html;
    }

    private static function buildBlocks(string $plain, array $images): string
    {
        $parts = preg_split("/\n\s*\n/", str_replace("\r\n", "\n", $plain));
        $blocks = [];
        $current = ['heading' => null, 'level' => 2, 'elements' => []];
        $flush = function () use (&$blocks, &$current) {
            if ($current['heading'] === null && !$current['elements']) return;
            $blocks[] = $current;
            $current = ['heading' => null, 'level' => 2, 'elements' => []];
        };
        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') continue;
            $lines = array_values(array_filter(array_map('trim', explode("\n", $part)), fn($l) => $l !== ''));
            if (count($lines) > 1 && array_reduce($lines, fn($c, $l) => $c && str_starts_with($l, '- '), true)) {
                foreach ($lines as $l) $current['elements'][] = ['li', substr($l, 2)];
                continue;
            }
            if (str_starts_with($part, '### ')) { $flush(); $current['heading'] = substr($part, 4); $current['level'] = 3; }
            elseif (str_starts_with($part, '## ')) { $flush(); $current['heading'] = substr($part, 3); $current['level'] = 2; }
            elseif (str_starts_with($part, '- ')) $current['elements'][] = ['li', substr($part, 2)];
            elseif (str_starts_with($part, '> ')) $current['elements'][] = ['quote', substr($part, 2)];
            else $current['elements'][] = ['p', str_replace("\n", ' ', $part)];
        }
        $flush();

        $html = '';
        foreach ($blocks as $i => $b) {
            $html .= '<div>';
            if ($b['heading'] !== null) {
                $tag = $b['level'] === 3 ? 'h3' : 'h2';
                $class = $b['level'] === 3 ? self::H3_CLASS : self::H2_CLASS;
                $html .= '<div class="font-bold text-2xl md:text-3xl"><' . $tag . ' class="' . $class . '">' . e(trim($b['heading'])) . '</' . $tag . '></div>';
            }
            // Render elements in original order, grouping consecutive runs.
            $hasList = false;
            $run = null; $runHtml = '';
            $closeRun = function () use (&$html, &$run, &$runHtml, &$hasList) {
                if ($run === 'p') $html .= '<div class="p-6"><div class="' . self::PROSE_CLASS . '">' . $runHtml . '</div></div>';
                elseif ($run === 'li') { $html .= '<ul class="' . self::UL_CLASS . '">' . $runHtml . '</ul>'; $hasList = true; }
                $run = null; $runHtml = '';
            };
            foreach ($b['elements'] as [$type, $text]) {
                $kind = $type === 'li' ? 'li' : 'p';
                if ($run !== $kind) { $closeRun(); $run = $kind; }
                $runHtml .= $type === 'li'
                    ? '<li class="text-xl"><div class="' . self::PROSE_CLASS . '"><p>' . e(trim($text)) . '</p></div></li>'
                    : ($type === 'quote' ? '<blockquote><p>' . e(trim($text)) . '</p></blockquote>' : '<p>' . e(trim($text)) . '</p>');
            }
            $closeRun();
            if (!$b['elements']) $html .= '<div class="p-6"><div class="' . self::PROSE_CLASS . '"></div></div>';
            if (!$hasList) $html .= '<ul class="' . self::UL_CLASS . '"></ul>';
            foreach ($images[$i] ?? [] as $img) $html .= $img;
            if ($i === count($blocks) - 1) {
                foreach ($images as $idx => $imgs) if ($idx >= count($blocks)) foreach ($imgs as $img) $html .= $img;
            }
            $html .= '</div>';
        }
        return $html;
    }

    /** In-article images per original block index, kept on save. */
    private static function existingImages(?string $html): array
    {
        if (!$html || !($found = self::container($html))) return [];
        [$doc, $node] = $found;
        $xpath = new \DOMXPath($doc);
        $images = [];
        $index = 0;
        foreach ($node->childNodes as $child) {
            if ($child->nodeType !== XML_ELEMENT_NODE) continue;
            foreach ($xpath->query('.//img', $child) as $img) {
                $images[$index][] = $doc->saveHTML($img);
            }
            $index++;
        }
        return $images;
    }

    /** @return array{0:\DOMDocument,1:\DOMNode}|null */
    private static function container(string $html): ?array
    {
        $doc = new \DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?>' . $html);
        libxml_clear_errors();
        $xpath = new \DOMXPath($doc);
        $node = $xpath->query('//div[contains(@class,"' . self::CONTAINER_CLASS . '")]')->item(0);
        return $node ? [$doc, $node] : null;
    }

    /** Byte range of the article container's inner HTML, rest untouched. */
    private static function containerRange(string $html): ?array
    {
        $classPos = strpos($html, 'class="' . self::CONTAINER_CLASS . '"');
        if ($classPos === false) return null;
        $openPos = strrpos(substr($html, 0, $classPos), '<div');
        if ($openPos === false) return null;
        $innerStart = strpos($html, '>', $openPos);
        if ($innerStart === false) return null;
        $innerStart++;
        $depth = 1;
        $offset = $innerStart;
        while (preg_match('/<div\\b[^>]*>|<\\/div\\s*>/i', $html, $m, PREG_OFFSET_CAPTURE, $offset)) {
            [$tag, $pos] = $m[0];
            if (str_starts_with(strtolower($tag), '</')) {
                $depth--;
                if ($depth === 0) return [$innerStart, $pos];
            } elseif (!str_ends_with($tag, '/>')) {
                $depth++;
            }
            $offset = $pos + strlen($tag);
        }
        return null;
    }

}
