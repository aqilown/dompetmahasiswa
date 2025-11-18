<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simulasi Tabungan Liburan</title>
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
    border-radius: 6px; /* rounded-md */
    width: 100%;
    height: 100vh;
    display: flex;
    flex-direction: column;
  }

  .header {
    background-color:rgb(60, 177, 155);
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
      <h1 class="title">Simulasi Tabungan Liburan</h1>
      </header>
    <main class="main-content">
      <h2 class="section-title">Detail Liburan</h2>
      <form class="form" action="hasiltabunganliburan.php" method="post">
        <div class="form-group">
        <label for="destinasi-wisata" class="label">Destinasi Wisata</label>
          <input
            id="destinasi-wisata"
            name="destinasi_wisata"
            type="text"
            value=""
            placeholder="Masukkan destinasi wisata"
            class="input"
            required
          />
        </div> 
        <div class="form-group">
          <label for="tanggal-liburan" class="label">tanggal Liburan</label>
          <input
            id="tanggal-liburan"
            name="tanggal_liburan"
            type="date"
            value=""
            placeholder="Masukkan tanggal liburan"
            class="input"
            required
          />     
          </div>
        <div class="form-group">
          <label for="durasi" class="label">Durasi (hari)</label>
          <input
            id="durasi"
            name="durasi"
            type="number"
            value=""
            placeholder="Masukkan durasi liburan"
            class="input"
            required
          />
        </div>
        <h2 class="section-title">Perkiraan Biaya</h2>
        <div class="form-group">
          <label for="biaya-transportasi" class="label">Biaya Transportasi</label>
          <input
            id="biaya-transportasi"
            name="biaya_transportasi"
            type="number"
            value=""
            placeholder="Masukkan biaya transportasi"
            class="input"
            required
          />
        </div>
        <div class="form-group">
          <label for="biaya-akomodasi" class="label">Biaya Akomodasi</label>
          <input
            id="biaya-akomodasi"
            name="biaya_akomodasi"
            type="number"
            value=""
            placeholder="Masukkan biaya akomodasi"
            class="input"
            required
          />
        </div>
        <div class="form-group">
          <label for="biaya-makanan" class="label">Biaya Makanan</label>
          <input
            id="biaya-makanan"
            name="biaya_makanan"
            type="number"
            value=""
            placeholder="Masukkan biaya makanan"
            class="input"
            required
          />
        </div>
        <div class="form-group">
          <label for="biaya-aktivitas" class="label">Biaya Aktivitas dan Hiburan</label>
          <input
            id="biaya-aktivitas"
            name="biaya_aktivitas"
            type="number"
            value=""
            placeholder="Masukkan biaya aktivitas"
            class="input"
            required
          />
        </div>
        <div class="form-group">
          <label for="tabungan" class="label">Dana tabungan</label>
          <input
            id="tabungan"
            name="tabungan"
            type="number"
            value=""
            placeholder="Masukkan dana tabungan"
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