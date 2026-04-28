<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class VendorServiceReviewController extends Controller
{
    public function index()
    {
        $vendorId = Auth::id();

        $reviews = Review::with(['service', 'user'])->where('user_id', $vendorId)->get();

        return view('vendor.reviews.index', compact('reviews'));
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Review deleted successfully');
    }
}
