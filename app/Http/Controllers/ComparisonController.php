<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ComparisonController extends Controller
{
    const MAX_COMPARE = 3;

    public function index()
    {
        $state = $this->state();

        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug'])
            ->map(fn ($category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ])
            ->values();

        return view('customer.compare', [
            'slots' => $state['slots'],
            'specRows' => $state['specRows'],
            'count' => $state['count'],
            'categories' => $categories,
        ]);
    }

    public function products(Request $request)
    {
        $selected = $this->selectedIds();

        $query = Product::active()
            ->when(settings('show_out_of_stock') !== '1', fn ($q) => $q->inStock())
            ->with('category');

        if (! empty($selected)) {
            $query->whereNotIn('id', $selected);
        }

        if ($request->filled('q')) {
            $terms = preg_split('/\s+/', trim((string) $request->q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%'.$term.'%';
                    $q->where(function ($sub) use ($like) {
                        $sub->where('name', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
                    });
                }
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        $page = max(1, (int) $request->input('page', 1));
        $perPage = 10;

        $items = (clone $query)->latest()->forPage($page, $perPage)->get();
        $total = (clone $query)->count();

        $products = $items->map(fn (Product $p) => [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'image' => product_image($p),
            'price' => $p->price,
            'effective_price' => $p->effective_price,
            'category' => $p->category?->name ?? null,
            'in_stock' => $p->stock > 0,
            'stock' => $p->stock,
        ]);

        return response()->json([
            'products' => $products->values(),
            'total' => $total,
            'has_more' => ($page * $perPage) < $total,
            'next_page' => $page + 1,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'slot' => ['nullable', 'integer', 'min:1', 'max:'.self::MAX_COMPARE],
        ]);

        $product = Product::active()
            ->when(settings('show_out_of_stock') !== '1', fn ($q) => $q->inStock())
            ->find($request->product_id);

        if (! $product) {
            return $this->respond(false, 'This product is not available for comparison.');
        }

        $slots = $this->slots();

        if ($request->filled('slot')) {
            $index = (int) $request->slot - 1;

            foreach ($slots as $i => $id) {
                if ($i !== $index && (int) $id === (int) $product->id) {
                    $slots[$i] = null;
                }
            }

            $slots[$index] = (int) $product->id;
        } else {
            if (in_array((int) $product->id, array_map('intval', array_filter($slots)), true)) {
                return $this->respond(false, 'This product is already in your comparison list.');
            }

            $index = array_search(null, $slots, true);

            if ($index === false) {
                return $this->respond(false, 'You can compare up to '.self::MAX_COMPARE.' products. Please remove one first.');
            }

            $slots[$index] = (int) $product->id;
        }

        session()->put('compare_ids', $slots);

        return $this->respond(true, '"'.$product->name.'" has been added to comparison.');
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $slots = $this->slots();
        $removed = false;

        foreach ($slots as $i => $id) {
            if ((int) $id === (int) $request->product_id) {
                $slots[$i] = null;
                $removed = true;
            }
        }

        session()->put('compare_ids', $slots);

        if ($request->expectsJson()) {
            return $this->respond(true, $removed ? 'Product removed from comparison.' : 'Product was not found in comparison.');
        }

        return back()->with('status', 'Product removed from comparison.');
    }

    public function clear(Request $request)
    {
        session()->put('compare_ids', [null, null, null]);

        if ($request->expectsJson()) {
            return $this->respond(true, 'Comparison list cleared.');
        }

        return redirect()->route('compare')->with('status', 'Comparison list cleared.');
    }

    public function count()
    {
        $ids = $this->selectedIds();

        return response()->json([
            'count' => count($ids),
            'ids' => $ids,
        ]);
    }

    private function slots(): array
    {
        $raw = session()->get('compare_ids', []);

        if (! is_array($raw)) {
            $raw = [];
        }

        $slots = [null, null, null];

        foreach ($raw as $key => $value) {
            $key = (int) $key;

            if ($key < 0 || $key > 2) {
                continue;
            }

            if (is_numeric($value) && (int) $value > 0) {
                $slots[$key] = (int) $value;
            }
        }

        return $slots;
    }

    private function selectedIds(): array
    {
        return array_values(array_filter($this->slots()));
    }

    private function state(): array
    {
        $slots = $this->slots();
        $ids = array_values(array_filter($slots));

        $products = collect();

        if (! empty($ids)) {
            $products = Product::active()
                ->with(['category', 'brand', 'specifications', 'approvedReviews'])
                ->whereIn('id', $ids)
                ->get()
                ->keyBy('id');
        }

        $slotModels = [];

        foreach ($slots as $i => $id) {
            $slotModels[$i] = ($id && $products->has($id)) ? $products[$id] : null;
        }

        $cleaned = array_map(fn ($model) => $model ? (int) $model->id : null, $slotModels);

        if ($cleaned !== $slots) {
            session()->put('compare_ids', $cleaned);
        }

        return [
            'slots' => $slotModels,
            'specRows' => $this->buildSpecRows($slotModels),
            'count' => count(array_filter($slotModels)),
        ];
    }

    private function buildSpecRows(array $slotModels): array
    {
        $rows = [];

        foreach ($slotModels as $slot => $product) {
            if (! $product) {
                continue;
            }

            foreach ($product->specifications as $spec) {
                $feature = trim((string) $spec->feature);

                if ($feature === '') {
                    continue;
                }

                if (! isset($rows[$feature])) {
                    $rows[$feature] = [
                        'feature' => $feature,
                        'values' => [null, null, null],
                    ];
                }

                $rows[$feature]['values'][$slot] = $spec->value ?: null;
            }
        }

        return array_values($rows);
    }

    private function respond(bool $success, string $message)
    {
        $state = $this->state();

        return response()->json([
            'success' => $success,
            'message' => $message,
            'count' => $state['count'],
            'ids' => array_values(array_filter(array_map(fn ($model) => $model ? (int) $model->id : null, $state['slots']))),
            'slotsHtml' => view('customer.partials.compare-slots', $state)->render(),
            'tableHtml' => view('customer.partials.compare-table', $state)->render(),
        ]);
    }
}
