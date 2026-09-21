<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NcmWebhookController extends Controller
{
    protected array $eventToStatus = [
        'order_created' => 'Order Created',
        'pickup_completed' => 'Pickup Complete',
        'sent_for_delivery' => 'Sent for Delivery',
        'order_dispatched' => 'Dispatched',
        'order_arrived' => 'Arrived',
        'delivery_completed' => 'Delivered',
        'order_cancelled' => 'Cancelled',
        'returned_to_warehouse' => 'Returned to Warehouse',
    ];

    public function status(Request $request): JsonResponse
    {
        $payload = $request->json()->all();

        $secret = settings('ncm_webhook_secret');

        if ($secret !== '' && ! hash_equals((string) $secret, (string) $request->query('secret', ''))) {
            Log::warning('NCM webhook: invalid secret');

            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $orderIds = $payload['order_ids'] ?? (isset($payload['order_id']) ? [(int) $payload['order_id']] : null);
        $event = $payload['event'] ?? null;
        $status = $payload['status'] ?? null;

        if (empty($orderIds) || (! is_string($event) && ! is_string($status))) {
            Log::warning('NCM webhook: invalid payload', ['payload' => $payload]);

            return response()->json(['error' => 'Invalid payload'], 422);
        }

        $status = is_string($status) && $status !== ''
            ? $status
            : ($this->eventToStatus[$event] ?? null);

        if (! is_string($status) || $status === '') {
            Log::warning('NCM webhook: unknown event/status', ['event' => $event, 'payload' => $payload]);

            return response()->json(['error' => 'Unknown event'], 422);
        }

        $received = 0;

        foreach ($orderIds as $ncmOrderId) {
            $order = Order::where('ncm_order_id', (string) $ncmOrderId)->first();

            if (! $order) {
                Log::warning('NCM webhook: no matching order', [
                    'ncm_order_id' => $ncmOrderId,
                    'event' => $event,
                ]);

                continue;
            }

            $order->update(['ncm_status' => $status]);

            $received++;
        }

        Log::info('NCM webhook processed', [
            'event' => $event,
            'status' => $status,
            'received' => $received,
            'order_ids' => $orderIds,
        ]);

        return response()->json(['received' => $received]);
    }
}
