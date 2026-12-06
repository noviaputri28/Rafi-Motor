<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customerUser = User::where('username', 'customer')->first();

        Customer::updateOrCreate(
            ['email' => 'customer@axima.test'],
            [
                'user_id' => $customerUser?->id,
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'address' => 'Jl. Raya Puputan No. 10, Denpasar',
                'ktp_number' => '5171010101010001',
                'notes' => 'Customer terdaftar melalui portal.',
            ],
        );

        Customer::updateOrCreate(
            ['phone' => '081298765432'],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti@example.test',
                'address' => 'Jl. Sunset Road No. 21, Kuta',
                'ktp_number' => '5171020202020002',
                'notes' => 'Customer walk-in.',
            ],
        );

        Customer::updateOrCreate(
            ['phone' => '081377788899'],
            [
                'name' => 'Agus Pratama',
                'email' => 'agus@example.test',
                'address' => 'Jl. Teuku Umar No. 5, Denpasar',
                'ktp_number' => '5171030303030003',
                'notes' => 'Customer walk-in.',
            ],
        );
    }
}
