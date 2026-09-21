<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\Concerns\HasNcmSetup;
use Tests\TestCase;

class AdminNcmDestinationTest extends TestCase
{
    use HasNcmSetup;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpNcm();
    }

    protected function makeOrder(string $city, string $state, string $shippingAddress): Order
    {
        $customer = User::factory()->customer()->create();

        return Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-NCMDST-'.Str::random(6),
            'total' => 250,
            'shipping' => 100,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'pending',
            'shipping_address' => $shippingAddress,
            'city' => $city,
            'country' => 'Nepal',
            'phone' => '+977 9800000000',
            'phone_country_code' => '+977',
        ]);
    }

    public function test_admin_order_show_displays_resolved_destination_branch_as_read_only(): void
    {
        $this->fakeNcmApi();

        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder('Pokhara', 'Gandaki', 'Lakeside Road, Pokhara, Gandaki, 33700, Nepal');

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('To (destination) branch', false)
            ->assertSee('POKHARA')
            ->assertDontSee('name="to_branch"')
            ->assertDontSee('Select destination branch')
            ->assertSee('Create / Retry NCM Shipment');
    }

    public function test_admin_order_show_shows_warning_and_disables_button_when_location_unresolvable(): void
    {
        $this->fakeNcmApi();

        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder('Janakpur', 'Madhesh', 'Station Road, Janakpur, Madhesh, 32900, Nepal');

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('To (destination) branch', false)
            ->assertSee('Destination branch could not be determined')
            ->assertSee('disabled')
            ->assertDontSee('name="to_branch"');
    }

    public function test_admin_create_shipment_uses_automatically_resolved_destination_branch(): void
    {
        $this->fakeNcmApi();

        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder('Pokhara', 'Gandaki', 'Lakeside Road, Pokhara, Gandaki, 33700, Nepal');

        $this->actingAs($admin)
            ->post('/admin/orders/'.$order->id.'/ncm/shipment', [
                'from_branch' => 'TINKUNE',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $order->refresh();

        $this->assertSame('99999', $order->ncm_order_id);
        $this->assertSame('TINKUNE', $order->ncm_from_branch);
        $this->assertSame('POKHARA', $order->ncm_to_branch);
        $this->assertSame('Order Created', $order->ncm_status);

        Http::assertSent(function ($request) {
            return $request->url() === config('services.ncm.base_url').'/v1/order/create'
                && data_get($request->data(), 'fbranch') === 'TINKUNE'
                && data_get($request->data(), 'branch') === 'POKHARA';
        });
    }

    public function test_admin_create_shipment_blocked_when_destination_cannot_be_determined(): void
    {
        $this->fakeNcmApi();

        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder('Janakpur', 'Madhesh', 'Station Road, Janakpur, Madhesh, 32900, Nepal');

        $this->actingAs($admin)
            ->post('/admin/orders/'.$order->id.'/ncm/shipment', [
                'from_branch' => 'TINKUNE',
                'to_branch' => 'POKHARA',
            ])
            ->assertRedirect()
            ->assertSessionHas('error', 'Destination branch could not be determined from the customer delivery location. Update the delivery address before creating the NCM shipment.');

        $order->refresh();

        $this->assertNull($order->ncm_order_id);
        $this->assertNull($order->ncm_to_branch);
    }

    public function test_admin_order_show_recalculates_destination_from_updated_location(): void
    {
        $this->fakeNcmApi();

        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder('Pokhara', 'Gandaki', 'Lakeside Road, Pokhara, Gandaki, 33700, Nepal');

        $order->update([
            'city' => 'Butwal',
            'shipping_address' => 'Main Road, Butwal, Rupandehi, 32907, Nepal',
        ]);

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('BUTWAL')
            ->assertDontSee('POKHARA');

        $this->actingAs($admin)
            ->post('/admin/orders/'.$order->id.'/ncm/shipment', [
                'from_branch' => 'TINKUNE',
            ])
            ->assertRedirect();

        $order->refresh();

        $this->assertSame('BUTWAL', $order->ncm_to_branch);
    }

    public function test_admin_order_show_reuses_stored_branch_and_shows_connection_error_when_branch_api_unavailable(): void
    {
        $this->fakeNcmApi(100.0, [
            config('services.ncm.base_url').'/v2/branches' => Http::response([], 500),
        ]);

        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder('Pokhara', 'Gandaki', 'Lakeside Road, Pokhara, Gandaki, 33700, Nepal');

        $order->update(['ncm_to_branch' => 'POKHARA']);

        $this->actingAs($admin)
            ->get('/admin/orders/'.$order->id)
            ->assertOk()
            ->assertSee('Could not reach the NCM portal.')
            ->assertSee('POKHARA')
            ->assertSee('Create / Retry NCM Shipment')
            ->assertDontSee('<button type="submit" disabled', false);
    }

    public function test_admin_create_shipment_uses_stored_destination_when_branch_api_unavailable(): void
    {
        $this->fakeNcmApi(100.0, [
            config('services.ncm.base_url').'/v2/branches' => Http::response([], 500),
        ]);

        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder('Pokhara', 'Gandaki', 'Lakeside Road, Pokhara, Gandaki, 33700, Nepal');

        $order->update(['ncm_to_branch' => 'POKHARA']);

        $this->actingAs($admin)
            ->post('/admin/orders/'.$order->id.'/ncm/shipment', [
                'from_branch' => 'TINKUNE',
            ])
            ->assertRedirect()
            ->assertSessionHas('status');

        $order->refresh();

        $this->assertSame('99999', $order->ncm_order_id);
        $this->assertSame('POKHARA', $order->ncm_to_branch);

        Http::assertSent(function ($request) {
            return $request->url() === config('services.ncm.base_url').'/v1/order/create'
                && data_get($request->data(), 'fbranch') === 'TINKUNE'
                && data_get($request->data(), 'branch') === 'POKHARA';
        });
    }

    public function test_admin_create_shipment_flashes_visible_error_when_ncm_create_call_fails(): void
    {
        $this->fakeNcmApi(100.0, [
            config('services.ncm.base_url').'/v2/branches' => Http::response([], 500),
            config('services.ncm.base_url').'/v1/order/create' => Http::response([], 500),
        ]);

        $admin = User::factory()->admin()->create();

        $order = $this->makeOrder('Pokhara', 'Gandaki', 'Lakeside Road, Pokhara, Gandaki, 33700, Nepal');

        $order->update(['ncm_to_branch' => 'POKHARA']);

        $this->actingAs($admin)
            ->post('/admin/orders/'.$order->id.'/ncm/shipment', [
                'from_branch' => 'TINKUNE',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $sessionError = session('error');

        $order->refresh();

        $this->assertStringContainsString('NCM shipment could not be created', $sessionError);
        $this->assertNull($order->ncm_order_id);

        Http::assertSent(fn ($request) => $request->url() === config('services.ncm.base_url').'/v1/order/create');
    }
}
