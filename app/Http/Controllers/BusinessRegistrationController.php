<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BusinessRegistrationController extends Controller
{
    public function index()
    {
        return view('public.business-registration');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:190'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'industry' => ['nullable', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:120'],
            'num_of_attendance' => ['nullable', 'string', 'max:40'],
            'major' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:5000'],
            'how_did_you_hear_about_us' => ['nullable', 'string', 'max:5000'],
            'agree_to_privacy' => ['nullable'],
        ], [
            'company_name.required' => 'يرجى إدخال اسم الشركة.',
            'phone.required' => 'يرجى إدخال رقم هاتف الشركة.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
        ]);

        $id = DB::table('business_registrations')->insertGetId([
            'company_name' => $data['company_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
            'industry' => $data['industry'] ?? null,
            'country' => $data['country'] ?? null,
            'num_of_attendance' => $data['num_of_attendance'] ?? null,
            'major' => $data['major'] ?? null,
            'message' => $data['message'] ?? null,
            'how_did_you_hear_about_us' => $data['how_did_you_hear_about_us'] ?? null,
            'agree_to_privacy' => $request->boolean('agree_to_privacy'),
            'status' => 'new',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'id' => $id,
            'message' => 'تم إرسال طلبك بنجاح. سيتواصل معك فريقنا قريباً.',
        ]);
    }
}
