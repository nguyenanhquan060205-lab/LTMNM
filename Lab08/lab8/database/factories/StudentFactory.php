<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class StudentFactory extends Factory {
    public function definition(): array {
        return [
            "name" => fake('vi_VN')->name(),
            "email" => fake()->unique()->safeEmail(),
        ];
    }
}