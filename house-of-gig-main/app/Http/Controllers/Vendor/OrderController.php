<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\VendorProfile;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $vendorUser = Auth::user();

        $vendorProfile = VendorProfile::where('user_id', $vendorUser->id)
            ->firstOrFail();

        $orders = Order::with(['package.vendorProfile', 'user'])
            ->whereHas('package', function ($q) use ($vendorProfile) {
                $q->where('vendor_id', $vendorProfile->id);
            })
            ->latest()
            ->get();

        $totalOrders = $orders->count();

        $completedOrders = Order::whereHas('package', function ($q) use ($vendorProfile) {
            $q->where('vendor_id', $vendorProfile->id);
        })
            ->where('status', 'paid')
            ->count();

        $totalEarnings = Order::whereHas('package', function ($q) use ($vendorProfile) {
            $q->where('vendor_id', $vendorProfile->id);
        })
            ->where('status', 'paid')
            ->sum('amount'); 

        return view('vendor.orders.index', compact('orders', 'totalOrders', 'completedOrders', 'totalEarnings'));
    }


    public function show(Order $order)
    {
        $vendorUser = Auth::user();

        $vendorProfile = VendorProfile::where('user_id', $vendorUser->id)
            ->firstOrFail();

        if ($order->package->vendor_id !== $vendorProfile->id) {
            abort(403);
        }

        $order->load(['package.vendorProfile', 'user', 'pricing']);

        return view('vendor.orders.show', compact('order'));
    }
}
