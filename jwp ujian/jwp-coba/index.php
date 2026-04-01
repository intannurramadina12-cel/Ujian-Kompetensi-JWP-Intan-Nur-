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
    } else {
        $error = "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #FBD9E5, #FBF4EB);
            height: 100vh;
        }
        .login-card {
            border-radius: 15px;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center">

<div class="card login-card shadow p-4" style="width: 350px;">
    <h3 class="text-center mb-3">Login</h3>

    <?php if (isset($error)) { ?>
        <div class="alert alert-danger text-center">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
            <label>User ID</label>
            <input type="text" name="userid" class="form-control" placeholder="Masukkan User ID" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="pass" class="form-control" placeholder="Masukkan Password" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">
            Login
        </button>
    </form>
</div>

</body>
</html>