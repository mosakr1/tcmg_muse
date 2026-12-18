<?php
    $tcmgHasAvatar = !empty(($layoutUserSettings ?? [])['avatar_path']);
    $tcmgAvatarFallback = 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=1e2d4a&color=ffffff&bold=true';
?>
<div id="tcmgAvatarModal" data-upload-url="<?php echo e(route('profile.avatar.update')); ?>"
    data-delete-url="<?php echo e(route('profile.avatar.delete')); ?>"
    data-has-avatar="<?php echo e($tcmgHasAvatar ? '1' : '0'); ?>"
    data-fallback-url="<?php echo e($tcmgAvatarFallback); ?>"
    class="fixed inset-0 z-[140] hidden flex items-start justify-center overflow-y-auto bg-[#050914]/85 p-3 sm:p-4">
    <div class="w-full max-w-md flex flex-col bg-[#121d33] border border-[#283b61] rounded-xl overflow-hidden shadow-2xl"
        style="max-height:calc(100vh - 24px);max-height:calc(100dvh - 24px)">
        <div class="px-5 py-4 border-b border-[#283b61]/70 flex items-center justify-between gap-3 shrink-0">
            <h3 class="text-base font-bold text-white">الصورة الشخصية</h3>
            <button type="button" data-tcmg-close-modal class="text-slate-400 hover:text-white text-xl leading-none" aria-label="إغلاق">&times;</button>
        </div>
        <div class="p-5 space-y-4 overflow-y-auto min-h-0 flex-1">
            <div class="flex items-center gap-2">
                <button type="button" id="tcmgAvatarPick"
                    class="px-4 py-2 rounded-md bg-[#172440] hover:bg-[#1e2d4a] border border-[#283b61] text-white text-xs font-semibold">اختيار صورة</button>
                <button type="button" id="tcmgAvatarDelete"
                    class="px-4 py-2 rounded-md bg-[#2a1620] hover:bg-[#3a1d24] border border-[#7a3340] text-[#f0a5b0] text-xs font-semibold <?php echo e($tcmgHasAvatar ? '' : 'hidden'); ?>">حذف الصورة</button>
            </div>
            <span class="block text-[11px] text-slate-400 text-right">اسحب الصورة لتحريكها، وحرّك الشريط للتكبير أو التصغير</span>
            <div id="tcmgAvatarStage"
                class="relative mx-auto aspect-square rounded-lg overflow-hidden bg-[#0f182b] cursor-move touch-none select-none"
                style="width:min(100%, max(150px, calc(100vh - 330px)));width:min(100%, max(150px, calc(100dvh - 330px)))">
                <img id="tcmgAvatarImg" alt="" class="absolute left-0 top-0 max-w-none pointer-events-none" style="display:none">
                <div class="absolute inset-0 pointer-events-none" style="box-shadow:0 0 0 9999px rgba(5,9,20,.62);border-radius:9999px"></div>
                <div class="absolute inset-0 pointer-events-none rounded-full border-2 border-[#9a6b2f]/80"></div>
                <div id="tcmgAvatarEmpty" class="absolute inset-0 flex items-center justify-center text-xs text-slate-400">لم تختر صورة بعد</div>
            </div>
            <input type="range" id="tcmgAvatarZoom" min="1" max="3" step="0.01" value="1"
                class="w-full accent-[#9a6b2f]" disabled>
            <p id="tcmgAvatarError" class="hidden text-[11px] font-bold text-red-300 text-right"></p>
        </div>
        <div class="px-5 py-4 border-t border-[#283b61]/70 flex items-center justify-end gap-2 shrink-0">
            <button type="button" data-tcmg-close-modal
                class="px-4 py-2 rounded-md bg-[#172440] border border-[#283b61] text-slate-200 text-xs">إلغاء</button>
            <button type="button" id="tcmgAvatarSave"
                class="px-5 py-2 rounded-md bg-[#9a6b2f] hover:bg-[#b07f3b] text-white text-xs font-bold disabled:opacity-50" disabled>حفظ</button>
        </div>
        <input type="file" id="tcmgAvatarFile" accept="image/png,image/jpeg,image/webp" class="hidden">
    </div>
</div>

