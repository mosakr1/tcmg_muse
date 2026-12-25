<?php
namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Support\ArticleBody;
class CmsArticleController extends Controller {
    public function index() {
        // Show only the articles matching the dashboard language (set by
        // ApplyUserSettings from the user's System-page language option):
        // English dashboard -> English articles, Arabic -> Arabic articles.
        // Adding an article in either language is still possible through
        // the language field in the add form.
        $language = app()->getLocale() === 'en' ? 'en' : 'ar';
        return view('cms.articles', [
            'articles' => Article::where('language', $language)->orderBy('sort_order')->orderBy('id')->get(),
            'dashboardLanguage' => $language,
        ]);
    }
    public function store(Request $request) {
        $data = $this->validated($request);
        $data['sort_order'] = (int) Article::where('language', $data['language'])->max('sort_order') + 1;
        if ($request->hasFile('cover')) $data['cover_image'] = $this->coverPath($request);
        Article::create($data);
        return back()->with('success', 'تمت إضافة المقال.');
    }
    public function update(Request $request, Article $article) {
        $data = $this->validated($request, $article);
        if ($request->hasFile('cover')) $data['cover_image'] = $this->coverPath($request);
        $article->update($data);
        return back()->with('success', 'تم حفظ التعديلات.');
    }
    public function destroy(Article $article) { $article->delete(); return back()->with('success', 'تم حذف المقال.'); }
    public function move(Article $article, string $direction) {
        $other = Article::where('language', $article->language)
            ->where('sort_order', $direction === 'up' ? '<' : '>', $article->sort_order)
            ->orderBy('sort_order', $direction === 'up' ? 'desc' : 'asc')->first();
        if ($other) { [$article->sort_order, $other->sort_order] = [$other->sort_order, $article->sort_order]; $article->save(); $other->save(); }
        return back();
    }
    private function validated(Request $request, ?Article $article = null): array {
        $data = $request->validate([
            'language' => ['required', 'in:ar,en'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9-]+$/'],
            'excerpt' => ['nullable', 'string'],
            'body_text' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'is_visible' => ['nullable', 'boolean'],
            'cover' => ['nullable', 'image', 'max:5120'],
        ]);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        if (!$data['slug']) $data['slug'] = 'article-' . time();
        $exists = Article::where('language', $data['language'])->where('slug', $data['slug'])
            ->when($article, fn($q) => $q->whereKeyNot($article->id))->exists();
        if ($exists) $data['slug'] .= '-' . time();
        $data['is_visible'] = $request->boolean('is_visible');
        $data['body_html'] = ArticleBody::applyPlain($article?->body_html, $data['body_text'] ?? null, $data['title']);
        unset($data['body_text']);
        unset($data['cover']);
        return $data;
    }
    private function coverPath(Request $request): string {
        $file = $request->file('cover');
        $name = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('assets/images/ArticlesRecourses/covers'), $name);
        return '/assets/images/ArticlesRecourses/covers/' . $name;
    }
}
