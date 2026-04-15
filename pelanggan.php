<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require_once 'koneksi.php';

$pesan = '';

if(isset($_POST['tambah'])) {
    $nama  = $_POST['NamaPelanggan'];
    $alamat = $_POST['Alamat'];
    $telp  = $_POST['NomorTelepon'];
    mysqli_query($koneksi, "INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES ('$nama', '$alamat', '$telp')");
    $pesan = "Pelanggan berhasil ditambah!";
}

if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pelanggan WHERE PelangganID='$id'");
    $pesan = "Pelanggan berhasil dihapus!";
}

$semuaPelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
?>

<!DOCTYPE html>
<html>
<head><title>Pelanggan</title></head>
<body>

<h2>Data Pelanggan</h2>
<a href="dashboard.php">Kembali ke Dashboard</a>

<hr>

<?php if($pesan != '') { echo "<p style='color:green;'>$pesan</p>"; } ?>

<h3>Tambah Pelanggan</h3>
<form method="POST" action="">
    <table>
        <tr>
            <td>Nama Pelanggan</td>
            <td>: <input type="text" name="NamaPelanggan"></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>: <textarea name="Alamat"></textarea></td>
        </tr>
        <tr>
            <td>Nomor Telepon</td>
            <td>: <input type="text" name="NomorTelepon"></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit" name="tambah">Tambah</button></td>
        </tr>
    </table>
</form>

<hr>

<h3>Daftar Pelanggan</h3>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Telepon</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while($p = mysqli_fetch_assoc($semuaPelanggan)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $p['NamaPelanggan']; ?></td>
        <td><?php echo $p['Alamat']; ?></td>
        <td><?php echo $p['NomorTelepon']; ?></td>
        <td><a href="?hapus=<?php echo $p['PelangganID']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>