<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Service;
use App\Models\Package;
use App\Models\VendorProfile;

class VendorController extends Controller
{
    public function show($id)
    {
        $vendor = VendorProfile::with(['services', 'packages', 'reviews'])->findOrFail($id);

        return view('front.vendor.show', compact('vendor'));
    }
}
