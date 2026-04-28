<?php

namespace App\Http\Controllers;

use App\Mail\SubscriptionCreatedMail;
use App\Models\Membership;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Customer;
use Stripe\Subscription as StripeSubscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Stripe\PaymentIntent;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SubscriptionController extends Controller
{
    public function showForm($id)
    {
        $membership = Membership::findOrFail($id);
        return view('front.subscription', compact('membership'));
    }

    public function addUserDetails(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'membership_id' => 'required|exists:memberships,id',
        ]);

        $membership = Membership::findOrFail($request->membership_id);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make(uniqid()),
                'stripe_customer_id' => null,
            ]);
        }

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'membership_id' => $membership->id,
            'stripe_price_id' => $membership->stripe_price_id,
            'amount' => $membership->price,
            'currency' => $membership->currency,
            'status' => 'pending',
            'start_at' => null,
            'end_at' => null,
        ]);

        return redirect()->route('front.subscription.payment', $subscription->id);
    }

    public function showPaymentForm(Subscription $subscription)
    {
        $membership = $subscription->membership;

        Stripe::setApiKey(config('services.stripe.secret'));

        $user = $subscription->user;
        if (!$user->stripe_customer_id) {
            try {
                $stripeCustomer = Customer::create([
                    'email' => $user->email,
                    'name' => $user->name,
                    'metadata' => [
                        'user_id' => $user->id,
                    ],
                ]);

                $user->stripe_customer_id = $stripeCustomer->id;
                $user->save();

                $subscription->stripe_customer_id = $stripeCustomer->id;
                $subscription->save();
            } catch (\Exception $e) {
                Log::error('Stripe Customer Creation Error: ' . $e->getMessage());
                return back()->withErrors(['error' => 'Failed to create customer. Please try again.']);
            }
        } else {
            $subscription->stripe_customer_id = $user->stripe_customer_id;
            $subscription->save();
        }

        try {
            $setupIntent = \Stripe\SetupIntent::create([
                'customer' => $user->stripe_customer_id,
                'payment_method_types' => ['card'],
                'metadata' => [
                    'subscription_id' => $subscription->id,
                    'user_id' => $user->id,
                ],
            ]);

            return view('front.subscription-payment', [
                'subscription' => $subscription,
                'membership' => $membership,
                'clientSecret' => $setupIntent->client_secret,
                'setupIntentId' => $setupIntent->id,
                'stripeKey' => config('services.stripe.key'),
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe Setup Intent Error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Payment system error. Please try again.']);
        }
    }

    public function processPayment(Request $request, Subscription $subscription)
    {
        $request->validate([
            'payment_method_id' => 'required|string',
            'setup_intent_id' => 'required|string',
        ]);

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $user = $subscription->user;
            $membership = $subscription->membership;

            $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method_id);
            $paymentMethod->attach(['customer' => $user->stripe_customer_id]);

            Customer::update($user->stripe_customer_id, [
                'invoice_settings' => [
                    'default_payment_method' => $paymentMethod->id,
                ],
            ]);

            $stripeSubscription = StripeSubscription::create([
                'customer' => $user->stripe_customer_id,
                'items' => [[
                    'price' => $membership->stripe_price_id,
                ]],
                'payment_behavior' => 'default_incomplete',
                'expand' => ['latest_invoice.payment_intent'],
                'metadata' => [
                    'subscription_id' => $subscription->id,
                    'user_id' => $user->id,
                    'membership_id' => $membership->id,
                ],
            ]);

            $subscription->update([
                'stripe_subscription_id' => $stripeSubscription->id,
                'stripe_customer_id' => $user->stripe_customer_id,
                'status' => 'active',
                'start_at' => Carbon::now(),
                'end_at' => Carbon::now()->addMonths($membership->interval_count),
            ]);

            // Mail::to($user->email)->send(
            //     new SubscriptionCreatedMail($subscription)
            // );

            $mailData = [
                'userName' => $user->name,
                'membershipName' => $membership->name,
                'amount' => $subscription->amount,
                'currency' => $subscription->currency,
                'startDate' => $subscription->start_at,
                'endDate' => $subscription->end_at,
                'subscriptionId' => $subscription->stripe_subscription_id,
            ];

            Mail::send('emails.subscription-created', $mailData, function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Your Subscription is Active');
            });

            return response()->json([
                'success' => true,
                'redirect_url' => route('front.subscription-success'),
            ]);

        } catch (\Exception $e) {
            Log::error('Subscription Creation Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'Failed to create subscription. Please try again.',
            ], 500);
        }
    }

    public function successPaymentForm()
    {
        return view('front.subscription-success');
    }

}
