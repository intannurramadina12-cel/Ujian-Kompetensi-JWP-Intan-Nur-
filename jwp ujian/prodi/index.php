<?php include '../koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#ffe4ec; /* baby pink */
}

.card{
    border:none;
    border-radius:10px;
}

.table th{
    background:#ff8fab; /* pink header */
    color:white;
}

.btn{
    border-radius:8px;
}
</style>

</head>
<body>

<div class="container mt-5">

<div class="card shadow p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
<h3>Data Program Studi</h3>

<a href="tambah.php" class="btn btn-primary">
+ Tambah Prodi
</a>
</div>

<table class="table table-bordered table-striped table-hover">

<thead>
<tr>
<th>No</th>
<th>Nama Prodi</th>
<th>Jurusan</th>
<th width="200">Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;
$data = mysqli_query($conn, "
SELECT prodi.*, jurusan.nama_jurusan 
FROM prodi 
JOIN jurusan ON prodi.jurusan_id = jurusan.id
");

while ($d = mysqli_fetch_assoc($data)) {
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['nama_prodi'] ?></td>

<td><?= $d['nama_jurusan'] ?></td>

<td>

<a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus.php?id=<?= $d['id'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data?')">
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