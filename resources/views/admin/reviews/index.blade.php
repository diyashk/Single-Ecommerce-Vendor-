@extends('admin.layouts.app')

@section('title', 'Product Reviews')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div class="space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Product Reviews</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Review and moderate customer product reviews.</p>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-success-300 bg-success-50 px-5 py-3.5 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Filters --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <form method="GET" action="{{ route('admin.reviews.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5 lg:items-center">
                    <select name="status" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                        <option value="">All Statuses</option>
                        @foreach(['pending', 'approved', 'rejected'] as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <select name="rating" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                        <option value="">All Ratings</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>
                    <input type="text" name="product" value="{{ request('product') }}" placeholder="Search product..."
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                    <input type="text" name="customer" value="{{ request('customer') }}" placeholder="Search customer..."
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                    <div class="flex items-center gap-2">
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Filter</button>
                        <a href="{{ route('admin.reviews.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Reset</a>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-y border-gray-100 dark:border-gray-800">
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Customer</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Product</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Rating</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Review</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Date</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                                <th class="py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse($reviews as $review)
                                <tr>
                                    <td class="py-3 text-sm font-medium text-gray-800 dark:text-white/90">{{ $review->user?->name ?? '—' }}<br><span class="text-xs font-normal text-gray-500 dark:text-gray-400">{{ $review->user?->email }}</span></td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $review->product?->name ?? '—' }}</td>
                                    <td class="py-3 text-sm">
                                        <div class="flex items-center gap-0.5">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-300 dark:text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endfor
                                        </div>
                                    </td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400 max-w-xs">
                                        <span class="line-clamp-2 block">{{ $review->review }}</span>
                                    </td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $review->created_at->format('M d, Y') }}</td>
                                    <td class="py-3">
                                        @if($review->status === 'approved')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500">Approved</span>
                                        @elseif($review->status === 'pending')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500">Pending</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500">Rejected</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('admin.reviews.show', $review) }}" class="inline-flex items-center gap-1 rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">No reviews found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $reviews->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
