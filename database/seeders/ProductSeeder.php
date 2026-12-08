<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $products = [
            // Electronics (6)
            [
                'category' => 'electronics',
                'name' => 'Studio Pro Wireless Headphones',
                'description' => 'Active noise-cancelling over-ear headphones with 40-hour battery life, plush memory-foam earcups, and rich studio-grade acoustics.',
                'price' => 149.00,
                'stock' => 18,
                'is_featured' => true,
                'image' => 'images/products/headphones.png',
            ],
            [
                'category' => 'electronics',
                'name' => 'Pulse Smart Watch Series 5',
                'description' => 'AMOLED fitness and lifestyle smartwatch featuring heart-rate monitoring, GPS tracking, water resistance, and 7-day battery endurance.',
                'price' => 199.00,
                'stock' => 12,
                'is_featured' => true,
                'image' => 'images/products/smartwatch.png',
            ],
            [
                'category' => 'electronics',
                'name' => 'KeyCraft Mechanical Keyboard',
                'description' => 'Compact 75% hot-swappable mechanical keyboard with tactile switches, aluminum frame, and dual USB-C/Bluetooth connectivity.',
                'price' => 129.00,
                'stock' => 9,
                'is_featured' => true,
                'image' => 'images/products/keyboard.png',
            ],
            [
                'category' => 'electronics',
                'name' => 'SonicPods ANC Earbuds',
                'description' => 'Pocket-sized true wireless earbuds delivering hybrid noise cancellation, crystal-clear call microphones, and fast USB-C charging.',
                'price' => 89.00,
                'stock' => 30,
                'is_featured' => true,
                'image' => 'images/products/earbuds.png',
            ],
            [
                'category' => 'electronics',
                'name' => 'EchoMini Bluetooth Speaker',
                'description' => 'Portable 360-degree wireless speaker with punchy bass, IPX7 waterproof shell, and 16 hours of nonstop playback.',
                'price' => 59.00,
                'stock' => 22,
                'is_featured' => false,
                'image' => 'images/products/speaker.png',
            ],
            [
                'category' => 'electronics',
                'name' => 'Studio Air Lite Headphones',
                'description' => 'Featherweight wireless headphones engineered for all-day study and remote work sessions with multipoint Bluetooth pairing.',
                'price' => 99.00,
                'stock' => 15,
                'is_featured' => false,
                'image' => 'images/products/headphones.png',
            ],

            // Fashion (4)
            [
                'category' => 'fashion',
                'name' => 'Nordic Lightweight Wind Jacket',
                'description' => 'Water-repellent breathable shell jacket with articulated sleeves, hidden zippered pockets, and a tailored everyday fit.',
                'price' => 94.00,
                'stock' => 16,
                'is_featured' => true,
                'image' => 'images/products/jacket.png',
            ],
            [
                'category' => 'fashion',
                'name' => 'Metro Street Utility Jacket',
                'description' => 'Structured mid-weight commuter jacket crafted from recycled technical fabric for cool evenings and breezy travel days.',
                'price' => 112.00,
                'stock' => 11,
                'is_featured' => false,
                'image' => 'images/products/jacket.png',
            ],
            [
                'category' => 'fashion',
                'name' => 'CloudStep Everyday Sneakers',
                'description' => 'Minimalist low-top lifestyle sneakers with responsive cushioned midsoles and breathable knit uppers.',
                'price' => 88.00,
                'stock' => 20,
                'is_featured' => false,
                'image' => 'images/products/sneakers.png',
            ],
            [
                'category' => 'fashion',
                'name' => 'Atelier UV400 Aviator Shades',
                'description' => 'Lightweight acetate-frame sunglasses offering 100% UV400 protection and scratch-resistant tinted lenses.',
                'price' => 58.00,
                'stock' => 14,
                'is_featured' => false,
                'image' => 'images/products/sunglasses.png',
            ],

            // Home & Living (4)
            [
                'category' => 'home-living',
                'name' => 'Lumina Minimalist Desk Lamp',
                'description' => 'Adjustable architectural LED desk lamp with warm-to-cool stepless dimming and glare-free eye-care illumination.',
                'price' => 54.00,
                'stock' => 14,
                'is_featured' => true,
                'image' => 'images/products/lamp.png',
            ],
            [
                'category' => 'home-living',
                'name' => 'BrewMaster Compact Espresso Maker',
                'description' => '15-bar countertop espresso machine with rapid heat-up thermoblock and precision temperature control for cafe-quality shots at home.',
                'price' => 249.00,
                'stock' => 10,
                'is_featured' => true,
                'image' => 'images/products/coffee-maker.png',
            ],
            [
                'category' => 'home-living',
                'name' => 'Barista Pour-Over Coffee Station',
                'description' => 'Compact single-serve coffee brewer designed for clean morning workflows and consistent aroma extraction.',
                'price' => 135.00,
                'stock' => 8,
                'is_featured' => false,
                'image' => 'images/products/coffee-maker.png',
            ],
            [
                'category' => 'home-living',
                'name' => 'Aura Ambient Bedside Lamp',
                'description' => 'Soft-diffused modern lamp with touch brightness control and warm ambient glow for bedrooms and study corners.',
                'price' => 46.00,
                'stock' => 19,
                'is_featured' => false,
                'image' => 'images/products/lamp.png',
            ],

            // Sports (3)
            [
                'category' => 'sports',
                'name' => 'AeroRun Performance Sneakers',
                'description' => 'High-rebound road running shoes engineered with breathable mesh and carbon-inspired stability for daily training.',
                'price' => 119.50,
                'stock' => 9,
                'is_featured' => true,
                'image' => 'images/products/sneakers.png',
            ],
            [
                'category' => 'sports',
                'name' => 'HydroPeak Insulated Bottle 750ml',
                'description' => 'Double-wall vacuum stainless steel bottle keeping drinks ice-cold for 24 hours or piping hot for 12 hours.',
                'price' => 32.00,
                'stock' => 40,
                'is_featured' => false,
                'image' => 'images/products/bottle.png',
            ],
            [
                'category' => 'sports',
                'name' => 'Pulse Fit Sport Watch Lite',
                'description' => 'Ultra-lightweight workout tracker featuring 100+ sport modes, sleep analytics, and sweat-resistant silicone strap.',
                'price' => 129.00,
                'stock' => 17,
                'is_featured' => false,
                'image' => 'images/products/smartwatch.png',
            ],

            // Accessories (3)
            [
                'category' => 'accessories',
                'name' => 'Urban Tech Commuter Backpack',
                'description' => 'Weatherproof 22L laptop backpack with padded 16-inch sleeve, hidden passport pocket, and ergonomic shoulder straps.',
                'price' => 79.00,
                'stock' => 25,
                'is_featured' => true,
                'image' => 'images/products/backpack.png',
            ],
            [
                'category' => 'accessories',
                'name' => 'Nova Polarized Sunglasses',
                'description' => 'Sleek polarized sunglasses built to eliminate road and water glare with ultra-durable spring hinges.',
                'price' => 65.00,
                'stock' => 0,
                'is_featured' => true,
                'image' => 'images/products/sunglasses.png',
            ],
            [
                'category' => 'accessories',
                'name' => 'Nomad Daypack 18L',
                'description' => 'Minimalist everyday carry backpack with quick-access front organizer and water-resistant matte exterior.',
                'price' => 64.00,
                'stock' => 21,
                'is_featured' => false,
                'image' => 'images/products/backpack.png',
            ],
        ];

        foreach ($products as $item) {
            $slug = Str::slug($item['name']);

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$item['category']],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'is_featured' => $item['is_featured'],
                    'is_active' => true,
                ]
            );

            ProductImage::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'is_primary' => true,
                ],
                [
                    'image_path' => $item['image'],
                    'sort_order' => 0,
                ]
            );
        }
    }
}
