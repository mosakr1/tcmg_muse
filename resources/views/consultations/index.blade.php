@extends('layouts.dashboard')

@section('title', 'الاستشارات القانونية - TCMG')

@section('content')

    @php
        $yearlyData = $yearlyChart ?? [
            'labels' => [],
            'values' => [],
        ];

        $breakdownData = $channelBreakdown ?? [
            'labels' => ['مكتبية', 'هاتفية', 'شركات', 'عبر واتس آب'],
            'values' => [0, 0, 0, 0],
        ];

        if (!isset($consultationsList)) {
            if (isset($consultations)) {
                $consultationsList = $consultations;
            } else {
                $consultationsList = [];
                for ($i = 1; $i <= 56; $i++) {
                    $consultationsList[] = [
                        'id' => $i,
                        'consultation' => 'استشارة ١',
                        'country' => 'مصر',
                        'client' => 'N/A',
                        'department' => 'N/A',
                        'date' => 'N/A',
                        'lawyer' => 'N/A',
                    ];
                }
            }
        }

        $consultationsTotal = $consultationsTotal ?? count($consultationsList);
        $countriesList = $countries ?? ['مصر', 'السعودية', 'الإمارات'];
        $departmentsList = $consultationDepartments ?? ['قانون مدني', 'قانون تجاري وشركات', 'قانون جنائي', 'قانون عمل', 'أحوال شخصية'];
    @endphp

    <div class="space-y-6 w-full max-w-full min-w-0">

<!-- Row 1: Charts (الاستشارات القانونية على اليمين + عدد الاستشارات القانونية على الشمال) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full max-w-full min-w-0">
            <!-- Right in RTL: الاستشارات القانونية Pie Chart -->
            <section class="lg:col-span-5 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 min-w-0">
                <div dir="rtl" class="w-full flex items-start justify-between gap-4 mb-2">
                    <div class="text-right shrink-0">
                        <h2 class="text-lg font-bold text-white leading-snug">الاستشارات القانونية</h2>
                        <p class="text-xs text-slate-300 mt-0.5">آخر ١٠ أشهر</p>
                    </div>

                    @php
                        $legendItems = [
                            ['label' => 'مكتبية', 'color' => '#9a6b2f'],
                            ['label' => 'هاتفية', 'color' => '#f8fafc'],
                            ['label' => 'عبر واتس آب', 'color' => '#5b82a6'],
                            ['label' => 'شركات', 'color' => '#9e2a2b'],
                        ];
                    @endphp
                    <div class="space-y-2.5 shrink-0">
                        @foreach ($legendItems as $item)
                            <div class="flex items-center justify-end gap-2 text-[11px] font-semibold text-slate-200 leading-none">
                                <span>{{ $item['label'] }}</span>
                                <span class="w-3 h-3 rounded-full shrink-0"
                                    style="background-color: {{ $item['color'] }}"></span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative h-48 w-full mt-1">
                    <canvas id="consultationsPieChart"></canvas>
                </div>
            </section>

            <!-- Left in RTL: عدد الاستشارات القانونية Area Chart -->
            <section class="lg:col-span-7 bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 min-w-0">
                <div dir="rtl" class="w-full flex items-start justify-between mb-3">
                    <div class="text-right">
                        <h2 class="text-lg font-bold text-white leading-snug">عدد الاستشارات القانونية</h2>
                        <p class="text-xs text-slate-300 mt-0.5">في عام ٢٠٢٤</p>
                    </div>
                </div>

                <div class="relative h-52 w-full">
                    <canvas id="consultationsYearlyChart"></canvas>
                </div>
            </section>
        </div>

        {{-- حجوزات الاستشارات المدفوعة من موقع العملاء --}}
        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">حجوزات الاستشارات</h2>
                    <p class="text-xs text-slate-300 mt-1">مراجعة إيصال InstaPay وتأكيد الدفع وتغيير حالة الحجز.</p>
                </div>
                <span class="text-xs text-slate-200 bg-[#172440] border border-[#283b61] rounded-md px-2.5 py-2">{{ ($siteBookings ?? collect())->count() }} حجز</span>
            </div>
            <div class="overflow-x-hidden booking-table-scroll"><style>@media(max-width:768px){.booking-table-scroll{overflow-x:auto!important}.booking-table-scroll table{min-width:900px}}</style>
                <div dir="ltr" class="flex flex-wrap items-center gap-2.5 px-6 py-3"><select class="tcmg-entries h-9 bg-[#172440] border border-[#283b61] text-slate-200 text-xs rounded-md px-3"><option value="all">الكل</option><option value="5" selected>5</option><option value="10">10</option><option value="25">25</option><option value="50">50</option></select><input type="text" placeholder="بحث..." dir="ltr" class="tcmg-search w-56 sm:w-72 h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md px-3 focus:outline-none focus:border-[#9a6b2f]"></div>
