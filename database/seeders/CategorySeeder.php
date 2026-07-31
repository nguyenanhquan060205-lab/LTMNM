<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Công nghệ', 'slug' => 'cong-nghe'],
            ['name' => 'Thế giới', 'slug' => 'the-gioi'],
            ['name' => 'Thể thao', 'slug' => 'the-thao'],
            ['name' => 'Giải trí', 'slug' => 'giai-tri'],
            ['name' => 'Kinh doanh', 'slug' => 'kinh-doanh'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
