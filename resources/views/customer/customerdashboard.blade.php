@extends('customer.layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="py-10 lg:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Welcome --}}
        <div class="rounded-card border border-border bg-dark-100 p-6 md:p-10 mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-charcoal">Welcome back, {{ Auth::user()->name }}</h1>
                <p class="text-charcoal-light mt-1">Discover something new from our latest collection.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('customer.orders') }}" class="btn-secondary text-sm">
                    My Orders
                </a>
                <a href="{{ route('shop') }}" class="btn-primary text-sm">
                    Start Shopping
                </a>
            </div>
        </div>

        {{-- Shop by Category --}}
        @if($categories && $categories->count())
        <div class="mb-12">
            <div class="flex items-end justify-between mb-6">
                <h2 class="section-heading">Shop by Category</h2>
                <a href="{{ route('categories') }}" class="text-sm font-medium text-gold hover:text-gold-light transition-colors">
                    View All
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($categories as $category)
                <a href="{{ route('shop', ['category' => $category->slug]) }}" class="card-hover group p-5 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-dark-200 flex items-center justify-center transition-all duration-300 group-hover:bg-gold/10">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-10 h-10 object-contain">
                        @else
                            <svg class="w-8 h-8 text-charcoal-light group-hover:text-gold transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                            </svg>
                        @endif
                    </div>
                    <h3 class="font-heading font-semibold text-charcoal text-sm">{{ $category->name }}</h3>
                    @if(isset($category->products_count))
                        <span class="text-xs text-charcoal-light">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</span>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Featured Products --}}
        @if($featuredProducts && $featuredProducts->count())
        <div class="mb-12">
            <div class="flex items-end justify-between mb-6">
                <div>
                    <span class="section-subheading">Curated for You</span>
                    <h2 class="section-heading">Featured Collection</h2>
                </div>
                <a href="{{ route('shop') }}" class="text-sm font-medium text-gold hover:text-gold-light transition-colors">
                    View All &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                <div class="product-card bg-dark-100 rounded-card border border-border overflow-hidden group">
                    <div class="relative aspect-square overflow-hidden">
                        <a href="{{ route('shop.show', $product->slug) }}">
                            <img src="{{ product_image($product) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </a>
                        @if($product->discount_percent)
                        <span class="absolute top-3 left-3 badge-gold">
                            -{{ $product->discount_percent }}%
                        </span>
                        @endif
                    </div>
                    <div class="p-5 space-y-2">
                        <span class="text-[11px] font-medium text-charcoal-light uppercase tracking-wider">
                            {{ $product->category->name ?? 'Tech' }}
                        </span>
                        <h3 class="font-heading font-semibold text-charcoal text-sm leading-snug line-clamp-2 min-h-[2.5rem]">
                            <a href="{{ route('shop.show', $product->slug) }}" class="hover:text-gold transition-colors">{{ $product->name }}</a>
                        </h3>
                        <div class="flex items-baseline gap-2">
                            <span class="text-base font-bold text-charcoal font-heading">Rs. {{ number_format($product->effective_price) }}</span>
                            @if($product->discount_percent)
                            <span class="text-xs text-charcoal-light line-through">Rs. {{ number_format($product->price) }}</span>
                            @endif
                        </div>
                        <form action="{{ route('customer.cart.store') }}" method="POST" class="pt-1">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full py-2.5 px-4 text-xs font-semibold tracking-wide uppercase border border-border rounded-xl text-charcoal hover:bg-charcoal hover:text-dark hover:border-charcoal transition-all duration-300">
                                Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- New Arrivals --}}
        @if($newArrivals && $newArrivals->count())
        <div class="mb-10">
            <div class="flex items-end justify-between mb-6">
                <div>
                    <span class="section-subheading">Fresh In Stock</span>
                    <h2 class="section-heading">New Arrivals</h2>
                </div>
                <a href="{{ route('shop', ['sort' => 'newest']) }}" class="text-sm font-medium text-gold hover:text-gold-light transition-colors">
                    See All &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($newArrivals as $product)
                <a href="{{ route('shop.show', $product->slug) }}" class="card-hover group">
                    <div class="relative aspect-square overflow-hidden">
                        <img src="{{ product_image($product) }}" alt="{{ $product->name }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase bg-charcoal text-dark">New</span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-heading font-semibold text-charcoal text-sm line-clamp-1">{{ $product->name }}</h3>
                        <p class="mt-1 font-bold text-charcoal font-heading">Rs. {{ number_format($product->effective_price) }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Recent Orders (compact shortcut, not dominating) --}}
        @if($recentOrders && $recentOrders->count())
        <div class="card">
            <div class="p-5 border-b border-border flex items-center justify-between">
                <h2 class="text-lg font-bold text-charcoal">Recent Orders</h2>
                <a href="{{ route('customer.orders') }}" class="text-sm font-medium text-gold hover:text-gold-light transition-colors">View All &rarr;</a>
            </div>
            <div class="divide-y divide-border">
                @foreach($recentOrders as $order)
                <a href="{{ route('customer.orders.show', $order->id) }}" class="flex items-center justify-between gap-4 px-5 py-4 hover:bg-dark-100/60 transition-colors">
                    <div>
                        <p class="font-medium text-charcoal">#{{ $order->order_number }}</p>
                        <p class="text-xs text-charcoal-light">{{ $order->created_at->format('M d, Y') }} &middot; {{ $order->status_label }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-charcoal">Rs. {{ number_format($order->total) }}</p>
                        <p class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                            {{ match($order->status) {
                                'completed' => 'bg-green-100 text-green-700',
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'cancelled' => 'bg-red-100 text-red-700',
                                'processing' => 'bg-blue-100 text-blue-700',
                                default => 'bg-gray-100 text-gray-700',
                            } }}">{{ $order->status_label }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>
@endsection
