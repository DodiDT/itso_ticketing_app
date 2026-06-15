<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Services\CaptchaService;

class AuthController extends Controller
{
    protected CaptchaService $captchaService;

    public function __construct(CaptchaService $captchaService)
    {
        $this->captchaService = $captchaService;
    }

    /**
     * Show the login page.
     */
    public function showLogin(): View
    {
        // Generate new captcha only if not already in session
        if (!session()->has('captcha_code')) {
            $captchaCode = $this->captchaService->generate();
        } else {
            $captchaCode = session()->get('captcha_code_display', '');
        }

        return view('auth.login', compact('captchaCode'));
    }

    /**
     * Handle login request.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
            'captcha' => 'required|string|size:4',
        ]);

        // Verify captcha
        if (!$this->captchaService->verify($credentials['captcha'])) {
            return back()->withErrors([
                'captcha' => 'The captcha code is incorrect. Please try again.',
            ])->onlyInput('username');
        }

        // Try to login with username
        $field = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$field => $credentials['username'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Check if user is active
            if (!auth()->user()->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Your account has been deactivated. Please contact admin.',
                ]);
            }

            return redirect()->intended('/dashboard');
        }

        // Generate new captcha for retry
        $this->captchaService->generate();

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
