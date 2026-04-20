<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::updateOrCreate(['slug' => 'tools'], [
            'name' => 'Tools',
            'description' => 'Hand and power tools',
            'is_active' => true,
        ]);

        Category::updateOrCreate(['slug' => 'hardware'], [
            'name' => 'Hardware',
            'description' => 'Fasteners and fitting supplies',
            'is_active' => true,
        ]);
    }
}
