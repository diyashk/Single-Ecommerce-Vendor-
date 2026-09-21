@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div class="space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Categories</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage your product categories.</p>
                </div>
                <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/></svg>
                    Add Category
                </a>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-success-300 bg-success-50 px-5 py-3.5 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Search --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <form method="GET" action="{{ route('admin.categories.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search categories..."
                        class="flex-1 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Search</button>
                    <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Reset</a>
                </form>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-y border-gray-100 dark:border-gray-800">
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Category</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Description</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Products</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Created</th>
                                <th class="py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse($categories as $category)
                                <tr>
                                    <td class="py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="h-11 w-11 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
                                                @if($category->image)
                                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="h-full w-full object-cover" />
                                                @else
                                                    <div class="flex h-full w-full items-center justify-center text-xs font-semibold text-gray-400">{{ strtoupper(substr($category->name, 0, 1)) }}</div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-800 text-sm dark:text-white/90">{{ $category->name }}</p>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $category->slug }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="max-w-xs py-3 text-sm text-gray-500 dark:text-gray-400">{{ Str::limit($category->description, 60) ?: '—' }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $category->products_count }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $category->created_at->format('M d, Y') }}</td>
                                    <td class="py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex items-center gap-1 rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category? Its products will also be removed.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-error-300 px-3 py-1.5 text-xs font-medium text-error-600 hover:bg-gray-50 dark:border-error-500/30 dark:text-error-500 dark:hover:bg-gray-800">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No categories found. <a href="{{ route('admin.categories.create') }}" class="text-brand-500 hover:underline">Create one</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
