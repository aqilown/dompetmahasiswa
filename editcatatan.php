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

// Ambil ID catatan dari parameter URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: catatan.php');
    exit;
}

$id_catatan = $_GET['id'];

try {
    // Ambil data catatan berdasarkan ID dan pastikan milik user yang sedang login
    $stmt = $pdo->prepare("
        SELECT * FROM catatan 
        WHERE id_catatan = ? AND id_pengguna = ?
    ");
    $stmt->execute([$id_catatan, $_SESSION['id_pengguna']]);
    $catatan = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$catatan) {
        header('Location: catatan.php');
        exit;
    }
    
} catch(PDOException $e) {
    error_log("Error saat mengambil data catatan: " . $e->getMessage());
    $error_message = "Terjadi kesalahan: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan</title>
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

        .content {
            margin-top: 60px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.1);
            min-height: calc(100vh - 60px);
            border-radius: 20px 20px 0 0;
        }

        .form-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #40B59F;
        }

        .form-group textarea {
            min-height: 120px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.5;
        }

        .button-group {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background-color: #40B59F;
            color: white;
        }

        .btn-primary:hover {
            background-color: #358A7A;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #999;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #777;
            transform: translateY(-2px);
        }

        .error-message {
            background-color: #ff4444;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-title {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
            font-size: 24px;
        }

        .date-info {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 12px;
            color: #666;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .content {
                padding: 15px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="catatan.php" class="back-btn">←</a>
        <h1>Edit Catatan</h1>
    </div>

    <div class="content">
        <?php if (isset($error_message)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="error-message"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <?php if (isset($catatan)): ?>
            <div class="form-container">
                <h2 class="form-title">Edit Catatan</h2>
                
                <div class="date-info">
                    <strong>Dibuat:</strong> 
                    <?php 
                    if (!empty($catatan['tanggal_catatan'])) {
                        $tanggal = new DateTime($catatan['tanggal_catatan']);
                        echo $tanggal->format('d/m/Y H:i'); 
                    }
                    ?>
                </div>

                <form action="konfirmasieditcatatan.php" method="POST">
                    <input type="hidden" name="id_catatan" value="<?php echo htmlspecialchars($catatan['id_catatan']); ?>">
                    
                    <div class="form-group">
                        <label for="judul">Judul Catatan</label>
                        <input 
                            type="text" 
                            id="judul" 
                            name="judul" 
                            value="<?php echo htmlspecialchars($catatan['judul']); ?>" 
                            required 
                            maxlength="255"
                            placeholder="Masukkan judul catatan..."
                        >
                    </div>

                    <div class="form-group">
                        <label for="isi_catatan">Isi Catatan</label>
                        <textarea 
                            id="isi_catatan" 
                            name="isi_catatan" 
                            required 
                            placeholder="Tulis catatan Anda di sini..."
                        ><?php echo htmlspecialchars($catatan['isi_catatan']); ?></textarea>
                    </div>

                    <div class="button-group">
                        <a href="catatan.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Auto resize textarea
        const textarea = document.getElementById('isi_catatan');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
            
            // Set initial height
            textarea.style.height = 'auto';
            textarea.style.height = (textarea.scrollHeight) + 'px';
        }

        // Konfirmasi sebelum meninggalkan halaman jika ada perubahan
        let originalJudul = document.getElementById('judul').value;
        let originalIsi = document.getElementById('isi_catatan').value;

        window.addEventListener('beforeunload', function(e) {
            let currentJudul = document.getElementById('judul').value;
            let currentIsi = document.getElementById('isi_catatan').value;
            
            if (currentJudul !== originalJudul || currentIsi !== originalIsi) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // Hapus event listener saat form di-submit
        document.querySelector('form').addEventListener('submit', function() {
            window.removeEventListener('beforeunload', arguments.callee);
        });
    </script>
</body>
</html>