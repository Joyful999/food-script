<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Breakfast', 'slug' => 'breakfast'],
            ['name' => 'Lunch', 'slug' => 'lunch'],
            ['name' => 'Dinner', 'slug' => 'dinner'],
            ['name' => 'Brunch', 'slug' => 'brunch'],
            ['name' => 'Salad', 'slug' => 'salad'],
            ['name' => 'Dessert', 'slug' => 'dessert'],
            ['name' => 'Snacks', 'slug' => 'snacks'],
            ['name' => 'Drinks', 'slug' => 'drinks'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }

}
