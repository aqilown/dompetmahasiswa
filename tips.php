<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "dompetmahasiswa";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

$sql = "SELECT id_tips, judul, isi_tips FROM tips ORDER BY id_tips";
$result = $conn->query($sql);

$tips = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $tips[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tips Keuangan Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #2AC7A5;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .phone-container {
            width: 100%;
            margin: 0;
            background: #2AC7A5;
            overflow: hidden;
            min-height: 100vh;
        }

        .header {
            display: flex;
            align-items: center;
            padding: 25px 40px;
            background: #2AC7A5;
        }

        .back-arrow {
            color: white;
            font-size: 28px;
            cursor: pointer;
            margin-right: 25px;
            padding: 8px;
            border-radius: 50%;
            transition: background 0.3s;
            text-decoration: none;
        }

        .header-title {
            color: white;
            text-align: center;
            flex-grow: 1;
            font-size: 28px;
            margin-right: 80px;
        }

        .content-area {
            background: rgba(42, 199, 165, 1);
            margin: 0 30px 30px 30px;
            border-radius: 20px;
            padding: 30px;
            min-height: 550px;
        }

        .tips-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .tip-item {
            background: #d4d4d4;
            border-radius: 12px;
            padding: 25px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .tip-item:hover {
            background: #c8c8c8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .tip-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        .tip-subtitle {
            font-size: 16px;
            color: #666;
            line-height: 1.4;
        }


        .detail-content {
            background: #d4d4d4;
            border-radius: 12px;
            padding: 30px;
            margin-top: 15px;
        }

        .detail-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 12px;
        }

        .detail-date {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .detail-text {
            font-size: 16px;
            color: #333;
            line-height: 1.6;
            text-align: justify;
            white-space: pre-line; 
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
        }

        .loading {
            text-align: center;
            color: white;
            font-size: 16px;
            padding: 20px;
        }

        .error {
            background: #ffebee;
            color: #d32f2f;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin: 20px 0;
        }

        .empty {
            text-align: center;
            color: white;
            font-size: 16px;
            padding: 40px 20px;
        }
    </style>
</head>
<body>
    <div id="tips-page" class="page active">
        <div class="phone-container">
            <div class="header">
                <span class="back-arrow" onclick="goBack()">←</span>
                <div class="header-title">Tips</div>
            </div>
            
            <div class="content-area">
                <div class="tips-list">
                    <?php if (empty($tips)): ?>
                        <div class="empty">
                            Belum ada tips yang tersedia.
                        </div>
                    <?php else: ?>
                        <?php foreach ($tips as $tip): ?>
                            <div class="tip-item" onclick="showDetail(<?php echo $tip['id_tips']; ?>)">
                                <div class="tip-title">Tips</div>
                                <div class="tip-subtitle"><?php echo htmlspecialchars($tip['judul']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div id="detail-page" class="page">
        <div class="phone-container">
            <div class="header">
                <span class="back-arrow" onclick="showTipsPage()">←</span>
                <div class="header-title">Tips</div>
            </div>
            
            <div class="content-area">
                <div class="detail-content">
                    <div class="detail-title" id="detail-title"></div>
                    <div class="detail-date" id="detail-date"></div>
                    <div class="detail-text" id="detail-text"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const tipDetails = <?php echo json_encode($tips); ?>;

        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.close();
            }
        }

        function showTipsPage() {
            document.getElementById('tips-page').classList.add('active');
            document.getElementById('detail-page').classList.remove('active');
        }

        function showDetail(tipId) {
            const tip = tipDetails.find(t => t.id_tips == tipId);
            
            if (tip) {
                document.getElementById('detail-title').textContent = tip.judul;
                document.getElementById('detail-date').textContent = getCurrentDate();
                document.getElementById('detail-text').textContent = tip.isi_tips;
                
                document.getElementById('tips-page').classList.remove('active');
                document.getElementById('detail-page').classList.add('active');
            } else {
                alert('Tips tidak ditemukan');
            }
        }

        function getCurrentDate() {
            const now = new Date();
            const options = { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            return now.toLocaleDateString('id-ID', options);
        }
    </script>
</body>
</html><?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "dompetmahasiswa";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

$sql = "SELECT id_tips, judul, isi_tips FROM tips ORDER BY id_tips";
$result = $conn->query($sql);

$tips = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $tips[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tips Keuangan Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #2AC7A5;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .phone-container {
            width: 100%;
            margin: 0;
            background: #2AC7A5;
            overflow: hidden;
            min-height: 100vh;
        }

        .header {
            display: flex;
            align-items: center;
            padding: 25px 40px;
            background: #2AC7A5;
        }

        .back-arrow {
            color: white;
            font-size: 28px;
            cursor: pointer;
            margin-right: 25px;
            padding: 8px;
            border-radius: 50%;
            transition: background 0.3s;
            text-decoration: none;
        }

        .header-title {
            color: white;
            text-align: center;
            flex-grow: 1;
            font-size: 28px;
            margin-right: 80px;
        }

        .content-area {
            background: rgba(42, 199, 165, 1);
            margin: 0 30px 30px 30px;
            border-radius: 20px;
            padding: 30px;
            min-height: 550px;
        }

        .tips-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .tip-item {
            background: #d4d4d4;
            border-radius: 12px;
            padding: 25px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .tip-item:hover {
            background: #c8c8c8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .tip-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        .tip-subtitle {
            font-size: 16px;
            color: #666;
            line-height: 1.4;
        }


        .detail-content {
            background: #d4d4d4;
            border-radius: 12px;
            padding: 30px;
            margin-top: 15px;
        }

        .detail-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 12px;
        }

        .detail-date {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .detail-text {
            font-size: 16px;
            color: #333;
            line-height: 1.6;
            text-align: justify;
            white-space: pre-line; 
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
        }

        .loading {
            text-align: center;
            color: white;
            font-size: 16px;
            padding: 20px;
        }

        .error {
            background: #ffebee;
            color: #d32f2f;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin: 20px 0;
        }

        .empty {
            text-align: center;
            color: white;
            font-size: 16px;
            padding: 40px 20px;
        }
    </style>
</head>
<body>
    <div id="tips-page">
        <div class="container">
            <div class="header">
                <span class="back-arrow" onclick="goBack()">←</span>
                <div class="header-title">Tips</div>
            </div>
            
            <div class="content-area">
                <div class="tips-list">
                    <?php if (empty($tips)): ?>
                        <div class="empty">
                            Belum ada tips yang tersedia.
                        </div>
                    <?php else: ?>
                        <?php foreach ($tips as $tip): ?>
                            <div class="tip-item" onclick="showDetail(<?php echo $tip['id_tips']; ?>)">
                                <div class="tip-title">Tips</div>
                                <div class="tip-subtitle"><?php echo htmlspecialchars($tip['judul']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div id="detail-page" class="page">
        <div class="phone-container">
            <div class="header">
                <span class="back-arrow" onclick="showTipsPage()">←</span>
                <div class="header-title">Tips</div>
            </div>
            
            <div class="content-area">
                <div class="detail-content">
                    <div class="detail-title" id="detail-title"></div>
                    <div class="detail-date" id="detail-date"></div>
                    <div class="detail-text" id="detail-text"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const tipDetails = <?php echo json_encode($tips); ?>;

        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.close();
            }
        }

        function showTipsPage() {
            document.getElementById('tips-page').classList.add('active');
            document.getElementById('detail-page').classList.remove('active');
        }

        function showDetail(tipId) {
            const tip = tipDetails.find(t => t.id_tips == tipId);
            
            if (tip) {
                document.getElementById('detail-title').textContent = tip.judul;
                document.getElementById('detail-date').textContent = getCurrentDate();
                document.getElementById('detail-text').textContent = tip.isi_tips;
                
                document.getElementById('tips-page').classList.remove('active');
                document.getElementById('detail-page').classList.add('active');
            } else {
                alert('Tips tidak ditemukan');
            }
        }

        function getCurrentDate() {
            const now = new Date();
            const options = { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            return now.toLocaleDateString('id-ID', options);
        }
    </script>
</body>
</html>