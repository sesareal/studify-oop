<?php

include 'auth.php';

require_once 'classes/Siswa.php';

$siswa = new Siswa();

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    $siswa->getSiswaById($id)
);

if(isset($_POST['submit'])){

    $siswa->setNama($_POST['nama']);
    $siswa->setKelas($_POST['kelas']);

    $siswa->updateSiswa($id);

    header("Location: siswa.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Siswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card shadow">

<div class="card-body">

<h3>Edit Siswa</h3>

<form method="POST">

<div class="mb-3">

<label>Nama</label>

<input
    type="text"
    name="nama"
    class="form-control"
    value="<?= $data['nama']; ?>"
>

</div>

<div class="mb-3">

<label>Kelas</label>

<input
    type="text"
    name="kelas"
    class="form-control"
    value="<?= $data['kelas']; ?>"
>

</div>

<button
    name="submit"
    class="btn btn-primary"
>
    Update
</button>

</form>

</div>

</div>

</div>

</body>
</html>