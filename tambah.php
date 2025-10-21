<?php include 'koneksi.php'; ?>
<?php include 'navbar.php'; ?>

<h2>Tambah Data Perusahaan</h2>

<form method="post" action="">
  <label>Nama:</label><br>
  <input type="text" name="nama" required><br>
  <label>Alamat:</label><br>
  <input type="text" name="alamat" required><br>
  <label>Bidang:</label><br>
  <input type="text" name="bidang" required><br><br>
  <input type="submit" name="simpan" value="Simpan">
</form>

<?php
if (isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $bidang = $_POST['bidang'];

  $query = "INSERT INTO perusahaan (nama, alamat, bidang) VALUES ('$nama', '$alamat', '$bidang')";
  mysqli_query($koneksi, $query);

  echo "<script>alert('Data berhasil disimpan!');window.location='index.php';</script>";
}
?>
