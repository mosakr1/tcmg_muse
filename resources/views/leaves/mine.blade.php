@extends('layouts.dashboard')
@section('title', 'طلب الإجازة - TCMG')
@section('content')
<div class="max-w-5xl mx-auto space-y-6" dir="rtl">
    <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 p-6 space-y-5">
        <div>
            <h1 class="text-lg font-bold text-white">طلب إجازة</h1>
            <p class="text-xs text-slate-400 mt-1">قدّم طلبك وتابع حالته. لن تتمكن من الاطلاع على طلبات الموظفين الآخرين.</p>
        </div>
        <form method="POST" action="{{ route('leaves.request') }}" data-tcmg-ajax data-tcmg-table="#my-requests-table" data-tcmg-reset class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div><label class="block text-xs text-white mb-2">الاسم</label><input disabled value="{{ auth()->user()->name }}" class="w-full h-11 rounded-md px-3 text-xs bg-slate-200 text-slate-700"></div>
            <div><label class="block text-xs text-white mb-2">نوع الإجازة</label><select name="leave_type" required class="w-full h-11 rounded-md px-3 text-xs bg-white text-slate-900"><option value="">اختر النوع</option>@foreach (['إجازة سنوية','إجازة عارضة','إجازة مرضية','إجازة بدون راتب'] as $type)<option value="{{ $type }}">{{ $type }}</option>@endforeach</select></div>
            <div><label class="block text-xs text-white mb-2">تاريخ بداية الإجازة</label><input type="date" name="start_date" required min="{{ now()->toDateString() }}" class="w-full h-11 rounded-md px-3 text-xs bg-white text-slate-900"></div>
            <div><label class="block text-xs text-white mb-2">المدة بالأيام</label><input type="number" name="duration_days" min="1" max="365" required class="w-full h-11 rounded-md px-3 text-xs bg-white text-slate-900"></div>
            <div class="md:col-span-2"><label class="block text-xs text-white mb-2">ملاحظات / سبب الطلب</label><textarea name="request_note" rows="3" class="w-full rounded-md p-3 text-xs bg-white text-slate-900"></textarea></div>
            <div class="md:col-span-2"><button class="px-5 py-2.5 rounded-md bg-[#9a6b2f] text-white text-sm font-semibold">إرسال طلب الإجازة</button></div>
        </form>
    </section>
    <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 p-6 space-y-4">
        <h2 class="text-base font-bold text-white">طلباتي السابقة</h2>
        <div class="overflow-x-auto"><table id="my-requests-table" class="w-full text-xs text-slate-200 text-right"><thead><tr class="border-b border-[#283b61]"><th class="p-3">نوع الإجازة</th><th class="p-3">تاريخ البداية</th><th class="p-3">المدة</th><th class="p-3">الحالة</th><th class="p-3">ملاحظات الإدارة</th></tr></thead><tbody>
        @forelse ($requests as $item)<tr data-id="{{ $item['id'] ?? '' }}" class="border-b border-[#1e2d4a]/60"><td class="p-3">{{ $item['leave_type'] ?? $item['leave'] ?? '—' }}</td><td class="p-3">{{ $item['start_date'] ?? '—' }}</td><td class="p-3">{{ $item['duration_days'] ?? '—' }} يوم</td><td class="p-3">{{ $item['status'] ?? 'قيد المراجعة' }}</td><td class="p-3">{{ $item['decision_note'] ?? '—' }}</td></tr>
        @empty<tr><td colspan="5" class="p-5 text-center text-slate-400">لا توجد طلبات إجازة حتى الآن.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</div>
@endsection
