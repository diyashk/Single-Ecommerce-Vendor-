@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="p-4 mx-auto max-w-4xl md:p-6">
        <div class="space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Product</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update the product information.</p>
            </div>

            @if ($errors->any())
                <div class="rounded-2xl border border-error-200 bg-error-50 px-5 py-3.5 dark:border-error-500/20 dark:bg-error-500/10">
                    <ul class="list-inside list-disc text-sm text-error-700 dark:text-error-400">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Product Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                        </div>

                        <div>
                            <label for="category_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Category</label>
                            <select name="category_id" id="category_id" required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="brand_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Brand <span class="text-gray-400">(optional)</span></label>
                            <select name="brand_id" id="brand_id"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                                <option value="">Select brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="price" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Price (Rs.)</label>
                            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                        </div>

                        <div>
                            <label for="discount_price" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Discount Price (Rs.) <span class="text-gray-400">(optional)</span></label>
                            <input type="number" name="discount_price" id="discount_price" value="{{ old('discount_price', $product->discount_price) }}" step="0.01" min="0"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                        </div>

                        <div>
                            <label for="stock" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Stock / Quantity</label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                        </div>

                        <div>
                            <label for="image" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Main Image (Cover) <span class="text-gray-400">(optional)</span></label>
                            <div class="mb-2 h-28 w-28 overflow-hidden rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
                                @if($product->image)
                                    <img id="image-preview" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover" />
                                @else
                                    <img id="image-preview" src="" alt="Preview" class="hidden h-full w-full object-cover" />
                                @endif
                            </div>
                            <input type="file" name="image" id="image" accept="image/*"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                            @if($product->image)
                                <label class="mt-2 inline-flex items-center gap-2 text-sm text-error-600 dark:text-error-400">
                                    <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300 text-error-500 focus:ring-error-500">
                                    Remove current image
                                </label>
                            @endif
                        </div>

                        @if($product->productImages->isNotEmpty())
                        <div class="md:col-span-2">
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Existing Additional Images <span class="text-gray-400">(check to remove)</span></label>
                            <div class="grid grid-cols-3 gap-3 sm:grid-cols-5">
                                @foreach($product->productImages as $image)
                                    <div class="relative aspect-square overflow-hidden rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
                                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }} image" class="h-full w-full object-cover" />
                                        <label class="absolute inset-x-0 bottom-0 flex items-center justify-center gap-1 bg-black/60 px-1 py-1 text-[11px] text-white">
                                            <input type="checkbox" name="remove_image_ids[]" value="{{ $image->id }}" class="rounded border-gray-300 text-error-500 focus:ring-error-500">
                                            Remove
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="md:col-span-2">
                            <label for="gallery-input" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Add More Images <span class="text-gray-400">(optional)</span></label>
                            <input type="file" name="images[]" id="gallery-input" accept="image/*" multiple
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                            <div id="gallery-previews" class="mt-3 flex flex-wrap gap-2"></div>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Up to 6 product images in total (new images + images kept below).</p>
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Description <span class="text-gray-400">(optional)</span></label>
                            <textarea name="description" id="description" rows="4"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="flex items-center gap-6 md:col-span-2">
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                                Active (visible to customers)
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                                Featured
                            </label>
                        </div>

                        <div class="md:col-span-2" x-data="{
                            specs: @js(old('specs')
                                ? collect(old('specs'))->map(fn($s) => ['feature' => $s['feature'] ?? '', 'value' => $s['value'] ?? ''])->values()->all()
                                : ($product->specifications->isNotEmpty()
                                    ? $product->specifications->map(fn($s) => ['feature' => $s->feature, 'value' => $s->value])->values()->all()
                                    : [['feature' => '', 'value' => '']])),
                            addSpec() { this.specs.push({ feature: '', value: '' }); },
                            removeSpec(index) { this.specs.splice(index, 1); if (this.specs.length === 0) this.specs.push({ feature: '', value: '' }); }
                        }">
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-5 mt-1">
                                <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Product Specifications <span class="text-gray-400">(optional)</span></h3>
                                <template x-for="(spec, index) in specs" :key="index">
                                    <div class="flex items-center gap-3 mb-3">
                                        <input type="text" :name="'specs[' + index + '][feature]'" x-model="spec.feature" placeholder="Feature (e.g. Display)"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        <input type="text" :name="'specs[' + index + '][value]'" x-model="spec.value" placeholder="Value (e.g. 6.7-inch OLED)"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                        <button type="button" @click="removeSpec(index)" class="inline-flex items-center rounded-lg border border-error-300 p-2.5 text-error-600 hover:bg-gray-50 dark:border-error-500/30 dark:text-error-500 dark:hover:bg-gray-800" title="Remove">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                        </button>
                                    </div>
                                </template>
                                <button type="button" @click="addSpec()" class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/></svg>
                                    Add Specification
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 md:col-span-2">
                            <button type="submit" class="rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                                Update Product
                            </button>
                            <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const input = document.getElementById('image');
    const preview = document.getElementById('image-preview');
    const removeCb = document.querySelector('input[name="remove_image"]');

    input.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            if (removeCb) removeCb.checked = false;
        }
    });

    if (removeCb) {
        removeCb.addEventListener('change', function () {
            if (this.checked) {
                preview.classList.add('hidden');
                input.value = '';
            } else if (preview.dataset.original) {
                preview.classList.remove('hidden');
            }
        });
        if (preview.src) preview.dataset.original = preview.src;
    }

    const galleryInput = document.getElementById('gallery-input');
    const galleryPreviews = document.getElementById('gallery-previews');
    let galleryFiles = [];

    function renderGallery() {
        galleryPreviews.innerHTML = '';
        galleryFiles.forEach((file, i) => {
            const wrap = document.createElement('div');
            wrap.className = 'relative h-16 w-16 overflow-hidden rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = 'New image ' + (i + 1);
            img.className = 'h-full w-full object-cover';
            wrap.appendChild(img);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.title = 'Remove image';
            btn.innerHTML = '<svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>';
            btn.className = 'absolute top-0.5 right-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-black/60 text-white hover:bg-black/80';
            btn.addEventListener('click', function () {
                galleryFiles.splice(i, 1);
                rebuildGalleryInput();
                renderGallery();
            });
            wrap.appendChild(btn);

            galleryPreviews.appendChild(wrap);
        });
    }

    function rebuildGalleryInput() {
        const dt = new DataTransfer();
        galleryFiles.forEach(file => dt.items.add(file));
        galleryInput.files = dt.files;
    }

    galleryInput.addEventListener('change', function () {
        Array.from(this.files).forEach(file => galleryFiles.push(file));
        rebuildGalleryInput();
        renderGallery();
    });
</script>
@endpush
