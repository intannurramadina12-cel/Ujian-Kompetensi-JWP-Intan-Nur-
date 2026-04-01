<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../koneksi.php';

// ambil nim dari URL
$nim = isset($_GET['nim']) ? $_GET['nim'] : '';

if (!$nim) {
    die("NIM tidak ditemukan di URL!");
}

// ambil data
$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");

if (!$query) {
    die("Query Error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan!");
}

// proses update
if (isset($_POST['update'])) {

    $nim_baru   = $_POST['nim'];
    $nama       = $_POST['nama'];
    $tgl_lahir  = $_POST['tgl_lahir'];
    $alamat     = $_POST['alamat'];
    $agama      = $_POST['agama'];
    $kelamin    = $_POST['kelamin'];
    $no_hp      = $_POST['no_hp'];
    $email      = $_POST['email'];
    $prodi      = $_POST['prodi'];

    $update = mysqli_query($conn, "UPDATE mahasiswa SET 
        nim='$nim_baru',
        nama='$nama',
        tgl_lahir='$tgl_lahir',
        alamat='$alamat',
        agama='$agama',
        kelamin='$kelamin',
        no_hp='$no_hp',
        email='$email',
        prodi_id='$prodi'
        WHERE nim='$nim'");

    if (!$update) {
        die("Update Error: " . mysqli_error($conn));
    }

    // 🔥 penting: update nim lama jadi nim baru
    $nim = $nim_baru;

    header("Location: index.php");
    exit;
}
?>