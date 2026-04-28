<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Service;
use App\Models\VendorCategory;
use Illuminate\Http\Request;

class ServiceManageController extends Controller
{
    public function index()
    {
        $services = Service::with(['vendor.user', 'category'])
            ->latest()
            ->get();

        $totalServices = $services->count();

        return view('admin.services.index', compact('services', 'totalServices'));
    }

    public function create()
    {
        $categories = VendorCategory::where('status', 1)->get();
        $locations  = Location::all();
        return view('admin.services.create', compact('categories',  'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required',
            'category_id' => 'nullable|exists:vendor_categories,id',
        ]);

        Service::create([
            'vendor_id'   => null, // admin created service
            'name'        => $request->name,
            'description' => $request->description,
            'location'    => $request->location,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service added successfully');
    }
    
    public function edit(Service $service)
    {
        $categories = VendorCategory::where('status', 1)->get();
        $locations  = Location::all();
        return view('admin.services.edit', compact('service', 'categories', 'locations'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required',
            'category_id' => 'nullable|exists:vendor_categories,id',
        ]);

        $service->update([
            'name'        => $request->name,
            'description' => $request->description,
            'location'    => $request->location,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully');
    }

    public function show(Service $service)
    {
        $service->load(['vendor.user', 'category']);

        return view('admin.services.show', compact('service'));
    }
}
