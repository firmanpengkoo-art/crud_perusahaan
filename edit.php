<?php include 'koneksi.php'; ?>
<?php include 'navbar.php'; ?>

<h2>Edit Data Perusahaan</h2>

<?php
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM perusahaan WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<form method="post" action="">
  <label>Nama:</label><br>
  <input type="text" name="nama" value="<?php echo $d['nama']; ?>" required><br>
  <label>Alamat:</label><br>
  <input type="text" name="alamat" value="<?php echo $d['alamat']; ?>" required><br>
  <label>Bidang:</label><br>
  <input type="text" name="bidang" value="<?php echo $d['bidang']; ?>" required><br><br>
  <input type="submit" name="update" value="Update">
</form>

<?php
if (isset($_POST['update'])) {
  $nama = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $bidang = $_POST['bidang'];

  mysqli_query($koneksi, "UPDATE perusahaan SET nama='$nama', alamat='$alamat', bidang='$bidang' WHERE id='$id'");
  echo "<script>alert('Data berhasil diperbarui!');window.location='index.php';</script>";
}
?>
