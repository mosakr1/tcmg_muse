<?php $__env->startSection('title', 'صلاحيات الدخول - TCMG'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        if (!isset($permissionsList)) {
            if (isset($permissionsRecords)) {
                $permissionsList = $permissionsRecords;
            } else {
                $permissionsList = [];
                for ($i = 1; $i <= 145; $i++) {
                    $permissionsList[] = [
                        'id' => $i,
                        'user' => 'محامي/موظف ' . $i,
                        'country' => 'مصر',
                        'role' => 'N/A',
                        'status' => 'N/A',
                        'permissions' => 'N/A',
                        'permission_keys' => [],
                    ];
                }
            }
        }

        $permissionsTotal = $permissionsTotal ?? count($permissionsList);
        $countriesList = $countries ?? ['مصر', 'السعودية', 'الإمارات'];
        $rolesList = $roles ?? ['محامي', 'مستشار قانوني', 'موظف إداري', 'محاسب', 'سكرتارية'];
        $statusesList = $statuses ?? ['نشط', 'غير نشط'];
        $modulesList = $modules ?? [
            ['key' => 'dashboard', 'label' => 'الصفحة الرئيسية'],
            ['key' => 'contact', 'label' => 'الاتصال'],
            ['key' => 'clients', 'label' => 'العملاء'],
            ['key' => 'cases', 'label' => 'القضايا'],
            ['key' => 'courts', 'label' => 'المحكمة'],
            ['key' => 'tasks', 'label' => 'المهام و الأعمال'],
            ['key' => 'hr', 'label' => 'الموارد البشرية'],
            ['key' => 'leaves', 'label' => 'الاجازات'],
            ['key' => 'permissions', 'label' => 'صلاحيات الدخول'],
            ['key' => 'consultations', 'label' => 'الاستشارات القانونية'],
            ['key' => 'system', 'label' => 'النظام'],
        ];
    ?>

    <div class="space-y-6 w-full max-w-full min-w-0">
        <?php if(auth()->user()->role === 'admin'): ?>
            <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 p-6 space-y-4">
                <div>
                    <h3 class="text-base font-bold text-white">الصلاحيات الافتراضية للأدوار</h3>
                    <p class="text-xs text-slate-400 mt-1">حدد صلاحيات كل دور. الحسابات التي لا تملك استثناءً فرديًا تتبع هذه الإعدادات تلقائيًا.</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <?php $__currentLoopData = $roleCodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleLabel => $roleCode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <form action="<?php echo e(route('permissions.roles.defaults')); ?>" method="POST" data-tcmg-ajax data-tcmg-refresh-table="#permissions-table" class="border border-[#283b61] rounded-lg p-4 space-y-3">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="role" value="<?php echo e($roleCode); ?>">
                            <h4 class="text-sm font-semibold text-white"><?php echo e($roleLabel); ?></h4>
                            <div class="grid grid-cols-2 gap-2">
                                <?php $__currentLoopData = $modulesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="flex items-center gap-2 text-xs text-slate-200">
                                        <input type="checkbox" name="permissions[]" value="<?php echo e($module['key']); ?>" class="tcmg-checkbox" <?php if(in_array($module['key'], $roleDefaultsByRole[$roleCode] ?? [], true)): echo 'checked'; endif; ?>>
                                        <span><?php echo e($module['label']); ?></span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <button type="submit" class="px-4 py-2 rounded-md bg-[#172440] border border-[#283b61] text-white text-xs hover:bg-[#1e2d4a]">حفظ صلاحيات الدور</button>
                        </form>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <section class="bg-[#121d33] rounded-xl border border-[#1e2d4a]/50 overflow-hidden w-full max-w-full min-w-0">
            <div class="px-6 py-4 border-b border-[#1e2d4a]/60 flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-white text-right">صلاحيات الدخول</h2>
            </div>

            <div class="p-6 space-y-5 min-w-0">
                <!-- Toolbar: Left (Entries + Search) | Right (+ Add, Edit, Delete) -->
                <div dir="ltr" class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative">
                            <select id="permissionsEntriesSelect" dir="rtl" aria-label="المدخلات"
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
                            <input type="text" id="permissionsSearchInput" placeholder="Search..." dir="ltr"
                                class="w-full h-9 bg-[#172440] border border-[#283b61] text-white placeholder:text-slate-400 text-xs rounded-md pl-8 pr-3 focus:outline-none focus:border-[#9a6b2f]">
                            <svg class="w-3.5 h-3.5 text-slate-400 pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="openAddPermissionBtn" title="إضافة"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>

                        <button type="button" id="editSelectedPermissionBtn" title="تعديل المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        <button type="button" id="deleteSelectedPermissionBtn" title="حذف المحدد"
                            class="w-9 h-9 rounded-md bg-[#172440] hover:bg-[#8b2635]/40 border border-[#283b61] text-slate-200 hover:text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Permissions Table -->
                <div id="permissions-table-wrapper" dir="rtl"
                    class="w-full overflow-x-auto no-scrollbar border border-[#1e2d4a]/50 rounded-lg">
                    <table id="permissions-table" class="w-full text-xs border-collapse whitespace-nowrap">
                        <thead class="sticky top-0 z-10 bg-[#121d33]">
                            <tr class="border-b border-[#283b61] text-slate-200 font-semibold">
                                <th class="py-3 px-2.5 text-right w-40 min-w-[160px]">
                                    <div class="flex items-center justify-start gap-2">
                                        <input type="checkbox" class="tcmg-checkbox" id="selectAllPermissions">
                                        <span>المحامي/الموظف</span>
                                    </div>
                                </th>
                                <th class="py-3 px-2.5 text-center w-24 min-w-[96px]">البلد</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الدور</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الحالة</th>
                                <th class="py-3 px-2.5 text-center w-28 min-w-[112px]">الصلاحيات</th>
                                <th class="py-3 px-1 w-full"></th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">تعديل</th>
                                <th class="py-3 px-1.5 text-center w-12 min-w-[48px]">حذف</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1e2d4a]/60 text-slate-200 font-semibold">
                            <?php $__currentLoopData = $permissionsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permRow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-[#172440]/50 transition"
                                    data-id="<?php echo e($permRow['id']); ?>"<?php echo e(!empty($permRow['is_admin']) ? ' data-admin=1' : ''); ?>

                                    data-username="<?php echo e($permRow['username'] ?? ''); ?>" data-email="<?php echo e($permRow['email'] ?? ''); ?>"
                                    data-update-url="<?php echo e(route('permissions.update', $permRow['id'])); ?>" data-delete-url="<?php echo e(route('permissions.destroy', $permRow['id'])); ?>"
                                    data-user="<?php echo e($permRow['user']); ?>" data-phone="<?php echo e($permRow['phone'] ?? ''); ?>"
                                    data-country="<?php echo e($permRow['country'] ?? ''); ?>"
                                    data-role="<?php echo e($permRow['role'] ?? ''); ?>"
                                    data-status="<?php echo e($permRow['status'] ?? ''); ?>"
                                    data-permission-keys="<?php echo e(json_encode($permRow['permission_keys'] ?? [])); ?>">
                                    <td class="py-3 px-2.5 text-right w-40 min-w-[160px]">
                                        <div class="flex items-center justify-start gap-2">
                                            <input type="checkbox" class="tcmg-checkbox permission-row-checkbox">
                                            <span class="cell-user"><?php echo e($permRow['user']); ?></span>
                                        </div>
                                    </td>
                                    <td class="cell-country py-3 px-2.5 text-center w-24 min-w-[96px]"><?php echo e($permRow['country'] ?: 'N/A'); ?></td>
                                    <td class="cell-role py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px]">
                                        <?php echo e($permRow['role'] ?: 'N/A'); ?></td>
                                    <td class="cell-status py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px]">
                                        <?php echo e($permRow['status'] ?: 'N/A'); ?></td>
                                    <td class="cell-permissions py-3 px-2.5 text-center font-mono text-[11px] w-28 min-w-[112px]">
                                        <?php echo e($permRow['permissions'] ?: 'N/A'); ?></td>
                                    <td class="py-3 px-1 w-full"></td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <button type="button" title="تعديل"
                                            class="edit-single-permission-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </td>
                                    <td class="py-3 px-1.5 text-center w-12 min-w-[48px]">
                                        <?php if(!empty($permRow['is_admin'])): ?>
                                        <button type="button" title="لا يمكن حذف مدير النظام" disabled aria-disabled="true"
                                            class="delete-single-permission-btn-disabled inline-flex items-center justify-center p-1 text-slate-600 opacity-40 cursor-not-allowed">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                        <?php else: ?>
                                        <button type="button" title="حذف"
                                            class="delete-single-permission-btn inline-flex items-center justify-center p-1 text-slate-300 hover:text-red-400 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer: Left (Pagination) | Right (عدد النتائج) -->
                <div dir="ltr" class="pt-2 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-300">
                    <div id="permissionsPagination" class="flex items-center gap-1.5"></div>
                    <div dir="rtl"><span id="permissionsResultsCount"><?php echo e($permissionsTotal); ?></span> من النتائج</div>
                </div>
            </div>
        </section>

        <!-- Modal: إضافة / تعديل -->
        <div id="add-permission-modal" dir="rtl"
            class="hidden fixed inset-0 z-50 bg-[#050914]/80 overflow-y-auto p-4 sm:p-6 flex items-start justify-center">
            <div class="w-full max-w-4xl my-6 bg-[#121d33] rounded-xl border border-[#283b61] shadow-2xl overflow-hidden">
                <div class="px-7 py-5 border-b border-[#1e2d4a]/80 flex items-center justify-between gap-4">
                    <h2 id="permissionModalTitle" class="text-xl font-bold text-white text-right">إضافة</h2>
                    <button type="button" id="closeAddPermissionBtn" title="إغلاق"
                        class="w-8 h-8 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-slate-300 hover:text-white flex items-center justify-center text-sm transition">
                        ✕
                    </button>
                </div>

                <form id="permissionModalForm" action="<?php echo e(route('permissions.store')); ?>" method="POST" data-tcmg-ajax data-tcmg-table="#permissions-table" novalidate class="p-7 space-y-6">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" id="permissionFormMethod" value="POST">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-5">
                        <!-- المحامي/الموظف -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">المحامي/الموظف</label>
                            <div class="relative">
                                <input type="text" id="permInputUser" name="name" required placeholder="المحامي/الموظف"
                                    class="w-full h-11 bg-white text-slate-900 placeholder:text-slate-400 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">اسم المستخدم</label>
                            <input type="text" id="permInputUsername" name="username" required placeholder="username" class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البريد الإلكتروني</label>
                            <input type="email" id="permInputEmail" name="email" required placeholder="name@example.com" class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">رقم التواصل</label>
                            <input type="tel" id="permInputPhone" name="phone" placeholder="مثال: 01012345678" dir="ltr" class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            <p class="perm-error hidden text-[11px] text-red-300 mt-1 text-right" data-for="permInputPhone"></p>
                        </div>
                        <div>
                            <label id="permPasswordLabel" class="block text-xs font-semibold text-white mb-2 text-right">كلمة المرور</label>
                            <input type="password" id="permInputPassword" name="password" minlength="8" autocomplete="new-password" placeholder="8 أحرف على الأقل، حروف وأرقام" class="w-full h-11 bg-white text-slate-900 text-xs rounded-md px-4 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                            <p class="perm-error hidden text-[11px] text-red-300 mt-1 text-right" data-for="permInputPassword"></p>
                        </div>

                        <!-- البلد -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">البلد</label>
                            <div class="relative">
                                <select id="permInputCountry" name="country" required
                                    class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">البلد</option>
                                    <?php $__currentLoopData = $countriesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $countryOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($countryOption); ?>" <?php if(\App\Support\BranchContext::current() === $countryOption): echo 'selected'; endif; ?>><?php echo e($countryOption); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <!-- الدور -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الدور</label>
                            <div class="relative">
                                <select id="permInputRole" name="role" required
                                    class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الدور</option>
                                    <?php $__currentLoopData = $rolesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($roleOption); ?>"><?php echo e($roleOption); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <!-- الحالة -->
                        <div>
                            <label class="block text-xs font-semibold text-white mb-2 text-right">الحالة</label>
                            <div class="relative">
                                <select id="permInputStatus" name="status" required
                                    class="w-full h-11 appearance-none bg-white text-slate-900 text-xs rounded-md pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                                    <option value="">الحالة</option>
                                    <?php $__currentLoopData = $statusesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($statusOption); ?>"><?php echo e($statusOption); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <svg class="w-4 h-4 text-slate-600 pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>

                        <!-- الصلاحيات -->
                        <div class="md:col-span-2 pt-2 space-y-4">
                            <h3 class="text-sm font-bold text-white text-right">الصلاحيات</h3>

                            <div class="max-w-md space-y-3.5">
                                <?php $__currentLoopData = $modulesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="flex items-center justify-between gap-4 py-1 cursor-pointer select-none">
                                        <span class="inline-flex items-center gap-3 text-xs font-semibold text-white order-last">
                                            <?php switch($mod['key']):
                                                case ('dashboard'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php case ('contact'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php case ('clients'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php case ('cases'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php case ('courts'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php case ('tasks'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php case ('hr'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php case ('leaves'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php case ('permissions'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php case ('consultations'): ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" />
                                                    </svg>
                                                    <?php break; ?>
                                                <?php default: ?>
                                                    <svg class="w-4 h-4 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                            <?php endswitch; ?>
                                            <span><?php echo e($mod['label']); ?></span>
                                        </span>

                                        <span class="relative inline-flex items-center order-first">
                                            <input type="checkbox" name="permissions[]" value="<?php echo e($mod['key']); ?>" data-label="<?php echo e($mod['label']); ?>" class="sr-only peer perm-module-checkbox">
                                            <span
                                                class="w-9 h-5 rounded-full bg-[#334155] peer-checked:bg-[#9a6b2f] transition-colors relative after:content-[''] after:w-4 after:h-4 after:rounded-full after:bg-white after:absolute after:top-0.5 after:right-0.5 peer-checked:after:-translate-x-4 after:transition-transform">
                                            </span>
                                        </span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>

                    <div dir="ltr" class="flex justify-start pt-2">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-sm font-semibold transition">
                            <span>&larr;</span>
                            <span id="permissionModalSubmitText">حفظ</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = document.getElementById('permissions-table');
            const tbody = table ? table.querySelector('tbody') : null;
            const wrapper = document.getElementById('permissions-table-wrapper');
            const searchInput = document.getElementById('permissionsSearchInput');
            const entriesSelect = document.getElementById('permissionsEntriesSelect');
            const paginationEl = document.getElementById('permissionsPagination');
            const resultsCountEl = document.getElementById('permissionsResultsCount');
            const selectAllPermissions = document.getElementById('selectAllPermissions');

            const statusBanner = document.getElementById('permissionsStatusBanner');
            const statusText = document.getElementById('permissionsStatusText');

            const addPermissionModal = document.getElementById('add-permission-modal');
            const modalTitle = document.getElementById('permissionModalTitle');
            const modalSubmitText = document.getElementById('permissionModalSubmitText');
            const modalForm = document.getElementById('permissionModalForm');

            const openAddPermissionBtn = document.getElementById('openAddPermissionBtn');
            const editSelectedPermissionBtn = document.getElementById('editSelectedPermissionBtn');
            const deleteSelectedPermissionBtn = document.getElementById('deleteSelectedPermissionBtn');
            const closeAddPermissionBtn = document.getElementById('closeAddPermissionBtn');

            const inputUser = document.getElementById('permInputUser');
            const inputUsername = document.getElementById('permInputUsername');
            const inputEmail = document.getElementById('permInputEmail');
            const inputPhone = document.getElementById('permInputPhone');
            const inputPassword = document.getElementById('permInputPassword');
            const permissionFormMethod = document.getElementById('permissionFormMethod');
            const inputCountry = document.getElementById('permInputCountry');
            const inputRole = document.getElementById('permInputRole');
            const inputStatus = document.getElementById('permInputStatus');
            const moduleCheckboxes = Array.from(document.querySelectorAll('.perm-module-checkbox'));
            const roleDefaultsByRole = <?php echo json_encode($roleDefaultsByRole ?? [], 15, 512) ?>;
            const roleCodesByLabel = <?php echo json_encode($roleCodes ?? [], 15, 512) ?>;

            function applyRoleDefaults(roleLabel) {
                const roleCode = roleCodesByLabel[roleLabel] || roleLabel;
                const defaults = roleDefaultsByRole[roleCode] || [];
                moduleCheckboxes.forEach(cb => { cb.checked = defaults.includes(cb.value); });
            }

            if (inputRole) {
                inputRole.addEventListener('change', function () {
                    if (!editingRow) applyRoleDefaults(this.value);
                });
            }

            let editingRow = null;
            let currentPage = 1;

            function showToast(msg, type) {
                if (window.tcmgToast) window.tcmgToast(msg, type || 'error');
            }


            function setPasswordLabel(editing) {
                const l = document.getElementById('permPasswordLabel');
                if (l) l.textContent = editing ? 'تغيير كلمة المرور' : 'كلمة المرور';
            }
            function clearErrors() {
                document.querySelectorAll('#permissionModalForm .perm-error').forEach(e => { e.classList.add('hidden'); e.textContent = ''; });
            }
            function fieldError(el, msg) {
                if (!el) return;
                let p = document.querySelector('#permissionModalForm .perm-error[data-for="' + el.id + '"]');
                if (!p) {
                    p = document.createElement('p');
                    p.className = 'perm-error text-[11px] text-red-300 mt-1 text-right';
                    p.dataset.for = el.id;
                    (el.closest('.relative') || el).insertAdjacentElement('afterend', p);
                }
                p.textContent = msg; p.classList.remove('hidden');
            }
            function validatePermissionForm() {
                clearErrors();
                const editing = editingRow !== null;
                let ok = true;
                const bad = (el, msg) => { fieldError(el, msg); ok = false; };
                const name = inputUser.value.trim();
                if (!name) bad(inputUser, 'هذا الحقل مطلوب.');
                else if (name.length < 3 || name.length > 100) bad(inputUser, 'الاسم من 3 إلى 100 حرف.');
                else if (!/^[\p{L}][\p{L}\s.'-]*$/u.test(name)) bad(inputUser, 'الاسم يجب أن يحتوي على حروف فقط.');
                const un = inputUsername.value.trim();
                if (!un) bad(inputUsername, 'هذا الحقل مطلوب.');
                else if (!/^[A-Za-z0-9_-]{3,50}$/.test(un)) bad(inputUsername, 'اسم المستخدم: 3 إلى 50 حرفًا إنجليزيًا أو أرقامًا أو - أو _ بدون مسافات.');
                const em = inputEmail.value.trim();
                if (!em) bad(inputEmail, 'هذا الحقل مطلوب.');
                else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(em)) bad(inputEmail, 'صيغة البريد الإلكتروني غير صحيحة.');
                const pw = inputPassword.value;
                if (!editing && !pw) bad(inputPassword, 'هذا الحقل مطلوب.');
                else if (pw && (pw.length < 8 || !/[A-Za-z]/.test(pw) || !/\d/.test(pw))) bad(inputPassword, 'كلمة المرور 8 أحرف على الأقل وتحتوي على حروف وأرقام.');
                const ph = inputPhone ? inputPhone.value.trim() : '';
                if (ph && !/^[0-9+\-\s()]{6,30}$/.test(ph)) bad(inputPhone, 'رقم التواصل يحتوي أرقامًا ورموز هاتف فقط.');
                if (!inputCountry.value) bad(inputCountry, 'اختر البلد.');
                if (!inputRole.value) bad(inputRole, 'اختر الدور.');
                if (!inputStatus.value) bad(inputStatus, 'اختر الحالة.');
                return ok;
            }
            if (modalForm) {
                modalForm.addEventListener('submit', function (e) {
                    if (window.tcmgValidateForm) return;
                    if (!validatePermissionForm()) { e.preventDefault(); showToast('تحقق من الحقول المطلوبة.', 'error'); }
                });
            }

            function getAllRows() {
                return tbody ? Array.from(tbody.querySelectorAll('tr')) : [];
            }

            function resetModalForm() {
                editingRow = null;
                if (modalTitle) modalTitle.textContent = 'إضافة';
                if (modalSubmitText) modalSubmitText.textContent = 'حفظ';
                if (modalForm) { modalForm.reset(); modalForm.action = "<?php echo e(route('permissions.store')); ?>"; }
                if (permissionFormMethod) permissionFormMethod.value = 'POST';
                if (inputPassword) { inputPassword.required = true; inputPassword.placeholder = '8 أحرف على الأقل، حروف وأرقام'; }
                setPasswordLabel(false); clearErrors();
                if (inputCountry) inputCountry.value = '';
                if (inputRole) inputRole.value = '';
                if (inputStatus) inputStatus.value = '';
                moduleCheckboxes.forEach(cb => cb.checked = false);
            }

            function openAddModal() {
                resetModalForm();
                if (!addPermissionModal) return;
                addPermissionModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function openEditModalForRow(row) {
                if (!row) return;
                editingRow = row;

                if (modalTitle) modalTitle.textContent = 'تعديل';
                if (modalSubmitText) modalSubmitText.textContent = 'حفظ';

                if (inputUser) inputUser.value = row.dataset.user || '';
                if (inputUsername) inputUsername.value = row.dataset.username || '';
                if (inputEmail) inputEmail.value = row.dataset.email || '';
                if (inputPhone) inputPhone.value = row.dataset.phone || '';
                if (inputPassword) { inputPassword.value = ''; inputPassword.required = false; inputPassword.placeholder = 'تغيير كلمة المرور'; }
                setPasswordLabel(true); clearErrors();
                if (modalForm && row.dataset.updateUrl) modalForm.action = row.dataset.updateUrl;
                if (permissionFormMethod) permissionFormMethod.value = 'PUT';

                const countryVal = row.dataset.country || '';
                if (inputCountry) {
                    inputCountry.value = (countryVal && countryVal !== 'N/A') ? countryVal : '';
                }

                const roleVal = row.dataset.role || '';
                if (inputRole) {
                    inputRole.value = (roleVal && roleVal !== 'N/A') ? roleVal : '';
                }

                const statusVal = row.dataset.status || '';
                if (inputStatus) {
                    inputStatus.value = (statusVal && statusVal !== 'N/A') ? statusVal : '';
                }

                let keys = [];
                try {
                    keys = JSON.parse(row.dataset.permissionKeys || '[]');
                } catch (e) {
                    keys = [];
                }
                moduleCheckboxes.forEach(cb => {
                    cb.checked = keys.includes(cb.value);
                });

                if (addPermissionModal) {
                    addPermissionModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                }
            }

            function closePermissionModal() {
                if (!addPermissionModal) return;
                addPermissionModal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                editingRow = null;
            }

            async function deleteRows(rowsToDelete) {
                if (!rowsToDelete.length) { showToast('يرجى تحديد صف واحد على الأقل للحذف.'); return; }
                if (!confirm('هل أنت متأكد من حذف حساب الدخول المحدد؟')) return;
                const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
                for (const row of rowsToDelete) {
                    if (row.hasAttribute('data-admin')) continue;
                    const url = row.dataset.deleteUrl;
                    if (!url) continue;
                    const response = await fetch(url, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } });
                    if (response.ok) row.remove();
                    updateTable();
                }
                if (selectAllPermissions) selectAllPermissions.checked = false;
                updateTable();
            }

            if (openAddPermissionBtn) {
                openAddPermissionBtn.addEventListener('click', openAddModal);
            }

            if (editSelectedPermissionBtn) {
                editSelectedPermissionBtn.addEventListener('click', function () {
                    const checked = getAllRows().filter(r => r.querySelector('.permission-row-checkbox')?.checked);
                    if (!checked.length) {
                        showToast('يرجى تحديد صف واحد لتعديله أو الضغط على أيقونة القلم بجانب الصف.');
                        return;
                    }
                    openEditModalForRow(checked[0]);
                });
            }

            if (deleteSelectedPermissionBtn) {
                deleteSelectedPermissionBtn.addEventListener('click', function () {
                    const checked = getAllRows().filter(r => r.querySelector('.permission-row-checkbox')?.checked);
                    deleteRows(checked);
                });
            }

            if (closeAddPermissionBtn) {
                closeAddPermissionBtn.addEventListener('click', closePermissionModal);
            }

            if (addPermissionModal) {
                addPermissionModal.addEventListener('click', function (e) {
                    if (e.target === addPermissionModal) closePermissionModal();
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && addPermissionModal && !addPermissionModal.classList.contains('hidden')) {
                    closePermissionModal();
                }
            });

            if (tbody) {
                tbody.addEventListener('click', function (e) {
                    const editBtn = e.target.closest('.edit-single-permission-btn');
                    if (editBtn) {
                        const row = editBtn.closest('tr');
                        openEditModalForRow(row);
                        return;
                    }

                    const deleteBtn = e.target.closest('.delete-single-permission-btn');
                    if (deleteBtn) {
                        const row = deleteBtn.closest('tr');
                        if (row) deleteRows([row]);
                    }
                });
            }

            function syncVerticalScroll(visibleCount) {
                if (!table || !wrapper) return;
                if (visibleCount > 10) {
                    const thead = table.querySelector('thead');
                    const headerHeight = thead ? thead.offsetHeight : 42;
                    const visibleRowEls = getAllRows().filter((r) => r.style.display !== 'none');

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

                if (windowStart > 2) items.push('...');
                for (let p = windowStart; p <= windowEnd; p++) items.push(p);
                if (windowEnd < totalPages - 1) items.push('...');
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
                const allRows = getAllRows();
                const term = window.tcmgNormalizeSearchText(searchInput ? searchInput.value : '');
                const limitVal = entriesSelect ? entriesSelect.value : '5';

                const matchingRows = allRows.filter(function (row) {
                    if (!term) return true;
                    const haystack = [
                        row.textContent,
                        row.dataset.username || '',
                        row.dataset.email || '',
                    ].join(' ');
                    const normalizedHaystack = window.tcmgNormalizeSearchText(haystack);
                    return normalizedHaystack.includes(term);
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
                syncVerticalScroll(visibleCount);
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

            if (selectAllPermissions && table) {
                selectAllPermissions.addEventListener('change', function () {
                    table.querySelectorAll('.permission-row-checkbox').forEach(function (cb) {
                        if (cb.closest('tr').style.display !== 'none') {
                            cb.checked = selectAllPermissions.checked;
                        }
                    });
                });
            }

            window.tcmgRefreshFns = window.tcmgRefreshFns || {};
            window.tcmgRefreshFns['#permissions-table'] = updateTable;

            updateTable();
        });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\tcmg\resources\views/permissions/index.blade.php ENDPATH**/ ?>