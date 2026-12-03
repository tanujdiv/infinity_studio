<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'service_type' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Review::create([
            'client_name' => $validated['client_name'],
            'service_type' => $validated['service_type'] ?? 'Wedding Photography',
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_approved' => $request->boolean('is_approved', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Client review added.');
    }

    public function update(Request $request, Review $review)
    {
        $review->update([
            'is_approved' => $request->boolean('is_approved'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Review status updated.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}