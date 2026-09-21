<form method="GET" action="{{ route('shop') }}" class="space-y-6">

    {{-- Categories --}}
    <div>
        <h3 class="text-xs font-bold text-charcoal uppercase tracking-wider mb-3">Category</h3>
        <div class="space-y-2">
            @foreach($categories as $category)
            <label class="flex items-center gap-2.5 cursor-pointer group/item">
                <input type="checkbox" name="category[]" value="{{ $category->slug }}"
                    {{ in_array($category->slug, (array) request('category')) ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-border text-gold focus:ring-gold/30 transition-colors">
                <span class="text-sm text-charcoal-light group-hover/item:text-charcoal transition-colors flex-1">{{ $category->name }}</span>
                <span class="text-[10px] font-medium text-charcoal-light/60 bg-dark-200/50 px-1.5 py-0.5 rounded">{{ $category->products_count }}</span>
            </label>
            @endforeach
        </div>
    </div>

    {{-- Price Range --}}
    <div class="border-t border-border/40 pt-5">
        <h3 class="text-xs font-bold text-charcoal uppercase tracking-wider mb-3">Price Range</h3>
        <div class="flex items-center gap-2">
            <input type="number" name="min_price" placeholder="Min"
                value="{{ request('min_price') }}"
                min="0" step="100"
                class="input-field text-sm py-2 w-full text-center">
            <span class="text-charcoal-light text-sm">—</span>
            <input type="number" name="max_price" placeholder="Max"
                value="{{ request('max_price') }}"
                min="0" step="100"
                class="input-field text-sm py-2 w-full text-center">
        </div>
    </div>

    {{-- Rating --}}
    <div class="border-t border-border/40 pt-5">
        <h3 class="text-xs font-bold text-charcoal uppercase tracking-wider mb-3">Rating</h3>
        <div class="space-y-2">
            @for($i = 5; $i >= 1; $i--)
            <label class="flex items-center gap-2.5 cursor-pointer group/item">
                <input type="radio" name="rating" value="{{ $i }}"
                    {{ request('rating') == $i ? 'checked' : '' }}
                    class="w-4 h-4 border-border text-gold focus:ring-gold/30">
                <div class="flex items-center gap-0.5">
                    @for($s = 1; $s <= 5; $s++)
                        @if($s <= $i)
                        <svg class="w-3.5 h-3.5 text-gold" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @else
                        <svg class="w-3.5 h-3.5 text-border" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endif
                    @endfor
                </div>
                <span class="text-xs text-charcoal-light group-hover/item:text-charcoal transition-colors">&amp; up</span>
            </label>
            @endfor
        </div>
    </div>

    {{-- Brands --}}
    <div class="border-t border-border/40 pt-5">
        <h3 class="text-xs font-bold text-charcoal uppercase tracking-wider mb-3">Brand</h3>
        <div class="space-y-2">
            @php $brands = ['Apple', 'Samsung', 'Sony', 'Xiaomi', 'Logitech', 'JBL', 'Dell', 'HP', 'Lenovo']; @endphp
            @foreach($brands as $brand)
            <label class="flex items-center gap-2.5 cursor-pointer group/item">
                <input type="checkbox" name="brand[]" value="{{ $brand }}"
                    {{ in_array($brand, (array) request('brand')) ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-border text-gold focus:ring-gold/30 transition-colors">
                <span class="text-sm text-charcoal-light group-hover/item:text-charcoal transition-colors">{{ $brand }}</span>
            </label>
            @endforeach
        </div>
    </div>

    {{-- Availability --}}
    <div class="border-t border-border/40 pt-5">
        <h3 class="text-xs font-bold text-charcoal uppercase tracking-wider mb-3">Availability</h3>
        <label class="flex items-center gap-2.5 cursor-pointer group/item">
            <input type="checkbox" name="in_stock" value="1"
                {{ request('in_stock') ? 'checked' : '' }}
                class="w-4 h-4 rounded border-border text-gold focus:ring-gold/30 transition-colors">
            <span class="text-sm text-charcoal-light group-hover/item:text-charcoal transition-colors">In Stock Only</span>
        </label>
    </div>

    {{-- Hidden sort --}}
    @if(request('sort'))
    <input type="hidden" name="sort" value="{{ request('sort') }}">
    @endif

    {{-- Apply Button --}}
    <div class="border-t border-border/40 pt-5">
        <button type="submit" class="w-full btn-primary text-sm py-2.5">
            Apply Filters
        </button>
        <a href="{{ route('shop') }}" class="mt-2 block text-center text-xs font-medium text-charcoal-light hover:text-charcoal transition-colors py-1.5">
            Clear All
        </a>
    </div>
</form>
