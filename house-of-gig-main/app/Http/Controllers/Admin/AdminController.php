<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Package;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {

    $totalVendors = User::role('vendor')->count();

    $totalUsers   = User::role('user')->count();

    $totalPackages = Package::count();

    $totalOrders = Order::count();
        
    return view('admin.dashboard', compact(
        'totalVendors',
        'totalUsers',
        'totalPackages',
        'totalOrders',
        
    ));
    }

    public function loginView()
    {

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (auth()->attempt($request->only('email', 'password'))) {
            return redirect()->route('admin.dashboard')->with('success', 'Login successful');
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    function adminLogout()
    {
        Auth::guard('web')->logout();
        return redirect('admin/login')->with('success', 'Admin Logout Successfully');
    }
}
