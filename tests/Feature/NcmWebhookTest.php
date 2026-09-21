<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\HasNcmSetup;
use Tests\TestCase;

class NcmWebhookTest extends TestCase
{
    use HasNcmSetup;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpNcm();
    }

    protected function makeShippedOrder(string $status = 'Order Created'): Order
    {
        $customer = User::factory()->customer()->create();

        return Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-WH-1',
            'total' => 250,
            'shipping' => 100,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'shipping_address' => 'Lakeside Road, Pokhara, Nepal',
            'city' => 'Pokhara',
            'country' => 'Nepal',
            'phone' => '+977 9800000000',
            'ncm_order_id' => '99999',
            'ncm_status' => $status,
        ]);
    }

    public function test_webhook_updates_shipment_status_from_event(): void
    {
        $order = $this->makeShippedOrder();

        $this->postJson('/webhooks/ncm/status', [
            'order_ids' => [99999],
            'event' => 'delivery_completed',
        ])->assertOk()->assertJson(['received' => 1]);

        $this->assertSame('Delivered', $order->refresh()->ncm_status);
    }

    public function test_webhook_accepts_explicit_status(): void
    {
        $order = $this->makeShippedOrder();

        $this->postJson('/webhooks/ncm/status', [
            'order_id' => 99999,
            'status' => 'Sent for Delivery',
        ])->assertOk()->assertJson(['received' => 1]);

        $this->assertSame('Sent for Delivery', $order->refresh()->ncm_status);
    }

    public function test_webhook_handles_missing_order_gracefully(): void
    {
        $order = $this->makeShippedOrder();

        $this->postJson('/webhooks/ncm/status', [
            'order_ids' => [123456],
            'event' => 'delivery_completed',
        ])->assertOk()->assertJson(['received' => 0]);

        $this->assertSame('Order Created', $order->refresh()->ncm_status);
    }

    public function test_webhook_rejects_invalid_secret(): void
    {
        Setting::set('ncm_webhook_secret', 'topsecret');

        $order = $this->makeShippedOrder();

        $this->postJson('/webhooks/ncm/status?secret=wrong', [
            'order_ids' => [99999],
            'event' => 'delivery_completed',
        ])->assertStatus(401);

        $this->assertSame('Order Created', $order->refresh()->ncm_status);
    }

    public function test_webhook_accepts_valid_secret(): void
    {
        Setting::set('ncm_webhook_secret', 'topsecret');

        $order = $this->makeShippedOrder();

        $this->postJson('/webhooks/ncm/status?secret=topsecret', [
            'order_ids' => [99999],
            'event' => 'delivery_completed',
        ])->assertOk();

        $this->assertSame('Delivered', $order->refresh()->ncm_status);
    }

    public function test_webhook_rejects_unknown_event(): void
    {
        $order = $this->makeShippedOrder();

        $this->postJson('/webhooks/ncm/status', [
            'order_ids' => [99999],
            'event' => 'mystery_event',
        ])->assertStatus(422);

        $this->assertSame('Order Created', $order->refresh()->ncm_status);
    }
}
