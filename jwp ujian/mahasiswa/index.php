<?php 
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background-color:#ffe4ec; /* baby pink */
}
</style>

</head>
<body>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
<h3>Data Mahasiswa</h3>

<a href="tambah.php" class="btn btn-primary">
+ Tambah Data
</a>
</div>

<div class="card shadow">
<div class="card-body">

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark">
<tr class="text-center">
<th>No</th>
<th>NIM</th>
<th>Nama</th>
<th>Tgl Lahir</th>
<th>Alamat</th>
<th>Agama</th>
<th>Kelamin</th>
<th>No HP</th>
<th>Email</th>
<th>Prodi</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$data = mysqli_query($conn,"
SELECT mahasiswa.*, prodi.nama_prodi
FROM mahasiswa
JOIN prodi ON mahasiswa.id_prodi = prodi.id
");

while($d = mysqli_fetch_assoc($data)){
?>

<tr>

<td class="text-center"><?= $no++ ?></td>
<td><?= $d['nim'] ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['tgl_lahir'] ?></td>
<td><?= $d['alamat'] ?></td>
<td><?= $d['agama'] ?></td>
<td><?= $d['kelamin'] ?></td>
<td><?= $d['no_hp'] ?></td>
<td><?= $d['email'] ?></td>
<td><?= $d['nama_prodi'] ?></td>

<td>

<div class="d-flex justify-content-center gap-2">

<a href="edit.php?nim=<?= $d['nim'] ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus.php?nim=<?= $d['nim'] ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin mau hapus data ini?')">
Hapus
</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

<div class="mt-3">
<a href="../dashboard.php" class="btn btn-secondary">
← Kembali ke Dashboard
</a>
</div>

</div>

</body>
</html>