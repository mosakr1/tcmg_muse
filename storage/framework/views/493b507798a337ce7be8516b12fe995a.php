<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="rtl" class="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'TCMG - نظام إدارة مكتب المحاماة'); ?></title>

    <!-- Type: Janna LT, loaded by css/tcmg-type.css -->

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['janna reg', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        canvas: '#0b1221',
                        card: '#121d33',
                        sidebar: '#10192e',
                        gold: '#9a6b2f',
                        crimson: '#8b2635',
                        ice: '#5b8fb9',
                    }
                }
            }
        }
    </script>

    <?php if(file_exists(public_path('build/manifest.json'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php endif; ?>

    <style>
        html,
        body {
            font-family: 'janna reg', ui-sans-serif, system-ui, sans-serif;
            font-weight: 600;
            background-color: #0b1221;
            color: #ffffff;
            height: 100vh;
            overflow: hidden;
        }

        .no-scrollbar, * { scrollbar-width: none; }
        *::-webkit-scrollbar { width: 0 !important; height: 0 !important; display: none !important; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .tcmg-modal-backdrop, .fixed.inset-0[class*="z-"] {
            position: fixed !important; inset: 0 !important; min-height: 100dvh;
            z-index: 100 !important; background: rgba(2, 6, 18, .78) !important;
            box-shadow: 0 0 0 100vmax rgba(2, 6, 18, .78);
        }
        @media (max-width: 1023px) {
            #tcmg-sidebar-shell { position: fixed; top: 0; bottom: 0; right: 0; z-index: 120;
                transform: translateX(105%); transition: transform .25s ease; width: 15rem; max-width: 85vw; }
            #tcmg-sidebar-shell.is-open { transform: translateX(0); }
            #tcmg-sidebar-backdrop.is-visible { display: block; }
        }
        html[dir="ltr"] header { padding-left: 1.5rem !important; justify-content: flex-start !important; }
        html[dir="ltr"] .tcmg-topbar-search { order: 1; margin-left: 12rem !important; margin-right: auto !important; flex: 0 1 28rem !important; max-width: 28rem !important; }
        html[dir="ltr"] .tcmg-topbar-group { order: 2; flex-direction: row-reverse; }
        html[dir="ltr"] .tcmg-topbar-spacer { display: none !important; }
        html[dir="ltr"] .text-right { text-align: left !important; }
        html[dir="ltr"] input, html[dir="ltr"] textarea, html[dir="ltr"] select { text-align: left; }
        html[dir="ltr"] table th, html[dir="ltr"] table td { text-align: left !important; }
        html[dir="ltr"] #tcmg-sidebar-shell { order: -1; }
        @media (max-width: 1023px) { html[dir="ltr"] #tcmg-sidebar-shell { right: auto; left: 0; transform: translateX(-105%); } html[dir="ltr"] #tcmg-sidebar-shell.is-open { transform: translateX(0); } }
        @media (min-width: 1024px) {
            #tcmg-sidebar-shell { position: relative; transform: none !important; }
            #tcmg-sidebar-backdrop { display: none !important; }
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        svg:not([class*="w-"]) {
            width: 18px;
            height: 18px;
        }


        /* Print / PDF: print the whole page, not only the visible scroll area */
        @media print {
            @page { size: A4 landscape; margin: 10mm; }
            html, body { height: auto !important; min-height: 0 !important; overflow: visible !important; background: #0b1221 !important;
                -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            body > div, body > div > div, main, .h-screen, .overflow-hidden, .overflow-y-auto, .overflow-x-hidden {
                height: auto !important; max-height: none !important; overflow: visible !important; }
            body { zoom: 0.78; }
            table { white-space: normal !important; }
            main { display: block !important; padding: 0 !important; }
            #tcmg-sidebar-shell, #tcmg-sidebar-backdrop, header, #tcmg-toast-host { display: none !important; }
            .fixed.inset-0 { display: none !important; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            tr, .break-inside-avoid { break-inside: avoid; }
            thead { display: table-header-group; }
        }
        #tcmg-toast-host { position: fixed; top: 16px; left: 50%; transform: translateX(-50%); z-index: 9999;
            display: flex; flex-direction: column; gap: 8px; align-items: center; pointer-events: none; width: max-content; max-width: 92vw; }
        .tcmg-toast { pointer-events: auto; padding: 10px 18px; border-radius: 10px; font-size: 14px; color: #fff;
            background: #121d33; border: 1px solid #9a6b2f; box-shadow: 0 10px 30px rgba(0,0,0,.45);
            transition: opacity .3s ease, transform .3s ease; }
        .tcmg-toast.is-error { border-color: #ef4444; background: #3b1219; }
        .tcmg-toast.is-hiding { opacity: 0; transform: translateY(-8px); }

        .tcmg-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 14px;
            height: 14px;
            border: 1.3px solid rgba(148, 163, 184, 0.75);
            border-radius: 3px;
            background-color: transparent;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .tcmg-checkbox:hover {
            border-color: #ffffff;
        }

        .tcmg-checkbox:checked {
            background-color: #172440;
            border-color: #9a6b2f;
        }

        .tcmg-checkbox:checked::after {
            content: "";
            width: 8px;
            height: 4.5px;
            border-left: 1.6px solid #ffffff;
            border-bottom: 1.6px solid #ffffff;
            transform: rotate(-45deg) translateY(-0.5px);
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/tcmg-type.css')); ?>">
</head>

<?php
        $layoutUserSettings = auth()->check() ? (\App\Models\UserSetting::where('user_id', auth()->id())->first()?->settings ?? []) : [];
    ?>
<body class="tcmg-dash" data-date-format="<?php echo e($layoutUserSettings['date_format'] ?? 'DD/MM/YY'); ?>" data-currency="<?php echo e($layoutUserSettings['currency'] ?? 'EGP'); ?>" data-language="<?php echo e($layoutUserSettings['language'] ?? 'ar'); ?>" data-timezone="<?php echo e($layoutUserSettings['timezone'] ?? 'Africa/Cairo'); ?>"
    class="bg-[#0b1221] text-white h-screen overflow-hidden no-scrollbar antialiased selection:bg-[#9a6b2f]/30 selection:text-white">
    <script>
        // Shared Arabic-aware search normalizer used by every table filter.
        window.tcmgNormalizeSearchText = function (value) {
            return String(value == null ? '' : value)
                .replace(/[\u064B-\u065F\u0670\u06D6-\u06ED]/g, '')
                .replace(/[أإآٱٲٳ]/g, 'ا')
                .replace(/ة/g, 'ه')
                .replace(/ى/g, 'ي')
                .replace(/ؤ/g, 'و')
                .replace(/ئ/g, 'ي')
                .replace(/ـ/g, '')
                .replace(/[٠-٩]/g, function (digit) { return String('٠١٢٣٤٥٦٧٨٩'.indexOf(digit)); })
                .replace(/[۰-۹]/g, function (digit) { return String('۰۱۲۳۴۵۶۷۸۹'.indexOf(digit)); })
                .replace(/\s+/g, ' ')
                .trim()
                .toLocaleLowerCase();
        };
    </script>
    <div id="tcmg-toast-host" role="status" aria-live="polite"></div>
    <div dir="ltr" class="h-screen w-full flex overflow-hidden bg-[#0b1221]">
        <!-- Main Content Area (Left in LTR: Fixed Topbar + Scrollable Content) -->
        <div dir="rtl" class="flex-1 flex flex-col h-screen min-w-0 overflow-hidden">
            <!-- Fixed Topbar -->
            <div class="shrink-0 z-20 bg-[#0b1221]">
                <?php echo $__env->make('partials.topbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>

            <!-- Scrollable Page Content (Hidden Scrollbar) -->
            <main class="flex-1 overflow-y-auto overflow-x-hidden no-scrollbar px-6 pb-8 pt-2 min-w-0">
                <?php if($errors->any()): ?>
                    <div class="mb-4 rounded-lg border border-red-500/70 bg-red-950/40 px-4 py-3 text-sm text-red-100" role="alert">
                        <ul class="list-disc pr-5 space-y-1">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>

        <!-- Responsive sidebar: fixed desktop, slide-in drawer on mobile -->
        <button type="button" id="tcmg-sidebar-backdrop" class="hidden fixed inset-0 bg-black/70 z-[110]" aria-label="إغلاق القائمة"></button>
        <div id="tcmg-sidebar-shell" class="h-screen shrink-0 overflow-y-auto no-scrollbar z-30 bg-[#10192e]">
            <?php echo $__env->make('partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <!-- Lucide Icons + Chart.js -->
    <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('tcmg-sidebar-shell');
            const sidebarBackdrop = document.getElementById('tcmg-sidebar-backdrop');
            const sidebarToggle = document.getElementById('mobile-sidebar-toggle');
            const closeSidebar = () => {
                if (sidebar) sidebar.classList.remove('is-open');
                if (sidebarBackdrop) sidebarBackdrop.classList.remove('is-visible');
            };
            if (sidebarToggle && sidebar && sidebarBackdrop) {
                sidebarToggle.addEventListener('click', () => {
                    sidebar.classList.toggle('is-open');
                    sidebarBackdrop.classList.toggle('is-visible');
                });
                sidebarBackdrop.addEventListener('click', closeSidebar);
                document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
            }

            const syncBulkActions = () => {
                document.querySelectorAll('button[id*="editSelected"], button[id*="deleteSelected"]').forEach(button => {
                    const section = button.closest('section') || button.closest('[data-table-section]') || button.parentElement?.parentElement?.parentElement;
                    const selected = section ? section.querySelectorAll('input[type="checkbox"]:checked').length : 0;
                    const disabled = selected === 0;
                    button.disabled = disabled;
                    button.classList.toggle('opacity-40', disabled);
                    button.classList.toggle('cursor-not-allowed', disabled);
                    button.setAttribute('aria-disabled', disabled ? 'true' : 'false');
                });
            };
            document.addEventListener('change', e => {
                if (e.target.matches('input[type="checkbox"]')) syncBulkActions();
            });
            syncBulkActions();
            document.querySelectorAll('button[id*="editSelected"], button[id*="deleteSelected"]').forEach(button => {
                button.addEventListener('click', e => {
                    if (button.disabled) { e.preventDefault(); e.stopImmediatePropagation(); }
                }, true);
            });


            // Charts are server-fed from the rolling last-10-month window. Reload once
            // the selected timezone enters a new month so every chart receives fresh buckets.
            if (document.querySelector('canvas')) {
                const timezone = document.body.dataset.timezone || 'Africa/Cairo';
                const monthKey = () => {
                    const parts = new Intl.DateTimeFormat('en-CA', { year: 'numeric', month: '2-digit', timeZone: timezone }).formatToParts(new Date());
                    const values = Object.fromEntries(parts.map(part => [part.type, part.value]));
                    return `${values.year}-${values.month}`;
                };
                let renderedMonth = monthKey();
                window.setInterval(function () {
                    const currentMonth = monthKey();
                    if (currentMonth !== renderedMonth) window.location.reload();
                }, 60 * 1000);
            }

            const focusRecord = new URLSearchParams(window.location.search).get('focus_record');
            if (focusRecord) {
                const target = document.querySelector(`[data-id="${CSS.escape(focusRecord)}"], [data-record-id="${CSS.escape(focusRecord)}"]`);
                if (target) {
                    // A result can point at a row the table's own paging keeps hidden: show it while it is highlighted.
                    const wasHidden = getComputedStyle(target).display === 'none';
                    if (wasHidden) target.style.display = '';
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    target.classList.add('ring-2', 'ring-[#9a6b2f]', 'bg-[#1b2a46]');
                    window.setTimeout(() => {
                        target.classList.remove('ring-2', 'ring-[#9a6b2f]', 'bg-[#1b2a46]');
                        if (wasHidden) target.style.display = 'none';
                    }, 6000);
                }
            }

            const preferredDateFormat = document.body.dataset.dateFormat || 'DD/MM/YY';
            document.querySelectorAll('td, .tcmg-date').forEach(function (cell) {
                const original = cell.textContent.trim();
                const match = original.match(/^(\d{4})-(\d{2})-(\d{2})(.*)$/);
                if (!match) return;
                const [, year, month, day, rest] = match;
                const formatted = preferredDateFormat === 'YYYY-MM-DD' ? `${year}-${month}-${day}` : preferredDateFormat === 'MM/DD/YYYY' ? `${month}/${day}/${year}` : preferredDateFormat === 'DD/MM/YYYY' ? `${day}/${month}/${year}` : `${day}/${month}/${year.slice(-2)}`;
                cell.textContent = formatted + rest;
            });
            const currency = document.body.dataset.currency || 'EGP';
            document.querySelectorAll('.col-price, .col-expenses, .col-salary').forEach(function (cell) {
                const raw = cell.textContent.trim();
                if (!raw || !/^-?\d+(?:[.,]\d+)?$/.test(raw)) return;
                const numeric = Number(raw.replace(',', '.'));
                if (!Number.isFinite(numeric)) return;
                cell.textContent = new Intl.NumberFormat(document.body.dataset.language === 'en' ? 'en' : 'ar-EG', {style: 'currency', currency: currency, maximumFractionDigits: 2}).format(numeric);
            });
            const successToast = document.getElementById('tcmg-success-toast');
            if (successToast) {
                window.setTimeout(function () {
                    successToast.classList.add('opacity-0');
                    window.setTimeout(function () { successToast.remove(); }, 300);
                }, 2000);
            }
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>

    <script>
        // One shared toast for the whole project: fixed at the top of the visible screen, disappears after 2 seconds.
        window.tcmgToast = function (message, type) {
            var host = document.getElementById('tcmg-toast-host');
            if (!host || !message) return;
            host.innerHTML = '';
            var el = document.createElement('div');
            el.className = 'tcmg-toast' + (type === 'error' ? ' is-error' : '');
            el.textContent = message;
            host.appendChild(el);
            clearTimeout(window.__tcmgToastTimer);
            window.__tcmgToastTimer = setTimeout(function () {
                el.classList.add('is-hiding');
                setTimeout(function () { el.remove(); }, 320);
            }, 2000);
        };
        // Every successful delete request (single or bulk, any page) shows the "deleted" toast.
        (function () {
            var nativeFetch = window.fetch.bind(window);
            window.fetch = function (input, init) {
                var isDelete = false;
                try {
                    var method = String((init && init.method) || (input && input.method) || 'GET').toUpperCase();
                    var body = init && typeof init.body === 'string' ? init.body : '';
                    isDelete = method === 'DELETE' || (method === 'POST' && /"_method"\s*:\s*"DELETE"/.test(body));
                } catch (e) {}
                var promise = nativeFetch(input, init);
                if (isDelete) {
                    promise.then(function (res) {
                        window.tcmgToast(res.ok ? 'تم الحذف بنجاح' : 'تعذر الحذف', res.ok ? 'success' : 'error');
                        if (res.ok && typeof window.tcmgRefreshPageData === 'function') window.tcmgRefreshPageData();
                    }).catch(function () { window.tcmgToast('تعذر الاتصال بالخادم', 'error'); });
                }
                return promise;
            };
        })();
        document.addEventListener('DOMContentLoaded', function () {
            <?php if(session('status')): ?>
                window.tcmgToast(<?php echo json_encode(session('status'), 15, 512) ?>);
            <?php endif; ?>
        });
    </script>
    <script>
        // Project-wide form layer: save without reloading the page, and mark empty
        // required fields red inline instead of letting the browser show a bubble.
        (function () {
            var meta = document.querySelector('meta[name="csrf-token"]');
            var token = meta ? meta.getAttribute('content') : '';
            var MSG = {
                required: 'هذا الحقل مطلوب',
                match: 'كلمتا المرور غير متطابقتين',
                email: 'البريد الإلكتروني غير صحيح',
                number: 'أدخل رقمًا صحيحًا',
                short: 'القيمة أقصر من المسموح',
                invalid: 'قيمة غير صحيحة'
            };

            function killNativeBubbles() {
                document.querySelectorAll('form').forEach(function (form) {
                    if (!form.hasAttribute('data-tcmg-native')) form.noValidate = true;
                });
            }
            killNativeBubbles();

            function fieldsOf(form) {
                return Array.prototype.slice.call(form.querySelectorAll('input, select, textarea')).filter(function (f) {
                    var t = (f.type || '').toLowerCase();
                    return !f.disabled && t !== 'hidden' && t !== 'submit' && t !== 'button' && t !== 'file' && t !== 'checkbox' && t !== 'radio';
                });
            }

            function errorHost(field) {
                return field.closest('div.relative') || field;
            }

            function clearField(field) {
                if (!field) return;
                field.classList.remove('tcmg-invalid');
                field.style.outline = '';
                field.style.outlineOffset = '';
                var host = errorHost(field);
                var next = host.nextElementSibling;
                if (next && next.classList && next.classList.contains('tcmg-field-error')) next.remove();
                var group = host.parentElement;
                if (group) {
                    Array.prototype.slice.call(group.children).forEach(function (child) {
                        if (child.classList && child.classList.contains('tcmg-field-error')) child.remove();
                    });
                }
            }

            function markField(field, message) {
                if (!field) return;
                clearField(field);
                field.classList.add('tcmg-invalid');
                field.style.outline = '2px solid #ef4444';
                field.style.outlineOffset = '0px';
                var err = document.createElement('p');
                err.className = 'tcmg-field-error';
                err.setAttribute('dir', 'rtl');
                err.style.cssText = 'margin:4px 0 0;font-size:11px;font-weight:700;color:#f87171;text-align:right;line-height:1.4';
                err.textContent = message;
                errorHost(field).insertAdjacentElement('afterend', err);
            }

            function validateForm(form) {
                var first = null;
                fieldsOf(form).forEach(function (f) {
                    clearField(f);
                    var val = (f.value == null ? '' : String(f.value)).trim();
                    var required = f.required || f.getAttribute('data-required') === '1';
                    if (required && val === '') {
                        markField(f, MSG.required);
                        if (!first) first = f;
                        return;
                    }
                    if (val === '') return;
                    if (f.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
                        markField(f, MSG.email);
                        if (!first) first = f;
                        return;
                    }
                    if (f.type === 'number' && !/^-?\d+(\.\d+)?$/.test(val)) {
                        markField(f, MSG.number);
                        if (!first) first = f;
                        return;
                    }
                    var min = parseInt(f.getAttribute('minlength') || '0', 10);
                    if (min && val.length < min) {
                        markField(f, MSG.short);
                        if (!first) first = f;
                        return;
                    }
                    var matchName = f.getAttribute('data-tcmg-match');
                    if (matchName) {
                        var other = form.elements[matchName];
                        var otherValue = other ? String(other.value == null ? '' : other.value).trim() : '';
                        if (otherValue !== val) {
                            markField(f, MSG.match);
                            if (!first) first = f;
                        }
                    }
                });
                if (first) {
                    try {
                        first.focus({ preventScroll: true });
                        first.scrollIntoView({ block: 'center', behavior: 'smooth' });
                    } catch (e) {
                        try { first.focus(); } catch (e2) {}
                    }
                }
                return !first;
            }

            function applyServerErrors(form, errors) {
                if (!errors) return;
                Object.keys(errors).forEach(function (name) {
                    var field = form.elements[name];
                    if (!field) return;
                    if (typeof field.length === 'number' && !field.tagName) field = field[0];
                    if (!field || !field.tagName) return;
                    var messages = Array.isArray(errors[name]) ? errors[name] : [errors[name]];
                    var message = messages.find(function (item) { return typeof item === 'string' && item.trim() !== ''; });
                    markField(field, message || MSG.invalid);
                });
            }

            // Remember how each modal is built so closing it never changes its layout classes.
            function rememberModal(el) {
                if (!el || !el.dataset || el.dataset.tcmgBaseClass) return;
                el.dataset.tcmgBaseClass = el.className;
            }
            function rememberAllModals() {
                document.querySelectorAll('div.fixed.inset-0').forEach(rememberModal);
            }
            rememberAllModals();

            // A long form keeps its scroll offset between opens, so every modal starts at the top.
            function resetModalScroll(el) {
                if (!el) return;
                el.scrollTop = 0;
                el.querySelectorAll('*').forEach(function (node) {
                    if (node.scrollHeight > node.clientHeight + 4 && (node.scrollTop || 0) !== 0) node.scrollTop = 0;
                });
                if (el.scrollTop !== 0) el.scrollTop = 0;
            }
            window.tcmgResetModalScroll = resetModalScroll;

            var modalWatcher = null;
            function watchModals() {
                if (modalWatcher || typeof MutationObserver === 'undefined') return;
                modalWatcher = new MutationObserver(function (mutations) {
                    mutations.forEach(function (mutation) {
                        var el = mutation.target;
                        if (!el || el.nodeType !== 1 || !el.classList) return;
                        if (!el.classList.contains('fixed') || !el.classList.contains('inset-0')) return;
                        if (el.classList.contains('hidden')) return;
                        resetModalScroll(el);
                    });
                });
                document.querySelectorAll('div.fixed.inset-0').forEach(function (el) {
                    modalWatcher.observe(el, { attributes: true, attributeFilter: ['class'] });
                });
            }
            watchModals();

            function restoreModalBase(el) {
                rememberModal(el);
                if (el.dataset.tcmgBaseClass) el.className = el.dataset.tcmgBaseClass;
            }

            window.tcmgOpenModal = function (el) {
                if (!el) return;
                restoreModalBase(el);
                el.classList.remove('hidden');
                resetModalScroll(el);
            };

            window.tcmgCloseModal = function (el) {
                if (!el) return;
                restoreModalBase(el);
                el.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            };

            function closeFormModal(form) {
                var el = form.parentElement;
                while (el && el !== document.body) {
                    if (el.classList && el.classList.contains('fixed') && el.classList.contains('inset-0')) {
                        window.tcmgCloseModal(el);
                        return true;
                    }
                    el = el.parentElement;
                }
                return false;
            }

            function decorate(scope) {
                if (!scope) return;
                var preferredDateFormat = document.body.dataset.dateFormat || 'DD/MM/YY';
                scope.querySelectorAll('.col-created-at, .col-meeting-date, .col-first-session, .col-last-session, .col-next-session, .col-day, .col-start-date').forEach(function (cell) {
                    var original = cell.textContent.trim();
                    var match = original.match(/^(\d{4})-(\d{2})-(\d{2})(.*)$/);
                    if (!match) return;
                    var year = match[1], month = match[2], day = match[3], rest = match[4];
                    var formatted = preferredDateFormat === 'YYYY-MM-DD' ? year + '-' + month + '-' + day : preferredDateFormat === 'MM/DD/YYYY' ? month + '/' + day + '/' + year : preferredDateFormat === 'DD/MM/YYYY' ? day + '/' + month + '/' + year : day + '/' + month + '/' + year.slice(-2);
                    cell.textContent = formatted + rest;
                });
                var currency = document.body.dataset.currency || 'EGP';
                scope.querySelectorAll('.col-price, .col-expenses, .col-salary').forEach(function (cell) {
                    var raw = cell.textContent.trim();
                    if (!raw || !/^-?\d+(?:[.,]\d+)?$/.test(raw)) return;
                    var numeric = Number(raw.replace(',', '.'));
                    if (!Number.isFinite(numeric)) return;
                    cell.textContent = new Intl.NumberFormat(document.body.dataset.language === 'en' ? 'en' : 'ar-EG', { style: 'currency', currency: currency, maximumFractionDigits: 2 }).format(numeric);
                });
            }

            async function syncRow(tableSelector, id) {
                if (!tableSelector || !id) return false;
                var tbody = document.querySelector(tableSelector + ' tbody');
                if (!tbody) return false;
                try {
                    var doc = await fetchPageDoc(true);
                    if (!doc) return false;
                    var src = doc.querySelector(tableSelector + ' tbody tr[data-id="' + id + '"]');
                    if (!src) return false;
                    var row = document.importNode(src, true);
                    var existing = tbody.querySelector('tr[data-id="' + id + '"]');
                    if (existing) {
                        existing.replaceWith(row);
                    } else {
                        // keep the server's order (e.g. pinned admin row first): go right after the row that precedes it there
                        var prev = src.previousElementSibling;
                        var anchor = prev ? tbody.querySelector('tr[data-id="' + prev.getAttribute('data-id') + '"]') : null;
                        if (anchor) anchor.insertAdjacentElement('afterend', row);
                        else tbody.insertBefore(row, tbody.firstElementChild);
                    }
                    decorate(row);
                    var fn = window.tcmgRefreshFns && window.tcmgRefreshFns[tableSelector];
                    if (typeof fn === 'function') fn();
                    if (window.lucide) window.lucide.createIcons();
                    return true;
                } catch (e) {
                    return false;
                }
            }

            // Refresh server-rendered cells in place (keeps the page's own row listeners alive).
            async function syncTableRows(tableSelector) {
                if (!tableSelector) return false;
                var tbody = document.querySelector(tableSelector + ' tbody');
                if (!tbody) return false;
                try {
                    var doc = await fetchPageDoc(true);
                    if (!doc) return false;
                    var srcBody = doc.querySelector(tableSelector + ' tbody');
                    if (!srcBody) return false;
                    tbody.querySelectorAll('tr[data-id]').forEach(function (row) {
                        var src = srcBody.querySelector('tr[data-id="' + row.getAttribute('data-id') + '"]');
                        if (!src) return;
                        ['data-permission-keys', 'data-country', 'data-role', 'data-status'].forEach(function (attr) {
                            if (src.hasAttribute(attr)) row.setAttribute(attr, src.getAttribute(attr));
                        });
                        ['.cell-permissions', '.cell-country', '.cell-role', '.cell-status'].forEach(function (sel) {
                            var srcCell = src.querySelector(sel);
                            var dstCell = row.querySelector(sel);
                            if (srcCell && dstCell) dstCell.textContent = srcCell.textContent;
                        });
                    });
                    var fn = window.tcmgRefreshFns && window.tcmgRefreshFns[tableSelector];
                    if (typeof fn === 'function') fn();
                    return true;
                } catch (e) {
                    return false;
                }
            }

            async function submitAjax(form) {
                if (!validateForm(form)) return;
                var button = form.querySelector('[type="submit"]');
                if (button) {
                    button.disabled = true;
                    button.classList.add('opacity-60');
                }
                var data = null;
                var res = null;
                try {
                    res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                        body: new FormData(form),
                        credentials: 'same-origin'
                    });
                } catch (e) {
                    if (button) {
                        button.disabled = false;
                        button.classList.remove('opacity-60');
                    }
                    if (window.tcmgToast) window.tcmgToast('تعذر الاتصال بالخادم', 'error');
                    return;
                }
                if (button) {
                    button.disabled = false;
                    button.classList.remove('opacity-60');
                }
                try { data = await res.json(); } catch (e) { data = null; }

                if (res.status === 422) {
                    if (data && data.errors) {
                        applyServerErrors(form, data.errors);
                    } else if (data && data.message) {
                        if (window.tcmgToast) window.tcmgToast(data.message, 'error');
                    }
                    return;
                }
                if (!res.ok) {
                    if (window.tcmgToast) window.tcmgToast((data && data.message) || 'تعذر الحفظ', 'error');
                    return;
                }

                var id = data && data.id;
                var tableSelector = form.getAttribute('data-tcmg-table');
                if (!id && tableSelector) {
                    // Controllers that only redirect still tell us which row they wrote through the form action.
                    var match = String(form.action || '').match(/\/(\d+)(?:[\/?#]|$)/);
                    if (match) id = match[1];
                }
                closeFormModal(form);
                if (data && data.avatar_url) {
                    document.querySelectorAll('img').forEach(function (img) {
                        if (img.getAttribute('src') && img.getAttribute('src').indexOf('/storage/avatars/') !== -1) img.src = data.avatar_url;
                    });
                }
                if (tableSelector && id) {
                    await syncRow(tableSelector, id);
                }
                var refreshTable = form.getAttribute('data-tcmg-refresh-table');
                if (refreshTable) {
                    await syncTableRows(refreshTable);
                }
                await window.tcmgRefreshPageData();
                if (form.hasAttribute('data-tcmg-reset')) form.reset();
                if (window.tcmgToast) window.tcmgToast((data && data.message) || 'تم الحفظ بنجاح');
            }

            // ---- branch lock: a non-admin user always works in their own country ----
            <?php if(auth()->check() && auth()->user()->role !== 'admin'): ?>
            (function () {
                var LOCK = <?php echo json_encode(\App\Support\BranchContext::current(), 15, 512) ?>;
                function lockCountry(root) {
                    (root || document).querySelectorAll('select[name="country"]').forEach(function (sel) {
                        var has = Array.prototype.some.call(sel.options, function (o) { return o.value === LOCK; });
                        if (!has) {
                            var o = document.createElement('option'); o.value = LOCK; o.textContent = LOCK; sel.appendChild(o);
                        }
                        if (sel.value !== LOCK) sel.value = LOCK;
                        if (!sel.hasAttribute('data-branch-locked')) {
                            sel.setAttribute('data-branch-locked', '1');
                            sel.setAttribute('tabindex', '-1');
                            sel.setAttribute('aria-readonly', 'true');
                            sel.title = 'الدولة محددة تلقائيا حسب فرعك';
                            sel.style.pointerEvents = 'none';
                            sel.style.opacity = '0.75';
                            sel.style.cursor = 'not-allowed';
                            ['keydown', 'mousedown'].forEach(function (t) {
                                sel.addEventListener(t, function (e) { if (t === 'mousedown' || e.key !== 'Tab') e.preventDefault(); });
                            });
                        }
                    });
                }
                window.tcmgLockCountry = lockCountry;
                document.addEventListener('submit', function (e) { lockCountry(e.target); }, true);
                document.addEventListener('click', function () { setTimeout(lockCountry, 30); setTimeout(lockCountry, 250); }, true);
                document.addEventListener('DOMContentLoaded', function () { lockCountry(); });
                lockCountry();
            })();
            <?php endif; ?>

            document.addEventListener('submit', function (event) {
                var form = event.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (form.hasAttribute('data-tcmg-skip') || form.hasAttribute('data-tcmg-native')) return;
                if (form.hasAttribute('data-tcmg-ajax')) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    submitAjax(form);
                    return;
                }
                if (!validateForm(form)) {
                    event.preventDefault();
                    event.stopImmediatePropagation();
                }
            }, true);

            document.addEventListener('click', function (event) {
                var closer = event.target && event.target.closest ? event.target.closest('[data-tcmg-close-modal]') : null;
                if (!closer) return;
                var modal = closer.closest('div.fixed.inset-0');
                if (modal) {
                    event.preventDefault();
                    window.tcmgCloseModal(modal);
                }
            });

            ['input', 'change'].forEach(function (type) {
                document.addEventListener(type, function (event) {
                    var field = event.target;
                    if (field && field.matches && field.matches('input, select, textarea')) clearField(field);
                }, true);
            });

            // ---- charts + counters: refresh in place from a fresh copy of the page ----
            var pageDocPromise = null;
            var pageDocAt = 0;

            function fetchPageDoc(force) {
                var now = Date.now();
                if (!force && pageDocPromise && now - pageDocAt < 1500) return pageDocPromise;
                pageDocAt = now;
                pageDocPromise = fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, cache: 'no-store', credentials: 'same-origin' })
                    .then(function (res) { return res.text(); })
                    .then(function (html) { return new DOMParser().parseFromString(html, 'text/html'); })
                    .catch(function () { return null; });
                return pageDocPromise;
            }

            window.tcmgPageData = function (key) {
                var el = document.querySelector('script[data-tcmg-page-data="' + key + '"]');
                if (!el) return {};
                try { return JSON.parse(el.textContent); } catch (e) { return {}; }
            };

            window.tcmgChartFns = window.tcmgChartFns || {};
            window.tcmgChart = function (canvas, factory) {
                if (!canvas || !canvas.id) return null;
                var id = canvas.id;
                window.tcmgChartFns[id] = factory;
                var old = window.Chart ? Chart.getChart(canvas) : null;
                if (old) old.destroy();
                return factory();
            };

            window.tcmgRedrawCharts = function () {
                Object.keys(window.tcmgChartFns || {}).forEach(function (id) {
                    var canvas = document.getElementById(id);
                    if (!canvas || !window.Chart) return;
                    var old = Chart.getChart(canvas);
                    if (old) old.destroy();
                    try { window.tcmgChartFns[id](); } catch (e) { /* keep the rest drawing */ }
                });
            };

            window.tcmgRefreshPageData = function () {
                if (!document.querySelector('script[data-tcmg-page-data], [data-tcmg-counter]')) return Promise.resolve(false);
                return fetchPageDoc().then(function (doc) {
                    if (!doc) return false;
                    doc.querySelectorAll('script[data-tcmg-page-data]').forEach(function (src) {
                        var key = src.getAttribute('data-tcmg-page-data');
                        var dst = document.querySelector('script[data-tcmg-page-data="' + key + '"]');
                        if (dst) dst.textContent = src.textContent;
                    });
                    doc.querySelectorAll('[data-tcmg-counter]').forEach(function (src) {
                        var key = src.getAttribute('data-tcmg-counter');
                        var dst = document.querySelector('[data-tcmg-counter="' + key + '"]');
                        if (dst) dst.textContent = src.textContent;
                    });
                    if (typeof window.tcmgDataReload === 'function') {
                        try { window.tcmgDataReload(); } catch (e) {}
                    }
                    window.tcmgRedrawCharts();
                    return true;
                });
            };

            window.tcmgRefreshFns = window.tcmgRefreshFns || {};
            window.tcmgValidateForm = validateForm;
            window.tcmgMarkField = markField;
            window.tcmgClearField = clearField;
            window.tcmgSyncRow = syncRow;
            window.tcmgSyncTableRows = syncTableRows;
            document.addEventListener('DOMContentLoaded', function () {
                killNativeBubbles();
                rememberAllModals();
                watchModals();
            });
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
    <?php if(auth()->guard()->check()): ?>
        <?php echo $__env->make('partials.profile-modals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
</body>

</html><?php /**PATH C:\xampp\htdocs\tcmg\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>