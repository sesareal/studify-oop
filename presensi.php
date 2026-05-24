<?php

include 'auth.php';

require_once 'classes/Presensi.php';

$presensi = new Presensi();

$data = $presensi->tampilPresensi();

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Presensi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between">

        <h2>Data Presensi</h2>

        <a
            href="tambah_presensi.php"
            class="btn btn-success"
        >
            + Tambah Presensi
        </a>

    </div>

    <table class="table table-striped table-bordered mt-3">

        <tr>

            <th>Nama</th>
            <th>Tanggal</th>
            <th>Status</th>

        </tr>

        <?php while($row=mysqli_fetch_assoc($data)){ ?>

        <tr>

            <td><?= $row['nama']; ?></td>

            <td><?= $row['tanggal']; ?></td>

            <td><?= $row['status']; ?></td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>