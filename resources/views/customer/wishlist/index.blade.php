@extends('customer.layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="min-h-screen bg-dark">
    <!-- Breadcrumb -->
    <div class="bg-dark-100 border-b border-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm text-charcoal-light">
                <a href="{{ route('home') }}" class="hover:text-gold transition-colors duration-300">Home</a>
                <svg class="w-4 h-4 text-charcoal-light/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-charcoal font-medium">Wishlist</span>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-charcoal tracking-tight">My Wishlist</h1>
                <p class="mt-2 text-charcoal-light">
                    @if($wishlistItems->count() > 0)
                        {{ $wishlistItems->count() }} {{ Str::plural('item', $wishlistItems->count()) }} saved
                    @else
                        No items saved yet
                    @endif
                </p>
            </div>
        </div>
        <div class="divider mt-6"></div>
    </div>

    <!-- Wishlist Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        @if($wishlistItems->count() > 0)
            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($wishlistItems as $wishlist)
                    @php
                        $product = $wishlist->product;
                        $discount = $product->discount_percentage > 0 ? $product->discount_percentage : 0;
                    @endphp
                    <div class="card card-hover group">
                        <div class="product-card">
                            <!-- Product Image -->
                            <div class="product-image relative overflow-hidden">
                                <a href="{{ route('shop.show', $product) }}">
                                    <img 
                                        src="{{ product_image($product) }}" 
                                        alt="{{ $product->name }}"
                                        class="w-full h-64 object-cover transform group-hover:scale-105 transition-transform duration-500"
                                    >
                                </a>
                                
                                <!-- Discount Badge -->
                                @if($discount > 0)
                                    <div class="badge-gold absolute top-4 left-4">
                                        <span class="text-xs font-bold text-charcoal">-{{ $discount }}%</span>
                                    </div>
                                @endif
                                
                                <!-- Quick Actions -->
                                <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <form action="{{ route('customer.wishlist.destroy', $wishlist) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon bg-dark-100/90 hover:bg-dark-100 text-charcoal hover:text-red-500 p-2 rounded-full shadow-lg transition-all duration-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-5">
                                <!-- Category -->
                                <p class="text-xs text-charcoal-light uppercase tracking-wider mb-2">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </p>

                                <!-- Product Name -->
                                <h3 class="font-semibold text-charcoal mb-2 line-clamp-2">
                                    <a href="{{ route('shop.show', $product) }}" class="hover:text-gold transition-colors duration-300">
                                        {{ $product->name }}
                                    </a>
                                </h3>

                                <!-- Star Rating -->
                                <div class="flex items-center space-x-1 mb-3">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($product->rating))
                                            <svg class="w-4 h-4 text-gold" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @elseif($i - 0.5 <= ($product->rating))
                                            <svg class="w-4 h-4 text-gold" fill="currentColor" viewBox="0 0 20 20">
                                                <defs>
                                                    <linearGradient id="half-{{ $product->id }}">
                                                        <stop offset="50%" stop-color="currentColor"/>
                                                        <stop offset="50%" stop-color="#D1D5DB"/>
                                                    </linearGradient>
                                                </defs>
                                                <path fill="url(#half-{{ $product->id }})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @else
                                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endif
                                    @endfor
                                    <span class="text-xs text-charcoal-light ml-1">({{ number_format($product->reviews_count ?? 0) }})</span>
                                </div>

                                <!-- Price -->
                                <div class="flex items-baseline space-x-2 mb-3">
                                    <span class="text-xl font-bold text-gold">
                                        Rs. {{ number_format($product->effective_price) }}
                                    </span>
                                    @if($discount > 0)
                                        <span class="text-sm text-charcoal-light line-through">
                                            Rs. {{ number_format($product->price) }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Stock Status -->
                                <div class="mb-4">
                                    @if($product->stock > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                            In Stock
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                            </svg>
                                            Out of Stock
                                        </span>
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div class="product-actions flex flex-col sm:flex-row gap-2">
                                    <!-- Add to Cart -->
                                    <form action="{{ route('customer.cart.store') }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button 
                                            type="submit" 
                                            class="btn-primary w-full text-sm py-2.5 px-4 {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                            {{ $product->stock <= 0 ? 'disabled' : '' }}
                                        >
                                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                            Add to Cart
                                        </button>
                                    </form>

                                    <!-- Remove from Wishlist -->
                                    <form action="{{ route('customer.wishlist.destroy', $wishlist) }}" method="POST" class="sm:flex-shrink-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-ghost w-full sm:w-auto text-sm py-2.5 px-4 text-red-500 hover:bg-red-50">
                                            <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty Wishlist State -->
            <div class="text-center py-20">
                <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-dark-100 mb-8">
                    <svg class="w-16 h-16 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                
                <h2 class="text-2xl md:text-3xl font-bold text-charcoal mb-4">Your wishlist is waiting for something special.</h2>
                <p class="text-charcoal-light text-lg mb-8 max-w-md mx-auto">Save items you love to your wishlist.</p>
                
                <a href="{{ route('shop') }}" class="btn-primary inline-flex items-center px-8 py-3 text-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Explore Products
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
