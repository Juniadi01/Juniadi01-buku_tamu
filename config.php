<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "buku_tamu_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal");
}
