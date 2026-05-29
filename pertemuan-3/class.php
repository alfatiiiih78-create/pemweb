<?php

class Motor{
    //Atribut
    public $merk;
    public $warna; 
    public $tahun;

    //Method
    public function __construct(){
        $this->merk = $merk;
        $this->warna = $warna;
        $this->tahun = $tahun;
    }

};

$mtr1 = new Motor("Supra", "Hitam", 2009); 


$mtr2 = new Motor("Yamaha", "Merah", 2020);
$mtr3 = new Motor("Honda", "Putih", 2018);


var_dump($mtr1);
var_dump($mtr2);
var_dump($mtr3);

?>