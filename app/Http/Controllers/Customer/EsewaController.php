<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Jobs\CreateNcmShipment;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\EsewaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EsewaController extends Controller
{
    public function __construct(
        protected EsewaService $esewa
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

        $transactionUuid = $order->transaction_uuid ?? $this->generateTransactionUuid();

        if (! $order->transaction_uuid) {
            $order->update(['transaction_uuid' => $transactionUuid]);
        }

        $fields = $this->esewa->buildPaymentFormFields([
            'amount' => number_format($order->total, 2, '.', ''),
            'tax_amount' => '0.00',
            'total_amount' => number_format($order->total, 2, '.', ''),
            'transaction_uuid' => $order->transaction_uuid ?? $transactionUuid,
            'product_service_charge' => '0.00',
            'product_delivery_charge' => '0.00',
            'success_url' => route('customer.esewa.success'),
            'failure_url' => route('customer.esewa.failure'),
        ]);

        $paymentUrl = config('esewa.payment_url');

        return view('customer.esewa.redirect', compact('fields', 'paymentUrl'));
    }

    public function success(Request $request)
    {
        $data = $request->query('data');

        if (! $data) {
            return redirect()->route('customer.orders')
                ->with('error', 'Invalid eSewa callback response.');
        }

        $verified = $this->esewa->verifyCallbackData($data, $request->query('signature'));

        if ($verified === null) {
            return redirect()->route('customer.orders')
                ->with('error', 'Unable to verify eSewa payment callback.');
        }

        $transactionUuid = $verified['transaction_uuid'] ?? null;
        $callbackAmount = (string) ($verified['total_amount'] ?? '');

        if (! $transactionUuid) {
            return redirect()->route('customer.orders')
                ->with('error', 'Missing transaction reference in eSewa callback.');
        }

        $order = Order::where('transaction_uuid', $transactionUuid)
            ->where('user_id', Auth::id())
            ->first();

        if (! $order) {
            return redirect()->route('customer.orders')
                ->with('error', 'Order not found for this eSewa transaction.');
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('customer.esewa.result', ['order' => $order->id])
                ->with('success', 'Payment already confirmed.');
        }

        if (number_format($order->total, 2, '.', '') !== number_format((float) $callbackAmount, 2, '.', '')) {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('customer.esewa.result', ['order' => $order->id])
                ->with('error', 'Payment amount does not match order total.');
        }

        $statusCheck = $this->esewa->checkTransactionStatus(
            $transactionUuid,
            number_format($order->total, 2, '.', '')
        );

        if ($statusCheck === null) {
            return redirect()->route('customer.esewa.result', ['order' => $order->id])
                ->with('error', 'Unable to confirm payment status with eSewa. Please try again.');
        }

        if (($statusCheck['status'] ?? '') !== 'COMPLETE') {
            $order->update(['payment_status' => 'failed']);

            return redirect()->route('customer.esewa.result', ['order' => $order->id])
                ->with('error', 'eSewa reported the payment as not completed.');
        }

        DB::transaction(function () use ($order, $verified) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();

            if ($lockedOrder->payment_status === 'paid') {
                return;
            }

            $lockedOrder->loadMissing('items.product');

            $lockedOrder->update([
                'payment_status' => 'paid',
                'esewa_ref_id' => $verified['transaction_code'] ?? ($verified['ref_id'] ?? null),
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

        return redirect()->route('customer.esewa.result', ['order' => $order->id])
            ->with('success', 'Payment successful! Your order has been confirmed.');
    }

    public function failure(Request $request)
    {
        $data = $request->query('data');
        $transactionUuid = null;

        if ($data) {
            $decoded = $this->esewa->decodeCallbackData($data);
            $transactionUuid = $decoded['transaction_uuid'] ?? null;
        }

        if ($transactionUuid) {
            $order = Order::where('transaction_uuid', $transactionUuid)
                ->where('user_id', Auth::id())
                ->first();

            if ($order && $order->payment_status !== 'paid') {
                $order->update(['payment_status' => 'failed']);

                return redirect()->route('customer.esewa.result', ['order' => $order->id])
                    ->with('error', 'Payment was cancelled or failed.');
            }
        }

        return redirect()->route('customer.orders')
            ->with('error', 'Payment was cancelled or failed.');
    }

    public function result(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('customer.esewa.result', compact('order'));
    }

    protected function generateTransactionUuid(): string
    {
        return 'TXN-'.date('ymdHis').'-'.strtoupper(Str::random(6));
    }
}
