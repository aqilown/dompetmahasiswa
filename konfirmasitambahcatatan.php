<?php
// konfirmasitambahcatatan.php - Process add record
session_start();

include_once 'koneksi/koneksi.php';

// Aktifkan error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fungsi untuk menulis log
function writeLog($message) {
    $logFile = __DIR__ . '/debug.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

writeLog("Script started");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    writeLog("POST data received: " . print_r($_POST, true));
    
    try {
        // Validasi input
        if (empty($_POST['judul']) || empty($_POST['isi_catatan'])) {
            throw new Exception("Judul dan isi catatan harus diisi");
        }

        // Ambil dan bersihkan data dari form
        $judul = trim($_POST['judul']);
        $isi_catatan = trim($_POST['isi_catatan']);
        $id_pengguna = $_SESSION['id_pengguna'];
        
        writeLog("Processed data - judul: $judul, isi_catatan: $isi_catatan, id_pengguna: $id_pengguna");

        // Cek koneksi database
        if (!$pdo) {
            throw new Exception("Koneksi database tidak tersedia");
        }
        
        writeLog("Database connection verified");

        // Query yang sesuai dengan struktur database yang baru (sudah ada kolom judul)
        $query = "INSERT INTO catatan (judul, id_pengguna, tanggal_catatan, isi_catatan) VALUES (?, ?, NOW(), ?)";
        writeLog("Preparing query: $query");
        
        // Siapkan dan jalankan query
        $stmt = $pdo->prepare($query);
        if (!$stmt) {
            throw new Exception("Gagal mempersiapkan query: " . print_r($pdo->errorInfo(), true));
        }
        
        // Eksekusi query dengan data yang benar
        $result = $stmt->execute([$judul, $id_pengguna, $isi_catatan]);
        if (!$result) {
            throw new Exception("Gagal mengeksekusi query: " . print_r($stmt->errorInfo(), true));
        }

        $lastId = $pdo->lastInsertId();
        writeLog("Data berhasil disimpan dengan ID: $lastId");

        // Verifikasi data tersimpan
        $verify = $pdo->query("SELECT * FROM catatan WHERE id_catatan = $lastId");
        $savedData = $verify->fetch(PDO::FETCH_ASSOC);
        writeLog("Verifikasi data tersimpan: " . print_r($savedData, true));

        // Redirect ke halaman catatan dengan pesan sukses
        writeLog("Redirecting to catatan.php with success message");
        header("Location: catatan.php?success=Catatan berhasil ditambahkan");
        exit;
        
    } catch(Exception $e) {
        writeLog("Error occurred: " . $e->getMessage());
        // Redirect kembali ke form dengan pesan error
        header("Location: tambahcatatan.php?error=" . urlencode($e->getMessage()));
        exit;
    }
} else {
    writeLog("Non-POST request received");
    // Jika bukan method POST, redirect ke halaman tambah catatan
    header("Location: tambahcatatan.php");
    exit;
}
?>