<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorAuthController extends Controller
{
    public function loginView()
    {
        return view('vendor.auth.login');
    }

    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required|min:6',
    //     ]);

    //     if (Auth::attempt($request->only('email', 'password'))) {
    //         if (!auth()->user()->hasRole('vendor')) {
    //             Auth::logout();
    //             return back()->withErrors(['email' => 'Unauthorized vendor']);
    //         }

    //         return redirect()->route('vendor.dashboard')
    //             ->with('success', 'Vendor Login Successful');
    //     }

    //     return back()->withErrors(['email' => 'Invalid credentials']);
    // }
    // In VendorAuthController login method:
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            if (!$user->hasRole('vendor')) {
                Auth::logout();
                return back()->withErrors(['email' => 'Unauthorized vendor']);
            }

            // Check vendor status
            if ($user->status === 'pending') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is pending approval. Please wait for admin confirmation.']);
            }

            if ($user->status === 'rejected') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your vendor application has been rejected. Please contact admin.']);
            }

            // if ($user->status === 'suspended') {
            //     Auth::logout();
            //     return back()->withErrors(['email' => 'Your account has been suspended. Please contact admin.']);
            // }

            return redirect()->route('vendor.dashboard')
                ->with('success', 'Vendor Login Successful');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('vendor.login')
            ->with('success', 'Vendor Logout Successfully');
    }

    public function dashboard()
    {
        $vendorUser = Auth::user();

        $vendorProfile = VendorProfile::where('user_id', $vendorUser->id)
            ->firstOrFail();

        $orders = Order::with(['package.vendorProfile', 'user'])
            ->whereHas('package', function ($q) use ($vendorProfile) {
                $q->where('vendor_id', $vendorProfile->id);
            })
            ->latest()
            ->get();

        $totalOrders = $orders->count();

        $completedOrders = Order::whereHas('package', function ($q) use ($vendorProfile) {
            $q->where('vendor_id', $vendorProfile->id);
        })
            ->where('status', 'paid')
            ->count();

        $totalEarnings = Order::whereHas('package', function ($q) use ($vendorProfile) {
            $q->where('vendor_id', $vendorProfile->id);
        })
            ->where('status', 'paid')
            ->sum('amount'); // Assuming 'amount' is the column holding the earnings


        return view('vendor.dashboard', compact('orders', 'totalOrders', 'completedOrders', 'totalEarnings'));
    }
}