<script>
    (function () {
        var avatarModal = document.getElementById('tcmgAvatarModal');
        if (!avatarModal) return;

        var stage = document.getElementById('tcmgAvatarStage');
        var img = document.getElementById('tcmgAvatarImg');
        var empty = document.getElementById('tcmgAvatarEmpty');
        var fileInput = document.getElementById('tcmgAvatarFile');
        var pick = document.getElementById('tcmgAvatarPick');
        var zoom = document.getElementById('tcmgAvatarZoom');
        var save = document.getElementById('tcmgAvatarSave');
        var errorBox = document.getElementById('tcmgAvatarError');
        var deleteBtn = document.getElementById('tcmgAvatarDelete');
        var token = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        var uploadUrl = avatarModal.getAttribute('data-upload-url');
        var deleteUrl = avatarModal.getAttribute('data-delete-url');
        var fallbackUrl = avatarModal.getAttribute('data-fallback-url') || '';
        var stageSize = 0, naturalW = 0, naturalH = 0, baseScale = 1, zoomValue = 1, offsetX = 0, offsetY = 0, loaded = false;

        function showError(message) { errorBox.textContent = message; errorBox.classList.remove('hidden'); }
        function clearError() { errorBox.classList.add('hidden'); errorBox.textContent = ''; }
        function totalScale() { return baseScale * zoomValue; }

        function clampOffsets() {
            var scale = totalScale();
            var width = naturalW * scale, height = naturalH * scale;
            offsetX = Math.min(0, Math.max(stageSize - width, offsetX));
            offsetY = Math.min(0, Math.max(stageSize - height, offsetY));
        }

        function paint() {
            var scale = totalScale();
            img.style.width = (naturalW * scale) + 'px';
            img.style.height = (naturalH * scale) + 'px';
            img.style.left = offsetX + 'px';
            img.style.top = offsetY + 'px';
        }

        function fitToStage() {
            stageSize = stage.clientWidth || 320;
            if (!naturalW || !naturalH) return;
            baseScale = Math.max(stageSize / naturalW, stageSize / naturalH);
            zoomValue = 1;
            zoom.value = 1;
            offsetX = (stageSize - naturalW * baseScale) / 2;
            offsetY = (stageSize - naturalH * baseScale) / 2;
            clampOffsets();
            paint();
        }

        function loadFile(file) {
            if (!file) return;
            if (!/^image\//.test(file.type)) { showError('الملف المختار ليس صورة.'); return; }
            clearError();
            var reader = new FileReader();
            reader.onload = function (event) {
                img.onload = function () {
                    naturalW = img.naturalWidth;
                    naturalH = img.naturalHeight;
                    loaded = true;
                    img.style.display = 'block';
                    empty.style.display = 'none';
                    save.disabled = false;
                    zoom.disabled = false;
                    fitToStage();
                };
                img.src = event.target.result;
            };
            reader.readAsDataURL(file);
        }

        pick.addEventListener('click', function () { fileInput.click(); });
        fileInput.addEventListener('change', function () { loadFile(fileInput.files && fileInput.files[0]); });

        zoom.addEventListener('input', function () {
            var centerX = (stageSize / 2 - offsetX) / totalScale();
            var centerY = (stageSize / 2 - offsetY) / totalScale();
            zoomValue = parseFloat(zoom.value) || 1;
            offsetX = stageSize / 2 - centerX * totalScale();
            offsetY = stageSize / 2 - centerY * totalScale();
            clampOffsets();
            paint();
        });

        var drag = null;
        stage.addEventListener('pointerdown', function (event) {
            if (!loaded) return;
            drag = { x: event.clientX, y: event.clientY, startX: offsetX, startY: offsetY };
            try { stage.setPointerCapture(event.pointerId); } catch (e) {}
        });
        stage.addEventListener('pointermove', function (event) {
            if (!drag) return;
            offsetX = drag.startX + (event.clientX - drag.x);
            offsetY = drag.startY + (event.clientY - drag.y);
            clampOffsets();
            paint();
        });
        ['pointerup', 'pointercancel', 'pointerleave'].forEach(function (type) {
            stage.addEventListener(type, function () { drag = null; });
        });

        function resetStage() {
            loaded = false;
            naturalW = 0;
            naturalH = 0;
            img.style.display = 'none';
            img.removeAttribute('src');
            empty.style.display = '';
            save.disabled = true;
            zoom.disabled = true;
            zoom.value = 1;
            fileInput.value = '';
        }

        if (deleteBtn) {
            deleteBtn.addEventListener('click', function () {
                if (!confirm('هل تريد حذف الصورة الشخصية؟ سيتم الرجوع إلى الأحرف الأولى من اسمك.')) return;
                var label = deleteBtn.textContent;
                deleteBtn.disabled = true;
                deleteBtn.textContent = 'جارٍ الحذف...';
                fetch(deleteUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    credentials: 'same-origin'
                }).then(function (response) {
                    return response.json().catch(function () { return null; }).then(function (data) {
                        return { ok: response.ok, data: data };
                    });
                }).then(function (result) {
                    deleteBtn.disabled = false;
                    deleteBtn.textContent = label;
                    if (!result.ok || !result.data || !result.data.ok) {
                        showError((result.data && result.data.message) || 'تعذر حذف الصورة.');
                        return;
                    }
                    var newUrl = result.data.avatar_url || fallbackUrl;
                    if (newUrl) {
                        document.querySelectorAll('img[data-tcmg-avatar]').forEach(function (element) { element.src = newUrl; });
                    }
                    deleteBtn.classList.add('hidden');
                    resetStage();
                    avatarModal.classList.add('hidden');
                    if (window.tcmgToast) window.tcmgToast(result.data.message || 'تم حذف الصورة الشخصية.');
                }).catch(function () {
                    deleteBtn.disabled = false;
                    deleteBtn.textContent = label;
                    showError('تعذر الاتصال بالخادم.');
                });
            });
        }

        window.addEventListener('resize', function () {
            if (avatarModal.classList.contains('hidden') || loaded) return;
            fitToStage();
        });

        window.tcmgOpenAvatar = function () {
            if (window.tcmgOpenModal) window.tcmgOpenModal(avatarModal);
            else avatarModal.classList.remove('hidden');
            avatarModal.scrollTop = 0;
            clearError();
            setTimeout(fitToStage, 40);
        };

        save.addEventListener('click', function () {
            if (!loaded) return;
            var size = 512;
            var canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            var context = canvas.getContext('2d');
            var scale = totalScale();
            var sourceX = -offsetX / scale;
            var sourceY = -offsetY / scale;
            var sourceSize = stageSize / scale;
            context.fillStyle = '#0f182b';
            context.fillRect(0, 0, size, size);
            context.drawImage(img, sourceX, sourceY, sourceSize, sourceSize, 0, 0, size, size);

            canvas.toBlob(function (blob) {
                if (!blob) { showError('تعذر تجهيز الصورة، جرّب صورة أخرى.'); return; }
                var formData = new FormData();
                formData.append('avatar', blob, 'avatar.png');
                save.disabled = true;
                var label = save.textContent;
                save.textContent = 'جارٍ الحفظ...';
                fetch(uploadUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: formData,
                    credentials: 'same-origin'
                }).then(function (response) {
                    return response.json().catch(function () { return null; }).then(function (data) {
                        return { ok: response.ok, data: data };
                    });
                }).then(function (result) {
                    save.disabled = false;
                    save.textContent = label;
                    if (!result.ok) {
                        var message = (result.data && result.data.message) || 'تعذر حفظ الصورة.';
                        if (result.data && result.data.errors && result.data.errors.avatar) message = result.data.errors.avatar[0];
                        showError(message);
                        return;
                    }
                    var newUrl = result.data && result.data.avatar_url;
                    if (newUrl) {
                        document.querySelectorAll('img[data-tcmg-avatar]').forEach(function (element) { element.src = newUrl; });
                    }
                    if (deleteBtn) deleteBtn.classList.remove('hidden');
                    avatarModal.classList.add('hidden');
                    if (window.tcmgToast) window.tcmgToast((result.data && result.data.message) || 'تم تحديث الصورة الشخصية.');
                }).catch(function () {
                    save.disabled = false;
                    save.textContent = label;
                    showError('تعذر الاتصال بالخادم.');
                });
            }, 'image/png');
        });

        var avatarTrigger = document.getElementById('tcmgOpenAvatarBtn');
        if (avatarTrigger) avatarTrigger.addEventListener('click', function () { window.tcmgOpenAvatar(); });
        var systemAvatarTrigger = document.getElementById('tcmgSystemAvatarBtn');
        if (systemAvatarTrigger) systemAvatarTrigger.addEventListener('click', function () { window.tcmgOpenAvatar(); });
    })();
</script>
<?php /**PATH C:\xampp\htdocs\tcmg\resources\views/partials/profile-modals.blade.php ENDPATH**/ ?>