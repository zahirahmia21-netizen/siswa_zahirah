<?php
include '../db/koneksi.php';

$nis = $_POST['nis'];
$nama = $_POST['nama'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

mysqli_query($conn, "INSERT INTO siswa VALUES (
    '',
    '$nis',
    '$nama',
    '$kelas',
    '$jurusan'
)");

header("Location: ../index.php");
?>
