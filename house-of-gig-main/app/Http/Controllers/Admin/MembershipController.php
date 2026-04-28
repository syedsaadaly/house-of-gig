<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MembershipRequest;
use App\Models\Membership;
use Exception;
use Illuminate\Http\Request;
use Stripe\Price;
use Stripe\Product;
use Stripe\Stripe;

class MembershipController extends Controller
{
    public function index()
    {
        $memberships = Membership::all();
        return view('admin.membership.index', compact('memberships'));
    }

    public function create()
    {
        return view('admin.membership.create');
    }

    public function store(MembershipRequest $request)
    {
        try {
            Stripe::setApiKey(config('services.stripe.secret'));

            $packageType = $request->user_type == 'user'
                ? $request->user_package_type
                : $request->vendor_package_type;

            $photosAllowed = null;
            if ($request->user_type == 'vendor') {
                if ($request->vendor_package_type == 'advanced') {
                    $photosAllowed = 'unlimited';
                } else {
                    $photosAllowed = $request->photos_allowed;
                }
            }

            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description,
            ]);

            $price = Price::create([
                'product' => $product->id,
                'unit_amount' => $request->price * 100,
                'currency' => 'usd',
                'recurring' => [
                    'interval' => $request->interval,
                    'interval_count' => $request->interval_count,
                ],
            ]);

            Membership::create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'interval' => $request->interval,
                'interval_count' => $request->interval_count,
                'user_type' => $request->user_type,
                'status' => $request->status,
                'stripe_product_id' => $product->id,
                'package_type' => $packageType,
                'vendor_listings_count' => $request->vendor_listings_count,
                'photos_allowed' => $photosAllowed,
                'stripe_price_id' => $price->id,
            ]);

            return redirect()->route('admin.memberships.index');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $membership = Membership::find($id);
        return view('admin.membership.edit', compact('membership'));

    }

    public function update(MembershipRequest $request, $id)
    {
        try {
            $membership = Membership::findOrFail($id);

            $updateData = [
                'name' => $request->name,
                'description' => $request->description,
                'status' => $request->status,
                'sort_order' => $request->sort_order,
                'user_type' => $request->user_type,
            ];

            $packageType = $request->user_type == 'user'
                ? $request->user_package_type
                : $request->vendor_package_type;

            $updateData['package_type'] = $packageType;

            if ($request->user_type == 'user') {
                $updateData['vendor_listings_count'] = $request->vendor_listings_count;
            } else {
                $updateData['vendor_listings_count'] = null;
            }

            if ($request->user_type == 'vendor') {
                if ($request->vendor_package_type == 'advanced') {
                    $updateData['photos_allowed'] = 'unlimited';
                } else {
                    $updateData['photos_allowed'] = $request->photos_allowed;
                }
            } else {
                $updateData['photos_allowed'] = null;
            }

            $membership->update($updateData);

            return redirect()->route('admin.memberships.index')->with('success', 'Membership updated successfully.');

        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $membership = Membership::find($id);
            $membership->delete();
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('admin.memberships.index');
    }
}
