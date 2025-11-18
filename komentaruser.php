<?php
session_start();
include('koneksi/koneksi.php');

// Pastikan user sudah login
if (isset($_SESSION['id_user'])) {
    $id_pengguna = $_SESSION['id_user'];
} else {
    die("Error: Anda harus login dulu!");
}

// Proses simpan komentar
if (isset($_POST['kirim'])) {
    $isi_komentar = mysqli_real_escape_string($koneksi, $_POST['isi_komentar']);
    
    $sql_i = "INSERT INTO `komentar` (`tanggal_komentar`, `isi_komentar`, `id_pengguna`) 
               VALUES (NOW(), '$isi_komentar', '$id_pengguna')";
    
    if (mysqli_query($koneksi, $sql_i)) {
        header("Location: index.php?notif=kirimberhasil");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
