<?php

class Employee {
    private $name;
    private $salary;

    public function __construct($name, $salary) {
        //// initialize
        $this->name = $name;
        $this->salary = $salary;
    }

    public function updateSalary($amount) {
        //// Add amount to salary
        $this->salary += $amount;
    }

    public function getDetails() {
        // Echo Name and Salary
        echo "Name: " . $this->name . "\n";
        echo "Salary: " . $this->salary . "\n";
    }
}

// Usage
$emp = new Employee("Alice", 5000);
$emp->updateSalary(1000);
$emp->getDetails();

?>