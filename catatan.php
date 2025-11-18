<?php
session_start();

include 'koneksi/koneksi.php';

// Aktifkan error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle penghapusan catatan via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    header('Content-Type: application/json');
    
    if (!isset($_POST['id_catatan']) || empty($_POST['id_catatan'])) {
        echo json_encode(['success' => false, 'message' => 'ID catatan tidak valid']);
        exit;
    }
    
    $id_catatan = $_POST['id_catatan'];
    $id_pengguna = $_SESSION['id_pengguna'] ?? 1;
    
    try {
        // Pastikan catatan milik user yang sedang login
        $check_stmt = $pdo->prepare("SELECT id_catatan FROM catatan WHERE id_catatan = ? AND id_pengguna = ?");
        $check_stmt->execute([$id_catatan, $id_pengguna]);
        
        if ($check_stmt->rowCount() === 0) {
            echo json_encode(['success' => false, 'message' => 'Catatan tidak ditemukan atau bukan milik Anda']);
            exit;
        }
        
        // Hapus catatan
        $delete_stmt = $pdo->prepare("DELETE FROM catatan WHERE id_catatan = ? AND id_pengguna = ?");
        $delete_result = $delete_stmt->execute([$id_catatan, $id_pengguna]);
        
        if ($delete_result) {
            echo json_encode(['success' => true, 'message' => 'Catatan berhasil dihapus']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus catatan']);
        }
        
    } catch(PDOException $e) {
        error_log("Error saat menghapus catatan: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat menghapus catatan']);
    }
    
    exit;
}

// Handle jika session id_pengguna tidak ada - set default
if (!isset($_SESSION['id_pengguna']) || empty($_SESSION['id_pengguna'])) {
    $_SESSION['id_pengguna'] = 1; // Set ID default, ganti sesuai kebutuhan
}

try {
    // Debug: Log session info
    error_log("User ID dari session: " . $_SESSION['id_pengguna']);
    
    // Ambil data catatan dari database berdasarkan id_pengguna
    $stmt = $pdo->prepare("
        SELECT c.*, u.nama_lengkap 
        FROM catatan c 
        JOIN user u ON c.id_pengguna = u.id_pengguna 
        WHERE c.id_pengguna = ? 
        ORDER BY c.tanggal_catatan DESC
    ");
    $stmt->execute([$_SESSION['id_pengguna']]);
    $catatan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Debug: Log jumlah catatan yang ditemukan
    error_log("Jumlah catatan ditemukan: " . count($catatan_list));
    
    // Debug: Cek apakah ada catatan untuk user ini tanpa JOIN
    $debug_stmt = $pdo->prepare("SELECT * FROM catatan WHERE id_pengguna = ?");
    $debug_stmt->execute([$_SESSION['id_pengguna']]);
    $debug_catatan = $debug_stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("Debug - Total catatan untuk user: " . count($debug_catatan));
    
} catch(PDOException $e) {
    error_log("Error saat mengambil data: " . $e->getMessage());
    $error_message = "Terjadi kesalahan: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #2AC7A5;
            min-height: 100vh;
        }

        .header {
            background-color:rgb(60, 177, 155);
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

        .debug-info {
            background-color: #333;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 12px;
            font-family: monospace;
        }

        .catatan-item {
            background: #E8E8E8;
            margin-bottom: 10px;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
            position: relative;
        }

        .catatan-item:hover {
            transform: translateY(-2px);
        }

        .catatan-item.deleting {
            opacity: 0.5;
            transform: scale(0.95);
            transition: all 0.3s ease;
        }

        .judul {
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
            font-size: 16px;
        }

        .isi-catatan {
            color: #666;
            font-size: 14px;
            white-space: pre-line;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .tanggal {
            color: #999;
            font-size: 12px;
            margin-top: 10px;
        }

        .add-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background-color: #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-size: 24px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }

        .add-button:hover {
            background-color: #555;
            transform: scale(1.1);
        }

        .notification {
            position: fixed;
            top: 70px;
            left: 50%;
            transform: translateX(-50%);
            background: #40B59F;
            color: white;
            padding: 15px 25px;
            border-radius: 25px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            display: none;
            z-index: 1000;
            animation: slideDown 0.5s ease-out forwards;
        }

        .notification.error {
            background: #ff4444;
        }

        .notification.success {
            background: #40B59F;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translate(-50%, -20px);
            }
            to {
                opacity: 1;
                transform: translate(-50%, 0);
            }
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .edit-btn, .delete-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            color: white;
            transition: background-color 0.3s ease;
        }

        .edit-btn {
            background-color: #40B59F;
        }

        .edit-btn:hover {
            background-color: #358A7A;
        }

        .delete-btn {
            background-color: #ff4444;
        }

        .delete-btn:hover {
            background-color: #cc3333;
        }

        .delete-btn:disabled {
            background-color: #999;
            cursor: not-allowed;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .modal-content {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .modal-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .modal-buttons button {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .confirm-delete {
            background-color: #ff4444;
            color: white;
        }

        .confirm-delete:hover {
            background-color: #cc3333;
        }

        .confirm-delete:disabled {
            background-color: #999;
            cursor: not-allowed;
        }

        .cancel-delete {
            background-color: #999;
            color: white;
        }

        .cancel-delete:hover {
            background-color: #777;
        }

        .no-notes {
            text-align: center;
            padding: 40px 20px;
            color: white;
        }

        .no-notes h3 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .no-notes p {
            opacity: 0.8;
            font-size: 14px;
        }

        .error-message {
            background-color: #ff4444;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .loading {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #ff4444;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 5px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="notification" id="notification"></div>

    <div class="header">
        <a href="index.php" class="back-btn">←</a>
        <h1>catatan</h1>
    </div>

    <div class="content">
        <?php if (isset($error_message)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <div id="catatan-container">
            <?php if (isset($catatan_list) && !empty($catatan_list)): ?>
                <?php foreach ($catatan_list as $catatan): ?>
                    <div class="catatan-item" id="catatan-<?php echo $catatan['id_catatan']; ?>">
                        <div class="judul"><?php echo htmlspecialchars($catatan['judul']); ?></div>
                        <div class="isi-catatan"><?php echo nl2br(htmlspecialchars($catatan['isi_catatan'])); ?></div>
                        <?php if (!empty($catatan['tanggal_catatan'])): ?>
                            <div class="tanggal">
                                <?php 
                                $tanggal = new DateTime($catatan['tanggal_catatan']);
                                echo $tanggal->format('d/m/Y H:i'); 
                                ?>
                            </div>
                        <?php endif; ?>
                        <div class="action-buttons">
                            <button class="edit-btn" onclick="window.location.href='editcatatan.php?id=<?php echo $catatan['id_catatan']; ?>'">Edit</button>
                            <button class="delete-btn" onclick="confirmDelete(<?php echo $catatan['id_catatan']; ?>)">Hapus</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php elseif (isset($debug_catatan) && !empty($debug_catatan)): ?>
                <div class="error-message">
                    Ada <?php echo count($debug_catatan); ?> catatan di database, tapi tidak bisa ditampilkan karena masalah JOIN dengan tabel user.
                    Periksa data user di database.
                </div>
                <!-- Tampilkan catatan tanpa JOIN untuk debugging -->
                <?php foreach ($debug_catatan as $catatan): ?>
                    <div class="catatan-item" id="catatan-<?php echo $catatan['id_catatan']; ?>">
                        <div class="judul"><?php echo htmlspecialchars($catatan['judul']); ?></div>
                        <div class="isi-catatan"><?php echo nl2br(htmlspecialchars($catatan['isi_catatan'])); ?></div>
                        <div class="tanggal">
                            <?php 
                            if (!empty($catatan['tanggal_catatan'])) {
                                $tanggal = new DateTime($catatan['tanggal_catatan']);
                                echo $tanggal->format('d/m/Y H:i'); 
                            }
                            ?>
                        </div>
                        <div class="action-buttons">
                            <button class="edit-btn" onclick="window.location.href='editcatatan.php?id=<?php echo $catatan['id_catatan']; ?>'">Edit</button>
                            <button class="delete-btn" onclick="confirmDelete(<?php echo $catatan['id_catatan']; ?>)">Hapus</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-notes" id="no-notes">
                    <h3>Belum ada catatan</h3>
                    <p>Klik tombol + untuk menambah catatan baru</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <a href="tambahcatatan.php" class="add-button">+</a>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3>Konfirmasi Hapus</h3>
            <p>Apakah Anda yakin ingin menghapus catatan ini?</p>
            <div class="modal-buttons">
                <button class="cancel-delete" onclick="closeDeleteModal()">Batal</button>
                <button class="confirm-delete" id="confirmDeleteBtn" onclick="deleteNote()">Hapus</button>
            </div>
        </div>
    </div>

    <script>
        let deleteId = null;
        const modal = document.getElementById('deleteModal');
        const notification = document.getElementById('notification');

        function showNotification(message, type = 'success') {
            notification.textContent = message;
            notification.className = `notification ${type}`;
            notification.style.display = 'block';
            
            setTimeout(() => {
                notification.style.opacity = '0';
                setTimeout(() => {
                    notification.style.display = 'none';
                    notification.style.opacity = '1';
                }, 500);
            }, 3000);
        }

        function confirmDelete(id) {
            deleteId = id;
            modal.style.display = 'block';
        }

        function closeDeleteModal() {
            modal.style.display = 'none';
            deleteId = null;
        }

        function deleteNote() {
            if (!deleteId) return;

            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const catatanElement = document.getElementById(`catatan-${deleteId}`);
            
            // Disable tombol dan tambahkan loading
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = 'Menghapus... <span class="loading"></span>';
            
            // Tambahkan efek visual pada item yang akan dihapus
            catatanElement.classList.add('deleting');

            // Kirim request AJAX
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id_catatan', deleteId);

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Hapus elemen dari DOM dengan animasi
                    catatanElement.style.transition = 'all 0.5s ease';
                    catatanElement.style.transform = 'translateX(-100%)';
                    catatanElement.style.opacity = '0';
                    
                    setTimeout(() => {
                        catatanElement.remove();
                        
                        // Cek apakah masih ada catatan
                        const remainingNotes = document.querySelectorAll('.catatan-item');
                        if (remainingNotes.length === 0) {
                            document.getElementById('catatan-container').innerHTML = `
                                <div class="no-notes" id="no-notes">
                                    <h3>Belum ada catatan</h3>
                                    <p>Klik tombol + untuk menambah catatan baru</p>
                                </div>
                            `;
                        }
                    }, 500);
                    
                    showNotification(data.message, 'success');
                    closeDeleteModal();
                } else {
                    showNotification(data.message, 'error');
                    catatanElement.classList.remove('deleting');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat menghapus catatan', 'error');
                catatanElement.classList.remove('deleting');
            })
            .finally(() => {
                // Reset tombol
                confirmBtn.disabled = false;
                confirmBtn.innerHTML = 'Hapus';
            });
        }

        // Tutup modal jika user klik di luar modal
        window.onclick = function(event) {
            if (event.target == modal) {
                closeDeleteModal();
            }
        }

        // Handle notifikasi dari URL parameter (jika ada)
        const urlParams = new URLSearchParams(window.location.search);
        const successMessage = urlParams.get('success');
        if (successMessage) {
            showNotification(successMessage, 'success');
            // Hapus parameter dari URL tanpa reload
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>
</html>