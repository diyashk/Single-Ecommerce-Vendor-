<?php

namespace App\Jobs;

use App\Exceptions\NcmApiException;
use App\Models\Order;
use App\Services\NcmShipmentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CreateNcmShipment implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public int $orderId) {}

    public function handle(NcmShipmentService $shipments): void
    {
        $order = Order::find($this->orderId);

        if (! $order) {
            return;
        }

        if (settings('ncm_enabled') !== '1') {
            Log::debug('NCM shipment skipped: courier is disabled in settings', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return;
        }

        if ($order->ncm_to_branch === null || $order->ncm_to_branch === '') {
            Log::debug('NCM shipment skipped: order has no destination branch', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return;
        }

        if ($order->ncm_order_id !== null || $order->status === 'cancelled') {
            return;
        }

        if ($order->payment_method !== 'cod' && $order->payment_status !== 'paid') {
            Log::debug('NCM shipment skipped: payment not yet confirmed', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]);

            return;
        }

        $claimed = Order::whereKey($order->id)
            ->whereNull('ncm_order_id')
            ->update(['ncm_status' => 'creating']);

        if ($claimed === 0) {
            return;
        }

        try {
            $shipments->createShipment($order->refresh());
        } catch (NcmApiException $e) {
            $order->refresh()->update(['ncm_status' => 'failed']);

            Log::error('NCM shipment creation failed', array_merge($e->logContext(), [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]));

            throw $e;
        }
    }
}
