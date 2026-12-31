<?php

class Employee {

    protected $name;
    public function __construct($name) {
        $this->name = $name;
    }
    public function description() {
        return "Employee Name: " . $this->name;
    }
}

class Manager extends Employee {
    public function description() {
        return parent::description() . " - Manager";
    }
}

class RegionalManager extends Manager {
    public function description() {
        return parent::description() . " - Regional Manager";
    }
}

class Developer extends Employee {
    public function description() {
        return parent::description() . " - Developer";
    }
}

$emp = new Employee("Dhruti");
$manager = new Manager("Rutvik");
$regional = new RegionalManager("Yagnik");
$developer = new Developer("Nehal");
echo $emp->description() . "<br>";
echo $manager->description() . "<br>";
echo $regional->description() . "<br>";
echo $developer->description() . "<br>";

?>