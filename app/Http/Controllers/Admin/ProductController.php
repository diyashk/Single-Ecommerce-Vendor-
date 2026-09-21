<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('stock')) {
            match ($request->stock) {
                'in' => $query->where('stock', '>', 0),
                'low' => $query->where('stock', '>', 0)->where('stock', '<=', 10),
                'out' => $query->where('stock', 0),
                default => null,
            };
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::active()->orderBy('name')->get();

        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $this->ensureImageLimit(new Product, $request);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $gallery = $this->uploadGalleryFiles($request);
        if (! $imagePath && count($gallery) > 0) {
            $imagePath = array_shift($gallery);
        }

        $product = Product::create([
            'category_id' => $data['category_id'],
            'brand_id' => $data['brand_id'] ?? null,
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::random(5),
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'discount_price' => $data['discount_price'] ?? null,
            'image' => $imagePath,
            'stock' => $data['stock'],
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $this->persistGallery($product, $gallery);
        $this->saveSpecifications($product, $request);

        return redirect()->route('admin.products.index')
            ->with('status', 'Product "'.$product->name.'" created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::active()->orderBy('name')->get();
        $product->load('productImages', 'specifications');

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);
        $this->ensureImageLimit($product, $request);

        $this->removeGalleryImages($product, $request->input('remove_image_ids', []));

        $imagePath = $product->image;
        if ($request->boolean('remove_image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = null;
        } elseif ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $gallery = $this->uploadGalleryFiles($request);
        if (! $imagePath && count($gallery) > 0) {
            $imagePath = array_shift($gallery);
        }

        $product->update([
            'category_id' => $data['category_id'],
            'brand_id' => $data['brand_id'] ?? null,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'discount_price' => $data['discount_price'] ?? null,
            'image' => $imagePath,
            'stock' => $data['stock'],
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $this->persistGallery($product, $gallery);
        $this->saveSpecifications($product, $request);

        return redirect()->route('admin.products.index')
            ->with('status', 'Product "'.$product->name.'" updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->deleteProductImage($product);

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('status', 'Product deleted successfully.');
    }

    public function toggleActive(Product $product)
    {
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with(
            'status',
            'Product "'.$product->name.'" is now '.($product->is_active ? 'active' : 'inactive').'.'
        );
    }

    public function duplicate(Product $product)
    {
        $copy = $product->replicate();
        $copy->name = $product->name.' (Copy)';
        $copy->slug = Str::slug($copy->name).'-'.Str::random(5);
        $copy->is_active = false;
        if ($product->image) {
            $copy->image = $this->copyImageFile($product->image);
        }
        $copy->save();

        foreach ($product->productImages as $image) {
            ProductImage::create([
                'product_id' => $copy->id,
                'image_path' => $this->copyImageFile($image->image_path),
                'sort_order' => $image->sort_order,
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('status', 'Product "'.$copy->name.'" duplicated successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $this->parseBulkIds($request->input('ids', []));

        $products = Product::whereIn('id', $ids)->get();

        foreach ($products as $product) {
            $this->deleteProductImage($product);
        }

        $count = Product::whereIn('id', $ids)->delete();

        return redirect()->route('admin.products.index')
            ->with('status', $count.' product(s) deleted successfully.');
    }

    public function bulkUpdate(Request $request)
    {
        $ids = $this->parseBulkIds($request->input('ids', []));

        $request->validate(['is_active' => ['required', 'boolean']]);

        if (empty($ids)) {
            return redirect()->route('admin.products.index')
                ->with('status', 'No products selected.');
        }

        $count = Product::whereIn('id', $ids)
            ->update(['is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.products.index')
            ->with('status', $count.' product(s) updated successfully.');
    }

    protected function parseBulkIds($ids): array
    {
        if (is_array($ids)) {
            return array_values(array_filter($ids));
        }

        if (is_string($ids) && $ids !== '') {
            $decoded = json_decode($ids, true);
            if (is_array($decoded)) {
                return array_values(array_filter($decoded));
            }

            return array_values(array_filter(explode(',', $ids)));
        }

        return [];
    }

    protected function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'remove_image_ids' => ['nullable', 'array'],
            'remove_image_ids.*' => ['nullable', 'integer', 'exists:product_images,id'],
            'specs' => ['nullable', 'array'],
            'specs.*.feature' => ['nullable', 'string', 'max:255'],
            'specs.*.value' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
    }

    protected function saveSpecifications(Product $product, Request $request): void
    {
        $rows = $request->input('specs', []);
        $specs = [];
        foreach ($rows as $row) {
            $feature = trim((string) ($row['feature'] ?? ''));
            $value = trim((string) ($row['value'] ?? ''));
            if ($feature === '' || $value === '') {
                continue;
            }
            $specs[] = ['feature' => $feature, 'value' => $value];
        }

        $product->specifications()->delete();
        foreach ($specs as $index => $spec) {
            $product->specifications()->create([
                'feature' => $spec['feature'],
                'value' => $spec['value'],
                'sort_order' => $index,
            ]);
        }
    }

    protected function ensureImageLimit(Product $product, Request $request): void
    {
        $keptGallery = 0;
        if ($product->exists) {
            $removeIds = array_filter(array_map('intval', (array) $request->input('remove_image_ids', [])));
            $keptGallery = $product->productImages()->whereNotIn('id', $removeIds)->count();
        }

        $cover = $request->hasFile('image') ? 1 : ($product->exists && $product->image && ! $request->boolean('remove_image') ? 1 : 0);

        $newImages = count(array_filter($request->file('images', []) ?? []));

        if ($cover + $keptGallery + $newImages > 6) {
            throw ValidationException::withMessages([
                'images' => 'A product can have a maximum of 6 images. Please remove an image before adding more.',
            ]);
        }
    }

    protected function deleteProductImage(Product $product): void
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->productImages->each(function (ProductImage $image) {
            $image->delete();
        });
    }

    protected function uploadGalleryFiles(Request $request): array
    {
        $paths = [];

        if (! $request->hasFile('images')) {
            return $paths;
        }

        foreach ($request->file('images') as $file) {
            if ($file) {
                $paths[] = $file->store('products', 'public');
            }
        }

        return $paths;
    }

    protected function persistGallery(Product $product, array $paths): void
    {
        $start = $product->productImages()->max('sort_order') ?? 0;

        foreach ($paths as $index => $path) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'sort_order' => $start + $index + 1,
            ]);
        }
    }

    protected function removeGalleryImages(Product $product, $ids): void
    {
        $ids = array_filter(array_map('intval', (array) $ids));

        if (empty($ids)) {
            return;
        }

        $product->productImages()
            ->whereIn('id', $ids)
            ->get()
            ->each(function (ProductImage $image) {
                $image->delete();
            });
    }

    protected function copyImageFile(string $path): string
    {
        $contents = Storage::disk('public')->get($path);
        $filename = 'products/'.Str::random(40).'.'.pathinfo($path, PATHINFO_EXTENSION);
        Storage::disk('public')->put($filename, $contents);

        return $filename;
    }
}
