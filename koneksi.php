<?php
// koneksi.php
$koneksi = mysqli_connect("localhost", "root", "", "db_perusahaan");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
