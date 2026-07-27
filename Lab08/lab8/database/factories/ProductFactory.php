<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
class ProductFactory extends Factory {
    public function definition(): array {
        $products = ['iPhone 15 Pro Max', 'Samsung Galaxy S24', 'Laptop Dell XPS 15', 'MacBook Air M3', 'Tai nghe AirPods Pro', 'Đồng hồ Apple Watch', 'Nồi chiên không dầu', 'Bàn phím cơ', 'Chuột không dây', 'Sạc dự phòng', 'Áo thun nam', 'Balo laptop'];
        return [
            "name" => fake()->randomElement($products) . ' ' . fake()->numerify('##'),
            "price" => fake()->numberBetween(10, 500) * 100000,
            "category_id" => Category::factory(),
            "stock" => fake()->numberBetween(0, 100),
        ];
    }
}