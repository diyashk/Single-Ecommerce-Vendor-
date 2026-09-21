<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\HasNcmSetup;
use Tests\TestCase;

class AdminFeatureTest extends TestCase
{
    use HasNcmSetup;
    use RefreshDatabase;

    protected function makeProduct(): Product
    {
        $category = Category::create(['name' => 'Test Category', 'slug' => 'test-category']);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Test Product',
            'slug' => 'test-product',
            'description' => 'A test product.',
            'price' => 100,
            'discount_price' => 90,
            'stock' => 10,
            'is_featured' => false,
            'is_active' => true,
            'rating' => 0,
            'sales_count' => 0,
        ]);
    }

    public function test_order_stores_customer_location_from_checkout(): void
    {
        $this->setUpNcm();

        $customer = User::factory()->customer()->create();
        $product = $this->makeProduct();

        CartItem::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 2,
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
            'notes' => 'Call on arrival.',
            'payment_method' => 'cod',
        ])->assertRedirect();

        $order = Order::first();

        $this->assertNotNull($order);
        $this->assertStringContainsString('42 Tech Avenue', $order->shipping_address);
        $this->assertStringContainsString('Kathmandu', $order->shipping_address);
        $this->assertStringContainsString('Nepal', $order->shipping_address);
        $this->assertSame('+977 9800000000', $order->phone);
        $this->assertSame('+977', $order->phone_country_code);
        $this->assertSame(100.00, (float) $order->shipping);
        $this->assertSame(280.00, (float) $order->total);
        $this->assertSame('pending', $order->status);
        $this->assertSame('cod', $order->payment_method);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertNull($order->paid_at);
        $this->assertSame(2, $order->items()->first()->quantity);
    }

    public function test_admin_order_show_displays_customer_location(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-TEST123',
            'total' => 100,
            'status' => 'pending',
            'shipping_address' => '42 Tech Avenue, Kathmandu, Bagmati 44600, Nepal',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
            'phone' => '+977 9800000000',
            'phone_country_code' => '+977',
            'notes' => null,
        ]);

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('Customer Location')
            ->assertSee('42 Tech Avenue, Kathmandu, Bagmati 44600, Nepal')
            ->assertSee('Kathmandu, Nepal')
            ->assertSee($customer->name)
            ->assertSee($customer->email)
            ->assertSee('+977 9800000000');
    }

    public function test_customer_orders_show_per_order_location(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-LOC999',
            'total' => 50,
            'status' => 'completed',
            'shipping_address' => '15 Diff Street, Kathmandu, Bagmati 44600, Nepal',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
        ]);

        $this->actingAs($admin)
            ->get('/admin/customers/'.$customer->id)
            ->assertOk()
            ->assertSee('15 Diff Street, Kathmandu, Bagmati 44600, Nepal');
    }

    public function test_admin_can_view_and_update_profile(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Original Admin',
            'email' => 'admin@test.com',
            'phone' => '+1 555 0100',
        ]);

        $this->actingAs($admin)->get('/admin/profile')
            ->assertOk()
            ->assertSee('Profile')
            ->assertSee('Original Admin')
            ->assertSee('admin@test.com')
            ->assertSee('+1 555 0100');

        $this->actingAs($admin)->patch('/admin/profile', [
            'name' => 'Updated Admin',
            'email' => 'newadmin@test.com',
            'phone' => '+1 555 0199',
        ])->assertRedirect();

        $admin->refresh();
        $this->assertSame('Updated Admin', $admin->name);
        $this->assertSame('newadmin@test.com', $admin->email);
        $this->assertSame('+1 555 0199', $admin->phone);
        $this->assertNull($admin->email_verified_at);
    }

    public function test_admin_password_change_requires_correct_current_password(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('old-password'),
        ]);

        $this->actingAs($admin)->patch('/admin/profile/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasErrors('current_password');

        $admin->refresh();
        $this->assertTrue(Hash::check('old-password', $admin->password));

        $this->actingAs($admin)->patch('/admin/profile/password', [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();

        $admin->refresh();
        $this->assertTrue(Hash::check('new-password', $admin->password));
    }

    public function test_admin_password_change_requires_matching_confirmation(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('old-password'),
        ]);

        $this->actingAs($admin)->patch('/admin/profile/password', [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors('password');
    }

    public function test_admin_can_update_store_settings(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/settings')
            ->assertOk()
            ->assertSee('Settings')
            ->assertSee('Admin Control Center');

        $this->actingAs($admin)->patch('/admin/settings', [
            'section' => 'appearance',
            'site_theme' => 'dark',
            'primary_color' => 'blue',
        ])->assertRedirect();

        $this->assertSame('dark', Setting::get('site_theme'));
        $this->assertSame('blue', Setting::get('primary_color'));

        $this->actingAs($admin)->patch('/admin/settings', [
            'section' => 'registration',
            'customer_registration' => '0',
        ])->assertRedirect();

        $this->assertSame('0', Setting::get('customer_registration'));

        $this->actingAs($admin)->patch('/admin/settings', [
            'section' => 'maintenance',
            'maintenance_mode' => '1',
        ])->assertRedirect();

        $this->assertSame('1', Setting::get('maintenance_mode'));

        Setting::query()->delete();
    }

    public function test_admin_can_update_general_store_information(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/settings')
            ->assertOk()
            ->assertSee('General')
            ->assertSee('Orders & Checkout')
            ->assertSee('Shipping')
            ->assertSee('Customer')
            ->assertSee('System')
            ->assertSee('Admin Control Center');

        $this->actingAs($admin)->patch('/admin/settings', [
            'section' => 'general',
            'store_name' => 'Tech Spot Plus',
            'store_address' => 'Ram Mandir, Butwal',
            'store_phone' => '9800000000',
            'store_email' => 'orders@techspot.test',
        ])->assertRedirect('/admin/settings?tab=general');

        $this->assertSame('Tech Spot Plus', Setting::get('store_name'));
        $this->assertSame('Ram Mandir, Butwal', Setting::get('store_address'));
        $this->assertSame('9800000000', Setting::get('store_phone'));
        $this->assertSame('orders@techspot.test', Setting::get('store_email'));

        $this->actingAs($admin)->patch('/admin/settings', [
            'section' => 'general',
            'store_name' => '',
        ])->assertSessionHasErrors('store_name');

        Setting::query()->delete();
    }

    public function test_admin_order_show_summary_displays_payment_status_for_cod(): void
    {
        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder(['payment_method' => 'cod', 'payment_status' => 'unpaid']);

        $response = $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk();

        $response->assertSeeInOrder(['Subtotal', 'NCM Delivery Charge', 'Order Total', 'Payment Status']);
        $response->assertSee('Unpaid');
    }

    public function test_admin_order_show_displays_paid_for_esewa_order(): void
    {
        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder([
            'payment_method' => 'esewa',
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('Paid');
    }

    public function test_admin_order_show_displays_paid_for_khalti_order(): void
    {
        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder([
            'payment_method' => 'khalti',
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('Paid');
    }

    public function test_admin_order_show_has_no_manual_status_or_payment_controls(): void
    {
        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder();

        $response = $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk();

        $response->assertDontSee('Update Status');
        $response->assertDontSee('Payment Information');
        $response->assertDontSee('Record payment as');
        $response->assertDontSee('Update Payment Status');
        $response->assertDontSee('/admin/orders/'.$order->id.'/status');
        $response->assertDontSee('/admin/orders/'.$order->id.'/payment-status');
    }

    protected function makeOrder(array $attributes = []): Order
    {
        $customer = User::factory()->customer()->create();

        return Order::create(array_merge([
            'user_id' => $customer->id,
            'order_number' => 'ORD-ADMIN'.random_int(1000, 9999),
            'total' => 280,
            'shipping' => 100,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'shipping_address' => '42 Tech Avenue, Kathmandu, Nepal',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
            'phone' => '+977 9800000000',
            'phone_country_code' => '+977',
            'notes' => null,
        ], $attributes));
    }

    public function test_customer_cannot_access_admin_profile_or_settings(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/admin/profile')->assertForbidden();
        $this->actingAs($customer)->get('/admin/settings')->assertForbidden();

        $this->actingAs($customer)->patch('/admin/profile', [
            'name' => 'Hacker',
            'email' => 'hacker@test.com',
        ])->assertForbidden();

        $this->actingAs($customer)->patch('/admin/settings', [
            'store_name' => 'Hacked Store',
        ])->assertForbidden();
    }

    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $this->get('/admin/profile')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
    }
}
