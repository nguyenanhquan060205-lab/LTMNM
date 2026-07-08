<?php
class Student
{
    private $name;
    private $age;
    public function __construct($name, $age)
    {
        $this->name = $name;
        $this->age = $age;
    }
    public function display()
    {
        echo "Name: {$this->name},
              Age: {$this->age} <br>";
    }
    public function __destruct()
    {
        echo "Student object destroyed. <br>";
    }
}
//Create objects
$student1 = new Student("Nguyễn Anh Quân", 21);
$student1->display();
