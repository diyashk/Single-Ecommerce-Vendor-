{{-- Three comparison slots. Each slot shows a product card or a "+ Add Product" box. --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($slots as $index => $product)
        @php $slotNumber = $index + 1; @endphp
        <div class="h-full">
            @if($product)
                <div class="relative flex flex-col h-full bg-dark-100 rounded-2xl border border-border/50 shadow-sm overflow-hidden">
                    <span class="absolute top-3 left-3 z-10 inline-flex items-center rounded-full bg-gold/15 border border-gold/25 px-2.5 py-1 text-[11px] font-semibold text-gold">
                        Product {{ $slotNumber }}
                    </span>

                    <div class="aspect-square bg-dark-200/40 p-6 flex items-center justify-center border-b border-border/30">
                        <img src="{{ product_image($product) }}" alt="{{ $product->name }}" class="w-full h-full object-contain rounded-xl" loading="lazy">
                    </div>

                    <div class="p-5 flex flex-col flex-1">
                        <a href="{{ route('shop.show', $product) }}" class="font-heading font-semibold text-charcoal text-sm leading-snug line-clamp-2 hover:text-gold transition-colors">
                            {{ $product->name }}
                        </a>

                        @if($product->brand)
                            <p class="text-[11px] font-medium text-charcoal-light uppercase tracking-wider mt-1.5">{{ $product->brand->name }}</p>
                        @endif

                        <div class="flex items-center gap-2 mt-3">
                            <span class="font-heading text-lg font-bold text-charcoal">Rs. {{ number_format($product->effective_price) }}</span>
                            @if($product->discount_percent)
                                <span class="badge-gold text-[10px] px-2 py-0.5">-{{ $product->discount_percent }}%</span>
                            @endif
                        </div>

                        <p class="text-xs font-sans text-charcoal-light mt-1.5">{{ $product->category?->name ?? 'General' }}</p>

                        <div class="mt-3">
                            @if($product->stock > 0)
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    In Stock ({{ $product->stock }})
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-red-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                    Out of Stock
                                </span>
                            @endif
                        </div>

                        <div class="mt-4 pt-4 border-t border-border/40 grid grid-cols-2 gap-3">
                            <button type="button" data-slot="{{ $slotNumber }}" class="compare-change inline-flex items-center justify-center gap-1.5 rounded-lg border border-border px-3 py-2 text-xs font-sans font-semibold text-charcoal hover:bg-dark-200/60 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Change
                            </button>
                            <button type="button" data-id="{{ $product->id }}" data-slot="{{ $slotNumber }}" class="compare-remove inline-flex items-center justify-center gap-1.5 rounded-lg border border-red-200 px-3 py-2 text-xs font-sans font-semibold text-red-500 hover:bg-red-50 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
            @else
                <button type="button" data-slot="{{ $slotNumber }}" class="compare-add group flex flex-col items-center justify-center gap-3 w-full h-full min-h-[320px] rounded-2xl border-2 border-dashed border-border bg-dark-100/50 hover:border-gold hover:bg-gold/5 transition-all duration-300">
                    <span class="w-16 h-16 rounded-full bg-dark-200/80 flex items-center justify-center transition-colors group-hover:bg-gold/15">
                        <svg class="w-8 h-8 text-charcoal-light group-hover:text-gold transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </span>
                    <span class="text-sm font-sans font-semibold text-charcoal-light group-hover:text-charcoal transition-colors">Add Product</span>
                    <span class="text-[11px] font-sans text-charcoal-light/60">Slot {{ $slotNumber }}</span>
                </button>
            @endif
        </div>
    @endforeach
</div>