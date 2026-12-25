<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\BookingCatalog;
use App\Support\ModuleLandingPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to($this->destination($request));
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:190'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => __('booking.msg_fill_all'),
            'password.required' => __('booking.msg_fill_all'),
        ]);

        $identifier = trim($credentials['username']);
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if ($field === 'email') {
            $identifier = mb_strtolower($identifier);
        }

        $flow = $request->session()->get('booking_flow', []);

        if (! Auth::attempt([
            $field => $identifier,
            'password' => $credentials['password'],
            'is_active' => true,
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['username' => __('booking.msg_credentials_invalid')])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        if (! empty($flow['service'])) {
            $flow['guest_email'] = null;
            $flow['registration_complete'] = true;
            $flow['current_step'] = 2;
            $request->session()->put('booking_flow', $flow);
        }

        return redirect()->to($this->destination($request));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(($request->segment(1) === 'en' ? 'en.' : '').'login');
    }

    private function destination(Request $request): string
    {
        $flow = $request->session()->get('booking_flow', []);
        $fromBooking = str_contains((string) $request->headers->get('referer'), '/payment');
        if ($fromBooking && ! empty($flow['service'])) {
            return route(($request->segment(1) === 'en' ? 'en.' : '').'public.payment', [
                'service' => $flow['service'],
                'client_type' => BookingCatalog::service($flow['service'])['client_type'],
                'step' => 2,
            ]);
        }

        if ($request->user()?->role === 'client') {
            return url(($request->segment(1) === 'en' ? '/en' : '').'/legal-advice#reserve');
        }

        return ModuleLandingPage::url(Auth::user());
    }
}
