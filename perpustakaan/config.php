<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "perpustakaan";
$mysqli = new mysqli ($host, $username, $password, $database);
if ($mysqli->connect_error) {
    die("Koneksi GAGAL BLOK!" . $mysqli->connect_error);
}
?>