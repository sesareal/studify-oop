<?php

include 'auth.php';

?>

<!DOCTYPE html>
<html>
<head>

<title>Home - Studify</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.card{
    transition:0.3s;
}

.card:hover{

    transform:translateY(-5px);

    cursor:pointer;
}

</style>

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="alert alert-success">

        Selamat Datang di Sistem Informasi Akademik Studify

    </div>

    <div class="row">

<div class="col-md-4">

    <a href="siswa.php" class="text-decoration-none">

        <div class="card shadow">

            <div class="card-body text-center">

                <h1>👨‍🎓</h1>

                <h5 class="text-dark">
                    Kelola Data Siswa
                </h5>

            </div>

        </div>

    </a>

</div>

<div class="col-md-4">

    <a href="presensi.php" class="text-decoration-none">

        <div class="card shadow">

            <div class="card-body text-center">

                <h1>📅</h1>

                <h5 class="text-dark">
                    Kelola Presensi
                </h5>

            </div>

        </div>

    </a>

</div>

<div class="col-md-4">

    <a href="nilai.php" class="text-decoration-none">

        <div class="card shadow">

            <div class="card-body text-center">

                <h1>📊</h1>

                <h5 class="text-dark">
                    Kelola Nilai
                </h5>

            </div>

        </div>

    </a>

</div>

    </div>

</div>

</body>
</html>