<?php include 'koneksi.php'; ?>
<?php include 'navbar.php'; ?>

<h2>Data Perusahaan</h2>
<a href="tambah.php">+ Tambah Data</a>
<br><br>

<table border="1" cellspacing="0" cellpadding="8">
  <tr style="background:#f2f2f2;">
    <th>No</th>
    <th>Nama Perusahaan</th>
    <th>Alamat</th>
    <th>Bidang</th>
    <th>Aksi</th>
  </tr>

  <?php
  $no = 1;
  $data = mysqli_query($koneksi, "SELECT * FROM perusahaan");
  while ($d = mysqli_fetch_array($data)) {
  ?>
    <tr>
      <td><?php echo $no++; ?></td>
      <td><?php echo $d['nama']; ?></td>
      <td><?php echo $d['alamat']; ?></td>
      <td><?php echo $d['bidang']; ?></td>
      <td>
        <a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a> |
        <a href="hapus.php?id=<?php echo $d['id']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
      </td>
    </tr>
  <?php } ?>
</table>
