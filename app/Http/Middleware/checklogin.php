<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class checklogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('verify.user')) {
    return $next($request);
}

        if(!Auth::check()){
            return redirect()->route('login.form')->with('error', 'please login to access this page');
        }

        session(['last_activity' => now()->timestamp]);
        return $next($request);
    }
}
