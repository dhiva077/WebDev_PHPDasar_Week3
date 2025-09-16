<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "phpdasar";


$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
echo "Koneksi berhasil";
?>