<table class="w-full text-xs border-collapse min-w-full" style="table-layout:fixed"><colgroup><col style="width:150px"><col style="width:18%"><col style="width:18%"><col style="width:10%"><col style="width:11%"><col style="width:12%"><col style="width:16%"></colgroup>
                    <thead class="bg-[#172440] text-slate-200"><tr>
                        <th class="px-2.5 py-3 text-start whitespace-nowrap">تاريخ الحجز</th><th class="px-2.5 py-3 text-start whitespace-nowrap">العميل</th>
                        <th class="px-2.5 py-3 text-start whitespace-nowrap">الخدمة / التخصص</th><th class="px-2.5 py-3 text-start whitespace-nowrap">الإجمالي</th>
                        <th class="px-2.5 py-3 text-start whitespace-nowrap">طريقة الدفع</th><th class="px-2.5 py-3 text-start whitespace-nowrap">إيصال الدفع</th>
                        <th class="px-2.5 py-3 text-start whitespace-nowrap">الحالة والدفع</th>
                    </tr></thead>
                    <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200">
                    @forelse (($siteBookings ?? collect()) as $booking)
                        <tr id="booking-{{ $booking->id }}" class="align-top hover:bg-[#172440]/40">
                            <td class="px-2.5 py-3 text-slate-300" style="width:150px;min-width:150px;max-width:150px"><bdi dir="ltr">{{ \App\Support\BookingCatalog::formatDate($booking->created_at) }}</bdi>
                                @if (!empty($booking->reference))
                                    <br><bdi dir="ltr" class="text-slate-400">{{ $booking->reference }}</bdi>
                                @endif
                                @if (\App\Support\BookingCatalog::isOffice($booking->service ?? null, $booking->service_key ?? null) && !empty($booking->consultation_at))
                                    <br><span class="text-slate-400">الموعد: <bdi dir="ltr">{{ \App\Support\BookingCatalog::formatDate($booking->consultation_at) }}</bdi></span>
                                @endif
                            </td>
                            <td class="px-2.5 py-3 break-words"><span class="font-semibold">{{ $booking->name ?: 'غير متوفر' }}</span><br>
                                <a class="text-sky-300 hover:underline" dir="ltr" href="tel:{{ $booking->phone }}">{{ $booking->phone }}</a><br>
                                <a class="text-sky-300 hover:underline" dir="ltr" href="mailto:{{ $booking->email }}">{{ $booking->email }}</a>
                                @if (!empty($booking->topic))
                                    <br><span class="text-slate-300">{{ $booking->topic }}</span>
                                @endif
                            </td>
                            <td class="px-2.5 py-3 break-words">{{ \App\Support\BookingCatalog::serviceLabel($booking->service ?? null, null, $booking->service_key ?? null) }}<br><span class="text-slate-400">{{ \App\Support\BookingCatalog::clientTypeLabel($booking->client_type ?? null) }}@if (!empty($booking->specialty)) — {{ \App\Support\BookingCatalog::specialtyLabel($booking->specialty) }} @endif @if (!empty($booking->lawyer)) — {{ \App\Support\BookingCatalog::lawyerLabel($booking->lawyer) }} @endif</span></td>
                            <td class="px-2.5 py-3 whitespace-nowrap break-words">{{ number_format($booking->total ?? 0) }} جنيه</td>
                            <td class="px-2.5 py-3 break-words">{{ \App\Support\DisplayValue::label($booking->payment_method ?: 'غير محدد') }}</td>
                            <td class="px-2.5 py-3 break-words">
                                @if (!empty($booking->receipt))
                                    <a class="text-sky-300 hover:underline" target="_blank" rel="noopener" href="{{ route('consultations.bookings.receipt', $booking->id) }}">عرض الإيصال</a> <span class="text-slate-500">|</span> <a class="text-sky-300 hover:underline" href="{{ route('consultations.bookings.receipt', [$booking->id, 'download' => 1]) }}">تحميل</a>
                                @else
                                    <span class="text-slate-500">لا يوجد إيصال</span>
                                @endif
                            </td>
                            <td class="px-2.5 py-3 break-words">
                                <form method="POST" action="{{ route('consultations.bookings.status', $booking->id) }}" class="booking-status-form tcmg-status-live-form flex flex-col gap-2 min-w-[190px]" data-tcmg-skip>
                                    @csrf
                                    <select name="status" class="bg-[#172440] border border-[#283b61] rounded-md px-2 py-1.5 text-slate-100 w-[138px]">
                                        @foreach (['pending_payment' => 'بانتظار الدفع', 'confirmed' => 'مؤكد', 'completed' => 'مكتمل', 'cancelled' => 'ملغي'] as $value => $label)
                                            <option value="{{ $value }}" @selected(($booking->status ?? '') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <select name="payment_status" class="bg-[#172440] border border-[#283b61] rounded-md px-2 py-1.5 text-slate-100 w-[138px]">
                                        @foreach (['pending' => 'الدفع قيد المراجعة', 'confirmed' => 'تم تأكيد الدفع', 'rejected' => 'الدفع مرفوض'] as $value => $label)
                                            <option value="{{ $value }}" @selected(($booking->payment_status ?? 'pending') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-[#9a6b2f] hover:bg-[#b07f3a] text-white rounded-md px-2.5 py-1.5 font-semibold w-[138px]">حفظ الحالة</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">لا توجد حجوزات من الموقع حاليًا.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- طلبات تأسيس الشركات من موقع العملاء --}}
        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-white">طلبات تأسيس الشركات</h2>
                    <p class="text-xs text-slate-300 mt-1">متابعة طلبات أعمال وتأسيس الشركات الواردة من موقع العملاء.</p>
                </div>
                <span class="text-xs text-slate-200 bg-[#172440] border border-[#283b61] rounded-md px-2.5 py-2">{{ ($businessRegistrations ?? collect())->count() }} طلب</span>
            </div>
            <div class="overflow-x-hidden">
                <div dir="ltr" class="flex flex-wrap items-center gap-2.5 px-6 py-3"><select class="tcmg-entries h-9 bg-[#172440] border border-[#283b61] text-slate-200 text-xs rounded-md px-3"><option value="all">الكل</option><option value="5" selected>5</option><option value="10">10</option><option value="25">25</option><option value="50">50</option></select><input type="text" placeholder="بحث..." dir="ltr" class="tcmg-search w-56 sm:w-72 h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md px-3 focus:outline-none focus:border-[#9a6b2f]"></div>
<table class="w-full text-xs border-collapse min-w-full" style="table-layout:fixed"><colgroup><col style="width:15%"><col style="width:18%"><col style="width:18%"><col style="width:15%"><col style="width:18%"><col style="width:16%"></colgroup>
                    <thead class="bg-[#172440] text-slate-200"><tr>
                        <th class="px-2.5 py-3 text-start whitespace-nowrap">تاريخ الطلب</th><th class="px-2.5 py-3 text-start whitespace-nowrap">الشركة</th>
                        <th class="px-2.5 py-3 text-start whitespace-nowrap">بيانات التواصل</th><th class="px-2.5 py-3 text-start whitespace-nowrap">الدولة / القطاع</th>
                        <th class="px-2.5 py-3 text-start whitespace-nowrap">تفاصيل الطلب</th><th class="px-2.5 py-3 text-start whitespace-nowrap">الحالة</th>
                    </tr></thead>
                    <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200">
                    @forelse (($businessRegistrations ?? collect()) as $registration)
                        <tr id="business-{{ $registration->id }}" class="align-top hover:bg-[#172440]/40">
                            <td class="px-2.5 py-3 whitespace-nowrap text-slate-300 break-words">{{ $registration->created_at }}</td>
                            <td class="px-2.5 py-3 font-semibold break-words">{{ $registration->company_name ?: ($registration->name ?? 'غير متوفر') }}</td>
                            <td class="px-2.5 py-3 break-words"><a class="text-sky-300 hover:underline" dir="ltr" href="tel:{{ $registration->phone }}">{{ $registration->phone }}</a><br>
                                <a class="text-sky-300 hover:underline" dir="ltr" href="mailto:{{ $registration->email }}">{{ $registration->email }}</a></td>
                            <td class="px-2.5 py-3 break-words">{{ \App\Support\DisplayValue::label($registration->country) }}<br><span class="text-slate-400">{{ \App\Support\DisplayValue::label($registration->sector ?? $registration->industry ?? '') }} @if (!empty($registration->major)) — {{ \App\Support\DisplayValue::label($registration->major) }} @endif</span></td>
                            <td class="px-2.5 py-3 whitespace-normal min-w-[240px] break-words">{{ \App\Support\DisplayValue::message($registration->message ?: ($registration->details ?? 'لا توجد تفاصيل إضافية')) }}</td>
                            <td class="px-2.5 py-3 break-words">
                                <form method="POST" action="{{ route('consultations.business.status', $registration->id) }}" class="business-status-form tcmg-status-live-form flex flex-col gap-2 min-w-[170px]" data-tcmg-skip>
                                    @csrf
                                    <select name="status" class="bg-[#172440] border border-[#283b61] rounded-md px-2 py-1.5 text-slate-100 w-[138px]">
                                        @foreach (['new' => 'جديد', 'contacted' => 'تم التواصل', 'in_progress' => 'قيد التنفيذ', 'completed' => 'مكتمل', 'cancelled' => 'ملغي'] as $value => $label)
                                            <option value="{{ $value }}" @selected(($registration->status ?? 'new') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-[#9a6b2f] hover:bg-[#b07f3a] text-white rounded-md px-2.5 py-1.5 font-semibold w-[138px]">حفظ الحالة</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">لا توجد طلبات تأسيس شركات من الموقع حاليًا.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @if (!empty($showPublicConsultations))
            <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
                <div dir="rtl" class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-white">طلبات الاستشارة الواردة</h2>
                        <p class="text-xs text-slate-300 mt-1">طلبات الزوار غير المصنفة على فرع؛ تظهر لمدير النظام عند اختيار «الكل» فقط.</p>
                    </div>
                    <span class="text-xs text-slate-200 bg-[#172440] border border-[#283b61] rounded-md px-2.5 py-2">{{ $publicConsultations->count() }} طلب</span>
                </div>
                <div class="overflow-x-hidden">
                    <div dir="ltr" class="flex flex-wrap items-center gap-2.5 px-6 py-3"><select class="tcmg-entries h-9 bg-[#172440] border border-[#283b61] text-slate-200 text-xs rounded-md px-3"><option value="all">الكل</option><option value="5" selected>5</option><option value="10">10</option><option value="25">25</option><option value="50">50</option></select><input type="text" placeholder="بحث..." dir="ltr" class="tcmg-search w-56 sm:w-72 h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md px-3 focus:outline-none focus:border-[#9a6b2f]"></div>
<table class="w-full text-xs border-collapse min-w-full" style="table-layout:fixed"><colgroup><col style="width:144px"><col style="width:112px"><col style="width:128px"><col style="width:112px"><col style="width:112px"><col style="width:144px"></colgroup>
                        <thead class="bg-[#172440] text-slate-200">
                            <tr>
                                <th class="px-2.5 py-3 text-right break-words">تاريخ الطلب</th>
                                <th class="px-2.5 py-3 text-right break-words">الاسم</th>
                                <th class="px-2.5 py-3 text-right break-words">رقم الهاتف</th>
                                <th class="px-2.5 py-3 text-right break-words">البريد الإلكتروني</th>
                                <th class="px-2.5 py-3 text-right break-words">نوع الخدمة</th>
                                <th class="px-2.5 py-3 text-right break-words">تفاصيل الطلب</th><th class="px-2.5 py-3 text-right break-words">حالة المتابعة</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200">
                            @forelse ($publicConsultations as $publicRequest)
                                <tr id="request-{{ $publicRequest->id }}" class="align-top hover:bg-[#172440]/40">
                                    <td class="px-2.5 py-3 whitespace-nowrap text-slate-300 break-words">{{ $publicRequest->created_at }}</td>
                                    <td class="px-2.5 py-3 font-semibold break-words">{{ $publicRequest->name }}</td>
                                    <td class="px-2.5 py-3 whitespace-nowrap break-words"><a class="text-sky-300 hover:underline" dir="ltr" href="tel:{{ $publicRequest->phone }}">{{ $publicRequest->phone }}</a></td>
                                    <td class="px-2.5 py-3 break-words">
                                        @if ($publicRequest->email)
                                            <a class="text-sky-300 hover:underline" dir="ltr" href="mailto:{{ $publicRequest->email }}">{{ $publicRequest->email }}</a>
                                        @else
                                            <span class="text-slate-500">غير متوفر</span>
                                        @endif
                                    </td>
                                    <td class="px-2.5 py-3 break-words">{{ \App\Support\DisplayValue::label($publicRequest->service ?: 'غير محدد') }}</td>
                                    <td class="px-2.5 py-3 whitespace-normal min-w-[260px] break-words">{{ \App\Support\DisplayValue::message($publicRequest->message ?: 'لا توجد تفاصيل إضافية') }}</td><td class="px-2.5 py-3 break-words"><form method="POST" action="{{ route('consultations.requests.status', $publicRequest->id) }}" class="request-status-form tcmg-status-live-form flex flex-col gap-2" data-tcmg-skip>@csrf<select name="status" class="bg-[#172440] border border-[#283b61] rounded-md px-2 py-1.5 text-slate-100 w-[138px]">@foreach (['new'=>'جديد','reviewing'=>'قيد المراجعة','contacted'=>'تم التواصل','in_progress'=>'قيد التنفيذ','completed'=>'مكتمل','cancelled'=>'ملغي'] as $value=>$label)<option value="{{ $value }}" @selected(($publicRequest->status ?? 'new')===$value)>{{ $label }}</option>@endforeach</select><button type="submit" class="bg-[#9a6b2f] hover:bg-[#b07f3a] text-white rounded-md px-2.5 py-1.5 font-semibold w-[138px]">حفظ الحالة</button></form></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">لا توجد طلبات جديدة من الموقع حاليًا.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
        <!-- Row 2: الاستشارات القانونية Table -->
        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div dir="ltr" class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5 shrink-0">
                    <button type="button" onclick="window.print()"
                        class="h-8 px-4 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white text-xs font-medium transition">
                        طباعة
                    </button>
                    <button type="button" onclick="window.print()"
                        class="h-8 px-4 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white text-xs font-medium transition">
                        تحميل pdf
                    </button>
                </div>

                <h2 dir="rtl" class="text-lg font-bold text-white text-right">الاستشارات القانونية</h2>
            </div>

            <div class="p-6 space-y-5 min-w-0">
                <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="consultationsEntriesSelect" dir="rtl" aria-label="المدخلات"
                                class="h-9 appearance-none bg-[#172440] border border-[#283b61] text-slate-200 text-xs rounded-md pr-3 pl-8 focus:outline-none focus:border-[#9a6b2f]">
                                <option value="all">الكل</option>
                                <option value="5" selected>5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-300 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <div class="relative w-56 sm:w-72">
                            <input type="text" id="consultationsSearchInput" placeholder="بحث..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddConsultationBtn" title="إضافة استشارة قانونية"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedConsultationBtn" title="تعديل"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedConsultationsBtn" title="حذف المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Consultations Table -->
                <div id="consultations-table-wrapper" dir="rtl"
                    class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                    <table id="consultations-table" class="w-full text-xs border-collapse whitespace-nowrap">
                        <thead class="sticky top-0 z-10 bg-[#121d33]">
                            <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                <th class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                    <div class="flex items-center justify-start gap-2">
                                        <input type="checkbox" class="tcmg-checkbox" id="selectAllConsultations">
                                        <span>الاستشارة</span>
                                    </div>
                                </th>
                                <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">العميل</th>
                                <th class="py-3 px-2.5 text-center w-32 min-w-[128px]">قسم الاستشارة</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">قناة الاستشارة</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">التاريخ</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">المحامي</th>
                                <th class="py-3 px-1 w-full"></th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                            @foreach ($consultationsList as $consRow)
                                @php
                                    $consId = $consRow['id'] ?? $loop->index;
                                    $consDeleteUrl = isset($consRow['id']) && \Illuminate\Support\Facades\Route::has('consultations.destroy')
                                        ? route('consultations.destroy', $consRow['id'])
                                        : '';
                                    $consUpdateUrl = isset($consRow['id']) && \Illuminate\Support\Facades\Route::has('consultations.update')
                                        ? route('consultations.update', $consRow['id'])
                                        : '';
                                @endphp
                                <tr class="hover:bg-[#172440]/50 transition"
                                    data-id="{{ $consId }}"
                                    data-consultation="{{ \App\Support\DisplayValue::label($consRow['consultation'] ?? '') }}"
                                    data-country="{{ \App\Support\DisplayValue::label($consRow['country'] ?? '') }}"
                                    data-client="{{ $consRow['client'] ?? '' }}"
                                    data-department="{{ \App\Support\DisplayValue::label($consRow['department'] ?? '') }}"
                                    data-channel="{{ \App\Support\DisplayValue::label($consRow['channel'] ?? '') }}"
                                    data-date="{{ $consRow['date'] ?? '' }}"
                                    data-lawyer="{{ \App\Support\DisplayValue::label($consRow['lawyer'] ?? '') }}"
                                    data-delete-url="{{ $consDeleteUrl }}"
                                    data-booking-id="{{ $consRow['booking_id'] ?? '' }}"
                                    data-request-id="{{ $consRow['request_id'] ?? '' }}"
                                    data-update-url="{{ $consUpdateUrl }}">
                                    <td class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox consultation-row-checkbox" value="{{ $consId }}">
                                            <span class="col-consultation">{{ $consRow['consultation'] ?? '' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $consRow['country'] ?? '' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-client">
                                        {{ $consRow['client'] ?? 'N/A' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-32 min-w-[128px] col-department">
                                        {{ \App\Support\DisplayValue::label($consRow['department'] ?? 'N/A') }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-channel">
                                        {{ \App\Support\DisplayValue::label($consRow['channel'] ?? 'غير محددة') }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-date">
                                        {{ $consRow['date'] ?? 'N/A' }}</td>
                                    <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-lawyer">
                                        {{ \App\Support\DisplayValue::label($consRow['lawyer'] ?? 'N/A') }}</td>
                                    <td class="py-3 px-1 w-full"></td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="تعديل"
                                            class="edit-single-consultation-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="حذف"
                                            class="delete-single-consultation-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer: Left (Pagination) | Right (عدد النتائج) -->
                <div dir="ltr" class="pt-2 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-300">
                    <div id="consultationsPagination" class="flex items-center gap-1.5"></div>
                    <div dir="rtl"><span id="consultationsResultsCount">{{ $consultationsTotal }}</span> من النتائج</div>
                </div>
            </div>
        </section>

        <!-- Modal: إضافة / تعديل استشارة قانونية (مطابقة لحقول الجدول فقط) -->
        <div id="add-consultation-modal" dir="rtl"
            class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
            <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                    <h2 id="consultationModalTitle" class="text-xl font-bold text-white text-right">إضافة استشارة قانونية</h2>
                    <button type="button" id="closeAddConsultationBtn" title="إغلاق"
                        class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                        ✕
                    </button>
                </div>

                <form id="consultationForm" action="{{ route('consultations.store') }}" method="POST" data-tcmg-ajax data-tcmg-table="#consultations-table" data-tcmg-reset class="p-7 space-y-6">
                    @csrf
                    <input type="hidden" name="_method" id="consultationFormMethod" value="POST">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                        <!-- الاستشارة -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الاستشارة</label>
                            <input type="text" name="consultation" id="consTitleInput" required placeholder="الاستشارة"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>

                        <!-- البلد -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                            <select name="country" id="consCountryInput" required
                                class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <option value="">البلد</option>
                                @foreach ($countriesList as $countryOption)
                                    <option value="{{ $countryOption }}">{{ $countryOption }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- العميل -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">العميل</label>
                            <input type="text" name="client" id="consClientInput" placeholder="العميل"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>

                        <!-- قسم الاستشارة -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">قسم الاستشارة</label>
                            <select name="department" id="consDepartmentInput" required
                                class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <option value="">قسم الاستشارة</option>
                                @foreach ($departmentsList as $deptOpt)
                                    <option value="{{ $deptOpt }}">{{ $deptOpt }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- قناة الاستشارة: تُستخدم في الرسوم البيانية -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">قناة الاستشارة</label>
                            <select name="channel" id="consChannelInput" required
                                class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <option value="">اختر قناة الاستشارة</option>
                                <option value="مكتبية">مكتبية</option>
                                <option value="هاتفية">هاتفية</option>
                                <option value="شركات">شركات</option>
                                <option value="عبر واتس آب">عبر واتس آب</option>
                            </select>
                        </div>

                        <!-- التاريخ -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">التاريخ</label>
                            <input type="text" name="date" id="consDateInput" placeholder="DD/MM/YY"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>

                        <!-- المحامي -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">المحامي</label>
                            <input type="text" name="lawyer" id="consLawyerInput" placeholder="المحامي"
                                class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                    </div>

                    <div dir="ltr" class="flex justify-start pt-1">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition w-[138px]">
                            <span class="tcmg-save-arrow">&larr;</span>
                            <span>حفظ</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="application/json" data-tcmg-page-data="yearlyData">@json($yearlyData)</script>
    <script type="application/json" data-tcmg-page-data="breakdownData">@json($breakdownData)</script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const gridColor = 'rgba(148, 163, 184, 0.22)';
            const tickColor = '#cbd5e1';
            let activeEditConsultationRow = null;

            // 1. Yearly Consultations Area Chart
window.tcmgDataReload = function () {
                yearlyData = tcmgPageData('yearlyData');
                pieData = tcmgPageData('breakdownData');
            };
                        let yearlyData = tcmgPageData('yearlyData');
            const yearlyCanvas = document.getElementById('consultationsYearlyChart');
            if (yearlyCanvas) {
                window.tcmgChart(yearlyCanvas, function () { new Chart(yearlyCanvas, {
                    type: 'line',
                    data: {
                        labels: yearlyData.labels,
                        datasets: [{
                            label: 'عدد الاستشارات القانونية',
                            data: yearlyData.values,
                            borderColor: '#9a6b2f',
                            borderWidth: 1.5,
                            tension: 0.42,
                            fill: true,
                            backgroundColor: function (context) {
                                const { ctx, chartArea } = context.chart;
                                if (!chartArea) return 'rgba(154, 107, 47, 0.25)';
                                const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                                gradient.addColorStop(0, 'rgba(154, 107, 47, 0.42)');
                                gradient.addColorStop(1, 'rgba(154, 107, 47, 0.03)');
                                return gradient;
                            },
                            pointRadius: 0,
                            pointHoverRadius: 4,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: {
                                grid: { color: gridColor },
                                ticks: { color: tickColor, font: { family: 'Cairo', size: 11 } },
                            },
                            y: {
                                min: 0,
                                grid: { color: gridColor },
                                ticks: {
                                    color: tickColor,
                                    font: { family: 'Cairo', size: 11 },
                                },
                            },
                        },
                    },
                });
                });
            }

            // 2. Consultations Channel Pie Chart
            let pieData = tcmgPageData('breakdownData');
            const pieCanvas = document.getElementById('consultationsPieChart');
            if (pieCanvas) {
                const pieLabelPlugin = {
                    id: 'pieCalloutLabels',
                    afterDatasetsDraw(chart) {
                        const { ctx } = chart;
                        const meta = chart.getDatasetMeta(0);
                        if (!meta || !meta.data) return;

                        ctx.save();
                        ctx.font = '600 11px Cairo, sans-serif';
                        ctx.fillStyle = '#e2e8f0';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';

                        meta.data.forEach(function (arc, idx) {
                            const val = chart.data.datasets[0].data[idx];
                            const angle = (arc.startAngle + arc.endAngle) / 2;
                            const outerR = arc.outerRadius;
                            const x = arc.x + Math.cos(angle) * (outerR + 14);
                            const y = arc.y + Math.sin(angle) * (outerR + 14);
                            ctx.fillText(String(val), x, y);
                        });
                        ctx.restore();
                    },
                };

                window.tcmgChart(pieCanvas, function () { new Chart(pieCanvas, {
                    type: 'pie',
                    data: {
                        labels: pieData.labels,
                        datasets: [{
                            data: pieData.values,
                            backgroundColor: ['#9a6b2f', '#f8fafc', '#9e2a2b', '#5b82a6'],
                            borderColor: '#121d33',
                            borderWidth: 2,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        layout: {
                            padding: 22,
                        },
                        plugins: {
                            legend: { display: false },
                        },
                    },
                    plugins: [pieLabelPlugin],
                });
                });
            }

            // Modal: إضافة / تعديل استشارة قانونية
            const addConsultationModal = document.getElementById('add-consultation-modal');
            const consultationForm = document.getElementById('consultationForm');
            const openAddConsultationBtn = document.getElementById('openAddConsultationBtn');
            const editSelectedConsultationBtn = document.getElementById('editSelectedConsultationBtn');
            const closeAddConsultationBtn = document.getElementById('closeAddConsultationBtn');

            function syncOptionalSelect(selectEl, val) {
                if (!selectEl) return;
                const cleanVal = (val || '').trim();
                const exists = Array.from(selectEl.options).some(opt => opt.value === cleanVal && cleanVal !== '');
                if (cleanVal && !exists) {
                    const opt = document.createElement('option');
                    opt.value = cleanVal;
                    opt.textContent = cleanVal;
                    selectEl.appendChild(opt);
                }
                selectEl.value = (exists || cleanVal) ? cleanVal : '';
                if (!selectEl.value) {
                    selectEl.required = false;
                }
            }

            function openAddConsultationModal() {
                if (!addConsultationModal || !consultationForm) return;
                activeEditConsultationRow = null;
                document.getElementById('consultationModalTitle').textContent = 'إضافة استشارة قانونية';
                consultationForm.action = "{{ route('consultations.store') }}";
                document.getElementById('consultationFormMethod').value = 'POST';

                const titleInput = document.getElementById('consTitleInput');
                titleInput.value = '';
                titleInput.required = true;

                const countrySelect = document.getElementById('consCountryInput');
                countrySelect.value = '';
                countrySelect.required = true;

                document.getElementById('consClientInput').value = '';

                const deptSelect = document.getElementById('consDepartmentInput');
                deptSelect.value = '';
                deptSelect.required = true;

                document.getElementById('consChannelInput').value = '';
                document.getElementById('consDateInput').value = '';
                document.getElementById('consLawyerInput').value = '';

                addConsultationModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function openEditConsultationModal(row) {
                if (!row || !addConsultationModal || !consultationForm) return;
                activeEditConsultationRow = row;
                document.getElementById('consultationModalTitle').textContent = 'تعديل استشارة قانونية';

                const updateUrl = row.getAttribute('data-update-url') || '';
                if (updateUrl) {
                    consultationForm.action = updateUrl;
                }
                document.getElementById('consultationFormMethod').value = 'PUT';

                const val = (attr, cls) => row.getAttribute('data-' + attr) ?? row.querySelector('.col-' + cls)?.textContent.trim() ?? '';

                const consVal = val('consultation', 'consultation');
                const countryVal = val('country', 'country');
                const clientVal = val('client', 'client');
                const deptVal = val('department', 'department');
                const channelVal = val('channel', 'channel');
                const dateVal = val('date', 'date');
                const lawyerVal = val('lawyer', 'lawyer');

                const titleInput = document.getElementById('consTitleInput');
                titleInput.value = consVal;
                titleInput.required = consVal !== '';

                syncOptionalSelect(document.getElementById('consCountryInput'), countryVal);
                document.getElementById('consClientInput').value = clientVal === 'N/A' ? '' : clientVal;
                syncOptionalSelect(document.getElementById('consDepartmentInput'), deptVal === 'N/A' ? '' : deptVal);
                syncOptionalSelect(document.getElementById('consChannelInput'), channelVal);
                document.getElementById('consDateInput').value = dateVal === 'N/A' ? '' : dateVal;
                document.getElementById('consLawyerInput').value = lawyerVal === 'N/A' ? '' : lawyerVal;

                addConsultationModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeAddConsultationModal() {
                if (!addConsultationModal) return;
                addConsultationModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (openAddConsultationBtn) {
                openAddConsultationBtn.addEventListener('click', openAddConsultationModal);
            }

            if (editSelectedConsultationBtn) {
                editSelectedConsultationBtn.addEventListener('click', function () {
                    const checked = document.querySelector('#consultations-table .consultation-row-checkbox:checked');
                    const targetRow = checked ? checked.closest('tr') : document.querySelector('#consultations-table tbody tr');
                    openEditConsultationModal(targetRow);
                });
            }

            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.edit-single-consultation-btn');
                if (btn) openEditConsultationModal(btn.closest('tr'));
            });

            if (closeAddConsultationBtn) {
                closeAddConsultationBtn.addEventListener('click', closeAddConsultationModal);
            }

            if (addConsultationModal) {
                addConsultationModal.addEventListener('click', function (e) {
                    if (e.target === addConsultationModal) {
                        closeAddConsultationModal();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && addConsultationModal && !addConsultationModal.classList.contains('hidden')) {
                    closeAddConsultationModal();
                }
            });

            // Paginated Table + Dynamic 10-Row Scroll Rule on Consultations Table
            const table = document.getElementById('consultations-table');
            const wrapper = document.getElementById('consultations-table-wrapper');
            const searchInput = document.getElementById('consultationsSearchInput');
            const entriesSelect = document.getElementById('consultationsEntriesSelect');
            const paginationEl = document.getElementById('consultationsPagination');
            const resultsCountEl = document.getElementById('consultationsResultsCount');

            if (table && wrapper) {
                window.tcmgRefreshFns = window.tcmgRefreshFns || {};
                window.tcmgRefreshFns['#consultations-table'] = updateTable;
                let currentPage = 1;

                function getRows() {
                    return Array.from(table.querySelectorAll('tbody tr'));
                }

                function syncVerticalScroll(visibleCount, allRows) {
                    if (visibleCount > 10) {
                        const thead = table.querySelector('thead');
                        const headerHeight = thead ? thead.offsetHeight : 42;
                        const visibleRowEls = allRows.filter((r) => r.style.display !== 'none');

                        let tenRowsHeight = 0;
                        for (let i = 0; i < Math.min(10, visibleRowEls.length); i++) {
                            tenRowsHeight += visibleRowEls[i].offsetHeight;
                        }

                        wrapper.style.maxHeight = (headerHeight + tenRowsHeight + 4) + 'px';
                        wrapper.style.overflowY = 'auto';
                    } else {
                        wrapper.style.maxHeight = 'none';
                        wrapper.style.overflowY = 'visible';
                    }
                }

                function buildPageNumbers(totalPages, activePage) {
                    if (totalPages <= 9) {
                        return Array.from({ length: totalPages }, (_, idx) => idx + 1);
                    }

                    const items = [1];
                    const windowStart = Math.max(2, activePage - 2);
                    const windowEnd = Math.min(totalPages - 1, activePage + 2);

                    if (windowStart > 2) {
                        items.push('...');
                    }

                    for (let p = windowStart; p <= windowEnd; p++) {
                        items.push(p);
                    }

                    if (windowEnd < totalPages - 1) {
                        items.push('...');
                    }

                    items.push(totalPages);
                    return items;
                }

                function renderPagination(totalPages) {
                    if (!paginationEl) return;
                    paginationEl.innerHTML = '';

                    if (totalPages <= 1) return;

                    const prevBtn = document.createElement('button');
                    prevBtn.type = 'button';
                    prevBtn.className = 'p-1.5 text-slate-400 hover:text-white transition disabled:opacity-40';
                    prevBtn.setAttribute('aria-label', 'السابق');
                    prevBtn.innerHTML = '&larr;';
                    prevBtn.disabled = currentPage === 1;
                    prevBtn.addEventListener('click', function () {
                        if (currentPage > 1) {
                            currentPage--;
                            updateTable();
                        }
                    });
                    paginationEl.appendChild(prevBtn);

                    buildPageNumbers(totalPages, currentPage).forEach(function (item) {
                        if (item === '...') {
                            const dots = document.createElement('span');
                            dots.className = 'px-1 text-slate-400';
                            dots.textContent = '...';
                            paginationEl.appendChild(dots);
                            return;
                        }

                        const pageBtn = document.createElement('button');
                        pageBtn.type = 'button';
                        pageBtn.textContent = String(item);
                        pageBtn.className = item === currentPage
                            ? 'w-6 h-6 rounded bg-white text-[#0b1221] font-bold transition'
                            : 'w-6 h-6 rounded text-slate-300 hover:bg-[#172440] transition';
                        pageBtn.addEventListener('click', function () {
                            currentPage = item;
                            updateTable();
                        });
                        paginationEl.appendChild(pageBtn);
                    });

                    const nextBtn = document.createElement('button');
                    nextBtn.type = 'button';
                    nextBtn.className = 'p-1.5 text-slate-400 hover:text-white transition disabled:opacity-40';
                    nextBtn.setAttribute('aria-label', 'التالي');
                    nextBtn.innerHTML = '&rarr;';
                    nextBtn.disabled = currentPage === totalPages;
                    nextBtn.addEventListener('click', function () {
                        if (currentPage < totalPages) {
                            currentPage++;
                            updateTable();
                        }
                    });
                    paginationEl.appendChild(nextBtn);
                }

                function updateTable() {
                    const allRows = getRows();
                    const term = window.tcmgNormalizeSearchText(searchInput ? searchInput.value : '');
                    const limitVal = entriesSelect ? entriesSelect.value : '5';

                    const matchingRows = allRows.filter(function (row) {
                        return !term || window.tcmgNormalizeSearchText(row.textContent).includes(term);
                    });

                    const totalMatching = matchingRows.length;
                    if (resultsCountEl) {
                        resultsCountEl.textContent = String(totalMatching);
                    }

                    let pageSize = totalMatching || 1;
                    let totalPages = 1;

                    if (limitVal !== 'all') {
                        pageSize = Math.max(1, parseInt(limitVal, 10));
                        totalPages = Math.max(1, Math.ceil(totalMatching / pageSize));
                    }

                    if (currentPage > totalPages) {
                        currentPage = totalPages;
                    }

                    const startIdx = limitVal === 'all' ? 0 : (currentPage - 1) * pageSize;
                    const endIdx = limitVal === 'all' ? totalMatching : startIdx + pageSize;

                    let visibleCount = 0;
                    allRows.forEach(function (row) {
                        row.style.display = 'none';
                    });

                    matchingRows.forEach(function (row, idx) {
                        if (idx >= startIdx && idx < endIdx) {
                            row.style.display = '';
                            visibleCount++;
                        }
                    });

                    renderPagination(totalPages);
                    syncVerticalScroll(visibleCount, allRows);
                }

                if (searchInput) {
                    searchInput.addEventListener('input', function () {
                        currentPage = 1;
                        updateTable();
                    });
                }

                if (entriesSelect) {
                    entriesSelect.addEventListener('change', function () {
                        currentPage = 1;
                        updateTable();
                    });
                }

                const selectAllConsultations = document.getElementById('selectAllConsultations');
                if (selectAllConsultations) {
                    selectAllConsultations.addEventListener('change', function () {
                        table.querySelectorAll('.consultation-row-checkbox').forEach(function (cb) {
                            if (cb.closest('tr').style.display !== 'none') {
                                cb.checked = selectAllConsultations.checked;
                            }
                        });
                    });
                }

                async function deleteConsultationRow(row) {
                    if (!row) return;
                    const deleteUrl = row.getAttribute('data-delete-url');
                    if (deleteUrl) {
                        try {
                            const res = await fetch(deleteUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ _method: 'DELETE' })
                            });
                            if (!res.ok) throw new Error('delete failed');
                            const data = await res.json().catch(() => ({}));
                            // Live-update the linked booking row above: BOTH
                            // status fields revert without a page refresh.
                            const bookingId = data.booking_id || row.getAttribute('data-booking-id');
                            if (bookingId) {
                                const bookingRow = document.getElementById('booking-' + bookingId);
                                if (bookingRow) {
                                    const statusSel = bookingRow.querySelector('select[name="status"]');
                                    const paymentSel = bookingRow.querySelector('select[name="payment_status"]');
                                    if (statusSel) statusSel.value = data.booking_status || 'pending_payment';
                                    if (paymentSel) paymentSel.value = data.payment_status || 'pending';
                                    bookingRow.style.outline = '2px solid #c9a227';
                                    setTimeout(() => { bookingRow.style.outline = ''; }, 2000);
                                }
                            }
                            const requestId = data.request_id || row.getAttribute('data-request-id');
                            if (requestId) {
                                const requestRow = document.getElementById('request-' + requestId);
                                const requestSel = requestRow ? requestRow.querySelector('select[name="status"]') : null;
                                if (requestSel) requestSel.value = data.request_status || 'reviewing';
                            }
                            if (window.tcmgToast) window.tcmgToast(data.message || 'تم الحذف بنجاح');
                        } catch (err) {
                            console.error('Delete consultation error:', err);
                            if (window.tcmgToast) window.tcmgToast('تعذر الحذف، حاول مرة أخرى', 'error');
                            return; // keep the row; nothing was deleted
                        }
                    }
                    row.remove();
                    updateTable();
                }

                document.addEventListener('click', function (e) {
                const btn = e.target.closest('.delete-single-consultation-btn');
                if (btn) deleteConsultationRow(btn.closest('tr'));
            });

                document.getElementById('deleteSelectedConsultationsBtn')?.addEventListener('click', async function () {
                    const checkedRows = Array.from(table.querySelectorAll('.consultation-row-checkbox:checked')).map(cb => cb.closest('tr'));
                    for (const row of checkedRows) {
                        await deleteConsultationRow(row);
                    }
                });

                consultationForm?.addEventListener('submit', async function (e) {
                    if (!activeEditConsultationRow) return;
                    e.preventDefault();

                    const updated = {
                        consultation: document.getElementById('consTitleInput').value.trim(),
                        country: document.getElementById('consCountryInput').value,
                        client: document.getElementById('consClientInput').value.trim(),
                        department: document.getElementById('consDepartmentInput').value,
                        date: document.getElementById('consDateInput').value.trim(),
                        lawyer: document.getElementById('consLawyerInput').value.trim(),
                    };

                    activeEditConsultationRow.setAttribute('data-consultation', updated.consultation);
                    activeEditConsultationRow.setAttribute('data-country', updated.country);
                    activeEditConsultationRow.setAttribute('data-client', updated.client);
                    activeEditConsultationRow.setAttribute('data-department', updated.department);
                    activeEditConsultationRow.setAttribute('data-date', updated.date);
                    activeEditConsultationRow.setAttribute('data-lawyer', updated.lawyer);

                    if (activeEditConsultationRow.querySelector('.col-consultation')) activeEditConsultationRow.querySelector('.col-consultation').textContent = updated.consultation;
                    if (activeEditConsultationRow.querySelector('.col-country')) activeEditConsultationRow.querySelector('.col-country').textContent = updated.country;
                    if (activeEditConsultationRow.querySelector('.col-client')) activeEditConsultationRow.querySelector('.col-client').textContent = updated.client || 'N/A';
                    if (activeEditConsultationRow.querySelector('.col-department')) activeEditConsultationRow.querySelector('.col-department').textContent = updated.department || 'N/A';
                    if (activeEditConsultationRow.querySelector('.col-date')) activeEditConsultationRow.querySelector('.col-date').textContent = updated.date || 'N/A';
                    if (activeEditConsultationRow.querySelector('.col-lawyer')) activeEditConsultationRow.querySelector('.col-lawyer').textContent = updated.lawyer || 'N/A';

                    updateTable();

                    const targetUrl = activeEditConsultationRow.getAttribute('data-update-url') || this.getAttribute('action');
                    if (targetUrl) {
                        try {
                            const formData = new FormData(this);
                            formData.set('_method', 'PUT');
                            await fetch(targetUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                },
                                body: formData
                            });
                        } catch (err) {
                            console.error('Update consultation error:', err);
                        }
                    }

                    closeAddConsultationModal();
                });

                updateTable();
            }
        });
    </script>
<script>document.querySelectorAll('.tcmg-search').forEach(function(inp){var sec=inp.closest('section');var sel=sec.querySelector('.tcmg-entries');function run(){var term=inp.value.trim().toLowerCase();var limit=sel.value==='all'?Infinity:parseInt(sel.value);var shown=0;sec.querySelectorAll('tbody tr').forEach(function(r){var ok=(!term||r.textContent.toLowerCase().includes(term))&&shown<limit;r.style.display=ok?'':'none';if(ok)shown++;});}inp.addEventListener('input',run);sel.addEventListener('change',run);run();});</script>
<script>
document.querySelectorAll('.booking-status-form').forEach(function (form) {
    var statusSel = form.querySelector('select[name="status"]');
    var paymentSel = form.querySelector('select[name="payment_status"]');
    if (!statusSel || !paymentSel) return;
    // Live sync mirroring the server: confirming either field confirms
    // the other instantly (no refresh); reverting either reverts the other.
    statusSel.addEventListener('change', function () {
        if (statusSel.value === 'confirmed' || statusSel.value === 'completed') {
            paymentSel.value = 'confirmed';
        } else {
            paymentSel.value = 'pending';
        }
    });
    paymentSel.addEventListener('change', function () {
        if (paymentSel.value === 'confirmed') {
            if (statusSel.value !== 'completed') statusSel.value = 'confirmed';
        } else {
            statusSel.value = 'pending_payment';
        }
    });
});
</script>

<script>
// Save status without a page refresh: AJAX submit, toast, and the
// consultations table updates live when a booking row is added/removed.
(function () {
    function refreshConsultationsTable() {
        var input = document.getElementById('consultationsSearchInput');
        if (input) input.dispatchEvent(new Event('input', { bubbles: true }));
    }
    function cell(cls, text) {
        var td = document.createElement('td');
        td.className = cls;
        td.textContent = text || 'N/A';
        return td;
    }
    function iconBtn(cls, title, path) {
        var td = document.createElement('td');
        td.className = 'py-3 px-1.5 text-center w-12 min-w-[48px]';
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.title = title;
        btn.className = cls;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="' + path + '"/></svg>';
        td.appendChild(btn);
        return td;
    }
    function buildConsultationRow(c) {
        var tr = document.createElement('tr');
        tr.className = 'hover:bg-[#172440]/50 transition';
        tr.setAttribute('data-id', c.id);
        tr.setAttribute('data-consultation', c.consultation || '');
        tr.setAttribute('data-country', c.country || '');
        tr.setAttribute('data-client', c.client || '');
        tr.setAttribute('data-department', c.department || '');
        tr.setAttribute('data-channel', c.channel || '');
        tr.setAttribute('data-date', c.date || '');
        tr.setAttribute('data-lawyer', c.lawyer || '');
        tr.setAttribute('data-delete-url', c.delete_url || '');
        tr.setAttribute('data-booking-id', c.booking_id || '');
        tr.setAttribute('data-request-id', c.request_id || '');
        tr.setAttribute('data-update-url', c.update_url || '');
        var first = document.createElement('td');
        first.className = 'py-3 px-2.5 text-right w-36 min-w-[144px]';
        var wrap = document.createElement('div');
        wrap.className = 'flex items-center justify-start gap-2';
        var cb = document.createElement('input');
        cb.type = 'checkbox';
        cb.className = 'tcmg-checkbox consultation-row-checkbox';
        cb.value = c.id;
        var span = document.createElement('span');
        span.className = 'col-consultation';
        span.textContent = c.consultation || '';
        wrap.appendChild(cb); wrap.appendChild(span); first.appendChild(wrap);
        tr.appendChild(first);
        tr.appendChild(cell('py-3 px-2.5 text-center w-24 min-w-[96px] col-country', c.country));
        tr.appendChild(cell('py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-client', c.client));
        tr.appendChild(cell('py-3 px-2.5 text-center font-mono text-[11px] w-32 min-w-[128px] col-department', c.department));
        tr.appendChild(cell('py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-channel', c.channel || 'غير محددة'));
        tr.appendChild(cell('py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-date', c.date));
        tr.appendChild(cell('py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-lawyer', c.lawyer));
        var spacer = document.createElement('td');
        spacer.className = 'py-3 px-1 w-full';
        tr.appendChild(spacer);
        tr.appendChild(iconBtn('edit-single-consultation-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition', 'تعديل', 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'));
        tr.appendChild(iconBtn('delete-single-consultation-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition', 'حذف', 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16'));
        return tr;
    }
    function syncConsultationRow(data) {
        var tbody = document.querySelector('#consultations-table tbody');
        if (!tbody || (!data.booking_id && !data.request_id)) return;
        var key = data.booking_id ? 'data-booking-id' : 'data-request-id';
        var keyVal = data.booking_id || data.request_id;
        var existing = tbody.querySelector('tr[' + key + '="' + keyVal + '"]');
        if (data.consultation) {
            if (!existing) {
                var row = buildConsultationRow(data.consultation);
                tbody.insertBefore(row, tbody.firstElementChild);
                row.style.outline = '2px solid #c9a227';
                setTimeout(function () { row.style.outline = ''; }, 2000);
            }
        } else if (existing) {
            existing.remove();
        } else {
            return;
        }
        refreshConsultationsTable();
    }
    document.querySelectorAll('.tcmg-status-live-form').forEach(function (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            var button = form.querySelector('[type="submit"]');
            if (button) { button.disabled = true; button.classList.add('opacity-60'); }
            try {
                var meta = document.querySelector('meta[name="csrf-token"]');
                var res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': meta ? meta.getAttribute('content') : '',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: new FormData(form),
                    credentials: 'same-origin'
                });
                var data = await res.json().catch(function () { return null; });
                if (!res.ok) throw new Error((data && data.message) || 'save failed');
                var statusSel = form.querySelector('select[name="status"]');
                var paymentSel = form.querySelector('select[name="payment_status"]');
                if (statusSel && data.status) statusSel.value = data.status;
                if (paymentSel && data.payment_status) paymentSel.value = data.payment_status;
                if (form.classList.contains('booking-status-form') || form.classList.contains('request-status-form')) syncConsultationRow(data);
                if (window.tcmgToast) window.tcmgToast(data.message || 'تم الحفظ بنجاح');
            } catch (err) {
                if (window.tcmgToast) window.tcmgToast('تعذر الحفظ، حاول مرة أخرى', 'error');
            } finally {
                if (button) { button.disabled = false; button.classList.remove('opacity-60'); }
            }
        });
    });
})();
</script>
@endpush
