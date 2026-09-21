<div x-show="searchOpen" x-cloak class="fixed inset-0 z-[60]" x-data="searchComponent()">
    {{-- Backdrop --}}
    <div x-show="searchOpen" x-transition:enter="transition-opacity ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @click="searchOpen = false" class="absolute inset-0 bg-charcoal/40 backdrop-blur-sm"></div>

    {{-- Search Panel --}}
    <div x-show="searchOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4"
         class="relative mx-auto mt-16 sm:mt-20 max-w-2xl px-4" style="display: none;">

        <div class="bg-dark-100 rounded-card shadow-elevated border border-border/50 overflow-hidden">
            {{-- Search Input --}}
            <div class="flex items-center gap-3 px-6 py-4 border-b border-border/40">
                <svg class="w-5 h-5 text-charcoal-300 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <input type="text" x-ref="searchInput" x-model="query" @input.debounce.300="search()" @keydown.escape="searchOpen = false"
                       placeholder="Search products, brands, categories..." class="flex-1 bg-transparent text-charcoal text-base placeholder-dark-600 outline-none">
                <button @click="searchOpen = false" class="text-charcoal-300 hover:text-charcoal transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Results --}}
            <div class="max-h-[400px] overflow-y-auto">
                {{-- Popular Searches (when no query) --}}
                <template x-if="!query">
                    <div class="p-6">
                        <p class="text-xs font-semibold text-charcoal-300 uppercase tracking-wider mb-3">Popular Searches</p>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="term in ['iPhone', 'AirPods', 'Gaming Mouse', 'Mechanical Keyboard', 'Smartwatch', 'Laptop']" :key="term">
                                <button @click="query = term; search()" x-text="term"
                                        class="px-3 py-1.5 text-sm text-charcoal-light bg-dark-200 rounded-full border border-border/50 hover:border-gold hover:text-gold transition-colors"></button>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Search Results --}}
                <template x-if="query && results.length > 0">
                    <div class="p-4">
                        <template x-for="product in results" :key="product.id">
                            <a :href="'/shop/' + product.slug" class="flex items-center gap-4 p-3 rounded-card hover:bg-dark-200 transition-colors">
                                <div class="w-12 h-12 bg-dark-200 rounded-card flex-shrink-0 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-charcoal-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m4 8v10M4 7v10l8 4"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-charcoal truncate" x-text="product.name"></p>
                                    <p class="text-xs text-charcoal-light" x-text="'Rs. ' + parseFloat(product.effective_price).toLocaleString()"></p>
                                </div>
                            </a>
                        </template>
                        <a :href="'/shop?search=' + encodeURIComponent(query)" class="mt-2 flex items-center justify-center gap-2 p-3 rounded-card text-sm font-medium text-gold hover:bg-dark-200 transition-colors">
                            See all results for "<span x-text="query" class="truncate"></span>"
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </template>
                    </div>
                </template>

                {{-- No Results --}}
                <template x-if="query && results.length === 0 && !loading">
                    <div class="p-6 text-center">
                        <p class="text-sm text-charcoal-light">No products found for "<span x-text="query" class="font-medium text-charcoal"></span>"</p>
                        <a href="{{ route('shop') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-gold hover:text-gold-300 transition-colors">
                            View All Products
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </template>

                {{-- Loading --}}
                <template x-if="loading">
                    <div class="p-6 text-center">
                        <div class="inline-flex items-center gap-2 text-sm text-charcoal-light">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Searching...
                        </div>
                    </div>
                </template>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-3 bg-dark-200/50 border-t border-border/40 flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs text-charcoal-300">
                    <kbd class="px-1.5 py-0.5 bg-dark-100 rounded border border-border/60 text-[10px] font-mono">ESC</kbd>
                    <span>to close</span>
                </div>
                <a href="{{ route('shop') }}" class="text-xs font-medium text-gold hover:text-gold-500 transition-colors">View All Products →</a>
            </div>
        </div>
    </div>
</div>

<script>
function searchComponent() {
    return {
        query: '',
        results: [],
        loading: false,
        search() {
            if (!this.query || this.query.length < 2) {
                this.results = [];
                return;
            }
            this.loading = true;
            fetch('/search?q=' + encodeURIComponent(this.query))
                .then(r => r.json())
                .then(data => {
                    this.results = data.products || [];
                    this.loading = false;
                })
                .catch(() => { this.loading = false; });
        }
    }
}
</script>
