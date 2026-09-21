<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();

        $hideOutOfStock = settings('show_out_of_stock') !== '1';

        $featuredProducts = Product::active()
            ->when($hideOutOfStock, fn ($q) => $q->inStock())
            ->with('category')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::active()
            ->when($hideOutOfStock, fn ($q) => $q->inStock())
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        $recentOrders = Auth::user()->orders()
            ->where('hidden_from_customer', false)
            ->with('items.product')
            ->latest()
            ->take(3)
            ->get();

        return view('customer.customerdashboard', compact(
            'categories',
            'featuredProducts',
            'newArrivals',
            'recentOrders',
        ));
    }
}
