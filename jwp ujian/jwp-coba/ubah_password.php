<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['update'])) {
    $userid = $_SESSION['userid'];
    $pass_lama = md5($_POST['pass_lama']);
    $pass_baru = md5($_POST['pass_baru']);

    // cek password lama
    $cek = mysqli_query($conn, "SELECT * FROM user 
        WHERE userid='$userid' AND pass='$pass_lama'");

    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($conn, "UPDATE user 
            SET pass='$pass_baru' 
            WHERE userid='$userid'");

        echo "<script>alert('Password berhasil diubah!');</script>";
    } else {
        echo "<script>alert('Password lama salah!');</script>";
    }
}
?>

<h2>Ubah Password</h2>

<form method="POST">
    Password Lama: <input type="password" name="pass_lama"><br><br>
    Password Baru: <input type="password" name="pass_baru"><br><br>

    <button name="update">Ubah Password</button>
</form>