<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Fiction', 'description' => 'Long fictional works with complex plots and characters.'],
            ['category_name' => 'Comics', 'description' => 'Graphic novels with stories told through illustrations.'],
            ['category_name' => 'Science', 'description' => 'Books about natural science and scientific research.'],
            ['category_name' => 'Technology', 'description' => 'Books about programming, computers, and technology.'],
            ['category_name' => 'History', 'description' => 'Books about historical events and figures.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['category_name' => $category['category_name']],
                $category
            );
        }
    }
}
