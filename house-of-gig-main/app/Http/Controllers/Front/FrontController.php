<?php

namespace App\Http\Controllers\Front;

use App\Helpers\CmsHelper;
use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Membership;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\SubCategory;
use App\Models\VendorProfile;
use App\Models\VendorCategory;
use App\Services\ServiceSearchService;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $categories = VendorCategory::active()->featured()->get();
        $pageData = CmsHelper::getPageData('home-page');
        $locations = Location::where('country', 'US')->get();
        $vendorCategory = VendorCategory::active()->get();
        $mainCat = VendorCategory::active()->notFeatured()->get();
        return view('front.index', compact('pageData', 'categories', 'locations', 'vendorCategory', 'mainCat'));
    }

    public function about()
    {
        $pageData = CmsHelper::getPageData('about');
        $locations = Location::all();
        $homePage = CmsHelper::getPageData('home-page');
        $categories = VendorCategory::active()->featured()->get();
        return view('front.about', compact('pageData', 'homePage', 'locations', 'categories'));
    }

    public function contact()
    {
        $pageData = CmsHelper::getPageData('contact');
        $locations = Location::all();
        $homePage = CmsHelper::getPageData('home-page');
        $pageSlug = 'contact';
        $page = Page::where('slug', $pageSlug)->first();
        $section = PageSection::where('page_id', $page->id)
            ->where('section_name', 'Send Message')
            ->first();
        return view('front.contact', compact('pageData', 'homePage', 'page', 'section', 'locations'));
    }

    public function detail($id)
    {
        $pageData = CmsHelper::getPageData('contact');
        $vendor = VendorProfile::with(['services', 'packages'])->findOrFail($id);
        return view('front.glamour-studio', compact('pageData', 'vendor'));
    }

    public function showVendorServices($vendorId)
    {

        try {
            // if (!$vendorId) {
            //     return redirect()->back()->with('error', 'Vendor ID is required');
            // }

            $pageData = CmsHelper::getPageData('vendor-services');
            $vendor = VendorProfile::findOrFail($vendorId);

            return view('front.services', compact('vendor', 'pageData'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function howItWorks()
    {
        $pageData = CmsHelper::getPageData('how-it-works');
        // dd($pageData);
        $categories = VendorCategory::where('status', 1)->get();
        $locations = Location::all();
        return view('front.how-it-works', compact('pageData', 'categories', 'locations'));
    }

    public function vendors()
    {
        $pageData = CmsHelper::getPageData('vendor');
        $homePage = CmsHelper::getPageData('home-page');
        $locations = Location::all();
        return view('front.vendors', compact('pageData', 'homePage', 'locations'));
    }

    public function vendorListing()
    {
        $user = auth()->user();
        $subscription = $user?->activeSubscription;
        $membership = $subscription?->membership;
        $allowedVendors = $membership?->vendor_listings_count ?? 0;
        if ($user && $user->hasRole('admin')) {
            $allowedVendors = VendorProfile::count();
        }
        $pageData = CmsHelper::getPageData('vendor-listing');
        $vendors = VendorProfile::with(['services', 'packages'])->get();
        $locations = Location::all();
        $vendorCategory = VendorCategory::all();
        return view('front.vendor-listing', compact('pageData', 'vendors', 'locations', 'vendorCategory', 'subscription', 'allowedVendors'));
    }

    public function vendorSign()
    {
        $locations = Location::all();
        return view('front.vendor-sign', compact('locations'));
    }

    public function searchService(Request $request, ServiceSearchService $serviceSearch)
    {
        $user = auth()->user();

        $categories = VendorCategory::active()->featured()->get();
        $vendorCategory = VendorCategory::active()->get();
        $pageData = CmsHelper::getPageData('home-page');
        $locations = Location::all();

        if ($user && $user->hasRole('admin')) {

            $servicesQuery = Service::query();

            if ($request->filled('service')) {
                $servicesQuery->where('name', 'like', '%' . $request->service . '%');
            }

            if ($request->filled('location')) {
                $servicesQuery->where('location', 'like', '%' . $request->location . '%');
            }

            if ($request->filled('category_id')) {
                $servicesQuery->where('category_id', $request->category_id);
            }

            $services = $servicesQuery->with('vendor')->get();
        }
        else {
            $membership = $user?->activeSubscription?->membership;
            $allowedVendors = $membership?->vendor_listings_count ?? 0;
            $userPackage    = $membership?->package_type;

            $services = $serviceSearch->search($request->all(), $userPackage, $allowedVendors);
        }

        if ($request->ajax()) {
            return view('front.partials.service-results', compact('services'))->render();
        }

        return view('front.index', compact('services', 'categories', 'locations', 'pageData', 'vendorCategory'));
    }

    public function searchService1(Request $request)
    {
        $categories = VendorCategory::all();
        $query = Service::query();

        if ($request->filled('service')) {
            $query->where('name', 'LIKE', '%' . $request->service . '%');
        }

        if ($request->filled('location')) {
            $query->where('location', 'LIKE', '%' . $request->location . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $services = $query->latest()->get();
        $pageData = CmsHelper::getPageData('home-page');
        $locations = Location::all();
        $vendorCategory = VendorCategory::all();

        return view('front.index', compact('services', 'categories', 'locations', 'pageData', 'vendorCategory'));
    }

    public function byCategory($id, Request $request, ServiceSearchService $serviceSearch)
    {
        $user = auth()->user();

        $category = $id != 0 ? VendorCategory::findOrFail($id) : null;

        $locations      = Location::all();
        $vendorCategory = VendorCategory::all();
        $subcategories  = $id != 0
            ? SubCategory::where('vendor_category_id', $id)->get()
            : collect();

        if ($user && $user->hasRole('admin')) {

            $services = Service::when($id != 0, function ($query) use ($id) {
                    $query->where('category_id', $id);
                })
                ->with('vendor')
                ->get();
        }
        else {

            $membership = $user?->activeSubscription?->membership;
            $allowedVendors = $membership?->vendor_listings_count ?? 0;
            $userPackage    = $membership?->package_type;

            $filters = [
                'category_id' => $id != 0 ? $id : null,
                'service'     => $request->service,
                'location'    => $request->location,
            ];

            $services = $serviceSearch->search(
                array_filter($filters),
                $userPackage,
                $allowedVendors
            );
        }

        return view('front.service-listing', compact('category', 'services', 'locations', 'vendorCategory', 'subcategories'));
    }


    public function getLocation(Request $request)
    {
        $categoryId = $request->category_id;

        $category = VendorCategory::with('services')
            ->where('id', $categoryId)
            ->first();

        if (!$category) {
            return response()->json([
                'status' => false,
                'locations' => [],
                'message' => 'Category not found'
            ]);
        }

        $serviceLocations = $category->services
            ->pluck('location')
            ->filter()
            ->unique()
            ->values();

        if ($serviceLocations->isEmpty()) {
            return response()->json([
                'status' => false,
                'locations' => [],
                'message' => 'No location available for this category'
            ]);
        }

        $locationsQuery = Location::query();

        foreach ($serviceLocations as $loc) {
            $city = trim(explode(',', $loc)[0]);
            $locationsQuery->orWhere('city', 'LIKE', "%{$city}%");
        }

        $locations = $locationsQuery->get();

        if ($locations->isEmpty()) {
            return response()->json([
                'status' => false,
                'locations' => [],
                'message' => 'No location available for this category'
            ]);
        }

        return response()->json([
            'status' => true,
            'locations' => $locations
        ]);
    }

    public function membership()
    {
        $memberships = Membership::active()->vendor()->get();
        return view('front.membership', compact('memberships'));
    }

    public function clientBooking()
    {
        $memberships = Membership::active()->user()->get();
        return view('front.client-booking-plans', compact('memberships'));
    }

    public function vendorPrivacyPolicy()
    {
        return view('front.vendor-privacy-policy');
    }

    public function clientPrivacyPolicy()
    {
        return view('front.client-privacy-policy');
    }
}
