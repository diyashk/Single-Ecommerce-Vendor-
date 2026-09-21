@extends('admin.layouts.app')

@section('title', 'Edit Brand')

@section('content')
    <div class="p-4 mx-auto max-w-3xl md:p-6">
        <div class="space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Brand</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update brand details.</p>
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
                <form method="POST" action="{{ route('admin.brands.update', $brand) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5">
                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Brand Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $brand->name) }}" required
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white"
                                placeholder="e.g. Apple" />
                        </div>

                        <div class="flex items-center gap-6">
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                                Active (available for products)
                            </label>
                        </div>

                        <div class="flex items-center gap-3">
                            <button type="submit" class="rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                                Update Brand
                            </button>
                            <a href="{{ route('admin.brands.index') }}" class="rounded-lg border border-gray-300 px-6 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
