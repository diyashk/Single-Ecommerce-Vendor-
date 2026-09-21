@extends('customer.layouts.app')

@section('title', $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-charcoal-light mb-8">
        <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
        <span class="text-charcoal-300">/</span>
        <a href="{{ route('categories') }}" class="hover:text-gold transition-colors">Categories</a>
        <span class="text-charcoal-300">/</span>
        <span class="text-charcoal">{{ $category->name }}</span>
    </nav>

    {{-- Header --}}
    <div class="mb-10">
        <h1 class="section-heading">{{ $category->name }}</h1>
        <p class="section-subheading">{{ $products->total() }} {{ Str::plural('product', $products->total()) }} available</p>
    </div>

    {{-- Sort Bar --}}
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-2">
            @foreach($categories as $cat)
            <a href="{{ $cat->id === $category->id ? '#' : route('categories.show', $cat) }}"
               class="px-4 py-2 text-sm font-medium rounded-full transition-colors {{ $cat->id === $category->id ? 'bg-gold text-white' : 'bg-dark-100 text-charcoal-light border border-border hover:border-gold hover:text-gold' }}">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
    </div>

    {{-- Products Grid --}}
    @if($products->count())
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($products as $index => $product)
        <div class="product-card">
            <a href="{{ route('shop.show', $product) }}" class="block relative overflow-hidden aspect-square bg-dark-100">
                <img src="{{ product_image($product) }}"
                     alt="{{ $product->name }}" class="w-full h-full object-cover product-image">
                @if($product->discount_percent)
                <span class="absolute top-3 left-3 badge bg-gold text-white text-xs">-{{ $product->discount_percent }}%</span>
                @endif
            </a>
            <div class="p-4">
                <p class="text-xs text-charcoal-light uppercase tracking-wide">{{ $product->category->name ?? '' }}</p>
                <a href="{{ route('shop.show', $product) }}">
                    <h3 class="mt-1 text-sm font-semibold text-charcoal hover:text-gold transition-colors line-clamp-2">{{ $product->name }}</h3>
                </a>
                <div class="mt-2 flex items-center gap-1">
                    @php
                        $displayRating = $product->rating;
                    @endphp
                    @for($i = 1; $i <= 5; $i++)
                    <svg class="w-3.5 h-3.5 {{ $i <= round($displayRating) ? 'text-gold' : 'text-charcoal-200' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                    <span class="text-xs text-charcoal-light ml-1">({{ number_format($displayRating, 1) }})</span>
                </div>
                <div class="mt-3 flex items-center gap-2">
                    <span class="text-lg font-bold text-charcoal">Rs. {{ number_format($product->effective_price) }}</span>
                    @if($product->discount_price)
                    <span class="text-sm text-charcoal-300 line-through">Rs. {{ number_format($product->price) }}</span>
                    @endif
                </div>
                <div class="mt-3 flex items-center gap-2">
                    @if($product->stock > 0)
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span class="text-xs text-emerald-600">In Stock</span>
                    @else
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                    <span class="text-xs text-red-500">Out of Stock</span>
                    @endif
                </div>
                <form action="{{ route('customer.cart.store') }}" method="POST" class="mt-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-primary w-full text-xs py-2.5">Add to Cart</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-10">
        {{ $products->links() }}
    </div>
    @else
    <div class="card p-12 text-center">
        <svg class="mx-auto h-16 w-16 text-charcoal-200" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <h3 class="mt-4 font-heading text-lg font-semibold text-charcoal">No products in this category</h3>
        <p class="mt-1 text-sm text-charcoal-light">Check back later for new arrivals.</p>
        <a href="{{ route('shop') }}" class="btn-primary mt-6 inline-flex">Browse All Products</a>
    </div>
    @endif
</div>
@endsection
