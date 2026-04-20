<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'phone' => '+1 555 0001', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );

        $seller = User::updateOrCreate(
            ['email' => 'seller@example.com'],
            ['name' => 'Seller User', 'phone' => '+1 555 0002', 'password' => Hash::make('password'), 'email_verified_at' => now()]
        );

        $admin->syncRoles(['admin']);
        $seller->syncRoles(['seller']);
    }
}
