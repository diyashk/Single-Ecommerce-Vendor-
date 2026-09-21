@extends('admin.layouts.app')

@section('title', 'Customers')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div class="space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Customers</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">View, search and manage your store's customers.</p>
                </div>
            </div>

            @if (session('status'))
                <div class="rounded-2xl border border-success-300 bg-success-50 px-5 py-3.5 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Filters --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                <form method="GET" action="{{ route('admin.customers.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4 lg:items-center">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email or phone..."
                        class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white" />
                    <select name="status" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Blocked</option>
                    </select>
                    <select name="sort" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-black dark:text-white">
                        <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Name A - Z</option>
                        <option value="email" {{ request('sort') === 'email' ? 'selected' : '' }}>Email A - Z</option>
                        <option value="orders" {{ request('sort') === 'orders' ? 'selected' : '' }}>Most Orders</option>
                        <option value="spent" {{ request('sort') === 'spent' ? 'selected' : '' }}>Highest Spent</option>
                    </select>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Filter</button>
                        <a href="{{ route('admin.customers.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">Reset</a>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-y border-gray-100 dark:border-gray-800">
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Customer</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Phone</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Registered</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Orders</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Total Spent</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Status</th>
                                <th class="py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Last Login</th>
                                <th class="py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse($customers as $customer)
                                <tr>
                                    <td class="py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-sm font-semibold text-brand-500 dark:bg-brand-500/15">
                                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90">{{ $customer->name }}</p>
                                                <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $customer->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $customer->phone ?: '—' }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $customer->created_at->format('M d, Y') }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $customer->orders_count }}</td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">Rs. {{ number_format($customer->orders_sum_total, 2) }}</td>
                                    <td class="py-3">
                                        @if($customer->isActive())
                                            <span class="rounded-full bg-success-50 px-2.5 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500">Active</span>
                                        @else
                                            <span class="rounded-full bg-error-50 px-2.5 py-1 text-xs font-medium text-error-700 dark:bg-error-500/15 dark:text-error-500">Blocked</span>
                                        @endif
                                    </td>
                                    <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $customer->last_login_at?->format('M d, Y') ?: '—' }}</td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('admin.customers.show', $customer) }}" class="inline-flex items-center gap-1 rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No customers found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $customers->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
