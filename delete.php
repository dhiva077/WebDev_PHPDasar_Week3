<?php
include 'koneksi.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: ID tidak ditemukan. <a href='menampilkan.php'>Kembali</a>");
}

$id = (int) $_GET['id'];

// Ambil data foto dulu
$result = mysqli_query($conn, "SELECT foto FROM MeowAdult WHERE id=$id");
if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    $foto = $data['foto'];
    if (!empty($foto) && file_exists("img/" . $foto)) {
        unlink("img/" . $foto);
    }
}

// Hapus data dari database
$sql = "DELETE FROM MeowAdult WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: menampilkan.php");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
