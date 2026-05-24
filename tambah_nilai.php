<?php

include 'auth.php';

require_once 'classes/Nilai.php';
require_once 'classes/Siswa.php';

$siswa = new Siswa();

$dataSiswa = $siswa->tampilSiswa();

if(isset($_POST['submit'])){

    $nilai = new Nilai();

    $nilai->setIdSiswa($_POST['id_siswa']);
    $nilai->setUh1($_POST['uh1']);
    $nilai->setUh2($_POST['uh2']);
    $nilai->setUh3($_POST['uh3']);
    $nilai->setUts($_POST['uts']);
    $nilai->setUas($_POST['uas']);

    $nilai->tambahNilai();

    header("Location: nilai.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Nilai</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card shadow">

<div class="card-body">

<h3>Tambah Nilai</h3>

<form method="POST">

<div class="mb-3">

<label>Siswa</label>

<select
    name="id_siswa"
    class="form-control"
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

</div>

<div class="mb-3">

<label>UH 1</label>

<input
    type="number"
    name="uh1"
    class="form-control"
    required
>

</div>

<div class="mb-3">

<label>UH 2</label>

<input
    type="number"
    name="uh2"
    class="form-control"
    required
>

</div>

<div class="mb-3">

<label>UH 3</label>

<input
    type="number"
    name="uh3"
    class="form-control"
    required
>

</div>

<div class="mb-3">

<label>UTS</label>

<input
    type="number"
    name="uts"
    class="form-control"
    required
>

</div>

<div class="mb-3">

<label>UAS</label>

<input
    type="number"
    name="uas"
    class="form-control"
    required
>

</div>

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