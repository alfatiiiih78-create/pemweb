<?php
require 'dosen.php';
require 'mahasiswa.php';


//Ciptakan objek dosen//
$d1 = new dosen("Ahmad", "L", "111", "S.Kom, M.Kom ");
$d1 = new dosen("Latif", "L", "112", "S.Kom ");
$m1 = new Mahasiswa("Riyan", "L", "4", "Teknik Informatika");
$m1 = new Mahasiswa("Cika", "P", "2", "Sistem Informasi ");

$data = [$d1, $d2, $m1, $m2];

echo "<h3>Data Civitas Kmapus</h3>";
echo "<P>";
foreach($data as $d){
    echo $d->cetak();
}