@extends('layouts.dashboard')

@section('title', 'محتوى الموقع - المحامون - TCMG')

@section('content')
<div class="space-y-6 w-full max-w-full min-w-0">
    <div class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50">
        <h2 class="text-lg font-bold text-white">محتوى الموقع — المحامون</h2>
        <p class="text-xs text-slate-300 mt-1">إضافة وتعديل وحذف وترتيب المحامين الظاهرين في صفحة خبراؤنا. التعديل يظهر على الموقع فورًا بعد الحفظ.</p>
        <div class="flex gap-2 mt-4">
            <a href="{{ route('cms.lawyers.index') }}" class="bg-[#9a6b2f] rounded-md px-4 py-2 text-sm text-white font-semibold">المحامون</a>
            <a href="{{ route('cms.prices.index') }}" class="bg-[#172440] border border-[#283b61] rounded-md px-4 py-2 text-sm text-slate-100">الأسعار</a>
            <a href="{{ route('cms.articles.index') }}" class="bg-[#172440] border border-[#283b61] rounded-md px-4 py-2 text-sm text-slate-100">المقالات</a>
        </div>
        @if (session('success'))
            <p class="text-sm text-emerald-300 mt-2">{{ session('success') }}</p>
        @endif
    </div>

    <div class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50">
        <h3 class="text-base font-bold text-white mb-4">إضافة محامٍ جديد</h3>
        @include('cms.partials.lawyer-form', ['lawyer' => null])
    </div>

    <div class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50">
        <h3 class="text-base font-bold text-white mb-4">المحامون الحاليون ({{ $lawyers->count() }})</h3>
        @forelse ($lawyers as $lawyer)
            <div class="border border-[#1e2d4a] rounded-lg p-4 mb-3">
                <div class="flex items-center gap-4 flex-wrap">
                    @if ($lawyer->photo)
                        <img src="{{ $lawyer->photo }}" alt="{{ $lawyer->name_ar }}" class="w-14 h-14 rounded-lg object-cover">
                    @endif
                    <div class="flex-1 min-w-[160px]">
                        <p class="text-white font-bold text-sm">{{ $lawyer->name_ar }} @if($lawyer->name_en)<span class="text-slate-400 font-normal">/ {{ $lawyer->name_en }}</span>@endif</p>
                        <p class="text-xs text-slate-300">{{ $lawyer->title_ar }} @if(!$lawyer->is_active)<span class="text-rose-300">— مخفي من الموقع</span>@endif</p>
                    </div>
                    <form method="POST" action="{{ route('cms.lawyers.move', [$lawyer, 'up']) }}">@csrf<button class="bg-[#172440] border border-[#283b61] rounded-md px-3 py-1.5 text-xs text-slate-100" title="لأعلى">↑</button></form>
                    <form method="POST" action="{{ route('cms.lawyers.move', [$lawyer, 'down']) }}">@csrf<button class="bg-[#172440] border border-[#283b61] rounded-md px-3 py-1.5 text-xs text-slate-100" title="لأسفل">↓</button></form>
                    <form method="POST" action="{{ route('cms.lawyers.destroy', $lawyer) }}" onsubmit="return confirm('حذف هذا المحامي نهائيًا؟')">
                        @csrf @method('DELETE')
                        <button class="bg-rose-900/60 border border-rose-700 rounded-md px-3 py-1.5 text-xs text-rose-100">حذف</button>
                    </form>
                </div>
                <details class="mt-3">
                    <summary class="text-xs text-sky-300 cursor-pointer">تعديل البيانات</summary>
                    <div class="mt-3">@include('cms.partials.lawyer-form', ['lawyer' => $lawyer])</div>
                </details>
            </div>
        @empty
            <p class="text-sm text-slate-300">لا يوجد محامون في الداتا بيز بعد. شغّل أمر التهيئة المذكور في تقرير التسليم، وحتى ذلك الحين الموقع يعرض البيانات الحالية كما هي.</p>
        @endforelse
    </div>
</div>
@endsection
