<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
        ]);

        $customer = User::factory()->customer()->create([
            'name' => 'Customer',
            'email' => 'customer@gmail.com',
            'password' => bcrypt('password'),
        ]);

        $categories = [
            ['name' => 'Smartphones', 'slug' => 'smartphones', 'description' => 'Latest flagship and budget smartphones from top brands'],
            ['name' => 'Laptops', 'slug' => 'laptops', 'description' => 'High-performance laptops for work, study, and gaming'],
            ['name' => 'Tablets', 'slug' => 'tablets', 'description' => 'Powerful tablets for productivity and entertainment'],
            ['name' => 'Audio', 'slug' => 'audio', 'description' => 'Premium headphones, earbuds, and speakers'],
            ['name' => 'Smartwatches', 'slug' => 'smartwatches', 'description' => 'Feature-rich smartwatches with health and fitness tracking'],
            ['name' => 'Gaming', 'slug' => 'gaming', 'description' => 'Gaming mice, controllers, and peripherals'],
            ['name' => 'Cameras', 'slug' => 'cameras', 'description' => 'Mirrorless, DSLR, and action cameras for every level'],
            ['name' => 'Accessories', 'slug' => 'accessories', 'description' => 'Chargers, hubs, cases, and essential tech accessories'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $products = [
            // Smartphones (category_id 1)
            [
                'category_id' => 1, 'name' => 'iPhone 15 Pro Max', 'slug' => 'iphone-15-pro-max',
                'description' => "Apple's most advanced iPhone with the A17 Pro chip, titanium design, and a 48MP camera system. Features a 6.7-inch Super Retina XDR display with ProMotion and Always-On technology. USB-C with USB 3 speeds for lightning-fast transfers.",
                'price' => 159999, 'discount_price' => 149999, 'stock' => 35, 'is_featured' => true, 'is_active' => true, 'rating' => 4.9, 'sales_count' => 342,
            ],
            [
                'category_id' => 1, 'name' => 'Samsung Galaxy S24 Ultra', 'slug' => 'samsung-galaxy-s24-ultra',
                'description' => "Samsung's flagship phone with Galaxy AI, Snapdragon 8 Gen 3 processor, and a stunning 6.8-inch QHD+ Dynamic AMOLED 2X display. Built with titanium frame and Corning Gorilla Armor. S Pen included for ultimate productivity.",
                'price' => 149999, 'discount_price' => 134999, 'stock' => 40, 'is_featured' => true, 'is_active' => true, 'rating' => 4.8, 'sales_count' => 287,
            ],
            [
                'category_id' => 1, 'name' => 'Google Pixel 8 Pro', 'slug' => 'google-pixel-8-pro',
                'description' => "Google's smartest phone yet, powered by the Tensor G3 chip. Features a pro-grade camera with computational photography, 6.7-inch LTPO OLED display, and 7 years of OS and security updates.",
                'price' => 109999, 'discount_price' => 99999, 'stock' => 50, 'is_featured' => false, 'is_active' => true, 'rating' => 4.7, 'sales_count' => 198,
            ],
            [
                'category_id' => 1, 'name' => 'OnePlus 12', 'slug' => 'oneplus-12',
                'description' => 'The OnePlus 12 delivers flagship performance with Snapdragon 8 Gen 3, a 6.82-inch 2K ProXDR display with 4500 nits peak brightness, and 100W SUPERVOOC fast charging that fills the 5400mAh battery in just 26 minutes.',
                'price' => 89999, 'discount_price' => 79999, 'stock' => 60, 'is_featured' => false, 'is_active' => true, 'rating' => 4.6, 'sales_count' => 156,
            ],

            // Laptops (category_id 2)
            [
                'category_id' => 2, 'name' => 'MacBook Pro 16-inch M3 Max', 'slug' => 'macbook-pro-16-m3-max',
                'description' => "Apple's most powerful MacBook Pro with the M3 Max chip featuring a 16-core CPU and 40-core GPU. 16-inch Liquid Retina XDR display, up to 128GB unified memory, and up to 22 hours of battery life. The ultimate professional laptop.",
                'price' => 399999, 'discount_price' => 379999, 'stock' => 15, 'is_featured' => true, 'is_active' => true, 'rating' => 4.9, 'sales_count' => 89,
            ],
            [
                'category_id' => 2, 'name' => 'Dell XPS 15 OLED', 'slug' => 'dell-xps-15-oled',
                'description' => 'Stunning 15.6-inch 3.5K OLED InfinityEdge display with 100% DCI-P3 color coverage. Powered by Intel Core i9-13900H, NVIDIA GeForce RTX 4070, 32GB DDR5 RAM, and 1TB SSD. Premium CNC-machined aluminum and carbon fiber build.',
                'price' => 229999, 'discount_price' => 209999, 'stock' => 20, 'is_featured' => true, 'is_active' => true, 'rating' => 4.7, 'sales_count' => 134,
            ],
            [
                'category_id' => 2, 'name' => 'ASUS ROG Zephyrus G16', 'slug' => 'asus-rog-zephyrus-g16',
                'description' => 'Ultra-slim gaming laptop with Intel Core Ultra 9 and NVIDIA RTX 4090. 16-inch ROG Nebula OLED display with 240Hz refresh rate and 0.2ms response time. AniMe Matrix LED display on the lid for personalized aesthetics.',
                'price' => 279999, 'discount_price' => 259999, 'stock' => 12, 'is_featured' => false, 'is_active' => true, 'rating' => 4.8, 'sales_count' => 67,
            ],
            [
                'category_id' => 2, 'name' => 'HP Spectre x360 14', 'slug' => 'hp-spectre-x360-14',
                'description' => 'Elegant 2-in-1 convertible laptop with a 14-inch 2.8K OLED touchscreen. Intel Core Ultra 7 processor, 32GB RAM, 1TB SSD. 360-degree hinge for laptop, tent, stand, and tablet modes. Includes HP Slim Pen for drawing and note-taking.',
                'price' => 169999, 'discount_price' => 149999, 'stock' => 25, 'is_featured' => false, 'is_active' => true, 'rating' => 4.5, 'sales_count' => 112,
            ],

            // Tablets (category_id 3)
            [
                'category_id' => 3, 'name' => 'iPad Pro M4 13-inch', 'slug' => 'ipad-pro-m4-13',
                'description' => 'The thinnest Apple product ever, featuring the groundbreaking M4 chip. 13-inch Ultra Retina XDR tandem OLED display with 1000 nits brightness. Supports Apple Pencil Pro and Magic Keyboard. Face ID and Thunderbolt connectivity.',
                'price' => 189999, 'discount_price' => 179999, 'stock' => 20, 'is_featured' => true, 'is_active' => true, 'rating' => 4.9, 'sales_count' => 178,
            ],
            [
                'category_id' => 3, 'name' => 'Samsung Galaxy Tab S9 Ultra', 'slug' => 'samsung-galaxy-tab-s9-ultra',
                'description' => 'Massive 14.6-inch Dynamic AMOLED 2X display with 120Hz refresh rate. Snapdragon 8 Gen 2 processor, 12GB RAM, 256GB storage with microSD expansion. IP68 water resistance and S Pen included for creative professionals.',
                'price' => 129999, 'discount_price' => 114999, 'stock' => 18, 'is_featured' => false, 'is_active' => true, 'rating' => 4.7, 'sales_count' => 93,
            ],
            [
                'category_id' => 3, 'name' => 'Lenovo Tab P12 Pro', 'slug' => 'lenovo-tab-p12-pro',
                'description' => '12.6-inch AMOLED display with 120Hz refresh rate and Dolby Vision. Qualcomm Snapdragon 870, 8GB RAM, 256GB storage. Quad JBL speakers with Dolby Atmos, supports keyboard and pen for laptop-like productivity.',
                'price' => 79999, 'discount_price' => 69999, 'stock' => 30, 'is_featured' => false, 'is_active' => true, 'rating' => 4.4, 'sales_count' => 74,
            ],

            // Audio (category_id 4)
            [
                'category_id' => 4, 'name' => 'Sony WH-1000XM5 Headphones', 'slug' => 'sony-wh-1000xm5-headphones',
                'description' => 'Industry-leading noise cancellation with Auto NC Optimizer and eight microphones. 30-hour battery life with quick charging (3 hours playback from 3 minutes charge). Multipoint connection, Speak-to-Chat, and LDAC Hi-Res Audio support.',
                'price' => 49999, 'discount_price' => 39999, 'stock' => 45, 'is_featured' => true, 'is_active' => true, 'rating' => 4.8, 'sales_count' => 412,
            ],
            [
                'category_id' => 4, 'name' => 'AirPods Pro 2nd Gen USB-C', 'slug' => 'airpods-pro-2nd-gen',
                'description' => "Apple's most popular AirPods with the H2 chip for next-level Active Noise Cancellation and Adaptive Transparency. Personalized Spatial Audio, touch controls, and up to 6 hours of listening time. USB-C MagSafe charging case with speaker and lanyard loop.",
                'price' => 34999, 'discount_price' => 29999, 'stock' => 80, 'is_featured' => true, 'is_active' => true, 'rating' => 4.7, 'sales_count' => 567,
            ],
            [
                'category_id' => 4, 'name' => 'JBL Charge 5 Speaker', 'slug' => 'jbl-charge-5-speaker',
                'description' => 'Powerful portable Bluetooth speaker with JBL Pro Sound and a long-lasting 20-hour battery. IP67 waterproof and dustproof. Features a built-in powerbank to charge your devices. Connect 100+ JBL Charge 5 speakers for amplified sound.',
                'price' => 24999, 'discount_price' => 19999, 'stock' => 65, 'is_featured' => false, 'is_active' => true, 'rating' => 4.6, 'sales_count' => 389,
            ],
            [
                'category_id' => 4, 'name' => 'Bose QuietComfort Ultra Earbuds', 'slug' => 'bose-quietcomfort-ultra-earbuds',
                'description' => 'World-class noise cancellation in a compact earbud design. Bose Immersive Audio creates a spatial listening experience. CustomTune technology adapts sound to your ears. 6 hours of battery life with IPX4 water resistance.',
                'price' => 32999, 'discount_price' => 27999, 'stock' => 40, 'is_featured' => false, 'is_active' => true, 'rating' => 4.7, 'sales_count' => 223,
            ],

            // Smartwatches (category_id 5)
            [
                'category_id' => 5, 'name' => 'Apple Watch Ultra 2', 'slug' => 'apple-watch-ultra-2',
                'description' => 'The most rugged and capable Apple Watch with S9 SiP, 49mm titanium case, and 3000-nit Always-On Retina display. Precision dual-frequency GPS, depth gauge, water temperature sensor, and up to 36 hours of battery life.',
                'price' => 89999, 'discount_price' => 84999, 'stock' => 25, 'is_featured' => true, 'is_active' => true, 'rating' => 4.8, 'sales_count' => 198,
            ],
            [
                'category_id' => 5, 'name' => 'Samsung Galaxy Watch 6 Classic', 'slug' => 'samsung-galaxy-watch-6-classic',
                'description' => 'Premium smartwatch with a rotating bezel for intuitive navigation. Exynos W930 processor, Wear OS 4, advanced sleep coaching, BIA sensor for body composition, and sapphire crystal glass. Available in 43mm and 47mm sizes.',
                'price' => 44999, 'discount_price' => 39999, 'stock' => 35, 'is_featured' => false, 'is_active' => true, 'rating' => 4.5, 'sales_count' => 145,
            ],
            [
                'category_id' => 5, 'name' => 'Garmin Venu 3 Smartwatch', 'slug' => 'garmin-venu-3-smartwatch',
                'description' => 'Advanced health and fitness smartwatch with a bright AMOLED display. Features include sleep coach, Body Battery energy monitoring, nap detection, wheelchair mode, and voice calling via Bluetooth. Up to 14 days battery life.',
                'price' => 54999, 'discount_price' => 49999, 'stock' => 20, 'is_featured' => false, 'is_active' => true, 'rating' => 4.6, 'sales_count' => 87,
            ],

            // Gaming (category_id 6)
            [
                'category_id' => 6, 'name' => 'Logitech G Pro X Superlight 2 Mouse', 'slug' => 'logitech-g-pro-x-superlight-2',
                'description' => 'Professional-grade wireless gaming mouse trusted by esports champions. HERO 2 sensor with 32000 DPI, LIGHTSPEED wireless with 2000Hz polling rate, and 60-hour battery life. Weighs just 60g for effortless aiming.',
                'price' => 18999, 'discount_price' => 15999, 'stock' => 55, 'is_featured' => true, 'is_active' => true, 'rating' => 4.8, 'sales_count' => 234,
            ],
            [
                'category_id' => 6, 'name' => 'Razer DeathAdder V3 Gaming Mouse', 'slug' => 'razer-deathadder-v3',
                'description' => 'Iconic ergonomic gaming mouse redesigned for competitive play. Focus Pro 30K optical sensor, Razer Optical Mouse Switches Gen-3, and HyperSpeed Wireless. Ultra-lightweight at 63g with a sensor that tracks flawlessly on any surface.',
                'price' => 14999, 'discount_price' => 12999, 'stock' => 45, 'is_featured' => false, 'is_active' => true, 'rating' => 4.7, 'sales_count' => 189,
            ],
            [
                'category_id' => 6, 'name' => 'SteelSeries Apex Pro TKL Keyboard', 'slug' => 'steelseries-apex-pro-tkl',
                'description' => "The world's fastest keyboard with OmniPoint 2.0 adjustable mechanical switches. Actuation can be customized from 0.2mm to 3.8mm. Features a smart OLED display, USB-C detachable cable, and aircraft-grade aluminum frame.",
                'price' => 24999, 'discount_price' => 21999, 'stock' => 30, 'is_featured' => false, 'is_active' => true, 'rating' => 4.7, 'sales_count' => 156,
            ],
            [
                'category_id' => 6, 'name' => 'Xbox Elite Wireless Controller Series 2', 'slug' => 'xbox-elite-controller-series-2',
                'description' => 'The pro-level controller with adjustable-tension thumbsticks, shorter hair trigger locks, and wrap-around rubberized grip. Up to 40 hours of battery life, customizable button mapping via Xbox Accessories app, and Bluetooth connectivity.',
                'price' => 19999, 'discount_price' => 16999, 'stock' => 35, 'is_featured' => true, 'is_active' => true, 'rating' => 4.6, 'sales_count' => 278,
            ],

            // Cameras (category_id 7)
            [
                'category_id' => 7, 'name' => 'Sony Alpha A7 IV Camera', 'slug' => 'sony-alpha-a7-iv',
                'description' => 'Full-frame mirrorless camera with 33MP Exmor R CMOS sensor and BIONZ XR processor. 4K 60p video recording, 10-bit 4:2:2 color depth, real-time Eye AF for humans, animals, and birds. 5-axis in-body image stabilization up to 5.5 stops.',
                'price' => 319999, 'discount_price' => 299999, 'stock' => 10, 'is_featured' => true, 'is_active' => true, 'rating' => 4.9, 'sales_count' => 56,
            ],
            [
                'category_id' => 7, 'name' => 'Canon EOS R6 Mark II Camera', 'slug' => 'canon-eos-r6-mark-ii',
                'description' => '24.2MP full-frame CMOS sensor with DIGIC X processor. Up to 40fps continuous shooting with electronic shutter, 4K 60p oversampled video, up to 8 stops of in-body image stabilization, and dual card slots (SD + microSD).',
                'price' => 279999, 'discount_price' => 259999, 'stock' => 12, 'is_featured' => false, 'is_active' => true, 'rating' => 4.8, 'sales_count' => 43,
            ],
            [
                'category_id' => 7, 'name' => 'GoPro Hero 12 Black', 'slug' => 'gopro-hero-12-black',
                'description' => 'The ultimate action camera with HyperSmooth 6.0 stabilization, 5.3K video at 60fps, and 27MP photos. HDR video, Bluetooth audio support, and 100m waterproof rating without a housing. Improved Enduro battery for 2x longer runtimes.',
                'price' => 44999, 'discount_price' => 39999, 'stock' => 40, 'is_featured' => false, 'is_active' => true, 'rating' => 4.5, 'sales_count' => 312,
            ],

            // Accessories (category_id 8)
            [
                'category_id' => 8, 'name' => 'Anker 7-in-1 USB-C Hub', 'slug' => 'anker-7in1-usb-c-hub',
                'description' => 'Compact USB-C hub with 4K HDMI output, 100W Power Delivery passthrough, SD and microSD card readers, and 2 USB-A 3.0 ports. Perfect for MacBook, iPad Pro, and any USB-C laptop. Aluminum body for efficient heat dissipation.',
                'price' => 5999, 'discount_price' => 4499, 'stock' => 120, 'is_featured' => false, 'is_active' => true, 'rating' => 4.5, 'sales_count' => 678,
            ],
            [
                'category_id' => 8, 'name' => 'Apple MagSafe Charger', 'slug' => 'apple-magsafe-charger',
                'description' => 'Wireless charger with MagSafe technology for effortless snap-on alignment. Delivers up to 15W of fast wireless charging for iPhone 15 and later models. Also compatible with Qi2 and Qi-enabled devices. Includes 1m USB-C integrated cable.',
                'price' => 4999, 'discount_price' => 3999, 'stock' => 100, 'is_featured' => false, 'is_active' => true, 'rating' => 4.3, 'sales_count' => 445,
            ],
            [
                'category_id' => 8, 'name' => 'Samsung T7 Portable SSD 1TB', 'slug' => 'samsung-t7-ssd-1tb',
                'description' => 'Ultra-portable external SSD with blazing-fast USB 3.2 Gen 2 speeds up to 1050MB/s read and 1000MB/s write. Shock-resistant solid state hardware with optional password protection and AES 256-bit hardware encryption.',
                'price' => 12999, 'discount_price' => 9999, 'stock' => 75, 'is_featured' => true, 'is_active' => true, 'rating' => 4.7, 'sales_count' => 534,
            ],
            [
                'category_id' => 8, 'name' => 'Spigen Tough Armor Case iPhone 15 Pro', 'slug' => 'spigen-tough-armor-iphone-15-pro',
                'description' => 'Heavy-duty protective case with dual-layer construction combining TPU and polycarbonate. Features a kickstand for hands-free viewing, Air Cushion Technology for drop protection, and raised lips to protect screen and camera.',
                'price' => 3999, 'discount_price' => 2999, 'stock' => 150, 'is_featured' => false, 'is_active' => true, 'rating' => 4.6, 'sales_count' => 891,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create sample orders for the customer
        $order1 = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-'.strtoupper(Str::random(8)),
            'total' => 180098,
            'shipping' => 100,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'paid_at' => now(),
            'status' => 'completed',
            'shipping_address' => 'Baneshwor Heights, Baneshwor, Kathmandu, Bagmati 44600, Nepal',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
            'phone' => '+977 9800000000',
            'phone_country_code' => '+977',
            'notes' => 'Leave at reception desk.',
        ]);

        OrderItem::create(['order_id' => $order1->id, 'product_id' => 1, 'quantity' => 1, 'price' => 149999]);
        OrderItem::create(['order_id' => $order1->id, 'product_id' => 13, 'quantity' => 1, 'price' => 29999]);

        $order2 = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-'.strtoupper(Str::random(8)),
            'total' => 47098,
            'shipping' => 100,
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'preparing',
            'shipping_address' => 'Durbar Marg, Thamel, Kathmandu, Bagmati 44600, Nepal',
            'city' => 'Kathmandu',
            'country' => 'Nepal',
            'phone' => '+977 9800000000',
            'phone_country_code' => '+977',
            'notes' => null,
        ]);

        OrderItem::create(['order_id' => $order2->id, 'product_id' => 14, 'quantity' => 1, 'price' => 39999]);
        OrderItem::create(['order_id' => $order2->id, 'product_id' => 28, 'quantity' => 1, 'price' => 6999]);

        $this->call(BrandAndSpecsSeeder::class);
    }
}
