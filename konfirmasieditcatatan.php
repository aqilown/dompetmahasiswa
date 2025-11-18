<?php
session_start();

include 'koneksi/koneksi.php';

// Aktifkan error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle jika session id_pengguna tidak ada - set default
if (!isset($_SESSION['id_pengguna']) || empty($_SESSION['id_pengguna'])) {
    $_SESSION['id_pengguna'] = 1; // Set ID default, ganti sesuai kebutuhan
}

// Debug: Log semua data yang diterima
error_log("DEBUG - POST data: " . print_r($_POST, true));
error_log("DEBUG - Session id_pengguna: " . $_SESSION['id_pengguna']);

// Cek apakah request adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: catatan.php');
    exit;
}

// Validasi input
if (!isset($_POST['id_catatan']) || !isset($_POST['judul']) || !isset($_POST['isi_catatan'])) {
    error_log("DEBUG - Missing POST parameters");
    header('Location: catatan.php?error=' . urlencode('Data tidak lengkap'));
    exit;
}

$id_catatan = trim($_POST['id_catatan']);
$judul = trim($_POST['judul']);
$isi_catatan = trim($_POST['isi_catatan']);

error_log("DEBUG - Processed data - ID: $id_catatan, Judul: $judul, Isi length: " . strlen($isi_catatan));

// Validasi input tidak kosong
if (empty($id_catatan) || empty($judul) || empty($isi_catatan)) {
    error_log("DEBUG - Empty fields detected");
    header('Location: editcatatan.php?id=' . $id_catatan . '&error=' . urlencode('Semua field harus diisi'));
    exit;
}

// Validasi panjang input
if (strlen($judul) > 255) {
    header('Location: editcatatan.php?id=' . $id_catatan . '&error=' . urlencode('Judul terlalu panjang (maksimal 255 karakter)'));
    exit;
}

if (strlen($isi_catatan) > 10000) {
    header('Location: editcatatan.php?id=' . $id_catatan . '&error=' . urlencode('Isi catatan terlalu panjang (maksimal 10000 karakter)'));
    exit;
}

try {
    // Debug: Cek struktur tabel
    $table_info = $pdo->query("DESCRIBE catatan")->fetchAll(PDO::FETCH_ASSOC);
    error_log("DEBUG - Table structure: " . print_r($table_info, true));
    
    // Cek apakah catatan exists dan milik user yang sedang login
    $check_stmt = $pdo->prepare("
        SELECT id_catatan, id_pengguna FROM catatan 
        WHERE id_catatan = ? AND id_pengguna = ?
    ");
    $check_stmt->execute([$id_catatan, $_SESSION['id_pengguna']]);
    $existing_record = $check_stmt->fetch();
    
    error_log("DEBUG - Existing record: " . print_r($existing_record, true));
    
    if (!$existing_record) {
        error_log("DEBUG - Record not found or access denied");
        header('Location: catatan.php?error=' . urlencode('Catatan tidak ditemukan atau Anda tidak memiliki akses'));
        exit;
    }
    
    // Cek apakah kolom tanggal_edit ada
    $has_tanggal_edit = false;
    foreach ($table_info as $column) {
        if ($column['Field'] === 'tanggal_edit') {
            $has_tanggal_edit = true;
            break;
        }
    }
    
    // Update catatan dengan atau tanpa tanggal_edit
    if ($has_tanggal_edit) {
        $stmt = $pdo->prepare("
            UPDATE catatan 
            SET judul = ?, 
                isi_catatan = ?, 
                tanggal_edit = NOW() 
            WHERE id_catatan = ? AND id_pengguna = ?
        ");
        error_log("DEBUG - Using query with tanggal_edit");
    } else {
        $stmt = $pdo->prepare("
            UPDATE catatan 
            SET judul = ?, 
                isi_catatan = ?
            WHERE id_catatan = ? AND id_pengguna = ?
        ");
        error_log("DEBUG - Using query without tanggal_edit");
    }
    
    $result = $stmt->execute([$judul, $isi_catatan, $id_catatan, $_SESSION['id_pengguna']]);
    
    error_log("DEBUG - Update result: " . ($result ? 'SUCCESS' : 'FAILED'));
    error_log("DEBUG - Affected rows: " . $stmt->rowCount());
    
    if ($result) {
        // Log aktivitas
        error_log("Catatan berhasil diupdate. ID: " . $id_catatan . ", User: " . $_SESSION['id_pengguna']);
        
        // Redirect ke halaman catatan dengan pesan sukses
        header('Location: catatan.php?success=' . urlencode('Catatan berhasil diedit'));
        exit;
    } else {
        // Jika gagal update
        error_log("Gagal mengupdate catatan. ID: " . $id_catatan);
        header('Location: editcatatan.php?id=' . $id_catatan . '&error=' . urlencode('Gagal menyimpan perubahan'));
        exit;
    }
    
} catch(PDOException $e) {
    // Log error detail
    error_log("PDO Error saat mengupdate catatan: " . $e->getMessage());
    error_log("PDO Error Code: " . $e->getCode());
    error_log("PDO Error Info: " . print_r($e->errorInfo, true));
    
    // Tampilkan error detail untuk debugging (HANYA untuk development)
    $error_detail = "Database Error: " . $e->getMessage();
    
    // Cek jika error karena duplicate entry atau constraint
    if ($e->getCode() == '23000') {
        $error_message = 'Terjadi konflik data. Silakan coba lagi.';
    } else {
        $error_message = 'Terjadi kesalahan sistem. Detail: ' . $error_detail;
    }
    
    header('Location: editcatatan.php?id=' . $id_catatan . '&error=' . urlencode($error_message));
    exit;
    
} catch(Exception $e) {
    // Log error umum
    error_log("Error umum saat mengupdate catatan: " . $e->getMessage());
    error_log("Exception trace: " . $e->getTraceAsString());
    
    $error_message = 'Terjadi kesalahan. Detail: ' . $e->getMessage();
    header('Location: editcatatan.php?id=' . $id_catatan . '&error=' . urlencode($error_message));
    exit;
}
?>