<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerProductController extends Controller
{
    public function index(Request $request)
    {
        $hideOutOfStock = settings('show_out_of_stock') !== '1';

        $query = Product::active()
            ->when($hideOutOfStock, fn ($q) => $q->inStock())
            ->with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $categories = (array) $request->category;
            $query->whereHas('category', function ($q) use ($categories) {
                $q->whereIn('slug', $categories);
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->rating);
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
                case 'rating':
                    $query->orderBy('rating', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->get();

        $wishlistIds = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray()
            : [];

        return view('customer.products.index', compact('products', 'categories', 'wishlistIds'));
    }

    public function show(Product $product)
    {
        $hideOutOfStock = settings('show_out_of_stock') !== '1';

        if ($hideOutOfStock && (int) $product->stock <= 0) {
            abort(404);
        }

        $product->load('category', 'brand', 'productImages', 'specifications');

        $isWishlisted = Auth::check()
            ? Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->exists()
            : false;

        $relatedProducts = Product::active()
            ->when($hideOutOfStock, fn ($q) => $q->inStock())
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $reviews = Review::approved()
            ->where('product_id', $product->id)
            ->with('user')
            ->latest()
            ->paginate(5);

        $reviewStats = Review::approved()
            ->where('product_id', $product->id)
            ->selectRaw('COUNT(*) as total, AVG(rating) as average')
            ->first();

        $ratingBreakdown = Review::approved()
            ->where('product_id', $product->id)
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->pluck('count', 'rating')
            ->toArray();

        $userReview = null;
        $hasCompletedOrder = false;

        if (Auth::check()) {
            $userReview = Review::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->first();

            $hasCompletedOrder = Order::where('user_id', Auth::id())
                ->where('status', 'completed')
                ->whereHas('items', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->exists();
        }

        $recentlyViewed = session()->get('recently_viewed', []);
        $recentlyViewed = array_filter($recentlyViewed, fn ($id) => $id != $product->id);
        array_unshift($recentlyViewed, $product->id);
        $recentlyViewed = array_slice($recentlyViewed, 0, 10);
        session()->put('recently_viewed', array_values($recentlyViewed));

        return view('customer.products.show', compact(
            'product', 'isWishlisted', 'relatedProducts',
            'reviews', 'reviewStats', 'ratingBreakdown',
            'userReview', 'hasCompletedOrder'
        ))->with('reviewsEnabled', settings('reviews_enabled') === '1');
    }
}
