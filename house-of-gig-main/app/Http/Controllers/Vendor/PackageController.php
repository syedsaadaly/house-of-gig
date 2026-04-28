<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Stripe\Stripe;
use Stripe\Product;
use Stripe\Price;
use App\Models\Service;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::where('vendor_id', auth()->user()->vendorProfile->id)->get();
        return view('vendor.packages.index', compact('packages'));
    }

    public function create()
    {
        $services = Service::where('vendor_id', auth()->user()->vendorProfile->id)->get();
        return view('vendor.packages.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'details' => 'required|array',
            'details.*' => 'nullable|string|max:255',
            'services' => 'required|array',
            'services.*' => 'exists:services,id',
            'pricing_name' => 'required|array',
            'pricing_price' => 'required|array',
            'pricing_interval' => 'required|array',
        ]);

    \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

    return \DB::transaction(function () use ($request) {

        // ✅ Fix: define $detailsArray
        $detailsArray = array_filter($request->details);

        // 1. Create Local Package
        $package = Package::create([
            'vendor_id' => auth()->user()->vendorProfile->id,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'details' => $detailsArray,
        ]);

        // 2. Attach Services
        $package->services()->sync($request->services);

        // 3. Create Stripe Product
        $stripeProduct = \Stripe\Product::create([
            'name' => $package->name,
            'description' => $package->description,
            'metadata' => ['package_id' => $package->id]
        ]);

        $package->update(['stripe_product_id' => $stripeProduct->id]);

        // 4. Loop through pricing rows
        foreach ($request->pricing_name as $key => $name) {
            $amount = $request->pricing_price[$key];
            $rawInterval = $request->pricing_interval[$key]; // e.g., "month:6"

            // Parse the interval and count
            if (str_contains($rawInterval, ':')) {
                list($interval, $intervalCount) = explode(':', $rawInterval);
            } else {
                // Fallback for your existing logic if needed
                $interval = $rawInterval;
                $intervalCount = 1;
            }

            // Clean up mapping
            if ($interval === 'monthly') $interval = 'month';
            if ($interval === 'yearly') $interval = 'year';

            $intervalCount = (int) $intervalCount;

            // Create Stripe Price
            $stripePrice = \Stripe\Price::create([
                'unit_amount' => (int)($amount * 100),
                'currency' => 'usd',
                'recurring' => [
                    'interval' => $interval,
                    'interval_count' => $intervalCount
                ],
                'product' => $stripeProduct->id,
            ]);

            // Save to package_pricings
            $package->pricings()->create([
                'name' => $name,
                'stripe_price_id' => $stripePrice->id,
                'price' => $amount,
                'interval' => $interval,
                'interval_count' => $intervalCount,
            ]);
        }

        return redirect()->route('vendor.packages.index')
                         ->with('success','Package created successfully!');
    });
}


    public function edit(Package $package)
    {
        $this->authorizePackage($package);
        $services = Service::where('vendor_id', auth()->user()->vendorProfile->id)->get();
        $package->load('pricings');
        return view('vendor.packages.edit', compact('package', 'services'));
    }

    public function update(Request $request, Package $package)
    {
        $this->authorizePackage($package);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'details' => 'required|array',
            'details.*' => 'nullable|string|max:255',
            'services'    => 'required|array',
            'services.*'  => 'exists:services,id',
            'pricing_name' => 'required|array',
            'pricing_price' => 'required|array',
            'pricing_interval' => 'required|array',
        ]);

        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        // 1. Update basic package info
        $package->update([
            'name' => $request->name,
            'description' => $request->description,
            'details' => array_filter($request->details),
            'price' => $request->pricing_price[0] ?? 0,
        ]);

        // 2. Manage Stripe Product ID (Same as before)
        if (empty($package->stripe_product_id)) {
            $stripeProduct = \Stripe\Product::create(['name' => $package->name]);
            $package->update(['stripe_product_id' => $stripeProduct->id]);
        }

        $existingIds = [];

        foreach ($request->pricing_name as $key => $name) {
            $pId = $request->pricing_id[$key] ?? null;
            $amount = $request->pricing_price[$key];

            // --- PARSE THE INTERVAL AND COUNT ---
            $rawInterval = $request->pricing_interval[$key]; // e.g., "month:6"
            if (str_contains($rawInterval, ':')) {
                list($interval, $intervalCount) = explode(':', $rawInterval);
            } else {
                $interval = $rawInterval;
                $intervalCount = 1;
            }
            $intervalCount = (int)$intervalCount;

            if ($pId) {
                $existingPricing = $package->pricings()->find($pId);
                if ($existingPricing) {
                    // Check if Price, Interval, or Count changed
                    $hasChanged = (
                        $existingPricing->price != $amount ||
                        $existingPricing->interval != $interval ||
                        $existingPricing->interval_count != $intervalCount
                    );

                    if ($hasChanged) {
                        // Create NEW Price in Stripe
                        $newStripePrice = \Stripe\Price::create([
                            'unit_amount' => (int)($amount * 100),
                            'currency' => 'usd',
                            'recurring' => [
                                'interval' => $interval,
                                'interval_count' => $intervalCount
                            ],
                            'product' => $package->stripe_product_id,
                        ]);

                        $existingPricing->update([
                            'name' => $name,
                            'price' => $amount,
                            'interval' => $interval,
                            'interval_count' => $intervalCount,
                            'stripe_price_id' => $newStripePrice->id,
                        ]);
                    } else {
                        $existingPricing->update(['name' => $name]);
                    }
                    $existingIds[] = $existingPricing->id;
                }
            } else {
                // New pricing logic...
                $newStripePrice = \Stripe\Price::create([
                    'unit_amount' => (int)($amount * 100),
                    'currency' => 'usd',
                    'recurring' => [
                        'interval' => $interval,
                        'interval_count' => $intervalCount
                    ],
                    'product' => $package->stripe_product_id,
                ]);

                $newPricing = $package->pricings()->create([
                    'name' => $name,
                    'price' => $amount,
                    'interval' => $interval,
                    'interval_count' => $intervalCount,
                    'stripe_price_id' => $newStripePrice->id,
                ]);
                $existingIds[] = $newPricing->id;
            }
        }

        $package->pricings()->whereNotIn('id', $existingIds)->delete();

        $package->services()->sync($request->services);

        return redirect()->route('vendor.packages.index')->with('success', 'Package updated successfully');
    }

    public function destroy(Package $package)
    {
        $this->authorizePackage($package);

        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        try {
            // 1. Deactivate all Prices associated with this package
            foreach ($package->pricings as $pricing) {
                if ($pricing->stripe_price_id) {
                    \Stripe\Price::update($pricing->stripe_price_id, ['active' => false]);
                }
            }

            if ($package->pricings->first() && $package->pricings->first()->stripe_price_id) {
                $price = \Stripe\Price::retrieve($package->pricings->first()->stripe_price_id);
                \Stripe\Product::update($price->product, ['active' => false]);
            }


            $package->delete();

            return redirect()->route('vendor.packages.index')
                ->with('success', 'Package archived and removed successfully.');

        } catch (\Exception $e) {
            return redirect()->route('vendor.packages.index')
                ->with('error', 'Stripe Error: ' . $e->getMessage());
        }
    }
    private function authorizePackage(Package $package)
    {
        if ($package->vendor_id !== auth()->user()->vendorProfile->id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
