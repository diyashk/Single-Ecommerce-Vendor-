<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $query = Brand::withCount('products');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $brands = $query->latest()->paginate(15)->withQueryString();

        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateBrand($request);

        Brand::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::random(5),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.brands.index')
            ->with('status', 'Brand "'.$data['name'].'" created successfully.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $this->validateBrand($request, $brand->id);

        $brand->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::random(5),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.brands.index')
            ->with('status', 'Brand "'.$data['name'].'" updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()->route('admin.brands.index')
            ->with('status', 'Brand deleted successfully.');
    }

    public function toggleActive(Brand $brand)
    {
        $brand->update(['is_active' => ! $brand->is_active]);

        return back()->with(
            'status',
            'Brand "'.$brand->name.'" is now '.($brand->is_active ? 'active' : 'inactive').'.'
        );
    }

    protected function validateBrand(Request $request, ?int $ignoreId = null): array
    {
        $unique = 'unique:brands,name';
        if ($ignoreId) {
            $unique .= ','.$ignoreId;
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $unique],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
