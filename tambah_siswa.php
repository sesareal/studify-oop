<?php

include 'auth.php';

require_once 'classes/Siswa.php';

if(isset($_POST['submit'])){

    $siswa = new Siswa();

    $siswa->setNama($_POST['nama']);
    $siswa->setKelas($_POST['kelas']);

    $siswa->tambahSiswa();

    header("Location: siswa.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Siswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-body">

            <h3>Tambah Siswa</h3>

            <form method="POST">

                <div class="mb-3">

                    <label>Nama</label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label>Kelas</label>

                    <input
                        type="text"
                        name="kelas"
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