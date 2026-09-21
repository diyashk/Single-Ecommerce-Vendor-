@extends('customer.layouts.app')

@section('title', 'Order #' . $order->order_number)

@section('content')
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">

        {{-- Breadcrumb --}}
        <nav class="mb-8">
            <ol class="flex items-center space-x-2 text-sm text-charcoal-light">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-gold transition-colors duration-200">Home</a>
                </li>
                <li class="text-border">/</li>
                <li>
                    <a href="{{ route('customer.orders') }}" class="hover:text-gold transition-colors duration-200">Orders</a>
                </li>
                <li class="text-border">/</li>
                <li class="text-charcoal font-medium">#{{ $order->order_number }}</li>
            </ol>
        </nav>

        {{-- Order Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-charcoal font-serif">
                    Order #{{ $order->order_number }}
                </h1>
                <p class="mt-2 text-charcoal-light">
                    Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}
                </p>
            </div>
            <div class="flex items-center gap-4">
            @php
                $statusStyles = [
                    'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
                    'confirmed' => 'bg-sky-50 text-sky-700 border border-sky-200',
                    'preparing' => 'bg-purple-50 text-purple-700 border border-purple-200',
                    'out_for_delivery' => 'bg-orange-50 text-orange-700 border border-orange-200',
                    'completed' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                    'cancelled' => 'bg-red-50 text-red-700 border border-red-200',
                ];
            @endphp
            <span
                class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold tracking-wide {{ $statusStyles[$order->status] ?? 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                {{ $order->status_label }}
            </span>


        @php
            $canPay = $order->payment_status !== 'paid' && !in_array($order->status, ['cancelled', 'completed']);
            $payGateways = match ($order->payment_method) {
                'esewa' => ['esewa'],
                'khalti' => ['khalti'],
                default => ['esewa', 'khalti'],
            };
        @endphp

        @if ($canPay)
            <div class="mb-0 flex justify-end gap-7 relative">
                <div class="relative">
                    <button type="button" class="btn-primary"
                        onclick="document.getElementById('payment-options').classList.toggle('hidden')">
                        Pay Now
                    </button>
                </div>
                <div id="payment-options"
                    class="hidden flex-row absolute right-0 top-full mt-2 w-52 rounded-xl border border-gray-200 bg-white shadow-lg shadow-gray-200/60 z-50 overflow-hidden">
                    @if (in_array('esewa', $payGateways))
                        <a href="{{ route('customer.esewa.pay', $order) }}" class="btn-primary m-2">
                            Pay Now{{ $order->payment_method === 'cod' ? ' with eSewa' : '' }}
                        </a>
                    @endif
                    @if (in_array('khalti', $payGateways))
                        <a href="{{ route('customer.khalti.pay', $order) }}" class="btn-primary m-2">
                            Pay Now{{ $order->payment_method === 'cod' ? ' with Khalti' : '' }}
                        </a>
                    @endif
                </div>
            </div>
        @endif
        </div>
        </div>
        <div class="mb-10 flex justify-end gap-7 relative">
            @if (settings('order_cancellation') === '1' && in_array($order->status, ['pending', 'confirmed']))
                <div class="mb-0 flex justify-end">
                    <form method="POST" action="{{ route('customer.orders.cancel', $order) }}"
                        onsubmit="return confirm('Are you sure you want to cancel this order?');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-outline text-sm text-red-600 rounded-2xl py-3 px-5 border-2 border-[#C29B67] hover:border-red-600 transition-colors duration-200">
                            Cancel Order
                        </button>
                    </form>
                </div>
            @endif

            @if ($order->invoice_number)
                <div class="mb-10 flex justify-end gap-3">
                    <a href="{{ route('customer.orders.invoice', $order) }}" class="btn-primary">
                        View Invoice
                    </a>

                </div>
            @endif
        </div>
        {{-- ═══════════════════════════════════════════════════════════
             ORDER TRACKING TIMELINE
        ═══════════════════════════════════════════════════════════ --}}
        <div class="card p-6 md:p-8 mb-8">
            <h2 class="text-sm font-semibold text-charcoal mb-8 uppercase tracking-widest font-heading">
                Order Tracking
            </h2>

            @php
                $trackingSteps = [
                    'ordered' => 'Ordered',
                    'confirmed' => 'Confirmed',
                    'preparing' => 'Preparing',
                    'shipped' => 'Shipped',
                    'out_for_delivery' => 'Out for Delivery',
                    'delivered' => 'Delivered',
                ];

                $stepKeys = array_keys($trackingSteps);
                $currentStatus = $order->status;

                // Map order status to tracking step index
                $statusToStep = [
                    'pending' => 'ordered',
                    'confirmed' => 'confirmed',
                    'preparing' => 'preparing',
                    'shipped' => 'shipped',
                    'out_for_delivery' => 'out_for_delivery',
                    'completed' => 'delivered',
                ];

                $currentStep = $statusToStep[$currentStatus] ?? null;
                $currentIndex = $currentStep ? array_search($currentStep, $stepKeys) : -1;
            @endphp

            {{-- Horizontal Timeline --}}
            <div class="hidden md:flex items-start justify-between relative">
                @foreach ($trackingSteps as $key => $label)
                    @php
                        $index = array_search($key, $stepKeys);
                        $isCompleted = $index < $currentIndex;
                        $isCurrent = $index === $currentIndex;
                        $isFuture = $index > $currentIndex;
                    @endphp

                    <div class="flex-1 flex flex-col items-center relative z-10">
                        {{-- Circle --}}
                        <div class="relative">
                            @if ($isCompleted)
                                {{-- Completed: solid gold circle with checkmark --}}
                                <div
                                    class="w-12 h-12 rounded-full bg-gold flex items-center justify-center shadow-md shadow-gold/20">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                </div>
                            @elseif($isCurrent)
                                {{-- Current: gold outlined circle with pulse --}}
                                <div
                                    class="w-12 h-12 rounded-full border-3 border-gold bg-dark-100 flex items-center justify-center shadow-md shadow-gold/10 relative">
                                    <div class="w-3 h-3 rounded-full bg-gold"></div>
                                    <div class="absolute inset-0 rounded-full border-2 border-gold animate-ping opacity-20">
                                    </div>
                                </div>
                            @else
                                {{-- Future: gray circle --}}
                                <div
                                    class="w-12 h-12 rounded-full bg-dark-100 border-2 border-border flex items-center justify-center">
                                    <div class="w-2.5 h-2.5 rounded-full bg-border"></div>
                                </div>
                            @endif
                        </div>

                        {{-- Label --}}
                        <p
                            class="mt-3 text-xs font-semibold text-center tracking-wide
                            {{ $isCompleted ? 'text-gold' : ($isCurrent ? 'text-charcoal' : 'text-charcoal-light') }}">
                            {{ $label }}
                        </p>
                    </div>

                    {{-- Connecting Line (not after last step) --}}
                    @if (!$loop->last)
                        @php
                            $nextIndex = $index + 1;
                            $lineCompleted = $nextIndex <= $currentIndex;
                        @endphp
                        <div class="flex-1 flex items-center pt-6 px-0 z-0">
                            <div class="w-full h-0.5 {{ $lineCompleted ? 'bg-gold' : 'bg-border' }}"></div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Mobile Timeline (Vertical) --}}
            <div class="md:hidden space-y-0">
                @foreach ($trackingSteps as $key => $label)
                    @php
                        $index = array_search($key, $stepKeys);
                        $isCompleted = $index < $currentIndex;
                        $isCurrent = $index === $currentIndex;
                        $isFuture = $index > $currentIndex;
                        $isLast = $loop->last;
                    @endphp
                    <div class="flex gap-4">
                        {{-- Circle + Vertical Line --}}
                        <div class="flex flex-col items-center">
                            @if ($isCompleted)
                                <div
                                    class="w-10 h-10 rounded-full bg-gold flex items-center justify-center shadow-md shadow-gold/20 flex-shrink-0">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.5"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                </div>
                            @elseif($isCurrent)
                                <div
                                    class="w-10 h-10 rounded-full border-[3px] border-gold bg-dark-100 flex items-center justify-center flex-shrink-0 relative">
                                    <div class="w-2.5 h-2.5 rounded-full bg-gold"></div>
                                </div>
                            @else
                                <div
                                    class="w-10 h-10 rounded-full bg-dark-100 border-2 border-border flex items-center justify-center flex-shrink-0">
                                    <div class="w-2 h-2 rounded-full bg-border"></div>
                                </div>
                            @endif
                            @if (!$isLast)
                                <div class="w-0.5 flex-1 min-h-[2rem] {{ $isCompleted ? 'bg-gold' : 'bg-border' }}"></div>
                            @endif
                        </div>
                        {{-- Label --}}
                        <div class="pb-8 pt-2">
                            <p
                                class="text-sm font-semibold
                                {{ $isCompleted ? 'text-gold' : ($isCurrent ? 'text-charcoal' : 'text-charcoal-light') }}">
                                {{ $label }}
                            </p>
                            @if ($isCurrent)
                                <p class="text-xs text-charcoal-light mt-0.5">Current step</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             NCM DELIVERY STATUS
        ═══════════════════════════════════════════════════════════ --}}
        @if ($order->ncm_order_id)
            <div class="card p-6 md:p-8 mb-8">
                <div class="flex items-center justify-between gap-4 flex-wrap">
                    <h2 class="text-sm font-semibold text-charcoal uppercase tracking-widest font-heading">
                        NCM Delivery Status
                    </h2>
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold tracking-wide {{ $order->ncm_status === 'Delivered' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($order->ncm_status === 'Cancelled' || $order->ncm_status === 'failed' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                        {{ $order->ncm_status_label ?? $order->ncm_status }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-charcoal-light">Live status from Nepal Can Move for shipment
                    {{ $order->ncm_order_id }}.</p>

                <div class="mt-6 md:hidden space-y-0">
                    @foreach ($order->ncmTimeline() as $key => $step)
                        <div class="flex gap-4">
                            <div class="flex flex-col items-center">
                                @if ($step['completed'])
                                    <div
                                        class="w-10 h-10 rounded-full bg-gold flex items-center justify-center shadow-md shadow-gold/20 flex-shrink-0">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                            stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    </div>
                                @elseif($step['current'])
                                    <div
                                        class="w-10 h-10 rounded-full border-[3px] border-gold bg-dark-100 flex items-center justify-center flex-shrink-0">
                                        <div class="w-2.5 h-2.5 rounded-full bg-gold"></div>
                                    </div>
                                @else
                                    <div
                                        class="w-10 h-10 rounded-full bg-dark-100 border-2 border-border flex items-center justify-center flex-shrink-0">
                                        <div class="w-2 h-2 rounded-full bg-border"></div>
                                    </div>
                                @endif
                                @if (!$loop->last)
                                    <div
                                        class="w-0.5 flex-1 min-h-[2rem] {{ $step['completed'] ? 'bg-gold' : 'bg-border' }}">
                                    </div>
                                @endif
                            </div>
                            <div class="pb-8 pt-2">
                                <p
                                    class="text-sm font-semibold {{ $step['completed'] ? 'text-gold' : ($step['current'] ? 'text-charcoal' : 'text-charcoal-light') }}">
                                    {{ $step['label'] }}
                                </p>
                                @if ($step['current'])
                                    <p class="text-xs text-charcoal-light mt-0.5">Current step</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="hidden md:grid grid-cols-5 gap-2 mt-8">
                    @foreach ($order->ncmTimeline() as $step)
                        <div class="flex flex-col items-center text-center">
                            @if ($step['completed'])
                                <div
                                    class="w-10 h-10 rounded-full bg-gold flex items-center justify-center shadow-md shadow-gold/20">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                        stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                </div>
                            @elseif($step['current'])
                                <div
                                    class="w-10 h-10 rounded-full border-3 border-gold bg-dark-100 flex items-center justify-center">
                                    <div class="w-2.5 h-2.5 rounded-full bg-gold"></div>
                                </div>
                            @else
                                <div
                                    class="w-10 h-10 rounded-full bg-dark-100 border-2 border-border flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-border"></div>
                                </div>
                            @endif
                            <p
                                class="mt-2 text-xs font-semibold {{ $step['completed'] ? 'text-gold' : ($step['current'] ? 'text-charcoal' : 'text-charcoal-light') }}">
                                {{ $step['label'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════
             ORDER ITEMS
        ═══════════════════════════════════════════════════════════ --}}
        <div class="card overflow-hidden mb-8">
            <div class="px-6 md:px-8 py-5 border-b border-border">
                <h2 class="text-sm font-semibold text-charcoal uppercase tracking-widest font-heading">
                    Order Items
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-dark-100/50">
                        <tr>
                            <th
                                class="text-left px-6 md:px-8 py-4 font-semibold text-charcoal-light uppercase tracking-wide text-xs">
                                Product</th>
                            <th
                                class="text-left px-6 py-4 font-semibold text-charcoal-light uppercase tracking-wide text-xs">
                                Price</th>
                            <th
                                class="text-left px-6 py-4 font-semibold text-charcoal-light uppercase tracking-wide text-xs">
                                Qty</th>
                            <th
                                class="text-right px-6 md:px-8 py-4 font-semibold text-charcoal-light uppercase tracking-wide text-xs">
                                Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($order->items as $item)
                            <tr class="hover:bg-dark-100/30 transition-colors duration-150">
                                <td class="px-6 md:px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ product_image($item->product) }}"
                                            alt="{{ $item->product->name ?? 'Product' }}"
                                            class="w-14 h-14 rounded-xl object-cover shadow-sm">
                                        <div>
                                            <span
                                                class="font-semibold text-charcoal block">{{ $item->product->name ?? 'Product' }}</span>
                                            @if (isset($item->product->category->name))
                                                <span
                                                    class="text-xs text-charcoal-light uppercase tracking-wider">{{ $item->product->category->name }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-charcoal-light">Rs. {{ number_format($item->price) }}</td>
                                <td class="px-6 py-5 text-charcoal-light">{{ $item->quantity }}</td>
                                <td class="px-6 md:px-8 py-5 text-right font-bold text-charcoal">Rs.
                                    {{ number_format($item->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             ORDER SUMMARY + SHIPPING DETAILS
        ═══════════════════════════════════════════════════════════ --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">

            {{-- Order Summary --}}
            <div class="card p-6 md:p-8">
                <h2 class="text-sm font-semibold text-charcoal mb-6 uppercase tracking-widest font-heading">
                    Order Summary
                </h2>
                <div class="space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-charcoal-light">Subtotal</span>
                        <span class="font-medium text-charcoal">Rs.
                            {{ number_format($order->items->sum('subtotal')) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-charcoal-light">NCM Delivery Charge</span>
                        <span class="font-medium text-charcoal">Rs. {{ number_format($order->shipping ?? 0) }}</span>
                    </div>

                    <div class="divider my-4"></div>

                    <div class="flex justify-between">
                        <span class="text-base font-bold text-charcoal">Total</span>
                        <span class="text-xl font-bold text-gold font-heading">Rs.
                            {{ number_format($order->total) }}</span>
                    </div>

                    <div class="divider my-4"></div>

                    <div class="flex justify-between text-sm">
                        <span class="text-charcoal-light">Payment Method</span>
                        <span class="font-medium text-charcoal uppercase">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-charcoal-light">Payment Status</span>
                        @if ($order->payment_status === 'paid')
                            <span class="font-medium text-emerald-600 uppercase">Paid</span>
                        @elseif($order->payment_status === 'unpaid')
                            <span class="font-medium text-amber-600 uppercase">Unpaid</span>
                        @elseif($order->payment_status === 'failed')
                            <span class="font-medium text-red-600 uppercase">Failed</span>
                        @elseif($order->payment_status === 'cancelled')
                            <span class="font-medium text-red-600 uppercase">Cancelled</span>
                        @else
                            <span class="font-medium text-amber-600 uppercase">{{ $order->payment_status }}</span>
                        @endif
                    </div>
                    @if ($order->esewa_ref_id)
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal-light">eSewa Ref</span>
                            <span class="font-medium text-charcoal">{{ $order->esewa_ref_id }}</span>
                        </div>
                    @endif
                    @if ($order->khalti_tidx)
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal-light">Khalti Transaction ID</span>
                            <span class="font-medium text-charcoal">{{ $order->khalti_tidx }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Shipping Details --}}
            <div class="card p-6 md:p-8" x-data="{ editLocation: false, editPhone: false }">
                <h2 class="text-sm font-semibold text-charcoal mb-6 uppercase tracking-widest font-heading">
                    Shipping Details
                </h2>

                @php
                    $editableOrder = !in_array($order->status, ['cancelled', 'completed']);
                    $locationLocked = $order->ncm_order_id !== null;
                @endphp

                <div class="space-y-4">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-xs text-charcoal-light uppercase tracking-wider mb-1">Address</p>
                            @if ($editableOrder && !$locationLocked)
                                <button type="button" @click="editLocation = !editLocation"
                                    class="text-xs font-semibold text-gold hover:text-gold/80 transition-colors duration-200">
                                    <span x-show="!editLocation">Edit Location</span>
                                    <span x-show="editLocation" x-cloak>Cancel</span>
                                </button>
                            @elseif($editableOrder && $locationLocked)
                                <span class="text-xs font-semibold text-charcoal-light"
                                    title="The NCM shipment for this order has already been created.">
                                    Location Locked
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-charcoal font-medium">{{ $order->shipping_address }}</p>

                        @if ($editableOrder && !$locationLocked)
                            <form method="POST" action="{{ route('customer.orders.location', $order) }}"
                                x-show="editLocation" x-cloak class="mt-4 space-y-4 rounded-xl bg-dark-100/60 p-4">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label for="shipping_address"
                                        class="block text-sm font-medium text-charcoal mb-1.5">Address</label>
                                    <textarea name="shipping_address" id="shipping_address" rows="2" class="input-field" required>{{ old('shipping_address', $order->shipping_address) }}</textarea>
                                    @error('shipping_address')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="city" class="block text-sm font-medium text-charcoal mb-1.5">City
                                            / Municipality</label>
                                        <input type="text" name="city" id="city"
                                            value="{{ old('city', $order->city) }}" class="input-field" required>
                                        @error('city')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="country"
                                            class="block text-sm font-medium text-charcoal mb-1.5">Country</label>
                                        <input type="text" name="country" id="country"
                                            value="{{ old('country', $order->country) }}" class="input-field" required>
                                        @error('country')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <p class="text-xs text-charcoal-light">The NCM delivery branch will be recalculated from
                                    the updated location. The delivery charge stays as charged at checkout.</p>
                                <button type="submit" class="btn-primary text-sm">Save Location</button>
                            </form>
                        @elseif($editableOrder && $locationLocked)
                            <p class="mt-2 text-xs text-charcoal-light">The delivery location cannot be changed because the
                                NCM shipment for this order has already been created.</p>
                        @endif
                    </div>
                    @if ($order->city || $order->country)
                        <div>
                            <p class="text-xs text-charcoal-light uppercase tracking-wider mb-1">Delivery Location</p>
                            <p class="text-sm text-charcoal font-medium">
                                {{ trim(implode(', ', array_filter([$order->city, $order->country]))) }}
                            </p>
                        </div>
                    @endif
                    @if ($order->ncm_to_branch)
                        <div>
                            <p class="text-xs text-charcoal-light uppercase tracking-wider mb-1">NCM Delivery Branch</p>
                            <p class="text-sm text-charcoal font-medium">{{ $order->ncm_to_branch }}</p>
                        </div>
                    @endif
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-xs text-charcoal-light uppercase tracking-wider mb-1">Phone</p>
                            @if ($editableOrder)
                                <button type="button" @click="editPhone = !editPhone"
                                    class="text-xs font-semibold text-gold hover:text-gold/80 transition-colors duration-200">
                                    <span x-show="!editPhone">Edit Phone</span>
                                    <span x-show="editPhone" x-cloak>Cancel</span>
                                </button>
                            @endif
                        </div>
                        <p class="text-sm text-charcoal font-medium">{{ $order->phone }}</p>

                        @if ($editableOrder)
                            <form method="POST" action="{{ route('customer.orders.phone', $order) }}"
                                x-show="editPhone" x-cloak class="mt-4 space-y-4 rounded-xl bg-dark-100/60 p-4">
                                @csrf
                                @method('PATCH')
                                <div class="grid grid-cols-3 gap-3">
                                    <div>
                                        <label for="phone_country_code"
                                            class="block text-sm font-medium text-charcoal mb-1.5">Code</label>
                                        <input type="text" name="phone_country_code" id="phone_country_code"
                                            value="{{ old('phone_country_code', $order->phone_country_code) }}"
                                            class="input-field" required>
                                        @error('phone_country_code')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="col-span-2">
                                        <label for="phone"
                                            class="block text-sm font-medium text-charcoal mb-1.5">Phone</label>
                                        <input type="text" name="phone" id="phone"
                                            value="{{ old('phone', preg_replace('/[^0-9]/', '', str_replace($order->phone_country_code, '', $order->phone))) }}"
                                            class="input-field" required>
                                        @error('phone')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <p class="text-xs text-charcoal-light">This number is used for delivery contact and NCM
                                    shipment.</p>
                                <button type="submit" class="btn-primary text-sm">Save Number</button>
                            </form>
                        @endif
                    </div>
                    @if ($order->notes)
                        <div>
                            <p class="text-xs text-charcoal-light uppercase tracking-wider mb-1">Notes</p>
                            <p class="text-sm text-charcoal font-medium">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- Back to Orders --}}
        <a href="{{ route('customer.orders') }}" class="btn-ghost inline-flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Orders
        </a>

    </div>
@endsection
