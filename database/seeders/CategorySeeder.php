<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bathroom',
                'slug' => 'bathroom',
                'description' => 'Bathrooms often include a sink, toilet, bathtub or shower, and storage for toiletries.',
                'image_path' => '/images/bg_bathroom.png',
            ],
            [
                'name' => 'Kitchen',
                'slug' => 'kitchen',
                'description' => 'It is typically equipped with appliances, countertops, and storage space for cooking utensils and ingredients.',
                'image_path' => '/images/category_kitchen.png',
            ],
            [
                'name' => 'Furniture',
                'slug' => 'furniture',
                'description' => 'Its purpose is to provide comfort, functionality, and aesthetic appeal to a living or working space.',
                'image_path' => '/images/category_furniture.png',
            ],
            [
                'name' => 'Floor and Wall',
                'slug' => 'floor-and-wall',
                'description' => 'floor and wall are two essential components of a room\'s structure and design.',
                'image_path' => '/images/category_floor_wall.png',
            ],
            [
                'name' => 'Air Sanitation',
                'slug' => 'air-sanitation',
                'description' => 'Advanced Non-Thermal Plasma (NTP) and industrial air purification systems for healthy indoor environments.',
                'image_path' => '/images/air_purifier.png',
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
