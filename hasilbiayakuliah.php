<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $biaya_ukt = isset($_POST['biaya_ukt']) ? (float)$_POST['biaya_ukt'] : 0;
    $jumlah_semester = isset($_POST['jumlah_semester']) ? (int)$_POST['jumlah_semester'] : 0;
    $biaya_tambahan = isset($_POST['biaya_tambahan']) ? (float)$_POST['biaya_tambahan'] : 0;
    $dana_saat_ini = isset($_POST['dana_saat_ini']) ? (float)$_POST['dana_saat_ini'] : 0;
    
    $total_biaya_kuliah = ($biaya_ukt * $jumlah_semester) + $biaya_tambahan;
    
    $tabungan_sekarang = $dana_saat_ini;
    
    $perlu_nabung = $total_biaya_kuliah - $dana_saat_ini;
    
    if ($perlu_nabung < 0) {
        $perlu_nabung = 0;
    }
    
    $minggu_per_semester = 16;
    $total_minggu = $jumlah_semester * $minggu_per_semester;
    
    if ($total_minggu > 0 && $perlu_nabung > 0) {
        $tabungan_mingguan = $perlu_nabung / $total_minggu;
    } else {
        $tabungan_mingguan = 0;
    }

    $total_biaya_kuliah_formatted = number_format($total_biaya_kuliah, 0, ',', '.');
    $tabungan_sekarang_formatted = number_format($tabungan_sekarang, 0, ',', '.');
    $perlu_nabung_formatted = number_format($perlu_nabung, 0, ',', '.');
    $tabungan_mingguan_formatted = number_format($tabungan_mingguan, 0, ',', '.');
    
} else {
    header('Location: simulasibiayakuliah.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simulasi biaya Kuliah</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter&display=swap');

  body {
    margin: 0;
    padding: 0;
    background-color: #1a202c; /* Tailwind gray-900 */
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
  }

  .container {
    background-color: #3db9a6;
    border-radius: 0.375rem; /* rounded-md */
    width: 100%;
    height: 100vh;
    display: flex;
    flex-direction: column;
  }

  .header {
    background-color: rgb(60, 177, 155);
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border-top-left-radius: 0.375rem;
    border-top-right-radius: 0.375rem;
  }

  .back-button {
    color:rgb(255, 255, 255);
    font-size: 1.25rem;
    background: none;
    border: none;
    cursor: pointer;
  }

  .title {
    color: white;
    font-weight: 600;
    font-size: 1.125rem;
    flex: 1;
    text-align: center;
    margin-left: -1.5rem; /* to visually center with back button */
  }

  .main-content {
    background-color: #2AC7A5;
    padding: 1.5rem;
    flex-grow: 1;
    overflow-y: auto;
  }

  .section-title {
    font-weight: 700;
    color: black;
    font-size: 1.125rem;
    margin-bottom: 1.5rem;
  }

  .form {
    max-width: 48rem; /* 4xl ~ 768px */
    margin-left: auto;
    margin-right: auto;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }

  .form-group {
    display: flex;
    flex-direction: column;
  }

  .label {
    font-weight: 700;
    color: black;
    font-size: 0.75rem;
    margin-bottom: 0.25rem;
  }

  .input {
    background-color: #d1d5db; /* Tailwind gray-300 */
    border-radius: 0.375rem;
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
    color: black;
    text-align: center;
    border: none;
  }

  .input::placeholder {
    color: black;
    text-align: center;
  }

  .btn {
    border-radius: 0.375rem;
    font-weight: 700;
    font-size: 0.875rem;
    padding: 0.5rem 0;
    cursor: pointer;
    border: none;
  }

  .btn-primary {
    background-color: #2a8b8a;
    color: white;
  }

  .btn-secondary {
    background-color: #d1d5db;
    color: black;
  }

  .summary-box {
    background-color: #ffffff;
    border-radius: 0.5rem;
    padding: 1rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .summary-title {
    font-weight: 700;
    color: #2a8b8a;
    font-size: 1rem;
    margin-bottom: 0.5rem;
  }

  .summary-text {
    color: #374151;
    font-size: 0.875rem;
    line-height: 1.5;
  }
</style>
<body>
<div class="container">
    <header class="header">
      <a href="simulasibiayakuliah.php">
        <button aria-label="Back" class="back-button">
        <i class="fas fa-arrow-left"></i>
      </button></a>
      <h1 class="title">Simulasi Biaya Kuliah</h1>
    </header>
    <main class="main-content">
      <h2 class="section-title">Hasil</h2>
      
      <form class="form">
        <div class="form-group">
          <label for="hasil-ukt" class="label">Total Biaya Kuliah</label>
          <input
            id="hasil-ukt"
            type="text"
            value="Rp <?php echo $total_biaya_kuliah_formatted; ?>"
            class="input"
            readonly
          />
        </div>
        <div class="form-group">
          <label for="tabungan-sekarang" class="label">Tabungan Anda Saat Ini</label>
          <input
            id="tabungan-sekarang"
            type="text"
            value="Rp <?php echo $tabungan_sekarang_formatted; ?>"
            class="input"
            readonly
          />
        </div>
        <div class="form-group">
          <label for="perlu-nabung" class="label">Uang Yang Perlu Ditabung</label>
          <input
            id="perlu-nabung"
            type="text"
            value="Rp <?php echo $perlu_nabung_formatted; ?>"
            class="input"
            readonly
          />
        </div>
        <div class="form-group">
          <label for="tabungan-mingguan" class="label">Target Tabungan Mingguan</label>
          <input
            id="tabungan-mingguan"
            type="text"
            value="Rp <?php echo $tabungan_mingguan_formatted; ?>"
            class="input"
            readonly
          />
        </div>
        
        <?php if ($perlu_nabung <= 0): ?>
        <div class="summary-box" style="background-color: #d1fae5;">
          <h3 class="summary-title" style="color: #059669;">Selamat Broo!</h3>
          <div class="summary-text" style="color: #065f46;">
            Dana yang Kamu punya udah mencukupi untuk biaya kuliah. Kamu ga perlu menabung lagi!
          </div>
        </div>
        <?php else: ?>
        <div class="summary-box" style="background-color: #fef3c7;">
          <h3 class="summary-title" style="color:rgb(217, 6, 6);">Tabungan Kamu Masih Kurang Nih!</h3>
          <div class="summary-text" style="color:rgb(146, 14, 14);">
            Kamu harus menabung Rp <?php echo $perlu_nabung_formatted; ?> selama <?php echo $jumlah_semester; ?> semester (<?php echo $total_minggu; ?> minggu).
            Target mingguan: Rp <?php echo $tabungan_mingguan_formatted; ?>.
          </div>
        </div>
        <?php endif; ?>
        
        <a href="index.php" class="btn btn-primary" style="text-align:center;display:inline-block;text-decoration:none;">Selesai</a>
      </form>
    </main>
  </div>
</body>
</html>