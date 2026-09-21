<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Log\Events\MessageLogged;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\Concerns\HasNcmSetup;
use Tests\TestCase;

class KhaltiPaymentTest extends TestCase
{
    use HasNcmSetup;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpNcm();
    }

    protected function makeProduct(): Product
    {
        $category = Category::create(['name' => 'Cat', 'slug' => 'cat']);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Khalti Product',
            'slug' => 'khalti-product',
            'description' => 'test',
            'price' => 100,
            'discount_price' => 90,
            'stock' => 5,
            'is_featured' => false,
            'is_active' => true,
        ]);
    }

    protected function checkoutWithKhalti(): array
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
            'payment_method' => 'khalti',
        ])->assertRedirect();

        $order = Order::where('user_id', $customer->id)->firstOrFail();

        return [$customer, $order, $product];
    }

    public function test_khalti_checkout_creates_pending_order(): void
    {
        [, $order] = $this->checkoutWithKhalti();

        $this->assertSame('khalti', $order->payment_method);
        $this->assertSame('pending', $order->payment_status);
        $this->assertNull($order->paid_at);
    }

    public function test_khalti_callback_verifies_and_marks_paid(): void
    {
        [$customer, $order, $product] = $this->checkoutWithKhalti();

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
            'tidx' => 'TIDX123',
            'amount' => '19000',
            'total_amount' => '19000',
            'purchase_order_id' => $order->order_number,
            'purchase_order_name' => 'Order '.$order->order_number,
        ]))->assertRedirect();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('TIDX123', $order->khalti_tidx);
        $this->assertNotNull($order->paid_at);

        $product->refresh();
        $this->assertSame(4, $product->stock);
        $this->assertSame(1, $product->sales_count);
    }

    public function test_khalti_callback_does_not_mark_paid_on_lookup_not_completed(): void
    {
        [$customer, $order] = $this->checkoutWithKhalti();

        Http::fake([
            '*/epayment/lookup/' => Http::response([
                'pidx' => 'PIDX123',
                'total_amount' => 19000,
                'status' => 'User canceled',
                'transaction_id' => null,
                'fee' => 0,
                'refunded' => false,
            ]),
        ]);

        $this->actingAs($customer)->get('/customer/khalti/callback?'.http_build_query([
            'pidx' => 'PIDX123',
            'status' => 'Completed',
            'total_amount' => '19000',
            'purchase_order_id' => $order->order_number,
        ]))->assertRedirect();

        $order->refresh();
        $this->assertSame('failed', $order->payment_status);
        $this->assertNull($order->paid_at);
    }

    public function test_khalti_callback_does_not_mark_paid_on_amount_mismatch(): void
    {
        [$customer, $order] = $this->checkoutWithKhalti();

        Http::fake([
            '*/epayment/lookup/' => Http::response([
                'pidx' => 'PIDX123',
                'total_amount' => 500,
                'status' => 'Completed',
                'transaction_id' => 'TIDX123',
                'fee' => 0,
                'refunded' => false,
            ]),
        ]);

        $this->actingAs($customer)->get('/customer/khalti/callback?'.http_build_query([
            'pidx' => 'PIDX123',
            'status' => 'Completed',
            'total_amount' => '500',
            'purchase_order_id' => $order->order_number,
        ]))->assertRedirect();

        $order->refresh();
        $this->assertSame('failed', $order->payment_status);
        $this->assertNull($order->paid_at);
    }

    public function test_khalti_callback_is_idempotent(): void
    {
        [$customer, $order, $product] = $this->checkoutWithKhalti();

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

        $query = '?'.http_build_query([
            'pidx' => 'PIDX123',
            'status' => 'Completed',
            'transaction_id' => 'TIDX123',
            'total_amount' => '19000',
            'purchase_order_id' => $order->order_number,
        ]);

        $this->actingAs($customer)->get('/customer/khalti/callback'.$query)->assertRedirect();
        $this->actingAs($customer)->get('/customer/khalti/callback'.$query)->assertRedirect();

        $order->refresh();
        $product->refresh();

        $this->assertSame('paid', $order->payment_status);
        $this->assertSame(4, $product->stock);
        $this->assertSame(1, $product->sales_count);
    }

    public function test_pay_redirects_to_khalti_payment_url_and_stores_pidx(): void
    {
        [$customer, $order] = $this->checkoutWithKhalti();

        Http::fake([
            '*/epayment/initiate/' => Http::response([
                'pidx' => 'PIDXNEW',
                'payment_url' => 'https://sandbox.khalti.com/payment/?pidx=PIDXNEW',
                'expires_at' => '2026-01-01T00:00:00+05:45',
                'expires_in' => 1800,
            ]),
        ]);

        $this->actingAs($customer)
            ->get('/customer/khalti/pay/'.$order->id)
            ->assertOk()
            ->assertSee('https://sandbox.khalti.com/payment/?pidx=PIDXNEW');

        $order->refresh();

        $this->assertSame('PIDXNEW', $order->khalti_pidx);
        $this->assertSame('pending', $order->payment_status);
        $this->assertNull($order->paid_at);
    }

    public function test_pay_shows_generic_error_and_logs_real_khalti_error_when_initiation_fails(): void
    {
        $captured = [];
        Log::listen(function (MessageLogged $event) use (&$captured) {
            $captured[] = $event;
        });

        [$customer, $order] = $this->checkoutWithKhalti();

        Http::fake([
            '*/epayment/initiate/' => Http::response(['detail' => 'Invalid token.', 'status_code' => 401], 401),
        ]);

        $this->actingAs($customer)
            ->get('/customer/khalti/pay/'.$order->id)
            ->assertRedirect(route('customer.khalti.result', ['order' => $order->id]))
            ->assertSessionHas('error', 'Could not initiate payment with Khalti. Please try again.');

        $order->refresh();

        $this->assertSame('pending', $order->payment_status);
        $this->assertNull($order->khalti_pidx);
        $this->assertNull($order->paid_at);

        $errors = array_values(array_filter($captured, fn ($event) => $event->level === 'error' && str_contains($event->message, 'Khalti initiate API error')));
        $warnings = array_values(array_filter($captured, fn ($event) => $event->level === 'warning' && str_contains($event->message, 'Khalti initiation failed')));

        $this->assertCount(1, $errors);
        $this->assertStringContainsString('Khalti initiate API error', $errors[0]->message);
        $this->assertSame(401, $errors[0]->context['http_status']);
        $this->assertStringContainsString('Invalid token.', $errors[0]->context['response_body']);
        $this->assertStringNotContainsString((string) config('khalti.secret_key'), $errors[0]->context['response_body']);

        $this->assertCount(1, $warnings);
        $this->assertStringContainsString('Khalti initiation failed', $warnings[0]->message);
        $this->assertEquals($order->id, $warnings[0]->context['order_id']);
        $this->assertSame($order->order_number, $warnings[0]->context['order_number']);
    }

    public function test_callback_does_not_mark_paid_when_lookup_fails(): void
    {
        $captured = [];
        Log::listen(function (MessageLogged $event) use (&$captured) {
            $captured[] = $event;
        });

        [$customer, $order] = $this->checkoutWithKhalti();

        Http::fake([
            '*/epayment/lookup/' => Http::response(['detail' => 'Invalid token.', 'status_code' => 401], 401),
        ]);

        $this->actingAs($customer)
            ->get('/customer/khalti/callback?'.http_build_query([
                'pidx' => 'PIDX123',
                'status' => 'Completed',
                'total_amount' => '19000',
                'purchase_order_id' => $order->order_number,
            ]))
            ->assertRedirect(route('customer.khalti.result', ['order' => $order->id]))
            ->assertSessionHas('error', 'Unable to verify payment with Khalti. Please try again.');

        $order->refresh();

        $this->assertSame('pending', $order->payment_status);
        $this->assertNull($order->paid_at);
        $this->assertNull($order->khalti_tidx);

        $warnings = array_values(array_filter($captured, fn ($event) => $event->level === 'warning'));

        $this->assertCount(1, $warnings);
        $this->assertStringContainsString('Khalti lookup failed', $warnings[0]->message);
        $this->assertSame(401, $warnings[0]->context['http_status']);
    }
}
