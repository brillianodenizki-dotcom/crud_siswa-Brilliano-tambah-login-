<?php
include "cek_login.php";
include "koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM siswa WHERE id='$id'");
$d=mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nis=$_POST['nis'];
    $nama=$_POST['nama'];
    $kelas=$_POST['kelas'];

    mysqli_query($conn,"UPDATE siswa SET
    nis='$nis',
    nama='$nama',
    kelas='$kelas'
    WHERE id='$id'");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>
</head>
<body>

<h2>Edit Data</h2>

<form method="POST">

NIS <br>
<input type="text" name="nis" value="<?= $d['nis']; ?>"><br><br>

Nama <br>
<input type="text" name="nama" value="<?= $d['nama']; ?>"><br><br>

Kelas <br>
<input type="text" name="kelas" value="<?= $d['kelas']; ?>"><br><br>

<button type="submit" name="update">Update</button>

</form>

</body>
</html>