<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db   = "ujikom_jwd";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal!");
}
