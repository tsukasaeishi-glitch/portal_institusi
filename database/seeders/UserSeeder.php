<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@kampus.ac.id');
        $adminPassword = env('ADMIN_PASSWORD', 'password123');

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@kampus.ac.id'],
            [
                'name' => 'Editor Berita',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'email_verified_at' => now(),
            ]
        );
    }
}
