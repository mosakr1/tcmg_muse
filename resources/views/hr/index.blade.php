@extends('layouts.dashboard')

@section('title', 'الموارد البشرية - TCMG')

@section('content')

    @php
        $effectivenessData = $effectivenessChart ?? [
            'labels' => [],
            'values' => [],
        ];

        if (!isset($attendanceList)) {
            if (isset($attendanceRecords)) {
                $attendanceList = $attendanceRecords;
            } else {
                $attendanceList = [];
                for ($i = 1; $i <= 56; $i++) {
                    $attendanceList[] = [
                        'id' => $i,
                        'employee' => 'موظف ١',
                        'country' => 'مصر',
                        'role' => 'N/A',
                        'day' => 'N/A',
                        'time' => 'N/A',
                        'status' => $i % 2 === 1 ? 'حضور' : 'انصراف',
                    ];
                }
            }
        }

        if (!isset($employeesList)) {
            if (isset($employees)) {
                $employeesList = $employees;
            } else {
                $employeesList = [];
                for ($i = 1; $i <= 56; $i++) {
                    $employeesList[] = [
                        'id' => $i,
                        'name' => 'موظف ١',
                        'country' => 'مصر',
                        'role' => 'N/A',
                        'effectiveness' => 'N/A',
                        'salary' => 'N/A',
                    ];
                }
            }
        }

        $hrTotal = $hrTotal ?? count($employeesList);
        $countriesList = $countries ?? ['مصر', 'السعودية', 'الإمارات'];
        $rolesList = $roles ?? ['محامي', 'مستشار قانوني', 'موظف إداري', 'محاسب', 'سكرتارية'];
        $attendanceStatuses = $attendanceStatusOptions ?? ['حضور', 'انصراف'];
    @endphp

        <div class="space-y-6 w-full max-w-full min-w-0">
