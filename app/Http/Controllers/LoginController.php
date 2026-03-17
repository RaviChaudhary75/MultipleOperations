<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;


class LoginController extends Controller
{


    public function showloginForm()
    {
        return view('auth.login');
    }

public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (!Auth::attempt($credentials)) {
        return back()->withErrors([
            'email' => 'Invalid email or password',
        ]);
    }

    $user = Auth::user();

    // ❌ Email not verified
    if (!$user->email_verified_at) {
        Auth::logout();

        return back()->withErrors([
            'email' => 'Please verify your email before logging in.',
        ]);
    }

    $request->session()->regenerate();

    return redirect()->route('users.index')
        ->with('success', 'Login successful');
}





    public function logout (Request $request)
    {

        Auth::logout();
        return redirect()->route('login.form')->with('success', 'Logout Successful');

    }
}
