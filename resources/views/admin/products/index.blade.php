@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div class="space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Products</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage your products. Active products appear on the customer shop.</p>
                </div>
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/></svg>
                    Add Product
                </a>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-success-300 bg-success-50 px-5 py-3.5 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Filters --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 lg:items-center">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                    <select name="category_id" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <select name="status" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <select name="stock" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                        <option value="">All Stock</option>
                        <option value="in" {{ request('stock') === 'in' ? 'selected' : '' }}>In Stock</option>
                        <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low Stock (&le; 10)</option>
                        <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Out of Stock</option>
                    </select>
                    <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-4">
                        <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Filter</button>
                        <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Reset</a>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="overflow-x-auto">
                    <form method="POST" action="{{ route('admin.products.bulk-update') }}" id="products-bulk-form">
                        @csrf
                        <input type="hidden" name="ids" id="bulk-ids" value="">
                        <input type="hidden" name="is_active" id="bulk-status" value="1">
                    </form>
                    <form method="POST" action="{{ route('admin.products.bulk-delete') }}" id="products-bulk-delete-form">
                        @csrf
                        <input type="hidden" name="ids" id="bulk-delete-ids" value="">
                    </form>

                    <div class="mb-4 hidden items-center gap-2" id="bulk-actions">
                        <span class="text-sm text-gray-500 dark:text-gray-400"><span id="selected-count">0</span> selected</span>
                        <button type="button" onclick="runBulk('activate')" class="rounded-lg bg-success-500 px-3 py-1.5 text-xs font-medium text-white">Set Active</button>
                        <button type="button" onclick="runBulk('deactivate')" class="rounded-lg bg-gray-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-gray-700">Set Inactive</button>
                        <button type="button" onclick="runBulkDelete()" class="rounded-lg bg-error-500 px-3 py-1.5 text-xs font-medium text-white">Delete</button>
                    </div>

                    <table class="min-w-full">
                        <thead>
                            <tr class="border-y border-gray-100 dark:border-gray-800">
                                <th class="w-10 py-3 text-left">
                                    <input type="checkbox" id="select-all" class="rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                                </th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Product</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Category</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Price</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Stock</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                                <th class="py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse($products as $product)
                                <tr>
                                    <td class="py-3">
                                        <input type="checkbox" value="{{ $product->id }}" class="row-check rounded border-gray-300 text-brand-500 focus:ring-brand-500" />
                                    </td>
                                    <td class="py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="h-11 w-11 overflow-hidden rounded-md bg-gray-100 dark:bg-gray-800">
                                                @if($product->image)
                                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover" />
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-800 text-sm dark:text-white/90">{{ $product->name }}</p>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">Sales: {{ $product->sales_count }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $product->category?->name ?? '—' }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">
                                        Rs. {{ number_format($product->effective_price, 2) }}
                                        @if($product->discount_price)
                                            <span class="text-xs line-through text-gray-400">Rs. {{ number_format($product->price, 2) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $product->stock }}</span>
                                        @if($product->stock === 0)
                                            <span class="ml-1 rounded-full bg-error-50 px-2 py-0.5 text-[10px] font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">Out</span>
                                        @elseif($product->stock <= 10)
                                            <span class="ml-1 rounded-full bg-warning-50 px-2 py-0.5 text-[10px] font-medium text-warning-600 dark:bg-warning-500/15 dark:text-warning-400">Low</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        @if($product->is_active)
                                            <span class="rounded-full bg-success-50 px-2.5 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500">Active</span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-500 dark:bg-gray-800 dark:text-gray-400">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="{{ $product->is_active ? 'Hide from shop' : 'Show in shop' }}"
                                                    class="inline-flex items-center rounded-lg border border-gray-300 p-1.5 text-gray-500 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-white/5">
                                                    @if($product->is_active)
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg>
                                                    @else
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.78zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd"/><path d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.741L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.065 7 9.542 7 .847 0 1.669-.105 2.454-.303z"/></svg>
                                                    @endif
                                                </button>
                                            </form>
                                            <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center rounded-lg border border-gray-300 px-2.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.products.duplicate', $product) }}">
                                                @csrf
                                                <button type="submit" title="Duplicate" class="inline-flex items-center rounded-lg border border-gray-300 p-1.5 text-gray-500 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-white/5">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3.5A1.5 1.5 0 018.5 2h3.879a1.5 1.5 0 011.06.44l3.122 3.12A1.5 1.5 0 0117 6.622V12.5a1.5 1.5 0 01-1.5 1.5h-1v-3.379a3 3 0 00-.879-2.121L10.5 5.379A3 3 0 008.379 4.5H7v-1z"/><path d="M4.5 6A1.5 1.5 0 003 7.5v9A1.5 1.5 0 004.5 18h7a1.5 1.5 0 001.5-1.5v-5.879a1.5 1.5 0 00-.44-1.06L9.44 6.439A1.5 1.5 0 008.378 6H4.5z"/></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-lg border border-error-300 p-1.5 text-error-600 hover:bg-gray-50 dark:border-error-500/30 dark:text-error-500 dark:hover:bg-gray-800">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No products found. <a href="{{ route('admin.products.create') }}" class="text-brand-500 hover:underline">Add one</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const checkboxes = document.querySelectorAll('.row-check');
    const selectAll = document.getElementById('select-all');
    const bulkActions = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');

    function updateSelection() {
        const selected = [...checkboxes].filter(c => c.checked);
        const ids = selected.map(c => c.value);
        if (selectedCount) selectedCount.textContent = ids.length;
        if (bulkActions) bulkActions.classList.toggle('hidden', ids.length === 0);
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateSelection));
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateSelection();
        });
    }

    function runBulk(action) {
        const ids = [...checkboxes].filter(c => c.checked).map(c => c.value);
        if (!ids.length) return;
        document.getElementById('bulk-ids').value = JSON.stringify(ids);
        document.getElementById('bulk-status').value = action === 'activate' ? 1 : 0;
        if (action === 'deactivate') {
            document.getElementById('bulk-status').value = 0;
        }
        if (confirm('Apply this action to ' + ids.length + ' product(s)?')) {
            document.getElementById('products-bulk-form').submit();
        }
    }

    function runBulkDelete() {
        const ids = [...checkboxes].filter(c => c.checked).map(c => c.value);
        if (!ids.length) return;
        if (confirm('Delete ' + ids.length + ' product(s)?')) {
            document.getElementById('bulk-delete-ids').value = JSON.stringify(ids);
            document.getElementById('products-bulk-delete-form').submit();
        }
    }
</script>
@endpush
