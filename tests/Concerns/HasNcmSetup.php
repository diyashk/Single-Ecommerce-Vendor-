<?php

namespace Tests\Concerns;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;

trait HasNcmSetup
{
    protected function setUpNcm(): void
    {
        config([
            'services.ncm.api_token' => 'test-token-not-real',
            'services.ncm.base_url' => 'https://ncm.test',
        ]);

        Setting::set('ncm_enabled', '1');
        Setting::set('ncm_from_branch', 'TINKUNE');
        Setting::set('ncm_delivery_type', 'Door2Door');
        Setting::set('ncm_default_weight', '1');
        Setting::set('cart_enabled', '1');
    }

    protected function fakeNcmApi(?float $shippingCharge = 100.0, array $overrides = []): void
    {
        $baseUrl = config('services.ncm.base_url');

        $stubs = [
            $baseUrl.'/v2/branches' => Http::response([
                [
                    'pk' => 1,
                    'code' => 'TINK',
                    'name' => 'TINKUNE',
                    'address' => 'Tinkune, Kathmandu',
                    'district_name' => 'Kathmandu',
                ],
                [
                    'pk' => 2,
                    'code' => 'PKR',
                    'name' => 'POKHARA',
                    'address' => 'Pokhara, Kaski',
                    'district_name' => 'Kaski',
                ],
                [
                    'pk' => 3,
                    'code' => 'BTL',
                    'name' => 'BUTWAL',
                    'address' => 'Butwal, Rupandehi',
                    'district_name' => 'Rupandehi',
                ],
            ]),
            $baseUrl.'/v2/vendor/assigned-branches' => Http::response([
                ['name' => 'TINKUNE'],
            ]),
            $baseUrl.'/v1/shipping-rate*' => Http::response([
                'charge' => $shippingCharge,
            ]),
            $baseUrl.'/v1/order/create' => Http::response([
                'orderid' => 99999,
                'delivery_charge' => $shippingCharge,
            ]),
            $baseUrl.'/v1/order/*' => Http::response([]),
            $baseUrl.'/v1/orders/*' => Http::response([]),
            $baseUrl.'/v1/order' => Http::response([]),
            $baseUrl.'/v2/vendor/order/*' => Http::response([]),
            $baseUrl.'/v2/vendor/webhook*' => Http::response([]),
        ];

        Http::fake(array_merge($stubs, $overrides));
    }
}
