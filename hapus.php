<?php
require "config.php";

$id = $_GET["id"];
$stmt = mysqli_prepare($koneksi, "DELETE FROM buku_tamu WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: data.php");
exit;
