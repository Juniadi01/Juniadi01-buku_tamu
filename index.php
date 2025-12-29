<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Buku Tamu</h4>
                </div>

                <div class="card-body">
                    <form action="proses.php" method="post">

                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Pesan</label>
                            <textarea name="pesan" class="form-control" required></textarea>
                        </div>

                        <button class="btn btn-primary w-100">Kirim</button>
                        <a href="data.php" class="btn btn-secondary w-100 mt-2">Lihat Daftar Tamu</a>

                    </form>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
