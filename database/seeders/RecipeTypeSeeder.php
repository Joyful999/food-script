<?php

namespace Database\Seeders;

use App\Models\RecipeType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $types = [
            ['name' => 'Popular', 'slug' => 'popular'],
            ['name' => 'Trending', 'slug' => 'trending'],
            ['name' => 'Fast', 'slug' => 'fast'],
            ['name' => 'Digital', 'slug' => 'digital'],
        ];

        foreach ($types as $type) {
            RecipeType::create($type);
        }
    }

}
