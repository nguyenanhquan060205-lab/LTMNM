<?php
abstract class Animal
{
    abstract public function Sound();
}
class Dog extends Animal implements CanRun
{
    public function Sound()
    {
        echo "Gau gau<br>";
    }
    public function run()
    {
        echo "Cho chay 4 chan<br>";
    }
}
class Cat extends Animal
{
    public function Sound()
    {
        echo "Meo meo<br>";
    }
}
interface CanRun
{
    public function run();
}

$dog = new Dog();
$dog->Sound();
$dog->run();

$cat = new Cat();
$cat->Sound();
