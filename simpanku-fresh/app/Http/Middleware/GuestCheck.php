<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class GuestCheck
{
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('user_logged_in')) {
            return redirect()->route('dashboard');
        }
        return $next($request);
    }
}
