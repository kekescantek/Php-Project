<?php

$jenis = $_POST['jenis'];
$namaPenyewa = $_POST['nama'];
$diskon = 0;
$hargaLaundry = 0;
$jumlahLaundry = $_POST['jumlah'];

if($jenis == 'kiloan'){
    $hargaLaundry = 7000;
} elseif($jenis == 'express'){
    $hargaLaundry = 10000;
} elseif($jenis == 'satuan'){
    $hargaLaundry = 5000;
}

if($jumlahLaundry >= 10){
    $diskon = 0.20;
} elseif($jumlahLaundry >= 5 ){
    $diskon = 0.10;
}

$totalHarga = $hargaLaundry * $jumlahLaundry * (1 - $diskon);

echo "<h1>Laundry</h1>";
echo "<p>Nama Penyewa: $namaPenyewa</p>";
echo "<p>Jenis Layanan: $jenis</p>";
echo "<p>Jumlah(kg/pcs): $jumlahLaundry</p>";
echo "<p>Harga Laundry per (kg/pcs): Rp. $hargaLaundry</p>";
echo "<p>Diskon: " . ($diskon * 100) . "%</
p>";
echo "<p>Total Harga: Rp. " . number_format($totalHarga, 0, ',', '.') . "</p>";


?>