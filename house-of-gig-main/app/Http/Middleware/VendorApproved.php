<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorApproved
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user || !$user->hasRole('vendor')) {
            Auth::logout();
            return redirect()->route('vendor.login')->with('error', 'Unauthorized access.');
        }

        if ($user->status !== 'active') {
            Auth::logout();
            return redirect()->route('vendor.login')->with('error', 'Your account is not approved yet. Please wait for admin approval.');
        }

        return $next($request);
    }
}
