@extends('layouts.dashboard')
@section('title', 'سجل العميل - TCMG')
@section('content')
<div class="space-y-6 p-6">
    <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 p-6">
        <h2 class="text-lg font-bold text-white">سجل العميل</h2>
        <p class="text-sm text-slate-200 mt-2">{{ $client->name }} — <span dir="ltr">{{ $client->email }}</span> — <span dir="ltr">{{ $client->phone ?? '' }}</span></p>
        <a href="{{ route('clients.index') }}" class="text-sky-300 hover:underline text-xs">العودة إلى العملاء</a>
    </section>
    @foreach ([['حجوزات الاستشارات', $bookings, 'service'], ['طلبات تأسيس الشركات', $business, 'company_name'], ['طلبات الموقع', $requests, 'service']] as [$title, $rows, $field])
    <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden">
        <div class="px-6 py-4 border-b border-[#1e2d4a]/60"><h3 class="font-bold text-white">{{ $title }}</h3></div>
        <div class="overflow-x-hidden"><table class="w-full text-xs border-collapse" style="table-layout:fixed">
            <thead class="bg-[#172440] text-slate-200"><tr><th class="px-2.5 py-3 text-start">التاريخ</th><th class="px-2.5 py-3 text-start">الخدمة / الطلب</th><th class="px-2.5 py-3 text-start">الحالة</th><th class="px-2.5 py-3 text-start">التفاصيل</th></tr></thead>
            <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200">
            @forelse ($rows as $row)
                <tr class="hover:bg-[#172440]/40"><td class="px-2.5 py-3 break-words">{{ \App\Support\BookingCatalog::formatDate($row->created_at) }}@if(!empty($row->reference))<br><bdi dir="ltr">{{ $row->reference }}</bdi>@endif@if(!empty($row->consultation_at) && \App\Support\BookingCatalog::isOffice($row->service ?? null, $row->service_key ?? null))<br>الموعد: <bdi dir="ltr">{{ \App\Support\BookingCatalog::formatDate($row->consultation_at) }}</bdi>@endif</td>
                <td class="px-2.5 py-3 break-words">{{ $field === 'service' && isset($row->service_key) ? \App\Support\BookingCatalog::serviceLabel($row->service ?? null, null, $row->service_key ?? null) : \App\Support\DisplayValue::label($row->$field ?? $row->topic ?? '') }}</td>
                <td class="px-2.5 py-3 break-words">{{ $row->status ?? '' }} @if(!empty($row->payment_status)) / {{ $row->payment_status }} @endif</td>
                <td class="px-2.5 py-3 break-words">{{ \App\Support\DisplayValue::message($row->topic ?? $row->message ?? '') }} @if(!empty($row->total)) — {{ number_format($row->total) }} جنيه @endif</td></tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">لا توجد بيانات.</td></tr>
            @endforelse
            </tbody></table></div>
    </section>
    @endforeach
</div>
@endsection
