<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$nama  = trim($_POST["nama"]);
$email = trim($_POST["email"]);
$pesan = trim($_POST["pesan"]);

$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO buku_tamu (nama, email, pesan) VALUES (?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $pesan);
mysqli_stmt_execute($stmt);

header("Location: data.php");
exit;
