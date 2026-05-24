<?php

include 'auth.php';
require_once 'classes/Siswa.php';

$siswa = new Siswa();
$data = $siswa->tampilSiswa();

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Siswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center">

        <h2>Data Siswa</h2>

        <a
            href="tambah_siswa.php"
            class="btn btn-success"
        >
            + Tambah Siswa
        </a>

    </div>

    <table class="table table-striped table-bordered mt-3">

        <tr>

            <th>ID</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Aksi</th>

        </tr>

        <?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

    <td><?= $row['id']; ?></td>

    <td><?= $row['nama']; ?></td>

    <td><?= $row['kelas']; ?></td>

    <td>

        <a
            href="edit_siswa.php?id=<?= $row['id']; ?>"
            class="btn btn-warning btn-sm"
        >
            Edit
        </a>

        <a
            href="hapus_siswa.php?id=<?= $row['id']; ?>"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin hapus?')"
        >
            Hapus
        </a>

    </td>

</tr>

        <?php } ?>

    </table>

</div>

</body>
</html>