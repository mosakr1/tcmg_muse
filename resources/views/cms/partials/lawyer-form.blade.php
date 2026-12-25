@php
    $input = 'w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-sm text-slate-100';
    $label = 'block text-xs text-slate-300 mb-1';
@endphp
<form method="POST" enctype="multipart/form-data"
      action="{{ $lawyer ? route('cms.lawyers.update', $lawyer) : route('cms.lawyers.store') }}"
      class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    @if ($lawyer) @method('PUT') @endif
    <div><label class="{{ $label }}">الاسم بالعربي *</label><input name="name_ar" required value="{{ $lawyer->name_ar ?? '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">الاسم بالإنجليزي</label><input name="name_en" value="{{ $lawyer->name_en ?? '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">المسمى بالعربي</label><input name="title_ar" value="{{ $lawyer->title_ar ?? '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">المسمى بالإنجليزي</label><input name="title_en" value="{{ $lawyer->title_en ?? '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">الدولة بالعربي</label><input name="location_ar" value="{{ $lawyer->location_ar ?? 'مصر' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">الدولة بالإنجليزي</label><input name="location_en" value="{{ $lawyer->location_en ?? 'Egypt' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">المدينة بالعربي</label><input name="city_ar" value="{{ $lawyer->city_ar ?? 'القاهرة' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">المدينة بالإنجليزي</label><input name="city_en" value="{{ $lawyer->city_en ?? 'Cairo' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">الممارسات بالعربي (افصل بفاصلة)</label><input name="practices_ar" value="{{ $lawyer ? implode(', ', $lawyer->practices_ar ?? []) : '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">الممارسات بالإنجليزي (افصل بفاصلة)</label><input name="practices_en" value="{{ $lawyer ? implode(', ', $lawyer->practices_en ?? []) : '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">القطاعات بالعربي (افصل بفاصلة)</label><input name="sectors_ar" value="{{ $lawyer ? implode(', ', $lawyer->sectors_ar ?? []) : '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">القطاعات بالإنجليزي (افصل بفاصلة)</label><input name="sectors_en" value="{{ $lawyer ? implode(', ', $lawyer->sectors_en ?? []) : '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">المسمى في السلايدر بالعربي</label><input name="slider_role_ar" value="{{ $lawyer->slider_role_ar ?? '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">المسمى في السلايدر بالإنجليزي</label><input name="slider_role_en" value="{{ $lawyer->slider_role_en ?? '' }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">ترتيب السلايدر</label><input type="number" min="0" name="slider_order" value="{{ $lawyer->slider_order ?? 0 }}" class="{{ $input }}"></div>
    <div><label class="{{ $label }}">الصورة</label><input type="file" name="photo" accept="image/*" class="{{ $input }}"></div>
    <div class="flex items-end gap-4">
        <label class="flex items-center gap-2 text-sm text-slate-200">
            <input type="checkbox" name="is_active" value="1" {{ (!$lawyer || $lawyer->is_active) ? 'checked' : '' }}> ظاهر على الموقع
        </label>
        <button type="submit" class="bg-[#9a6b2f] hover:bg-[#b07f3a] text-white rounded-md px-5 py-2 text-sm font-semibold">{{ $lawyer ? 'حفظ التعديلات' : 'إضافة المحامي' }}</button>
    </div>
</form>
