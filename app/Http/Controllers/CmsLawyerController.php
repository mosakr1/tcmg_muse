<?php

namespace App\Http\Controllers;

use App\Models\Lawyer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsLawyerController extends Controller
{
    public function index()
    {
        return view('cms.lawyers', [
            'lawyers' => Lawyer::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['sort_order'] = (int) Lawyer::max('sort_order') + 1;
        $data['photo'] = $this->photoPath($request);
        $data['slider_photo'] = $data['photo'];
        Lawyer::create($data);
        return back()->with('success', 'تمت إضافة المحامي.');
    }

    public function update(Request $request, Lawyer $lawyer)
    {
        $data = $this->validated($request);
        if ($request->hasFile('photo')) {
            $data['photo'] = $this->photoPath($request);
            $data['slider_photo'] = $data['photo'];
        }
        $lawyer->update($data);
        return back()->with('success', 'تم حفظ التعديلات.');
    }

    public function destroy(Lawyer $lawyer)
    {
        $lawyer->delete();
        return back()->with('success', 'تم حذف المحامي.');
    }

    public function move(Lawyer $lawyer, string $direction)
    {
        $other = Lawyer::where('sort_order', $direction === 'up' ? '<' : '>', $lawyer->sort_order)
            ->orderBy('sort_order', $direction === 'up' ? 'desc' : 'asc')->first();
        if ($other) {
            [$lawyer->sort_order, $other->sort_order] = [$other->sort_order, $lawyer->sort_order];
            $lawyer->save();
            $other->save();
        }
        return back();
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'location_ar' => ['nullable', 'string', 'max:255'],
            'location_en' => ['nullable', 'string', 'max:255'],
            'city_ar' => ['nullable', 'string', 'max:255'],
            'city_en' => ['nullable', 'string', 'max:255'],
            'practices_ar' => ['nullable', 'string'],
            'practices_en' => ['nullable', 'string'],
            'sectors_ar' => ['nullable', 'string'],
            'sectors_en' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'slider_role_ar' => ['nullable', 'string', 'max:255'],
            'slider_role_en' => ['nullable', 'string', 'max:255'],
            'show_in_slider' => ['nullable', 'boolean'],
            'slider_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);
        foreach (['practices_ar', 'practices_en', 'sectors_ar', 'sectors_en'] as $key) {
            $data[$key] = array_values(array_filter(array_map('trim', explode(',', $data[$key] ?? ''))));
        }
        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_slider'] = $data['is_active'] && ((int) ($data['slider_order'] ?? 0)) > 0;
        $data['slider_order'] = (int) ($data['slider_order'] ?? 0);
        unset($data['photo']);
        return $data;
    }

    private function photoPath(Request $request): ?string
    {
        if (!$request->hasFile('photo')) {
            return null;
        }
        $file = $request->file('photo');
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $dir = public_path('assets/images/lawyers/uploads');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $file->move($dir, $name);
        return '/assets/images/lawyers/uploads/' . $name;
    }
}
