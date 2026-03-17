<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\Notifications\VerifyEmail;

class AutoResendVerification
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    if (
        Auth::check() &&
        Auth::user() instanceof MustVerifyEmail &&
        is_null(Auth::user()->email_verified_at)
    ) {
        Notification::send(Auth::user(), new VerifyEmail());

        return redirect()
            ->route('login.form')
            ->with('message', 'Verification email sent automatically.');
    }

    return $next($request);
}
}
