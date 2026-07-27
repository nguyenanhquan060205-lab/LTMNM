<?php
namespace Database\Seeders;
use App\Models\User;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'demo@huit.edu.vn'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
                'is_admin' => 1,
            ]
        );

        $normal = User::updateOrCreate(
            ['email' => 'student@huit.edu.vn'],
            [
                'name' => 'Student User',
                'password' => Hash::make('password123'),
                'is_admin' => 0,
            ]
        );

        Article::factory(5)->create(['user_id' => $admin->id]);
        Article::factory(5)->create(['user_id' => $normal->id]);
    }
}