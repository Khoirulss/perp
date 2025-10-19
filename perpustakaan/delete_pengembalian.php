<?php
include 'config.php';
$kd_pinjam = $_GET['kd_pinjam'];

$result = mysqli_query($mysqli, "DELETE FROM peminjaman WHERE kd_pinjam = $kd_pinjam");

header("Location: pengembalian.php");
?>