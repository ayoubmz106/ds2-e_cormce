<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Électronique',
            'Vêtements',
            'Maison & Jardin',
            'Sport & Loisirs',
            'Livres',
            'Alimentation',
            'Beauté & Santé',
            'Jouets',
        ];

        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }
    }
}