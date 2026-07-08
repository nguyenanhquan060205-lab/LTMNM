<?php
namespace App\Students;

class Person {
    public string $name;
    public int $age;

    public function __construct(string $name, int $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function getDetails(): string {
        return "Tên: {$this->name}, Tuổi: {$this->age}";
    }
}
