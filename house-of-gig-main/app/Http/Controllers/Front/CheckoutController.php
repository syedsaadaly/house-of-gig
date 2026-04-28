<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Package;
use App\Models\PackagePricing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Stripe\Charge;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class CheckoutController extends Controller
{
    public function index(Package $package)
    {
        return view('front.checkout', compact('package'));
    }

    public function success(Request $request)
    {
        return view('front.checkout-success');
    }

    public function cancel()
    {
        return view('front.checkout-cancel');
    }

    public function checkout(PackagePricing $pricing)
    {

        return view('front.checkout', compact('pricing'));
    }
    // 2. Handle User Creation / Login
    public function payment(Request $request, PackagePricing $pricing)
    {
        if (!auth()->check()) {
            $request->validate([
                'name'  => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
            ]);

            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'is_guest' => 1,
                'password' => Hash::make(Str::random(12)),
            ]);

            auth()->login($user);
        }
        // Now send the user to the payment page with the specific pricing selected
        return view('front.checkout-payment', compact('pricing'));
    }

    public function pay(Request $request)
    {
        $request->validate([
            'pricing_id' => 'required|exists:package_pricings,id',
            'stripeToken' => 'required|string', // Or payment_method if using modern Stripe Elements
        ]);

        $pricing = PackagePricing::with('package')->findOrFail($request->pricing_id);
        $user = auth()->user();

        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        try {
            /* Using Laravel Cashier (Highly Recommended):
               $user->newSubscription('default', $pricing->stripe_price_id)
                    ->trialDays(30)
                    ->create($request->stripeToken);
            */

            // Using Native Stripe SDK for Subscription:
            // 1. Create/Get Customer
            $customer = \Stripe\Customer::create([
                'email' => $user->email,
                'source' => $request->stripeToken,
            ]);

            // 2. Create Subscription
            $subscription = \Stripe\Subscription::create([
                'customer' => $customer->id,
                'items' => [[
                    'price' => $pricing->stripe_price_id,
                ]],
            ]);

            // 3. Record the Subscription/Order
            Order::create([
                'user_id' => $user->id,
                'package_pricing_id' => $pricing->id,
                'stripe_subscription_id' => $subscription->id,
                'vendor_id' => $pricing->package->vendor_id,
                'package_id' => $pricing->package_id,
                'amount' => $pricing->price,
                'status' => 'paid',
                'payment_intent_id' => $subscription->id, // Store subscription ID instead of charge ID
            ]);

            return response()->json([
                'success' => true,
                'redirect' => route('checkout.success')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function pricing(Package $package)
    {

        $package->load('pricings');
        return view('front.pricing', compact('package'));
    }
}
