<?php 
//mengaktifkan session pada php
SESSION_START();

//MENGHUBUNGKAN PHP DENGAN KONEKSI DATABASE
include 'config.php';

//MENANGKAP DATA YANG DIKIRIM DARI FORM LOGIN
$pengguna = $_POST['pengguna'];
$sandi = $_POST['sandi'];

//MENYELEKSI DATA USER DENGAN USERNAME DAN PASSWORD YANG SESUAI
$login = mysqli_query($mysqli, "SELECT*FROM users WHERE pengguna = '$pengguna' AND sandi='$sandi' " );
//MENGHITUNG JUMLAH DATA YANG DITEMUKAN
$cek = mysqli_num_rows($login);

//CEK APAKAH USERNAME DAN PASSWORD DITEMUKAN PADA DATABASE
if($cek > 0 ){

    $data = mysqli_fetch_assoc($login);

    //CEK JIKA USER LOGIN SEBAGAI ADMIN
    if($data['level']=="admin"){

        //BUAT SESSION LOGIN DAN USERNAME
        $_SESSION['pengguna'] = $pengguna;
        $_SESSION['level'] = "admin";
        //ALIHKAN KE HALAMAN DASHBOARD ADMIN
        header ("location:dashboard.php");

        //CEK JIKA USER LOGIN SEBAGAI MAHASISWA
    }else if ($data['level'] == "anggota"){
        //BUAT SESSION LOGIN DAN USERNAME
        $_SESSION['pengguna'] = $pengguna;
        $_SESSION['level'] = "anggota";
        //ALIHKAN KE HALAMAN DASHBOARD ADMIN
        header ("location:user_buku.php");
    }else {
        //ALIHKAN KE HALAMAN LOGIN KEMBALI
        header("location:index.php?pesan=gagal");
    }
}else {
    header("location:index.php?pesan=gagal");
}

?>