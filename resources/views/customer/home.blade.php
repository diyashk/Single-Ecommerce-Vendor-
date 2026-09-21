@extends('customer.layouts.app')

@section('title', 'Tech Spot – Premium Gadgets & Digital Lifestyle')

@section('content')

    {{-- Featured Products (first) --}}
    @if($featuredProducts && $featuredProducts->count())
    <section class="py-12 md:py-16 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8 gap-4">
                <div>
                    <h2 class="section-heading">Featured Products</h2>
                    <p class="section-subheading">Handpicked premium gadgets curated for you.</p>
                </div>
                <a href="{{ route('shop') }}" class="text-sm font-medium text-gold hover:text-gold-light transition-colors inline-flex items-center gap-2 group">
                    <span>View All Products</span>
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($featuredProducts as $product)
                    @include('customer.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Compact Promotional Strip --}}
    <section class="py-8 md:py-10 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('shop', ['sort' => 'newest']) }}" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl border border-border bg-dark-100 px-6 py-5 group transition-colors hover:border-gold/60">
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase bg-gold/15 text-gold">New</span>
                    <p class="text-sm md:text-base text-charcoal font-medium">
                        Fresh arrivals just landed — discover the latest tech first.
                    </p>
                </div>
                <span class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-gold">
                    Shop New
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </span>
            </a>
        </div>
    </section>

    {{-- Today's Deals --}}
    @if($deals && $deals->count())
    <section class="py-12 md:py-16 bg-dark-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8 gap-4">
                <div>
                    <h2 class="section-heading">Today's Deals</h2>
                    <p class="section-subheading">Real discounts, straight from our catalog.</p>
                </div>
                <a href="{{ route('shop', ['sort' => 'price_low']) }}" class="text-sm font-medium text-gold hover:text-gold-light transition-colors inline-flex items-center gap-2 group">
                    <span>Shop All Deals</span>
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($deals as $product)
                    @include('customer.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Promotional Banner --}}
    <section class="py-10 md:py-14 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('shop') }}" class="block relative overflow-hidden rounded-3xl bg-gradient-to-br from-gold-600 via-gold to-gold-light p-8 md:p-12 group">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-[60px]"></div>
                <div class="absolute bottom-0 left-0 w-56 h-56 bg-black/10 rounded-full blur-[50px]"></div>
                <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div class="space-y-2">
                        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-white/80">Limited Time</span>
                        <h3 class="font-display text-2xl md:text-4xl text-white leading-tight">Upgrade Your Setup. Save More.</h3>
                        <p class="text-white/90 text-sm md:text-base">Explore the full collection and find your next favorite device.</p>
                    </div>
                    <span class="inline-flex items-center gap-2 px-6 py-3 bg-white text-[#141416] font-semibold text-sm rounded-btn transition-transform duration-300 group-hover:scale-105">
                        <span>Shop Collection</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </span>
                </div>
            </a>
        </div>
    </section>

    {{-- Most Selling Products --}}
    @if($bestSelling && $bestSelling->count())
    <section class="py-12 md:py-16 bg-dark-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8 gap-4">
                <div>
                    <h2 class="section-heading">Most Selling Products</h2>
                    <p class="section-subheading">Customer favorites that sell out fast.</p>
                </div>
                <a href="{{ route('shop') }}" class="text-sm font-medium text-gold hover:text-gold-light transition-colors inline-flex items-center gap-2 group">
                    <span>View All</span>
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($bestSelling as $product)
                    @include('customer.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Promotional Banner --}}
    <section class="py-10 md:py-14 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('categories') }}" class="block relative overflow-hidden rounded-3xl bg-gradient-to-br from-dark-300 via-dark-200 to-dark-100 border border-border p-8 md:p-12 group">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gold/10 rounded-full blur-[60px]"></div>
                <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div class="space-y-2">
                        <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-gold">Browse Collections</span>
                        <h3 class="font-display text-2xl md:text-4xl text-charcoal leading-tight">Find Your Perfect Gadget</h3>
                        <p class="text-charcoal-light text-sm md:text-base">Explore by category across smartphones, laptops, audio and more.</p>
                    </div>
                    <span class="inline-flex items-center gap-2 px-6 py-3 bg-gold text-[#141416] font-semibold text-sm rounded-btn transition-transform duration-300 group-hover:scale-105">
                        <span>Browse Categories</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </span>
                </div>
            </a>
        </div>
    </section>

    {{-- Shop by Category --}}
    @if($categories && $categories->count())
    <section class="py-12 md:py-16 bg-dark-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="section-heading">Shop by Category</h2>
                <p class="section-subheading">Browse our collection by what you love.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($categories as $category)
                <a href="{{ route('shop', ['category' => $category->slug]) }}" class="group card-hover p-6 text-center">
                    <div class="w-16 h-16 md:w-20 md:h-20 mx-auto mb-4 rounded-2xl bg-dark-100 flex items-center justify-center transition-all duration-300 group-hover:bg-gold/10 group-hover:scale-110">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-10 h-10 object-contain">
                        @else
                            <svg class="w-8 h-8 text-charcoal-light group-hover:text-gold transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                            </svg>
                        @endif
                    </div>
                    <h3 class="font-heading font-semibold text-charcoal text-sm mb-2">{{ $category->name }}</h3>
                    @if(isset($category->products_count))
                        <span class="text-xs text-charcoal-light">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</span>
                    @endif
                </a>
                @endforeach
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('categories') }}" class="btn-secondary">View All Categories</a>
            </div>
        </div>
    </section>
    @endif

    {{-- New Arrivals --}}
    @if($newArrivals && $newArrivals->count())
    <section class="py-12 md:py-16 bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-8 gap-4">
                <div>
                    <h2 class="section-heading">New Arrivals</h2>
                    <p class="section-subheading">Fresh in stock, just added to the shop.</p>
                </div>
                <a href="{{ route('shop', ['sort' => 'newest']) }}" class="text-sm font-medium text-gold hover:text-gold-light transition-colors inline-flex items-center gap-2 group">
                    <span>See All New</span>
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($newArrivals as $product)
                    @include('customer.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Recently Viewed --}}
    @if($recentlyViewed && $recentlyViewed->count())
    <section class="py-12 md:py-16 bg-dark-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="section-heading">Recently Viewed</h2>
                <p class="section-subheading">Continue where you left off.</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($recentlyViewed as $product)
                    @include('customer.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>
    @endif

@endsection
