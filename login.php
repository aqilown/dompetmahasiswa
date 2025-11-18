<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Dompet Mahasiswa</title>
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

    .links a.daftar-sekarang {
      color: #2F9C95;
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
    <h2>Login </h2>
    <form action="login_process.php" method="POST">
      <div class="input-group">
        <input type="text" name="username" placeholder="Masukkan email atau username" required>
      </div>
      <div class="input-group">
        <input type="password" name="password" placeholder="Masukkan password" required>
      </div>
      <div class="input-group">
        <input type="submit" value="MASUK">
      </div>
    </form>
    <div class="links">
      <a href="lupapassword.php">Lupa password?</a> | Belum punya akun? <a CLASS=daftar-sekarang href="register.php"> Daftar sekarang</a>
    </div>
  </div>

</body>

</html>