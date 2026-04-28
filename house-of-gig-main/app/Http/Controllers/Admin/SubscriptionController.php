<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\StripeClient;
use Stripe\Subscription as StripeSubscription;

class SubscriptionController extends Controller
{
    public function index()
    {
      $subscriptions = Subscription::all();
      return view('admin.subscription.index', compact('subscriptions'));
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['user', 'membership']);
        Stripe::setApiKey(config('services.stripe.secret'));
        $paymentMethod = null;

        try {
            if (!empty($subscription->stripe_customer_id)) {
                $paymentMethods = \Stripe\PaymentMethod::all([
                    'customer' => $subscription->stripe_customer_id,
                    'type' => 'card',
                    'limit' => 1,
                ]);

                $paymentMethod = (count($paymentMethods->data) > 0) ? $paymentMethods->data[0] : null;
            }
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            $paymentMethod = null;
        }

        return view('admin.subscription.detail', compact('subscription', 'paymentMethod'));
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
