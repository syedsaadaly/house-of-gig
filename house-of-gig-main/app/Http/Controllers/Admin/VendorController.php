<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\VendorApproved;
use App\Mail\VendorRejected;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = User::role('vendor')
            ->with('vendorProfile')
            ->orderBy('status') // Show pending first
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.vendors.index', compact('vendors'));
    }

    public function show($id)
    {
        $vendor = User::with([
            'vendorProfile',
            'vendorProfile.services' => function ($query) {
                $query->latest();
            },
            'vendorProfile.packages' => function ($query) {
                $query->latest();
            }
        ])->findOrFail($id);

        return view('admin.vendors.show', compact('vendor'));
    }

    // public function show($id)
    // {
    //     $vendor = User::with([
    //         'vendorProfile',
    //         'vendorProfile.services',
    //         'vendorProfile.packages'
    //     ])->findOrFail($id);

    //     return view('admin.vendors.show', compact('vendor'));
    // }
    public function destroy(User $vendor)
    {
        $vendor->delete();

        return redirect()
            ->route('admin.vendors.index')
            ->with('success', 'Vendor deleted successfully');
    }
    
    public function approve($id)
    {
        $vendor = User::findOrFail($id);
        $vendor->status = 'active';
        $vendor->save();

        // Send approval email
        Mail::to($vendor->email)->send(new VendorApproved($vendor));

        return redirect()->route('admin.vendors.show', $vendor->id)
            ->with('success', 'Vendor approved successfully! Approval email sent.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $vendor = User::findOrFail($id);
        $vendor->status = 'rejected';
        $vendor->rejection_reason = $request->rejection_reason;
        $vendor->save();

        Mail::to($vendor->email)->send(new VendorRejected($vendor, $request->rejection_reason));

        return redirect()->route('admin.vendors.show', $vendor->id)
            ->with('success', 'Vendor rejected successfully! Rejection email sent.');
    }

    // public function suspend($id)
    // {
    //     $vendor = User::findOrFail($id);
    //     $vendor->status = 'suspended';
    //     $vendor->save();

    //     return redirect()->route('admin.vendors.show', $vendor->id)
    //         ->with('success', 'Vendor suspended successfully!');
    // }

    public function activate($id)
    {
        $vendor = User::findOrFail($id);
        $vendor->status = 'active';
        $vendor->save();

        return redirect()->route('admin.vendors.show', $vendor->id)
            ->with('success', 'Vendor activated successfully!');
    }
}
