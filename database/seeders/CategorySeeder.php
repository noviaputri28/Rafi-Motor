<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::updateOrCreate(['code' => 'MOB'], ['name' => 'Mobil', 'description' => 'Kendaraan roda empat']);
        Category::updateOrCreate(['code' => 'MTR'], ['name' => 'Motor', 'description' => 'Kendaraan roda dua']);
    }
}
