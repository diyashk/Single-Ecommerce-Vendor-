<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $hideOutOfStock = settings('show_out_of_stock') !== '1';

        $categories = Category::withCount('products')->get();

        $featuredProducts = Product::active()
            ->when($hideOutOfStock, fn ($q) => $q->inStock())
            ->with('category')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(8)
            ->get();

        $deals = Product::active()
            ->when($hideOutOfStock, fn ($q) => $q->inStock())
            ->whereNotNull('discount_price')
            ->whereColumn('discount_price', '<', 'price')
            ->with('category')
            ->take(8)
            ->get();

        $bestSelling = $this->bestSellingProducts($hideOutOfStock);

        $newArrivals = Product::active()
            ->when($hideOutOfStock, fn ($q) => $q->inStock())
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        $recentlyViewed = collect();
        if (session()->has('recently_viewed')) {
            $recentlyViewed = Product::active()
                ->when($hideOutOfStock, fn ($q) => $q->inStock())
                ->whereIn('id', session('recently_viewed'))
                ->with('category')
                ->take(4)
                ->get();
        }

        return view('customer.home', compact(
            'categories',
            'featuredProducts',
            'deals',
            'bestSelling',
            'newArrivals',
            'recentlyViewed'
        ));
    }

    protected function bestSellingProducts(bool $hideOutOfStock = false)
    {
        $validStatuses = ['pending', 'confirmed', 'preparing', 'out_for_delivery', 'completed'];

        $bestSelling = Product::active()
            ->when($hideOutOfStock, fn ($q) => $q->inStock())
            ->with('category')
            ->withSum(['orderItems as total_sold' => function ($q) use ($validStatuses) {
                $q->whereHas('order', fn ($order) => $order->whereIn('status', $validStatuses));
            }], 'quantity')
            ->orderByDesc('total_sold')
            ->take(12)
            ->get()
            ->filter(fn ($p) => $p->total_sold > 0)
            ->take(8)
            ->values();

        if ($bestSelling->isEmpty()) {
            $bestSelling = Product::active()
                ->when($hideOutOfStock, fn ($q) => $q->inStock())
                ->with('category')
                ->orderByDesc('sales_count')
                ->take(8)
                ->get()
                ->filter(fn ($p) => $p->sales_count > 0)
                ->values();
        }

        return $bestSelling;
    }
}
