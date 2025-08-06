<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Suporte Técnico',
            'created_by' => 1, // Assumindo que existe um usuário com ID 1
        ]);
        Category::create([
            'name' => 'Atendimento ao Cliente',
            'created_by' => 1,
        ]);
    }
}
