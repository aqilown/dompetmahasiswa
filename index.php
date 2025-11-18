<?php
session_start();

if (!isset($_SESSION['id_user'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Dashboard - Dompet Mahasiswa</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Roboto', sans-serif;
      background-color: #2AC7A5;
      color: white;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 20px;
      margin-bottom: 10px;
    }


    .top-bar i {
      font-size: 24px;
      color: white;
      cursor: pointer;
    }

    .fa-user-circle {
      font-size: 40px !important;
    }


    .welcome-box {
      background-color: white;
      color: #333;
      border-radius: 10px;
      padding: 15px;
      margin: 0 20px 20px 20px;
    }

    .menu-section {
      margin: 0 20px;
    }

    .menu-title {
      font-size: 20px;
      margin-bottom: 30px;
      margin-top: 50px;
    }


    .menu-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 60px;
      margin-bottom: 60px;
    }

    .menu-item {
      background-color: #f0f0f0;
      border-radius: 20px;
      text-align: center;
      padding: 10px;
      color: #333;
      font-size: 14px;
      position: relative;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 250px;
      height: 250px;
      margin: 0 auto;
    }

    .menu-item>div:not(.tooltip):not(.popup-notification) {
      position: absolute;
      bottom: -35px;
      left: 50%;
      transform: translateX(-50%);
      width: 120%;
      text-align: center;
      font-size: 17px;
      color: white;
      font-weight: 500;
      white-space: nowrap;
    }

    .menu-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .menu-item img {
      width: 200px;
      height: 200px;
      object-fit: contain;
      margin-bottom: 5px;
    }

    .tooltip {
      visibility: hidden;
      width: 200px;
      background-color: #333;
      color: white;
      text-align: center;
      border-radius: 8px;
      padding: 8px 12px;
      position: absolute;
      z-index: 1000;
      bottom: 110%;
      left: 50%;
      transform: translateX(-50%);
      opacity: 0;
      transition: opacity 0.3s, visibility 0.3s;
      font-size: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .tooltip::after {
      content: "";
      position: absolute;
      top: 100%;
      left: 50%;
      margin-left: -5px;
      border-width: 5px;
      border-style: solid;
      border-color: #333 transparent transparent transparent;
    }

    .menu-item:hover .tooltip {
      visibility: visible;
      opacity: 1;
    }

    .popup-notification {
      position: absolute;
      top: -5px;
      right: -5px;
      background: linear-gradient(45deg, #ff6b6b, #ee5a24);
      color: white;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 10px;
      font-weight: bold;
      transform: scale(0);
      transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
      z-index: 10;
    }

    .menu-item:hover .popup-notification {
      transform: scale(1);
    }

    .comment-wrapper {
      background-color: white;
      border-radius: 25px;
      margin: 0 20px 20px 20px;
      overflow: hidden;
    }

    .comment-section {
      display: flex;
      align-items: center;
      padding: 10px 20px;
      border-radius: 25px;
      color: #333;
    }


    .comment-section input {
      flex: 1;
      border: none;
      outline: none;
      font-size: 16px;
      padding: 10px;
    }


    a {
      text-decoration: none;
      color: inherit;
    }
  </style>
</head>

<body>

  <div class="top-bar">
    <i></i>
    <a href="profil.php"><i class="fas fa-user-circle fa-4x"></i></a>
  </div>


  <div class="welcome-box">
    <p>Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    <p>Kami akan membantumu dalam mengelola keuanganmu</p>
  </div>

  <div class="menu-section">
    <div class="menu-title">Apa yang ingin kamu hitung?</div>
    <div class="menu-grid">
      <a href="simulasibiayakuliah.php">
        <div class="menu-item">
          <img src="image/kuliah.png" alt="simulasi biaya kuliah">
          <div>Biaya Kuliah</div>
          <div class="tooltip">Hitung estimasi biaya kuliah dan rencanakan keuangan pendidikanmu</div>
        </div>
      </a>

      <a href="kalkulatoranggaranhidup.php">
        <div class="menu-item">
          <img src="image/hidup.png" alt="Kalkulator anggaran">
          <div>Anggaran Hidup</div>
          <div class="tooltip">Kelola pengeluaran bulanan dan buat budget yang sesuai dengan kebutuhanmu</div>
        </div>
      </a>

      <a href="simulasitabunganliburan.php">
        <div class="menu-item">
          <img src="image/liburan.png" alt="simulasi tabungan liburan">
          <div>Tabungan Liburan</div>
          <div class="tooltip">Rencanakan tabungan untuk liburan impianmu dengan target yang jelas</div>
        </div>
      </a>

      <a href="tips.php">
        <div class="menu-item">
          <img src="image/tips.png" alt="tips">
          <div>Tips-tips</div>
          <div class="tooltip">Dapatkan tips dan trik mengelola keuangan untuk mahasiswa</div>
        </div>
      </a>

      <a href="catatan.php">
        <div class="menu-item">
          <img src="image/catatan.png" alt="catatan">
          <div>Catatan</div>
          <div class="tooltip">Catat pengeluaran dan pemasukan harian untuk tracking yang lebih baik</div>
        </div>
      </a>

    </div>
    <div class="menu-title">Segera hadir</div>
    <div class="menu-grid" style="margin-bottom: 30px;">
      <div class="menu-item">
        <img src="image/comingsoon.png" alt="Coming soon">
        <div>coming soon</div>
        <div class="tooltip">Fitur baru sedang dalam pengembangan. Stay tuned!</div>
        <div class="popup-notification">Segera!</div>
      </div>
    </div>



    <div class="menu-title">Feedback</div>
    <form action="komentaruser.php" method="POST" class="comment-wrapper">
      <div class="comment-section">
        <!-- Tetapkan ID langsung -->
        <input type="hidden" name="id_pengguna" value="8">
        <input type="text" name="isi_komentar" placeholder="Komentar" required>
        <button type="submit" name="kirim" value="kirim" style="background: none; border: none; cursor: pointer;">
          <i class="fas fa-paper-plane" alt="kirim" style="color: #2AC7A5; font-size: 20px;"></i>
        </button>
      </div>
    </form>
  </div>
</body>

</html>