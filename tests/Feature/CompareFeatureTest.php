<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSpecification;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompareFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function category(string $name, string $slug): Category
    {
        return Category::create(['name' => $name, 'slug' => $slug]);
    }

    private function product(Category $category, string $name, string $slug, array $extra = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => $name,
            'slug' => $slug,
            'price' => 10000,
            'stock' => 10,
            'is_active' => true,
        ], $extra));
    }

    public function test_index_renders_three_slots_and_dynamic_spec_rows()
    {
        $category = $this->category('Phones', 'phones');
        $brand = Brand::create(['name' => 'Apple', 'slug' => 'apple']);

        $phone = $this->product($category, 'iPhone', 'iphone-test', ['brand_id' => $brand->id]);
        $laptop = $this->product($category, 'MacBook', 'macbook-test', ['brand_id' => $brand->id]);

        ProductSpecification::create([
            'product_id' => $phone->id,
            'feature' => 'Display',
            'value' => '6.1 inch',
            'sort_order' => 1,
        ]);
        ProductSpecification::create([
            'product_id' => $laptop->id,
            'feature' => 'Display',
            'value' => '13 inch',
            'sort_order' => 1,
        ]);
        ProductSpecification::create([
            'product_id' => $laptop->id,
            'feature' => 'Processor',
            'value' => 'M3',
            'sort_order' => 2,
        ]);

        $this->withSession(['compare_ids' => [$phone->id, $laptop->id]])
            ->get('/compare')
            ->assertOk()
            ->assertSee('iPhone')
            ->assertSee('MacBook')
            ->assertSee('Add Product')
            ->assertSee('Display')
            ->assertSee('6.1 inch')
            ->assertSee('13 inch')
            ->assertSee('Processor')
            ->assertSee('M3');
    }

    public function test_add_with_explicit_slot_relocates_duplicate_across_slots()
    {
        $category = $this->category('Phones', 'phones');
        $a = $this->product($category, 'Phone A', 'phone-a-test');
        $b = $this->product($category, 'Phone B', 'phone-b-test');

        session(['compare_ids' => [$a->id, $b->id, null]]);

        // Add A explicitly into slot 3 -> it should be relocated out of slot 1.
        $this->post('/compare/add', ['product_id' => $a->id, 'slot' => 3])
            ->assertJson(['success' => true]);

        $slots = session('compare_ids');
        $this->assertNull($slots[0]);
        $this->assertSame((int) $b->id, (int) $slots[1]);
        $this->assertSame((int) $a->id, (int) $slots[2]);
    }

    public function test_remove_preserves_remaining_slot_positions()
    {
        $category = $this->category('Phones', 'phones');
        $a = $this->product($category, 'Phone A', 'phone-a-test');
        $b = $this->product($category, 'Phone B', 'phone-b-test');
        $c = $this->product($category, 'Phone C', 'phone-c-test');

        session(['compare_ids' => [$a->id, $b->id, $c->id]]);

        $this->withHeaders(['Accept' => 'application/json'])
            ->post('/compare/remove', ['product_id' => $b->id])
            ->assertJson(['success' => true]);

        $slots = session('compare_ids');
        $this->assertSame((int) $a->id, (int) $slots[0]);
        $this->assertNull($slots[1]);
        $this->assertSame((int) $c->id, (int) $slots[2]);
    }

    public function test_products_endpoint_excludes_selected_products()
    {
        $category = $this->category('Phones', 'phones');
        $selected = $this->product($category, 'Selected', 'selected-phone');
        $other = $this->product($category, 'Other', 'other-phone');

        session(['compare_ids' => [$selected->id, null, null]]);

        $response = $this->getJson('/compare/products')->assertOk();
        $ids = collect($response->json('products'))->pluck('id')->all();

        $this->assertNotContains($selected->id, $ids);
        $this->assertContains($other->id, $ids);
        $this->assertSame(1, $response->json('total'));
    }

    public function test_products_endpoint_filters_inactive_products()
    {
        $category = $this->category('Phones', 'phones');
        $active = $this->product($category, 'Active', 'active-phone');
        $inactive = $this->product($category, 'Hidden', 'hidden-phone', ['is_active' => false]);

        $ids = collect($this->getJson('/compare/products')->json('products'))->pluck('id')->all();

        $this->assertContains($active->id, $ids);
        $this->assertNotContains($inactive->id, $ids);
    }

    public function test_products_endpoint_hides_out_of_stock_when_setting_disabled()
    {
        Setting::set('show_out_of_stock', '0');

        $category = $this->category('Phones', 'phones');
        $inStock = $this->product($category, 'In Stock', 'in-stock-phone', ['stock' => 5]);
        $outOfStock = $this->product($category, 'Out Of Stock', 'out-of-stock-phone', ['stock' => 0]);

        $ids = collect($this->getJson('/compare/products')->json('products'))->pluck('id')->all();

        $this->assertContains($inStock->id, $ids);
        $this->assertNotContains($outOfStock->id, $ids);
    }

    public function test_products_endpoint_shows_out_of_stock_when_setting_enabled()
    {
        Setting::set('show_out_of_stock', '1');

        $category = $this->category('Phones', 'phones');
        $outOfStock = $this->product($category, 'Out Of Stock', 'out-of-stock-phone', ['stock' => 0]);

        $ids = collect($this->getJson('/compare/products')->json('products'))->pluck('id')->all();

        $this->assertContains($outOfStock->id, $ids);
    }

    public function test_products_endpoint_filters_by_category_and_search()
    {
        $phones = $this->category('Phones', 'phones');
        $laptops = $this->category('Laptops', 'laptops');

        $iphone = $this->product($phones, 'iPhone 15', 'iphone-15-test');
        $macbook = $this->product($laptops, 'MacBook Pro', 'macbook-pro-test');

        $byCategory = collect($this->getJson('/compare/products?category=laptops')->json('products'))->pluck('id')->all();
        $this->assertNotContains($iphone->id, $byCategory);
        $this->assertContains($macbook->id, $byCategory);

        $bySearch = collect($this->getJson('/compare/products?q='.urlencode('iPhone'))->json('products'))->pluck('id')->all();
        $this->assertContains($iphone->id, $bySearch);
        $this->assertNotContains($macbook->id, $bySearch);
    }

    public function test_products_endpoint_paginates()
    {
        $category = $this->category('Phones', 'phones');
        for ($i = 1; $i <= 12; $i++) {
            $this->product($category, "Phone {$i}", "phone-{$i}-test");
        }

        $page1 = $this->getJson('/compare/products?page=1')->assertOk();
        $page2 = $this->getJson('/compare/products?page=2')->assertOk();

        $this->assertTrue($page1->json('has_more'));
        $this->assertCount(10, $page1->json('products'));
        $this->assertFalse($page2->json('has_more'));
        $this->assertCount(2, $page2->json('products'));
        $this->assertSame(12, $page1->json('total'));
    }

    public function test_count_endpoint_reports_positional_ids()
    {
        $category = $this->category('Phones', 'phones');
        $a = $this->product($category, 'Phone A', 'phone-a-test');
        $b = $this->product($category, 'Phone B', 'phone-b-test');

        session(['compare_ids' => [$a->id, null, $b->id]]);

        $this->getJson('/compare/count')
            ->assertJson(['count' => 2, 'ids' => [$a->id, $b->id]]);
    }
}
