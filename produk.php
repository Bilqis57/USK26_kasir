<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once 'koneksi.php';

$pesan = '';

// Tambah produk
if(isset($_POST['tambah'])) {
    $nama  = $_POST['NamaProduk'];
    $harga = $_POST['Harga'];
    $stok  = $_POST['Stok'];
    mysqli_query($koneksi, "INSERT INTO produk (NamaProduk, Harga, Stok) VALUES ('$nama', '$harga', '$stok')");
    $pesan = "Produk berhasil ditambah!";
}

// Hapus produk
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM produk WHERE ProdukID='$id'");
    $pesan = "Produk berhasil dihapus!";
}

// Edit produk
if(isset($_POST['edit'])) {
    $id    = $_POST['ProdukID'];
    $nama  = $_POST['NamaProduk'];
    $harga = $_POST['Harga'];
    $stok  = $_POST['Stok'];
    mysqli_query($koneksi, "UPDATE produk SET NamaProduk='$nama', Harga='$harga', Stok='$stok' WHERE ProdukID='$id'");
    $pesan = "Produk berhasil diupdate!";
}

$semuaProduk = mysqli_query($koneksi, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head><title>Produk</title></head>
<body>

<h2>Data Produk</h2>
<a href="dashboard.php">Kembali ke Dashboard</a>

<hr>

<?php if($pesan != '') { echo "<p style='color:green;'>$pesan</p>"; } ?>

<h3>Tambah Produk</h3>
<form method="POST" action="">
    <table>
        <tr>
            <td>Nama Produk</td>
            <td>: <input type="text" name="NamaProduk"></td>
        </tr>
        <tr>
            <td>Harga</td>
            <td>: <input type="number" name="Harga"></td>
        </tr>
        <tr>
            <td>Stok</td>
            <td>: <input type="number" name="Stok"></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit" name="tambah">Tambah</button></td>
        </tr>
    </table>
</form>

<hr>

<h3>Daftar Produk</h3>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while($p = mysqli_fetch_assoc($semuaProduk)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $p['NamaProduk']; ?></td>
        <td>Rp <?php echo number_format($p['Harga'], 0, ',', '.'); ?></td>
        <td><?php echo $p['Stok']; ?></td>
        <td>
            <a href="?hapus=<?php echo $p['ProdukID']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a> |
            <a href="?edit=<?php echo $p['ProdukID']; ?>">Edit</a>
        </td>
    </tr>
    <?php
    // Form edit inline
    if(isset($_GET['edit']) && $_GET['edit'] == $p['ProdukID']) {
    ?>
    <tr>
        <td colspan="5">
            <form method="POST" action="">
                <input type="hidden" name="ProdukID" value="<?php echo $p['ProdukID']; ?>">
                Nama: <input type="text" name="NamaProduk" value="<?php echo $p['NamaProduk']; ?>">
                Harga: <input type="number" name="Harga" value="<?php echo $p['Harga']; ?>">
                Stok: <input type="number" name="Stok" value="<?php echo $p['Stok']; ?>">
                <button type="submit" name="edit">Simpan</button>
            </form>
        </td>
    </tr>
    <?php } ?>
    <?php } ?>
</table>

</body>
</html>