<!-- Row 1: فاعلية الموارد البشرية Area Chart -->
            <section class="bg-[#121d33] rounded-xl p-5 border border-[#1e2d4a]/50 w-full max-w-full min-w-0">
                <div dir="rtl" class="w-full flex items-start justify-between mb-3">
                    <div class="text-right">
                        <h2 class="text-lg font-bold text-white leading-snug">فاعلية الموارد البشرية</h2>
                        <p class="text-xs text-slate-300 mt-0.5">آخر ١٠ أشهر</p>
                    </div>
                </div>

                <div class="relative h-56 w-full">
                    <canvas id="hrEffectivenessAreaChart"></canvas>
                </div>
            </section>

            <!-- Row 2: تسجيل الحضور و الانصراف -->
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

                    <h2 dir="rtl" class="text-lg font-bold text-white text-right">تسجيل الحضور و الانصراف</h2>
                </div>

                <div class="p-6 space-y-5 min-w-0">
                    <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                    <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <div class="relative">
                                <select id="attendanceEntriesSelect" dir="rtl" aria-label="المدخلات"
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
                                <input type="text" id="attendanceSearchInput" placeholder="بحث..." dir="ltr"
                                    class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                                <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" title="إضافة"
                                id="openAddAttendanceBtn" class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>

                            <button type="button" id="editSelectedAttendanceBtn" title="تعديل"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>

                            <button type="button" id="deleteSelectedAttendanceBtn" title="حذف المحدد"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Attendance Table -->
                    <div id="attendance-table-wrapper" dir="rtl"
                        class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                        <table id="attendance-table" class="w-full text-xs border-collapse whitespace-nowrap">
                            <thead class="sticky top-0 z-10 bg-[#121d33]">
                                <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                    <th class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox" id="selectAllAttendance">
                                            <span>الموظف/ة</span>
                                        </div>
                                    </th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الدور</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">اليوم</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الساعة</th>
                                    <th class="py-3 px-2.5 text-center w-32 min-w-[128px]">الحالة</th>
                                    <th class="py-3 px-1 w-full"></th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                                @foreach ($attendanceList as $attRow)
                                    @php
                                        $attId = $attRow['id'] ?? $loop->index;
                                        $attStatus = $attRow['status'] ?? 'انصراف';
                                        $isPresent = $attStatus === 'حضور';
                                        $attDeleteUrl = isset($attRow['id']) && \Illuminate\Support\Facades\Route::has('attendance.destroy')
                                            ? route('attendance.destroy', $attRow['id'])
                                            : '';
                                        $attUpdateUrl = isset($attRow['id']) && \Illuminate\Support\Facades\Route::has('attendance.update')
                                            ? route('attendance.update', $attRow['id'])
                                            : '';
                                    @endphp
                                    <tr class="hover:bg-[#172440]/50 transition"
                                        data-id="{{ $attId }}"
                                        data-employee="{{ $attRow['employee'] ?? '' }}"
                                        data-country="{{ $attRow['country'] ?? '' }}"
                                        data-role="{{ $attRow['role'] ?? '' }}"
                                        data-day="{{ $attRow['day'] ?? '' }}"
                                        data-time="{{ $attRow['time'] ?? '' }}"
                                        data-status="{{ $attStatus }}"
                                        data-delete-url="{{ $attDeleteUrl }}"
                                        data-update-url="{{ $attUpdateUrl }}">
                                        <td class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                            <div class="flex items-center justify-start gap-2">
                                                <input type="checkbox" class="tcmg-checkbox attendance-row-checkbox" value="{{ $attId }}">
                                                <span class="col-employee">{{ $attRow['employee'] ?? '' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $attRow['country'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-role">
                                            {{ $attRow['role'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-day">
                                            {{ $attRow['day'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-time">
                                            {{ $attRow['time'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-2.5 text-center w-32 min-w-[128px] col-status">
                                            <span
                                                class="attendance-status-badge inline-flex items-center justify-center min-w-[78px] px-4 py-1 rounded-[4px] font-semibold text-[11px] {{ $isPresent ? 'bg-white text-[#0b1221]' : 'bg-[#172440] text-slate-200 border border-[#283b61]' }}">
                                                {{ $attStatus }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-1 w-full"></td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="تعديل"
                                                class="edit-single-attendance-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                        </td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="حذف"
                                                class="delete-single-attendance-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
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
                        <div id="attendancePagination" class="flex items-center gap-1.5"></div>
                        <div dir="rtl"><span id="attendanceResultsCount">{{ count($attendanceList) }}</span> من النتائج</div>
                    </div>
                </div>
            </section>

            <!-- Row 3: قائمة الموارد البشرية -->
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

                    <h2 dir="rtl" class="text-lg font-bold text-white text-right">قائمة الموارد البشرية</h2>
                </div>

                <div class="p-6 space-y-5 min-w-0">
                    <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                    <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <div class="relative">
                                <select id="employeesEntriesSelect" dir="rtl" aria-label="المدخلات"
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
                                <input type="text" id="employeesSearchInput" placeholder="بحث..." dir="ltr"
                                    class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                                <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" id="openAddHrBtn" title="إضافة موظف/محامي"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>

                            <button type="button" id="editSelectedEmployeeBtn" title="تعديل"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>

                            <button type="button" id="deleteSelectedEmployeesBtn" title="حذف المحدد"
                                class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Employees Table -->
                    <div id="employees-table-wrapper" dir="rtl"
                        class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                        <table id="employees-table" class="w-full text-xs border-collapse whitespace-nowrap">
                            <thead class="sticky top-0 z-10 bg-[#121d33]">
                                <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                    <th class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox" id="selectAllEmployees">
                                            <span>الموظف/ة</span>
                                        </div>
                                    </th>
                                    <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الدور</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الفاعلية</th>
                                    <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">المرتب</th>
                                    <th class="py-3 px-1 w-full"></th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                    <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                                @foreach ($employeesList as $empRow)
                                    @php
                                        $empId = $empRow['id'] ?? $loop->index;
                                        $empDeleteUrl = isset($empRow['id']) && \Illuminate\Support\Facades\Route::has('hr.destroy')
                                            ? route('hr.destroy', $empRow['id'])
                                            : '';
                                        $empUpdateUrl = isset($empRow['id']) && \Illuminate\Support\Facades\Route::has('hr.update')
                                            ? route('hr.update', $empRow['id'])
                                            : '';
                                    @endphp
                                    <tr class="hover:bg-[#172440]/50 transition"
                                        data-id="{{ $empId }}"
                                        data-name="{{ $empRow['name'] ?? '' }}"
                                        data-country="{{ $empRow['country'] ?? '' }}"
                                        data-role="{{ $empRow['role'] ?? '' }}"
                                        data-effectiveness="{{ $empRow['effectiveness'] ?? '' }}"
                                        data-salary="{{ $empRow['salary'] ?? '' }}"
                                        data-delete-url="{{ $empDeleteUrl }}"
                                        data-update-url="{{ $empUpdateUrl }}">
                                        <td class="py-3 px-2.5 text-right w-36 min-w-[144px]">
                                            <div class="flex items-center justify-start gap-2">
                                                <input type="checkbox" class="tcmg-checkbox employee-row-checkbox" value="{{ $empId }}">
                                                <span class="col-name">{{ $empRow['name'] ?? '' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-2.5 text-center w-24 min-w-[96px] col-country">{{ $empRow['country'] ?? '' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-role">
                                            {{ $empRow['role'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-effectiveness">
                                            {{ $empRow['effectiveness'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px] col-salary">
                                            {{ $empRow['salary'] ?? 'N/A' }}</td>
                                        <td class="py-3 px-1 w-full"></td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="تعديل"
                                                class="edit-single-employee-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                        </td>
                                        <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                            <button type="button" title="حذف"
                                                class="delete-single-employee-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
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
                        <div id="employeesPagination" class="flex items-center gap-1.5"></div>
                        <div dir="rtl"><span id="employeesResultsCount">{{ $hrTotal }}</span> من النتائج</div>
                    </div>
                </div>
            </section>


            <!-- طلبات التوظيف والتدريب -->
            <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
                <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                    <h2 class="text-lg font-bold text-white text-right">طلبات التوظيف والتدريب</h2>
                    <span class="text-xs text-slate-300">{{ count($siteApplications ?? []) }} طلب</span>
                </div>
                <div class="p-6 space-y-4 min-w-0">

                    <div dir="ltr" class="flex flex-wrap items-center gap-2.5">
                        <select data-site-entries="applications" dir="rtl" aria-label="المدخلات" class="h-9 bg-[#172440] border border-[#283b61] text-slate-200 text-xs rounded-md px-3 focus:outline-none focus:border-[#9a6b2f]">
                            <option value="all">الكل</option><option value="5" selected>5</option><option value="10">10</option><option value="25">25</option><option value="50">50</option>
                        </select>
                        <input type="text" data-site-search="applications" placeholder="بحث..." dir="ltr" class="w-56 sm:w-72 h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md px-3 focus:outline-none focus:border-[#9a6b2f]">
                    </div>
                    <div class="w-full overflow-x-hidden border border-[#1e2d4a]/50 rounded-lg">
                        <table class="w-full text-xs border-collapse" style="table-layout:fixed">
                            <colgroup><col style="width:15%"><col style="width:18%"><col style="width:18%"><col style="width:15%"><col style="width:12%"><col style="width:22%"></colgroup>
                            <thead class="bg-[#172440] text-slate-200"><tr>
                                <th class="py-3 px-2.5 text-start">تاريخ الطلب</th><th class="py-3 px-2.5 text-start">المتقدم</th>
                                <th class="py-3 px-2.5 text-start">الوظيفة / المكتب</th><th class="py-3 px-2.5 text-start">بيانات التواصل</th>
                                <th class="py-3 px-2.5 text-start">السيرة الذاتية</th><th class="py-3 px-2.5 text-start">الحالة</th>
                            </tr></thead>
                            <tbody>
                            @forelse (($siteApplications ?? []) as $app)
                                <tr id="request-{{ $app->id }}" data-site-row="applications" class="border-b border-[#1e2d4a]/60 text-slate-200 align-top">
                                    <td class="py-3 px-2.5 break-words">{{ $app->created_at }}</td>
                                    <td class="py-3 px-2.5 break-words">{{ $app->name }}<br><span class="text-slate-400">{{ \App\Support\DisplayValue::label($app->service) }}</span></td>
                                    <td class="py-3 px-2.5 break-words">{{ \App\Support\DisplayValue::label($app->fields['الوظيفة'] ?? '-') }}<br><span class="text-slate-400">{{ \App\Support\DisplayValue::label($app->fields['المكتب'] ?? '') }}</span></td>
                                    <td class="py-3 px-2.5 break-words">{{ $app->phone }}<br>{{ $app->email }}</td>
                                    <td class="py-3 px-2.5 break-words">@if(!empty($app->fields['cv_path']))<a class="text-sky-300 hover:underline" href="{{ route('hr.applications.cv', $app->id) }}" target="_blank" rel="noopener">عرض</a> <span class="text-slate-500">|</span> <a class="text-sky-300 hover:underline" href="{{ route('hr.applications.cv', [$app->id, 'download' => 1]) }}">تحميل</a>@else لا توجد سيرة ذاتية @endif</td>
                                    <td class="py-3 px-2.5">
                                        <form method="POST" action="{{ route('hr.applications.status', $app->id) }}" class="space-y-2">@csrf
                                            <select name="status" class="bg-[#172440] border border-[#283b61] rounded-md px-2 py-1.5 text-slate-100 w-[138px]">
                                                @foreach (['new'=>'جديد','reviewing'=>'قيد المراجعة','interview'=>'مقابلة','accepted'=>'مقبول','rejected'=>'مرفوض'] as $value=>$label)
                                                    <option value="{{ $value }}" @selected(($app->status ?? 'new') === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="bg-[#9a6b2f] hover:bg-[#b07f3a] text-white rounded-md px-2.5 py-1.5 font-semibold w-[138px]">حفظ الحالة</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">لا توجد طلبات توظيف أو تدريب حاليًا.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Modal 1: تعديل سجل حضور و انصراف (خاص بجدول الحضور والانصراف فقط) -->
            <div id="attendance-edit-modal" dir="rtl"
                class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
                <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                    <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                        <h2 id="attendanceModalTitle" class="text-xl font-bold text-white text-right">إضافة سجل حضور و انصراف</h2>
                        <button type="button" id="closeAttendanceEditBtn" title="إغلاق"
                            class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                            ✕
                        </button>
                    </div>

                    <form id="attendanceEditForm" action="{{ route('attendance.store') }}" method="POST" data-tcmg-ajax data-tcmg-table="#attendance-table" data-tcmg-reset class="p-7 space-y-6">
                        @csrf
                        <input type="hidden" name="_method" id="attendanceFormMethod" value="POST">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                            <!-- الموظف/ة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الموظف/ة</label>
                                <input type="text" name="employee" id="attEmployeeInput" placeholder="الموظف/ة" required
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- البلد -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                                <select name="country" id="attCountryInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">البلد</option>
                                    @foreach ($countriesList as $countryOption)
                                        <option value="{{ $countryOption }}">{{ $countryOption }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- الدور -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الدور</label>
                                <select name="role" id="attRoleInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الدور</option>
                                    @foreach ($rolesList as $roleOption)
                                        <option value="{{ $roleOption }}">{{ $roleOption }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- اليوم -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">اليوم</label>
                                <input type="text" name="day" id="attDayInput" type="date" required placeholder="اليوم"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- الساعة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الساعة</label>
                                <input type="text" name="time" id="attTimeInput" type="time" required placeholder="الساعة"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- الحالة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الحالة</label>
                                <select name="status" id="attStatusInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الحالة</option>
                                    @foreach ($attendanceStatuses as $attSt)
                                        <option value="{{ $attSt }}">{{ $attSt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div dir="ltr" class="flex justify-start pt-2">
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition">
                                <span class="tcmg-save-arrow">&larr;</span>
                                <span>حفظ</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal 2: إضافة / تعديل موظف/محامي (خاص بقائمة الموارد البشرية فقط) -->
            <div id="add-hr-modal" dir="rtl"
                class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
                <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                    <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                        <h2 id="hrModalTitle" class="text-xl font-bold text-white text-right">إضافة موظف/محامي</h2>
                        <button type="button" id="closeAddHrBtn" title="إغلاق"
                            class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                            ✕
                        </button>
                    </div>

                    <form id="hrForm" action="{{ route('hr.store') }}" method="POST" data-tcmg-ajax data-tcmg-table="#employees-table" data-tcmg-reset class="p-7 space-y-6">
                        @csrf
                        <input type="hidden" name="_method" id="hrFormMethod" value="POST">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                            <!-- الموظف/ة -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الموظف/ة</label>
                                <input type="text" name="name" id="hrNameInput" required placeholder="الموظف/ة"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- البلد -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                                <select name="country" id="hrCountryInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">البلد</option>
                                    @foreach ($countriesList as $countryOption)
                                        <option value="{{ $countryOption }}">{{ $countryOption }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- الدور -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الدور</label>
                                <select name="role" id="hrRoleInput" required
                                    class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الدور</option>
                                    @foreach ($rolesList as $roleOption)
                                        <option value="{{ $roleOption }}">{{ $roleOption }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- الفاعلية -->
                            <div>
                                <label class="block text-xs font-semibold text-white mb-2 text-right">الفاعلية</label>
                                <input type="text" name="effectiveness" id="hrEffectivenessInput" placeholder="الفاعلية"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>

                            <!-- المرتب -->
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-white mb-2 text-right">المرتب</label>
                                <input type="text" name="salary" id="hrSalaryInput" placeholder="المرتب"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            </div>
                        </div>

                        <div dir="ltr" class="flex justify-start pt-2">
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition">
                                <span class="tcmg-save-arrow">&larr;</span>
                                <span>حفظ</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection


    <script>
    document.querySelectorAll('[data-site-search]').forEach(function(input){
        var key=input.getAttribute('data-site-search');
        var select=document.querySelector('[data-site-entries="'+key+'"]');
        var rows=Array.from(document.querySelectorAll('[data-site-row="'+key+'"]'));
        function apply(){var term=input.value.trim().toLowerCase();var limit=select.value==='all'?rows.length:parseInt(select.value,10);var shown=0;
            rows.forEach(function(row){var match=!term||row.textContent.toLowerCase().includes(term);var visible=match&&shown<limit;row.style.display=visible?'':'none';if(visible)shown++;});}
        input.addEventListener('input',apply);select.addEventListener('change',apply);apply();
    });
    </script>
@push('scripts')
    <script type="application/json" data-tcmg-page-data="effectivenessData">@json($effectivenessData)</script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const gridColor = 'rgba(148, 163, 184, 0.22)';
            const tickColor = '#cbd5e1';
            let activeEditEmployeeRow = null;
            let activeEditAttendanceRow = null;

            // 1. HR Effectiveness Area Chart
window.tcmgDataReload = function () {
                effData = tcmgPageData('effectivenessData');
            };
                        let effData = tcmgPageData('effectivenessData');
            const effCanvas = document.getElementById('hrEffectivenessAreaChart');
            if (effCanvas) {
                window.tcmgChart(effCanvas, function () { new Chart(effCanvas, {
                    type: 'line',
                    data: {
                        labels: effData.labels,
                        datasets: [{
                            label: 'فاعلية الموارد البشرية',
                            data: effData.values,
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

            // Modal 1: تعديل حضور و انصراف
            const attendanceEditModal = document.getElementById('attendance-edit-modal');
            const attendanceEditForm = document.getElementById('attendanceEditForm');
            const closeAttendanceEditBtn = document.getElementById('closeAttendanceEditBtn');
            const editSelectedAttendanceBtn = document.getElementById('editSelectedAttendanceBtn');
            const openAddAttendanceBtn = document.getElementById('openAddAttendanceBtn');
            const attendanceFormMethod = document.getElementById('attendanceFormMethod');
            const attendanceModalTitle = document.getElementById('attendanceModalTitle');

            function openAddAttendanceModal() {
                activeEditAttendanceRow = null;
                attendanceEditForm.action = '{{ route('attendance.store') }}';
                attendanceFormMethod.value = 'POST';
                attendanceModalTitle.textContent = 'إضافة سجل حضور و انصراف';
                attendanceEditForm.reset();
                const today = new Date();
                document.getElementById('attDayInput').value = today.getFullYear() + '-' + String(today.getMonth() + 1).padStart(2, '0') + '-' + String(today.getDate()).padStart(2, '0');
                document.getElementById('attTimeInput').value = new Date().toTimeString().slice(0, 5);
                attendanceEditModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
            openAddAttendanceBtn?.addEventListener('click', openAddAttendanceModal);

            function openEditAttendanceModal(row) {
                if (!row || !attendanceEditModal || !attendanceEditForm) return;
                activeEditAttendanceRow = row;

                const updateUrl = row.getAttribute('data-update-url') || '';
                attendanceEditForm.action = updateUrl;
                attendanceFormMethod.value = 'PUT';
                attendanceModalTitle.textContent = 'تعديل سجل حضور و انصراف';

                const val = (attr, cls) => row.getAttribute('data-' + attr) ?? row.querySelector('.col-' + cls)?.textContent.trim() ?? '';

                const empVal = val('employee', 'employee');
                const countryVal = val('country', 'country');
                const roleVal = val('role', 'role');
                const dayVal = val('day', 'day');
                const timeVal = val('time', 'time');
                const statusVal = row.getAttribute('data-status') ?? row.querySelector('.attendance-status-badge')?.textContent.trim() ?? '';

                const empInput = document.getElementById('attEmployeeInput');
                empInput.value = empVal;
                empInput.required = empVal !== '';

                syncOptionalSelect(document.getElementById('attCountryInput'), countryVal);
                syncOptionalSelect(document.getElementById('attRoleInput'), roleVal === 'N/A' ? '' : roleVal);
                document.getElementById('attDayInput').value = dayVal === 'N/A' ? '' : dayVal;
                document.getElementById('attTimeInput').value = timeVal === 'N/A' ? '' : timeVal;
                syncOptionalSelect(document.getElementById('attStatusInput'), statusVal);

                attendanceEditModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeAttendanceEditModal() {
                if (!attendanceEditModal) return;
                attendanceEditModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (editSelectedAttendanceBtn) {
                editSelectedAttendanceBtn.addEventListener('click', function () {
                    const checked = document.querySelector('#attendance-table .attendance-row-checkbox:checked');
                    const targetRow = checked ? checked.closest('tr') : document.querySelector('#attendance-table tbody tr');
                    openEditAttendanceModal(targetRow);
                });
            }

            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.edit-single-attendance-btn');
                if (btn) openEditAttendanceModal(btn.closest('tr'));
            });

            if (closeAttendanceEditBtn) {
                closeAttendanceEditBtn.addEventListener('click', closeAttendanceEditModal);
            }

            if (attendanceEditModal) {
                attendanceEditModal.addEventListener('click', function (e) {
                    if (e.target === attendanceEditModal) {
                        closeAttendanceEditModal();
                    }
                });
            }

            // Modal 2: إضافة / تعديل موظف/محامي
            const addHrModal = document.getElementById('add-hr-modal');
            const hrForm = document.getElementById('hrForm');
            const openAddHrBtn = document.getElementById('openAddHrBtn');
            const editSelectedEmployeeBtn = document.getElementById('editSelectedEmployeeBtn');
            const closeAddHrBtn = document.getElementById('closeAddHrBtn');

            function openAddHrModal() {
                if (!addHrModal || !hrForm) return;
                activeEditEmployeeRow = null;
                document.getElementById('hrModalTitle').textContent = 'إضافة موظف/محامي';
                hrForm.action = "{{ route('hr.store') }}";
                document.getElementById('hrFormMethod').value = 'POST';

                const nameInput = document.getElementById('hrNameInput');
                nameInput.value = '';
                nameInput.required = true;

                const countrySelect = document.getElementById('hrCountryInput');
                countrySelect.value = '';
                countrySelect.required = true;

                const roleSelect = document.getElementById('hrRoleInput');
                roleSelect.value = '';
                roleSelect.required = true;

                document.getElementById('hrEffectivenessInput').value = '';
                document.getElementById('hrSalaryInput').value = '';

                addHrModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function openEditEmployeeModal(row) {
                if (!row || !addHrModal || !hrForm) return;
                activeEditEmployeeRow = row;
                document.getElementById('hrModalTitle').textContent = 'تعديل موظف/محامي';

                const updateUrl = row.getAttribute('data-update-url') || '';
                if (updateUrl) {
                    hrForm.action = updateUrl;
                }
                document.getElementById('hrFormMethod').value = 'PUT';

                const val = (attr, cls) => row.getAttribute('data-' + attr) ?? row.querySelector('.col-' + cls)?.textContent.trim() ?? '';

                const nameVal = val('name', 'name');
                const countryVal = val('country', 'country');
                const roleVal = val('role', 'role');
                const effVal = val('effectiveness', 'effectiveness');
                const salVal = val('salary', 'salary');

                const nameInput = document.getElementById('hrNameInput');
                nameInput.value = nameVal;
                nameInput.required = nameVal !== '';

                syncOptionalSelect(document.getElementById('hrCountryInput'), countryVal);
                syncOptionalSelect(document.getElementById('hrRoleInput'), roleVal === 'N/A' ? '' : roleVal);
                document.getElementById('hrEffectivenessInput').value = effVal === 'N/A' ? '' : effVal;
                document.getElementById('hrSalaryInput').value = salVal === 'N/A' ? '' : salVal;

                addHrModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeAddHrModal() {
                if (!addHrModal) return;
                addHrModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            if (openAddHrBtn) {
                openAddHrBtn.addEventListener('click', openAddHrModal);
            }

            document.querySelectorAll('.open-add-hr-modal').forEach(function (btn) {
                if (btn.id !== 'openAddHrBtn') {
                    btn.addEventListener('click', openAddHrModal);
                }
            });

            if (editSelectedEmployeeBtn) {
                editSelectedEmployeeBtn.addEventListener('click', function () {
                    const checked = document.querySelector('#employees-table .employee-row-checkbox:checked');
                    const targetRow = checked ? checked.closest('tr') : document.querySelector('#employees-table tbody tr');
                    openEditEmployeeModal(targetRow);
                });
            }

            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.edit-single-employee-btn');
                if (btn) openEditEmployeeModal(btn.closest('tr'));
            });

            if (closeAddHrBtn) {
                closeAddHrBtn.addEventListener('click', closeAddHrModal);
            }

            if (addHrModal) {
                addHrModal.addEventListener('click', function (e) {
                    if (e.target === addHrModal) {
                        closeAddHrModal();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    if (attendanceEditModal && !attendanceEditModal.classList.contains('hidden')) {
                        closeAttendanceEditModal();
                    }
                    if (addHrModal && !addHrModal.classList.contains('hidden')) {
                        closeAddHrModal();
                    }
                }
            });

            // Shared Paginated Table + Dynamic 10-Row Scroll Rule Helper
            function initPaginatedTable(config) {
                const table = document.getElementById(config.tableId);
                const wrapper = document.getElementById(config.wrapperId);
                const searchInput = document.getElementById(config.searchId);
                const entriesSelect = document.getElementById(config.entriesId);
                const paginationEl = document.getElementById(config.paginationId);
                const resultsCountEl = document.getElementById(config.resultsCountId);
                const selectAllEl = document.getElementById(config.selectAllId);

                if (!table || !wrapper) return null;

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

                if (selectAllEl) {
                    selectAllEl.addEventListener('change', function () {
                        table.querySelectorAll(config.rowCheckboxSelector).forEach(function (cb) {
                            if (cb.closest('tr').style.display !== 'none') {
                                cb.checked = selectAllEl.checked;
                            }
                        });
                    });
                }

                async function deleteRow(row) {
                    if (!row) return;
                    const deleteUrl = row.getAttribute('data-delete-url');
                    if (deleteUrl) {
                        try {
                            await fetch(deleteUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ _method: 'DELETE' })
                            });
                        } catch (err) {
                            console.error('Delete error:', err);
                        }
                    }
                    row.remove();
                    updateTable();
                }

                if (config.singleDeleteSelector) {
                    table.addEventListener('click', function (e) {
                        const btn = e.target.closest(config.singleDeleteSelector);
                        if (btn) deleteRow(btn.closest('tr'));
                    });
                }

                if (config.bulkDeleteBtnId) {
                    document.getElementById(config.bulkDeleteBtnId)?.addEventListener('click', async function () {
                        const checkedRows = Array.from(table.querySelectorAll(config.rowCheckboxSelector + ':checked')).map(cb => cb.closest('tr'));
                        for (const row of checkedRows) {
                            await deleteRow(row);
                        }
                    });
                }

                updateTable();
                return updateTable;
            }

            const refreshAttendanceTable = initPaginatedTable({
                tableId: 'attendance-table',
                wrapperId: 'attendance-table-wrapper',
                searchId: 'attendanceSearchInput',
                entriesId: 'attendanceEntriesSelect',
                paginationId: 'attendancePagination',
                resultsCountId: 'attendanceResultsCount',
                selectAllId: 'selectAllAttendance',
                rowCheckboxSelector: '.attendance-row-checkbox',
                singleDeleteSelector: '.delete-single-attendance-btn',
                bulkDeleteBtnId: 'deleteSelectedAttendanceBtn',
            });

            window.tcmgRefreshFns = window.tcmgRefreshFns || {};
            window.tcmgRefreshFns['#attendance-table'] = refreshAttendanceTable;

            const refreshEmployeesTable = initPaginatedTable({
                tableId: 'employees-table',
                wrapperId: 'employees-table-wrapper',
                searchId: 'employeesSearchInput',
                entriesId: 'employeesEntriesSelect',
                paginationId: 'employeesPagination',
                resultsCountId: 'employeesResultsCount',
                selectAllId: 'selectAllEmployees',
                rowCheckboxSelector: '.employee-row-checkbox',
                singleDeleteSelector: '.delete-single-employee-btn',
                bulkDeleteBtnId: 'deleteSelectedEmployeesBtn',
            });

            window.tcmgRefreshFns['#employees-table'] = refreshEmployeesTable;

            attendanceEditForm?.addEventListener('submit', async function (e) {
                if (!activeEditAttendanceRow) return;
                e.preventDefault();

                const updated = {
                    employee: document.getElementById('attEmployeeInput').value.trim(),
                    country: document.getElementById('attCountryInput').value,
                    role: document.getElementById('attRoleInput').value,
                    day: document.getElementById('attDayInput').value.trim(),
                    time: document.getElementById('attTimeInput').value.trim(),
                    status: document.getElementById('attStatusInput').value,
                };

                const targetUrl = activeEditAttendanceRow.getAttribute('data-update-url') || this.getAttribute('action');
                if (!targetUrl) { alert('تعذر تحديد سجل الحضور المطلوب.'); return; }
                try {
                    const formData = new FormData(this);
                    formData.set('_method', 'PUT');
                    const response = await fetch(targetUrl, {
                        method: 'POST',
                        headers: {'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'},
                        body: formData
                    });
                    if (!response.ok) {
                        const errorData = await response.json().catch(() => ({}));
                        alert(errorData.message || 'فشل حفظ التعديل.');
                        return;
                    }
                } catch (error) {
                    console.error('Update attendance error:', error);
                    alert('تعذر الاتصال بالخادم، ولم يتم حفظ التعديل.');
                    return;
                }

                activeEditAttendanceRow.setAttribute('data-employee', updated.employee);
                activeEditAttendanceRow.setAttribute('data-country', updated.country);
                activeEditAttendanceRow.setAttribute('data-role', updated.role);
                activeEditAttendanceRow.setAttribute('data-day', updated.day);
                activeEditAttendanceRow.setAttribute('data-time', updated.time);
                activeEditAttendanceRow.setAttribute('data-status', updated.status);

                if (activeEditAttendanceRow.querySelector('.col-employee')) activeEditAttendanceRow.querySelector('.col-employee').textContent = updated.employee;
                if (activeEditAttendanceRow.querySelector('.col-country')) activeEditAttendanceRow.querySelector('.col-country').textContent = updated.country;
                if (activeEditAttendanceRow.querySelector('.col-role')) activeEditAttendanceRow.querySelector('.col-role').textContent = updated.role || 'N/A';
                if (activeEditAttendanceRow.querySelector('.col-day')) activeEditAttendanceRow.querySelector('.col-day').textContent = updated.day || 'N/A';
                if (activeEditAttendanceRow.querySelector('.col-time')) activeEditAttendanceRow.querySelector('.col-time').textContent = updated.time || 'N/A';

                const badge = activeEditAttendanceRow.querySelector('.attendance-status-badge');
                if (badge && updated.status) {
                    badge.textContent = updated.status;
                    const isPresent = updated.status === 'حضور';
                    badge.className = 'attendance-status-badge inline-flex items-center justify-center min-w-[78px] px-4 py-1 rounded-[4px] font-semibold text-[11px] ' +
                        (isPresent ? 'bg-white text-[#0b1221]' : 'bg-[#172440] text-slate-200 border border-[#283b61]');
                }

                if (typeof refreshAttendanceTable === 'function') {
                    refreshAttendanceTable();
                }

                closeAttendanceEditModal();
            });

            hrForm?.addEventListener('submit', async function (e) {
                if (!activeEditEmployeeRow) return;
                e.preventDefault();

                const updated = {
                    name: document.getElementById('hrNameInput').value.trim(),
                    country: document.getElementById('hrCountryInput').value,
                    role: document.getElementById('hrRoleInput').value,
                    effectiveness: document.getElementById('hrEffectivenessInput').value.trim(),
                    salary: document.getElementById('hrSalaryInput').value.trim(),
                };

                activeEditEmployeeRow.setAttribute('data-name', updated.name);
                activeEditEmployeeRow.setAttribute('data-country', updated.country);
                activeEditEmployeeRow.setAttribute('data-role', updated.role);
                activeEditEmployeeRow.setAttribute('data-effectiveness', updated.effectiveness);
                activeEditEmployeeRow.setAttribute('data-salary', updated.salary);

                if (activeEditEmployeeRow.querySelector('.col-name')) activeEditEmployeeRow.querySelector('.col-name').textContent = updated.name;
                if (activeEditEmployeeRow.querySelector('.col-country')) activeEditEmployeeRow.querySelector('.col-country').textContent = updated.country;
                if (activeEditEmployeeRow.querySelector('.col-role')) activeEditEmployeeRow.querySelector('.col-role').textContent = updated.role || 'N/A';
                if (activeEditEmployeeRow.querySelector('.col-effectiveness')) activeEditEmployeeRow.querySelector('.col-effectiveness').textContent = updated.effectiveness || 'N/A';
                if (activeEditEmployeeRow.querySelector('.col-salary')) activeEditEmployeeRow.querySelector('.col-salary').textContent = updated.salary || 'N/A';

                if (typeof refreshEmployeesTable === 'function') {
                    refreshEmployeesTable();
                }

                const targetUrl = activeEditEmployeeRow.getAttribute('data-update-url') || this.getAttribute('action');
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
                        console.error('Update employee error:', err);
                    }
                }

                closeAddHrModal();
            });
        });
    </script>
@endpush