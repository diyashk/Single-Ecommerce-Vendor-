@extends('customer.layouts.app')

@section('title', $product->name)

@section('content')
<div class="bg-dark min-h-screen">

    {{-- Breadcrumbs --}}
    <div class="bg-dark-100 border-b border-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm font-sans text-charcoal-light">
                <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
                <span class="text-border">/</span>
                <a href="{{ route('shop') }}" class="hover:text-gold transition-colors">Products</a>
                <span class="text-border">/</span>
                <a href="{{ route('shop', ['category' => $product->category->slug]) }}" class="hover:text-gold transition-colors">{{ $product->category->name }}</a>
                <span class="text-border">/</span>
                <span class="text-charcoal font-medium">{{ $product->name }}</span>
            </nav>
        </div>
    </div>

    {{-- Product Main Section --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10 lg:gap-14">

            {{-- LEFT: Product Images --}}
            @php
                $galleryImages = [
                    ['src' => product_image($product), 'alt' => $product->name . ' — Image 1'],
                ];
                foreach ($product->productImages as $i => $image) {
                    $galleryImages[] = ['src' => asset('storage/' . $image->image_path), 'alt' => $product->name . ' — Image ' . ($i + 2)];
                }
            @endphp
            <div class="lg:col-span-3 space-y-5" x-data="productGallery(@js($galleryImages))">
                {{-- Main Image --}}
                <div class="bg-dark-100 rounded-2xl overflow-hidden shadow-sm border border-border/50 group">
                    <button type="button" @click="open()" class="w-full cursor-zoom-in" aria-label="Zoom image">
                        <div class="aspect-square bg-dark-100/30 flex items-center justify-center p-8">
                            <img
                                :src="current.src"
                                :alt="current.alt"
                                :class="fading ? 'opacity-0 scale-[0.98]' : 'opacity-100 scale-100'"
                                class="w-full h-full object-contain rounded-xl transition-all duration-200 group-hover:scale-[1.02]"
                                loading="lazy"
                            >
                        </div>
                    </button>
                </div>

                {{-- Thumbnails --}}
                <div class="grid grid-cols-5 gap-3" x-show="images.length > 1" x-cloak>
                    <template x-for="(img, i) in images" :key="i">
                        <button
                            type="button"
                            @click="select(i)"
                            class="aspect-square bg-dark-100 rounded-xl border-2 overflow-hidden transition-all duration-300 p-2"
                            :class="i === active ? 'border-gold' : 'border-border/50 hover:border-gold/50'"
                        >
                            <img
                                :src="img.src"
                                :alt="img.alt"
                                class="w-full h-full object-contain rounded-lg"
                                loading="lazy"
                            >
                        </button>
                    </template>
                </div>

                {{-- Zoom Viewer --}}
                <div x-show="zoomOpen" x-cloak
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @keydown.esc.window="close()"
                    @keydown.arrow-right.window.prevent="next()"
                    @keydown.arrow-left.window.prevent="prev()"
                    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4 backdrop-blur-sm">
                    <div class="relative w-full max-w-5xl"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95">
                        <div class="aspect-square sm:aspect-[4/3] w-full overflow-hidden rounded-2xl border border-border/50 bg-dark-100 flex items-center justify-center p-6">
                            <img
                                :src="current.src"
                                :alt="current.alt"
                                :class="fading ? 'opacity-0 scale-[0.98]' : 'opacity-100 scale-100'"
                                class="h-full w-full object-contain transition-all duration-200"
                            >
                        </div>
                    </div>

                    <button type="button" @click="close()" class="absolute top-5 right-5 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition-colors" aria-label="Close viewer">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>

                    <button type="button" @click.prevent="prev()" x-show="images.length > 1" class="absolute left-4 md:left-6 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition-colors" aria-label="Previous image">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <button type="button" @click.prevent="next()" x-show="images.length > 1" class="absolute right-4 md:right-6 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition-colors" aria-label="Next image">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <div class="absolute bottom-6 inset-x-0 flex flex-col items-center gap-3">
                        <p class="text-sm font-sans text-white/80" x-text="(active + 1) + ' / ' + images.length"></p>
                        <div class="flex items-center gap-2" x-show="images.length > 1" x-cloak>
                            <template x-for="(img, i) in images" :key="'v' + i">
                                <button type="button" @click="select(i)"
                                    class="h-14 w-14 overflow-hidden rounded-lg border-2 bg-dark-100 p-1 transition-all duration-200"
                                    :class="i === active ? 'border-gold' : 'border-transparent opacity-60 hover:opacity-100'">
                                    <img :src="img.src" :alt="img.alt" class="h-full w-full object-contain">
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Product Details --}}
            <div class="lg:col-span-2 space-y-7">
                {{-- Brand & Category --}}
                <div class="flex items-center gap-2 flex-wrap">
                    @if($product->brand)
                        <span class="text-sm font-sans font-semibold uppercase tracking-widest text-gold">{{ $product->brand->name }}</span>
                        <span class="text-charcoal-light">·</span>
                    @endif
                    <span class="text-sm font-sans font-semibold uppercase tracking-widest text-gold">{{ $product->category->name }}</span>
                </div>

                {{-- Product Name --}}
                <h1 class="font-heading text-3xl lg:text-4xl font-bold text-charcoal leading-tight">{{ $product->name }}</h1>

                {{-- Rating --}}
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1">
                        @php
                            $avgRating = $product->rating;
                        @endphp
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($avgRating))
                                <svg class="w-5 h-5 text-gold" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @elseif($i - 0.5 <= $avgRating)
                                <svg class="w-5 h-5 text-gold" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-border" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endif
                        @endfor
                    </div>
                    <span class="text-sm font-sans text-charcoal-light">{{ $avgRating > 0 ? number_format($avgRating, 1) : '0.0' }}</span>
                    <span class="text-sm font-sans text-charcoal-light">({{ $product->review_count }} {{ Str::plural('review', $product->review_count) }})</span>
                </div>

                {{-- Price --}}
                <div class="flex items-end gap-4 flex-wrap">
                    <span class="font-heading text-4xl font-bold text-charcoal">Rs. {{ number_format($product->effective_price) }}</span>
                    @if($product->price && $product->price > $product->effective_price)
                        <span class="text-lg font-sans text-charcoal-light line-through">Rs. {{ number_format($product->price) }}</span>
                        @php
                            $discount = round((($product->price - $product->effective_price) / $product->price) * 100);
                        @endphp
                        <span class="badge-gold text-xs font-semibold px-3 py-1">Save {{ $discount }}%</span>
                    @endif
                </div>

                <div class="divider"></div>

                {{-- Short Description --}}
                <p class="text-charcoal-light font-sans leading-relaxed text-base">
                    {{ Str::limit(strip_tags($product->description), 200) }}
                </p>

                {{-- Stock Status --}}
                <div class="flex items-center gap-2">
                    @if($product->stock > 0)
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block animate-pulse"></span>
                        <span class="text-sm font-sans font-semibold text-emerald-600">In Stock</span>
                        <span class="text-sm font-sans text-charcoal-light">({{ $product->stock }} units available)</span>
                    @else
                        <span class="w-2.5 h-2.5 rounded-full bg-red-400 inline-block"></span>
                        <span class="text-sm font-sans font-semibold text-red-500">Out of Stock</span>
                    @endif
                </div>

                {{-- Quantity Selector --}}
                <div class="flex items-center gap-4">
                    <label class="text-sm font-sans font-semibold text-charcoal uppercase tracking-wide">Quantity</label>
                    <div class="flex items-center border border-border rounded-xl overflow-hidden bg-dark-100" x-data="{ qty: 1 }">
                        <button
                            type="button"
                            @click="qty = Math.max(1, qty - 1)"
                            class="w-11 h-11 flex items-center justify-center text-charcoal-light hover:bg-dark-200/60 hover:text-charcoal transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                        </button>
                        <span
                            class="w-14 h-11 flex items-center justify-center font-sans font-semibold text-charcoal border-x border-border select-none"
                            x-text="qty"
                        >1</span>
                        <button
                            type="button"
                            @click="qty = Math.min({{ $product->stock }}, qty + 1)"
                            class="w-11 h-11 flex items-center justify-center text-charcoal-light hover:bg-dark-200/60 hover:text-charcoal transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="space-y-3 pt-2">
                    {{-- Add to Cart --}}
                    @if(settings('cart_enabled') === '1')
                    <form action="{{ route('customer.cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button
                            type="submit"
                            class="btn-primary w-full py-4 text-base font-sans font-semibold tracking-wide"
                            @click="$el.closest('form').querySelector('input[name=quantity]').value = qty"
                        >
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                Add to Cart
                            </span>
                        </button>
                    </form>
                    @else
                    <a href="{{ route('customer.orders') }}" class="btn-primary w-full py-4 text-base font-sans font-semibold tracking-wide flex items-center justify-center">
                        Order Tracker
                    </a>
                    @endif

                    <div class="grid grid-cols-2 gap-3">
                        {{-- Buy Now --}}
                        <button class="btn-secondary py-3.5 text-sm font-sans font-semibold">
                            Buy Now
                        </button>

                        {{-- Add to Wishlist --}}
                        @if(settings('wishlist_enabled') === '1')
                        <form action="{{ route('customer.wishlist.toggle') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button
                                type="submit"
                                class="btn-outline-gold w-full py-3.5 text-sm font-sans font-semibold flex items-center justify-center gap-2"
                            >
                                @if($isWishlisted)
                                    <svg class="w-4 h-4 text-red-500 fill-red-500" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                                    Wishlisted
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    Add to Wishlist
                                @endif
                            </button>
                        </form>
                        @endif
                    </div>

                    {{-- Add to Compare --}}
                    <div class="mt-3" x-data="compareButton()">
                        <button type="button" @click="addToCompare({{ $product->id }})" :disabled="adding"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-border px-5 py-3.5 text-sm font-sans font-semibold text-charcoal hover:bg-dark-200/60 transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <span x-text="adding ? 'Adding...' : 'Compare'"></span>
                        </button>
                    </div>
                </div>

                {{-- Trust Badges --}}
                <div class="grid grid-cols-2 gap-4 pt-4">
                    <div class="flex items-center gap-3 bg-dark-200/50 rounded-xl px-4 py-3 border border-border/30">
                        <div class="w-10 h-10 rounded-full bg-gold/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-sans font-bold text-charcoal">Genuine Product</p>
                            <p class="text-[11px] font-sans text-charcoal-light">100% authentic</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-dark-200/50 rounded-xl px-4 py-3 border border-border/30">
                        <div class="w-10 h-10 rounded-full bg-gold/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-sans font-bold text-charcoal">Secure Payment</p>
                            <p class="text-[11px] font-sans text-charcoal-light">SSL encrypted</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-dark-200/50 rounded-xl px-4 py-3 border border-border/30">
                        <div class="w-10 h-10 rounded-full bg-gold/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-sans font-bold text-charcoal">Fast Delivery</p>
                            <p class="text-[11px] font-sans text-charcoal-light">2-5 business days</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-dark-200/50 rounded-xl px-4 py-3 border border-border/30">
                        <div class="w-10 h-10 rounded-full bg-gold/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-sans font-bold text-charcoal">Easy Returns</p>
                            <p class="text-[11px] font-sans text-charcoal-light">30-day policy</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Product Information Tabs --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16" x-data="{ activeTab: 'description' }">
        {{-- Tab Headers --}}
        <div class="border-b border-border mb-8">
            <div class="flex gap-0">
                <button
                    @click="activeTab = 'description'"
                    :class="activeTab === 'description' ? 'border-b-2 border-gold text-charcoal' : 'text-charcoal-light hover:text-charcoal'"
                    class="px-8 py-4 text-sm font-sans font-semibold uppercase tracking-widest transition-colors"
                >
                    Description
                </button>
                <button
                    @click="activeTab = 'specifications'"
                    :class="activeTab === 'specifications' ? 'border-b-2 border-gold text-charcoal' : 'text-charcoal-light hover:text-charcoal'"
                    class="px-8 py-4 text-sm font-sans font-semibold uppercase tracking-widest transition-colors"
                >
                    Specifications
                </button>
                <button
                    @click="activeTab = 'reviews'"
                    :class="activeTab === 'reviews' ? 'border-b-2 border-gold text-charcoal' : 'text-charcoal-light hover:text-charcoal'"
                    class="px-8 py-4 text-sm font-sans font-semibold uppercase tracking-widest transition-colors"
                >
                    Reviews
                </button>
            </div>
        </div>

        {{-- Tab: Description --}}
        <div x-show="activeTab === 'description'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="bg-dark-100 rounded-2xl p-8 lg:p-10 border border-border/50 shadow-sm">
            <div class="prose prose-charcoal max-w-none font-sans leading-relaxed text-charcoal-light">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>

        {{-- Tab: Specifications --}}
        <div x-show="activeTab === 'specifications'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="bg-dark-100 rounded-2xl p-8 lg:p-10 border border-border/50 shadow-sm">
            @if($product->specifications->isNotEmpty())
            <table class="w-full">
                <tbody class="divide-y divide-border/50">
                    @foreach($product->specifications as $spec)
                    <tr>
                        <td class="py-4 px-6 text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 {{ $loop->first ? 'rounded-l-xl' : '' }} w-1/3">{{ $spec->feature }}</td>
                        <td class="py-4 px-6 text-sm font-sans text-charcoal-light {{ $loop->last ? 'rounded-r-xl' : '' }}">{{ $spec->value }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="text-sm font-sans text-charcoal-light text-center py-4">No specifications available for this product.</p>
            @endif
        </div>

        {{-- Tab: Reviews --}}
        <div x-show="activeTab === 'reviews'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="bg-dark-100 rounded-2xl p-8 lg:p-10 border border-border/50 shadow-sm">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 text-sm font-sans">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-500 text-sm font-sans">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12">
                {{-- Left: Rating Summary --}}
                <div class="lg:col-span-1">
                    <div class="text-center lg:text-left">
                        <div class="text-5xl font-heading font-bold text-charcoal mb-2">
                            {{ $reviewStats->average ? number_format($reviewStats->average, 1) : '0.0' }}
                        </div>
                        <div class="flex items-center justify-center lg:justify-start gap-1 mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($reviewStats->average ?? 0))
                                    <svg class="w-5 h-5 text-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-border" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endif
                            @endfor
                        </div>
                        <p class="text-sm font-sans text-charcoal-light mb-6">Based on {{ $reviewStats->total }} {{ Str::plural('review', $reviewStats->total) }}</p>

                        {{-- Rating Breakdown --}}
                        <div class="space-y-2">
                            @for($i = 5; $i >= 1; $i--)
                                @php
                                    $count = $ratingBreakdown[$i] ?? 0;
                                    $percentage = $reviewStats->total > 0 ? ($count / $reviewStats->total) * 100 : 0;
                                @endphp
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-sans text-charcoal-light w-3">{{ $i }}</span>
                                    <svg class="w-3.5 h-3.5 text-gold flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <div class="flex-1 h-2 bg-dark-200/60 rounded-full overflow-hidden">
                                        <div class="h-full bg-gold rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="text-xs font-sans text-charcoal-light w-6 text-right">{{ $count }}</span>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                {{-- Right: Reviews List + Write Review --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Write a Review Section --}}
                    @if(!($reviewsEnabled ?? true))
                        <div class="bg-dark-200/40 rounded-xl p-6 border border-border/50 text-center">
                            <p class="text-sm font-sans text-charcoal-light">Reviews are currently disabled.</p>
                        </div>
                    @else
                    @if(Auth::check())
                        @if($userReview)
                            {{-- User already reviewed --}}
                            <div class="bg-dark-200/40 rounded-xl p-6 border border-border/50" x-data="{ editing: false }">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="font-heading text-lg font-bold text-charcoal">Your Review</h3>
                                    <button @click="editing = !editing" class="text-xs font-sans font-semibold text-gold hover:text-gold/80 transition-colors">
                                        <span x-text="editing ? 'Cancel' : 'Edit Review'"></span>
                                    </button>
                                </div>

                                {{-- Display existing review --}}
                                <div x-show="!editing">
                                    <div class="flex items-center gap-1 mb-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $userReview->rating ? 'text-gold' : 'text-border' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <p class="text-sm font-sans text-charcoal-light mb-3">{{ $userReview->review }}</p>
                                    <div class="flex items-center gap-3 text-xs font-sans text-charcoal-light">
                                        <span>{{ $userReview->created_at->format('M d, Y') }}</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold
                                            {{ $userReview->status === 'approved' ? 'bg-emerald-500/10 text-emerald-600' : ($userReview->status === 'pending' ? 'bg-amber-500/10 text-amber-600' : 'bg-red-500/10 text-red-500') }}">
                                            {{ $userReview->status_label }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Edit form --}}
                                <div x-show="editing" x-transition>
                                    <form action="{{ route('customer.reviews.update', $userReview) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                                        <div class="mb-4" x-data="{ rating: {{ $userReview->rating }} }">
                                            <label class="block text-sm font-sans font-semibold text-charcoal mb-2">Rating</label>
                                            <div class="flex items-center gap-1">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <button type="button" @click="rating = {{ $i }}" class="focus:outline-none">
                                                        <svg class="w-7 h-7 transition-colors" :class="rating >= {{ $i }} ? 'text-gold' : 'text-border'" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    </button>
                                                @endfor
                                            </div>
                                            <input type="hidden" name="rating" :value="rating" required>
                                        </div>

                                        <div class="mb-4">
                                            <label class="block text-sm font-sans font-semibold text-charcoal mb-2">Review</label>
                                            <textarea name="review" rows="4" required maxlength="1000"
                                                class="w-full bg-dark-100 border border-border rounded-xl px-4 py-3 text-sm font-sans text-charcoal focus:outline-none focus:border-gold resize-none">{{ $userReview->review }}</textarea>
                                        </div>

                                        <button type="submit" class="btn-primary px-6 py-2.5 text-sm font-sans font-semibold">
                                            Update Review
                                        </button>
                                    </form>
                                </div>

                                {{-- Delete --}}
                                <div x-show="!editing" class="mt-4">
                                    <form action="{{ route('customer.reviews.destroy', $userReview) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete your review?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-sans text-red-500 hover:text-red-600 transition-colors">
                                            Delete Review
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @elseif($hasCompletedOrder)
                            {{-- Write a new review --}}
                            <div class="bg-dark-200/40 rounded-xl p-6 border border-border/50">
                                <h3 class="font-heading text-lg font-bold text-charcoal mb-4">Write a Review</h3>
                                <form action="{{ route('customer.reviews.store') }}" method="POST" x-data="{ rating: 0 }">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    <div class="mb-4">
                                        <label class="block text-sm font-sans font-semibold text-charcoal mb-2">Rating</label>
                                        <div class="flex items-center gap-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <button type="button" @click="rating = {{ $i }}" class="focus:outline-none">
                                                    <svg class="w-7 h-7 transition-colors" :class="rating >= {{ $i }} ? 'text-gold' : 'text-border'" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                </button>
                                            @endfor
                                        </div>
                                        <input type="hidden" name="rating" :value="rating" required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="block text-sm font-sans font-semibold text-charcoal mb-2">Your Review</label>
                                        <textarea name="review" rows="4" required maxlength="1000" placeholder="Share your experience with this product..."
                                            class="w-full bg-dark-100 border border-border rounded-xl px-4 py-3 text-sm font-sans text-charcoal placeholder:text-charcoal-light/50 focus:outline-none focus:border-gold resize-none"></textarea>
                                    </div>

                                    <button type="submit" class="btn-primary px-6 py-2.5 text-sm font-sans font-semibold">
                                        Submit Review
                                    </button>
                                </form>
                            </div>
                        @else
                            {{-- Not purchased --}}
                            <div class="bg-dark-200/40 rounded-xl p-6 border border-border/50 text-center">
                                <p class="text-sm font-sans text-charcoal-light">Purchase this product to leave a review.</p>
                            </div>
                        @endif
                    @else
                        {{-- Guest --}}
                        <div class="bg-dark-200/40 rounded-xl p-6 border border-border/50 text-center">
                            <p class="text-sm font-sans text-charcoal-light">
                                <a href="{{ route('login') }}" class="text-gold hover:text-gold/80 font-semibold transition-colors">Login</a> to review this product.
                            </p>
                        </div>
                    @endif
                    @endif

                    {{-- Reviews List --}}
                    @if($reviews->count() > 0)
                        <div class="space-y-4">
                            @foreach($reviews as $review)
                                <div class="bg-dark-200/20 rounded-xl p-5 border border-border/30">
                                    <div class="flex items-start justify-between mb-2">
                                        <div>
                                            <h4 class="font-sans font-semibold text-charcoal text-sm">{{ $review->user->name }}</h4>
                                            <div class="flex items-center gap-1 mt-1">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-gold' : 'text-border' }}" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                @endfor
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-sans text-charcoal-light">{{ $review->created_at->format('M d, Y') }}</span>
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-600">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                Verified Purchase
                                            </span>
                                        </div>
                                    </div>
                                    <p class="text-sm font-sans text-charcoal-light leading-relaxed">{{ $review->review }}</p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-6">
                            {{ $reviews->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 rounded-full bg-dark-200/60 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-charcoal-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </div>
                            <p class="font-sans text-charcoal-light text-sm">No reviews yet. Be the first to review this product.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Frequently Bought Together --}}
    <div class="bg-dark-100 border-y border-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <h2 class="section-heading text-center mb-10">Frequently Bought Together</h2>
            <div class="flex flex-col lg:flex-row items-center gap-8 justify-center">
                {{-- Product 1 --}}
                <div class="flex items-center gap-5 bg-dark-200/40 rounded-2xl p-5 border border-border/30 max-w-sm w-full" x-data="{ checked: true }">
                    <input type="checkbox" x-model="checked" class="w-5 h-5 text-gold rounded border-border focus:ring-gold cursor-pointer accent-[var(--color-gold)]">
                    <div class="w-24 h-24 bg-dark-100 rounded-xl p-2 flex-shrink-0">
                        <img src="{{ product_image($product) }}" alt="{{ $product->name }}" class="w-full h-full object-contain rounded-lg">
                    </div>
                    <div>
                        <p class="font-sans font-semibold text-charcoal text-sm leading-snug">{{ $product->name }}</p>
                        <p class="font-heading font-bold text-charcoal mt-1">Rs. {{ number_format($product->effective_price) }}</p>
                    </div>
                </div>

                {{-- Plus Icon --}}
                <div class="text-charcoal-light flex-shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>

                {{-- Product 2 --}}
                @if(isset($relatedProducts) && $relatedProducts->count() > 0)
                    <div class="flex items-center gap-5 bg-dark-200/40 rounded-2xl p-5 border border-border/30 max-w-sm w-full" x-data="{ checked: true }">
                        <input type="checkbox" x-model="checked" class="w-5 h-5 text-gold rounded border-border focus:ring-gold cursor-pointer accent-[var(--color-gold)]">
                        <div class="w-24 h-24 bg-dark-100 rounded-xl p-2 flex-shrink-0">
                            <img src="{{ asset('images/products/smartphone.svg') }}" alt="{{ $relatedProducts->first()->name ?? 'Related' }}" class="w-full h-full object-contain rounded-lg">
                        </div>
                        <div>
                            <p class="font-sans font-semibold text-charcoal text-sm leading-snug">{{ $relatedProducts->first()->name ?? 'Related Product' }}</p>
                            <p class="font-heading font-bold text-charcoal mt-1">Rs. {{ number_format($relatedProducts->first()->effective_price ?? 0) }}</p>
                        </div>
                    </div>

                    @if($relatedProducts->count() > 1)
                        {{-- Plus Icon --}}
                        <div class="text-charcoal-light flex-shrink-0">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </div>

                        {{-- Product 3 --}}
                        <div class="flex items-center gap-5 bg-dark-200/40 rounded-2xl p-5 border border-border/30 max-w-sm w-full" x-data="{ checked: true }">
                            <input type="checkbox" x-model="checked" class="w-5 h-5 text-gold rounded border-border focus:ring-gold cursor-pointer accent-[var(--color-gold)]">
                            <div class="w-24 h-24 bg-dark-100 rounded-xl p-2 flex-shrink-0">
                                <img src="{{ asset('images/products/laptop.svg') }}" alt="{{ $relatedProducts->slice(1)->first()->name ?? 'Related' }}" class="w-full h-full object-contain rounded-lg">
                            </div>
                            <div>
                                <p class="font-sans font-semibold text-charcoal text-sm leading-snug">{{ $relatedProducts->slice(1)->first()->name ?? 'Related Product' }}</p>
                                <p class="font-heading font-bold text-charcoal mt-1">Rs. {{ number_format($relatedProducts->slice(1)->first()->effective_price ?? 0) }}</p>
                            </div>
                        </div>
                    @endif
                @endif
            </div>

            {{-- Total & Add All --}}
            <div class="text-center mt-10 space-y-4">
                <p class="font-sans text-charcoal-light text-sm">
                    Total: <span class="font-heading text-2xl font-bold text-charcoal">
                        Rs. {{ number_format(
                            $product->effective_price
                            + ($relatedProducts->first()->effective_price ?? 0)
                            + ($relatedProducts->slice(1)->first()->effective_price ?? 0)
                        ) }}
                    </span>
                </p>
                <button class="btn-primary px-12 py-4 text-sm font-sans font-semibold tracking-wide">
                    Add All to Cart
                </button>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-12">
                <h2 class="section-heading">You May Also Like</h2>
                <p class="font-sans text-charcoal-light mt-3 text-sm">Curated selections just for you</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts->take(4) as $index => $related)
                    <div class="card group cursor-pointer hover:shadow-lg transition-all duration-300 hover:-translate-y-1 bg-dark-100 rounded-2xl border border-border/50 overflow-hidden">
                        <a href="{{ route('shop.show', $related->slug ?? $related->id) }}" class="block">
                            <div class="aspect-square bg-dark-100/30 p-6 relative overflow-hidden">
                                <img
                                    src="{{ product_image($related) }}"
                                    alt="{{ $related->name }}"
                                    class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500"
                                >
                                @if($related->price && $related->price > $related->effective_price)
                                    <span class="badge-gold absolute top-3 left-3 text-[11px] px-2.5 py-1">
                                        -{{ round((($related->price - $related->effective_price) / $related->price) * 100) }}%
                                    </span>
                                @endif
                            </div>
                        </a>

                        <div class="p-5 space-y-2">
                            <p class="text-[11px] font-sans font-semibold text-gold uppercase tracking-wider">{{ $product->category->name }}</p>
                            <a href="{{ route('shop.show', $related->slug ?? $related->id) }}">
                                <h3 class="font-sans font-semibold text-charcoal text-sm leading-snug line-clamp-2 hover:text-gold transition-colors">{{ $related->name }}</h3>
                            </a>
                            <div class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= round($related->rating) ? 'text-gold' : 'text-border' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <div class="flex items-end gap-2">
                                <span class="font-heading text-lg font-bold text-charcoal">Rs. {{ number_format($related->effective_price) }}</span>
                                @if($related->price && $related->price > $related->effective_price)
                                    <span class="text-xs font-sans text-charcoal-light line-through">Rs. {{ number_format($related->price) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
    function productGallery(images) {
        return {
            images: images,
            active: 0,
            zoomOpen: false,
            fading: false,
            get current() {
                return this.images[this.active] || this.images[0];
            },
            select(i) {
                this.active = i;
                this.fade();
            },
            prev() {
                if (this.images.length < 2) return;
                this.active = (this.active - 1 + this.images.length) % this.images.length;
                this.fade();
            },
            next() {
                if (this.images.length < 2) return;
                this.active = (this.active + 1) % this.images.length;
                this.fade();
            },
            open() {
                this.zoomOpen = true;
            },
            close() {
                this.zoomOpen = false;
            },
            fade() {
                this.fading = true;
                setTimeout(() => { this.fading = false; }, 160);
            }
        };
    }

    function compareButton() {
        return {
            adding: false,
            async addToCompare(productId) {
                if (this.adding) return;
                this.adding = true;
                try {
                    const res = await fetch('{{ route("compare.add") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ product_id: productId, slot: 1 }),
                    });
                    const data = await res.json();
                    if (data.success) {
                        window.location.href = '{{ route("compare") }}';
                    } else {
                        this.notify(data.message || 'This product could not be added to comparison.');
                    }
                } catch(e) {
                    this.notify('Something went wrong. Please try again.');
                } finally {
                    this.adding = false;
                }
            },
            notify(message) {
                if (window.Alpine && window.Alpine.store('toast')) {
                    window.Alpine.store('toast').add(message, 'error', 3500);
                } else {
                    alert(message);
                }
            }
        };
    }
</script>
@endpush
