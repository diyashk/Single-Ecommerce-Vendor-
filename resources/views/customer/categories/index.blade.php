@extends('customer.layouts.app')

@section('title', 'Categories')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-charcoal-light mb-8">
        <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
        <span class="text-charcoal-300">/</span>
        <span class="text-charcoal">Categories</span>
    </nav>

    {{-- Header --}}
    <div class="mb-10">
        <h1 class="section-heading">Shop by Category</h1>
        <p class="section-subheading">Browse our curated collection of premium technology</p>
    </div>

    {{-- Categories Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $category)
        <a href="{{ route('categories.show', $category) }}" class="card-hover group p-8 text-center">
            <div class="w-20 h-20 mx-auto mb-6 rounded-2xl bg-dark-200 flex items-center justify-center overflow-hidden group-hover:bg-gold-50 transition-colors duration-300">
                @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover" />
                @else
                    <svg class="w-10 h-10 text-gold" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                @endif
            </div>
            <h3 class="font-heading text-lg font-semibold text-charcoal group-hover:text-gold transition-colors">{{ $category->name }}</h3>
            <p class="text-sm text-charcoal-light mt-1">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</p>
            <div class="mt-4 text-gold text-sm font-medium opacity-0 group-hover:opacity-100 transition-opacity">
                Browse Collection →
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
