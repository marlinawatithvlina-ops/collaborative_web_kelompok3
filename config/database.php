<?php
$host = "localhost";
$user = "root";
$pass = ""; // kosongkan jika XAMPP default
$db   = "db_collan_kelompok3";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");