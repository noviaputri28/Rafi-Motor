<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            VehicleSeeder::class,
            PaymentMethodSeeder::class,
            PackageSeeder::class,
            AddonSeeder::class,
            CustomerSeeder::class,
            GallerySeeder::class,
        ]);

        if (! app()->environment('testing')) {
            $this->call(DemoSeeder::class);
        }
    }
}
