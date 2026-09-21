<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();

        return view('customer.categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $products = Product::active()
            ->when(settings('show_out_of_stock') !== '1', fn ($q) => $q->inStock())
            ->where('category_id', $category->id)
            ->with('category')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withCount('products')->get();

        return view('customer.categories.show', compact('category', 'products', 'categories'));
    }
}
