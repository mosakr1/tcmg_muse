<aside dir="rtl"
    class="w-60 h-full shrink-0 sticky top-0 min-h-screen bg-[#10192e] border-l border-[#1e2d4a]/60 flex flex-col justify-between py-4 select-none">
    <div>
        <!-- Brand Logo: TCMG + Balance Scale -->
        <!-- Brand Logo -->
        <div class="flex items-center justify-center px-5 pt-3 pb-4">
            <a href="<?php echo e(\App\Support\ModuleLandingPage::url(auth()->user())); ?>" class="block">
                <img src="<?php echo e(asset('images/tcmg-logo.png')); ?>" alt="TCMG" class="w-[158px] h-[55px] object-contain">
            </a>
        </div>

        <?php
            $navItems = [
                ['label' => 'الصفحة الرئيسية', 'route' => 'dashboard', 'module' => 'dashboard', 'icon' => 'home'],
                ['label' => 'الاتصال', 'route' => 'contacts.index', 'module' => 'contact', 'icon' => 'phone'],
                ['label' => 'العملاء', 'route' => 'clients.index', 'module' => 'clients', 'icon' => 'users'],
                ['label' => 'القضايا', 'route' => 'cases.index', 'module' => 'cases', 'icon' => 'file-text'],
                ['label' => 'المحكمة', 'route' => 'courts.index', 'module' => 'courts', 'icon' => 'scale'],
                ['label' => 'المهام و الأعمال', 'route' => 'tasks.index', 'module' => 'tasks', 'icon' => 'check'],
                ['label' => 'الموارد البشرية', 'route' => 'hr.index', 'module' => 'hr', 'icon' => 'users-round'],
                ['label' => 'طلب الإجازة', 'route' => 'leaves.mine', 'module' => 'leaves_request', 'icon' => 'clock'],
                ['label' => 'إدارة الإجازات', 'route' => 'leaves.index', 'module' => 'leaves_management', 'icon' => 'calendar-check'],
                ['label' => 'صلاحيات الدخول', 'route' => 'permissions.index', 'module' => 'permissions', 'icon' => 'lock'],
                ['label' => 'الاستشارات القانونية', 'route' => 'consultations.index', 'module' => 'consultations', 'icon' => 'gavel'],
                ['label' => 'النظام', 'route' => 'system.index', 'module' => 'system', 'icon' => 'settings'],
            ];
        ?>

        <!-- Navigation Links (Icon on the Right of Label in RTL) -->
        <nav dir="rtl" class="px-3 space-y-1">
            <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(auth()->user()->canAccessModule($item['module']) && ($item['module'] !== 'permissions' || auth()->user()->role === 'admin')): ?>
                <?php
                    $isActive = $item['route'] && request()->routeIs($item['route']);
                    $href = $item['route'] ? route($item['route']) : '#';
                ?>

                <a href="<?php echo e($href); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'flex items-center justify-start gap-3 px-3.5 py-2 rounded-lg text-[13px] font-medium transition-all duration-150',
                    'bg-white text-[#0f172a] font-bold shadow-sm' => $isActive,
                    'text-slate-200 hover:bg-[#172440] hover:text-white' => !$isActive,
                ]); ?>">
                    <i data-lucide="<?php echo e($item['icon']); ?>" class="w-4 h-4 shrink-0" stroke-width="1.7"></i>
                    <span class="truncate text-right"><?php echo e($item['label']); ?></span>
                </a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>
    </div>
</aside><?php /**PATH C:\xampp\htdocs\tcmg\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>