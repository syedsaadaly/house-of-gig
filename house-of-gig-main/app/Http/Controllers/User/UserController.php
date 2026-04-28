<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Dotenv\Validator;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        if (Auth::check()) {
            $orders = Auth::user()->orders;
            $totalOrders = $orders->count();
            $totalSpending = $orders->sum('amount');

            return view('user.dashboard', compact('orders', 'totalOrders', 'totalSpending'));
        } else {
            return redirect()->route('login');
        }
    }
    public function logout()
    {
        Auth::logout();

        return redirect()->route('user.login')
            ->with('success', 'User Logout Successfully');
    }

    public function login(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validated->fails()) {
            return redirect()->back()
                ->withErrors($validated)
                ->withInput();
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->route('user.dashboard');
        } else {
            return redirect()->back()->with('error', 'Invalid credentials');
        }
    }
}
