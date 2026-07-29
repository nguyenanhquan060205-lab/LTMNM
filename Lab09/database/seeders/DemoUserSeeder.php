<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tài khoản Admin
        User::updateOrCreate(
            ['email' => 'admin@huit.edu.vn'],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make('password123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Tài khoản Demo User thường
        User::updateOrCreate(
            ['email' => 'demo@huit.edu.vn'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        // Tài khoản Gmail cá nhân sinh viên
        User::updateOrCreate(
            ['email' => 'nguyenanhquan060205@gmail.com'],
            [
                'name' => 'Nguyễn Anh Quân',
                'password' => Hash::make('password123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
