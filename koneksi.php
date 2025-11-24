<?php
$host = "localhost";
$user = "root";       // sesuaikan username mysql-mu
$pass = "";           // kosong kalau pakai XAMPP default
$db   = "simbadag";   // nama database yang sudah kamu buat

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
