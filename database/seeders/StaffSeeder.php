<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            [
                'name' => 'Admin Kedai Siiteng',
                'email' => 'admin@kedai-iteng.test',
                'role' => UserRole::Admin,
            ],
            [
                'name' => 'Kasir Kedai Siiteng',
                'email' => 'kasir@kedai-iteng.test',
                'role' => UserRole::Cashier,
            ],
        ];

        foreach ($staff as $attributes) {
            User::withTrashed()->updateOrCreate(
                ['email' => $attributes['email']],
                [
                    'name' => $attributes['name'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                    'role' => $attributes['role'],
                    'status' => UserStatus::Active,
                    'deleted_at' => null,
                ]
            );
        }
    }
}
