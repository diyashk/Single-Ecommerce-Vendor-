<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = trim((string) $request->input('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json(['products' => []]);
        }

        $products = Product::active()
            ->when(settings('show_out_of_stock') !== '1', fn ($q) => $q->inStock())
            ->where(function ($q) use ($query) {
                $terms = preg_split('/\s+/', $query, -1, PREG_SPLIT_NO_EMPTY) ?: [$query];
                foreach ($terms as $term) {
                    $like = '%'.$term.'%';
                    $q->where(function ($sub) use ($like) {
                        $sub->where('name', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
                    });
                }
            })
            ->with('category')
            ->orderBy('price', 'asc')
            ->take(8)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'effective_price' => $product->effective_price,
                    'category' => $product->category->name ?? '',
                    'slug' => $product->slug,
                ];
            });

        return response()->json(['products' => $products->values()]);
    }
}
