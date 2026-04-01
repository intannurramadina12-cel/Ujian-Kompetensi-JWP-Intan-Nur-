<?php 
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $tgl_lahir = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];
    $agama = $_POST['agama'];
    $kelamin = $_POST['kelamin'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $prodi = $_POST['prodi'];

    mysqli_query($conn, "INSERT INTO mahasiswa 
    (nim, nama, tgl_lahir, alamat, agama, kelamin, no_hp, email, prodi_id) 
    VALUES 
    ('$nim','$nama','$tgl_lahir','$alamat','$agama','$kelamin','$no_hp','$email','$prodi')");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#ffc0cb,#98fb98);
    min-height:100vh;
    display:flex;
    align-items:center;
}

.card{
    border:none;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.form-control, .form-select{
    border-radius:10px;
    padding:10px;
    transition:0.3s;
}

.form-control:focus, .form-select:focus{
    border-color:#ff69b4;
    box-shadow:0 0 5px rgba(255,105,180,0.4);
}

.btn{
    border-radius:10px;
}

.btn-pink{
    background: linear-gradient(135deg,#ff69b4,#32cd32);
    color:white;
    border:none;
}

.btn-pink:hover{
    opacity:0.9;
    transform:scale(1.03);
}

.title{
    font-weight:600;
    color:#ff69b4;
}
</style>

</head>
<body>

<div class="container">

<div class="card mx-auto p-4" style="max-width:500px;">

<h4 class="text-center mb-4 title">Tambah Mahasiswa</h4>

<form method="POST">

<div class="mb-3">
<label class="form-label">NIM</label>
<input type="text" name="nim" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Tanggal Lahir</label>
<input type="date" name="tgl_lahir" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Alamat</label>
<input type="text" name="alamat" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Agama</label>
<input type="text" name="agama" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Jenis Kelamin</label>
<select name="kelamin" class="form-select" required>
    <option value="">-- Pilih --</option>
    <option value="Laki-laki">Laki-laki</option>
    <option value="Perempuan">Perempuan</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">No HP</label>
<input type="text" name="no_hp" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-4">
<label class="form-label">Prodi</label>
<select name="prodi" class="form-select" required>
<option value="">-- Pilih Prodi --</option>
<?php
$p = mysqli_query($conn, "SELECT * FROM prodi");
while ($pr = mysqli_fetch_assoc($p)) {
    echo "<option value='$pr[id]'>$pr[nama_prodi]</option>";
}
?>
</select>
</div>

<div class="d-flex justify-content-between">
<a href="index.php" class="btn btn-secondary">Kembali</a>
<button type="submit" name="simpan" class="btn btn-pink">Simpan</button>
</div>

</form>

</div>

</div>

</body>
</html>