<?php

class Persegi{
    //Atribut
    public $sisi;

    //Method
    public function __construct($s){
        $this->sisi = $s;
    }

    public function hitungluas(){
        return $this->sisi * $this->sisi;
    }

    public function hitungkeliling(){
        return 4 * $this->sisi;
    }

    public function getsisi(){
        return 4 * $this->sisi;
    }
}

// membuat instance peregi dengan sisi 4
$persegi1 = new Persegi(4);

// output
echo "persegi dengan sisi: ".$persegi1->sisi."\n";
echo "persegi dengan sisi: ".$persegi1->luas."\n";
echo "persegi dengan sisi: ".$persegi1->keliling."\n";
