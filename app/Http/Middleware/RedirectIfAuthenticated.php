<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $guard = null)
    {
        if (Auth::guard($guard)->check()) {
            if (Auth::user()->hasRole('admin')) {
                return redirect('/admin/home');
            } elseif (Auth::user()->hasRole('officer')) {
                return redirect('/officer/home');
            } elseif (Auth::user()->hasRole('officer1')) {
                return redirect('/officer1/home');
            } elseif (Auth::user()->hasRole('kewangan')) {
                return redirect('/kewangan/home');
            } else {
                return redirect('/');
            }
        }
        return $next($request);
    }
}
