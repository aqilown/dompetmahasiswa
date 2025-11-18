<?php
$koneksi = mysqli_connect("localhost", "root", "", "dompetmahasiswa");
if (!$koneksi) {
    die("Error koneksi: " . mysqli_connect_error());
}
?>
<?php
// config.php - Database configuration
$host = 'localhost';
$dbname = 'dompetmahasiswa';
$username = 'root'; // sesuaikan dengan username database Anda
$password = '';     // sesuaikan dengan password database Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>