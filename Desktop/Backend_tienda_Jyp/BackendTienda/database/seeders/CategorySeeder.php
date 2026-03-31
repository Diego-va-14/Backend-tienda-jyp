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
                'nombre' => 'Periféricos',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Componentes',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Accesorios',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Monitores',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Cables y Conectores',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Category::insert($categories);
    }
}
