<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('error', 'You must log in to access the admin area.');
        }

        $user = Auth::user();
        if ($user->email !== 'admin@houseofollytiana.com') {
            Auth::logout();
            return redirect()->route('admin.login')->with('error', 'Access denied. Unauthorized account.');
        }

        return $next($request);
    }
}
