<?php

namespace App\Http\Controllers;

use App\Models\ServicePrice;
use App\Models\SiteSetting;
use App\Support\Prices;
use Illuminate\Http\Request;

class CmsPriceController extends Controller
{
    public function index()
    {
        return view('cms.prices', [
            'prices' => Prices::all(),
            'taxPercent' => Prices::taxPercent(),
        ]);
    }

    public function update(Request $request)
    {
        $rules = ['tax_percent' => ['required', 'numeric', 'min:0', 'max:100']];
        foreach (array_keys(Prices::DEFAULTS) as $key) {
            $rules["prices.$key.price"] = ['required', 'integer', 'min:0'];
            $rules["prices.$key.old_price"] = ['nullable', 'integer', 'min:0'];
        }
        $data = $request->validate($rules);

        foreach (Prices::DEFAULTS as $key => $defaults) {
            ServicePrice::updateOrCreate(['key' => $key], [
                'label_ar' => $defaults['label_ar'],
                'label_en' => $defaults['label_en'],
                'old_price' => $data['prices'][$key]['old_price'] ?? null,
                'price' => (int) $data['prices'][$key]['price'],
                'sort_order' => $defaults['sort_order'],
            ]);
        }
        SiteSetting::updateOrCreate(['key' => 'tax_percent'], [
            'value' => rtrim(rtrim(number_format((float) $data['tax_percent'], 2, '.', ''), '0'), '.'),
        ]);

        return back()->with('success', 'تم حفظ الأسعار.');
    }
}
