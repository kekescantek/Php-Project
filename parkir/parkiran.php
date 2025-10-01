<?php
$plat = $_POST['plat'];
$jenisKendaraan = $_POST['jenis'];
$diskon = 0;
$hargaParkir = 0;
$waktuParkir = $_POST['waktu'];

switch($jenisKendaraan){
    case 'motor':
        $hargaParkir = 2000;
        break;
    case 'mobil':
        $hargaParkir = 5000;
        break;
    case 'bus':
        $hargaParkir = 10000;
        break;
}

if($waktuParkir >= 10) {
    $diskon = 0.10;
} else {
    $diskon = 0;
}

$totalHarga = $hargaParkir * $waktuParkir * (1 - $diskon);

echo "<h1>Nota Parkir</h1>";
echo "<p>Plat Nomor: $plat</p>";
echo "<p>Jenis Kendaraan: $jenisKendaraan</p>";
echo "<p>Waktu Parkir (jam): $waktuParkir</p>";
echo "<p>Harga Parkir: Rp. $hargaParkir</p>";
echo "<p>Diskon: " . ($diskon * 100) . "%</p>";
echo "<p>Total Harga: Rp. " . number_format($totalHarga, 0, ',', '.') . "</p>";

?>