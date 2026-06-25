<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@masjid.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => UserRole::ADMIN,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'cms@masjid.test'],
            [
                'name' => 'Admin konten manajemen',
                'password' => Hash::make('password'),
                'role' => UserRole::CMS,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'keuangan@masjid.test'],
            [
                'name' => 'Admin Keuangan',
                'password' => Hash::make('password'),
                'role' => UserRole::FINANCE,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'pembangunan@masjid.test'],
            [
                'name' => 'Panitia Pembangunan',
                'password' => Hash::make('password'),
                'role' => UserRole::CONSTRUCTION,
            ],
        );
    }
}
