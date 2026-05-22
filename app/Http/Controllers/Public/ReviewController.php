<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $item = MenuItem::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'title'   => 'nullable|string|max:150',
            'content' => 'required|string|min:10|max:2000',
        ]);

        // Prevent duplicate review by same user for same item
        $existing = Review::where('user_id', auth()->id())
            ->where('menu_item_id', $item->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            return back()->with('review_error', 'You have already submitted a review for this item.');
        }

        Review::create([
            'user_id'      => auth()->id(),
            'menu_item_id' => $item->id,
            'rating'       => $validated['rating'],
            'title'        => $validated['title'] ?? null,
            'content'      => $validated['content'],
            'status'       => 'pending',   // Admin must approve
        ]);

        return back()->with('review_success', 'Thank you! Your review has been submitted and is awaiting approval.');
    }
}
