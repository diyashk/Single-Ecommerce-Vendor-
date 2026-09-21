<?php

namespace App\Http\Controllers\Customer;

use App\Exceptions\KhaltiApiException;
use App\Http\Controllers\Controller;
use App\Jobs\CreateNcmShipment;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\KhaltiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KhaltiController extends Controller
{
    public function __construct(
        protected KhaltiService $khalti
    ) {}

    public function pay(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'This order has already been paid.');
        }

        if ($order->status === 'cancelled') {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'This order has been cancelled and can no longer be paid.');
        }

        $amountInPaisa = $this->khalti->rupeesToPaisa((float) $order->total);

        if ($amountInPaisa <= 0) {
            return redirect()->route('customer.khalti.result', ['order' => $order->id])
                ->with('error', 'Invalid payment amount for this order.');
        }

        $payload = [
            'return_url' => route('customer.khalti.callback'),
            'website_url' => config('khalti.website_url') ?: request()->root(),
            'amount' => $amountInPaisa,
            'purchase_order_id' => $order->order_number,
            'purchase_order_name' => 'Order '.$order->order_number,
            'customer_info' => [
                'name' => $order->user?->name,
                'email' => $order->user?->email,
                'phone' => $order->phone,
            ],
        ];

        try {
            $initiated = $this->khalti->initiate($payload);
        } catch (KhaltiApiException $e) {
            Log::warning('Khalti initiation failed', array_merge($e->logContext(), [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'amount_paisa' => $amountInPaisa,
                'return_url' => $payload['return_url'],
                'website_url' => $payload['website_url'],
            ]));

            return redirect()->route('customer.khalti.result', ['order' => $order->id])
                ->with('error', 'Could not initiate payment with Khalti. Please try again.');
        }

        $order->update([
            'khalti_pidx' => $initiated['pidx'] ?? $order->khalti_pidx,
            'payment_status' => 'pending',
        ]);

        $paymentUrl = $initiated['payment_url'];

        return view('customer.khalti.redirect', compact('paymentUrl', 'order'));
    }

    public function callback(Request $request)
    {
        $pidx = $request->query('pidx');
        $status = $request->query('status');
        $purchaseOrderId = $request->query('purchase_order_id');

        if (! $pidx || ! $purchaseOrderId) {
            return redirect()->route('customer.orders')
                ->with('error', 'Invalid Khalti callback response.');
        }

        $order = Order::where('order_number', $purchaseOrderId)
            ->where('user_id', Auth::id())
            ->first();

        if (! $order) {
            return redirect()->route('customer.orders')
                ->with('error', 'Order not found for this Khalti transaction.');
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('customer.khalti.result', ['order' => $order->id])
                ->with('success', 'Payment already confirmed.');
        }

        $callbackStatus = strtolower((string) ($status ?? ''));

        if ($callbackStatus === 'user canceled') {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('customer.khalti.result', ['order' => $order->id])
                ->with('error', 'The Khalti payment was cancelled.');
        }

        if ($callbackStatus === 'pending') {
            return redirect()->route('customer.khalti.result', ['order' => $order->id])
                ->with('error', 'The Khalti payment is still pending. Please try again.');
        }

        if ($callbackStatus !== 'completed') {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('customer.khalti.result', ['order' => $order->id])
                ->with('error', 'The Khalti payment was not completed.');
        }

        try {
            $lookup = $this->khalti->lookup($pidx);
        } catch (KhaltiApiException $e) {
            Log::warning('Khalti lookup failed', array_merge($e->logContext(), [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'pidx' => $pidx,
            ]));

            return redirect()->route('customer.khalti.result', ['order' => $order->id])
                ->with('error', 'Unable to verify payment with Khalti. Please try again.');
        }

        if (strtolower((string) ($lookup['status'] ?? '')) !== 'completed') {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('customer.khalti.result', ['order' => $order->id])
                ->with('error', 'Khalti reported the payment as not completed.');
        }

        $expectedPaisa = $this->khalti->rupeesToPaisa((float) $order->total);
        $lookupPaisa = (int) ($lookup['total_amount'] ?? 0);

        if ($expectedPaisa !== $lookupPaisa) {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('customer.khalti.result', ['order' => $order->id])
                ->with('error', 'Payment amount does not match order total.');
        }

        DB::transaction(function () use ($order, $lookup) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();

            if ($lockedOrder->payment_status === 'paid') {
                return;
            }

            $lockedOrder->loadMissing('items.product');

            $lockedOrder->update([
                'payment_status' => 'paid',
                'khalti_pidx' => $lookup['pidx'] ?? $lockedOrder->khalti_pidx,
                'khalti_tidx' => $lookup['transaction_id'] ?? null,
                'paid_at' => now(),
            ]);

            $lockedOrder->assignInvoiceNumber();

            if ($lockedOrder->payment_method !== 'cod') {
                foreach ($lockedOrder->items as $item) {
                    $item->product->decrement('stock', $item->quantity);
                    $item->product->increment('sales_count', $item->quantity);
                }

                CartItem::where('user_id', $lockedOrder->user_id)->delete();
            }
        });

        if (settings('ncm_enabled') === '1') {
            CreateNcmShipment::dispatch($order->id);
        }

        return redirect()->route('customer.khalti.result', ['order' => $order->id])
            ->with('success', 'Payment successful! Your order has been confirmed.');
    }

    public function result(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('customer.khalti.result', compact('order'));
    }
}
