<?php
$host = 'localhost';
$user = 'root';
$pass = 'root';
$db   = 'perpustakaan';
$port = 8889;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die('<p style="color:red;font-family:Arial;padding:20px">
        Koneksi gagal: ' . mysqli_connect_error() . '
    </p>');
}

mysqli_set_charset($conn, 'utf8');
?>