@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <div class="space-y-6">
            {{-- Page Heading --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Dashboard</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Welcome back, {{ auth()->user()->name }}. Here is an overview of your store.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z"/></svg>
                        Add Product
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/5">
                        View Orders
                    </a>
                </div>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="rounded-2xl border border-success-300 bg-success-50 px-5 py-3.5 text-sm font-medium text-success-700 dark:border-success-500 dark:bg-success-500/15 dark:text-success-500">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Primary Stat Cards --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 xl:grid-cols-5">
                @php
                    $primaryCards = [
                        ['label' => 'Total Revenue', 'value' => 'Rs. ' . number_format($totalRevenue, 0), 'desc' => 'All time sales', 'icon' => 'cart', 'tone' => 'brand', 'link' => route('admin.orders.index')],
                        ['label' => "Today's Sales", 'value' => 'Rs. ' . number_format($todaySalesAmount, 0), 'desc' => $todaySalesCount . ' sale(s) today', 'icon' => 'bag', 'tone' => 'success', 'link' => route('admin.orders.index')],
                        ['label' => 'Monthly Sales', 'value' => 'Rs. ' . number_format($monthlySalesAmount, 0), 'desc' => 'Current month', 'icon' => 'bar', 'tone' => 'warning', 'link' => route('admin.orders.index')],
                        ['label' => 'Total Orders', 'value' => array_sum($statusCounts->toArray()), 'desc' => 'All orders', 'icon' => 'bag', 'tone' => 'gray', 'link' => route('admin.orders.index')],
                        ['label' => 'Customers', 'value' => $customersCount, 'desc' => 'Registered users', 'icon' => 'users', 'tone' => 'success', 'link' => null],
                        ['label' => 'Products', 'value' => $productsCount, 'desc' => 'In your catalog', 'icon' => 'box', 'tone' => 'warning', 'link' => route('admin.products.index')],
                        ['label' => 'Categories', 'value' => $categoriesCount, 'desc' => 'Product groups', 'icon' => 'folder', 'tone' => 'error', 'link' => route('admin.categories.index')],
                    ];
                    $tones = [
                        'brand' => 'bg-brand-50 text-brand-500 dark:bg-brand-500/15',
                        'gray' => 'bg-gray-100 text-gray-500 dark:bg-gray-800',
                        'success' => 'bg-success-50 text-success-600 dark:bg-success-500/15',
                        'warning' => 'bg-warning-50 text-warning-600 dark:bg-warning-500/15',
                        'error' => 'bg-error-50 text-error-600 dark:bg-error-500/15',
                    ];
                    $icons = [
                        'cart' => 'M4 10.75V13.2L5.65 14.5C5.9 14.7 6.05 15.05 6.05 15.35V17C6.05 17.55 6.5 18 7.05 18H16.95C17.5 18 17.95 17.55 17.95 17V15.35C17.95 15.05 18.1 14.7 18.35 14.5L20 13.2V10.75C20 9.5 18.95 8.5 17.7 8.5H17.5L16.5 4.5H7.5L6.5 8.5H6.3C5.05 8.5 4 9.5 4 10.75ZM12 15.5C10.35 15.5 9 14.15 9 12.5C9 10.85 10.35 9.5 12 9.5C13.65 9.5 15 10.85 15 12.5C15 14.15 13.65 15.5 12 15.5Z',
                        'bag' => 'M6 2h12a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm2 3v2h8V5H8zm0 4v2h8V9H8zm0 4v2h5v-2H8z',
                        'users' => 'M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm-7 8a7 7 0 0 1 14 0v1H5v-1z',
                        'box' => 'M11 3.5 4 6.5v11l7 3 7-3v-11l-7-3zM5.5 8.3l5.5 2.36v8.7l-5.5-2.36V8.3zm6.5 11.06v-8.7l5.5-2.36v8.7L12 19.36zM12 8.06 6.5 5.7 12 3.4l5.5 2.3L12 8.06z',
                        'folder' => 'M4 4h6l2 2h8a1 1 0 0 1 1 1v11a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1zm1 2v13h14V8h-8.1l-2-2H5z',
                        'bar' => 'M4 20V10h3v10H4zm6.5 0V4h3v16h-3zM17 20v-7h3v7h-3z',
                    ];
                @endphp
                @foreach($primaryCards as $card)
                    <div class="flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $tones[$card['tone']] }}">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="{{ $icons[$card['icon']] }}"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="block truncate text-xs font-medium text-gray-500 dark:text-gray-400">{{ $card['label'] }}</span>
                            <p class="mt-1 text-xl font-bold text-gray-800 dark:text-white/90 xl:text-2xl">{{ $card['value'] }}</p>
                            @if($card['link'])
                                <a href="{{ $card['link'] }}" class="mt-0.5 block truncate text-xs text-brand-500 hover:underline">{{ $card['desc'] }}</a>
                            @else
                                <span class="mt-0.5 block truncate text-xs text-gray-400 dark:text-gray-500">{{ $card['desc'] }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Order Status Cards --}}
            <div>
                <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">Orders by Status</h3>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-3 md:gap-6 xl:grid-cols-5">
                    @php
                        $statusCards = [
                            ['key' => 'pending', 'label' => 'Pending'],
                            ['key' => 'confirmed', 'label' => 'Confirmed'],
                            ['key' => 'preparing', 'label' => 'Processing'],
                            ['key' => 'out_for_delivery', 'label' => 'Shipped'],
                            ['key' => 'completed', 'label' => 'Delivered'],
                            ['key' => 'cancelled', 'label' => 'Cancelled'],
                        ];
                    @endphp
                    @foreach($statusCards as $card)
                        <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $card['label'] }}</span>
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg {{ $tones['brand'] }}">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="{{ $icons['box'] }}"/></svg>
                                </span>
                            </div>
                            <p class="mt-3 text-2xl font-bold text-gray-800 dark:text-white/90">{{ $statusCounts->get($card['key'], 0) }}</p>
                            <span class="mt-1 inline-block">
                                @include('admin.partials.order-status-badge', ['status' => $card['key']])
                            </span>
                        </div>
                    @endforeach
                    <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-800 dark:bg-white/[0.03]">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500 dark:text-gray-400">Low Stock</span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg {{ $tones['error'] }}">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2 3 7v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-9-5zm-1 6h2v6h-2V8zm0 8h2v2h-2v-2z"/></svg>
                            </span>
                        </div>
                        <p class="mt-3 text-2xl font-bold text-error-600 dark:text-error-500">{{ $lowStockCount }}</p>
                        <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="mt-1 block text-xs text-brand-500 hover:underline">View low stock</a>
                    </div>
                </div>
            </div>





            {{-- Stock Overview --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Stock Overview</h3>
                    <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="text-sm font-medium text-brand-500 hover:text-brand-600">View low stock</a>
                </div>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    <div class="rounded-xl bg-gray-100 p-4 dark:bg-gray-800">
                        <span class="block text-sm text-gray-500 dark:text-gray-400">Total Stock Quantity</span>
                        <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-white/90">{{ $totalStockQuantity }}</p>
                    </div>
                    <div class="rounded-xl bg-success-50 p-4 dark:bg-success-500/15">
                        <span class="block text-sm text-success-700 dark:text-success-500">Products In Stock</span>
                        <p class="mt-1 text-2xl font-bold text-success-700 dark:text-success-500">{{ $inStockCount }}</p>
                    </div>
                    <div class="rounded-xl bg-warning-50 p-4 dark:bg-warning-500/15">
                        <span class="block text-sm text-warning-700 dark:text-warning-500">Low Stock (&le; {{ $lowStockThreshold }})</span>
                        <p class="mt-1 text-2xl font-bold text-warning-700 dark:text-warning-500">{{ $lowStockCount }}</p>
                    </div>
                    <div class="rounded-xl bg-error-50 p-4 dark:bg-error-500/15">
                        <span class="block text-sm text-error-700 dark:text-error-500">Out of Stock</span>
                        <p class="mt-1 text-2xl font-bold text-error-700 dark:text-error-500">{{ $outOfStockCount }}</p>
                    </div>
                </div>
            </div>

            {{-- Recent Orders + Recent Customers --}}
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Recent Orders</h3>
                        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-brand-500 hover:text-brand-600">View all</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-y border-gray-100 text-left text-xs font-medium text-gray-500 dark:border-gray-800 dark:text-gray-400">
                                    <th class="py-3">Order</th>
                                    <th class="py-3">Customer</th>
                                    <th class="py-3">Total</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td class="py-3"><a href="{{ route('admin.orders.show', $order) }}" class="text-sm font-medium text-brand-500 hover:underline">#{{ $order->order_number }}</a></td>
                                        <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $order->user?->name ?? '—' }}</td>
                                        <td class="py-3 text-sm text-gray-500 dark:text-gray-400">Rs. {{ number_format($order->total, 2) }}</td>
                                        <td class="py-3">@include('admin.partials.order-status-badge', ['status' => $order->status])</td>
                                        <td class="py-3 text-sm text-gray-500 dark:text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">No orders yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] md:p-6">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Recent Customers</h3>
                        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-brand-500 hover:text-brand-600">View all</a>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse($recentCustomers as $customer)
                            <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="flex min-w-0 items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-sm font-semibold text-brand-500 dark:bg-brand-500/10">{{ strtoupper(substr($customer->name, 0, 1)) }}</div>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-800 dark:text-white/90">{{ $customer->name }}</p>
                                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $customer->orders_count }} order(s) · Rs. {{ number_format($customer->orders_sum_total, 0) }}</p>
                                    </div>
                                </div>
                                <span class="shrink-0 text-xs text-gray-400 dark:text-gray-500">{{ $customer->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">No customers yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.ApexCharts === 'undefined') return;

        const labels = @json($monthlyData['labels']);
        const revenueData = @json($monthlyData['revenueData']);

        new window.ApexCharts(document.querySelector('#salesTrendChart'), {
            chart: { type: 'area', height: 288, toolbar: { show: false }, fontFamily: 'inherit' },
            series: [{ name: 'Revenue (Rs.)', data: revenueData }],
            xaxis: { categories: labels, labels: { style: { colors: '#98a2b3' } } },
            stroke: { curve: 'smooth', width: 2 },
            colors: ['#465fff'],
            grid: { borderColor: '#e5e7eb' },
            tooltip: { y: { formatter: (v) => 'Rs. ' + Number(v).toLocaleString() } },
            dataLabels: { enabled: false },
            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } }
        }).render();

        const topProducts = @json($topProducts->map(fn($p) => [
            'name' => optional($p->product)->name ?? '#' . $p->product_id,
            'units' => (int) $p->units_sold,
        ]));

        new window.ApexCharts(document.querySelector('#topProductsChart'), {
            chart: { type: 'bar', height: 288, toolbar: { show: false }, fontFamily: 'inherit' },
            series: [{ name: 'Units Sold', data: topProducts.map(p => p.units) }],
            xaxis: { categories: topProducts.map(p => p.name.length > 14 ? p.name.slice(0, 14) + '…' : p.name), labels: { style: { colors: '#98a2b3' } } },
            plotOptions: { bar: { borderRadius: 4, columnWidth: '50%' } },
            colors: ['#10b981'],
            grid: { borderColor: '#e5e7eb' },
            dataLabels: { enabled: false }
        }).render();
    });
</script>
@endpush
