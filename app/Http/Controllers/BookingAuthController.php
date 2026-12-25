<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\BookingCatalog;
use App\Support\SiteForms;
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
use Throwable;
use Illuminate\View\View;

class BookingAuthController extends Controller
{
    public function showSignup(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route(($request->segment(1) === 'en' ? 'en.' : '').'public.payment');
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
            'phone' => ['required', 'string', 'max:40', 'regex:'.SiteForms::PHONE_REGEX],
            'client_category' => ['nullable', 'string', Rule::in(SiteForms::clientCategoryInputs())],
            'password_confirmation' => ['required'],
        ], [
            'name.required' => __('booking.msg_required'),
            'email.required' => __('booking.msg_required'),
            'email.email' => __('booking.msg_email_valid'),
            'email.unique' => __('booking.msg_email_taken'),
            'password.required' => __('booking.msg_required'),
            'password.confirmed' => __('booking.msg_passwords_mismatch'),
            'phone.required' => __('booking.msg_required'),
            'phone.regex' => __('booking.msg_phone_invalid'),
            'client_category.in' => __('booking.msg_category_required'),
            'password_confirmation.required' => __('booking.msg_required'),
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
        if (in_array('client_category', $columns, true)) {
            $user->forceFill([
                'client_category' => SiteForms::normalizeClientCategory($data['client_category'] ?? null)
                    ?? $this->defaultClientCategory($request),
            ]);
        }
        $user->save();

        SiteForms::notify($email, __('booking.msg_signup_welcome_subject'), [
            __('booking.msg_signup_welcome_body', ['name' => $user->name]),
        ]);

        $flow = $request->session()->get('booking_flow', []);
        Auth::login($user);
        $request->session()->regenerate();

        if (! empty($flow['service'])) {
            $flow['guest_email'] = null;
            $flow['registration_complete'] = true;
            $flow['current_step'] = 2;
            $request->session()->put('booking_flow', $flow);

            return redirect()->route(($request->segment(1) === 'en' ? 'en.' : '').'public.payment', [
                'service' => $flow['service'],
                'client_type' => BookingCatalog::service($flow['service'])['client_type'],
                'step' => 2,
            ]);
        }

        return redirect(($request->segment(1) === 'en' ? '/en' : '').'/legal-advice#reserve');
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
            'email.required' => __('booking.msg_email_required'),
            'email.email' => __('booking.msg_email_required'),
        ]);

        $email = mb_strtolower(trim($data['email']));
        $user = User::where('email', $email)->where('is_active', true)->first();

        if ($user) {
            $code = (string) random_int(100000, 999999);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($code), 'created_at' => now()]
            );

            try {
                Mail::raw(
                    __('booking.reset_email_body', ['code' => $code]),
                    fn ($message) => $message->to($email)->subject(__('booking.reset_email_subject'))
                );
            } catch (Throwable $e) {
                // Mail failure must not 500 (or reveal whether the account exists).
                report($e);
            }
        }

        return response()->json([
            'ok' => true,
            'message' => __('booking.msg_reset_code_sent'),
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.required' => __('booking.msg_required'),
            'email.email' => __('booking.msg_email_valid'),
            'code.required' => __('booking.msg_required'),
            'code.digits' => __('booking.msg_code_digits'),
            'password.required' => __('booking.msg_required'),
            'password.confirmed' => __('booking.msg_passwords_mismatch'),
        ]);

        $email = mb_strtolower(trim($data['email']));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();
        $expired = ! $record || ! $record->created_at || now()->diffInMinutes($record->created_at) > 60;

        if ($expired || ! Hash::check($data['code'], $record->token)) {
            return response()->json([
                'ok' => false,
                'message' => __('booking.msg_reset_code_invalid'),
                'errors' => ['code' => [__('booking.msg_reset_code_invalid')]],
            ], 422);
        }

        $user = User::where('email', $email)->where('is_active', true)->first();
        if (! $user) {
            return response()->json([
                'ok' => false,
                'message' => __('booking.msg_reset_code_invalid'),
                'errors' => ['code' => [__('booking.msg_reset_code_invalid')]],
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
            ? route(($request->segment(1) === 'en' ? 'en.' : '').'public.payment', [
                'service' => $flow['service'],
                'client_type' => BookingCatalog::service($flow['service'])['client_type'],
                'step' => 2,
            ])
            : url(($request->segment(1) === 'en' ? '/en' : '').'/legal-advice#reserve');

        if (! empty($flow['service'])) {
            $flow['guest_email'] = null;
            $flow['registration_complete'] = true;
            $flow['current_step'] = 2;
            $request->session()->put('booking_flow', $flow);
        }

        return response()->json([
            'ok' => true,
            'message' => __('booking.msg_password_changed'),
            'redirect' => $redirect,
        ]);
    }

    public function social(Request $request, string $provider): JsonResponse
    {
        abort_unless(in_array($provider, ['google', 'facebook'], true), 404);

        // Kept for backwards compatibility; the booking buttons now go
        // straight to GET /auth/{provider}/redirect (SocialAuthController).
        if (filled(config("services.{$provider}.client_id")) && filled(config("services.{$provider}.client_secret"))) {
            return response()->json([
                'ok' => true,
                'redirect' => route('social.redirect', ['provider' => $provider]),
            ]);
        }

        return response()->json([
            'ok' => false,
            'message' => __('booking.msg_social_unavailable', ['provider' => __('booking.provider_'.$provider)]),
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
