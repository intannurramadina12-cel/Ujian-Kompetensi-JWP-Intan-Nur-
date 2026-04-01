<?php 
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = $_POST['userid'];
    $pass = $_POST['pass'];

    $query = mysqli_query($conn, "SELECT * FROM user WHERE userid='$user'");
    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($pass, $data['pass'])) {
        $_SESSION['user'] = $data['nama'];
        $_SESSION['userid'] = $data['userid'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body {
    background: linear-gradient(135deg, #ffc0cb, #87cefa);
    height: 100vh;
}

/* Card */
.login-card {
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

/* Input */
.form-control {
    border-radius: 10px;
    padding: 10px;
    transition: 0.3s;
}

.form-control:focus {
    border-color: #ff69b4;
    box-shadow: 0 0 5px rgba(255,105,180,0.4);
}

/* Tombol */
.btn-pink {
    background: linear-gradient(135deg, #ff69b4, #1e90ff);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 10px;
}

.btn-pink:hover {
    opacity: 0.9;
    transform: scale(1.03);
}

/* Judul */
.title {
    color: #ff69b4;
    font-weight: 600;
}

</style>
</head>

<body class="d-flex justify-content-center align-items-center">

<div class="card login-card p-4" style="width: 350px;">
    
    <h3 class="text-center mb-3 title">Login</h3>

    <?php if (isset($error)) { ?>
        <div class="alert alert-danger text-center">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="userid" class="form-control" placeholder="Masukkan Username" required>
        </div>

        <div class="mb-3">
            <label>Kata Sandi</label>
            <input type="password" name="pass" class="form-control" placeholder="Masukkan Kata Sandi" required>
        </div>

        <button type="submit" name="login" class="btn btn-pink w-100">
            Login
        </button>

    </form>
</div>

</body>
</html>