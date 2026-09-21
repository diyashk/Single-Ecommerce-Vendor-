@extends('admin.layouts.app')

@section('title', 'Customer - ' . $customer->name)

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div class="space-y-6">
            {{-- Header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-xl font-bold text-brand-500 dark:bg-brand-500/15">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ $customer->name }}</h1>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ $customer->email }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if($customer->isActive())
                        <form method="POST" action="{{ route('admin.customers.status', $customer) }}" onsubmit="return confirm('Are you sure you want to block this customer?');">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="blocked" />
                            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-error-500 px-4 py-2.5 text-sm font-medium text-white">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M13.477 14.89A6 6 0 015.11 6.524l8.367 8.368zm1.414-1.414L6.524 5.11a6 6 0 018.367 8.367zM18 10A8 8 0 112 10a8 8 0 0116 0z" clip-rule="evenodd"/></svg>
                                Block Customer
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.customers.status', $customer) }}" onsubmit="return confirm('Are you sure you want to unblock this customer?');">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="active" />
                            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-success-500 px-4 py-2.5 text-sm font-medium text-white">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9.383 3.076A1 1 0 0110 3c.286 0 .557.065.8.169l6.344 2.74c.524.226.856.738.856 1.303v8.576c0 .61-.353 1.164-.908 1.362l-3.722 1.328a6.977 6.977 0 01-2.726.383l-.102.006c-.988.058-1.989.313-2.93.802l-1.88 1.7c-.5.452-1.308.106-1.308-.554V3.924c0-.605.342-1.142.863-1.334l1.878-.735.564-.656c.376-.44.92-.63 1.478-.474zM7.994 17.792l2.104-1.535c.567-.433 1.265-.663 1.98-.69l.21-.013c.681-.01 1.35-.26 1.914-.663l2.745-2.176c.325-.258.247-.666-.074-.8l-6.344-2.74L7.994 6.23v11.562zm7.623-3.12l-.213.17A3.18 3.18 0 0013 14.45h-2.5a.75.75 0 010-1.5H13c.786 0 1.515.294 2.065.826l.134-.108 2.301-.645-.882-2.692V4l-4.568 1.35.182-.604a.75.75 0 011.442.411l.002.005.37 1.33 2.25-.666a.75.75 0 01.956.709v7.995a.75.75 0 01-1.073.68l-5.279-1.975a.75.75 0 01.524-1.407l2.183.855z" clip-rule="evenodd"/></svg>
                                Unblock Customer
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.customers.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Back</a>
                </div>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-success-300 bg-success-50 px-5 py-3.5 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Stats --}}
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                    <span class="block text-sm text-gray-500 dark:text-gray-400">Total Orders</span>
                    <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-white/90">{{ $customer->orders_count }}</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                    <span class="block text-sm text-gray-500 dark:text-gray-400">Total Spending</span>
                    <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-white/90">Rs. {{ number_format($customer->orders_sum_total, 2) }}</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                    <span class="block text-sm text-gray-500 dark:text-gray-400">Account Status</span>
                    @if($customer->isActive())
                        <span class="mt-1 inline-block rounded-full bg-success-50 px-3 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500">Active</span>
                    @else
                        <span class="mt-1 inline-block rounded-full bg-error-50 px-3 py-1 text-xs font-medium text-error-700 dark:bg-error-500/15 dark:text-error-500">Blocked</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                {{-- Personal Information --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6 lg:col-span-1">
                    <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white/90">Personal Information</h3>
                    <dl class="space-y-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500 dark:text-gray-400">Full Name</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90">{{ $customer->name }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500 dark:text-gray-400">Email</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90" style="word-break: break-all">{{ $customer->email }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500 dark:text-gray-400">Phone</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90">{{ $customer->phone ?: '—' }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500 dark:text-gray-400">Address</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90 text-right">{{ $primaryAddress?->full_address ?: '—' }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500 dark:text-gray-400">Registered</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90">{{ $customer->created_at->format('F d, Y') }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500 dark:text-gray-400">Last Login</dt>
                            <dd class="font-medium text-gray-800 dark:text-white/90">{{ $customer->last_login_at?->format('M d, Y H:i') ?: '—' }}</dd>
                        </div>
                    </dl>

                    {{-- Security --}}
                    <div class="mt-6 rounded-xl bg-gray-100 p-4 dark:bg-gray-800">
                        <h4 class="text-sm font-semibold text-gray-800 dark:text-white/90">Security</h4>
                        <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">Password (Encrypted Hash)</p>
                        <code class="mt-1 block rounded-lg bg-white px-3 py-2 text-xs text-gray-700 dark:bg-black dark:text-gray-300" style="word-break: break-all">{{ $customer->password }}</code>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">Stored as a one-way hash. The original password cannot be recovered.</p>
                    </div>
                </div>

                {{-- Order History --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6 xl:col-span-2">
                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Order History</h3>
                        <form method="GET" action="{{ route('admin.customers.show', $customer) }}" class="flex items-center gap-2">
                            <label for="order_sort" class="text-sm text-gray-500 dark:text-gray-400">Sort:</label>
                            <select name="order_sort" onchange="this.form.submit()" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                                <option value="latest" {{ request('order_sort', 'latest') === 'latest' ? 'selected' : '' }}>Latest First</option>
                                <option value="oldest" {{ request('order_sort') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            </select>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-y border-gray-100 dark:border-gray-800">
                                    <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Order</th>
                                    <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Date</th>
                                    <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Products</th>
                                    <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Qty</th>
                                    <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Total</th>
                                    <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Location</th>
                                    <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                                    <th class="py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @forelse($orders as $order)
                                    <tr>
                                        <td class="py-3 text-sm font-medium text-gray-800 dark:text-white/90">#{{ $order->order_number }}</td>
                                        <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="py-3">
                                            <p class="truncate text-sm text-gray-500 dark:text-gray-400">{{ $order->items->pluck('product.name')->whereNotNull()->implode(', ') ?: '—' }}</p>
                                        </td>
                                        <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $order->items->sum('quantity') }}</td>
                                        <td class="py-3 text-sm text-gray-500 dark:text-gray-400">Rs. {{ number_format($order->total, 2) }}</td>
                                        <td class="py-3">
                                            <p class="max-w-[220px] truncate text-sm text-gray-500 dark:text-gray-400" title="{{ $order->shipping_address }}">{{ $order->shipping_address ?: '—' }}</p>
                                        </td>
                                        <td class="py-3">@include('admin.partials.order-status-badge', ['status' => $order->status])</td>
                                        <td class="py-3 text-right">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1 rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                                Details
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                            No orders found for this customer.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
