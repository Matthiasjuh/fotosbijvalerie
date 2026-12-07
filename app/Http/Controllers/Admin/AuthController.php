<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function show()
    {
        return Auth::check() ? redirect()->route('admin.dashboard') : view('admin.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($cred, true)) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(['email' => 'Dat e-mailadres of wachtwoord klopt niet.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function account()
    {
        return view('admin.account');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [], ['current' => 'huidig wachtwoord', 'password' => 'nieuw wachtwoord']);
        $request->user()->update(['password' => Hash::make($request->password)]);

        return back()->with('ok', 'Je wachtwoord is gewijzigd.');
    }
}
