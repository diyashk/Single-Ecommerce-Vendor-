<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\EsewaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\HasNcmSetup;
use Tests\TestCase;

class EsewaPaymentTest extends TestCase
{
    use HasNcmSetup;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'esewa.product_code' => 'EPAYTEST',
            'esewa.secret_key' => 'test-secret-not-a-real-credential',
            'esewa.payment_url' => 'https://esewa-pay.example.test/epay/main',
            'esewa.status_url' => 'https://esewa-status.example.test/api/v4/transaction/status/',
        ]);

        $this->setUpNcm();
    }

    protected function makeProduct(): Product
    {
        $category = Category::create(['name' => 'Cat', 'slug' => 'cat']);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'eSewa Product',
            'slug' => 'esewa-product',
            'description' => 'test',
            'price' => 100,
            'discount_price' => 90,
            'stock' => 5,
            'is_featured' => false,
            'is_active' => true,
        ]);
    }

    protected function checkoutWithEsewa(): array
    {
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        CartItem::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $address = Address::create([
            'user_id' => $customer->id,
            'label' => 'Home',
            'address_line_1' => '42 Tech Avenue',
            'city' => 'Kathmandu',
            'state' => 'Bagmati',
            'postal_code' => '44600',
            'country' => 'Nepal',
            'is_default' => true,
        ]);

        $this->fakeNcmApi();

        $this->actingAs($customer)->post('/customer/orders/checkout', [
            'address_id' => $address->id,
            'phone_country_code' => '+977',
            'phone' => '9800000000',
            'notes' => null,
            'payment_method' => 'esewa',
        ])->assertRedirect();

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($customer)
            ->get('/customer/esewa/pay/'.$order->id)
            ->assertOk();

        $order->refresh();

        return [$customer, $order, $product];
    }

    protected function signedCallback(Order $order, array $overrides = []): array
    {
        $service = new EsewaService;

        $payload = array_merge([
            'amount' => number_format((float) $order->total, 2, '.', ''),
            'product_code' => config('esewa.product_code'),
            'status' => 'COMPLETE',
            'total_amount' => number_format((float) $order->total, 2, '.', ''),
            'transaction_code' => 'TXNCODE123',
        ], $overrides);

        $payload['transaction_uuid'] = $overrides['transaction_uuid'] ?? $order->transaction_uuid;

        $signedFieldNames = 'transaction_code,status,total_amount,transaction_uuid,product_code,signed_field_names';

        $payload['signed_field_names'] = $signedFieldNames;
        $payload['signature'] = $service->sign($payload, $signedFieldNames);

        return [
            'data' => base64_encode(json_encode($payload)),
        ];
    }

    public function test_esewa_checkout_creates_pending_order_and_invites_payment(): void
    {
        [$customer, $order] = $this->checkoutWithEsewa();

        $this->assertSame('esewa', $order->payment_method);
        $this->assertSame('pending', $order->payment_status);
        $this->assertNull($order->paid_at);
        $this->assertNotNull($order->transaction_uuid);

        $this->actingAs($customer)
            ->get('/customer/esewa/pay/'.$order->id)
            ->assertOk()
            ->assertSee(config('esewa.payment_url'))
            ->assertSee('signed_field_names')
            ->assertSee('signature')
            ->assertSee(config('esewa.product_code'));
    }

    public function test_esewa_success_verifies_signature_amount_and_status_then_marks_paid(): void
    {
        [$customer, $order, $product] = $this->checkoutWithEsewa();

        Http::fake([
            'https://esewa-status.example.test/*' => Http::response([
                'status' => 'COMPLETE',
                'total_amount' => number_format((float) $order->total, 2, '.', ''),
                'transaction_uuid' => $order->transaction_uuid,
            ]),
        ]);

        $callback = $this->signedCallback($order);

        $this->actingAs($customer)
            ->get('/customer/esewa/success?'.http_build_query($callback))
            ->assertRedirect(route('customer.esewa.result', ['order' => $order->id]))
            ->assertSessionHas('success');

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('TXNCODE123', $order->esewa_ref_id);
        $this->assertNotNull($order->paid_at);

        $product->refresh();
        $this->assertSame(4, $product->stock);
        $this->assertSame(1, $product->sales_count);

        $this->assertSame(0, CartItem::where('user_id', $customer->id)->count());

        Http::fake();
        $this->actingAs($customer)
            ->get('/customer/esewa/success?'.http_build_query($callback))
            ->assertRedirect();

        $product->refresh();
        $this->assertSame(4, $product->stock);
    }

    public function test_esewa_success_does_not_mark_paid_on_amount_mismatch(): void
    {
        [$customer, $order, $product] = $this->checkoutWithEsewa();

        $callback = $this->signedCallback($order, ['total_amount' => '50.00', 'amount' => '50.00']);

        $this->actingAs($customer)
            ->get('/customer/esewa/success?'.http_build_query($callback))
            ->assertRedirect(route('customer.esewa.result', ['order' => $order->id]))
            ->assertSessionHas('error');

        $order->refresh();
        $this->assertSame('failed', $order->payment_status);
        $this->assertNull($order->paid_at);

        $product->refresh();
        $this->assertSame(5, $product->stock);
        $this->assertSame(0, $product->sales_count);
    }

    public function test_esewa_success_does_not_mark_paid_when_status_not_complete(): void
    {
        [$customer, $order, $product] = $this->checkoutWithEsewa();

        Http::fake([
            'https://esewa-status.example.test/*' => Http::response([
                'status' => 'PENDING',
                'total_amount' => number_format((float) $order->total, 2, '.', ''),
                'transaction_uuid' => $order->transaction_uuid,
            ]),
        ]);

        $callback = $this->signedCallback($order);

        $this->actingAs($customer)
            ->get('/customer/esewa/success?'.http_build_query($callback))
            ->assertRedirect(route('customer.esewa.result', ['order' => $order->id]))
            ->assertSessionHas('error');

        $order->refresh();
        $this->assertSame('failed', $order->payment_status);
        $this->assertNull($order->paid_at);

        $product->refresh();
        $this->assertSame(5, $product->stock);
    }

    public function test_esewa_success_stays_pending_when_status_check_fails(): void
    {
        [$customer, $order, $product] = $this->checkoutWithEsewa();

        Http::fake([
            'https://esewa-status.example.test/*' => Http::response(['status' => 'error'], 500),
        ]);

        $callback = $this->signedCallback($order);

        $this->actingAs($customer)
            ->get('/customer/esewa/success?'.http_build_query($callback))
            ->assertRedirect(route('customer.esewa.result', ['order' => $order->id]))
            ->assertSessionHas('error');

        $order->refresh();
        $this->assertSame('pending', $order->payment_status);
        $this->assertNull($order->paid_at);

        $product->refresh();
        $this->assertSame(5, $product->stock);
    }

    public function test_esewa_success_rejects_invalid_signature(): void
    {
        [$customer, $order, $product] = $this->checkoutWithEsewa();

        $this->actingAs($customer)
            ->get('/customer/esewa/success?data=not-valid&signature=not-valid')
            ->assertRedirect(route('customer.orders'))
            ->assertSessionHas('error');

        $order->refresh();
        $this->assertSame('pending', $order->payment_status);

        $product->refresh();
        $this->assertSame(5, $product->stock);
    }

    public function test_esewa_failure_marks_order_failed(): void
    {
        [$customer, $order] = $this->checkoutWithEsewa();

        $data = base64_encode(json_encode(['transaction_uuid' => $order->transaction_uuid]));

        $this->actingAs($customer)
            ->get('/customer/esewa/failure?data='.$data)
            ->assertRedirect(route('customer.esewa.result', ['order' => $order->id]))
            ->assertSessionHas('error');

        $order->refresh();
        $this->assertSame('failed', $order->payment_status);
        $this->assertNull($order->paid_at);
    }

    public function test_esewa_failure_without_reference_stays_pending(): void
    {
        [$customer, $order] = $this->checkoutWithEsewa();

        $this->actingAs($customer)
            ->get('/customer/esewa/failure')
            ->assertRedirect(route('customer.orders'))
            ->assertSessionHas('error');

        $order->refresh();
        $this->assertSame('pending', $order->payment_status);
    }
}
