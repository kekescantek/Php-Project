<?php

$jenis = $_POST['jenis'];
$namaPembeli = $_POST['nama'];
$diskon = 0;
$hargaMenu = 0;
$jumlahPorsi = $_POST['jumlah'];

switch($jenis){
    case 'nasgor':
        $hargaMenu = 20000;
        break;
    case 'mieayam':
        $hargaMenu = 15000;
        break;
    case 'soto':
        $hargaMenu = 18000;
        break;
    case 'bakso':
        $hargaMenu = 12000;
        break;
}

if($jumlahPorsi > 10) {
    $diskon = 0.24;
} elseif($jumlahPorsi > 5) {
    $diskon = 0.15;
} else {
    $diskon = 0;
}

$totalHarga = $hargaMenu * $jumlahPorsi * (1 - $diskon);

echo "<h1>Nota Pembelian</h1>";
echo "<p>Nama Pembeli: $namaPembeli</p>";
echo "<p>Menu Makanan: $jenis</p>";
echo "<p>Jumlah Porsi: $jumlahPorsi</p>";
echo "<p>Harga Menu: Rp. $hargaMenu</p>"; 
echo "<p>Diskon: " . ($diskon * 100) . "%</p>"; 
echo "<p>Total Harga: Rp. " . number_format($totalHarga, 0, ',', '.') . "</p>"; 

?>