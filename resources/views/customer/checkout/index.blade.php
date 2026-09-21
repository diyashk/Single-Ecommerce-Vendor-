@extends('customer.layouts.app')

@section('title', 'Checkout')

@section('content')
@php
    $storedPhone = (string) (auth()->user()?->phone ?? '');
    $storedPhone = trim($storedPhone);
    $storedCode = old('phone_country_code', Str::startsWith($storedPhone, '+') ? Str::before($storedPhone, ' ') : '');
    $defaultCode = $storedCode !== '' ? $storedCode : '+977';
    $defaultNumber = old('phone', Str::startsWith($storedPhone, '+') ? Str::after($storedPhone, ' ') : $storedPhone);
@endphp
<section class="py-12 bg-dark min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center space-x-2 text-sm text-charcoal-light mb-8">
            <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('customer.cart') }}" class="hover:text-gold transition-colors">Cart</a>
            <span>/</span>
            <span class="text-charcoal font-medium">Checkout</span>
        </nav>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-charcoal">Checkout</h1>
            <p class="text-charcoal-light mt-1">Select a delivery address and confirm your order.</p>
        </div>

        <form method="POST" action="{{ route('customer.orders.checkout') }}">
            @csrf

            @if(!$deliveryConfigured && $ncmEnabled)
                <div class="mb-6 rounded-btn border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <strong>Delivery is not configured.</strong> NCM courier delivery is currently
                    {{ $ncmEnabled ? 'missing a pickup branch.' : 'disabled.' }} Please contact the store.
                </div>
            @elseif(!$ncmEnabled)
                <div class="mb-6 rounded-btn border border-sky-200 bg-sky-50 px-5 py-4 text-sm text-sky-700">
                    <strong>NCM courier delivery is disabled.</strong> Your order will be shipped with the
                    store's own delivery — no courier delivery charge will apply.
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Left: Delivery Address + Notes --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Delivery Address --}}
                    <div class="card p-6 md:p-8">
                        <div class="flex items-center justify-between mb-5">
                            <h2 class="text-lg font-bold text-charcoal">📍 Delivery Address</h2>
                            <a href="{{ route('customer.addresses') }}" class="text-sm font-medium text-gold hover:text-gold-light">Manage</a>
                        </div>

                        @if($addresses->count())
                            <div class="space-y-3">
                                @foreach($addresses as $address)
                                <label class="relative flex items-start gap-4 p-5 rounded-btn bg-dark-100 border border-border transition-colors cursor-pointer has-[:checked]:border-gold">
                                    <input type="radio" name="address_id" value="{{ $address->id }}"
                                           data-shipping="{{ $address->ncm_rate !== null ? number_format($address->ncm_rate, 2) : '' }}"
                                           data-error="{{ $address->ncm_error ? e($address->ncm_error) : '' }}"
                                           class="mt-1 w-5 h-5 text-gold focus:ring-gold" {{ ($loop->first && $address->is_default) || $address->is_default ? 'checked' : '' }}>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-semibold text-charcoal">{{ $address->label }}</span>
                                            @if($address->is_default)
                                            <span class="badge-gold text-[10px] uppercase tracking-wider">Default</span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-charcoal-light mt-1">{{ $address->address_line_1 }}{{ $address->address_line_2 ? ', ' . $address->address_line_2 : '' }}</p>
                                        <p class="text-sm text-charcoal-light">{{ $address->city }}{{ $address->state ? ', ' . $address->state : '' }}, {{ $address->country }}</p>
                                        @if($address->ncm_branch_name)
                                            <p class="text-xs text-charcoal-light mt-1">NCM delivery to: <span class="font-medium text-charcoal">{{ $address->ncm_branch_name }}</span></p>
                                        @endif
                                        @if($address->ncm_rate !== null)
                                            <p class="text-xs text-emerald-600 mt-1">NCM Delivery Charge: Rs. {{ number_format($address->ncm_rate, 2) }}</p>
                                        @elseif($address->ncm_error)
                                            <p class="text-xs text-red-500 mt-1">{{ $address->ncm_error }}</p>
                                        @endif
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            @error('address_id')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        @else
                            <div class="bg-dark-100 border border-border rounded-btn p-6 text-center">
                                <p class="text-sm text-charcoal-light mb-4">Please add a delivery address before placing your order.</p>
                                <a href="{{ route('customer.addresses') }}" class="btn-primary text-sm px-5 py-2.5 inline-flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    Add Delivery Address
                                </a>
                            </div>
                        @endif
                    </div>

                    {{-- Payment Method --}}
                    <div class="card p-6 md:p-8">
                        <div class="flex items-center justify-between mb-5">
                            <h2 class="text-lg font-bold text-charcoal">💳 Payment Method</h2>
                        </div>

                        <div class="space-y-3">
                            <label class="relative flex items-center gap-4 p-5 rounded-btn bg-dark-100 border border-border transition-colors cursor-pointer has-[:checked]:border-gold">
                                <input type="radio" name="payment_method" value="cod" checked
                                       class="w-5 h-5 text-gold focus:ring-gold">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-semibold text-charcoal">Cash on Delivery</span>
                                    </div>
                                    <p class="text-sm text-charcoal-light mt-1">Pay in cash when your order is delivered.</p>
                                </div>
                            </label>

                            <label class="relative flex items-center gap-4 p-5 rounded-btn bg-dark-100 border border-border transition-colors cursor-pointer has-[:checked]:border-gold">
                                <input type="radio" name="payment_method" value="esewa"
                                       class="w-5 h-5 text-gold focus:ring-gold">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-semibold text-charcoal">eSewa</span>
                                    </div>
                                    <p class="text-sm text-charcoal-light mt-1">Pay securely online via eSewa payment gateway.</p>
                                </div>
                            </label>

                            <label class="relative flex items-center gap-4 p-5 rounded-btn bg-dark-100 border border-border transition-colors cursor-pointer has-[:checked]:border-gold">
                                <input type="radio" name="payment_method" value="khalti"
                                       class="w-5 h-5 text-gold focus:ring-gold">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-semibold text-charcoal">Khalti</span>
                                    </div>
                                    <p class="text-sm text-charcoal-light mt-1">Pay securely online via Khalti digital wallet.</p>
                                </div>
                            </label>
                            @error('payment_method')
                                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Contact & Notes --}}
                    <div class="card p-6 md:p-8">
                        <h2 class="text-lg font-bold text-charcoal mb-5">Contact Details</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-charcoal mb-1.5">Phone <span class="text-red-500">*</span></label>
                                <div class="flex gap-2">
                                    <select name="phone_country_code"
                                            class="input-field sm:w-32 w-24 @error('phone_country_code') border-red-400 @enderror">
                                        @foreach(['+977' => 'Nepal (+977)', '+91' => 'India (+91)', '+880' => 'Bangladesh (+880)', '+92' => 'Pakistan (+92)', '+86' => 'China (+86)', '+81' => 'Japan (+81)', '+82' => 'South Korea (+82)', '+1' => 'US/Canada (+1)', '+44' => 'UK (+44)', '+49' => 'Germany (+49)', '+61' => 'Australia (+61)', '+971' => 'UAE (+971)'] as $code => $label)
                                            <option value="{{ $code }}" {{ $defaultCode === $code ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="phone" value="{{ $defaultNumber }}" placeholder="9800000000"
                                        class="input-field flex-1 @error('phone') border-red-400 @enderror" autocomplete="tel-national">
                                </div>
                                @error('phone_country_code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-charcoal mb-1.5">Order Notes <span class="text-charcoal-light">(optional)</span></label>
                                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Delivery instructions"
                                    class="input-field">
                                @error('notes')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="card p-6 sticky top-24">
                        <h2 class="text-lg font-bold text-charcoal mb-6">Order Summary</h2>

                        <div class="space-y-4 max-h-64 overflow-y-auto pr-1 mb-4">
                            @foreach($cartItems as $item)
                            <div class="flex items-center gap-3">
                                <div class="w-14 h-14 rounded-lg overflow-hidden bg-dark-100 flex-shrink-0">
                                    <img src="{{ product_image($item->product) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-charcoal truncate">{{ $item->product->name }}</p>
                                    <p class="text-xs text-charcoal-light">Qty: {{ $item->quantity }}</p>
                                </div>
                                <span class="text-sm font-semibold text-charcoal">Rs. {{ number_format($item->subtotal) }}</span>
                            </div>
                            @endforeach
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between text-sm text-charcoal">
                                <span>Subtotal</span>
                                <span class="font-medium">Rs. {{ number_format($subtotal) }}</span>
                            </div>
                            <div class="flex justify-between text-sm text-charcoal">
                                <span>{{ $ncmEnabled ? 'NCM Delivery Charge' : 'Delivery Charge' }}</span>
                                <span class="font-medium" id="checkout-shipping">{{ $ncmEnabled ? ($deliveryConfigured && $shipping !== null ? 'Rs. ' . number_format($shipping, 2) : '—') : 'Free' }}</span>
                            </div>
                            <p class="hidden text-xs text-red-500" id="checkout-delivery-error"></p>
                            <div class="divider my-2"></div>
                            <div class="flex justify-between text-charcoal text-lg font-bold">
                                <span>Total</span>
                                <span class="text-gold" id="checkout-total" data-subtotal="{{ $subtotal }}">{{ $deliveryConfigured && $shipping !== null ? 'Rs. ' . number_format($total, 2) : '—' }}</span>
                            </div>
                        </div>

                        <button type="submit" id="checkout-submit" class="btn-primary w-full py-3 mt-6"
                            {{ ($deliveryConfigured && $addresses->count() && $shipping !== null) ? '' : 'disabled' }}>
                            Place Order
                        </button>

                        @if(!$addresses->count())
                        <p class="text-xs text-charcoal-light text-center mt-3">Add a delivery address to enable checkout.</p>
                        @elseif(!$deliveryConfigured)
                        <p class="text-xs text-charcoal-light text-center mt-3">Delivery is not configured yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </form>

    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var ncmEnabled = {{ $ncmEnabled ? 'true' : 'false' }};
        var radios = document.querySelectorAll('input[name="address_id"]');
        var shippingEl = document.getElementById('checkout-shipping');
        var totalEl = document.getElementById('checkout-total');
        var errorEl = document.getElementById('checkout-delivery-error');
        var submitBtn = document.getElementById('checkout-submit');

        function format(n) {
            return Number(n || 0).toLocaleString('en-US', { maximumFractionDigits: 2 });
        }

        function update() {
            var selected = document.querySelector('input[name="address_id"]:checked');
            if (!selected) return;

            var subtotal = parseFloat(totalEl.dataset.subtotal || '0');

            if (!ncmEnabled) {
                shippingEl.textContent = 'Free';
                totalEl.textContent = 'Rs. ' + format(subtotal);
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                submitBtn.disabled = false;
                return;
            }

            var shippingText = selected.dataset.shipping;
            var errorText = selected.dataset.error || '';
            var shipping = parseFloat(shippingText);

            if (shippingText !== '' && !isNaN(shipping)) {
                shippingEl.textContent = 'Rs. ' + format(shipping);
                totalEl.textContent = 'Rs. ' + format(subtotal + shipping);
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
                submitBtn.disabled = false;
            } else {
                shippingEl.textContent = '—';
                totalEl.textContent = '—';
                errorEl.textContent = errorText || 'Delivery charge is not available for this address.';
                errorEl.classList.remove('hidden');
                submitBtn.disabled = true;
            }
        }

        radios.forEach(function (radio) { radio.addEventListener('change', update); });
        update();
    });
</script>
@endpush
