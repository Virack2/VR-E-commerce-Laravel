<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('Admin.Auth.loginPartial');
    }

    public function login(Request $rq)
    {
        $credentials = $rq->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $rq->boolean('remember');

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $rq->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The information is incorrect.',
        ])->onlyInput('email');
    }

    public function logout(Request $rq)
    {
        Auth::guard('admin')->logout();

        $rq->session()->invalidate();
        $rq->session()->regenerateToken();

        return redirect()->route('home', ['locale' => app()->getLocale()]);
    }
}
