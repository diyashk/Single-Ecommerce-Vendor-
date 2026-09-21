@php
    $stock = (int) ($product->stock ?? 0);
    $outOfStock = $stock <= 0;
    $isDiscounted = !empty($product->discount_price) && $product->discount_price < $product->price;
    $compare = $isDiscounted && !empty($product->compare_price) && $product->compare_price > $product->effective_price
        ? number_format($product->compare_price)
        : null;
@endphp

<div class="product-card flex flex-col bg-dark-100 rounded-2xl overflow-hidden group h-full">
    <div class="product-image relative aspect-square overflow-hidden bg-dark-100">
        <a href="{{ route('shop.show', $product->slug ?? $product->id) }}" class="block h-full w-full">
            <img
                src="{{ product_image($product) }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                loading="lazy"
            >
        </a>

        @if($isDiscounted && !empty($product->discount_percent))
            <span class="absolute top-3 left-3 badge-gold">-{{ $product->discount_percent }}%</span>
        @endif

        @if($outOfStock)
            <span class="absolute top-3 right-3 inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase bg-red-500/90 text-white">
                Out of Stock
            </span>
        @endif

        <div class="product-actions absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
            @if(settings('wishlist_enabled') === '1')
            <form action="{{ route('customer.wishlist.toggle') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" title="Save to wishlist"
                    class="w-10 h-10 bg-dark-100/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-sm hover:bg-dark-100 hover:text-red-500 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="p-5 space-y-3 flex flex-col flex-1">
        <span class="text-[11px] font-medium text-charcoal-light tracking-wider uppercase">
            {{ $product->category->name ?? 'Tech' }}
        </span>

        <h3 class="font-heading font-semibold text-charcoal text-sm leading-snug line-clamp-2 min-h-[2.5rem]">
            <a href="{{ route('shop.show', $product->slug ?? $product->id) }}" class="hover:text-gold transition-colors duration-200">{{ $product->name }}</a>
        </h3>

        <div class="flex items-center gap-2 pt-1">
            <span class="text-base font-bold text-charcoal font-heading">
                Rs. {{ number_format($product->effective_price) }}
            </span>
            @if($compare)
                <span class="text-xs text-charcoal-light line-through">Rs. {{ $compare }}</span>
            @endif
        </div>

        <div class="mt-auto pt-2">
            @if($outOfStock)
                <button disabled class="w-full py-2.5 px-4 text-xs font-semibold tracking-wide uppercase rounded-xl bg-dark-200 text-charcoal-light cursor-not-allowed">
                    Out of Stock
                </button>
            @elseif(settings('cart_enabled') !== '1')
                <a href="{{ route('shop.show', $product->slug ?? $product->id) }}" class="w-full inline-flex items-center justify-center py-2.5 px-4 text-xs font-semibold tracking-wide uppercase border border-border rounded-xl text-charcoal hover:bg-charcoal hover:text-white hover:border-charcoal transition-all duration-300">
                    View Details
                </a>
            @else
                <form action="{{ route('customer.cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="w-full py-2.5 px-4 text-xs font-semibold tracking-wide uppercase border border-border rounded-xl text-charcoal hover:bg-charcoal hover:text-white hover:border-charcoal transition-all duration-300">
                        Add to Cart
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
