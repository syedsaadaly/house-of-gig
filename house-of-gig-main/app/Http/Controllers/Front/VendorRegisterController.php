<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\AdminVendorSignupNotification;
use App\Mail\AdminVendorSignupNotification as MailAdminVendorSignupNotification;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class VendorRegisterController extends Controller
{
    public function showForm()
    {
        return view('front.vendor.signup');
    }

    public function register(Request $request)
    {

        try {
            $request->validate([
                'name'       => 'required|string|max:255',
                'email'      => 'required|email|unique:users,email',
                'password'   => 'required|min:6|confirmed',
                'phone'      => 'required|string|max:20',
                'profession' => 'required|string|max:255',
                'experience' => 'nullable|string|max:255',
            ]);

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'vendor',
                'status' => 'pending',
            ]);

            $user->assignRole('vendor');

            $profile = VendorProfile::create([
                'user_id'    => $user->id,
                'profession' => $request->profession,
                'location'   => $request->location,
                'about'      => $request->about,
                'phone'      => $request->phone,
            ]);

            if ($request->hasFile('photo')) {
                $profile
                    ->addMediaFromRequest('photo')
                    ->toMediaCollection('profile_image');
            }

            if ($request->hasFile('portfolio')) {
                $profile
                    ->addMediaFromRequest('portfolio')
                    ->toMediaCollection('portfolio_image');
            }

            Mail::to(config('mail.from.address'))->send(new MailAdminVendorSignupNotification ($user));

            return redirect()->route('login')->with('success', 'Wait for approval');

        } catch (\Exception $e) {
            
        }
    }
}
