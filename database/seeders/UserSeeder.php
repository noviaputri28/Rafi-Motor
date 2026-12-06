<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::pluck('id', 'code');

        $users = [
            ['name' => 'Administrator', 'username' => 'admin', 'email' => 'admin@axima.test', 'role' => UserRole::Admin],
            ['name' => 'Rental Staff', 'username' => 'rental', 'email' => 'rental@axima.test', 'role' => UserRole::Rental],
            ['name' => 'Fleet Staff', 'username' => 'fleet', 'email' => 'fleet@axima.test', 'role' => UserRole::Fleet],
            ['name' => 'Maintenance Staff', 'username' => 'maintenance', 'email' => 'maintenance@axima.test', 'role' => UserRole::Maintenance],
            ['name' => 'Finance Staff', 'username' => 'finance', 'email' => 'finance@axima.test', 'role' => UserRole::Finance],
            ['name' => 'Budi Santoso', 'username' => 'customer', 'email' => 'customer@axima.test', 'role' => UserRole::Customer],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                [
                    'role_id' => $roles[$user['role']->value],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'phone' => '081234567890',
                    'password' => 'password',
                    'is_active' => true,
                ],
            );
        }
    }
}
