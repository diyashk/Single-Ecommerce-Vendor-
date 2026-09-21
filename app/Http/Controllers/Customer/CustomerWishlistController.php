<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerWishlistController extends Controller
{
    public function index()
    {
        if (settings('wishlist_enabled') !== '1') {
            return back()->with('error', 'The wishlist feature is currently disabled.');
        }

        $wishlistItems = Wishlist::where('user_id', Auth::id())
            ->with('product.category')
            ->latest()
            ->get();

        $wishlistIds = $wishlistItems->pluck('product_id')->toArray();

        return view('customer.wishlist.index', compact('wishlistItems', 'wishlistIds'));
    }

    public function toggle(Request $request)
    {
        if (settings('wishlist_enabled') !== '1') {
            return back()->with('error', 'The wishlist feature is currently disabled.');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $existing = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'Removed from wishlist.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
        ]);

        return back()->with('success', 'Added to wishlist.');
    }

    public function destroy(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== Auth::id()) {
            abort(403);
        }

        $wishlist->delete();

        return back()->with('success', 'Removed from wishlist.');
    }
}
