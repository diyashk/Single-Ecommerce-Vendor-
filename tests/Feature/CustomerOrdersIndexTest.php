<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerOrdersIndexTest extends TestCase
{
    use RefreshDatabase;

    protected function makeProduct(array $attributes = []): Product
    {
        $categoryName = $attributes['category'] ?? 'Headphones';

        $category = Category::firstOrCreate(
            ['slug' => Str::slug($categoryName)],
            ['name' => $categoryName],
        );

        unset($attributes['category']);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Test Product',
            'slug' => 'test-product-'.uniqid(),
            'description' => 'test',
            'price' => 100,
            'discount_price' => null,
            'image' => 'products/phone.jpg',
            'stock' => 10,
            'is_featured' => false,
            'is_active' => true,
        ], $attributes));
    }

    protected function makeOrder(User $customer, array $overrides = []): Order
    {
        return Order::create(array_merge([
            'user_id' => $customer->id,
            'order_number' => 'ORD-'.strtoupper(uniqid()),
            'total' => 999,
            'shipping' => 100,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'shipping_address' => 'Kathmandu, Nepal',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
            'phone' => '+977 9800000000',
        ], $overrides));
    }

    protected function addItem(Order $order, Product $product, int $quantity = 1): OrderItem
    {
        return OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $product->effective_price,
        ]);
    }

    public function test_order_card_shows_single_product_preview(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer);
        $this->addItem($order, $this->makeProduct(['name' => 'iPhone 15']), 1);

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertSee('iPhone 15')
            ->assertSee('Qty: 1')
            ->assertSee('/storage/products/phone.jpg', false)
            ->assertSee('View Details');
    }

    public function test_order_card_shows_multiple_different_products_with_more_indicator(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer);

        $this->addItem($order, $this->makeProduct(['name' => 'Product Alpha']), 1);
        $this->addItem($order, $this->makeProduct(['name' => 'Product Beta']), 1);
        $this->addItem($order, $this->makeProduct(['name' => 'Product Gamma']), 1);
        $this->addItem($order, $this->makeProduct(['name' => 'Product Delta']), 1);

        $response = $this->actingAs($customer)->get('/customer/orders')->assertOk();

        $response->assertSee('Product Alpha');
        $response->assertSee('Product Beta');
        $response->assertSee('Product Gamma');
        $response->assertDontSee('Product Delta');
        $response->assertSee('+1 more product');
    }

    public function test_item_count_reflects_order_items_not_preview_limit(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer, ['total' => 999]);

        $this->addItem($order, $this->makeProduct(['name' => 'One']), 1);
        $this->addItem($order, $this->makeProduct(['name' => 'Two']), 1);
        $this->addItem($order, $this->makeProduct(['name' => 'Three']), 1);
        $this->addItem($order, $this->makeProduct(['name' => 'Four']), 1);

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertSee('Items')
            ->assertSee('4');
    }

    public function test_order_card_shows_quantity_for_multiple_quantities_of_one_product(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer);
        $this->addItem($order, $this->makeProduct(['name' => 'Bulk Item']), 3);

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertSee('Bulk Item')
            ->assertSee('Qty: 3');
    }

    public function test_product_without_image_uses_existing_fallback(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer);
        $this->addItem($order, $this->makeProduct([
            'name' => 'Wired Headphones',
            'image' => null,
            'category' => 'Headphones',
        ]));

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertSee('images/products/headphones.svg', false);
    }

    public function test_cancelled_order_hides_cancel_button(): void
    {
        Setting::set('order_cancellation', '1');

        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer, ['status' => 'cancelled']);
        $this->addItem($order, $this->makeProduct(), 1);

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertSee('Cancelled')
            ->assertDontSee('>Cancel<', false);
    }

    public function test_pending_order_shows_cancel_button_and_it_still_works(): void
    {
        Setting::set('order_cancellation', '1');

        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer, ['status' => 'pending']);
        $this->addItem($order, $this->makeProduct(), 1);

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertSee('Cancel');

        $this->actingAs($customer)
            ->patch(route('customer.orders.cancel', $order))
            ->assertRedirect();

        $this->assertSame('cancelled', $order->refresh()->status);
    }

    public function test_paid_order_hides_unpaid_payment_badge(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer, ['payment_status' => 'paid']);
        $this->addItem($order, $this->makeProduct(), 1);

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertDontSee('unpaid');
    }

    public function test_unpaid_cod_order_shows_payment_badge(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer, ['payment_status' => 'unpaid']);
        $this->addItem($order, $this->makeProduct(), 1);

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertSee('unpaid');
    }

    public function test_customer_only_sees_their_own_orders(): void
    {
        $customer = User::factory()->customer()->create();
        $other = User::factory()->customer()->create();

        $ownOrder = $this->makeOrder($customer, ['order_number' => 'ORD-MINE123']);
        $this->addItem($ownOrder, $this->makeProduct(['name' => 'My Product']), 1);

        $otherOrder = $this->makeOrder($other, ['order_number' => 'ORD-THEIRS456']);
        $this->addItem($otherOrder, $this->makeProduct(['name' => 'Their Product']), 1);

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertSee('ORD-MINE123')
            ->assertSee('My Product')
            ->assertDontSee('ORD-THEIRS456')
            ->assertDontSee('Their Product');
    }

    public function test_view_details_link_still_works(): void
    {
        $customer = User::factory()->customer()->create();
        $order = $this->makeOrder($customer);
        $this->addItem($order, $this->makeProduct(), 1);

        $this->actingAs($customer)
            ->get('/customer/orders')
            ->assertOk()
            ->assertSee(route('customer.orders.show', $order), false);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order))
            ->assertOk();
    }
}
