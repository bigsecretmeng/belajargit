
<?php
$nama = $_POST['nama'];
$jumlah = $_POST['jumlah'];

if ($jumlah <= 30) {
    $total = $jumlah * 3000;
} elseif ($jumlah <= 60) {
    $total = (30 * 3000) + (($jumlah - 30) * 4500);
} elseif ($jumlah <= 90) {
    $total = (30 * 3000) + (30 * 4500) + (($jumlah - 60) * 6000);
} else {
    $total = (30 * 3000) + (30 * 4500) + (30 * 6000) + (($jumlah - 90) * 8000);
}

echo "Nama Pelanggan: " . $nama . "<br>";
echo "Jumlah Pemakaian: " . $jumlah . " m3<br>";
echo "Total Pembayaran: Rp " . number_format($total, 0, ',', '.');
?>
