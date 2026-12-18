@extends('layouts.dashboard')

@section('title', 'نتائج البحث - TCMG')

@section('content')
<div class="max-w-5xl mx-auto space-y-5" dir="rtl">
    <div class="bg-[#121d33] border border-[#283b61] rounded-xl p-5">
        <h1 class="text-xl font-bold mb-2">نتائج البحث الشامل</h1>
        <p class="text-sm text-slate-300">عبارة البحث: <span class="font-semibold text-white">{{ $term }}</span></p>
        <p class="text-xs text-slate-400 mt-1">تظهر النتائج من الصفحات المسموح لك بالوصول إليها وضمن فرعك الحالي.</p>
    </div>
    @if ($term === '')
        <div class="text-center text-slate-400 py-12">اكتب كلمة أو رقمًا للبحث في بيانات النظام.</div>
    @elseif (count($results) === 0)
        <div class="text-center text-slate-400 py-12">لا توجد نتائج مطابقة.</div>
    @else
        <div class="space-y-3">
            @foreach ($results as $result)
                <a href="{{ $result['url'] }}" class="block bg-[#121d33] border border-[#283b61] rounded-xl p-4 hover:border-[#9a6b2f] transition">
                    <div class="flex items-center justify-between gap-3">
                        <div class="font-semibold text-white">{{ $result['title'] }}</div>
                        <span class="text-xs text-[#d7b477]">{{ $result['module'] }}</span>
                    </div>
                    @if ($result['details'] !== '')
                        <p class="text-sm text-slate-300 mt-2">{{ $result['details'] }}</p>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
