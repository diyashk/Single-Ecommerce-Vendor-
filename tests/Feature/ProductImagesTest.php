<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImagesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function category(): Category
    {
        return Category::create(['name' => 'Phones', 'slug' => 'phones']);
    }

    private function createProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $this->category()->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone-'.str()->random(5),
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ], $overrides));
    }

    public function test_admin_can_create_product_with_multiple_images()
    {
        Storage::fake('public');

        $category = $this->category();

        $response = $this->actingAs($this->admin())
            ->post('/admin/products', [
                'name' => 'Test Phone',
                'category_id' => $category->id,
                'price' => 50000,
                'stock' => 10,
                'image' => UploadedFile::fake()->create('cover.jpg', 10, 'image/jpeg'),
                'images' => [
                    UploadedFile::fake()->create('one.jpg', 10, 'image/jpeg'),
                    UploadedFile::fake()->create('two.jpg', 10, 'image/jpeg'),
                ],
            ])
            ->assertRedirect('/admin/products');

        $response->assertSessionHasNoErrors();

        $product = Product::where('name', 'Test Phone')->first();

        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);

        $this->assertSame(2, $product->productImages()->count());
        foreach ($product->productImages as $image) {
            Storage::disk('public')->assertExists($image->image_path);
        }

        $this->assertDatabaseCount('product_images', 2);
    }

    public function test_product_images_limited_to_six_total()
    {
        Storage::fake('public');

        $category = $this->category();

        $this->actingAs($this->admin())
            ->post('/admin/products', [
                'name' => 'Test Phone',
                'category_id' => $category->id,
                'price' => 50000,
                'stock' => 10,
                'image' => UploadedFile::fake()->create('cover.jpg', 10, 'image/jpeg'),
                'images' => [
                    UploadedFile::fake()->create('one.jpg', 10, 'image/jpeg'),
                    UploadedFile::fake()->create('two.jpg', 10, 'image/jpeg'),
                    UploadedFile::fake()->create('three.jpg', 10, 'image/jpeg'),
                    UploadedFile::fake()->create('four.jpg', 10, 'image/jpeg'),
                    UploadedFile::fake()->create('five.jpg', 10, 'image/jpeg'),
                    UploadedFile::fake()->create('six.jpg', 10, 'image/jpeg'),
                ],
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('images');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_first_gallery_image_becomes_cover_when_no_main_image()
    {
        Storage::fake('public');

        $category = $this->category();

        $this->actingAs($this->admin())
            ->post('/admin/products', [
                'name' => 'Test Phone',
                'category_id' => $category->id,
                'price' => 50000,
                'stock' => 10,
                'images' => [
                    UploadedFile::fake()->create('one.jpg', 10, 'image/jpeg'),
                    UploadedFile::fake()->create('two.jpg', 10, 'image/jpeg'),
                ],
            ])
            ->assertRedirect('/admin/products')
            ->assertSessionHasNoErrors();

        $product = Product::where('name', 'Test Phone')->first();

        $this->assertNotNull($product->image);
        $this->assertDatabaseCount('product_images', 1);
    }

    public function test_admin_can_remove_existing_gallery_image_on_edit()
    {
        Storage::fake('public');

        $product = $this->createProduct(['image' => 'products/cover.jpg']);
        $keep = ProductImage::create(['product_id' => $product->id, 'image_path' => 'products/keep.jpg', 'sort_order' => 0]);
        $remove = ProductImage::create(['product_id' => $product->id, 'image_path' => 'products/remove.jpg', 'sort_order' => 1]);

        Storage::disk('public')->put('products/cover.jpg', 'x');
        Storage::disk('public')->put('products/keep.jpg', 'x');
        Storage::disk('public')->put('products/remove.jpg', 'x');

        $this->actingAs($this->admin())
            ->put("/admin/products/{$product->id}", [
                'name' => $product->name,
                'category_id' => $product->category_id,
                'price' => $product->price,
                'stock' => $product->stock,
                'remove_image_ids' => [$remove->id],
            ])
            ->assertRedirect('/admin/products')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('product_images', ['id' => $keep->id]);
        $this->assertDatabaseMissing('product_images', ['id' => $remove->id]);
        Storage::disk('public')->assertMissing('products/remove.jpg');
        Storage::disk('public')->assertExists('products/keep.jpg');
    }

    public function test_deleting_product_removes_gallery_image_rows_and_files()
    {
        Storage::fake('public');

        $product = $this->createProduct(['image' => 'products/cover.jpg']);
        ProductImage::create(['product_id' => $product->id, 'image_path' => 'products/gallery.jpg', 'sort_order' => 0]);

        Storage::disk('public')->put('products/cover.jpg', 'x');
        Storage::disk('public')->put('products/gallery.jpg', 'x');

        $this->actingAs($this->admin())
            ->delete("/admin/products/{$product->id}")
            ->assertRedirect('/admin/products');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('product_images', ['product_id' => $product->id]);
        Storage::disk('public')->assertMissing('products/cover.jpg');
        Storage::disk('public')->assertMissing('products/gallery.jpg');
    }

    public function test_customer_show_page_renders_gallery()
    {
        Storage::fake('public');

        $product = $this->createProduct(['image' => 'products/cover.jpg']);
        ProductImage::create(['product_id' => $product->id, 'image_path' => 'products/gallery.jpg', 'sort_order' => 0]);

        $this->get("/shop/{$product->slug}")
            ->assertOk()
            ->assertSee('cover.jpg')
            ->assertSee('gallery.jpg');
    }
}
