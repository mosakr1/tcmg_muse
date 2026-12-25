@extends('layouts.dashboard')
@section('title', 'محتوى الموقع - المقالات - TCMG')
@section('content')
<div class="space-y-6 w-full max-w-full min-w-0">
    <div class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50">
        <h2 class="text-lg font-bold text-white">محتوى الموقع — المقالات</h2>
        <p class="text-xs text-slate-300 mt-1">إضافة وتعديل وحذف وترتيب المقالات الظاهرة في صفحة المقالات. التعديل يظهر على الموقع فورًا بعد الحفظ.</p>
        <div class="flex gap-2 mt-4">
            <a href="{{ route('cms.lawyers.index') }}" class="bg-[#172440] border border-[#283b61] rounded-md px-4 py-2 text-sm text-slate-100">المحامون</a>
            <a href="{{ route('cms.prices.index') }}" class="bg-[#172440] border border-[#283b61] rounded-md px-4 py-2 text-sm text-slate-100">الأسعار</a>
            <a href="{{ route('cms.articles.index') }}" class="bg-[#9a6b2f] rounded-md px-4 py-2 text-sm text-white font-semibold">المقالات</a>
        </div>
        @if (session('success'))<p class="text-sm text-emerald-300 mt-2">{{ session('success') }}</p>@endif
    </div>
    <div class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50">
        <h3 class="text-base font-bold text-white mb-4">إضافة مقال جديد</h3>
        @include('cms.partials.article-form', ['article' => null])
    </div>
    <div class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50">
        <h3 class="text-base font-bold text-white mb-4">المقالات الحالية ({{ $articles->count() }})</h3>
        @forelse ($articles as $article)
            <div class="border border-[#1e2d4a] rounded-lg p-4 mb-3">
                <div class="flex items-center gap-4 flex-wrap mb-3">
                    @if ($article->cover_image)<img src="{{ $article->cover_image }}" alt="" class="w-14 h-14 rounded-lg object-cover">@endif
                    <div class="flex-1 min-w-[160px]">
                        <p class="text-white font-bold text-sm" data-no-translate>{{ $article->title }}</p>
                        <p class="text-xs text-slate-300">{{ $article->language === 'en' ? 'English' : 'العربية' }} — {{ $article->published_at?->format('Y-m-d') }} @if(!$article->is_visible)<span class="text-rose-300">— مخفي من الموقع</span>@endif</p>
                    </div>
                    <form method="POST" action="{{ route('cms.articles.move', [$article, 'up']) }}">@csrf<button class="bg-[#172440] border border-[#283b61] rounded-md px-3 py-1.5 text-xs text-slate-100">↑</button></form>
                    <form method="POST" action="{{ route('cms.articles.move', [$article, 'down']) }}">@csrf<button class="bg-[#172440] border border-[#283b61] rounded-md px-3 py-1.5 text-xs text-slate-100">↓</button></form>
                    <form method="POST" action="{{ route('cms.articles.destroy', $article) }}" onsubmit="return confirm('حذف هذا المقال نهائيًا؟')">@csrf @method('DELETE')<button class="bg-rose-900/60 border border-rose-700 rounded-md px-3 py-1.5 text-xs text-rose-100">حذف</button></form>
                </div>
                @include('cms.partials.article-form', ['article' => $article])
            </div>
        @empty
            <p class="text-sm text-slate-300">لا توجد مقالات بعد. شغّل ArticlesSeeder لنقل المقالات الحالية.</p>
        @endforelse
    </div>
</div>
@endsection
