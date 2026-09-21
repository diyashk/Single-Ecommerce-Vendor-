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

class InvoiceTest extends TestCase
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
            'name' => 'Invoice Product',
            'slug' => 'invoice-product',
            'description' => 'test',
            'price' => 100,
            'discount_price' => 90,
            'stock' => 5,
            'is_featured' => false,
            'is_active' => true,
        ]);
    }

    protected function addressFor(User $customer): Address
    {
        return Address::create([
            'user_id' => $customer->id,
            'label' => 'Home',
            'address_line_1' => '42 Tech Avenue',
            'city' => 'Kathmandu',
            'state' => 'Bagmati',
            'postal_code' => '44600',
            'country' => 'Nepal',
            'is_default' => true,
        ]);
    }

    protected function checkout(User $customer, Product $product, string $method)
    {
        CartItem::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $address = $this->addressFor($customer);

        $this->fakeNcmApi();

        return $this->actingAs($customer)->post('/customer/orders/checkout', [
            'address_id' => $address->id,
            'phone_country_code' => '+977',
            'phone' => '9800000000',
            'notes' => null,
            'payment_method' => $method,
        ]);
    }

    public function test_cod_checkout_assigns_invoice_number_and_renders_invoice(): void
    {
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        $this->checkout($customer, $product, 'cod');

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->assertSame('unpaid', $order->payment_status);
        $this->assertNotNull($order->invoice_number);
        $this->assertSame(
            'INV-'.now()->year.'-'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT),
            $order->invoice_number
        );

        $this->actingAs($customer)
            ->get('/customer/orders/'.$order->id.'/invoice')
            ->assertOk()
            ->assertSee($order->invoice_number)
            ->assertSee('Cash on Delivery')
            ->assertSee('Unpaid');
    }

    public function test_cod_invoice_download_returns_pdf(): void
    {
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        $this->checkout($customer, $product, 'cod');

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $response = $this->actingAs($customer)
            ->get('/customer/orders/'.$order->id.'/invoice/download')
            ->assertOk();

        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString($order->invoice_download_name, $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_esewa_paid_order_generates_invoice(): void
    {
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        $this->checkout($customer, $product, 'esewa');
        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($customer)->get('/customer/esewa/pay/'.$order->id)->assertOk();
        $order->refresh();

        $this->assertNull($order->invoice_number);

        Http::fake([
            'https://esewa-status.example.test/*' => Http::response([
                'status' => 'COMPLETE',
                'total_amount' => number_format((float) $order->total, 2, '.', ''),
                'transaction_uuid' => $order->transaction_uuid,
            ]),
        ]);

        $payload = [
            'amount' => number_format((float) $order->total, 2, '.', ''),
            'product_code' => config('esewa.product_code'),
            'status' => 'COMPLETE',
            'total_amount' => number_format((float) $order->total, 2, '.', ''),
            'transaction_code' => 'TXNCODE123',
            'transaction_uuid' => $order->transaction_uuid,
            'signed_field_names' => 'total_amount,transaction_uuid,product_code',
        ];

        $this->actingAs($customer)->get('/customer/esewa/success?'.http_build_query([
            'data' => base64_encode(json_encode($payload)),
            'signature' => (new EsewaService)->sign($payload, 'total_amount,transaction_uuid,product_code'),
        ]))->assertRedirect();

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertNotNull($order->invoice_number);

        $this->actingAs($customer)
            ->get('/customer/orders/'.$order->id.'/invoice')
            ->assertOk()
            ->assertSee($order->invoice_number)
            ->assertSee('eSewa')
            ->assertSee('Paid');

        $response = $this->actingAs($customer)
            ->get('/customer/orders/'.$order->id.'/invoice/download')
            ->assertOk();
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_khalti_paid_order_generates_invoice(): void
    {
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        $this->checkout($customer, $product, 'khalti');
        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->assertNull($order->invoice_number);

        Http::fake([
            '*/epayment/lookup/' => Http::response([
                'pidx' => 'PIDX123',
                'total_amount' => 19000,
                'status' => 'Completed',
                'transaction_id' => 'TIDX123',
                'fee' => 0,
                'refunded' => false,
            ]),
        ]);

        $this->actingAs($customer)->get('/customer/khalti/callback?'.http_build_query([
            'pidx' => 'PIDX123',
            'status' => 'Completed',
            'transaction_id' => 'TIDX123',
            'total_amount' => '19000',
            'purchase_order_id' => $order->order_number,
        ]))->assertRedirect();

        $order->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertNotNull($order->invoice_number);

        $this->actingAs($customer)
            ->get('/customer/orders/'.$order->id.'/invoice')
            ->assertOk()
            ->assertSee($order->invoice_number)
            ->assertSee('Khalti')
            ->assertSee('Paid');
    }

    public function test_customer_cannot_view_another_customers_invoice(): void
    {
        $customer = User::factory()->customer()->create();
        $other = User::factory()->customer()->create();
        $product = $this->makeProduct();

        $this->checkout($customer, $product, 'cod');
        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($other)
            ->get('/customer/orders/'.$order->id.'/invoice')
            ->assertForbidden();

        $this->actingAs($other)
            ->get('/customer/orders/'.$order->id.'/invoice/download')
            ->assertForbidden();
    }

    public function test_esewa_pending_order_has_no_invoice_until_paid(): void
    {
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        $this->checkout($customer, $product, 'esewa');
        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($customer)
            ->get('/customer/orders/'.$order->id.'/invoice')
            ->assertNotFound();
    }

    public function test_admin_can_view_and_download_any_order_invoice(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        $this->checkout($customer, $product, 'cod');
        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id.'/invoice')
            ->assertOk()
            ->assertSee($order->invoice_number);

        $response = $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id.'/invoice/download')
            ->assertOk();
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_verified_khalti_payment_assigns_invoice_number(): void
    {
        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        $this->checkout($customer, $product, 'khalti');
        $order = Order::where('user_id', $customer->id)->firstOrFail();

        $this->assertNull($order->invoice_number);

        $this->fakeNcmApi(100.0, [
            '*/epayment/lookup/' => Http::response([
                'pidx' => 'PIDX123',
                'total_amount' => (int) round($order->total * 100),
                'status' => 'Completed',
                'transaction_id' => 'TIDX123',
                'fee' => 0,
                'refunded' => false,
            ]),
        ]);

        $this->actingAs($customer)->get('/customer/khalti/callback?'.http_build_query([
            'pidx' => 'PIDX123',
            'status' => 'Completed',
            'total_amount' => (string) ((int) round($order->total * 100)),
            'purchase_order_id' => $order->order_number,
        ]))->assertRedirect();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertNotNull($order->invoice_number);
    }
}
