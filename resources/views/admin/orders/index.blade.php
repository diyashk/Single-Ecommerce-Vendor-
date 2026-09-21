@extends('admin.layouts.app')

@section('title', 'Orders')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div class="space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Orders</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">View and manage customer orders.</p>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-success-300 bg-success-50 px-5 py-3.5 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Filters --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6 lg:items-center">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by order number..."
                        class="lg:col-span-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                    <select name="status" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" title="From date"
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                    <input type="date" name="date_to" value="{{ request('date_to') }}" title="To date"
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                    <div class="flex items-center gap-2 lg:col-span-1">
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Filter</button>
                        <a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Reset</a>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-y border-gray-100 dark:border-gray-800">
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Order</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Customer</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Items</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Total</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Payment</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Date</th>
                                <th class="py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse($orders as $order)
                                <tr>
                                    <td class="py-3 text-sm font-medium text-gray-800 dark:text-white/90">#{{ $order->order_number }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $order->user?->name ?? '—' }}<br><span class="text-xs">{{ $order->user?->email }}</span></td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $order->items_count ?? $order->items->count() }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">Rs. {{ number_format($order->total, 2) }}</td>
                                    <td class="py-3">
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="text-sm uppercase text-gray-600 dark:text-gray-300">{{ $order->payment_method }}</span>
                                            <span class="text-xs px-2 py-0.5 rounded-full {{ $order->payment_status === 'paid' ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' : ($order->payment_status === 'failed' || $order->payment_status === 'cancelled' ? 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500' : 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500') }}">{{ $order->payment_status }}</span>
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        @include('admin.partials.order-status-badge', ['status' => $order->status])
                                    </td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center gap-1 rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">No orders found.</td>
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
@endsection
