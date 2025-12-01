<?php

trait Calculator {
    public function sum($a, $b) {
        return $a + $b;
    }

    public function sub($a, $b) {
        return $a - $b;
    }

    public function mul($a, $b) {
        return $a * $b;
    }

    public function div($a, $b) {
        return $a / $b;
    }

    public function sqr($a){
        return sqrt($a);
    }
}

class Rettangolo{
    use Calculator;

    public $base;
    public $height;

    public function __construct($b, $h){
        $this->base = $b;
        $this->height = $h;
    }

    public function getArea(){
        return $this->mul($this->base, $this->height);
    }

    public function getPerimetro(){
        return $this->mul($this->sum($this->base, $this->height), 2);
    }

    public function getDiagonale(){
        $sum = $this->sum($this->base**2, $this->height**2);
        return $this->sqr($sum);
    }
}

$rettangolo = new Rettangolo(10 , 3);
echo $rettangolo->getArea() . "\n";
echo $rettangolo->getPerimetro() . "\n";
echo $rettangolo->getDiagonale() . "\n";
