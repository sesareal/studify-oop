<?php

include 'auth.php';

require_once 'classes/Nilai.php';

$nilai = new Nilai();

$data = $nilai->tampilNilai();

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Nilai</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between">

        <h2>Data Nilai</h2>

        <a
            href="tambah_nilai.php"
            class="btn btn-success"
        >
            + Tambah Nilai
        </a>

    </div>

    <table class="table table-striped table-bordered mt-3">

        <tr>

            <th>Nama</th>
            <th>UH1</th>
            <th>UH2</th>
            <th>UH3</th>
            <th>UTS</th>
            <th>UAS</th>
            <th>Rata-rata</th>

        </tr>

        <?php while($row = mysqli_fetch_assoc($data)){ ?>

        <?php

        $rata =
        (
            $row['uh1'] +
            $row['uh2'] +
            $row['uh3'] +
            $row['uts'] +
            $row['uas']
        ) / 5;

        ?>

        <tr>

            <td><?= $row['nama']; ?></td>

            <td><?= $row['uh1']; ?></td>

            <td><?= $row['uh2']; ?></td>

            <td><?= $row['uh3']; ?></td>

            <td><?= $row['uts']; ?></td>

            <td><?= $row['uas']; ?></td>

            <td>

                <?= number_format($rata,2); ?>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>