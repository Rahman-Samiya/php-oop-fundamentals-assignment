<?php
class Vehicle {
    // TODO: Add protected property $brand

    protected $brand;

    public function __construct($brand) {
        // TODO: Initialize brand

        $this->brand = $brand;
    }
}

class Car extends Vehicle {
    // TODO: Add private property $model
    private $model;

    public function __construct($brand, $model) {
        // TODO: Call parent constructor and initialize model

        parent::__construct($brand); 
        $this->model = $model;
    }

    public function displayDetails() {
        // TODO: Print the brand and model
        echo "This is a " . $this->brand . " " . $this->model . ".";
    }
}

// Usage
// TODO: Create an instance of Car with Brand: Toyota, Model: Corolla
// TODO: Call the displayDetails method


$car = new Car("Toyota", "Corolla");

$car->displayDetails();

?>