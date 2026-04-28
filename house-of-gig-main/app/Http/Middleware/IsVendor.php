<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsVendor
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'vendor') {
            return redirect()->route('vendor.login');
        }

        return $next($request);
    }
}
