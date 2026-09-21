@extends('customer.layouts.app')

@section('title', 'Compare Products')

@section('content')
<div class="bg-dark min-h-screen" x-data="comparePage({{ $count }}, @js($categories))">

    {{-- Breadcrumbs --}}
    <div class="bg-dark-100 border-b border-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm font-sans text-charcoal-light">
                <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
                <span class="text-border">/</span>
                <span class="text-charcoal font-medium">Compare Products</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-12">

        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="font-heading text-2xl lg:text-3xl font-bold text-charcoal">Compare Products</h1>
                <p class="text-sm font-sans text-charcoal-light mt-1">
                    <span x-text="countLabel()">{{ $count }} {{ Str::plural('product', $count) }} selected for comparison</span>
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 rounded-lg border border-border px-4 py-2.5 text-sm font-sans font-semibold text-charcoal hover:bg-dark-200/60 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Continue Shopping
                </a>
                <button type="button" x-show="count > 0" x-cloak @click="clearAll()"
                    class="inline-flex items-center gap-2 rounded-lg border border-error-300 px-4 py-2.5 text-sm font-sans font-semibold text-error-600 hover:bg-error-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Clear All
                </button>
            </div>
        </div>

        {{-- Three Slots (always visible) --}}
        <div id="compare-slots" @click="handleSlotsClick($event)">
            @include('customer.partials.compare-slots', ['slots' => $slots])
        </div>

        {{-- Helpful hints --}}
        <div x-show="count === 1" x-cloak class="mt-8 flex items-start gap-3 bg-dark-100 rounded-2xl border border-border/40 p-5">
            <div class="flex-shrink-0 w-9 h-9 rounded-full bg-gold/10 flex items-center justify-center">
                <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-sm font-sans text-charcoal-light leading-relaxed">
                Add at least one more product to start comparing them side by side.
            </p>
        </div>
        <div x-show="count === 0" x-cloak class="mt-8 flex items-start gap-3 bg-dark-100 rounded-2xl border border-border/40 p-5">
            <div class="flex-shrink-0 w-9 h-9 rounded-full bg-gold/10 flex items-center justify-center">
                <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </div>
            <p class="text-sm font-sans text-charcoal-light leading-relaxed">
                Select between 2 and 3 products to compare them side by side. Click any
                <span class="font-semibold text-charcoal">+ Add Product</span> box to get started.
            </p>
        </div>

        {{-- Comparison Table --}}
        <div class="mt-12 lg:mt-14" x-show="count >= 2" x-cloak>
            <div class="flex items-center gap-3 mb-6">
                <h2 class="section-heading !mb-0">Compare Details</h2>
                <span class="text-xs font-sans text-charcoal-light">side-by-side comparison of selected products</span>
            </div>
            <div id="compare-table" class="bg-dark-100 rounded-2xl border border-border/40 shadow-sm overflow-hidden">
                @include('customer.partials.compare-table', ['slots' => $slots, 'specRows' => $specRows])
            </div>
        </div>
    </div>

    {{-- Add Product Selector Modal --}}
    <div x-show="selectorOpen" x-cloak class="fixed inset-0 z-[80]" role="dialog" aria-modal="true">
        <div x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="absolute inset-0 bg-charcoal/40 backdrop-blur-sm" @click="closeSelector()"></div>

        <div x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative mx-4 sm:mx-auto mt-14 sm:mt-20 max-w-2xl">
            <div class="bg-dark-100 rounded-card shadow-elevated border border-border/50 overflow-hidden max-h-[80vh] flex flex-col">
                {{-- Header --}}
                <div class="flex items-center justify-between px-6 py-4 border-b border-border/40">
                    <div>
                        <h3 class="font-heading text-lg font-bold text-charcoal">Select Product</h3>
                        <p class="text-xs font-sans text-charcoal-light mt-0.5">
                            Choose a product for slot <span class="font-semibold text-charcoal" x-text="selectorSlot"></span>
                        </p>
                    </div>
                    <button type="button" @click="closeSelector()" class="btn-icon" aria-label="Close">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Search + Category --}}
                <div class="px-6 py-4 border-b border-border/40 space-y-3">
                    <div class="flex items-center gap-3 border border-border rounded-xl px-4 py-3 bg-dark-100 focus-within:border-gold transition-colors">
                        <svg class="w-4 h-4 text-charcoal-light flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <input type="text" x-model="q" @input.debounce.300="search()" @keydown.enter.prevent="search()"
                            placeholder="Search products..." autocomplete="off"
                            class="flex-1 bg-transparent text-sm text-charcoal placeholder:text-charcoal-light/60 outline-none">
                    </div>
                    <div class="flex items-center gap-3">
                        <select x-model="category" @change="search()" class="input-field text-sm py-2 pr-10 cursor-pointer">
                            <option value="">All Categories</option>
                            <template x-for="c in categories" :key="c.id">
                                <option :value="c.slug" x-text="c.name"></option>
                            </template>
                        </select>
                        <span class="text-xs font-sans text-charcoal-light" x-text="totalText()"></span>
                    </div>
                </div>

                {{-- Results --}}
                <div class="flex-1 overflow-y-auto px-4 py-4">
                    <div x-show="addError" x-cloak class="mb-4 flex items-start gap-2.5 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-500 text-sm font-sans">
                        <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        <span x-text="addError"></span>
                    </div>

                    <template x-for="p in products" :key="p.id">
                        <div class="flex items-center gap-4 p-3 rounded-card hover:bg-dark-200/60 transition-colors">
                            <div class="w-14 h-14 bg-dark-200 rounded-card flex-shrink-0 flex items-center justify-center p-1">
                                <img :src="p.image" :alt="p.name" class="w-full h-full object-contain rounded-lg" loading="lazy">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-charcoal truncate" x-text="p.name"></p>
                                <p class="text-xs text-charcoal-light" x-text="p.category || 'General'"></p>
                                <p class="text-sm font-semibold text-charcoal mt-0.5" x-text="fmt(p.effective_price)"></p>
                            </div>
                            <button type="button" @click="addProduct(p.id)" :disabled="adding"
                                class="btn-primary text-xs px-4 py-2.5 flex-shrink-0 disabled:opacity-60 disabled:cursor-not-allowed"
                                x-text="adding ? 'Adding...' : 'Add'"></button>
                        </div>
                    </template>

                    <div x-show="loading" x-cloak class="py-10 text-center">
                        <div class="inline-flex items-center gap-2 text-sm text-charcoal-light">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Loading products...
                        </div>
                    </div>

                    <div x-show="!loading && products.length === 0" x-cloak class="py-10 text-center">
                        <div class="w-14 h-14 rounded-full bg-dark-200/60 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-charcoal-light" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        </div>
                        <p class="text-sm text-charcoal-light">No products found.</p>
                        <button type="button" @click="q = ''; category = ''; search();" class="mt-3 text-xs font-semibold text-gold hover:text-gold/80 transition-colors" x-show="q || category">
                            Clear search & filters
                        </button>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t border-border/40">
                    <button type="button" @click="loadMore()" x-show="hasMore" :disabled="loading"
                        class="w-full btn-secondary text-sm py-2.5 disabled:opacity-60 disabled:cursor-not-allowed"
                        x-text="loading ? 'Loading...' : 'Load More Products'"></button>
                    <button type="button" @click="closeSelector()" class="mt-2 w-full text-center text-xs font-medium text-charcoal-light hover:text-charcoal transition-colors py-1.5">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function comparePage(initialCount, categories) {
        return {
            count: initialCount || 0,
            categories: categories || [],

            selectorOpen: false,
            selectorSlot: null,
            q: '',
            category: '',
            products: [],
            page: 1,
            total: 0,
            hasMore: false,
            loading: false,
            adding: false,
            addError: '',

            countLabel() {
                const n = this.count;
                return n + (n === 1 ? ' product' : ' products') + ' selected for comparison';
            },

            fmt(n) {
                return 'Rs. ' + Number(n).toLocaleString('en-IN');
            },

            totalText() {
                if (this.loading) return '';
                return this.total + ' product' + (this.total === 1 ? '' : 's') + ' available';
            },

            notify(message, type = 'error') {
                if (window.Alpine && window.Alpine.store('toast')) {
                    window.Alpine.store('toast').add(message, type, 3500);
                }
            },

            handleSlotsClick(event) {
                const addBtn = event.target.closest('.compare-add');
                if (addBtn) {
                    this.openSelector(parseInt(addBtn.dataset.slot, 10));
                    return;
                }
                const changeBtn = event.target.closest('.compare-change');
                if (changeBtn) {
                    this.openSelector(parseInt(changeBtn.dataset.slot, 10));
                    return;
                }
                const removeBtn = event.target.closest('.compare-remove');
                if (removeBtn) {
                    this.removeProduct(parseInt(removeBtn.dataset.id, 10), parseInt(removeBtn.dataset.slot, 10));
                }
            },

            openSelector(slot) {
                this.selectorSlot = slot;
                this.selectorOpen = true;
                this.addError = '';
                this.resetSearch();
                this.load();
            },

            closeSelector() {
                this.selectorOpen = false;
                this.addError = '';
            },

            resetSearch() {
                this.q = '';
                this.category = '';
                this.products = [];
                this.page = 1;
                this.total = 0;
                this.hasMore = false;
            },

            async load() {
                this.loading = true;
                const params = new URLSearchParams({ page: this.page });
                if (this.q.trim()) params.set('q', this.q.trim());
                if (this.category) params.set('category', this.category);

                try {
                    const res = await fetch('{{ route("compare.products") }}?' + params.toString(), {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) throw new Error('Request failed');
                    const data = await res.json();

                    if (this.page === 1) {
                        this.products = data.products || [];
                    } else {
                        this.products = this.products.concat(data.products || []);
                    }
                    this.total = data.total || 0;
                    this.hasMore = !!data.has_more;
                } catch (e) {
                    this.addError = 'Unable to load products. Please try again.';
                } finally {
                    this.loading = false;
                }
            },

            search() {
                this.page = 1;
                this.products = [];
                this.total = 0;
                this.hasMore = false;
                this.load();
            },

            loadMore() {
                this.page += 1;
                this.load();
            },

            async addProduct(productId) {
                this.addError = '';
                this.adding = true;
                try {
                    const res = await fetch('{{ route("compare.add") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ product_id: productId, slot: this.selectorSlot })
                    });
                    const data = await res.json();

                    if (data.success) {
                        this.applyState(data);
                        this.closeSelector();
                        this.notify(data.message, 'success');
                    } else {
                        this.addError = data.message || 'This product could not be added.';
                    }
                } catch (e) {
                    this.addError = 'Unable to add product. Please try again.';
                } finally {
                    this.adding = false;
                }
            },

            async removeProduct(productId, slot) {
                if (slot === 1) {
                    const confirmed = confirm('Remove this product from comparison?');
                    if (!confirmed) return;
                }
                try {
                    const res = await fetch('{{ route("compare.remove") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ product_id: productId })
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.applyState(data);
                        this.notify(data.message, 'success');
                    } else {
                        this.notify(data.message);
                    }
                } catch (e) {
                    this.notify('Unable to remove the product. Please try again.');
                }
            },

            async clearAll() {
                if (!confirm('Clear all products from comparison?')) return;
                try {
                    const res = await fetch('{{ route("compare.clear") }}', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (data.success) {
                        this.applyState(data);
                        this.notify(data.message, 'success');
                    }
                } catch (e) {
                    this.notify('Unable to clear the comparison. Please try again.');
                }
            },

            applyState(data) {
                const slotsEl = document.getElementById('compare-slots');
                const tableEl = document.getElementById('compare-table');

                if (slotsEl && data.slotsHtml) {
                    slotsEl.innerHTML = data.slotsHtml;
                }
                if (tableEl && Object.prototype.hasOwnProperty.call(data, 'tableHtml')) {
                    tableEl.innerHTML = data.tableHtml;
                }

                this.count = data.count || 0;
            }
        };
    }
</script>
@endpush