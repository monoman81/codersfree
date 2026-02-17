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
            'Desarrollo Web',
            'Diseno Web',
            'Desarrollo Movil',
            'Diseno Movil',
            'Desarrollo de Videojuegos',
            'Diseno de Videojuegos',
        ];
        foreach ($categories as $category)
        {
            Category::create(['name' => $category]);
        }
    }
}
