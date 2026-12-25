@php $a = $article ?? null; @endphp
<form method="POST" enctype="multipart/form-data" action="{{ $a ? route('cms.articles.update', $a) : route('cms.articles.store') }}" class="grid md:grid-cols-2 gap-4">
    @csrf
    @if($a) @method('PUT') @endif
    <div>
        <label class="text-xs text-slate-300">اللغة</label>
        <select name="language" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-slate-100">
            <option value="ar" @selected($a ? $a->language==='ar' : (($dashboardLanguage ?? 'ar') === 'ar'))>العربية</option>
            <option value="en" @selected($a ? $a->language==='en' : (($dashboardLanguage ?? 'ar') === 'en'))>English</option>
        </select>
    </div>
    <div>
        <label class="text-xs text-slate-300">تاريخ النشر</label>
        <input type="date" name="published_at" value="{{ $a?->published_at?->format('Y-m-d') }}" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-slate-100">
    </div>
    <div class="md:col-span-2">
        <label class="text-xs text-slate-300">عنوان المقال *</label>
        <input name="title" required value="{{ $a?->title }}" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-slate-100">
    </div>
    <div>
        <label class="text-xs text-slate-300">رابط المقال (slug)</label>
        <input name="slug" dir="ltr" value="{{ $a?->slug }}" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-slate-100">
    </div>
    <div>
        <label class="text-xs text-slate-300">صورة الغلاف</label>
        <input type="file" name="cover" accept="image/*" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-slate-100">
    </div>
    <div class="md:col-span-2">
        <label class="text-xs text-slate-300">نبذة مختصرة</label>
        <textarea name="excerpt" rows="2" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-slate-100">{{ $a?->excerpt }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="text-xs text-slate-300">نص المقال</label>
        <p class="text-[11px] text-slate-400 mb-1">اكتب نص عادي، سطر فاضي بين الفقرات، ## قبل العنوان</p>
        <textarea name="body_text" rows="14" dir="auto" class="w-full bg-[#172440] border border-[#283b61] rounded-md px-3 py-2 text-slate-100">{{ \App\Support\ArticleBody::toPlain($a?->body_html) }}</textarea>
    </div>
    <div class="flex items-center gap-4">
        <label class="text-sm text-slate-100"><input type="checkbox" name="is_visible" value="1" @checked(!$a || $a->is_visible)> ظاهر على الموقع</label>
        <button class="bg-[#9a6b2f] hover:bg-[#b07f3a] text-white rounded-md px-5 py-2 font-semibold">{{ $a ? 'حفظ التعديلات' : 'إضافة المقال' }}</button>
    </div>
</form>
