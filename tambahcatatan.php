<?php
// tambahcatatan.php - Add record page (FIXED)
session_start();

// Debug: Cek session
error_log("Session data: " . print_r($_SESSION, true));


include 'koneksi/koneksi.php';

// Aktifkan error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Proses form jika ada POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validasi input
        if (empty(trim($_POST['judul'])) || empty(trim($_POST['isi_catatan']))) {
            throw new Exception("Judul dan isi catatan harus diisi");
        }

        $judul = trim($_POST['judul']);
        $isi_catatan = trim($_POST['isi_catatan']);
        $id_pengguna = $_SESSION['id_pengguna'];
        
        // Debug: Log data yang akan disimpan
        error_log("Data yang akan disimpan - Judul: $judul, ID Pengguna: $id_pengguna");
        
        // Validasi apakah user exists
        $checkUser = $pdo->prepare("SELECT id_pengguna FROM user WHERE id_pengguna = ?");
        $checkUser->execute([$id_pengguna]);
        if (!$checkUser->fetch()) {
            throw new Exception("User tidak ditemukan. Silakan login ulang.");
        }
        
        // Insert ke database dengan id_pengguna
        $stmt = $pdo->prepare("INSERT INTO catatan (judul, id_pengguna, tanggal_catatan, isi_catatan) VALUES (?, ?, NOW(), ?)");
        $result = $stmt->execute([$judul, $id_pengguna, $isi_catatan]);
        
        if ($result) {
            $lastId = $pdo->lastInsertId();
            error_log("Catatan berhasil disimpan dengan ID: $lastId");
            
            // Redirect dengan pesan sukses
            header("Location: catatan.php?success=" . urlencode("Catatan berhasil ditambahkan"));
            exit;
        } else {
            throw new Exception("Gagal menyimpan catatan: " . print_r($stmt->errorInfo(), true));
        }
        
    } catch(Exception $e) {
        error_log("Error: " . $e->getMessage());
        $error_message = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Catatan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #40B59F;
            min-height: 100vh;
        }

        .header {
            background-color: #40B59F;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .header h1 {
            text-align: center;
            flex-grow: 1;
            font-size: 20px;
            margin-right: 40px;
        }

        .back-btn {
            color: white;
            text-decoration: none;
            font-size: 24px;
            padding: 5px;
        }

        .save-btn {
            color: white;
            text-decoration: none;
            font-size: 24px;
            padding: 5px;
            background: none;
            border: none;
            cursor: pointer;
        }

        .content {
            margin-top: 60px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.1);
            min-height: calc(100vh - 60px);
            border-radius: 20px 20px 0 0;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        input[type="text"],
        textarea {
            background-color: #E8E8E8;
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-size: 16px;
            width: 100%;
            margin-top: 5px;
        }

        textarea {
            height: 200px;
            resize: none;
        }

        .title {
            color: white;
            font-size: 16px;
            margin-bottom: 20px;
            text-align: center;
        }

        .error-message {
            background-color: #ff4444;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }

        .success-message {
            background-color: #40B59F;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }

        .debug-info {
            background-color: #333;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 12px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <form method="POST" onsubmit="return validateForm()">
        <div class="header">
            <a href="catatan.php" class="back-btn">←</a>
            <h1>catatan</h1>
            <button type="submit" class="save-btn">✓</button>
        </div>

        <div class="content">
            <div class="title">Tambah catatan</div>
            
            <!-- Debug Info -->
            
            <?php if (isset($error_message)): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>
            
            <div class="form-group">
                <input type="text" name="judul" id="judul" placeholder="judul" required 
                       value="<?php echo isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : ''; ?>">
            </div>
            <div class="form-group">
                <textarea name="isi_catatan" id="isi_catatan" placeholder="Tulis sesuatu..." required><?php echo isset($_POST['isi_catatan']) ? htmlspecialchars($_POST['isi_catatan']) : ''; ?></textarea>
            </div>
        </div>
    </form>

    <script>
        function validateForm() {
            var judul = document.getElementById('judul').value.trim();
            var isi = document.getElementById('isi_catatan').value.trim();
            
            if (judul === '' || isi === '') {
                alert('Judul dan isi catatan harus diisi!');
                return false;
            }
            
            if (judul.length > 255) {
                alert('Judul terlalu panjang! Maksimal 255 karakter.');
                return false;
            }
            
            return true;
        }

        // Auto-resize textarea
        document.getElementById('isi_catatan').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    </script>
</body>
</html>