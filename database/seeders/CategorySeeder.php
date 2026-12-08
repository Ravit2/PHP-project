<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Wireless audio, wearables, keyboards, and smart everyday tech.',
                'image_path' => 'images/categories/electronics.png',
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Clean, comfortable modern outerwear and urban wardrobe essentials.',
                'image_path' => 'images/categories/fashion.png',
            ],
            [
                'name' => 'Home & Living',
                'slug' => 'home-living',
                'description' => 'Minimalist desk lighting, coffee gear, and modern workspace decor.',
                'image_path' => 'images/categories/home-living.png',
            ],
            [
                'name' => 'Sports',
                'slug' => 'sports',
                'description' => 'Performance running footwear and hydration gear for active lifestyles.',
                'image_path' => 'images/categories/sports.png',
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Commuter backpacks, polarized eyewear, and daily carry favorites.',
                'image_path' => 'images/categories/accessories.png',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
