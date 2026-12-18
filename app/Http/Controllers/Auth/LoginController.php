<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Support\ModuleLandingPage;

class LoginController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) return redirect()->to(ModuleLandingPage::url(Auth::user()));
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'أدخل اسم المستخدم.',
            'password.required' => 'أدخل كلمة المرور.',
        ]);

        $attempt = [
            'username' => trim($credentials['username']),
            'password' => $credentials['password'],
            'is_active' => true,
        ];

        if (!Auth::attempt($attempt, $request->boolean('remember'))) {
            return back()->withErrors(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة، أو الحساب موقوف.'])->onlyInput('username');
        }

        $request->session()->regenerate();
        return redirect()->to(ModuleLandingPage::url(Auth::user()));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
