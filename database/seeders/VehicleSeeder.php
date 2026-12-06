<?php

namespace Database\Seeders;

use App\Enums\VehicleStatus;
use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'code');

        $vehicles = [
            ['category' => 'MOB', 'name' => 'Toyota Avanza', 'brand' => 'Toyota', 'plate' => 'DK 1001 RM', 'color' => 'Putih', 'year' => 2022, 'rate' => 350000],
            ['category' => 'MOB', 'name' => 'Toyota Innova Zenix', 'brand' => 'Toyota', 'plate' => 'DK 1002 RM', 'color' => 'Hitam', 'year' => 2023, 'rate' => 500000],
            ['category' => 'MOB', 'name' => 'Honda Brio', 'brand' => 'Honda', 'plate' => 'DK 1003 RM', 'color' => 'Merah', 'year' => 2021, 'rate' => 280000],
            ['category' => 'MOB', 'name' => 'Mitsubishi Xpander', 'brand' => 'Mitsubishi', 'plate' => 'DK 1004 RM', 'color' => 'Silver', 'year' => 2022, 'rate' => 380000],
            ['category' => 'MOB', 'name' => 'Suzuki Ertiga', 'brand' => 'Suzuki', 'plate' => 'DK 1005 RM', 'color' => 'Abu-abu', 'year' => 2021, 'rate' => 320000],
            ['category' => 'MOB', 'name' => 'Daihatsu Terios', 'brand' => 'Daihatsu', 'plate' => 'DK 1006 RM', 'color' => 'Putih', 'year' => 2020, 'rate' => 350000],
            ['category' => 'MTR', 'name' => 'Honda Beat', 'brand' => 'Honda', 'plate' => 'DK 2001 RM', 'color' => 'Hitam', 'year' => 2023, 'rate' => 70000],
            ['category' => 'MTR', 'name' => 'Honda Vario 160', 'brand' => 'Honda', 'plate' => 'DK 2002 RM', 'color' => 'Merah', 'year' => 2023, 'rate' => 85000],
            ['category' => 'MTR', 'name' => 'Yamaha NMAX', 'brand' => 'Yamaha', 'plate' => 'DK 2003 RM', 'color' => 'Putih', 'year' => 2022, 'rate' => 100000],
            ['category' => 'MTR', 'name' => 'Yamaha Aerox 155', 'brand' => 'Yamaha', 'plate' => 'DK 2004 RM', 'color' => 'Biru', 'year' => 2022, 'rate' => 110000],
            ['category' => 'MTR', 'name' => 'Honda Scoopy', 'brand' => 'Honda', 'plate' => 'DK 2005 RM', 'color' => 'Krem', 'year' => 2021, 'rate' => 75000],
            ['category' => 'MTR', 'name' => 'Honda PCX 160', 'brand' => 'Honda', 'plate' => 'DK 2006 RM', 'color' => 'Hitam', 'year' => 2022, 'rate' => 120000],
            ['category' => 'MTR', 'name' => 'Yamaha XMAX', 'brand' => 'Yamaha', 'plate' => 'DK 2007 RM', 'color' => 'Abu-abu', 'year' => 2023, 'rate' => 150000],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::updateOrCreate(
                ['plate_number' => $vehicle['plate']],
                [
                    'category_id' => $categories[$vehicle['category']],
                    'name' => $vehicle['name'],
                    'brand' => $vehicle['brand'],
                    'color' => $vehicle['color'],
                    'year' => $vehicle['year'],
                    'daily_rate' => $vehicle['rate'],
                    'status' => VehicleStatus::Available,
                    'description' => "Unit {$vehicle['name']} milik Rafi Motor.",
                ],
            );
        }
    }
}
