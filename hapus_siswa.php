<?php

include 'auth.php';

require_once 'classes/Siswa.php';

$siswa = new Siswa();

$siswa->hapusSiswa($_GET['id']);

header("Location: siswa.php");