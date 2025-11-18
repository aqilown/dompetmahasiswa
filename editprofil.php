<?php
session_start();
include("koneksi/koneksi.php");

if (!isset($_SESSION['id_user'])) {
  header("Location: login.php");
  exit();
}

$id_user = intval($_SESSION['id_user']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);

$sql = "UPDATE user SET nama_lengkap='$nama', username='$username', email='$email' WHERE id_pengguna=$id_user";
if (mysqli_query($koneksi, $sql)) {
  header("Location: profil.php?update=success");
  exit();
} else {
  echo "Gagal update: " . mysqli_error($koneksi);
}
?>
