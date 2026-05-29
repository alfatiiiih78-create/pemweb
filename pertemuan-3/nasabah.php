<?php

require 'bank.php';

//Ciptakan objek
$nasabah1 = new Bank("123456789", "Ahmad", 1000000);
$nasabah2 = new Bank("987654321", "Budi", 2000000);
$nasabah3 = new Bank("456789123", "Cici", 3000000);
$nasabah4 = new Bank("321654987", "Dedi", 4000000);

//Cetak data nasabah
$nasabah1->cetak(); 
$nasabah1->setor(1000000);
$nasabah1->cetak();

$nasabah2->cetak(); 
$nasabah2->setor(2000000);
$nasabah2->cetak();

$nasabah3->cetak(); 
$nasabah3->setor(3000000);
$nasabah3->cetak();

$nasabah4->cetak(); 
$nasabah4->setor(4000000);
$nasabah4->cetak();

echo 'Jumlah nasabah : '.Bank::$jml.' orang';




?>