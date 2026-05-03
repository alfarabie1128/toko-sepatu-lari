<?php
$host = '127.0.0.1';
$port = 3306;
$dbname = 'toko_sepatu_lari';
$username = 'root';
$password = '';

session_start();

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function redirectIfNotAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: /toko-sepatu-lari/admin/login.php');
        exit;
    }
}

function formatRupiah($number) {
    return "Rp " . number_format($number, 0, ',', '.');
}
?>