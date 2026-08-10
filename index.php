<?php
include "cek_login.php";
include "koneksi.php";
?>
<div style="display: flex; justify-content: space-between; align-items: center;">

    <h2>Data Siswa</h2>

    <div>
        Selamat datang,
        <b><?= $_SESSION['username']; ?></b>

        <a href="logout.php"
           style="
           background:#f44336;
           color:white;
           padding:10px 15px;
           text-decoration:none;
           border-radius:5px;
           margin-left:10px;">
           Logout
        </a>
    </div>

</div>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>

<h2>Data Siswa</h2>

<a href="tambah.php">Tambah Data</a>

<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>NIS</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
$data=mysqli_query($conn,"SELECT * FROM siswa");

while($d=mysqli_fetch_array($data)){
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nis']; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['kelas']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id']; ?>">Edit</a> |
        <a href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>