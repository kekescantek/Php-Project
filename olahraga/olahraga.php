<?php

$jenis = $_POST['jenis'];
$namaPenyewa = $_POST['nama'];
$diskon = 0;
$hargaSewa = 0;
$lamaSewa = $_POST['waktu'];

if($jenis == 'futsal'){
    $hargaSewa = 100000;
} elseif($jenis == 'basket'){
    $hargaSewa = 80000;
} elseif($jenis == 'badminton'){
    $hargaSewa = 50000;
}

if($lamaSewa >= 5){
    $diskon = 0.20;
} elseif($lamaSewa >= 3 ){
    $diskon = 0.10;
} 

$totalHarga = $hargaSewa * $lamaSewa * (1 - $diskon);

echo "<h1>Sewa Lapangan Olahraga</h1>";
echo "<p>Nama Penyewa: $namaPenyewa</p>";
echo "<p>Jenis Olahraga: $jenis</p>";
echo "<p>Lama Sewa (jam): $lamaSewa</p>";
echo "<p>Harga Sewa per Jam: Rp. $hargaSewa</p>";
echo "<p>Diskon: " . ($diskon * 100) . "%</p>";
echo "<p>Total Harga: Rp. " . number_format($totalHarga, 0, ',', '.') . "</p>";
?>