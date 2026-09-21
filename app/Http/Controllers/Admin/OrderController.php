<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\NcmApiException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\InvoiceService;
use App\Services\NcmLocationResolver;
use App\Services\NcmShipmentService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('order_number', 'like', "%{$search}%");
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        $statuses = ['pending', 'confirmed', 'preparing', 'out_for_delivery', 'completed', 'cancelled'];

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order, NcmShipmentService $shipments, NcmLocationResolver $resolver)
    {
        $order->load(['user', 'items.product']);

        $ncmBranches = [];
        $ncmError = null;

        try {
            $ncmBranches = $shipments->vendorBranches();
        } catch (NcmApiException $e) {
            $ncmBranches = [];
            $ncmError = $e->errorMessage ?: $e->getMessage();
        }

        try {
            $ncmDestination = $resolver->resolveForOrder($order);
        } catch (\Throwable $e) {
            $ncmDestination = null;
            $ncmError = $ncmError ?: $e->getMessage();
        }

        return view('admin.orders.show', compact('order', 'ncmBranches', 'ncmDestination', 'ncmError'));
    }

    public function invoice(Order $order)
    {
        if (! $order->invoice_number) {
            abort(404);
        }

        $order->load(['user', 'items.product']);

        return view('invoice.show', [
            'order' => $order,
            'backUrl' => route('admin.orders.show', $order),
            'downloadUrl' => route('admin.orders.invoice-download', $order),
        ]);
    }

    public function invoiceDownload(Order $order, InvoiceService $invoices)
    {
        if (! $order->invoice_number) {
            abort(404);
        }

        $order->load(['user', 'items.product']);

        return $invoices->download($order);
    }
}
