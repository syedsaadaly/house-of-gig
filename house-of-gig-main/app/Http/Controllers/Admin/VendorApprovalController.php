<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\VendorApproved;
use App\Mail\VendorRejected;
use Illuminate\Support\Facades\Mail;

class VendorApprovalController extends Controller
{
    public function approveVendor($id)
    {
        $vendor = User::findOrFail($id);
        $vendor->status = 'active';
        $vendor->save();

        Mail::to($vendor->email)->send(new VendorApproved($vendor));

        return redirect()->route('admin.vendors.pending')
                         ->with('success', 'Vendor approved successfully. Email sent to vendor.');
    }

    public function rejectVendor($id)
    {
        $vendor = User::findOrFail($id);
        $vendor->status = 'rejected';
        $vendor->save();

        Mail::to($vendor->email)->send(new VendorRejected($vendor, 'Rejected by admin'));

        return redirect()->route('admin.vendors.index')
                         ->with('success', 'Vendor rejected successfully. Email sent to vendor.');
    }

    public function suspendVendor($id)
    {
        $vendor = User::findOrFail($id);
        $vendor->status = 'suspended';
        $vendor->save();

        return redirect()->route('admin.vendors.index')
                         ->with('success', 'Vendor suspended successfully.');
    }

    public function activateVendor($id)
    {
        $vendor = User::findOrFail($id);
        $vendor->status = 'active';
        $vendor->save();

        return redirect()->route('admin.vendors.index')
                         ->with('success', 'Vendor activated successfully.');
    }

    public function pendingVendors()
    {
        $vendors = User::role('vendor')->with('vendorProfile')->get();
        return view('admin.vendors.pending', compact('vendors'));
    }
}
