<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandSpecCompareTest extends TestCase
{
    use RefreshDatabase;

    protected $productsCountBefore;

    protected function setUp(): void
    {
        parent::setUp();
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function customer(): User
    {
        return User::factory()->customer()->create();
    }

    public function test_unauthenticated_redirected_away_from_admin_brands()
    {
        $this->get('/admin/brands')->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_brands()
    {
        $this->actingAs($this->customer())->get('/admin/brands')->assertForbidden();
    }

    public function test_admin_can_view_brands_index()
    {
        Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->actingAs($this->admin())->get('/admin/brands')->assertOk()->assertSee('Apple');
    }

    public function test_admin_brand_create_and_edit_pages_render()
    {
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->actingAs($this->admin())->get('/admin/brands/create')->assertOk();
        $this->actingAs($this->admin())->get("/admin/brands/{$brand->id}/edit")->assertOk()->assertSee('Apple');
    }

    public function test_admin_can_create_brand()
    {
        $this->actingAs($this->admin())
            ->post('/admin/brands', ['name' => 'Samsung'])
            ->assertRedirect('/admin/brands');

        $this->assertDatabaseHas('brands', ['name' => 'Samsung']);
    }

    public function test_brand_name_required_and_unique()
    {
        Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->actingAs($this->admin())
            ->post('/admin/brands', ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->actingAs($this->admin())
            ->post('/admin/brands', ['name' => 'Apple'])
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_edit_brand()
    {
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->actingAs($this->admin())
            ->put("/admin/brands/{$brand->id}", ['name' => 'Apple Inc.'])
            ->assertRedirect('/admin/brands');

        $this->assertDatabaseHas('brands', ['name' => 'Apple Inc.']);
    }

    public function test_admin_can_toggle_brand_status()
    {
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple', 'is_active' => true]);

        $this->actingAs($this->admin())
            ->patch("/admin/brands/{$brand->id}/toggle")
            ->assertRedirect();

        $this->assertDatabaseHas('brands', ['id' => $brand->id, 'is_active' => false]);
    }

    public function test_admin_can_delete_brand()
    {
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->actingAs($this->admin())
            ->delete("/admin/brands/{$brand->id}")
            ->assertRedirect('/admin/brands');

        $this->assertDatabaseMissing('brands', ['id' => $brand->id]);
    }

    public function test_admin_product_create_and_edit_pages_render()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->actingAs($this->admin())->get('/admin/products/create')->assertOk()->assertSee('Apple')->assertSee('Add Specification');

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
        ]);

        $product->specifications()->create(['feature' => 'Display', 'value' => '6.7-inch OLED', 'sort_order' => 0]);

        $this->actingAs($this->admin())->get("/admin/products/{$product->id}/edit")->assertOk()->assertSee('Apple')->assertSee('Display')->assertSee('6.7-inch OLED');
    }

    public function test_admin_can_create_product_with_specifications()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->actingAs($this->admin())
            ->post('/admin/products', [
                'name' => 'Test Phone',
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'price' => 50000,
                'stock' => 10,
                'is_active' => 1,
                'specs' => [
                    ['feature' => 'Display', 'value' => '6.7-inch OLED'],
                    ['feature' => 'RAM', 'value' => '8 GB'],
                ],
            ])->assertRedirect('/admin/products');

        $product = Product::where('name', 'Test Phone')->first();
        $this->assertNotNull($product);
        $this->assertSame(2, $product->specifications()->count());
        $this->assertDatabaseHas('product_specifications', [
            'product_id' => $product->id,
            'feature' => 'Display',
            'value' => '6.7-inch OLED',
        ]);
    }

    public function test_admin_update_product_replaces_specifications()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
        ]);

        $product->specifications()->create(['feature' => 'RAM', 'value' => '4 GB', 'sort_order' => 0]);

        $this->actingAs($this->admin())
            ->put("/admin/products/{$product->id}", [
                'name' => 'Test Phone',
                'category_id' => $category->id,
                'price' => 55000,
                'stock' => 5,
                'is_active' => 1,
                'specs' => [
                    ['feature' => 'RAM', 'value' => '8 GB'],
                ],
            ])->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertSame(1, $product->specifications()->count());
        $this->assertSame('8 GB', $product->specifications->first()->value);
    }

    public function test_create_form_repopulates_specs_after_validation_error()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);

        $this->actingAs($this->admin())
            ->from('/admin/products/create')
            ->post('/admin/products', [
                'name' => '',
                'category_id' => $category->id,
                'price' => 50000,
                'stock' => 10,
                'specs' => [
                    ['feature' => 'Display', 'value' => '6.7-inch OLED'],
                    ['feature' => 'RAM', 'value' => '8 GB'],
                ],
            ])
            ->assertSessionHasErrors('name');

        $this->actingAs($this->admin())
            ->get('/admin/products/create')
            ->assertOk()
            ->assertSee('6.7-inch OLED')
            ->assertSee('8 GB');
    }

    public function test_customer_product_page_shows_specifications_tab()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $product->specifications()->createMany([
            ['feature' => 'Display', 'value' => '6.7-inch OLED', 'sort_order' => 0],
            ['feature' => 'RAM', 'value' => '8 GB', 'sort_order' => 1],
        ]);

        $this->get("/shop/{$product->slug}")
            ->assertOk()
            ->assertSee('Specifications')
            ->assertSee('Display')
            ->assertSee('6.7-inch OLED')
            ->assertSee('8 GB');
    }

    public function test_customer_product_page_shows_specifications_tab_when_empty()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->get("/shop/{$product->slug}")
            ->assertOk()
            ->assertSee('Specifications')
            ->assertSee('No specifications available for this product.');
    }

    public function test_create_product_with_brand()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $this->actingAs($this->admin())
            ->post('/admin/products', [
                'name' => 'Test Phone',
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'price' => 50000,
                'stock' => 10,
                'is_active' => 1,
            ])->assertRedirect('/admin/products');

        $product = Product::where('name', 'Test Phone')->first();
        $this->assertNotNull($product);
        $this->assertEquals($brand->id, $product->brand_id);
    }

    public function test_update_product_with_brand()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
            'brand_id' => $brand->id,
        ]);

        $this->actingAs($this->admin())
            ->put("/admin/products/{$product->id}", [
                'name' => 'Test Phone 2',
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'price' => 55000,
                'stock' => 5,
                'is_active' => 1,
            ])->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertEquals('Test Phone 2', $product->name);
        $this->assertEquals($brand->id, $product->brand_id);
    }

    public function test_deleting_product_keeps_brand_intact()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
            'brand_id' => $brand->id,
        ]);

        $this->actingAs($this->admin())
            ->delete("/admin/products/{$product->id}");

        $this->assertDatabaseHas('brands', ['id' => $brand->id]);
    }

    public function test_customer_product_page_shows_brand()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->get("/shop/{$product->slug}")
            ->assertOk()
            ->assertSee('Apple');
    }

    public function test_compare_add_removes_duplicates_and_enforces_limit()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $products = [];
        for ($i = 1; $i <= 4; $i++) {
            $products[] = Product::create([
                'category_id' => $category->id,
                'name' => "Phone {$i}",
                'slug' => "phone-{$i}-abc{$i}",
                'price' => 10000 * $i,
                'stock' => 10,
                'is_active' => true,
            ]);
        }

        $session = $this->withSession([]);

        // Add first product (duplicate prevention)
        $session->post('/compare/add', ['product_id' => $products[0]->id])
            ->assertJson(['success' => true]);
        $session->post('/compare/add', ['product_id' => $products[0]->id])
            ->assertJson(['success' => false]);

        // Add up to the limit (3)
        $session->post('/compare/add', ['product_id' => $products[1]->id])
            ->assertJson(['success' => true]);
        $session->post('/compare/add', ['product_id' => $products[2]->id])
            ->assertJson(['success' => true]);
        $session->post('/compare/add', ['product_id' => $products[3]->id])
            ->assertJson(['success' => false]);

        $this->assertCount(3, array_filter(session('compare_ids')));
    }

    public function test_compare_add_with_explicit_slot_places_product_in_slot()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $phone = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);
        $laptop = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Laptop',
            'slug' => 'test-laptop-abc',
            'price' => 90000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->post('/compare/add', ['product_id' => $phone->id, 'slot' => 1])
            ->assertJson(['success' => true]);
        $this->post('/compare/add', ['product_id' => $laptop->id, 'slot' => 3])
            ->assertJson(['success' => true]);

        $slots = session('compare_ids');
        $this->assertSame((int) $phone->id, (int) $slots[0]);
        $this->assertNull($slots[1]);
        $this->assertSame((int) $laptop->id, (int) $slots[2]);
    }

    public function test_compare_page_renders_products_and_empty_slots()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $product = Product::create([
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->withSession(['compare_ids' => [$product->id]])
            ->get('/compare')
            ->assertOk()
            ->assertSee('Test Phone')
            ->assertSee('Clear All')
            ->assertSee('Apple')
            ->assertSee('Add Product');
    }

    public function test_compare_clear_works()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->withSession(['compare_ids' => [$product->id]])
            ->get('/compare/clear')
            ->assertRedirect('/compare');

        $this->assertCount(0, array_filter(session('compare_ids')));
    }

    public function test_compare_remove_works_via_form()
    {
        $category = Category::create(['name' => 'Phones', 'slug' => 'phones']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-abc',
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->withSession(['compare_ids' => [$product->id]])
            ->post('/compare/remove', ['product_id' => $product->id])
            ->assertRedirect();

        $this->assertCount(0, array_filter(session('compare_ids')));
    }
}
