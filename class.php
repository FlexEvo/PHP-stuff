<?php

class Car{
    //Properties / Fields
    private $brand;
    private $color;
    private $vehicleType;

    //Constructor
    public function __construct($brand, $color = "blue"){
        $this->brand = $brand;
        $this->color = $color;
    }

    //Methods are used to access private properties
    public function getInfo(){
        return "Brand: " . $this-> brand . ", Color: " . $this->color;
    }

    //Get method
    public function getBrand(){
        return $this->brand;
    }

    //Set method
    public function  setBrand($brand){
        return $this->brand = $brand;
    }

    public function getColor(){
        return $this->color;
    }

    public function setColor($color){
        $allowColor = [
            "Green",
            "Orange",
            "Yellow",
            "Blue"
        ];

        if(in_array($color, $allowColor)){
            return $this->color = $color;
        }
    }
}
/*
$cars = new Car("Mazda");
echo $cars-> getInfo();
echo "<br>";
//echo "Color: " . $cars-> color;
*/