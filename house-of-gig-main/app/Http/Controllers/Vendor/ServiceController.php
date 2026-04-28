<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Service;
use App\Models\SubCategory;
use App\Models\VendorCategory;
use App\Services\ServiceSearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ServiceController extends Controller
{
    public function index()
    {
        $vendorProfile = auth()->user()->vendorProfile;

        $services = Service::where('vendor_id', $vendorProfile->id)->get();

        return view('vendor.services.index', compact('services'));
    }

    public function create(ServiceSearchService $serviceService)
    {
        $locations = Location::all();
        $vendorCategories = VendorCategory::all();
        $subCategories = SubCategory::select('name')->get();
        $remainingImages = $serviceService->remainingVendorImages(auth()->user());

        return view('vendor.services.create', compact('locations', 'vendorCategories', 'subCategories', 'remainingImages'));
    }

    public function store(Request $request, ServiceSearchService $serviceService)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'details.*' => 'nullable|string',
            ]);

            $vendor = auth()->user();
            $remainingImages = $serviceService->remainingVendorImages($vendor);
            $isUnlimited = $remainingImages === 'unlimited';

            $service = Service::create([
                'vendor_id' => auth()->user()->vendorProfile->id,
                'name' => $request->name,
                'description' => $request->description,
                'details' => $request->details ?? [],
                'location' => $request->location,
                'category_id' => $request->vendor_category_id,
                'content' => [
                    'email' => $request->email,
                    'phone' => $request->phone,
                ],
            ]);

            if ($request->filled('sub_categories')) {
                $ids = [];

                foreach ($request->sub_categories as $name) {
                    if (!empty(trim($name))) {
                        $sub = SubCategory::firstOrCreate(
                            ['name' => trim($name)],
                            ['status' => 1, 'vendor_category_id' => null]
                        );
                        $ids[] = $sub->id;
                    }
                }
                $service->subCategories()->sync($ids);
            }

            if ($request->hasFile('service_image') && ($isUnlimited || $remainingImages > 0)) {

                $service->addMediaFromRequest('service_image')
                    ->toMediaCollection('service_image');

                if (!$isUnlimited) {
                    $remainingImages--;
                }
            }

            if ($request->hasFile('logo') && ($isUnlimited || $remainingImages > 0)) {

                $service->addMedia($request->file('logo'))
                    ->toMediaCollection('logo');

                if (!$isUnlimited) {
                    $remainingImages--;
                }
            }

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $image) {

                    if (!$isUnlimited && $remainingImages <= 0) {
                        break;
                    }

                    $service->addMedia($image)
                        ->toMediaCollection('gallery');

                    if (!$isUnlimited) {
                        $remainingImages--;
                    }
                }
            }

            return redirect()->route('vendor.services.index')
                ->with('success', 'Service added successfully');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


    public function edit(Service $service, ServiceSearchService $serviceService)
    {
        $locations = Location::all();
        $vendorCategories = VendorCategory::all();
        $subCategories = SubCategory::select('name')->get();
        $selectedSubCategories = $service->subCategories->pluck('name')->toArray();
        $remainingImages = $serviceService->remainingVendorImages(auth()->user());

        return view('vendor.services.edit', compact('service', 'locations', 'vendorCategories', 'subCategories', 'selectedSubCategories', 'remainingImages'));
    }

    public function update(Request $request, Service $service, ServiceSearchService $serviceService)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'details.*' => 'nullable|string',
            ]);

            $service->update([
                'name' => $request->name,
                'description' => $request->description,
                'details' => $request->details ?? [],
                'location' => $request->location,
                'category_id' => $request->vendor_category_id,
            ]);

            if ($request->filled('sub_categories')) {
                $ids = [];

                foreach ($request->sub_categories as $name) {
                    if (!empty(trim($name))) {
                        $sub = SubCategory::firstOrCreate(
                            ['name' => trim($name)],
                            ['status' => 1, 'vendor_category_id' => null]
                        );
                        $ids[] = $sub->id;
                    }
                }
                $service->subCategories()->sync($ids);
            } else {
                $service->subCategories()->detach();
            }

            if ($request->hasFile('service_image')) {
                $service->clearMediaCollection('service_image');
            }

            if ($request->hasFile('logo')) {
                $service->clearMediaCollection('logo');
            }

            if ($request->filled('remove_gallery')) {
                $ids = explode(',', $request->remove_gallery);
                foreach ($service->media()->whereIn('id', $ids)->get() as $media) {
                    $media->delete();
                }
            }

            $vendor = auth()->user();
            $remainingImages = $serviceService->remainingVendorImages($vendor);
            $isUnlimited = $remainingImages === 'unlimited';

            if ($request->hasFile('service_image') && ($isUnlimited || $remainingImages > 0)) {
                $service->addMediaFromRequest('service_image')
                    ->toMediaCollection('service_image');

                if (!$isUnlimited) {
                    $remainingImages--;
                }
            }

            if ($request->hasFile('logo') && ($isUnlimited || $remainingImages > 0)) {
                $service->addMedia($request->file('logo'))
                    ->toMediaCollection('logo');

                if (!$isUnlimited) {
                    $remainingImages--;
                }
            }

            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $image) {

                    if (!$isUnlimited && $remainingImages <= 0) {
                        break;
                    }

                    $service->addMedia($image)
                        ->toMediaCollection('gallery');

                    if (!$isUnlimited) {
                        $remainingImages--;
                    }
                }
            }

            return redirect()->route('vendor.services.index')
                ->with('success', 'Service updated successfully');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


    public function destroy(Service $service)
    {
        try {
            $service->delete();

            return redirect()->route('vendor.services.index')
                ->with('success', 'Service deleted successfully');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function show(Service $service)
    {
        $service->load([
            'vendor',
            'reviews.user',
            'packages.vendor'
        ]);

        $reviews = $service->reviews;

        $average = [
            'rating'     => $reviews->avg('rating') ?? 0,
            'atmosphere' => $reviews->avg('atmosphere') ?? 0,
            'personel'   => $reviews->avg('personel') ?? 0,
            'price'      => $reviews->avg('price') ?? 0,
        ];

        $totalReviews = $reviews->count();

        $percentages = [
            'rating'     => $average['rating'] ? ($average['rating'] / 5) * 100 : 0,
            'atmosphere' => $average['atmosphere'] ? ($average['atmosphere'] / 5) * 100 : 0,
            'personel'   => $average['personel'] ? ($average['personel'] / 5) * 100 : 0,
            'price'      => $average['price'] ? ($average['price'] / 5) * 100 : 0,
        ];

        return view('front.service-detail', compact(
            'service',
            'reviews',
            'average',
            'percentages',
            'totalReviews'
        ));
    }
    // public function show(Service $service)
    // {
    //     $service->load('packages.vendor');

    //     return view('front.service-detail', compact('service'));
    // }
    public function contactVendor(Request $request, $serviceId)
    {
        try {
            $service = Service::findOrFail($serviceId);

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'subject' => 'required|string|max:255',
                'message' => 'required|string',
            ]);

            $vendor = $service->vendor;

            if (!$vendor || !$vendor->user) {
                return back()->with('error', 'Vendor not found.');
            }

            \Mail::html("
            <h3>New Contact Message</h3>
            <p><b>Name:</b> {$request->name}</p>
            <p><b>Email:</b> {$request->email}</p>
            <p>{$request->message}</p>
        ", function ($mail) use ($request, $vendor) {
                $mail->to($vendor->user->email)
                    ->subject($request->subject)
                    ->from($request->email, $request->name);
            });

            return back()->with('contact_success', 'Your message has been sent to the vendor!');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function detail($id)
    {
        $service = Service::with([
            'vendor',
            'reviews.user'
        ])->findOrFail($id);

        $reviews = $service->reviews;

        $average = [
            'rating'     => $reviews->avg('rating') ?? 0,
            'atmosphere' => $reviews->avg('atmosphere') ?? 0,
            'personel'   => $reviews->avg('personel') ?? 0,
            'price'      => $reviews->avg('price') ?? 0,
        ];

        $totalReviews = $reviews->count();

        $percentages = [
            'rating'     => $average['rating'] ? ($average['rating'] / 5) * 100 : 0,
            'atmosphere' => $average['atmosphere'] ? ($average['atmosphere'] / 5) * 100 : 0,
            'personel'   => $average['personel'] ? ($average['personel'] / 5) * 100 : 0,
            'price'      => $average['price'] ? ($average['price'] / 5) * 100 : 0,
        ];

        return view('front.service-detail', compact(
            'service',
            'reviews',
            'average',
            'percentages',
            'totalReviews'
        ));
    }
}
