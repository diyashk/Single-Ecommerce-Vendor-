<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_customer_can_view_customer_dashboard(): void
    {
        $customer = User::factory()->customer()->create();
        $this->actingAs($customer)->get('/customer/dashboard')->assertOk();
    }

    public function test_admin_cannot_view_customer_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/customer/dashboard')->assertForbidden();
    }

    public function test_customer_cannot_view_admin_dashboard(): void
    {
        $customer = User::factory()->customer()->create();
        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_dashboard_redirects_by_role(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();

        // /dashboard redirects admins to the admin dashboard...
        $this->actingAs($admin)->get('/dashboard')->assertRedirect('/admin/dashboard');

        // ...and renders the dashboard view for customers (no redirect).
        $this->actingAs($customer)->get('/dashboard')->assertOk();
    }
}
