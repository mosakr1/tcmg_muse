<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\BookingCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class BookingAuthController extends Controller
{
    public function showSignup(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route('public.payment');
        }

        return view('auth.signup', [
            'clientCategory' => $this->defaultClientCategory($request),
        ]);
    }

    public function signup(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'phone' => ['required', 'string', 'max:40'],
            'password_confirmation' => ['required'],
        ], [
            'name.required' => 'مطلوب',
            'email.required' => 'مطلوب',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.unique' => 'هذا البريد الإلكتروني مسجل بالفعل.',
            'password.required' => 'مطلوب',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين.',
            'phone.required' => 'مطلوب',
            'password_confirmation.required' => 'مطلوب',
        ]);

        $email = mb_strtolower(trim($data['email']));
        $user = new User();
        $user->forceFill([
            'name' => trim($data['name']),
            'username' => $this->uniqueUsername($email),
            'email' => $email,
            'password' => $data['password'],
            'role' => 'client',
            'country' => null,
            'phone' => trim($data['phone']),
            'is_active' => true,
        ]);

        $columns = DB::getSchemaBuilder()->getColumnListing('users');
        $user->save();

        $flow = $request->session()->get('booking_flow', []);
        Auth::login($user);
        $request->session()->regenerate();

        if (! empty($flow['service'])) {
            $flow['guest_email'] = null;
            $flow['registration_complete'] = true;
            $flow['current_step'] = 2;
            $request->session()->put('booking_flow', $flow);

            return redirect()->route('public.payment', [
                'service' => $flow['service'],
                'client_type' => BookingCatalog::service($flow['service'])['client_type'],
                'step' => 2,
            ]);
        }

        return redirect('/legal-advice#reserve');
    }

    public function showPasswordReset(Request $request): View
    {
        return view('auth.password-reset');
    }

    public function sendResetCode(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
        ], [
            'email.required' => 'يرجى إدخال البريد الإلكتروني',
            'email.email' => 'يرجى إدخال البريد الإلكتروني',
        ]);

        $email = mb_strtolower(trim($data['email']));
        $user = User::where('email', $email)->where('is_active', true)->first();

        if ($user) {
            $code = (string) random_int(100000, 999999);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($code), 'created_at' => now()]
            );

            Mail::raw(
                "رمز إعادة تعيين كلمة المرور الخاص بك في TCMG هو: {$code}\n\nينتهي الرمز خلال 60 دقيقة. إذا لم تطلب إعادة التعيين، تجاهل هذه الرسالة.",
                fn ($message) => $message->to($email)->subject('رمز إعادة تعيين كلمة المرور - TCMG')
            );
        }

        return response()->json([
            'ok' => true,
            'message' => 'إذا كان البريد مسجلًا لدينا، فسيصلك رمز مكون من 6 أرقام.',
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.required' => 'مطلوب',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'code.required' => 'مطلوب',
            'code.digits' => 'يرجى إدخال رمز صحيح مكون من 6 أرقام.',
            'password.required' => 'مطلوب',
            'password.confirmed' => 'كلمتا المرور غير متطابقتين.',
        ]);

        $email = mb_strtolower(trim($data['email']));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        $expired = ! $record || ! $record->created_at || now()->diffInMinutes($record->created_at) > 60;

        if ($expired || ! Hash::check($data['code'], $record->token)) {
            return response()->json([
                'ok' => false,
                'message' => 'رمز إعادة التعيين غير صحيح أو منتهي الصلاحية.',
                'errors' => ['code' => ['رمز إعادة التعيين غير صحيح أو منتهي الصلاحية.']],
            ], 422);
        }

        $user = User::where('email', $email)->where('is_active', true)->first();
        if (! $user) {
            return response()->json([
                'ok' => false,
                'message' => 'رمز إعادة التعيين غير صحيح أو منتهي الصلاحية.',
                'errors' => ['code' => ['رمز إعادة التعيين غير صحيح أو منتهي الصلاحية.']],
            ], 422);
        }

        $user->forceFill([
            'password' => $data['password'],
            'remember_token' => Str::random(60),
        ])->save();
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        $flow = $request->session()->get('booking_flow', []);
        Auth::login($user);
        $request->session()->regenerate();

        $redirect = ! empty($flow['service'])
            ? route('public.payment', [
                'service' => $flow['service'],
                'client_type' => BookingCatalog::service($flow['service'])['client_type'],
                'step' => 2,
            ])
            : url('/legal-advice#reserve');

        if (! empty($flow['service'])) {
            $flow['guest_email'] = null;
            $flow['registration_complete'] = true;
            $flow['current_step'] = 2;
            $request->session()->put('booking_flow', $flow);
        }

        return response()->json([
            'ok' => true,
            'message' => 'تم تغيير كلمة المرور بنجاح.',
            'redirect' => $redirect,
        ]);
    }

    public function social(Request $request, string $provider): JsonResponse
    {
        abort_unless(in_array($provider, ['google', 'facebook'], true), 404);

        // OAuth needs provider credentials that are not present in this
        // project. Never fake a social login or create a session here.
        return response()->json([
            'ok' => false,
            'message' => 'تسجيل الدخول عبر '.($provider === 'google' ? 'جوجل' : 'فيسبوك').' غير مفعّل حاليًا. يمكنك المتابعة بالبريد الإلكتروني أو كضيف.',
        ], 503);
    }

    private function defaultClientCategory(Request $request): string
    {
        $flow = $request->session()->get('booking_flow', []);
        if (! empty($flow['service'])) {
            return BookingCatalog::service($flow['service'])['client_type'] === 'company'
                ? 'مؤسسات وشركات'
                : 'أفراد';
        }

        return 'أفراد';
    }

    private function uniqueUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '_') ?: 'client';
        $base = Str::limit($base, 38, '');
        $username = $base;
        $suffix = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base.'_'.(++$suffix);
        }

        return $username;
    }
}
