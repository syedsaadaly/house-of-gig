<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\Subscription;

class UserOrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders;
        return view('user.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['package', 'pricing'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $startDate = $order->created_at;
        $daysLeft = 0;

        if ($order->pricing) {
            $startDate = $order->created_at;
            $interval = $order->pricing->interval;
            $count = $order->pricing->interval_count;

            // Dynamically calculate the end date
            if ($interval === 'month') {
                $endDate = $startDate->copy()->addMonths($count);
            } elseif ($interval === 'year') {
                $endDate = $startDate->copy()->addYears($count);
            } else {
                // Fallback for days or other intervals
                $endDate = $startDate->copy()->addDays(30);
            }

            // Calculate the difference from now
            $diff = now()->diffInDays($endDate, false);

            // Use max(0, ...) so we don't show negative days if expired
            $daysLeft = (int) ceil(max(0, $diff));
        }
        return view('user.orders.show', compact('order','daysLeft'));
    }

    public function destroy($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);
        $order->delete();
        return redirect()->route('user.orders.index')->with('success', 'Order deleted successfully');
    }

    public function cancelSubscription($orderId)
    {
        // 1. Find the order belonging to the user
        $order = Order::where('user_id', auth()->id())
            ->where('id', $orderId)
            ->where('status', 'paid')
            ->firstOrFail();

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            // 2. Cancel the subscription in Stripe
            // 'at_period_end' => true means they keep access until the end of the month they paid for
            $subscription = Subscription::update($order->payment_intent_id, [
                'cancel_at_period_end' => true,
            ]);

            // 3. Update your local database
            // We mark it as 'cancelling' because they still have access until the period ends
            $order->update([
                'status' => 'cancelled'
            ]);

            return back()->with('success', 'Your subscription has been cancelled. You will still have access until the end of your current billing period.');

        } catch (\Exception $e) {
            return back()->withErrors('Error: ' . $e->getMessage());
        }
    }
}
