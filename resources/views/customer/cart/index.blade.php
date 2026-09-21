@extends('customer.layouts.app')

@section('title', 'Shopping Cart')

@section('content')
    {{-- Breadcrumb --}}
    <section class="container mx-auto max-w-7xl px-4 md:px-6 lg:px-8 py-8">
        <nav class="mb-8 ">
            <ol class="flex items-center space-x-2 text-sm text-charcoal-light">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-gold transition-colors duration-200">Home</a>
                </li>
                <li class="text-border">/</li>
                <li class="text-charcoal font-medium">Cart</li>
            </ol>
        </nav>

        {{-- Page Title --}}
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-charcoal font-serif">
                Shopping Cart
            </h1>
            <p class="mt-2 text-charcoal-light">
                @if ($cartItems->count() > 0)
                    You have {{ $cartItems->count() }} {{ Str::plural('item', $cartItems->count()) }} in your cart
                @else
                    Your cart is empty
                @endif
            </p>
        </div>

        @if ($cartItems->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Left Column: Cart Items --}}
                <div class="lg:col-span-2 space-y-4">
                    @foreach ($cartItems as $item)
                        <div class="card p-4 md:p-6">
                            <div class="flex flex-col sm:flex-row gap-4">
                                {{-- Product Image --}}
                                <div class="flex-shrink-0">
                                    <a href="{{ route('shop.show', $item->product) }}">
                                        <img src="{{ product_image($item->product) }}" alt="{{ $item->product->name }}"
                                            class="w-24 h-24 sm:w-32 sm:h-32 object-cover rounded-lg">
                                    </a>
                                </div>

                                {{-- Product Details --}}
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2">
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-lg font-semibold text-charcoal truncate">
                                                <a href="{{ route('shop.show', $item->product) }}"
                                                    class="hover:text-gold transition-colors duration-200">
                                                    {{ $item->product->name }}
                                                </a>
                                            </h3>
                                            <p class="text-sm text-charcoal-light mt-1">
                                                {{ $item->product->category->name ?? '' }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-lg font-bold text-charcoal">
                                                Rs. {{ number_format($item->subtotal) }}
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Quantity & Actions --}}
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-4">
                                        {{-- Quantity Selector --}}
                                        <div class="flex items-center">
                                            <form action="{{ route('customer.cart.update', $item) }}" method="POST"
                                                class="flex items-center">
                                                @csrf
                                                @method('PATCH')
                                                <div
                                                    class="flex items-center border border-border rounded-lg overflow-hidden">
                                                    <button type="submit" name="quantity"
                                                        value="{{ $item->quantity - 1 }}"
                                                        class="px-3 py-2 bg-dark-100 hover:bg-dark-200 text-charcoal transition-colors duration-200 focus:outline-none"
                                                        {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M20 12H4"></path>
                                                        </svg>
                                                    </button>
                                                    <span
                                                        class="px-4 py-2 text-charcoal font-medium bg-dark-100 border-x border-border min-w-[48px] text-center">
                                                        {{ $item->quantity }}
                                                    </span>
                                                    <button type="submit" name="quantity"
                                                        value="{{ $item->quantity + 1 }}"
                                                        class="px-3 py-2 bg-dark-100 hover:bg-dark-200 text-charcoal transition-colors duration-200 focus:outline-none">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>

                                        {{-- Action Buttons --}}
                                        <div class="flex items-center gap-2">
                                            {{-- Move to Wishlist --}}
                                            <form action="{{ route('customer.wishlist.toggle') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                                <button type="submit"
                                                    class="btn-icon p-2 text-charcoal-light hover:text-gold transition-colors duration-200"
                                                    title="Move to Wishlist">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>

                                            {{-- Remove Item --}}
                                            <form action="{{ route('customer.cart.destroy', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn-icon p-2 text-charcoal-light hover:text-red-600 transition-colors duration-200"
                                                    title="Remove Item"
                                                    onclick="return confirm('Are you sure you want to remove this item from your cart?')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- Continue Shopping --}}
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pt-4">
                        <a href="{{ route('shop') }}" class="btn-ghost flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Continue Shopping
                        </a>

                        {{-- Clear Cart --}}
                        <form action="{{ route('customer.cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn-ghost text-charcoal-light hover:text-red-600 transition-colors duration-200"
                                onclick="return confirm('Are you sure you want to empty your cart?')">
                                Clear Cart
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Right Column: Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="card p-6 sticky top-8">
                        <h2 class="text-xl font-bold text-charcoal mb-6 section-heading pb-4">
                            Order Summary
                        </h2>

                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-charcoal">
                                <span>Subtotal</span>
                                <span class="font-medium">Rs. {{ number_format($subtotal) }}</span>
                            </div>

                            <div class="flex justify-between text-charcoal">
                                <span>NCM Delivery Charge</span>
                                <span class="font-medium text-charcoal-light">Calculated at checkout</span>
                            </div>

                            <div class="divider my-4"></div>

                            <div class="flex justify-between text-charcoal text-lg font-bold">
                                <span>Total</span>
                                <span class="text-gold">Rs. {{ number_format($total) }}</span>
                            </div>
                        </div>

                        {{-- Checkout Button --}}
                        <a href="{{ route('customer.checkout') }}" class="btn-primary w-full py-3 text-center block">
                            Proceed to Checkout
                            <svg class="w-5 h-5 inline-block ml-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>

                        {{-- Secure Checkout Badge --}}
                        <div class="flex items-center justify-center gap-2 text-sm text-charcoal-light">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                            <span>Secure Checkout</span>
                        </div>

                        {{-- Promo Code --}}
                        <div class="mt-6 pt-6 border-t border-border">
                            <p class="text-sm font-medium text-charcoal mb-3">Have a promo code?</p>
                            <div class="flex gap-2">
                                <input type="text" placeholder="Enter code" class="input-field flex-1 text-sm">
                                <button type="button" class="btn-secondary text-sm px-4">
                                    Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Empty Cart State --}}
            <div class="text-center py-20">
                <div class="w-24 h-24 mx-auto mb-6 bg-dark-100 rounded-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-charcoal-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                </div>

                <h2 class="text-2xl font-bold text-charcoal mb-3 font-serif">
                    Your cart is currently empty
                </h2>
                <p class="text-charcoal-light mb-8 max-w-md mx-auto">
                    Your cart is waiting for something special. Discover our premium collection of tech gadgets and
                    accessories.
                </p>

                <a href="{{ route('shop') }}" class="btn-primary inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    Explore Products
                </a>
            </div>
        @endif
    </section>
@endsection
