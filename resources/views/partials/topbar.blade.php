<header dir="ltr" class="h-20 px-4 md:px-6 flex items-center justify-between gap-4 bg-transparent">
    <button type="button" id="mobile-sidebar-toggle" class="order-last lg:hidden w-10 h-10 rounded-lg bg-[#172440] border border-[#283b61] text-white flex items-center justify-center" aria-label="فتح القائمة">
        <i data-lucide="menu" class="w-5 h-5"></i>
    </button>
    <!-- Left Side (Profile, Messages, Notifications, Language) -->
    <div class="tcmg-topbar-group flex items-center gap-5 shrink-0">
        <!-- Admin Profile & Logout Dropdown -->
        <div class="relative" id="profile-menu-wrapper">
            <button type="button" id="profile-menu-btn"
                class="flex items-center gap-2.5 cursor-pointer group focus:outline-none">
                @php
                    $avatarSrc = !empty($layoutUserSettings['avatar_path'])
                        ? route('profile.avatar', ['v' => $layoutUserSettings['avatar_version'] ?? 0])
                        : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=1e2d4a&color=ffffff&bold=true';
                @endphp
                <img src="{{ $avatarSrc }}" data-tcmg-avatar alt="{{ auth()->user()->name }}"
                    class="w-9 h-9 rounded-full object-cover border border-[#1e2d4a]">
                <span class="hidden sm:inline text-xs font-semibold text-white">{{ auth()->user()->name }}</span>
                <svg id="profile-menu-arrow" class="w-4 h-4 text-slate-300 transition-transform duration-200"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div id="profile-menu-dropdown" dir="rtl"
                class="hidden absolute left-0 mt-2 w-44 rounded-lg bg-[#121d33] border border-[#283b61] shadow-xl py-1.5 z-50">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-red-300 hover:text-white hover:bg-[#8b2635]/40 transition text-right">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Messages Icon -->
        <a href="#" class="hidden sm:inline-block relative text-slate-200 hover:text-white transition" title="الرسائل">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 10h8M8 14h5m-7 6l-3-3V6a2 2 0 012-2h14a2 2 0 012 2v11a2 2 0 01-2 2H6z" />
            </svg>
        </a>

        <!-- Notifications Icon with Badge -->
        <div class="relative hidden sm:block" id="notifications-wrapper">
            <button type="button" id="notifications-btn" class="relative text-slate-200 hover:text-white transition" title="الإشعارات" aria-haspopup="true" aria-expanded="false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                @php $notifCount = \App\Support\SiteRequests::newCount(); @endphp
                @if ($notifCount > 0)
                <span class="absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 rounded-full bg-[#4f46e5] text-white text-[11px] font-bold flex items-center justify-center leading-none">{{ $notifCount }}</span>
                @endif
            </button>
            <div id="notifications-dropdown" class="hidden absolute mt-3 w-80 max-w-[90vw] rounded-xl bg-[#121d33] border border-[#283b61] shadow-2xl z-50 overflow-hidden" style="{{ app()->getLocale()==='en' ? 'right:0' : 'left:0' }}">
                <div class="px-4 py-3 border-b border-[#283b61] text-sm font-bold text-white">الإشعارات الجديدة</div>
                <div class="max-h-96 overflow-y-auto">
                @forelse (\App\Support\SiteRequests::notifications() as $notif)
                    <a href="{{ route('notifications.open', [$notif['type'], $notif['id']]) }}" class="block px-4 py-3 border-b border-[#1e2d4a] hover:bg-[#172440] transition">
                        <div class="text-xs font-semibold text-white">{{ $notif['title'] }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $notif['name'] }} · {{ $notif['date'] }}</div>
                    </a>
                @empty
                    <div class="px-4 py-6 text-center text-xs text-slate-400">لا توجد إشعارات جديدة</div>
                @endforelse
                </div>
            </div>
            <script>(function(){var b=document.getElementById('notifications-btn'),d=document.getElementById('notifications-dropdown');if(!b||!d)return;b.addEventListener('click',function(e){e.stopPropagation();d.classList.toggle('hidden');b.setAttribute('aria-expanded',!d.classList.contains('hidden'));});document.addEventListener('click',function(e){if(!d.contains(e.target))d.classList.add('hidden');});})();</script>
        </div>

        <!-- Branch selector: only the administrator can switch branches. Flags are image files (emoji flags show as "EG"/"SA" on Windows). -->
        @php
            $activeBranch = \App\Support\BranchContext::current();
            $branchFlags = ['مصر' => asset('img/flags/eg.svg'), 'السعودية' => asset('img/flags/sa.svg'), 'الإمارات' => asset('img/flags/ae.svg')];
        @endphp
        @if (auth()->user()->role === 'admin')
            <form action="{{ route('branch.switch') }}" method="POST" id="branch-form" class="relative" dir="rtl">
                @csrf
                <input type="hidden" name="country" id="branch-input" value="{{ $activeBranch }}">
                <button type="button" id="branch-btn" aria-haspopup="listbox" aria-label="اختيار فرع المكتب" title="{{ $activeBranch }}"
                    class="h-9 min-w-[52px] px-3 rounded-lg bg-[#172440] border border-[#283b61] text-white text-xs flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
                    @if (isset($branchFlags[$activeBranch]))
                        <img src="{{ $branchFlags[$activeBranch] }}" alt="{{ $activeBranch }}" class="w-6 h-4 object-cover rounded-sm">
                    @else
                        <span>الكل</span>
                    @endif
                    <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <ul id="branch-list" role="listbox" class="hidden absolute left-0 mt-2 w-36 rounded-lg bg-[#121d33] border border-[#283b61] shadow-xl py-1 z-50">
                    <li><button type="button" data-branch="الكل" role="option" aria-label="الكل" class="w-full flex items-center gap-2 px-3 py-2 text-xs text-white hover:bg-[#172440] text-right {{ $activeBranch === 'الكل' ? 'bg-[#172440]' : '' }}"><span>الكل</span></button></li>
                    @foreach ($branchFlags as $branchName => $flagUrl)
                        <li><button type="button" data-branch="{{ $branchName }}" role="option" aria-label="{{ $branchName }}" title="{{ $branchName }}" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs text-white hover:bg-[#172440] text-right {{ $activeBranch === $branchName ? 'bg-[#172440]' : '' }}">
                            <img src="{{ $flagUrl }}" alt="{{ $branchName }}" class="w-6 h-4 object-cover rounded-sm"></button></li>
                    @endforeach
                </ul>
            </form>
        @else
            <div class="h-9 px-3 rounded-lg bg-[#172440] border border-[#283b61] flex items-center" title="{{ $activeBranch }}">
                @if (isset($branchFlags[$activeBranch]))
                    <img src="{{ $branchFlags[$activeBranch] }}" alt="{{ $activeBranch }}" class="w-6 h-4 object-cover rounded-sm">
                @else
                    <span class="text-xs text-white">الكل</span>
                @endif
            </div>
        @endif
    </div>

    <!-- Center Search Input -->
    <div class="tcmg-topbar-search flex-1 max-w-xl mx-auto min-w-0">
        <form action="{{ route('search.index') }}" method="GET" class="relative">
            <input type="text" name="q" dir="rtl" placeholder="ابحث في بيانات النظام..."
                class="w-full h-10 bg-white text-slate-900 placeholder:text-slate-500 text-sm rounded-full pr-4 pl-10 focus:outline-none focus:ring-2 focus:ring-[#9a6b2f]">
            <button type="submit"
                class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-800">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </form>
    </div>

    <!-- Balance Spacer -->
    <div class="tcmg-topbar-spacer hidden xl:block w-36 shrink-0"></div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        (function () {
            var btn = document.getElementById('branch-btn'), list = document.getElementById('branch-list');
            if (!btn || !list) return;
            btn.addEventListener('click', function (e) { e.stopPropagation(); list.classList.toggle('hidden'); });
            list.querySelectorAll('[data-branch]').forEach(function (o) {
                o.addEventListener('click', function () {
                    document.getElementById('branch-input').value = o.dataset.branch;
                    document.getElementById('branch-form').submit();
                });
            });
            document.addEventListener('click', function () { list.classList.add('hidden'); });
        })();
        const wrapper = document.getElementById('profile-menu-wrapper');
        const btn = document.getElementById('profile-menu-btn');
        const dropdown = document.getElementById('profile-menu-dropdown');
        const arrow = document.getElementById('profile-menu-arrow');

        if (!wrapper || !btn || !dropdown) return;

        function closeDropdown() {
            dropdown.classList.add('hidden');
            if (arrow) arrow.classList.remove('rotate-180');
        }

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isHidden = dropdown.classList.contains('hidden');
            if (isHidden) {
                dropdown.classList.remove('hidden');
                if (arrow) arrow.classList.add('rotate-180');
            } else {
                closeDropdown();
            }
        });

        document.addEventListener('click', function (e) {
            if (!wrapper.contains(e.target)) {
                closeDropdown();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDropdown();
            }
        });
    });
</script>