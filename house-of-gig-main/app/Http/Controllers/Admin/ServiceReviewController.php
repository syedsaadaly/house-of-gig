<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ServiceReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with([
            'service',
            'service.vendor',
            'user'
        ])->latest()->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function destroy($id)
    {
        Review::findOrFail($id)->delete();

        return back()->with('success', 'Review deleted successfully');
    }
}
