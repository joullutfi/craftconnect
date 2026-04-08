<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Maak standaard categorieën
     */
    public function run(): void
    {
        Category::create([
            'name' => 'Sieraden',
            'description' => 'Handgemaakte sieraden',
        ]);

        Category::create([
            'name' => 'Keramiek',
            'description' => 'Keramische producten',
        ]);

        Category::create([
            'name' => 'Textiel',
            'description' => 'Textiel en stoffen',
        ]);

        Category::create([
            'name' => 'Kunst',
            'description' => 'Unieke kunstwerken',
        ]);
    }
}