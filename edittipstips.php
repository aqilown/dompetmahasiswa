<?php
session_start();
include('koneksi/koneksi.php');

$id_tips = isset($_GET['id']) ? intval($_GET['id']) : 0;

$judul = '';
$isi_tips = '';
if ($id_tips > 0) {
    $sql = "SELECT judul, isi_tips FROM tips WHERE id_tips = $id_tips";
    $query = mysqli_query($koneksi, $sql);
    if ($data = mysqli_fetch_assoc($query)) {
        $judul = $data['judul'];
        $isi_tips = $data['isi_tips'];
    } else {
        echo "Tips tidak ditemukan!";
        exit;
    }
} else {
    echo "ID tidak valid!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tips - DompetMahasiswa</title>
    <link rel="stylesheet" href="dist/assets/compiled/css/app.css">
    <link rel="stylesheet" href="dist/assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="dist/assets/compiled/css/iconly.css">
    <style>
        .container {
            width: 100%;
            padding: 20px;
            box-sizing: border-box;
        }

        .input-full,
        .textarea-full {
            width: 100%;
            max-width: 100%;
            padding: 10px;
            box-sizing: border-box;
            background-color: #1a1a2e;
            color: #fff;
            border: 1px solid #444;
            border-radius: 5px;
            resize: vertical;
        }

        .textarea-full {
            height: 300px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            font-weight: 600;
            font-size: 16px;
        }

        .submit-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background-color: rgb(1, 56, 116);
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #0056b3;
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
            <div class="page-heading">
                <h3 style="padding-top: 10px;">Edit Tips</h3>
            </div>
            <div class="container">
                <form action="konfirmasiedittipstips.php" method="post">
                    <input type="hidden" name="id_tips" value="<?= htmlspecialchars($id_tips) ?>">
                    
                    <label for="judul">Judul</label>
                    <input type="text" id="judul" name="judul" class="input-full" required value="<?= htmlspecialchars($judul) ?>">

                    <label for="isi_tips">Deskripsi</label>
                    <textarea id="isi_tips" name="isi_tips" class="textarea-full" required><?= htmlspecialchars($isi_tips) ?></textarea>

                    <button type="submit" class="submit-btn">Simpan</button>
                </form>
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
