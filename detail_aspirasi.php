<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$query = mysqli_query($koneksi, "
    SELECT aspirasi.*, user.nama FROM aspirasi
    JOIN user ON aspirasi.id_user = user.id
    WHERE aspirasi.id = '$id'");

$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail aspirasi</title>
    <link rel="stylesheet" href="style_custom.css">
</head>
<body>
<form action="proses_status.php" method="post">
<h2>Detail aspirasi</h2>

<p><strong>Nama kelas:</strong> <?= $data['nama']; ?></p>
<p><strong>Kategori:</strong> <?= $data['kategori']; ?></p>
<p><strong>Barang:</strong> <?= $data['barang']; ?></p>
<p><strong>Keterangan:</strong> <?= $data['judul']; ?></p>
<p><strong>Isi:</strong> <?= $data['isi']; ?></p>
<p><strong>Status:</strong> <?= $data['status']; ?></p>


    <input type="hidden" name="id" value="<?= $data['id']; ?>">

  <label>Status baru</label><select name="status" required>
 <option value="Diajukan" <?= $data['status']=='Diajukan' ? 'selected' : '' ?>>Diajukan</option>
 <option value="Diproses" <?= $data['status']=='Diproses' ? 'selected' : '' ?>>Diproses</option>
<option value="Selesai" <?= $data['status']=='Selesai' ? 'selected' : '' ?>>Selesai</option>
    </select>

    <label>Feedback</label>
    <select name="feedback" required>
<option value="">--Pilih Feedback--</option>

<option value="Baik, akan kami proses."
<?= $data['feedback']=='Baik, akan kami proses.' ? 'selected' : '' ?>>
 Baik, akan kami proses.
 </option>

  <option value="Sudah kami teruskan ke bagian terkait."
  <?= $data['feedback']=='Sudah kami teruskan ke bagian terkait.' ? 'selected' : '' ?>>
  Sudah kami teruskan ke bagian terkait.
        </option>

 <option value="Terimakasih atas laporan nya."
  <?= $data['feedback']=='Terimakasih atas laporan nya.' ? 'selected' : '' ?>>
  Terimakasih atas laporan nya.
   </option>

<option value="Sedang dalam penanganan."
<?= $data['feedback']=='Sedang dalam penanganan.' ? 'selected' : '' ?>>
 Sedang dalam penanganan.
</option>

<option value="Masalah sudah di selesaikan."
 <?= $data['feedback']=='Masalah sudah di selesaikan.' ? 'selected' : '' ?>>
 Masalah sudah di selesaikan.
 </option>
 </select>

<button type="submit">Simpan perubahan</button>
</form>
<center>
<br>
<a href="dashboard_admin.php">kembali ke dashboard</a>

</body>
</html>
`