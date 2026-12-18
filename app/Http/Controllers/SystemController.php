<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserSetting;

class SystemController extends Controller
{
    public function index()
    {
        $settings = UserSetting::firstOrCreate(['user_id' => auth()->id()], ['settings' => [
            'language' => 'ar',
            'date_format' => 'DD/MM/YY',
            'currency' => 'EGP',
            'timezone' => 'Africa/Cairo',
        ]])->settings;

        return view('system.index', [
            'settings' => $settings,
            'languages' => [
                'ar' => 'العربية',
                'en' => 'English',
            ],
            'dateFormats' => [
                'DD/MM/YY',
                'DD/MM/YYYY',
                'MM/DD/YYYY',
                'YYYY-MM-DD',
            ],
            'currencies' => [
                'EGP' => 'جنيه مصري (EGP)',
                'SAR' => 'ريال سعودي (SAR)',
                'AED' => 'درهم إماراتي (AED)',
                'USD' => 'دولار أمريكي ($)',
            ],
            'timezones' => [
                'Africa/Cairo' => 'القاهرة (GMT+2)',
                'Asia/Riyadh' => 'الرياض (GMT+3)',
                'Asia/Dubai' => 'دبي (GMT+4)',
                'Europe/Berlin' => 'برلين (GMT+1)',
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'section' => ['required', 'in:language,date_format,currency,timezone'],
            'language' => ['required_if:section,language', 'in:ar,en'],
            'date_format' => ['required_if:section,date_format', 'in:DD/MM/YY,DD/MM/YYYY,MM/DD/YYYY,YYYY-MM-DD'],
            'currency' => ['required_if:section,currency', 'in:EGP,SAR,AED,USD'],
            'timezone' => ['required_if:section,timezone', 'in:Africa/Cairo,Asia/Riyadh,Asia/Dubai,Europe/Berlin'],
        ]);

        $settingsRecord = UserSetting::firstOrCreate(['user_id' => auth()->id()], ['settings' => []]);
        $settings = $settingsRecord->settings ?? [];
        $section = $validated['section'];

        if (array_key_exists($section, $validated)) {
            $settings[$section] = $validated[$section];
        }

        $settingsRecord->update(['settings' => $settings]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'تم حفظ إعدادات النظام بنجاح.',
            ]);
        }

        return redirect()->route('system.index')->with('status', 'تم حفظ إعدادات النظام بنجاح.');
    }
}
