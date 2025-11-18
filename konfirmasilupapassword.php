<?php
session_start();
include('koneksi/koneksi.php');

if (isset($_POST['email']) && isset($_POST['password_baru']) && isset($_POST['konfirmasi'])) {
    $email = $_POST['email'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi'];

    if (empty($email)) {
        header("Location: lupapassword.php?notif=kosong&jenis=Email");
        exit();
    } elseif (empty($password_baru)) {
        header("Location: lupapassword.php?notif=kosong&jenis=Password Baru");
        exit();
    } elseif (empty($konfirmasi)) {
        header("Location: lupapassword.php?notif=kosong&jenis=Konfirmasi Password");
        exit();
    }

    if ($password_baru !== $konfirmasi) {
        header("Location: lupapassword.php?notif=konfirmasisalah");
        exit();
    }

    // Cek apakah email ada dalam database
    $sql = "SELECT id_pengguna FROM user WHERE email = '$email'";
    $query = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        header("Location: lupapassword.php?notif=email_tidak_ditemukan");
        exit();
    }

    // Update password
    $password_baru_md5 = md5($password_baru);
    $sql_update = "UPDATE user SET password = '$password_baru_md5' WHERE email = '$email'";
    mysqli_query($koneksi, $sql_update);

    header("Location: lupapassword.php?notif=berhasil");
    exit();
} else {
    header("Location: lupapassword.php");
    exit();
}
?>
