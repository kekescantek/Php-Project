<?php

$jenis = $_POST['jenis'];
$namaPenumpang = $_POST['nama'];
$diskon = 0;
$hargaTiket = 0;
$jumlahTiket = $_POST['jumlah'];

if($jenis == 'kereta'){
    $hargaTiket = 500000;
} elseif($jenis == 'pesawat'){
    $hargaTiket = 750000;
} elseif($jenis == 'kapal'){
    $hargaTiket = 300000;
} elseif($jenis == 'bus'){
    $hargaTiket = 200000;
}

if($jumlahTiket > 3) {
    $diskon = 0.15;
}

$totalHarga = $hargaTiket * $jumlahTiket * (1 - $diskon);

echo "<h1>Tiket Perjalanan</h1>";
echo "<p>Nama Penumpang: $namaPenumpang</p>";
echo "<p>Jenis Transportasi: $jenis</p>";
echo "<p>Jumlah Tiket: $jumlahTiket</p>";
echo "<p>Harga Tiket: Rp. $hargaTiket</p>"; 
echo "<p>Diskon: " . ($diskon * 100) . "%</p>"; 
echo "<p>Total Harga: Rp. " . number_format($totalHarga, 0, ',', '.') . "</p>"; 

?>