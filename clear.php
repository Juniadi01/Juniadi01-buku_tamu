<?php
require "config.php";
mysqli_query($koneksi, "TRUNCATE TABLE buku_tamu");
header("Location: data.php");
exit;
