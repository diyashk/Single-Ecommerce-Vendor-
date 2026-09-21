<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')
            ->withCount('orders')
            ->withSum('orders', 'total');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'blocked'], true)) {
            $query->where('status', $request->status);
        }

        $columns = [
            'name' => 'name',
            'email' => 'email',
            'newest' => null,
            'oldest' => null,
            'orders' => 'orders_count',
            'spent' => 'orders_sum_total',
        ];

        $sort = $request->get('sort', 'newest');

        if ($sort === 'newest') {
            $query->orderByDesc('created_at');
        } elseif ($sort === 'oldest') {
            $query->orderBy('created_at');
        } elseif (isset($columns[$sort]) && $columns[$sort] !== null) {
            $query->orderByDesc($columns[$sort]);
        } else {
            $query->orderByDesc('created_at');
        }

        $customers = $query->paginate(12)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(Request $request, User $customer)
    {
        abort_unless($customer->isCustomer(), 404);

        $customer->loadCount('orders')
            ->loadSum('orders', 'total')
            ->load('addresses');

        $primaryAddress = $customer->addresses
            ->where('is_default', true)
            ->first()
            ?? $customer->addresses->first();

        $ordersQuery = $customer->orders()->with(['items.product']);

        $orderSort = $request->get('order_sort', 'latest');
        if ($orderSort === 'oldest') {
            $ordersQuery->oldest();
        } else {
            $ordersQuery->latest();
        }

        $orders = $ordersQuery->paginate(10)->withQueryString();

        return view('admin.customers.show', compact('customer', 'orders', 'orderSort', 'primaryAddress'));
    }

    public function toggleStatus(Request $request, User $customer)
    {
        abort_unless($customer->isCustomer(), 404);

        $request->validate([
            'status' => ['required', 'in:active,blocked'],
        ]);

        $customer->update(['status' => $request->status]);

        $action = $request->status === 'blocked' ? 'blocked' : 'unblocked';

        return redirect()->route('admin.customers.show', $customer)
            ->with('status', 'Customer '.$customer->name.' has been '.$action.'.');
    }
}
