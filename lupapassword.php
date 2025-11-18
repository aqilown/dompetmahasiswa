<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lupa Password - Dompet Mahasiswa</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #40C9A2;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .header {
      text-align: center;
      margin-bottom: 20px;
    }

    .header img {
      width: 120px;
      height: auto;
      margin-bottom: 10px;
    }

    .header h2 {
      color: white;
      font-size: 24px;
      margin: 0;
    }

    .login-container {
      background-color: #A8E6CF;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(12, 12, 12, 0.1);
      text-align: center;
      width: 100%;
      max-width: 400px;
    }

    .input-group {
      margin-bottom: 15px;
    }

    .input-group input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
      box-sizing: border-box;
    }

    .input-group input[type="submit"] {
      background-color: #2F9C95;
      color: white;
      cursor: pointer;
      border: none;
    }

    .input-group input[type="submit"]:hover {
      background-color: #40C9A2;
    }

    .links {
      margin-top: 20px;
    }

    .links a {
      color: rgb(0, 0, 0);
      text-decoration: none;
    }

    .links a:hover {
      text-decoration: underline;
    }

    .login-container h2 {
      color: #2F9C95;
    }

    .links a.kembali-login {
      color: #2F9C95;
    }

    .info-text {
      color: #2F9C95;
      font-size: 14px;
      margin-bottom: 20px;
      text-align: left;
    }

    .alert {
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      font-size: 14px;
    }

    .alert-danger {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }
  </style>
</head>

<body>

  <div class="header">
    <img src="image/logo_dompetmahasiswa.png" alt="Logo Dompet Mahasiswa">
    <h2>Selamat Datang
      di Dompet Mahasiswa</h2>
  </div>

  <div class="login-container">
    <h2>Lupa Password</h2>
    
    <?php if(isset($_GET['notif'])): ?>
      <?php if($_GET['notif'] == "berhasil"): ?>
        <div class="alert alert-success">Password berhasil diubah! Silakan login dengan password baru Anda.</div>
      <?php elseif ($_GET['notif'] == 'email_tidak_ditemukan'): ?>
        <div class="alert alert-danger">Email tidak ditemukan!</div>
      <?php elseif($_GET['notif'] == "kosong"): ?>
        <div class="alert alert-danger">Semua field wajib diisi.</div>
      <?php elseif($_GET['notif'] == "passwordnotmatch"): ?>
        <div class="alert alert-danger">Password baru dan konfirmasi password tidak sama.</div>
      <?php elseif($_GET['notif'] == "error"): ?>
        <div class="alert alert-danger">Terjadi kesalahan. Silakan coba lagi!</div>
      <?php endif; ?>
    <?php endif; ?>

    <form class="form-horizontal" method="post" action="konfirmasilupapassword.php">
      <div class="input-group">
        <input type="email" name="email" placeholder="Konfirmasi Email Anda" required>
      </div>
      <div class="input-group">
        <input type="password" name="password_baru" placeholder="Password Baru" required>
      </div>
      <div class="input-group">
        <input type="password" name="konfirmasi" placeholder="Konfirmasi Password Baru" required>
      </div>
      <div class="input-group">
        <input type="submit" value="Ubah Password">
      </div>
    </form>
    
    <div class="links">
      <a class="kembali-login" href="login.php">Kembali ke Login</a>
    </div>
  </div>

</body>

</html>