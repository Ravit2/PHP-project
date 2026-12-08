<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@shopease.local'],
            [
                'name' => 'ShopEase Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'phone' => '+855 12 000 111',
                'shipping_address' => 'ShopEase HQ, Street 271, Phnom Penh',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@shopease.local'],
            [
                'name' => 'Sokha Chan',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '+855 12 345 678',
                'shipping_address' => 'House 42, Street 310, BKK1, Phnom Penh',
                'email_verified_at' => now(),
            ]
        );

        $extraCustomers = [
            [
                'name' => 'Dara Meas',
                'email' => 'dara@shopease.local',
                'phone' => '+855 17 222 333',
                'shipping_address' => 'Building 15, Russian Blvd, Sen Sok, Phnom Penh',
            ],
            [
                'name' => 'Sreyneang Pov',
                'email' => 'sreyneang@shopease.local',
                'phone' => '+855 96 444 555',
                'shipping_address' => 'No. 88, Street 2004, Phnom Penh',
            ],
            [
                'name' => 'Vichea Keo',
                'email' => 'vichea@shopease.local',
                'phone' => '+855 15 666 777',
                'shipping_address' => 'Street 63, Daun Penh, Phnom Penh',
            ],
        ];

        foreach ($extraCustomers as $customer) {
            User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_CUSTOMER,
                    'phone' => $customer['phone'],
                    'shipping_address' => $customer['shipping_address'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
