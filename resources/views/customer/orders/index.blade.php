@extends('customer.layouts.app')

@section('title', 'My Orders')

@section('content')
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">

        {{-- Breadcrumb --}}
        <nav class="mb-8">
            <ol class="flex items-center space-x-2 text-sm text-charcoal-light">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-gold transition-colors duration-200">Home</a>
                </li>
                <li class="text-border">/</li>
                <li class="text-charcoal font-medium">My Orders</li>
            </ol>
        </nav>

        {{-- Page Title --}}
        <div class="mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-charcoal font-serif">
                My Orders
            </h1>
        </div>

        @if($orders->count())

            {{-- Order Cards --}}
            <div class="space-y-5">
                @foreach($orders as $order)
                    <div class="card p-6 md:p-8 hover:shadow-lg transition-shadow duration-300">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            {{-- Left: Order Info --}}
                            <div class="flex-1 min-w-0 space-y-1">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <h3 class="text-lg font-bold text-charcoal font-heading">
                                        #{{ $order->order_number }}
                                    </h3>
                                    @php
                                        $statusStyles = [
                                            'pending'           => 'bg-amber-50 text-amber-700 border border-amber-200',
                                            'confirmed'         => 'bg-sky-50 text-sky-700 border border-sky-200',
                                            'preparing'         => 'bg-purple-50 text-purple-700 border border-purple-200',
                                            'out_for_delivery'  => 'bg-orange-50 text-orange-700 border border-orange-200',
                                            'completed'         => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                            'cancelled'         => 'bg-red-50 text-red-700 border border-red-200',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold tracking-wide {{ $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                                        {{ $order->status_label }}
                                    </span>
                                    @if($order->payment_status !== 'paid')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold tracking-wide uppercase
                                            {{ $order->payment_status === 'failed' || $order->payment_status === 'cancelled' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                            {{ $order->payment_status }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-charcoal-light">
                                    {{ $order->created_at->format('M d, Y') }}
                                </p>
                            </div>

                            {{-- Right: Details + Action --}}
                            <div class="flex items-center gap-6 sm:gap-8">
                                <div class="text-center">
                                    <span class="block text-2xl font-bold text-charcoal font-heading">{{ $order->items->count() }}</span>
                                    <span class="text-xs text-charcoal-light uppercase tracking-wide">{{ Str::plural('Item', $order->items->count()) }}</span>
                                </div>

                                <div class="w-px h-10 bg-border"></div>

                                <div class="text-center">
                                    <span class="block text-2xl font-bold text-gold font-heading">Rs. {{ number_format($order->total) }}</span>
                                    <span class="text-xs text-charcoal-light uppercase tracking-wide">Total</span>
                                </div>

                                <div class="w-px h-10 bg-border hidden sm:block"></div>

                                <a href="{{ route('customer.orders.show', $order) }}" class="btn-primary text-sm">
                                    <span>View Details</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </a>

                                @if(settings('order_cancellation') === '1' && in_array($order->status, ['pending', 'confirmed']))
                                    <form method="POST" action="{{ route('customer.orders.cancel', $order) }}" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-outline text-sm text-red-600 hover:text-red-700">
                                            Cancel
                                        </button>
                                    </form>
                                @endif

                                @if($order->status === 'cancelled')
                                    <form method="POST" action="{{ route('customer.orders.destroy', $order) }}" onsubmit="return confirm('Remove this cancelled order from your order history?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-outline text-sm text-red-600 hover:text-red-700">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        {{-- Ordered Products Preview --}}
                        @if($order->items->isNotEmpty())
                            @php
                                $previewItems = $order->items->take(3);
                                $hiddenItems = $order->items->count() - $previewItems->count();
                            @endphp
                            <div class="mt-5 pt-5 border-t border-border">
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach($previewItems as $item)
                                        <div class="flex items-center gap-3 min-w-0 rounded-xl bg-dark-100/60 p-2.5">
                                            @if($item->product)
                                                <img
                                                    src="{{ product_image($item->product) }}"
                                                    alt="{{ $item->product->name }}"
                                                    class="w-12 h-12 rounded-lg object-cover flex-shrink-0 shadow-sm"
                                                    loading="lazy"
                                                >
                                                <div class="min-w-0">
                                                    <p class="text-sm font-medium text-charcoal truncate">{{ $item->product->name }}</p>
                                                    <p class="text-xs text-charcoal-light">Qty: {{ $item->quantity }}</p>
                                                </div>
                                            @else
                                                <div class="w-12 h-12 rounded-lg bg-dark-200 flex items-center justify-center flex-shrink-0 text-[10px] text-charcoal-light">
                                                    N/A
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-medium text-charcoal truncate">Product #{{ $item->product_id }}</p>
                                                    <p class="text-xs text-charcoal-light">Qty: {{ $item->quantity }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                @if($hiddenItems > 0)
                                    <p class="mt-3 text-xs font-medium text-charcoal-light">
                                        +{{ $hiddenItems }} more {{ Str::plural('product', $hiddenItems) }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $orders->links() }}
            </div>

        @else

            {{-- Empty State --}}
            <div class="text-center py-20">
                <div class="w-24 h-24 mx-auto mb-6 bg-dark-100 rounded-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-charcoal-light" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>

                <h2 class="text-2xl font-bold text-charcoal mb-3 font-serif">
                    No orders yet
                </h2>
                <p class="text-charcoal-light mb-8 max-w-md mx-auto">
                    Start shopping to see your orders here.
                </p>

                <a href="{{ route('shop') }}" class="btn-primary inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Start Shopping
                </a>
            </div>

        @endif
    </div>
@endsection
