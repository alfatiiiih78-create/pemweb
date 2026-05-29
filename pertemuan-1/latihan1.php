<?php
    // variabel bawaan php
    echo 'Dokumen php saya ada di: ' . $_SERVER['DOCUMENT_ROOT'];
    echo '<br>Nama file ini: ' . $_SERVER['SCRIPT_FILENAME'];
    echo '<hr>';

     // variabel 
     $namasiswa = "Apan";
     $umur = 25;
     $Berat_Badan = 100.3;
     $_pekerjaan = "kuli ngawi";

    // variabel konstanta
    $jari2 = 15;
    define('PHI', 3.14);
    $luas = PHI * $jari2 * $jari2;
    echo "Luas lingkaran dengan jari-jari $jari2 = $luas";
    echo '<hr>';

    ?>
