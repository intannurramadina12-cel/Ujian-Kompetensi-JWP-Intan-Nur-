<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Jurusan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#fff0f6;
}

.card{
    border:none;
    border-radius:12px;
}

/* Header tabel baby pink */
.table thead{
    background:#ffb6c1;
    color:#333;
}

/* Baris tabel */
.table tbody tr{
    background:#ffe4ec;
}

/* Hover tabel */
.table tbody tr:hover{
    background:#ffd1dc;
}

/* tombol */
.btn{
    border-radius:8px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h3>Data Jurusan</h3>

<a href="tambah.php" class="btn btn-danger">
+ Tambah Jurusan
</a>

</div>

<table class="table table-bordered table-hover">

<thead>
<tr>
<th width="60">No</th>
<th>Nama Jurusan</th>
<th width="200">Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
$data = mysqli_query($conn, "SELECT * FROM jurusan");

while ($d = mysqli_fetch_assoc($data)) {
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['nama_jurusan'] ?></td>

<td>

<a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus.php?id=<?= $d['id'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>