<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nis=$_POST['nis'];
    $nama=$_POST['nama'];
    $kelas=$_POST['kelas'];

    mysqli_query($conn,"INSERT INTO siswa(nis,nama,kelas)
    VALUES('$nis','$nama','$kelas')");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Data</title>
</head>
<body>

<h2>Tambah Data</h2>

<form method="POST">

NIS <br>
<input type="text" name="nis"><br><br>

Nama <br>
<input type="text" name="nama"><br><br>

Kelas <br>
<input type="text" name="kelas"><br><br>

<button type="submit" name="simpan">Simpan</button>

</form>

</body>
</html>