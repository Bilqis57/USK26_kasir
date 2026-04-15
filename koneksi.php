<?php
$hostname = 'localhost';
$username = 'root';
$password = 'root';
$database = 'USK26_kasir';

$koneksi = mysqli_connect($hostname, $username, $password, $database);

if(!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>