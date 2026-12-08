<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the application's categories.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Roman', 'description' => 'Œuvres de fiction narratives.'],
            ['name' => 'Science-fiction', 'description' => 'Récits d\'anticipation et de science-fiction.'],
            ['name' => 'Histoire', 'description' => 'Ouvrages historiques et essais.'],
            ['name' => 'Policier', 'description' => 'Enquêtes et romans policiers.'],
            ['name' => 'Philosophie', 'description' => 'Textes et essais philosophiques.'],
            ['name' => 'Poésie', 'description' => 'Recueils et œuvres poétiques.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']],
            );
        }
    }
}
