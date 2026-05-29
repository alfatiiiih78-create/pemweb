<?php
// simpan dat di array
$produk = [
    ['kode' => 'A1', 'nama' => 'Apel', 'harga' => 25000],
    ['kode' => 'B1', 'nama' => 'Mangga', 'harga' => 20000],
    ['kode' => 'C1', 'nama' => 'Jeruk', 'harga' => 15000],
];

// 2. Menampilkan data produ pakai foreach
echo "<h3>DAFTAR PRODUK</h3>";
foreach ($produk as $p) {
    echo $p['kode']."-";
    echo $p['nama']."- Rp.";
    echo $p['harga']."<br/>";
}

// fungsi buat total harga
function totalharga($harga1, $harga2, $harga3){
    return $harga1 + $harga2 + $harga3;
}

// 4. hitun total belanja 
$total = totalharga(
    $produk[0]['harga'],
    $produk[1]['harga'],
    $produk[2]['harga']
);
echo "<br/><b>Total Belanja: Rp".$total."</b>"; 
 