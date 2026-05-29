<?php

class person{
    //Atribut
    public $nama;
    public $gender;

    //konstruktor
    public function __construct($nama,$gender,){
        $this->nama = $nama;
        $this->gender = $gender;

    }

    //method cetak
    public function cetak(){
        echo "Nama : {$this->nama}\n";
        echo "<br/>jenis kelamin : '.$this->gender";
}

}