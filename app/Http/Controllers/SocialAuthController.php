<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\BookingCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SocialAuthController extends Controller
{
    private const PROVIDERS = ['google', 'facebook'];

    public function redirect(Request $request, string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);

        $this->rememberBookingContext($request);
        if (in_array($request->query('locale'), ['ar', 'en'], true)) {
            $request->session()->put('booking_locale', $request->query('locale'));
        }
        app()->setLocale($request->session()->get('booking_locale', 'ar'));

        if (! $this->configured($provider)) {
            return $this->backToBooking($request, $this->notConfiguredMessage($provider));
        }

        $driver = Socialite::driver($provider);
        if ($provider === 'facebook') {
            $driver->scopes(['public_profile', 'email']);
        }

        return $driver->redirect();
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);
        app()->setLocale($request->session()->get('booking_locale', 'ar'));

        if (! $this->configured($provider)) {
            return $this->backToBooking($request, $this->notConfiguredMessage($provider));
        }

        if ($request->filled('error')) {
            return $this->backToBooking($request, app()->getLocale() === 'en' ? 'Sign-in with '.$this->providerName($provider).' was cancelled. You can continue with email or as a guest.' : 'تم إلغاء تسجيل الدخول عبر '.$this->providerName($provider).'. يمكنك المتابعة بالبريد الإلكتروني أو كضيف.');
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (Throwable) {
            return $this->backToBooking($request, app()->getLocale() === 'en' ? 'Sign-in with '.$this->providerName($provider).' could not be completed right now. Please try again or continue with email.' : 'تعذر إتمام تسجيل الدخول عبر '.$this->providerName($provider).' حاليًا. حاول مرة أخرى أو تابع بالبريد الإلكتروني.');
        }

        $providerId = (string) $socialUser->getId();
        $email = $socialUser->getEmail() ? mb_strtolower(trim($socialUser->getEmail())) : null;
        $idColumn = $provider.'_id';

        $user = User::where($idColumn, $providerId)->first();

        if (! $user && $email) {
            $user = User::where('email', $email)->first();
        }

        if ($user && ! $user->is_active) {
            return $this->backToBooking($request, app()->getLocale() === 'en' ? 'This account is currently suspended. Please contact us for help.' : 'هذا الحساب موقوف حاليًا. يرجى التواصل معنا للمساعدة.');
        }

        if (! $user) {
            if (! $email) {
                return $this->backToBooking($request, app()->getLocale() === 'en' ? 'We did not receive an email address from your '.$this->providerName($provider).' account. Please continue with email or as a guest.' : 'لم يصلنا بريد إلكتروني من حساب '.$this->providerName($provider).'. يرجى المتابعة بالبريد الإلكتروني أو كضيف.');
            }

            $user = new User();
            $user->forceFill([
                'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: Str::before($email, '@'),
                'username' => $this->uniqueUsername($email),
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Str::random(64),
                'role' => 'client',
                'is_active' => true,
                $idColumn => $providerId,
                'avatar' => $socialUser->getAvatar(),
            ])->save();
        } else {
            $updates = [];
            if (empty($user->{$idColumn})) {
                $updates[$idColumn] = $providerId;
            }
            if (empty($user->avatar) && $socialUser->getAvatar()) {
                $updates['avatar'] = $socialUser->getAvatar();
            }
            if ($updates) {
                $user->forceFill($updates)->save();
            }
        }

        $flow = $request->session()->get('booking_flow', []);
        Auth::login($user);
        $request->session()->regenerate();

        if (! empty($flow['service'])) {
            $flow['guest_email'] = null;
            $flow['registration_complete'] = true;
            $flow['current_step'] = 2;
            $request->session()->put('booking_flow', $flow);

            return redirect()->route((app()->getLocale() === 'en' ? 'en.' : '').'public.payment', [
                'service' => $flow['service'],
                'client_type' => BookingCatalog::service($flow['service'])['client_type'],
                'step' => 2,
            ]);
        }

        return redirect((app()->getLocale() === 'en' ? '/en' : '').'/legal-advice#reserve');
    }

    private function configured(string $provider): bool
    {
        return filled(config("services.{$provider}.client_id"))
            && filled(config("services.{$provider}.client_secret"));
    }

    private function providerName(string $provider): string
    {
        return app()->getLocale() === 'en' ? ($provider === 'google' ? 'Google' : 'Facebook') : ($provider === 'google' ? 'جوجل' : 'فيسبوك');
    }

    private function notConfiguredMessage(string $provider): string
    {
        return __('booking.msg_social_unavailable', ['provider' => __('booking.provider_'.$provider)]);
    }

    private function rememberBookingContext(Request $request): void
    {
        $service = $request->query('service');
        if (! $service || ! isset(BookingCatalog::SERVICES[$service])) {
            return;
        }

        $flow = $request->session()->get('booking_flow', []);
        if (($flow['service'] ?? null) !== $service) {
            $flow = ['service' => $service];
        }
        $flow['current_step'] = 1;
        $request->session()->put('booking_flow', $flow);
    }

    private function backToBooking(Request $request, string $message): RedirectResponse
    {
        $flow = $request->session()->get('booking_flow', []);
        $service = $flow['service'] ?? $request->query('service');

        if ($service && isset(BookingCatalog::SERVICES[$service])) {
            return redirect()->route((app()->getLocale() === 'en' ? 'en.' : '').'public.payment', [
                'service' => $service,
                'client_type' => BookingCatalog::service($service)['client_type'],
                'step' => 1,
            ])->with('social_error', $message);
        }

        return redirect((app()->getLocale() === 'en' ? '/en' : '').'/legal-advice#reserve')->with('social_error', $message);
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
