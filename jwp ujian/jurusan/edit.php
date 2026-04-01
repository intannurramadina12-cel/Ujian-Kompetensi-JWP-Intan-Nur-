<?php 
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jurusan WHERE id=$id"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];

    mysqli_query($conn, "UPDATE jurusan SET nama_jurusan='$nama' WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Jurusan</title>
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
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            width: 320px;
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

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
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
            transform: scale(1.03);
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Edit Jurusan</h2>

    <form method="POST">
        <label>Nama Jurusan</label>
        <input type="text" name="nama" value="<?= $data['nama_jurusan'] ?>" required>

        <button name="update">Update</button>
    </form>
</div>

</body>
</html>