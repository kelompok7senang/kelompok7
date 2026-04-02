<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'siswa'){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Kirim aspirasi</title>
        <link rel="stylesheet" href="style_custom.css">
    </head>
    <body>
<center>

<h2>Form aspirasi sarana sekolah</h2>

<form action="proses_simpan.php" method="post" enctype="multipart/form-data">
    <label>kategori</label>
    <select name="kategori" required>
     <option value="" disabled selected>--pilih kategori--</option>
        <option value="Sarana Kelas">Sarana Kelas</option>
        <option value="laboratorium">laboratorium</option>
    <option value="perpustakaan">perpustakaan</option>
        <option value="toilet">toilet</option>
        <option value="lapangan">lapangan</option>
        <option value="keamanan">keamanan</option>
        <option value="lainya">lainya</option>
    </select>

    <label>barang</label>
    <select name="barang" required>
        <option value="" disabled selected>--pilih barang--</option>
        <option value="kursi">kursi</option>
    <option value="meja">meja</option>
        <option value="papan tulis">papan tulis</option>
        <option value="lcd proyektor">lcd proyektor</option>
 <option value="komputer">komputer</option>
        <option value="pintu">pintu</option>
        <option value="jendela">jendela</option>
        <option value="lampu">lampu</option>
   <option value="keran air">keran air</option>
        <option value="toilet">toilet</option>
        <option value="lainya">lainya</option>
    </select>

    <label>Keterangan</label>
    <select name="judul" required>
        <option value="" disabled selected>--pilih keterangan--</option>
           <option value="rusak">rusak</option>
        <option value="mampet">mampet</option>
        <option value="bocor">bocor</option>
        <option value="tidak berfungsi">tidak berfungsi</option>
        <option value="kotor">kotor</option>
        <option value="hilang">hilang</option>
        <option value="lainya">lainya</option>
    </select>

    <label>isi aspirasi</label>
         <textarea name="isi" required></textarea>
 
       <label>upload foto kerusakan</label>
       <input type="file" name="foto" accept="image/*">
   
      <button type="submit">kirim aspirasi</button>
</form>

<br>
<a href="dashboard_siswa.php">kembali ke Dashboard</a>

</center>
    </body>
</html>
