<?php

namespace Tests\Feature;

use App\Exceptions\NcmApiException;
use App\Jobs\CreateNcmShipment;
use App\Models\Address;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\EsewaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\Concerns\HasNcmSetup;
use Tests\TestCase;

class NcmShipmentCreationTest extends TestCase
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
            'name' => 'NCM Product',
            'slug' => 'ncm-product',
            'description' => 'test',
            'price' => 150,
            'discount_price' => null,
            'stock' => 5,
            'is_featured' => false,
            'is_active' => true,
        ]);
    }

    protected function placeCodOrder(string $phoneNumber = '9800000000', string $phoneCode = '+977'): Order
    {
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        CartItem::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        Address::create([
            'user_id' => $customer->id,
            'label' => 'Home',
            'address_line_1' => 'Lakeside Road',
            'city' => 'Pokhara',
            'state' => 'Gandaki',
            'postal_code' => '33700',
            'country' => 'Nepal',
            'is_default' => true,
        ]);

        $this->fakeNcmApi();

        $this->actingAs($customer)->post('/customer/orders/checkout', [
            'address_id' => $customer->addresses()->first()->id,
            'phone_country_code' => $phoneCode,
            'phone' => $phoneNumber,
            'notes' => null,
            'payment_method' => 'cod',
        ])->assertSessionHas('success');

        return Order::where('user_id', $customer->id)->firstOrFail();
    }

    protected function makeDirectOrder(): Order
    {
        $customer = User::factory()->customer()->create();

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-NCM-'.Str::random(6),
            'total' => 250,
            'shipping' => 100,
            'ncm_delivery_charge' => 100,
            'ncm_from_branch' => 'TINKUNE',
            'ncm_to_branch' => 'POKHARA',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'shipping_address' => 'Lakeside Road, Pokhara, Gandaki, 33700, Nepal',
            'city' => 'Pokhara',
            'country' => 'Nepal',
            'phone' => '+977 9800000000',
            'phone_country_code' => '+977',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $this->makeProduct()->id,
            'quantity' => 1,
            'price' => 150,
        ]);

        return $order;
    }

    public function test_cod_checkout_creates_order_then_ncm_shipment_with_normalized_phone(): void
    {
        $order = $this->placeCodOrder();

        $order->refresh();

        $this->assertSame('cod', $order->payment_method);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame('99999', $order->ncm_order_id);
        $this->assertSame('Order Created', $order->ncm_status);
        $this->assertSame('TINKUNE', $order->ncm_from_branch);
        $this->assertSame('POKHARA', $order->ncm_to_branch);
        $this->assertSame(100.0, (float) $order->ncm_delivery_charge);

        $baseUrl = config('services.ncm.base_url');

        Http::assertSent(function ($request) use ($baseUrl, $order) {
            if ($request->url() !== $baseUrl.'/v1/order/create') {
                return false;
            }

            $payload = $request->data();

            return data_get($payload, 'phone') === '9800000000'
                && data_get($payload, 'fbranch') === 'TINKUNE'
                && data_get($payload, 'branch') === 'POKHARA'
                && data_get($payload, 'cod_charge') === '250.00'
                && data_get($payload, 'delivery_type') === 'Door2Door'
                && data_get($payload, 'vref_id') === $order->order_number;
        });
    }

    public function test_esewa_paid_order_triggers_ncm_shipment(): void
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
            'address_line_1' => 'Lakeside Road',
            'city' => 'Pokhara',
            'state' => 'Gandaki',
            'postal_code' => '33700',
            'country' => 'Nepal',
            'is_default' => true,
        ]);

        $this->fakeNcmApi(100.0, [
            'https://esewa-status.example.test/*' => Http::response([
                'status' => 'COMPLETE',
                'total_amount' => '250.00',
                'transaction_uuid' => 'txn-generic',
            ]),
        ]);

        $this->actingAs($customer)->post('/customer/orders/checkout', [
            'address_id' => $address->id,
            'phone_country_code' => '+977',
            'phone' => '9800000000',
            'notes' => null,
            'payment_method' => 'esewa',
        ])->assertRedirect();

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->assertNull($order->ncm_order_id);

        $this->actingAs($customer)
            ->get('/customer/esewa/pay/'.$order->id)
            ->assertOk();

        $order->refresh();

        $service = new EsewaService;

        $payload = [
            'amount' => number_format((float) $order->total, 2, '.', ''),
            'product_code' => config('esewa.product_code'),
            'status' => 'COMPLETE',
            'total_amount' => number_format((float) $order->total, 2, '.', ''),
            'transaction_code' => 'TXNCODE123',
            'transaction_uuid' => $order->transaction_uuid,
            'signed_field_names' => 'transaction_code,status,total_amount,transaction_uuid,product_code,signed_field_names',
        ];

        $payload['signature'] = $service->sign($payload, $payload['signed_field_names']);

        $this->actingAs($customer)
            ->get('/customer/esewa/success?'.http_build_query([
                'data' => base64_encode(json_encode($payload)),
            ]))
            ->assertRedirect(route('customer.esewa.result', ['order' => $order->id]))
            ->assertSessionHas('success');

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('99999', $order->ncm_order_id);
        $this->assertSame('Order Created', $order->ncm_status);
    }

    public function test_khalti_paid_order_triggers_ncm_shipment(): void
    {
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        CartItem::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        Address::create([
            'user_id' => $customer->id,
            'label' => 'Home',
            'address_line_1' => 'Lakeside Road',
            'city' => 'Pokhara',
            'state' => 'Gandaki',
            'postal_code' => '33700',
            'country' => 'Nepal',
            'is_default' => true,
        ]);

        $this->fakeNcmApi(100.0, [
            '*/epayment/lookup/' => Http::response([
                'pidx' => 'PIDX123',
                'total_amount' => 25000,
                'status' => 'Completed',
                'transaction_id' => 'TIDX123',
                'fee' => 0,
                'refunded' => false,
            ]),
        ]);

        $this->actingAs($customer)->post('/customer/orders/checkout', [
            'address_id' => $customer->addresses()->first()->id,
            'phone_country_code' => '+977',
            'phone' => '9800000000',
            'notes' => null,
            'payment_method' => 'khalti',
        ])->assertRedirect();

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->assertNull($order->ncm_order_id);

        $this->actingAs($customer)->get('/customer/khalti/callback?'.http_build_query([
            'pidx' => 'PIDX123',
            'status' => 'Completed',
            'transaction_id' => 'TIDX123',
            'total_amount' => '25000',
            'purchase_order_id' => $order->order_number,
        ]))->assertRedirect();

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('TIDX123', $order->khalti_tidx);
        $this->assertSame('99999', $order->ncm_order_id);
        $this->assertSame('Order Created', $order->ncm_status);

        $baseUrl = config('services.ncm.base_url');

        Http::assertSent(function ($request) use ($baseUrl, $order) {
            return $request->url() === $baseUrl.'/v1/order/create'
                && $request['phone'] === '9800000000'
                && $request['vref_id'] === $order->order_number;
        });
    }

    public function test_ncm_failure_keeps_laravel_order_and_marks_shipment_failed(): void
    {
        $this->fakeNcmApi(100.0, [
            config('services.ncm.base_url').'/v1/order/create' => Http::response([
                'Message' => [],
                'Error' => ['phone' => 'Invalid/Empty Phone Number'],
            ], 400),
        ]);

        $order = $this->makeDirectOrder();

        try {
            CreateNcmShipment::dispatch($order->id);
            $this->fail('Expected NcmApiException to be rethrown.');
        } catch (NcmApiException $e) {
            $this->assertNotNull($e->errorMessage);
            $this->assertSame(400, $e->httpStatus);
        }

        $order->refresh();

        $this->assertNotNull($order->id);
        $this->assertNull($order->ncm_order_id);
        $this->assertSame('failed', $order->ncm_status);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame('pending', $order->status);
    }

    public function test_ncm_response_without_order_id_is_not_claimed_created(): void
    {
        $this->fakeNcmApi(100.0, [
            config('services.ncm.base_url').'/v1/order/create' => Http::response([
                'Message' => 'Order Successfully Created',
            ], 200),
        ]);

        $order = $this->makeDirectOrder();

        try {
            CreateNcmShipment::dispatch($order->id);
            $this->fail('Expected NcmApiException to be rethrown.');
        } catch (NcmApiException $e) {
            $this->assertSame('NCM did not return an order id in its response.', $e->getMessage());
        }

        $order->refresh();

        $this->assertNull($order->ncm_order_id);
        $this->assertSame('failed', $order->ncm_status);
    }
}
