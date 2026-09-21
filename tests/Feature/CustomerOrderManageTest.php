<?php

namespace Tests\Feature;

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

class CustomerOrderManageTest extends TestCase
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
        $category = Category::create(['name' => 'Cat', 'slug' => 'cat-'.Str::random(4)]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Manage Product',
            'slug' => 'manage-product-'.Str::random(4),
            'description' => 'test',
            'price' => 100,
            'discount_price' => null,
            'stock' => 5,
            'is_featured' => false,
            'is_active' => true,
        ]);
    }

    protected function makeOrderFor(User $customer, array $overrides = []): array
    {
        $product = $this->makeProduct();

        $order = Order::create(array_merge([
            'user_id' => $customer->id,
            'order_number' => 'ORD-MGR-'.Str::random(6),
            'total' => 125,
            'shipping' => 25,
            'ncm_delivery_charge' => 25,
            'ncm_from_branch' => 'TINKUNE',
            'ncm_to_branch' => 'POKHARA',
            'payment_method' => 'esewa',
            'payment_status' => 'pending',
            'status' => 'pending',
            'shipping_address' => 'Lakeside Road, Pokhara, Kaski, 33700, Nepal',
            'city' => 'Pokhara',
            'country' => 'Nepal',
            'phone' => '+977 9800000000',
            'phone_country_code' => '+977',
        ], $overrides));

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 100,
        ]);

        return [$order, $product];
    }

    protected function makeOrder(array $overrides = []): array
    {
        $customer = User::factory()->customer()->create();

        [$order, $product] = $this->makeOrderFor($customer, $overrides);

        return [$customer, $order, $product];
    }

    public function test_customer_can_edit_delivery_location_and_ncm_branch_is_recalculated(): void
    {
        [$customer, $order] = $this->makeOrder();

        $this->fakeNcmApi();

        $this->actingAs($customer)
            ->patch('/customer/orders/'.$order->id.'/location', [
                'shipping_address' => 'New Road, Butwal, Rupandehi, 32907, Nepal',
                'city' => 'Butwal',
                'country' => 'Nepal',
            ])
            ->assertSessionHas('success');

        $order->refresh();

        $this->assertSame('New Road, Butwal, Rupandehi, 32907, Nepal', $order->shipping_address);
        $this->assertSame('Butwal', $order->city);
        $this->assertSame('Nepal', $order->country);
        $this->assertSame('BUTWAL', $order->ncm_to_branch);
        $this->assertSame('125.00', (string) $order->total);
    }

    public function test_customer_cannot_edit_location_once_ncm_shipment_created(): void
    {
        [$customer, $order] = $this->makeOrder([
            'ncm_order_id' => '99999',
            'ncm_status' => 'Order Created',
        ]);

        $this->fakeNcmApi();

        $this->actingAs($customer)
            ->patch('/customer/orders/'.$order->id.'/location', [
                'shipping_address' => 'New Road, Butwal, Rupandehi, 32907, Nepal',
                'city' => 'Butwal',
                'country' => 'Nepal',
            ])
            ->assertSessionHas('error');

        $order->refresh();

        $this->assertSame('Pokhara', $order->city);
        $this->assertSame('Lakeside Road, Pokhara, Kaski, 33700, Nepal', $order->shipping_address);
        $this->assertSame('POKHARA', $order->ncm_to_branch);
    }

    public function test_customer_cannot_edit_location_for_cancelled_order(): void
    {
        [$customer, $order] = $this->makeOrder(['status' => 'cancelled']);

        $this->fakeNcmApi();

        $this->actingAs($customer)
            ->patch('/customer/orders/'.$order->id.'/location', [
                'shipping_address' => 'New Road, Butwal, Rupandehi, 32907, Nepal',
                'city' => 'Butwal',
                'country' => 'Nepal',
            ])
            ->assertSessionHas('error');

        $order->refresh();

        $this->assertSame('Pokhara', $order->city);
        $this->assertSame('POKHARA', $order->ncm_to_branch);
    }

    public function test_customer_can_edit_phone_number(): void
    {
        [$customer, $order] = $this->makeOrder();

        $this->actingAs($customer)
            ->patch('/customer/orders/'.$order->id.'/phone', [
                'phone_country_code' => '+977',
                'phone' => '9812345678',
            ])
            ->assertSessionHas('success');

        $order->refresh();

        $this->assertSame('+977 9812345678', $order->phone);
        $this->assertSame('+977', $order->phone_country_code);
        $this->assertSame('+977 9812345678', $customer->fresh()->phone);
    }

    public function test_customer_can_update_phone_for_cod_order_before_shipment_created(): void
    {
        [$customer, $order] = $this->makeOrder([
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'ncm_order_id' => null,
        ]);

        $this->actingAs($customer)
            ->patch('/customer/orders/'.$order->id.'/phone', [
                'phone_country_code' => '+977',
                'phone' => '9841000000',
            ])
            ->assertSessionHas('success');

        $order->refresh();

        $this->assertSame('+977 9841000000', $order->phone);
    }

    public function test_customer_can_delete_cancelled_order_only(): void
    {
        [$customer, $cancelled, $product] = $this->makeOrder([
            'status' => 'cancelled',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
        ]);

        [$otherCustomer] = $this->makeOrder(['status' => 'confirmed']);

        $this->actingAs($otherCustomer)
            ->delete('/customer/orders/'.$otherCustomer->orders()->first()->id)
            ->assertSessionHas('error');

        $this->assertFalse((bool) $otherCustomer->orders()->first()->fresh()->hidden_from_customer);

        $this->actingAs($customer)
            ->delete('/customer/orders/'.$cancelled->id)
            ->assertRedirect(route('customer.orders'))
            ->assertSessionHas('success');

        $this->assertTrue((bool) $cancelled->fresh()->hidden_from_customer);
        $this->assertNotNull($product->fresh()->id);

        $this->actingAs($customer)
            ->get(route('customer.orders'))
            ->assertOk()
            ->assertSee('No orders yet');

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $cancelled))
            ->assertForbidden();
    }

    public function test_delete_button_shown_only_for_cancelled_orders_on_my_orders(): void
    {
        $customer = User::factory()->customer()->create();
        [$cancelled] = $this->makeOrderFor($customer, ['status' => 'cancelled']);
        [$active] = $this->makeOrderFor($customer, ['status' => 'confirmed']);

        $this->actingAs($customer)
            ->get(route('customer.orders'))
            ->assertOk()
            ->assertSee('#'.$cancelled->order_number)
            ->assertSee('#'.$active->order_number)
            ->assertSee('Delete');
    }

    public function test_my_orders_index_shows_delete_only_for_cancelled(): void
    {
        [$cancelledCustomer] = $this->makeOrder(['status' => 'cancelled']);
        [$activeCustomer, $active] = $this->makeOrder(['status' => 'confirmed']);

        $this->actingAs($cancelledCustomer)
            ->get(route('customer.orders'))
            ->assertSee('Delete');

        $this->actingAs($activeCustomer)
            ->get(route('customer.orders'))
            ->assertOk()
            ->assertSee('#'.$active->order_number)
            ->assertDontSee('Delete');
    }

    public function test_unpaid_cod_order_shows_pay_now_with_both_gateways(): void
    {
        [$customer, $order] = $this->makeOrder([
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order))
            ->assertOk()
            ->assertSee('Pay Now with eSewa')
            ->assertSee('Pay Now with Khalti')
            ->assertSee('Edit Location')
            ->assertSee('Edit Phone');
    }

    public function test_pay_now_hidden_for_paid_and_cancelled_orders(): void
    {
        [$customer, $paid] = $this->makeOrder(['payment_status' => 'paid']);
        [$cancelledCustomer, $cancelled] = $this->makeOrder(['status' => 'cancelled']);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $paid))
            ->assertOk()
            ->assertDontSee('Pay Now');

        $this->actingAs($cancelledCustomer)
            ->get(route('customer.orders.show', $cancelled))
            ->assertOk()
            ->assertDontSee('Pay Now');
    }

    public function test_cancelled_order_cannot_be_paid_via_esewa(): void
    {
        [$customer, $order] = $this->makeOrder(['status' => 'cancelled']);

        $this->actingAs($customer)
            ->get('/customer/esewa/pay/'.$order->id)
            ->assertRedirect(route('customer.orders.show', $order))
            ->assertSessionHas('error');

        $order->refresh();

        $this->assertSame('pending', $order->payment_status);
    }

    public function test_paying_cod_order_via_esewa_does_not_double_deduct_stock_or_clear_cart(): void
    {
        [$customer, $order, $product] = $this->makeOrder([
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'ncm_order_id' => '99999',
            'ncm_status' => 'Order Created',
        ]);

        $product->decrement('stock', 1);
        $product->increment('sales_count', 1);

        CartItem::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $order->update(['transaction_uuid' => 'TXN-COD-MANAGE']);

        Http::fake([
            'https://esewa-status.example.test/*' => Http::response([
                'status' => 'COMPLETE',
                'total_amount' => number_format((float) $order->total, 2, '.', ''),
                'transaction_uuid' => $order->transaction_uuid,
            ]),
            'https://ncm.test/*' => Http::response([]),
        ]);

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
        $this->assertSame('TXNCODE123', $order->esewa_ref_id);
        $this->assertNotNull($order->paid_at);
        $this->assertNotNull($order->invoice_number);

        $product->refresh();
        $this->assertSame(4, $product->stock);
        $this->assertSame(1, $product->sales_count);
        $this->assertSame(1, CartItem::where('user_id', $customer->id)->count());
    }

    public function test_hidden_order_cannot_be_managed_by_owner_or_others(): void
    {
        [$customer, $order] = $this->makeOrder(['status' => 'cancelled']);

        $order->update(['hidden_from_customer' => true]);

        $other = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->patch('/customer/orders/'.$order->id.'/phone', [
                'phone_country_code' => '+977',
                'phone' => '9812345678',
            ])
            ->assertForbidden();

        $this->actingAs($other)
            ->delete('/customer/orders/'.$order->id)
            ->assertForbidden();

        $this->actingAs($other)
            ->get(route('customer.orders.show', $order))
            ->assertForbidden();
    }

    public function test_order_edit_actions_are_not_visible_in_dashboard_recent_orders(): void
    {
        [$customer, $hidden] = $this->makeOrder(['status' => 'cancelled']);
        $hidden->update(['hidden_from_customer' => true]);

        [$visibleCustomer, $visible] = $this->makeOrder(['status' => 'cancelled']);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertDontSee('#'.$hidden->order_number);

        $this->actingAs($visibleCustomer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('#'.$visible->order_number);
    }
}
