<?php

$jenis = $_POST['jenis'];
$namaPembeli = $_POST['nama'];
$diskon = 0;
$hargaTiket = 0;
$hariNonton = $_POST['hari'];
$jumlahTiket = $_POST['jumlah'];

switch($hariNonton){
    case 'senin':
    case 'selasa':
    case 'rabu':
    case 'kamis':
    case 'jumat':
        if($jenis == '2d'){
            $hargaTiket = 40000;
        } elseif($jenis == '3d'){
            $hargaTiket = 50000;
        } elseif($jenis == 'imax'){
            $hargaTiket = 100000;
        }
        break;

    case 'sabtu':
    case 'minggu':
        if($jenis == '2d'){
            $hargaTiket = 60000;
        } elseif($jenis == '3d'){
            $hargaTiket = 80000;
        } elseif($jenis == 'imax'){
            $hargaTiket = 150000;
        }
        break;
}

if($jumlahTiket > 5) {
    $diskon = 0.20;
} elseif($jumlahTiket > 3) {
    $diskon = 0.10;
} else {
    $diskon = 0;
}

$totalHarga = $hargaTiket * $jumlahTiket * (1 - $diskon);

echo "<h1>Struk Pemesanan</h1>";
echo "<p>Nama Pembeli: $namaPembeli</p>";
echo "<p>Jenis Film: $jenis</p>";
echo "<p>Hari Nonton: $hariNonton</p>";
echo "<p>Jumlah Tiket: $jumlahTiket</p>";
echo "<p>Harga Tiket: Rp. $hargaTiket</p>"; 
echo "<p>Diskon: " . ($diskon * 100) . "%</p>"; 
echo "<p>Total Harga: Rp. " . number_format($totalHarga, 0, ',', '.') . "</p>"; 

?>