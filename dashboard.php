<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once 'koneksi.php';

$qProduk = mysqli_query($koneksi, "SELECT COUNT(*) as jml, SUM(Stok) as stok FROM produk");
$rProduk = mysqli_fetch_assoc($qProduk);

$qJual = mysqli_query($koneksi, "SELECT COUNT(*) as jml_trx, SUM(TotalHarga) as omset FROM penjualan WHERE TanggalPenjualan = CURDATE()");
$rJual = mysqli_fetch_assoc($qJual);

$qPelanggan = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pelanggan");
$rPelanggan = mysqli_fetch_assoc($qPelanggan);
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>

<h2>Dashboard Kasir</h2>
<p>Selamat datang, <b><?php echo $_SESSION['nama']; ?></b> | Level: <?php echo $_SESSION['level']; ?> | <a href="logout.php">Logout</a></p>

<hr>

<b>Menu:</b>
<a href="dashboard.php">Dashboard</a> |
<a href="produk.php">Produk</a> |
<a href="pelanggan.php">Pelanggan</a> |
<a href="transaksi.php">Transaksi</a> |
<a href="histori.php">Histori</a>

<hr>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <td><b>Total Produk</b><br><?php echo $rProduk['jml']; ?> produk</td>
        <td><b>Total Stok</b><br><?php echo $rProduk['stok']; ?> item</td>
        <td><b>Total Pelanggan</b><br><?php echo $rPelanggan['jml']; ?> orang</td>
        <td><b>Transaksi Hari Ini</b><br><?php echo $rJual['jml_trx']; ?> transaksi</td>
        <td><b>Omset Hari Ini</b><br>Rp <?php echo number_format($rJual['omset'], 0, ',', '.'); ?></td>
    </tr>
</table>

<br>
<a href="transaksi.php"><button>Transaksi Baru</button></a>

</body>
</html>