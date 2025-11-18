<?php
session_start();
include('koneksi/koneksi.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi_tips = mysqli_real_escape_string($koneksi, $_POST['isi_tips']);

    if (!empty($judul) && !empty($isi_tips)) {
        $sql = "INSERT INTO tips (judul, isi_tips) VALUES ('$judul', '$isi_tips')";
        $query = mysqli_query($koneksi, $sql);

        if ($query) {
            header("Location: isitips.php?tambah=success");
            exit;
        } else {
            echo "Gagal menyimpan tips. Error: " . mysqli_error($koneksi);
        }
    } else {
        echo "Semua field harus diisi!";
    }
} else {
    echo "Akses tidak valid!";
}
?>
