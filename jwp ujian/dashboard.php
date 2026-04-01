<?php  
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Sistem</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>

body{
    background: linear-gradient(135deg,#ffc0cb,#87cefa);
    min-height:100vh;
}

/* Navbar */
.navbar{
    background: linear-gradient(135deg,#ff69b4,#1e90ff);
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

/* Box utama */
.dashboard-box{
    background:white;
    border-radius:20px;
    padding:30px;
    margin-top:40px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

/* Card menu */
.card{
    border:none;
    border-radius:18px;
    transition:0.3s;
}

.card:hover{
    transform: translateY(-8px);
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

/* Icon */
.icon{
    font-size:45px;
    margin-bottom:10px;
}

/* Tombol custom */
.btn-pink{
    background: linear-gradient(135deg,#ff69b4,#1e90ff);
    color:white;
    border:none;
    border-radius:10px;
}

.btn-pink:hover{
    opacity:0.9;
    transform:scale(1.05);
}

/* Logout */
.btn-logout{
    background: linear-gradient(135deg,#ff4d6d,#1e90ff);
    color:white;
    border:none;
    border-radius:12px;
}

.btn-logout:hover{
    opacity:0.9;
}

</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark">
<div class="container-fluid">

<span class="navbar-brand fw-bold">
🎓 Sistem Akademik
</span>

<span class="text-white">
Halo, <b><?php echo $_SESSION['user']; ?></b>
</span>

</div>
</nav>


<div class="container">

<div class="dashboard-box">

<h3 class="mb-4 text-center text-pink">Dashboard Menu</h3>

<div class="row g-4">

<!-- MAHASISWA -->
<div class="col-md-3">
<div class="card text-center shadow p-3">

<div class="icon text-primary">
<i class="bi bi-people"></i>
</div>

<h5>Mahasiswa</h5>
<p class="text-muted">Kelola data mahasiswa</p>

<a href="mahasiswa/index.php" class="btn btn-pink w-100">
Masuk
</a>

</div>
</div>

<!-- PRODI -->
<div class="col-md-3">
<div class="card text-center shadow p-3">

<div class="icon text-success">
<i class="bi bi-book"></i>
</div>

<h5>Prodi</h5>
<p class="text-muted">Kelola data prodi</p>

<a href="prodi/index.php" class="btn btn-pink w-100">
Masuk
</a>

</div>
</div>

<!-- JURUSAN -->
<div class="col-md-3">
<div class="card text-center shadow p-3">

<div class="icon text-warning">
<i class="bi bi-diagram-3"></i>
</div>

<h5>Jurusan</h5>
<p class="text-muted">Kelola data jurusan</p>

<a href="jurusan/index.php" class="btn btn-pink w-100">
Masuk
</a>

</div>
</div>

<!-- AKUN -->
<div class="col-md-3">
<div class="card text-center shadow p-3">

<div class="icon text-info">
<i class="bi bi-person-gear"></i>
</div>

<h5>Akun</h5>
<p class="text-muted">Ubah kata sandi</p>

<a href="ubah_password.php" class="btn btn-pink w-100">
Ubah
</a>

</div>
</div>

</div>

<!-- LOGOUT -->
<div class="text-center mt-5">
<a href="logout.php" class="btn btn-logout px-5">
<i class="bi bi-box-arrow-right"></i> Logout
</a>
</div>

</div>

</div>

</body>
</html>