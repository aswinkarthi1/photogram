<?php

/*

-->access specifiers

*public
*private
*protected

*/

class mic
{
    private $brand;
    public $color;
    public $usb_port;
    public $model;
    private $light;
    public $price;

    public function __construct($brand)
    {
        print("constructing object...");
        $this->brand = ucwords($brand);
    }

    public function setlight($light)
    {
        $this->light = $light;

    }

    public function getbrand()
    {
        return $this->brand;
    }

    public function add($a,$b)
    {
        return $a+$b;
    }
    
    private function getmodel()
    {
        return $this->model;
    }

    public function setmodel($model)
    {
        $this->model = ucwords($model);
    }

    public function getmodelproxy()
    {
        return $this->getmodel();
    }


    
}