<?php include '../koneksi.php'; ?>

<h2>Data Prodi</h2>
<a href="tambah.php">+ Tambah</a><br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama Prodi</th>
    <th>Jurusan</th>
    <th>Aksi</th>
</tr>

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
        <a href=\"edit.php?id=<?= $d['id'] ?>\">Edit</a> |
        <a href=\"hapus.php?id=<?= $d['id'] ?>\">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>