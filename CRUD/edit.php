<?php
include '../db/koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>

<h2>Edit Data Siswa</h2>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    NIS <br>
    <input type="text" name="nis" value="<?= $row['nis'] ?>"><br><br>

    Nama <br>
    <input type="text" name="nama" value="<?= $row['nama'] ?>"><br><br>

    Kelas <br>
    <input type="text" name="kelas" value="<?= $row['kelas'] ?>"><br><br>

    Jurusan <br>
    <input type="text" name="jurusan" value="<?= $row['jurusan'] ?>"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
