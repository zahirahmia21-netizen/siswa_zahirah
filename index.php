<?php
include './db/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>

<h2>Tambah Data Siswa</h2>

<form action="./CRUD/simpan.php" method="post">
    NIS <br>
    <input type="text" name="nis" required><br><br>

    Nama <br>
    <input type="text" name="nama" required><br><br>

    Kelas <br>
    <input type="text" name="kelas" required><br><br>

    Jurusan <br>
    <input type="text" name="jurusan" required><br><br>

    <button type="submit">Simpan</button>
</form>

<hr>

<h2>Data Siswa</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($row = mysqli_fetch_assoc($data)) : ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nis'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['kelas'] ?></td>
        <td><?= $row['jurusan'] ?></td>
        <td>
            <a href="./CRUD/edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="./CRUD/hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>
