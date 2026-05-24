<?php

session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "studify"
);

if(!$conn){
    die("Koneksi gagal");
}