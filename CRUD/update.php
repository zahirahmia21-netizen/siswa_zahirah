<?php
include '../db/koneksi.php';

$id = $_POST['id'];
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

mysqli_query($conn, "UPDATE siswa SET
    nis='$nis',
    nama='$nama',
    kelas='$kelas',
    jurusan='$jurusan'
WHERE id='$id'");

header("Location: ../index.php");
?>
