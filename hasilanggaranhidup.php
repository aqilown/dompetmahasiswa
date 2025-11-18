<?php
// Cek apakah data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $budget_saat_ini = isset($_POST['budget_saat_ini']) ? (float)$_POST['budget_saat_ini'] : 0;
    $makanan_hari = isset($_POST['makanan_hari']) ? (float)$_POST['makanan_hari'] : 0;
    $harga_kost = isset($_POST['harga_kost']) ? (float)$_POST['harga_kost'] : 0;
    $listrik_bulan = isset($_POST['listrik_bulan']) ? (float)$_POST['listrik_bulan'] : 0;
    $transportasi_bulan = isset($_POST['transportasi_bulan']) ? (float)$_POST['transportasi_bulan'] : 0;
    $internet = isset($_POST['internet']) ? (float)$_POST['internet'] : 0;
    
    $makanan_bulanan = $makanan_hari * 30;
    $total_anggaran_hidup = $makanan_bulanan + $harga_kost + $listrik_bulan + $transportasi_bulan + $internet;
    
    $budget_sekarang = $budget_saat_ini;
    
    $budget_kurang = $budget_saat_ini - $total_anggaran_hidup;
    
    $total_anggaran_hidup_formatted = number_format($total_anggaran_hidup, 0, ',', '.');
    $budget_sekarang_formatted = number_format($budget_sekarang, 0, ',', '.');
    $budget_kurang_formatted = number_format(abs($budget_kurang), 0, ',', '.');
    
} else {
    header('Location: kalkulatoranggaranhidup.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kalkulator Anggaran Hidup</title>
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
    color:rgb(247, 247, 247);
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
      <a href="kalkulatoranggaranhidup.php">
        <button aria-label="Back" class="back-button">
        <i class="fas fa-arrow-left"></i>
      </button></a>
      <h1 class="title">Kalkulator Anggaran Hidup</h1>
    </header>
    <main class="main-content">
      <h2 class="section-title">Hasil</h2>
      
      <form class="form">
        <div class="form-group">
          <label for="hasil-ukt" class="label">Total Anggaran Hidup</label>
          <input
            id="hasil-ukt"
            type="text"
            value="Rp <?php echo $total_anggaran_hidup_formatted; ?>"
            class="input"
            readonly
          />
        </div>
        <div class="form-group">
          <label for="budget-sekarang" class="label">Budget Anda Saat Ini</label>
          <input
            id="budget-sekarang"
            type="text"
            value="Rp <?php echo $budget_sekarang_formatted; ?>"
            class="input"
            readonly
          />
        </div>
        <div class="form-group">
          <label for="budget-kurang" class="label"><?php echo ($budget_kurang >= 0) ? 'Sisa Budget' : 'Budget yang Kurang'; ?></label>
          <input
            id="budget-kurang"
            type="text"
            value="Rp <?php echo $budget_kurang_formatted; ?>"
            class="input"
            readonly
          />
        </div>
        
        <?php if ($budget_kurang >= 0): ?>
        <div class="summary-box" style="background-color: #d1fae5;">
          <h3 class="summary-title" style="color: #059669;">Selamat Broo!</h3>
          <div class="summary-text" style="color: #065f46;">
            Budget yang kamu punya udah mencukupi untuk kebutuhan hidup bulanan. 
            <?php if ($budget_kurang > 0): ?>kamu masih punya sisa budget sebesar Rp 
              <?php echo $budget_kurang_formatted; ?>
              <?php endif; ?>
          </div>
        </div>
        <?php else: ?>
        <div class="summary-box" style="background-color: #fef3c7;">
          <h3 class="summary-title" style="color:rgb(217, 6, 6);">Budget Kamu Masih Kurang Nih!</h3>
          <div class="summary-text" style="color:rgb(146, 14, 14);">
            Budget kamu kurang sebesar Rp <?php echo $budget_kurang_formatted; ?> untuk memenuhi kebutuhan hidup bulanan. 
            kamu harus menambah budget atau mengurangi pengeluaran.
          </div>
        </div>
        <?php endif; ?>
        <a href="index.php" class="btn btn-primary" style="text-align:center;display:inline-block;text-decoration:none;">Selesai</a>
      </form>
    </main>
  </div>
</body>
</html>