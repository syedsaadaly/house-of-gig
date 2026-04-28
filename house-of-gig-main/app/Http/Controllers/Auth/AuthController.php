<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\AdminVendorSignupNotification;
use App\Models\Subscription;
use App\Models\User;
use App\Models\VendorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use PhpParser\Node\Expr\Assign;

class AuthController extends Controller
{

    public function loginForm()
    {
        return view('front.auth.login');
    }

    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email'    => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     $credentials = $request->only('email', 'password');

    //     if (Auth::attempt($credentials, $request->remember)) {

    //         $request->session()->regenerate();

    //         return redirect()->intended('/');
    //     }

    //     return back()->withErrors([
    //         'email' => 'Incorrect email or password.',
    //     ]);
    // }
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Vendor ke liye status check
            if ($user->hasRole('vendor') && $user->status === 'pending') {
                Auth::logout(); // Logout kar do
                return redirect()->route('vendor.login')
                    ->with('error', 'Your account is pending admin approval. You cannot login yet.');
            }

            if (!$this->checkSubscription($user->id)) {
               Auth::logout();
               return back()->with('error', 'You do not have an active subscription. Please subscribe to continue.');
            }

            // Redirect based on role
            if ($user->hasRole('vendor')) {
                return redirect()->route('vendor.dashboard');
            } elseif ($user->hasRole('user')) {
                return redirect()->route('user.dashboard');
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Incorrect email or password.',
        ]);
    }

    protected function checkSubscription($userId)
    {
        $user = User::find($userId);

        if ($user->hasRole('admin')) {
            return true;
        }

        $activeSubscription = Subscription::where('user_id', $userId)
            ->active()
            ->first();

        if ($activeSubscription) {
            return true;
        }

        return false;
    }

    public function registerForm()
    {
        return view('front.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
        ]);

        $user->assignRole('user');

        Auth::login($user);

        if (!$this->checkSubscription($user->id)) {
            Auth::logout();
            return back()->with('success', 'Your account has been created successfully. Please subscribe to a package using the same email address, then logging in.');
        }

        if ($user->hasRole('user')) {
            return redirect()->route('user.dashboard');
        }

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // public function vendorRegister(Request $request)
    // {
    //     $request->validate([
    //         'name'       => 'required|string|max:255',
    //         'email'      => 'required|email|unique:users,email',
    //         'password'   => 'required|min:6|confirmed',
    //         'phone'      => 'required|string|max:20',
    //         'profession' => 'required|string|max:255',
    //         'experience' => 'nullable|string|max:255',
    //     ]);

    //     $user = User::create([
    //         'name'     => $request->name,
    //         'email'    => $request->email,
    //         'password' => Hash::make($request->password),
    //         'phone'    => $request->phone,
    //     ]);

    //     $user->assignRole('vendor');

    //     VendorProfile::create([
    //         'user_id'    => $user->id,
    //         'profession' => $request->profession,
    //         'experience' => $request->experience,
    //     ]);

    //     Auth::login($user);

    //     return redirect()->route('vendor.dashboard');
    // }
    public function vendorRegister(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6|confirmed',
            'phone'      => 'required|string|max:20',
            'profession' => 'required|string|max:255',
            'experience' => 'nullable|string|max:255',
            'location'   => 'required|string|max:255',
            'about'      => 'required|string',
            'photo'      => 'required|image|max:2048',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('vendor-photos', 'public');
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'status'   => 'pending', // Set status to pending
        ]);

        $user->assignRole('vendor');

        VendorProfile::create([
            'user_id'    => $user->id,
            'profession' => $request->profession,
            'experience' => $request->experience,
            'location'   => $request->location,
            'about'      => $request->about,
            'photo'      => $photoPath ?? null,
        ]);

        // Send email to admin
        Mail::to(config('mail.from.address'))->send(new AdminVendorSignupNotification($user));

        // Don't login automatically
        // return redirect()->route('vendor.login')
        //     ->with('success', 'Registration submitted successfully! Your account is pending admin approval. You will receive an email once approved.');
        return redirect()->route('vendor.login')
    ->with('success', 'Registration submitted successfully! Your account is pending admin approval. You will receive an email once approved.');

    }
}
