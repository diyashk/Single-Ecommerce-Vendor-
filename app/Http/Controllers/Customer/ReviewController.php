<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();

        if (settings('reviews_enabled') !== '1') {
            return back()->with('error', 'Reviews are currently disabled.');
        }

        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'rating' => 'required|integer|between:1,5',
            'review' => 'required|string|max:1000',
        ]);

        $product = Product::findOrFail($data['product_id']);

        $existingReview = Review::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        $hasCompletedOrder = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        if (! $hasCompletedOrder) {
            return back()->with('error', 'You can only review products you have purchased and received.');
        }

        $needsApproval = settings('review_approval') === '1';

        Review::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'rating' => $data['rating'],
            'review' => $data['review'],
            'status' => $needsApproval ? 'pending' : 'approved',
        ]);

        return back()->with('success', $needsApproval
            ? 'Your review has been submitted and is pending approval.'
            : 'Thank you! Your review has been published.');
    }

    public function update(Request $request, Review $review)
    {
        $user = Auth::user();

        if ($review->user_id !== $user->id) {
            abort(403);
        }

        if (settings('reviews_enabled') !== '1') {
            return back()->with('error', 'Reviews are currently disabled.');
        }

        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'review' => 'required|string|max:1000',
        ]);

        $needsApproval = settings('review_approval') === '1';

        $review->update([
            'rating' => $data['rating'],
            'review' => $data['review'],
            'status' => $needsApproval ? 'pending' : 'approved',
        ]);

        return back()->with('success', $needsApproval
            ? 'Your review has been updated and is pending approval.'
            : 'Your review has been updated and published.');
    }

    public function destroy(Review $review)
    {
        $user = Auth::user();

        if ($review->user_id !== $user->id) {
            abort(403);
        }

        $review->delete();

        return back()->with('success', 'Your review has been deleted.');
    }
}
