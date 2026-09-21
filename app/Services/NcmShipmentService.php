<?php

namespace App\Services;

use App\Exceptions\NcmApiException;
use App\Models\Order;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class NcmShipmentService
{
    public function __construct(protected NcmService $ncm) {}

    public function isEnabled(): bool
    {
        return settings('ncm_enabled') === '1';
    }

    public function defaultFromBranch(): ?string
    {
        $branch = settings('ncm_from_branch');

        return $branch !== '' ? $branch : null;
    }

    public function defaultToBranch(): ?string
    {
        $branch = settings('ncm_to_branch');

        return $branch !== '' ? $branch : null;
    }

    public function deliveryType(): string
    {
        $type = settings('ncm_delivery_type');

        return in_array($type, ['Door2Door', 'Branch2Door', 'Door2Branch', 'Branch2Branch'], true)
            ? $type
            : 'Door2Door';
    }

    public function createShipment(Order $order, ?string $fromBranch = null, ?string $toBranch = null): Order
    {
        if ($order->ncm_order_id) {
            throw new NcmApiException('This order already has an NCM shipment ('.$order->ncm_order_id.').');
        }

        if (! $this->isEnabled()) {
            throw new NcmApiException('NCM courier is disabled. Enable it in the settings first.');
        }

        $from = $fromBranch ?: ($order->ncm_from_branch ?: $this->defaultFromBranch());
        $to = $toBranch ?: ($order->ncm_to_branch ?: $this->defaultToBranch());

        if (! $from || ! $to) {
            throw new NcmApiException('NCM pickup and delivery branches must be configured.');
        }

        Log::info('NCM shipment creation requested', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
        ]);

        $response = $this->ncm->createOrder($this->buildCreateOrderPayload($order, $from, $to));

        $ncmOrderId = $response['orderid'] ?? null;

        if ($ncmOrderId === null) {
            throw new NcmApiException('NCM did not return an order id in its response.');
        }

        $data = [
            'ncm_order_id' => $ncmOrderId,
            'ncm_from_branch' => $from,
            'ncm_to_branch' => $to,
            'ncm_status' => 'Order Created',
        ];

        if (array_key_exists('delivery_charge', $response) && $response['delivery_charge'] !== null) {
            $apiCharge = (float) $response['delivery_charge'];
            $charged = $order->ncm_delivery_charge !== null ? (float) $order->ncm_delivery_charge : null;

            if ($charged === null) {
                $data['ncm_delivery_charge'] = $apiCharge;
            } elseif (abs($charged - $apiCharge) > 0.001) {
                Log::warning('NCM shipment delivery charge differs from the checkout charge', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'ncm_order_id' => $ncmOrderId,
                    'checkout_charge' => $charged,
                    'ncm_reported_charge' => $apiCharge,
                ]);
            }
        }

        $order->update($data);

        Log::info('NCM shipment created', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'ncm_order_id' => $ncmOrderId,
        ]);

        return $order;
    }

    public function buildCreateOrderPayload(Order $order, string $fromBranch, string $toBranch): array
    {
        return [
            'name' => $order->user?->name ?? 'Customer',
            'phone' => $this->normalizePhone($order->phone),
            'phone2' => '',
            'cod_charge' => $order->payment_method === 'cod'
                ? number_format((float) $order->total, 2, '.', '')
                : '0',
            'address' => $order->shipping_address,
            'fbranch' => $fromBranch,
            'branch' => $toBranch,
            'package' => $this->packageDescription($order),
            'vref_id' => $order->order_number,
            'instruction' => $order->notes ?? '',
            'delivery_type' => $this->deliveryType(),
            'weight' => $this->defaultWeight(),
        ];
    }

    public function syncStatus(Order $order): string
    {
        $history = $this->ncm->getOrderStatusHistory((int) $order->ncm_order_id);

        $status = $this->latestStatus($history) ?? $order->ncm_status;

        $order->update(['ncm_status' => $status]);

        return $status;
    }

    public function latestStatus(array $history): ?string
    {
        $latest = collect($history)
            ->filter(fn ($step) => ! empty($step['status']))
            ->sortBy(fn ($step) => ($step['added_time'] ?? null) ? strtotime((string) $step['added_time']) : 0)
            ->values()
            ->last();

        return $latest['status'] ?? null;
    }

    public function getStatusHistory(Order $order): array
    {
        return $this->ncm->getOrderStatusHistory((int) $order->ncm_order_id);
    }

    public function getOrderDetails(Order $order): array
    {
        return $this->ncm->getOrderDetails((int) $order->ncm_order_id);
    }

    public function getComments(Order $order): array
    {
        return $this->ncm->getOrderComments((int) $order->ncm_order_id);
    }

    public function addComment(Order $order, string $comment): bool
    {
        return $this->ncm->addOrderComment((int) $order->ncm_order_id, $comment);
    }

    public function getLabel(Order $order): Response
    {
        return $this->ncm->getOrderLabel((int) $order->ncm_order_id);
    }

    public function returnOrder(Order $order, ?string $reason = null): bool
    {
        return $this->ncm->returnOrder((int) $order->ncm_order_id, $reason);
    }

    public function redirectOrder(Order $order, string $name, string $phone, string $address, int $destinationBranchId, ?float $codCharge = null): bool
    {
        return $this->ncm->redirectOrder([
            'pk' => (int) $order->ncm_order_id,
            'name' => $name,
            'phone' => $this->normalizePhone($phone),
            'address' => $address,
            'vendorOrderid' => $order->order_number,
            'destination' => $destinationBranchId,
            'cod_charge' => $codCharge ?? ($order->payment_method === 'cod' ? (float) $order->total : 0),
        ]);
    }

    public function exchangeOrder(Order $order): bool
    {
        return $this->ncm->createExchangeOrder((int) $order->ncm_order_id);
    }

    public function branches(): array
    {
        return Cache::remember('ncm_branches_all', now()->addHours(6), function () {
            return $this->normalizeBranches($this->ncm->getBranches());
        });
    }

    public function vendorBranches(): array
    {
        try {
            $assigned = $this->ncm->getVendorAssignedBranches();
        } catch (NcmApiException) {
            return $this->branches();
        }

        if ($assigned === []) {
            return [];
        }

        $lookup = [];

        foreach ($assigned as $branch) {
            if (is_array($branch) && isset($branch['name'])) {
                $lookup[strtoupper((string) $branch['name'])] = true;
            } elseif (is_string($branch)) {
                $lookup[strtoupper($branch)] = true;
            }
        }

        $resolved = collect($this->branches())
            ->filter(fn ($branch) => $branch['name'] !== null && isset($lookup[strtoupper((string) $branch['name'])]))
            ->values()
            ->all();

        if ($resolved !== []) {
            return $resolved;
        }

        Log::warning('NCM assigned branches could not be matched against the full branch list', [
            'assigned' => $assigned,
        ]);

        return [];
    }

    public function branchNameById(mixed $branch): ?string
    {
        $value = $branch !== null ? (string) $branch : '';

        if ($value === '') {
            return null;
        }

        foreach ($this->branches() as $item) {
            if ($item['name'] !== null && strtoupper($value) === strtoupper((string) $item['name'])) {
                return $item['name'];
            }

            if ($item['id'] !== null && $value === (string) $item['id']) {
                return $item['name'];
            }
        }

        return null;
    }

    public function shippingRate(string $fromBranch, string $toBranch, ?string $type = null): ?float
    {
        if ($fromBranch === '' || $toBranch === '') {
            return null;
        }

        $rateType = $type ?: $this->shippingRateType();

        return Cache::remember(
            'ncm_shipping_rate_'.md5(strtoupper($fromBranch).'|'.strtoupper($toBranch).'|'.$rateType),
            now()->addMinutes(5),
            function () use ($fromBranch, $toBranch, $rateType) {
                $response = $this->ncm->getShippingRate([
                    'creation' => $fromBranch,
                    'destination' => $toBranch,
                    'type' => $rateType,
                ]);

                return isset($response['charge']) ? (float) $response['charge'] : null;
            }
        );
    }

    public function shippingRateType(?string $deliveryType = null): string
    {
        return match ($deliveryType ?: $this->deliveryType()) {
            'Branch2Door' => 'Send',
            'Door2Branch' => 'D2B',
            'Branch2Branch' => 'B2B',
            default => 'Pickup/Collect',
        };
    }

    public function shopLocation(): ?string
    {
        $location = settings('shop_location');

        return $location !== '' ? $location : null;
    }

    public function registerWebhook(string $webhookUrl): array
    {
        return $this->ncm->registerWebhook($webhookUrl);
    }

    public function testWebhook(string $webhookUrl): array
    {
        return $this->ncm->testWebhook($webhookUrl);
    }

    protected function normalizeBranches(array $branches): array
    {
        return array_map(fn ($branch) => [
            'id' => $branch['pk'] ?? null,
            'code' => $branch['code'] ?? null,
            'name' => $branch['name'] ?? null,
            'address' => $branch['address'] ?? null,
            'district' => $branch['district_name'] ?? null,
        ], $branches);
    }

    protected function packageDescription(Order $order): string
    {
        $order->loadMissing('items.product');

        $items = $order->items
            ->take(10)
            ->map(fn ($item) => trim((string) $item->product?->name) !== '' ? $item->product->name : 'Item')
            ->implode(', ');

        return $items !== '' ? $items : 'Order '.$order->order_number;
    }

    protected function defaultWeight(): string
    {
        $weight = settings('ncm_default_weight');

        return $weight !== '' ? (string) $weight : '1';
    }

    protected function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        if ($digits === '') {
            return '0000000000';
        }

        if (strlen($digits) === 13 && str_starts_with($digits, '977')) {
            return substr($digits, 3);
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            return substr($digits, 1);
        }

        return $digits;
    }
}
