<?php
namespace App\Students;

class Student extends Person {
    public string $studentID;

    public function __construct(string $name, int $age, string $studentID) {
        parent::__construct($name, $age);
        $this->studentID = $studentID;
    }

    public function getDetails(): string {
        return "MSSV: {$this->studentID} | " . parent::getDetails();
    }
}
