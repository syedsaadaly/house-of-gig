<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Subscription as StripeSubscription;

class SubscriptionController extends Controller
{
    public function index()
    {
      $userId = Auth::id();
      $subscriptions = Subscription::where('user_id', $userId)->get();
      return view('user.subscription.index', compact('subscriptions'));
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['user', 'membership']);
        return view('user.subscription.detail', compact('subscription'));
    }

    public function cancelSubscription($id)
    {
        $dbSubscription = Subscription::findOrFail($id);

        if (empty($dbSubscription->stripe_subscription_id)) {
            return back()->with('error', 'Stripe subscription ID missing.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $stripeSubscription = StripeSubscription::retrieve(
            $dbSubscription->stripe_subscription_id
        );

        if ($stripeSubscription->status === 'canceled') {
            return back()->with('error', 'Subscription already cancelled.');
        }

        if ($stripeSubscription->cancel_at_period_end) {
            return back()->with('info', 'Already set to cancel at period end.');
        }

        StripeSubscription::update(
            $dbSubscription->stripe_subscription_id,
            [
                'cancel_at_period_end' => true,
            ]
        );

        $dbSubscription->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Subscription will cancel at period end.');
    }
}
