<?php

namespace Database\Seeders;

use App\Enums\PaymentMethodType;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        PaymentMethod::updateOrCreate(
            ['type' => PaymentMethodType::Cash->value, 'bank_name' => null],
            ['account_name' => 'Rafi Motor', 'account_number' => null, 'is_active' => true],
        );

        $accounts = [
            ['bank' => 'BCA', 'name' => 'Rafi Motor', 'number' => '1234567890'],
            ['bank' => 'BRI', 'name' => 'Rafi Motor', 'number' => '0987654321'],
            ['bank' => 'Mandiri', 'name' => 'Rafi Motor', 'number' => '1122334455'],
        ];

        foreach ($accounts as $account) {
            PaymentMethod::updateOrCreate(
                ['type' => PaymentMethodType::Transfer->value, 'account_number' => $account['number']],
                [
                    'bank_name' => $account['bank'],
                    'account_name' => $account['name'],
                    'is_active' => true,
                ],
            );
        }
    }
}
