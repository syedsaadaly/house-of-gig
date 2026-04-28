<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $serviceId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'personel' => 'required|integer|min:1|max:5',
            'atmosphere' => 'required|integer|min:1|max:5',
            'price' => 'required|integer|min:1|max:5',
            'title' => 'required|max:255',
            'comment' => 'required',
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'service_id' => $serviceId,
            'rating' => $request->rating,
            'personel' => $request->personel,
            'atmosphere' => $request->atmosphere,
            'price' => $request->price,
            'title' => $request->title,
            'comment' => $request->comment,
        ]);


        return back()->with('success', 'Review submitted successfully');
    }
}
