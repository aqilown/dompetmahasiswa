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
    background-color: #40B59F; /* Tailwind gray-900 */
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
  }

  .container {
    background-color:rgb(20, 202, 163);
    border-radius: 6px; /* rounded-md */
    width: 100%;
    height: 100vh;
    display: flex;
    flex-direction: column;
  }

  .header {
    background-color: rgb(60, 177, 155);
    padding: 16px 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    border-top-left-radius: 6px;
    border-top-right-radius: 6px;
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
    margin-left: -24px; /* to visually center with back button */
  }

  .main-content {
    background-color:#2AC7A5;
    padding: 1.5rem;
    flex-grow: 1;
    overflow-y: auto;
  }

  .section-title {
    font-weight: 700;
    color: black;
    font-size: 1.125rem;
    margin-bottom: 24px;
  }

  .form {
    max-width: 48rem;
    margin-left: auto;
    margin-right: auto;
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

  .form-group {
    display: flex;
    flex-direction: column;
  }

  .label {
    font-weight: 700;
    color: black;
    font-size: 0.75rem;
    margin-bottom: 4px;
  }

  .input {
    background-color:rgb(255, 255, 255); /* Tailwind gray-300 */
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 0.875rem;
    color: black;
    text-align: center;
    border: none;
  }

  .btn {
    border-radius: 6px;
    font-weight: 700;
    font-size: 0.875rem;
    padding: 8px 0;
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
</style>
<body>
<div class="container">
    <header class="header">
      <a href="index.php">
        <button aria-label="Back" class="back-button">
        <i class="fas fa-arrow-left"></i>
      </button></a>
      <h1 class="title">Simulasi Biaya Kuliah</h1>
    </header>
    <main class="main-content">
      <h2 class="section-title">Input Data</h2>

      <form class="form" id="kuliahForm" action="hasilbiayakuliah.php" method="post">
        <div class="form-group">
          <label for="biaya-ukt" class="label">Biaya UKT per Semester</label>
          <input
            id="biaya-ukt"
            name="biaya_ukt"
            type="number"
            value=""
            placeholder="Masukkan biaya UKT per semester"
            class="input"
            required
          />
        </div>
        <div class="form-group">
          <label for="jumlah-semester" class="label">Jumlah Semester</label>
          <input
            id="jumlah-semester"
            name="jumlah_semester"
            type="number"
            value=""
            placeholder="Masukkan jumlah semester"
            class="input"
            required
          />
        </div>
        <div class="form-group">
          <label for="biaya-tambahan" class="label">Biaya Tambahan (Buku, ATK, dll)</label>
          <input
            id="biaya-tambahan"
            name="biaya_tambahan"
            type="number"
            value=""
            placeholder="Masukkan biaya tambahan"
            class="input"
            required
          />
        </div>
        <div class="form-group">
          <label for="dana-saat-ini" class="label">Dana Saat Ini</label>
          <input
            id="dana-saat-ini"
            name="dana_saat_ini"
            type="number"
            value=""
            placeholder="Masukkan dana yang kamu miliki saat ini"
            class="input"
            required
          />
        </div>
        <button type="submit" class="btn btn-primary">Hitung</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
      </form>
    </main>
  </div>
</body>
</html>