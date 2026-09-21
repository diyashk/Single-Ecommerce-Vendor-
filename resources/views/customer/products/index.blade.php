@extends('customer.layouts.app')

@section('title', 'Shop')

@section('content')
<section class="py-10 lg:py-14" x-data="{ filterOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Mobile Filter Overlay --}}
        <div x-show="filterOpen" x-cloak
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 bg-charcoal/40 backdrop-blur-sm lg:hidden" @click="filterOpen = false">
        </div>

        {{-- Mobile Filter Drawer --}}
        <div x-show="filterOpen" x-cloak
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
             class="fixed inset-y-0 left-0 z-50 w-[320px] max-w-[85vw] bg-dark-100 shadow-elevated overflow-y-auto p-6 lg:hidden">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-heading text-lg font-bold text-charcoal">Filters</h2>
                <button @click="filterOpen = false" class="btn-icon">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @include('customer.products._filters')
        </div>

        <div class="flex gap-8 lg:gap-10">

            {{-- Sidebar Filters (Desktop) --}}
            <aside class="hidden lg:block w-64 flex-shrink-0">
                <div class="sticky top-24">
                    <div class="bg-dark-100 rounded-card border border-border/40 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="font-heading text-base font-bold text-charcoal tracking-wide">Filters</h2>
                            <a href="{{ route('shop') }}" class="text-xs font-medium text-gold hover:text-gold/80 transition-colors">Clear All</a>
                        </div>
                        @include('customer.products._filters')
                    </div>
                </div>
            </aside>

            {{-- Main Content --}}
            <div class="flex-1 min-w-0">

                {{-- Top Bar --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                    <div>
                        @if(request('search'))
                            <h1 class="font-heading text-2xl lg:text-3xl font-bold text-charcoal">Search results for "{{ request('search') }}"</h1>
                            <p class="mt-1 text-sm text-charcoal-light">{{ $products->total() }} products found</p>
                        @else
                            <h1 class="font-heading text-2xl lg:text-3xl font-bold text-charcoal">All Products</h1>
                            <p class="mt-1 text-sm text-charcoal-light">{{ $products->total() }} products</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        {{-- Mobile Filter Toggle --}}
                        <button @click="filterOpen = true" class="lg:hidden btn-secondary text-sm px-4 py-2.5 gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/>
                            </svg>
                            Filters
                        </button>
                        {{-- Sort Dropdown --}}
                        <div class="relative">
                            <select onchange="window.location.href=this.value"
                                class="input-field appearance-none pr-10 text-sm py-2.5 min-w-[180px] cursor-pointer">
                                <option value="{{ route('shop', array_merge(request()->except('sort'), ['sort' => 'featured'])) }}" {{ request('sort', 'featured') == 'featured' ? 'selected' : '' }}>Featured</option>
                                <option value="{{ route('shop', array_merge(request()->except('sort'), ['sort' => 'newest'])) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                                <option value="{{ route('shop', array_merge(request()->except('sort'), ['sort' => 'price_low'])) }}" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="{{ route('shop', array_merge(request()->except('sort'), ['sort' => 'price_high'])) }}" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                <option value="{{ route('shop', array_merge(request()->except('sort'), ['sort' => 'rating'])) }}" {{ request('sort') == 'rating' ? 'selected' : '' }}>Best Rated</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                <svg class="w-4 h-4 text-charcoal-light" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Active Filter Tags --}}
                @php
                    $hasFilters = request()->hasAny(['category', 'min_price', 'max_price', 'rating', 'brand', 'in_stock']);
                @endphp
                @if($hasFilters)
                <div class="flex flex-wrap items-center gap-2 mb-6">
                    <span class="text-xs font-medium text-charcoal-light uppercase tracking-wider">Active:</span>
                    @if(request('category'))
                    <a href="{{ route('shop', request()->except('category')) }}" class="inline-flex items-center gap-1.5 px-3 py-1 bg-gold/10 text-gold text-xs font-medium rounded-full border border-gold/20 hover:bg-gold/20 transition-colors">
                        {{ \App\Models\Category::where('slug', request('category'))->first()->name ?? request('category') }}
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                    @endif
                    @if(request('min_price') || request('max_price'))
                    <a href="{{ route('shop', request()->except(['min_price', 'max_price'])) }}" class="inline-flex items-center gap-1.5 px-3 py-1 bg-gold/10 text-gold text-xs font-medium rounded-full border border-gold/20 hover:bg-gold/20 transition-colors">
                        Rs. {{ request('min_price', '0') }} — Rs. {{ request('max_price', '∞') }}
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                    @endif
                    @if(request('rating'))
                    <a href="{{ route('shop', request()->except('rating')) }}" class="inline-flex items-center gap-1.5 px-3 py-1 bg-gold/10 text-gold text-xs font-medium rounded-full border border-gold/20 hover:bg-gold/20 transition-colors">
                        {{ request('rating') }}+ Stars
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                    @endif
                    @if(request('brand'))
                    @foreach((array) request('brand') as $b)
                    <a href="{{ route('shop', array_merge(request()->except('brand'), array_diff((array) request('brand'), [$b]))) }}" class="inline-flex items-center gap-1.5 px-3 py-1 bg-gold/10 text-gold text-xs font-medium rounded-full border border-gold/20 hover:bg-gold/20 transition-colors">
                        {{ $b }}
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                    @endforeach
                    @endif
                    @if(request('in_stock'))
                    <a href="{{ route('shop', request()->except('in_stock')) }}" class="inline-flex items-center gap-1.5 px-3 py-1 bg-gold/10 text-gold text-xs font-medium rounded-full border border-gold/20 hover:bg-gold/20 transition-colors">
                        In Stock Only
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                    @endif
                </div>
                @endif

                {{-- Product Grid --}}
                @if($products->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
                    @foreach($products as $product)
                    <div class="product-card group">
                        <div class="product-image relative overflow-hidden rounded-t-card bg-dark-200/30">
                            <a href="{{ route('shop.show', $product) }}" class="block aspect-square overflow-hidden">
                                <img src="{{ product_image($product) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 ease-out">
                            </a>

                            {{-- Category Badge --}}
                            @if($product->category)
                            <span class="absolute top-3 left-3 badge-gold text-[10px] uppercase tracking-wider px-2.5 py-1">
                                {{ $product->category->name }}
                            </span>
                            @endif

                            {{-- Discount Badge --}}
                            @if($product->discount_percent)
                            <span class="absolute top-3 right-3 bg-red-500 text-white text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full shadow-sm">
                                -{{ $product->discount_percent }}%
                            </span>
                            @endif

                            {{-- Wishlist Button --}}
                            <form action="{{ route('customer.wishlist.toggle') }}" method="POST" class="absolute {{ $product->discount_percent ? 'top-12' : 'top-3' }} right-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit"
                                    class="w-9 h-9 rounded-full bg-dark-100/90 backdrop-blur-sm flex items-center justify-center shadow-sm border border-border/30 transition-all duration-200 hover:scale-110 {{ in_array($product->id, $wishlistIds ?? []) ? 'text-red-500 border-red-200 bg-red-50/90' : 'text-charcoal-light hover:text-red-500 hover:border-red-200' }}">
                                    <svg class="w-4 h-4" fill="{{ in_array($product->id, $wishlistIds ?? []) ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                                    </svg>
                                </button>
                            </form>

                            {{-- Quick Add on Hover --}}
                            <div class="absolute bottom-0 left-0 right-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out">
                                <form action="{{ route('customer.cart.store') }}" method="POST" class="w-full">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                        class="w-full btn-primary text-xs py-2.5 shadow-lg backdrop-blur-sm">
                                        <svg class="w-4 h-4 mr-1.5 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                                        </svg>
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="product-actions p-5">
                            {{-- Product Name --}}
                            <a href="{{ route('shop.show', $product) }}" class="block">
                                <h3 class="font-heading font-semibold text-charcoal text-sm leading-snug line-clamp-2 group-hover:text-gold transition-colors duration-200">
                                    {{ $product->name }}
                                </h3>
                            </a>

                            {{-- Star Rating --}}
                            <div class="flex items-center gap-1 mt-2.5">
                                @php
                                    $displayRating = $product->rating;
                                @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= round($displayRating))
                                    <svg class="w-3.5 h-3.5 text-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    @else
                                    <svg class="w-3.5 h-3.5 text-border" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    @endif
                                @endfor
                                <span class="text-[11px] text-charcoal-light ml-0.5">({{ number_format($displayRating, 1) }})</span>
                            </div>

                            {{-- Price --}}
                            <div class="flex items-baseline gap-2 mt-3">
                                <span class="font-heading text-lg font-bold text-charcoal">Rs. {{ number_format($product->effective_price) }}</span>
                                @if($product->discount_percent)
                                <span class="text-sm text-charcoal-light/60 line-through">Rs. {{ number_format($product->price) }}</span>
                                @endif
                            </div>

                            {{-- Stock Status --}}
                            <div class="mt-3">
                                @if($product->stock > 0)
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    In Stock
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-red-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                    Out of Stock
                                </span>
                                @endif
                            </div>

                            {{-- Add to Cart (Mobile Fallback) --}}
                            @if($product->stock > 0)
                            <form action="{{ route('customer.cart.store') }}" method="POST" class="mt-4 sm:hidden">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full btn-primary text-xs py-2.5">
                                    Add to Cart
                                </button>
                            </form>
                            @else
                            <button disabled class="mt-4 sm:hidden w-full btn-ghost text-xs py-2.5 opacity-50 cursor-not-allowed">
                                Out of Stock
                            </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-12">
                    {{ $products->withQueryString()->links() }}
                </div>
                @else
                {{-- Empty State --}}
                <div class="bg-dark-100 rounded-card border border-border/40 px-6 py-20 text-center shadow-sm">
                    <div class="w-16 h-16 rounded-full bg-dark-200/50 flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-charcoal-light" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-charcoal">No products found</h3>
                    <p class="mt-2 text-sm text-charcoal-light max-w-sm mx-auto">
                        We couldn't find any products matching your current filters. Try adjusting your search criteria.
                    </p>
                    <a href="{{ route('shop') }}" class="mt-6 inline-flex items-center btn-primary text-sm px-6 py-2.5">
                        Clear All Filters
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
