<?php
include('koneksi/koneksi.php');

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM tips WHERE id_tips = $id");
    header("Location: isitips.php");
    exit;
}

if (isset($_GET['update']) && $_GET['update'] == 'success') {
    echo "<div style='color: green;'>Tips berhasil diupdate!</div>";
}

$sql = "SELECT * FROM tips";
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greetings - DompetMahasiswa</title>
    <link rel="stylesheet" href="dist/assets/compiled/css/app.css">
    <link rel="stylesheet" href="dist/assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="dist/assets/compiled/css/iconly.css">
    <style>
        .container {
            width: 100%;
            padding: 20px;
            box-sizing: border-box;
        }

        .tips-card {
            background-color: #2b2341;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }


        .tips-content {
            max-width: 80%;
        }

        .tips-title {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 16px;
        }

        .tips-text {
            font-size: 14px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 5px;
            font-weight: bold;
        }

        .btn-edit,
        .btn-hapus {
            background-color: #ddd;
            color: black;
            text-decoration: none;
        }

        .btn-tambah {
            float: right;
            background-color: rgb(1, 56, 116);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            text-align: center;
            width: 100%;
            display: block;
            margin-top: auto;
        }
    </style>
</head>

<body>
    <?php include("includes/sidebar.php") ?>
    <script src="assets/static/js/initTheme.js"></script>
    <div id="app">
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading">
                <h3>Tips-tips</h3>
                <a href="tambahtips.php" class="btn-tambah">+ Tambah</a>
            </div>

            <div class="container">
                <?php $count = 0; while ($data = mysqli_fetch_assoc($query)): ?>
                    <div class="tips-card <?= $count == 1 ? 'tips-outline' : '' ?>">
                        <div class="tips-content">
                            <div class="tips-title"><?= htmlspecialchars($data['judul']) ?></div>
                            <div class="tips-text"><?= htmlspecialchars($data['isi_tips']) ?></div>
                        </div>
                        <div>
                            <a href="edittipstips.php?id=<?= $data['id_tips'] ?>" class="btn btn-edit">Edit</a>
                            <a href="isitips.php?hapus=<?= $data['id_tips'] ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </div>
                    </div>
                    <?php $count++; ?>
                <?php endwhile; ?>
            </div>

            <footer>
                <div class="footer text-muted py-3">
                    <p>2025 &copy; DompetMahasiswa</p>
                </div>
            </footer>
        </div>
    </div>
    <script src="dist/assets/static/js/components/dark.js"></script>
    <script src="dist/assets/compiled/js/app.js"></script>
</body>
</html>
