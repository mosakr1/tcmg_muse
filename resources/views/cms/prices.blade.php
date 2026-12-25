@extends('layouts.dashboard')

@section('title', 'محتوى الموقع - الأسعار - TCMG')

@section('content')
<div class="space-y-6 w-full max-w-full min-w-0">
    <div class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50">
        <h2 class="text-lg font-bold text-white">محتوى الموقع — الأسعار</h2>
        <p class="text-xs text-slate-300 mt-1">تعديل أسعار الاستشارات وتأسيس الشركات ونسبة الضريبة. التعديل يظهر على الموقع وفي الحجز فورًا بعد الحفظ.</p>
        <div class="flex gap-2 mt-4">
            <a href="{{ route('cms.lawyers.index') }}" class="bg-[#172440] border border-[#283b61] rounded-md px-4 py-2 text-sm text-slate-100">المحامون</a>
            <a href="{{ route('cms.prices.index') }}" class="bg-[#9a6b2f] rounded-md px-4 py-2 text-sm text-white font-semibold">الأسعار</a>
            <a href="{{ route('cms.articles.index') }}" class="bg-[#172440] border border-[#283b61] rounded-md px-4 py-2 text-sm text-slate-100">المقالات</a>
        </div>
        @if (session('success'))
            <p class="text-sm text-emerald-300 mt-2">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <p class="text-sm text-rose-300 mt-2">{{ $errors->first() }}</p>
        @endif
    </div>

    <div class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50">
        <form method="POST" action="{{ route('cms.prices.update') }}" class="space-y-4">
            @csrf
            @foreach ($prices as $key => $row)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end border border-[#1e2d4a] rounded-lg p-4">
                    <p class="text-white font-bold text-sm">{{ $row['label_ar'] }} <span class="text-slate-400 font-normal">/ {{ $row['label_en'] }}</span></p>
                    <div>
                        <label class="block text-xs text-slate-300 mb-1">السعر قبل الخصم (جنيه)</label>
                        <input type="number" min="0" name="prices[{{ $key }}][old_price]" value="{{ old("prices.$key.old_price", $row['old_price']) }}" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-sm text-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-300 mb-1">السعر الحالي (جنيه) *</label>
                        <input type="number" min="0" required name="prices[{{ $key }}][price]" value="{{ old("prices.$key.price", $row['price']) }}" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-sm text-slate-100">
                    </div>
                </div>
            @endforeach
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end border border-[#1e2d4a] rounded-lg p-4">
                <p class="text-white font-bold text-sm">الضريبة</p>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">نسبة الضريبة (%) *</label>
                    <input type="number" min="0" max="100" step="0.01" required name="tax_percent" value="{{ old('tax_percent', $taxPercent) }}" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-sm text-slate-100">
                </div>
                <button type="submit" class="bg-[#9a6b2f] hover:bg-[#b07f3a] text-white rounded-md px-5 py-2 text-sm font-semibold">حفظ الأسعار</button>
            </div>
        </form>
    </div>
</div>
@endsection
