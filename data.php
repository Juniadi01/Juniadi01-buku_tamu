<?php
require "config.php";
$data = mysqli_query($koneksi, "SELECT * FROM buku_tamu ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="mb-3">Daftar Tamu</h3>

    <table class="table table-bordered table-striped">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Pesan</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row["nama"]) ?></td>
            <td><?= htmlspecialchars($row["email"]) ?></td>
            <td><?= htmlspecialchars($row["pesan"]) ?></td>
            <td>
                <a href="hapus.php?id=<?= $row["id"] ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a href="clear.php" class="btn btn-warning" onclick="return confirm('Hapus semua data?')">Clear</a>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

</body>
</html>
