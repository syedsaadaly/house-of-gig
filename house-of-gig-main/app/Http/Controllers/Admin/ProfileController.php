<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $admin = Auth::user();

        if (! $admin->hasRole('admin')) {
            abort(403);
        }

        return view('admin.profile.settings', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::user();

        if (! $admin->hasRole('admin')) {
            abort(403);
        }

        $request->validate([
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $admin->email = $request->email;

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return back()->with('success', 'Profile updated successfully');
    }
}
