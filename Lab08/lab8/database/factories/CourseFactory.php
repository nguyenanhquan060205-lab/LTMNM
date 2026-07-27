<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class CourseFactory extends Factory {
    public function definition(): array {
        $courses = ['Lập trình Mã nguồn mở', 'Cơ sở dữ liệu', 'Toán rời rạc', 'Mạng máy tính', 'Trí tuệ nhân tạo', 'Hệ điều hành'];
        return [
            "title" => fake()->randomElement($courses) . ' ' . fake()->unique()->numerify('###'),
            "description" => 'Khóa học về ' . fake()->word(),
        ];
    }
}