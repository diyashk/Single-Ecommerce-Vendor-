@extends('admin.layouts.app')

@section('title', 'Add Category')

@section('content')
    <div class="p-4 mx-auto max-w-3xl md:p-6">
        <div class="space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Add Category</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create a new product category.</p>
            </div>

            @if ($errors->any())
                <div class="rounded-2xl border border-error-300 bg-error-50 px-5 py-3.5 dark:border-error-500 dark:bg-error-500/15">
                    <ul class="list-inside list-disc text-sm text-error-700 dark:text-error-400">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="space-y-5">
                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Category Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white"
                                placeholder="e.g. Laptops" />
                        </div>

                        <div>
                            <label for="image" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Category Image <span class="text-gray-400">(optional)</span></label>
                            <div class="mb-2 hidden h-28 w-28 overflow-hidden rounded-lg border border-gray-200 bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
                                <img id="image-preview" src="" alt="Preview" class="hidden h-full w-full object-cover" />
                            </div>
                            <input type="file" name="image" id="image" accept="image/*"
                                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                        </div>

                        <div>
                            <label for="description" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Description <span class="text-gray-400">(optional)</span></label>
                            <textarea name="description" id="description" rows="4"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white"
                                placeholder="Describe this category">{{ old('description') }}</textarea>
                        </div>

                        <div class="flex items-center gap-3">
                            <button type="submit" class="rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                                Save Category
                            </button>
                            <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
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
    const prevWrap = input.closest('div').querySelector('div');
    const preview = document.getElementById('image-preview');
    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) { preview.classList.add('hidden'); prevWrap.classList.add('hidden'); return; }
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        prevWrap.classList.remove('hidden');
    });
</script>
@endpush
