@extends('admin.layouts.app')

@section('title', 'Order Details')

@section('content')
    <div class="p-4 mx-auto max-w-5xl md:p-6">
        <div class="space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Order #{{ $order->order_number }}</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Placed on {{ $order->created_at->format('M d, Y H:i') }}</p>
                </div>
                <div class="flex gap-3">
                    @if($order->invoice_number)
                        <a href="{{ route('admin.orders.invoice', $order) }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                            View Invoice
                        </a>
                        <a href="{{ route('admin.orders.invoice-download', $order) }}" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                            Download Invoice
                        </a>
                    @endif
                    <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                        &larr; Back to Orders
                    </a>
                </div>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-success-300 bg-success-50 px-5 py-3.5 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-2xl border border-error-300 bg-error-50 px-5 py-3.5 text-sm font-medium text-error-700 dark:border-error-500 dark:bg-error-500/15 dark:text-error-500">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Order Items --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Order Items</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-y border-gray-100 dark:border-gray-800 text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                <th class="py-3">Product</th>
                                <th class="py-3">Price</th>
                                <th class="py-3">Qty</th>
                                <th class="py-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="py-3 text-sm font-medium text-gray-800 dark:text-white/90">
                                        {{ $item->product?->name ?? 'Product #' . $item->product_id }}
                                    </td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">Rs. {{ number_format($item->price, 2) }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $item->quantity }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">Rs. {{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex flex-col items-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <div class="flex w-full max-w-xs items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Subtotal</span>
                        <span class="text-gray-700 dark:text-gray-300">Rs. {{ number_format($order->items->sum('subtotal'), 2) }}</span>
                    </div>
                    <div class="flex w-full max-w-xs items-center justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">NCM Delivery Charge</span>
                        <span class="text-gray-700 dark:text-gray-300">Rs. {{ number_format((float) $order->shipping, 2) }}</span>
                    </div>
                    <div class="flex w-full max-w-xs items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Order Total</span>
                        <span class="text-lg font-bold text-gray-800 dark:text-white/90">Rs. {{ number_format($order->total, 2) }}</span>
                    </div>
                    <div class="flex w-full max-w-xs items-center justify-between border-t border-gray-100 pt-3 dark:border-gray-800">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Payment Status</span>
                        <span class="text-sm font-medium {{ $order->payment_status === 'paid' ? 'text-success-700 dark:text-success-500' : ($order->payment_status === 'failed' || $order->payment_status === 'cancelled' ? 'text-error-700 dark:text-error-500' : 'text-warning-700 dark:text-warning-500') }}">{{ $order->payment_status_label }}</span>
                    </div>
                </div>
            </div>

            {{-- Customer & Delivery Info --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Customer & Delivery</h3>
                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Customer Name</span>
                        <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">{{ $order->user?->name ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Email</span>
                        <span class="mt-1 block text-sm text-gray-800 dark:text-white/90" style="word-break: break-all">{{ $order->user?->email ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Phone</span>
                        <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">{{ $order->phone ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Order Date</span>
                        <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">{{ $order->created_at->format('M d, Y H:i') }}</span>
                    </div>
                </div>
            </div>

            {{-- Customer Location --}}
            <div class="rounded-2xl border border-brand-100 bg-brand-50/50 p-6 dark:border-brand-500/30 dark:bg-brand-500/10">
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800 dark:text-white/90">
                    <svg class="h-5 w-5 text-brand-500" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                    </svg>
                    Customer Location
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-gray-700 dark:text-gray-300">
                    {{ $order->shipping_address ?? 'No location was provided for this order.' }}
                </p>
                @if ($order->city || $order->country)
                    <p class="mt-2 text-xs font-medium text-gray-600 dark:text-gray-400">
                        {{ trim(implode(', ', array_filter([$order->city, $order->country]))) }}
                    </p>
                @endif
                @if ($order->notes)
                    <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">Delivery note: {{ $order->notes }}</p>
                @endif
            </div>

            {{-- NCM Courier --}}
            <div class="rounded-2xl border border-brand-100 bg-white p-6 dark:border-brand-500/30 dark:bg-white/[0.03]">
                <h3 class="flex items-center gap-2 text-lg font-semibold text-gray-800 dark:text-white/90">
                    <svg class="h-5 w-5 text-brand-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M1 3h15a1 1 0 011 1v5h3l3 4v5a1 1 0 01-1 1h-2.17a3 3 0 01-5.66 0H9.83a3 3 0 01-5.66 0H1a1 1 0 01-1-1V4a1 1 0 011-1zm5 15.5a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM18 9l2.07 2.76L15 14v-5h3zm.25 9.5a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM1 4v2h2V4H1z"/>
                    </svg>
                    NCM Courier
                    @if(settings('ncm_enabled') !== '1')
                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-500 dark:bg-gray-800 dark:text-gray-400">Disabled in settings</span>
                    @endif
                </h3>
                <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">Track and manage the Nepal Can Move shipment for this order.</p>
                @if(settings('shop_location'))
                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        Shop location: <span class="font-medium text-gray-700 dark:text-gray-300">{{ settings('shop_location') }}</span>
                        @if($order->ncm_from_branch)
                            &middot; Pickup branch: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $order->ncm_from_branch }}</span>
                        @endif
                    </p>
                @endif

                @if($ncmError && ! empty($ncmError))
                    <div class="mt-4 rounded-xl border border-error-200 bg-error-50 px-4 py-3 dark:border-error-500/30 dark:bg-error-500/10">
                        <p class="text-sm font-semibold text-error-700 dark:text-error-500">Could not reach the NCM portal.</p>
                        <p class="mt-1 break-words text-xs text-error-600 dark:text-error-400">{{ $ncmError }}</p>
                        <p class="mt-1 text-xs text-error-600/80 dark:text-error-400/80">Verify the NCM API token and base URL in the store settings, then retry.</p>
                    </div>
                @endif

                @if ($order->ncm_order_id)
                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div>
                            <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">NCM Order ID</span>
                            <span class="mt-1 block text-sm font-medium text-gray-800 dark:text-white/90">{{ $order->ncm_order_id }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">NCM Status</span>
                            <span class="mt-1 block text-sm font-medium {{ $order->ncm_status === 'Delivered' ? 'text-success-700 dark:text-success-500' : ($order->ncm_status === 'failed' || $order->ncm_status === 'Cancelled' ? 'text-error-700 dark:text-error-500' : 'text-brand-700 dark:text-brand-500') }}">{{ $order->ncm_status_label ?? $order->ncm_status }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Delivery Charge</span>
                            <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">Rs. {{ number_format((float) $order->ncm_delivery_charge ?? 0, 2) }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">From Branch</span>
                            <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">{{ $order->ncm_from_branch ?? '—' }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">To Branch</span>
                            <span class="mt-1 block text-sm text-gray-800 dark:text-white/90">{{ $order->ncm_to_branch ?? '—' }}</span>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-5 border-t border-gray-100 pt-5 dark:border-gray-800 lg:grid-cols-2">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <form method="POST" action="{{ route('admin.orders.ncm.refresh', $order) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Refresh Status</button>
                                </form>
                                <a href="{{ route('admin.orders.ncm.track', $order) }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Track</a>
                                <a href="{{ route('admin.orders.ncm.label', $order) }}" target="_blank" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Print Label</a>
                            </div>

                            <div class="mt-4">
                                <form method="POST" action="{{ route('admin.orders.ncm.comment', $order) }}" class="flex flex-col gap-2 sm:flex-row">
                                    @csrf
                                    <input type="text" name="comment" placeholder="Add an NCM comment..." required maxlength="500"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none sm:max-w-sm dark:border-gray-700 dark:bg-black dark:text-white" />
                                    <button type="submit" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Add Comment</button>
                                </form>
                            </div>
                        </div>

                        @php
                            $actionable = in_array($order->ncm_status, ['Arrived', 'Pickup Complete', 'Returned to Warehouse']);
                            $exchangable = $order->ncm_status === 'Delivered';
                            $redirectBranchId = collect($ncmBranches)->first(function ($branch) use ($order) {
                                return $branch['name'] === $order->ncm_to_branch;
                            })['id'] ?? null;
                        @endphp

                        <div class="space-y-4">
                            @if($actionable)
                                <div>
                                    <form method="POST" action="{{ route('admin.orders.ncm.return', $order) }}" class="flex flex-col gap-2 sm:flex-row">
                                        @csrf
                                        <input type="text" name="reason" placeholder="Return reason (optional)" maxlength="500"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none sm:max-w-sm dark:border-gray-700 dark:bg-black dark:text-white" />
                                        <button type="submit" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Request Return</button>
                                    </form>
                                    <p class="mt-1 text-xs text-gray-400">Available while status is Arrived, Pickup Complete or Returned to Warehouse.</p>
                                </div>

                                <form method="POST" action="{{ route('admin.orders.ncm.redirect', $order) }}" class="grid grid-cols-1 gap-2 md:grid-cols-2">
                                    @csrf
                                    <input type="text" name="name" value="{{ $order->user?->name }}" placeholder="Recipient name" required maxlength="191"
                                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                    <input type="text" name="phone" value="{{ $order->phone }}" placeholder="Recipient phone" required maxlength="20"
                                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                                    <input type="text" name="address" value="{{ $order->shipping_address }}" placeholder="New delivery address" required maxlength="500"
                                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none md:col-span-2 dark:border-gray-700 dark:bg-black dark:text-white" />
                                    <select name="destination_branch" required
                                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none md:col-span-2 dark:border-gray-700 dark:bg-black dark:text-white">
                                        <option value="">Select destination branch</option>
                                        @foreach($ncmBranches as $branch)
                                            <option value="{{ $branch['id'] }}" {{ (string) $redirectBranchId === (string) $branch['id'] ? 'selected' : '' }}>
                                                {{ $branch['name'] }}@if($branch['district']) ({{ $branch['district'] }})@endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 md:col-span-2">Redirect Shipment</button>
                                </form>
                            @elseif($exchangable)
                                <form method="POST" action="{{ route('admin.orders.ncm.exchange', $order) }}" onsubmit="return confirm('Create an exchange order for this delivered shipment?')">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">Create Exchange Order</button>
                                </form>
                                <p class="text-xs text-gray-400">Exchange orders are available once the delivery is completed.</p>
                            @else
                                <p class="text-xs text-gray-400">Return, redirect and exchange options become available based on the current NCM status.</p>
                            @endif
                        </div>
                    </div>
                @else
                    @php
                        $ncmDestinationResolved = ! empty($ncmDestination['name']);
                    @endphp
                    <form method="POST" action="{{ route('admin.orders.ncm.shipment', $order) }}" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-3"
                        onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').textContent = 'Creating NCM shipment...';">
                        @csrf
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">From (pickup) branch</label>
                            <select name="from_branch"
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                                <option value="">Select pickup branch</option>
                                @foreach($ncmBranches as $branch)
                                    <option value="{{ $branch['name'] }}" {{ ($order->ncm_from_branch ?: settings('ncm_from_branch')) === $branch['name'] ? 'selected' : '' }}>
                                        {{ $branch['name'] }}@if($branch['district']) ({{ $branch['district'] }})@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">To (destination) branch</label>
                            <div class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 text-sm font-medium text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                                @if($ncmDestinationResolved)
                                    {{ $ncmDestination['name'] }}@if(! empty($ncmDestination['district'])) ({{ $ncmDestination['district'] }})@endif
                                @else
                                    Destination branch could not be determined
                                @endif
                            </div>
                            @unless($ncmDestinationResolved)
                                <p class="mt-1.5 text-xs text-warning-700 dark:text-warning-500">
                                    Destination branch is resolved automatically from the customer delivery location. Update the delivery address before creating the shipment.
                                </p>
                            @endunless
                        </div>
                        <div class="md:self-end">
                            <button type="submit" {{ $ncmDestinationResolved ? '' : 'disabled' }}
                                class="w-full rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600 disabled:cursor-not-allowed disabled:opacity-50 md:w-auto">Create / Retry NCM Shipment</button>
                        </div>
                    </form>
                    @if(empty($ncmBranches))
                        <p class="mt-2 text-xs text-warning-700 dark:text-warning-500">
                            Could not load NCM branches from the API{{ $ncmError ? ' ('.$ncmError.')' : '' }}. The pickup branch will fall back to the branch saved on the order or store settings.
                        </p>
                    @endif
                @endif

                @if(session('ncmTrack'))
                    <div class="mt-5 rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900">
                        <p class="text-sm font-semibold text-gray-800 dark:text-white/90">NCM Tracking</p>
                        @if(isset(session('ncmTrack')['history']) && count(session('ncmTrack')['history']) > 0)
                            <ul class="mt-3 space-y-2">
                                @foreach(session('ncmTrack')['history'] as $step)
                                    <li class="flex items-center justify-between gap-4 text-sm">
                                        <span class="font-medium text-gray-800 dark:text-white/90">{{ $step['status'] }}</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $step['added_time'] ? date('M d, Y H:i', strtotime($step['added_time'])) : '' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">No status history returned by NCM.</p>
                        @endif
                        @if(isset(session('ncmTrack')['comments']) && count(session('ncmTrack')['comments']) > 0)
                            <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Comments</p>
                            <ul class="mt-2 space-y-1 text-sm text-gray-700 dark:text-gray-300">
                                @foreach(session('ncmTrack')['comments'] as $comment)
                                    <li>{{ is_array($comment) ? ($comment['text'] ?? json_encode($comment)) : $comment }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif

                @if(session('ncmLabel'))
                    <div class="mt-5 rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900">
                        <p class="text-sm font-semibold text-gray-800 dark:text-white/90">NCM Label</p>
                        <pre class="mt-2 overflow-x-auto text-xs text-gray-600 dark:text-gray-400">{{ json_encode(session('ncmLabel'), JSON_PRETTY_PRINT) }}</pre>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
