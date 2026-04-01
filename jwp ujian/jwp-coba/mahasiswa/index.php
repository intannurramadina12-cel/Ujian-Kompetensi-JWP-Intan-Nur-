<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Mahasiswa</h3>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Prodi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $no = 1;
                $data = mysqli_query($conn, "
                    SELECT mahasiswa.*, prodi.nama_prodi 
                    FROM mahasiswa 
                    JOIN prodi ON mahasiswa.prodi_id = prodi.id
                ");

                while ($d = mysqli_fetch_assoc($data)) {
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= $d['nim'] ?></td>
                        <td><?= $d['nama'] ?></td>
                        <td><?= $d['nama_prodi'] ?></td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $d['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin mau hapus data ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>

        </div>
    </div>

    <div class="mt-3">
        <a href="../dashboard.php" class="btn btn-secondary">← Kembali ke Dashboard</a>
    </div>

</div>

</body>
</html>