<?php

namespace Database\Seeders;

use App\Models\Addon;
use Illuminate\Database\Seeder;

class AddonSeeder extends Seeder
{
    public function run(): void
    {
        $addons = [
            ['name' => 'Helm Tambahan', 'price' => 15000, 'description' => 'Helm ekstra untuk penumpang'],
            ['name' => 'Kursi Bayi', 'price' => 25000, 'description' => 'Kursi keselamatan anak'],
            ['name' => 'Antar-Jemput', 'price' => 50000, 'description' => 'Layanan antar-jemput kendaraan'],
            ['name' => 'Asuransi All Risk', 'price' => 35000, 'description' => 'Perlindungan kerusakan dan kehilangan'],
        ];

        foreach ($addons as $addon) {
            Addon::updateOrCreate(
                ['name' => $addon['name']],
                [
                    'price_per_day' => $addon['price'],
                    'description' => $addon['description'],
                    'is_active' => true,
                ],
            );
        }
    }
}
