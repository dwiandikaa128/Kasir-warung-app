<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Sembako', 'Minuman', 'Snack', 'Kebutuhan Rumah', 'Bumbu Dapur', 'Frozen Food'];

        foreach ($categories as $name) {
            Category::create(['nama' => $name]);
        }
    }
}
