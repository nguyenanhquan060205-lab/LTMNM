<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class CategoryFactory extends Factory {
    public function definition(): array {
        $cats = ['Điện thoại di động', 'Máy tính xách tay', 'Thiết bị điện gia dụng', 'Thời trang nam nữ', 'Đồng hồ thông minh'];
        return [
            "name" => fake()->randomElement($cats) . ' ' . fake()->unique()->numerify('###'),
            "description" => 'Danh mục chuyên về ' . fake()->word(),
        ];
    }
}