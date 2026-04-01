<?php 
session_start();
include 'koneksi.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['update'])) {
    $userid = $_SESSION['userid'];
    $pass_lama = md5($_POST['pass_lama']);
    $pass_baru = md5($_POST['pass_baru']);

    $cek = mysqli_query($conn, "SELECT * FROM user 
        WHERE userid='$userid' AND pass='$pass_lama'");

    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "UPDATE user 
            SET pass='$pass_baru' 
            WHERE userid='$userid'");

        $pesan = "success";
    } else {
        $pesan = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ubah Password</title>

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

.form-control{
    border-radius:10px;
    padding:10px;
}

.form-control:focus{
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
    color:#ff69b4;
    font-weight:600;
}
</style>

</head>
<body>

<div class="container">

<div class="card mx-auto p-4" style="max-width:400px;">

<h4 class="text-center mb-4 title">Ubah Password</h4>

<?php if ($pesan == "success") { ?>
<div class="alert alert-success text-center">
    Password berhasil diubah!
</div>
<?php } elseif ($pesan == "error") { ?>
<div class="alert alert-danger text-center">
    Password lama salah!
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Password Lama</label>
<input type="password" name="pass_lama" class="form-control" required>
</div>

<div class="mb-4">
<label class="form-label">Password Baru</label>
<input type="password" name="pass_baru" class="form-control" required>
</div>

<div class="d-flex justify-content-between">
<a href="index.php" class="btn btn-secondary">Kembali</a>
<button name="update" class="btn btn-pink">Update</button>
</div>

</form>

</div>

</div>

</body>
</html>