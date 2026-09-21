@extends('admin.layouts.app')

@section('title', 'Review Details')

@section('content')
    <div class="p-4 mx-auto max-w-5xl md:p-6">
        <div class="space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Review Details</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Submitted on {{ $review->created_at->format('M d, Y H:i') }}</p>
                </div>
                <a href="{{ route('admin.reviews.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                    &larr; Back to Reviews
                </a>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-success-300 bg-success-50 px-5 py-3.5 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Update Status --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Moderation</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Current status: <span class="font-medium text-gray-800 dark:text-white/90">{{ $review->status_label }}</span></p>
                <form method="POST" action="{{ route('admin.reviews.status', $review) }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                    @csrf
                    @method('PUT')
                    <select name="status" required
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                        @foreach(['pending', 'approved', 'rejected'] as $status)
                            <option value="{{ $status }}" {{ $review->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Update Status</button>
                </form>
                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="mt-4"
                    onsubmit="return confirm('Are you sure you want to delete this review?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-error-300 px-4 py-2.5 text-sm font-medium text-error-700 hover:bg-error-50 dark:border-error-500 dark:text-error-500 dark:hover:bg-error-500/10">
                        Delete Review
                    </button>
                </form>
            </div>

            {{-- Review Content --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Review</h3>
                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Rating</span>
                        <div class="mt-1 flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-300 dark:text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="ml-2 text-sm font-medium text-gray-800 dark:text-white/90">{{ $review->rating }} / 5</span>
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Review Text</span>
                        <p class="mt-1 text-sm text-gray-800 dark:text-white/90 whitespace-pre-wrap">{{ $review->review }}</p>
                    </div>
                </div>
            </div>

            {{-- Review Details --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Details</h3>
                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Customer</span>
                        <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">{{ $review->user?->name ?? '—' }}</span>
                        <span class="block text-sm text-gray-500 dark:text-gray-400">{{ $review->user?->email ?? 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Product</span>
                        <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">{{ $review->product?->name ?? '—' }}</span>
                        @if($review->product)
                            <a href="{{ route('admin.products.edit', $review->product) }}" class="text-xs text-brand-500 hover:text-brand-600">View product</a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Purchase Information --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Purchase Information</h3>
                @if($order)
                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Order Number</span>
                            <a href="{{ route('admin.orders.show', $order) }}" class="mt-1 block text-sm text-brand-500 hover:text-brand-600">#{{ $order->order_number }}</a>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Order Date</span>
                            <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">{{ $order->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Order Total</span>
                            <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">Rs. {{ number_format($order->total, 2) }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Verified Purchase</span>
                            <span class="mt-1 inline-flex items-center gap-1 text-sm text-success-700 dark:text-success-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Verified
                            </span>
                        </div>
                    </div>
                @else
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No eligible completed order found for this review.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
