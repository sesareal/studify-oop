<?php

include 'auth.php';

require_once 'classes/Presensi.php';
require_once 'classes/Siswa.php';

$siswa = new Siswa();

$dataSiswa = $siswa->tampilSiswa();

if(isset($_POST['submit'])){

    $presensi = new Presensi();

    $presensi->setIdSiswa($_POST['id_siswa']);
    $presensi->setTanggal($_POST['tanggal']);
    $presensi->setStatus($_POST['status']);

    $presensi->tambahPresensi();

    header("Location: presensi.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Presensi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card shadow">

<div class="card-body">

<h3>Tambah Presensi</h3>

<form method="POST">

<select
    name="id_siswa"
    class="form-control mb-3"
    required
>

<option value="">
    Pilih Siswa
</option>

<?php while($row=mysqli_fetch_assoc($dataSiswa)){ ?>

<option value="<?= $row['id']; ?>">

    <?= $row['nama']; ?>

</option>

<?php } ?>

</select>

<input
    type="date"
    name="tanggal"
    class="form-control mb-3"
    required
>

<select
    name="status"
    class="form-control mb-3"
>

<option>Hadir</option>
<option>Izin</option>
<option>Sakit</option>

</select>

<button
    name="submit"
    class="btn btn-primary"
>
    Simpan
</button>

</form>

</div>
</div>
</div>

</body>
</html>