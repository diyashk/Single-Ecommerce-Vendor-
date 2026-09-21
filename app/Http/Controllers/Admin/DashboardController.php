<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');

        $todaySalesAmount = $this->paidSalesQuery()
            ->whereDate('created_at', Carbon::today())
            ->sum('total');

        $todaySalesCount = $this->paidSalesQuery()
            ->whereDate('created_at', Carbon::today())
            ->count();

        $monthlySalesAmount = $this->paidSalesQuery()
            ->whereBetween('created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth(),
            ])
            ->sum('total');

        $statusCounts = Order::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $customersCount = User::where('role', 'customer')->count();
        $productsCount = Product::count();
        $categoriesCount = Category::count();

        $totalStockQuantity = Product::sum('stock');
        $lowStockThreshold = 10;
        $lowStockCount = Product::where('stock', '>', 0)->where('stock', '<=', $lowStockThreshold)->count();
        $outOfStockCount = Product::where('stock', 0)->count();
        $inStockCount = Product::where('stock', '>', 0)->count();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(8)
            ->get();

        $recentCustomers = User::where('role', 'customer')
            ->withCount('orders')
            ->withSum('orders', 'total')
            ->latest()
            ->take(8)
            ->get();

        $topProducts = OrderItem::with('product')
            ->selectRaw('product_id, SUM(quantity) as units_sold, SUM(quantity * price) as revenue')
            ->whereHas('product')
            ->groupBy('product_id')
            ->orderByDesc('units_sold')
            ->take(6)
            ->get();

        $monthlyData = $this->monthlySales();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'todaySalesAmount',
            'todaySalesCount',
            'monthlySalesAmount',
            'statusCounts',
            'customersCount',
            'productsCount',
            'categoriesCount',
            'totalStockQuantity',
            'lowStockThreshold',
            'lowStockCount',
            'outOfStockCount',
            'inStockCount',
            'recentOrders',
            'recentCustomers',
            'topProducts',
            'monthlyData',
        ));
    }

    /**
     * Consistent "valid / paid sales" definition used by Today's Sales,
     * Monthly Sales and the Monthly Sales Trend chart.
     *
     * A sale is an order that has been paid (payment_status = 'paid') and has
     * not been cancelled. Cancelled/failed/pending/refunded orders are excluded.
     */
    protected function paidSalesQuery()
    {
        return Order::where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled');
    }

    protected function monthlySales(): array
    {
        $start = Carbon::now()->subMonths(11)->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        $grouped = $this->paidSalesQuery()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw("strftime('%Y-%m', created_at) as ym, SUM(total) as revenue, COUNT(*) as order_count")
            ->groupBy('ym')
            ->get()
            ->keyBy('ym');

        $labels = [];
        $revenueData = [];
        $ordersData = [];

        for ($date = $start->copy(); $date <= $end; $date->addMonth()) {
            $key = $date->format('Y-m');
            $row = $grouped->get($key);

            $labels[] = $date->format('M Y');
            $revenueData[] = $row ? (float) $row->revenue : 0.0;
            $ordersData[] = $row ? (int) $row->order_count : 0;
        }

        return compact('labels', 'revenueData', 'ordersData');
    }
}
