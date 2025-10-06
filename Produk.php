<?php
// Variabel produk
$nama_produk = "Buku PHP untuk Pemula";
$harga_produk = 120000;

// Bonus: Diskon 10%
$diskon = 0.1;
$harga_setelah_diskon = $harga_produk - ($harga_produk * $diskon);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk</title>
</head>
<body>
    <h2><?php echo $nama_produk; ?></h2>
    <p>Harga: Rp <?php echo number_format($harga_produk, 0, ',', '.'); ?></p>
    <p>Harga setelah diskon: Rp <?php echo number_format($harga_setelah_diskon, 0, ',', '.'); ?></p>
</body>
</html>
