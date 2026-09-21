<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandAndSpecsSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            'Apple', 'Samsung', 'Google', 'OnePlus', 'Dell',
            'ASUS', 'HP', 'Lenovo', 'Sony', 'JBL',
            'Bose', 'Garmin', 'Logitech', 'Razer', 'SteelSeries',
            'Microsoft', 'Canon', 'GoPro', 'Anker', 'Spigen',
        ];

        $createdBrands = [];
        foreach ($brands as $name) {
            $createdBrands[$name] = Brand::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name), 'is_active' => true]
            );
        }

        // Assign brands to existing products
        $brandAssignments = [
            'iPhone 15 Pro Max' => 'Apple',
            'Samsung Galaxy S24 Ultra' => 'Samsung',
            'Google Pixel 8 Pro' => 'Google',
            'OnePlus 12' => 'OnePlus',
            'MacBook Pro 16-inch M3 Max' => 'Apple',
            'Dell XPS 15 OLED' => 'Dell',
            'ASUS ROG Zephyrus G16' => 'ASUS',
            'HP Spectre x360 14' => 'HP',
            'iPad Pro M4 13-inch' => 'Apple',
            'Samsung Galaxy Tab S9 Ultra' => 'Samsung',
            'Lenovo Tab P12 Pro' => 'Lenovo',
            'Sony WH-1000XM5 Headphones' => 'Sony',
            'AirPods Pro 2nd Gen USB-C' => 'Apple',
            'JBL Charge 5 Speaker' => 'JBL',
            'Bose QuietComfort Ultra Earbuds' => 'Bose',
            'Apple Watch Ultra 2' => 'Apple',
            'Samsung Galaxy Watch 6 Classic' => 'Samsung',
            'Garmin Venu 3 Smartwatch' => 'Garmin',
            'Logitech G Pro X Superlight 2 Mouse' => 'Logitech',
            'Razer DeathAdder V3 Gaming Mouse' => 'Razer',
            'SteelSeries Apex Pro TKL Keyboard' => 'SteelSeries',
            'Xbox Elite Wireless Controller Series 2' => 'Microsoft',
            'Sony Alpha A7 IV Camera' => 'Sony',
            'Canon EOS R6 Mark II Camera' => 'Canon',
            'GoPro Hero 12 Black' => 'GoPro',
            'Anker 7-in-1 USB-C Hub' => 'Anker',
            'Apple MagSafe Charger' => 'Apple',
            'Samsung T7 Portable SSD 1TB' => 'Samsung',
            'Spigen Tough Armor Case iPhone 15 Pro' => 'Spigen',
        ];

        foreach ($brandAssignments as $productName => $brandName) {
            $product = Product::where('name', $productName)->first();
            if ($product && isset($createdBrands[$brandName])) {
                $product->update(['brand_id' => $createdBrands[$brandName]->id]);
            }
        }
    }
}
