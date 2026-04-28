<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function index()
    {
        try {
            $profile = auth()->user()->vendorProfile;
            return view('vendor.profile.index', compact('profile'));
        } catch (\Throwable $e) {
            Log::error($e);
            return back()->with('error', 'Unable to load profile.');
        }
    }

    public function edit()
    {
        try {
            $profile = auth()->user()->vendorProfile;
            $locations = Location::all();
            return view('vendor.profile.edit', compact('profile', 'locations'));
        } catch (\Throwable $e) {
            Log::error($e);
            return back()->with('error', 'Unable to load edit form.');
        }
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'profession' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'category' => 'nullable|string|max:255',
            'location' => 'required|string|max:255',
            'about' => 'nullable|string|max:2000',
            'password' => 'nullable|string|min:6|confirmed',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'portfolio_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->with('error', $validator->errors()->first())
                ->withInput();
        }

        $user = auth()->user();
        $profile = $user->vendorProfile;

        try {
            $data = $request->all();

            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            if (!empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $user->update($userData);

            $profile->update([
                'profession' => $data['profession'],
                'phone' => $data['phone'] ?? null,
                'category' => $data['category'] ?? null,
                'location' => $data['location'],
                'about' => $data['about'] ?? null,
            ]);

            if ($request->hasFile('profile_image')) {
                $profile->clearMediaCollection('profile_image');
                $profile->addMediaFromRequest('profile_image')
                    ->toMediaCollection('profile_image');
            }

            if ($request->hasFile('portfolio_image')) {
                $profile->clearMediaCollection('portfolio_image');
                $profile->addMediaFromRequest('portfolio_image')
                    ->toMediaCollection('portfolio_image');
            }

            return redirect()
                ->route('vendor.profile.index')
                ->with('success', 'Profile updated successfully');
        } catch (\Throwable $e) {
            Log::error($e);
            return redirect()
                ->back()
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
