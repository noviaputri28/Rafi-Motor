<?php

namespace Database\Seeders;

use App\Models\RentalPackage;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            ['name' => 'Harian', 'min_days' => 1, 'discount' => 0],
            ['name' => 'Mingguan', 'min_days' => 7, 'discount' => 10],
            ['name' => 'Bulanan', 'min_days' => 30, 'discount' => 15],
        ];

        foreach ($packages as $package) {
            RentalPackage::updateOrCreate(
                ['name' => $package['name']],
                [
                    'min_days' => $package['min_days'],
                    'discount_percent' => $package['discount'],
                    'is_active' => true,
                ],
            );
        }
    }
}
