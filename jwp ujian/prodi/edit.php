<?php 
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM prodi WHERE id=$id"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn, "UPDATE prodi SET 
        nama_prodi='$nama',
        jurusan_id='$jurusan'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Prodi</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #ffc0cb, #98fb98);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #ff69b4;
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 5px rgba(255,105,180,0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #ff69b4, #32cd32);
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Edit Prodi</h2>

    <form method="POST">
        <label>Nama Prodi</label>
        <input type="text" name="nama" value="<?= $data['nama_prodi'] ?>" required>

        <label>Jurusan</label>
        <select name="jurusan">
            <?php
            $j = mysqli_query($conn, "SELECT * FROM jurusan");
            while ($jr = mysqli_fetch_assoc($j)) {
                $selected = ($jr['id'] == $data['jurusan_id']) ? "selected" : "";
                echo "<option value='$jr[id]' $selected>$jr[nama_jurusan]</option>";
            }
            ?>
        </select>

        <button name="update">Update</button>
    </form>
</div>

</body>
</html>