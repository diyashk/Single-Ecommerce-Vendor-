{{-- Side-by-side comparison table. Includes fixed product rows + dynamic specification rows. --}}
<div class="overflow-x-auto">
    <table class="w-full min-w-[820px]">
        <colgroup>
            <col class="w-44 sm:w-52">
            <col class="min-w-[180px]">
            <col class="min-w-[180px]">
            <col class="min-w-[180px]">
        </colgroup>
        <tbody class="divide-y divide-border/50">
            {{-- Image --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">Image</th>
                @foreach($slots as $slotNumber => $product)
                <td class="py-5 px-6 {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    @if($product)
                        <div class="w-24 h-24 mx-auto bg-dark-200/50 rounded-xl p-2 flex items-center justify-center">
                            <img src="{{ product_image($product) }}" alt="{{ $product->name }}" class="w-full h-full object-contain rounded-lg" loading="lazy">
                        </div>
                        <p class="text-center text-[11px] font-sans font-semibold text-gold mt-2">Product {{ $slotNumber + 1 }}</p>
                    @else
                        <span class="block text-center text-charcoal-light">-</span>
                    @endif
                </td>
                @endforeach
            </tr>

            {{-- Name --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">Name</th>
                @foreach($slots as $product)
                <td class="py-4 px-6 text-center text-sm font-sans font-semibold text-charcoal leading-snug {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    @if($product)
                        <a href="{{ route('shop.show', $product) }}" class="hover:text-gold transition-colors">{{ $product->name }}</a>
                    @else
                        <span class="text-charcoal-light font-normal">-</span>
                    @endif
                </td>
                @endforeach
            </tr>

            {{-- Category --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">Category</th>
                @foreach($slots as $product)
                <td class="py-4 px-6 text-center text-sm font-sans text-charcoal-light {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    {{ $product?->category?->name ?? '-' }}
                </td>
                @endforeach
            </tr>

            {{-- Brand --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">Brand</th>
                @foreach($slots as $product)
                <td class="py-4 px-6 text-center text-sm font-sans text-charcoal-light {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    {{ $product?->brand?->name ?? '-' }}
                </td>
                @endforeach
            </tr>

            {{-- Price --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">Price</th>
                @foreach($slots as $product)
                <td class="py-4 px-6 text-center {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    @if($product)
                        <span class="font-heading text-base font-bold text-charcoal">Rs. {{ number_format($product->effective_price) }}</span>
                        @if($product->price && $product->price > $product->effective_price)
                            <span class="block text-xs font-sans text-charcoal-light line-through mt-0.5">Rs. {{ number_format($product->price) }}</span>
                        @endif
                    @else
                        <span class="text-charcoal-light">-</span>
                    @endif
                </td>
                @endforeach
            </tr>

            {{-- Discount --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">Discount</th>
                @foreach($slots as $product)
                <td class="py-4 px-6 text-center text-sm font-sans text-charcoal-light {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    @if($product && $product->discount_percent)
                        <span class="badge-gold text-[11px] px-2.5 py-1">Save {{ $product->discount_percent }}%</span>
                    @else
                        <span>-</span>
                    @endif
                </td>
                @endforeach
            </tr>

            {{-- Stock --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">Stock</th>
                @foreach($slots as $product)
                <td class="py-4 px-6 text-center text-sm font-sans {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    @if($product)
                        @if($product->stock > 0)
                            <span class="inline-flex items-center gap-1.5 text-emerald-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                In Stock ({{ $product->stock }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-red-500">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                                Out of Stock
                            </span>
                        @endif
                    @else
                        <span class="text-charcoal-light">-</span>
                    @endif
                </td>
                @endforeach
            </tr>

            {{-- Rating --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">Rating</th>
                @foreach($slots as $product)
                <td class="py-4 px-6 text-center text-sm font-sans {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    @if($product)
                        <span class="inline-flex items-center justify-center gap-1 text-charcoal">
                            <svg class="w-4 h-4 text-gold" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            {{ number_format($product->rating, 1) }}
                        </span>
                    @else
                        <span class="text-charcoal-light">-</span>
                    @endif
                </td>
                @endforeach
            </tr>

            {{-- Reviews --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">Reviews</th>
                @foreach($slots as $product)
                <td class="py-4 px-6 text-center text-sm font-sans text-charcoal-light {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    @if($product)
                        {{ $product->approvedReviews->count() }} {{ Str::plural('review', $product->approvedReviews->count()) }}
                    @else
                        <span>-</span>
                    @endif
                </td>
                @endforeach
            </tr>

            {{-- Description --}}
            <tr>
                <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl align-top">Description</th>
                @foreach($slots as $product)
                <td class="py-4 px-6 text-center text-sm font-sans text-charcoal-light {{ $loop->last ? 'rounded-r-xl' : '' }}">
                    @if($product)
                        <span class="inline-block max-w-[260px] text-left leading-relaxed line-clamp-3">{{ Str::limit(strip_tags($product->description ?? ''), 180) }}</span>
                    @else
                        <span>-</span>
                    @endif
                </td>
                @endforeach
            </tr>

            {{-- Specifications Header --}}
            <tr>
                <td colspan="4" class="py-4 px-6 text-sm font-sans font-bold text-charcoal uppercase tracking-widest bg-gold/10 border-y border-border/40">
                    Product Specifications
                </td>
            </tr>

            {{-- Dynamic Specification Rows --}}
            @if(! empty($specRows))
                @foreach($specRows as $row)
                    <tr>
                        <th class="py-4 px-6 text-left text-sm font-sans font-semibold text-charcoal uppercase tracking-wide bg-dark-200/40 rounded-l-xl">{{ $row['feature'] }}</th>
                        @foreach($row['values'] as $value)
                        <td class="py-4 px-6 text-center text-sm font-sans {{ $value ? 'text-charcoal' : 'text-charcoal-light' }} {{ $loop->last ? 'rounded-r-xl' : '' }}">
                            {{ $value ?? '-' }}
                        </td>
                        @endforeach
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4" class="py-6 px-6 text-center text-sm font-sans text-charcoal-light">
                        No specifications available for these products.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>