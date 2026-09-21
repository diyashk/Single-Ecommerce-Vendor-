<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Order;

class NcmLocationResolver
{
    public function __construct(protected NcmShipmentService $shipments) {}

    /**
     * Resolve the NCM destination branch for a customer address.
     *
     * Returns ['id' => ..., 'name' => ..., 'district' => ..., 'code' => ...] or null.
     */
    public function resolve(Address $address): ?array
    {
        if (! $this->shipments->isEnabled()) {
            return null;
        }

        $branches = $this->getBranches();

        if ($branches === []) {
            return null;
        }

        $city = $this->normalize($address->city);
        $state = $this->normalize($address->state);

        if ($city === '' && $state === '') {
            return null;
        }

        $candidates = [];

        foreach ($branches as $branch) {
            $score = $this->scoreBranch($branch, $city, $state);

            if ($score > 0) {
                $candidates[] = ['branch' => $branch, 'score' => $score];
            }
        }

        if ($candidates === []) {
            return null;
        }

        usort($candidates, fn ($a, $b) => $b['score'] <=> $a['score']);

        $best = $candidates[0]['branch'];

        return [
            'id' => $best['id'],
            'name' => $best['name'],
            'district' => $best['district'],
            'code' => $best['code'],
        ];
    }

    /**
     * Resolve the NCM destination branch for an order from the delivery
     * location snapshot saved on the order (city/state/country).
     *
     * Reuses resolve() so no duplicate branch-matching logic exists.
     *
     * Falls back to the branch that was already resolved and stored on the
     * order at checkout only when a fresh resolution is not possible right now:
     * the branch list cannot be loaded (NCM API unreachable) or the order has
     * no location data to resolve from. If the location resolves to nothing
     * while branches are available, the destination genuinely cannot be
     * determined and null is returned.
     */
    public function resolveForOrder(Order $order): ?array
    {
        $resolved = $this->resolve($this->orderAddress($order));

        if ($resolved !== null) {
            return $resolved;
        }

        $hasStoredBranch = (bool) $order->ncm_to_branch;

        $hasNoLocation = trim((string) $order->city) === '' && trim((string) $order->shipping_address) === '';

        if ($hasStoredBranch && ($hasNoLocation || $this->getBranches() === [])) {
            return [
                'id' => null,
                'name' => $order->ncm_to_branch,
                'district' => null,
                'code' => null,
            ];
        }

        return null;
    }

    protected function orderAddress(Order $order): Address
    {
        $city = trim((string) $order->city) !== '' ? $order->city : $this->cityFromOrder($order);

        return new Address([
            'city' => $city,
            'state' => $this->stateFromOrder($order, $city),
            'country' => $order->country,
        ]);
    }

    /**
     * Orders snapshot the location in shipping_address at checkout as
     * "street, city, state, postal, country"; there is no dedicated state
     * column. Extract the segment that follows the known city.
     */
    protected function stateFromOrder(Order $order, string $city): string
    {
        $parts = $this->splitAddress($order->shipping_address);

        if ($parts === []) {
            return '';
        }

        $country = strtolower(trim((string) $order->country));

        $cityIndex = null;

        foreach ($parts as $index => $part) {
            if (strtolower($part) === strtolower($city)) {
                $cityIndex = $index;
                break;
            }
        }

        if ($cityIndex === null) {
            return '';
        }

        $next = $parts[$cityIndex + 1] ?? null;

        if ($next === null) {
            return '';
        }

        $next = trim($next);

        if ($country !== '' && strtolower($next) === $country) {
            return '';
        }

        if (ctype_digit((string) preg_replace('/[\s\-.]/', '', $next))) {
            return '';
        }

        return $next;
    }

    protected function cityFromOrder(Order $order): string
    {
        $parts = $this->splitAddress($order->shipping_address);

        if ($parts === []) {
            return '';
        }

        foreach (array_reverse($parts) as $part) {
            $lower = strtolower(trim($part));

            if ($lower === strtolower(trim((string) $order->country))) {
                continue;
            }

            if ((bool) preg_match('/^[0-9]+[0-9\s\-.]*$/', trim($part))) {
                continue;
            }

            return trim($part);
        }

        return '';
    }

    protected function splitAddress(?string $address): array
    {
        if ($address === null || trim($address) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $address))));
    }

    protected function getBranches(): array
    {
        try {
            return $this->shipments->branches();
        } catch (\Throwable) {
            return [];
        }
    }

    protected function scoreBranch(array $branch, string $city, string $state): int
    {
        $branchName = $this->normalize($branch['name'] ?? '');
        $branchDistrict = $this->normalize($branch['district'] ?? '');
        $branchAddress = $this->normalize($branch['address'] ?? '');

        $score = 0;

        if ($city !== '' && $branchName !== '' && $city === $branchName) {
            $score = 100;
        } elseif ($city !== '' && $branchDistrict !== '' && $city === $branchDistrict) {
            $score = 90;
        } elseif ($city !== '' && $branchAddress !== '' && str_contains($branchAddress, $city)) {
            $score = 70;
        } elseif ($city !== '' && $branchName !== '' && str_contains($branchName, $city)) {
            $score = 60;
        } elseif ($city !== '' && $branchDistrict !== '' && str_contains($branchDistrict, $city)) {
            $score = 50;
        } elseif ($state !== '' && $branchDistrict !== '' && str_contains($branchDistrict, $state)) {
            $score = 20;
        }

        return $score;
    }

    protected function normalize(string $value): string
    {
        $value = mb_strtolower(trim($value), 'UTF-8');
        $value = str_replace(['.', ',', '-', '/', '\\', '(', ')'], ' ', $value);
        $value = preg_replace('/\s+/', ' ', $value);

        return trim($value);
    }
}
