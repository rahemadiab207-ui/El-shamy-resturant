<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && (
            Auth::user()->role === 'admin' || 
            Auth::user()->role === 'call_center' || 
            Auth::user()->email === 'al-shami1@gmail.com' || 
            Auth::user()->email === 'orders@gmail.com'
        )) {
            return $next($request);
        }

        return redirect('/')->with('error', 'عذراً، هذه الصفحة مخصصة للمشرفين فقط.');
    }
}