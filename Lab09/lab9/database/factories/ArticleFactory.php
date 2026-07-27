<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
class ArticleFactory extends Factory {
    public function definition(): array {
        return [
            "user_id" => User::factory(),
            "title" => fake()->sentence(),
            "body" => fake()->paragraphs(3, true),
            "tags" => fake()->word(),
            "image_path" => null,
        ];
    }
}