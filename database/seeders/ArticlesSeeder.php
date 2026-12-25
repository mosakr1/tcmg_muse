<?php
namespace Database\Seeders;
use App\Models\Article;
use Illuminate\Database\Seeder;
class ArticlesSeeder extends Seeder {
    public function run(): void {
        foreach (['ar','en'] as $lang) {
            $cards = trans('news-insights.cards', [], $lang);
            if (!is_array($cards)) continue;
            foreach (array_values($cards) as $i => $card) {
                $slug = trim(str_replace(['/en/post/','/post/'], '', $card['link'] ?? ''), '/');
                if (!$slug) continue;
                $view = $lang === 'en' ? resource_path("views/public/en/post-{$slug}.blade.php") : resource_path("views/public/post-{$slug}.blade.php");
                $body = null;
                if (is_file($view)) {
                    $raw = file_get_contents($view);
                    if (preg_match("/@section\('content'\)(.*)@endsection/s", $raw, $m)) $body = trim($m[1]);
                    $body = preg_replace_callback("/@vasset\('([^']+)'\)/", fn($m) => asset($m[1]), $body);
                    $body = preg_replace_callback("/\{\{\s*asset\('([^']+)'\)\s*\}\}/", fn($m) => asset($m[1]), $body);
                    $body = preg_replace_callback("/\{\{\s*url\('([^']*)'\)\s*\}\}/", fn($m) => url($m[1]), $body);
                }
                Article::updateOrCreate(['language'=>$lang,'slug'=>$slug], [
                    'title' => $card['title'] ?? $slug,
                    'excerpt' => $card['excerpt'] ?? null,
                    'body_html' => $body,
                    'cover_image' => $card['image'] ?? null,
                    'published_at' => $card['date'] ?? null,
                    'sort_order' => $i + 1,
                    'is_visible' => true,
                ]);
            }
        }
    }
}
