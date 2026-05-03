<?php
require_once 'config/database.php';

$order_number = $_GET['order'] ?? '';
if (!$order_number) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$order_number]);
$order = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="container mx-auto px-4 py-20 max-w-2xl text-center">
    <div class="bg-white rounded-xl shadow-xl p-8">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check-circle text-green-600 text-5xl"></i>
        </div>
        
        <h1 class="text-3xl font-bold text-green-600 mb-4">PEMBAYARAN BERHASIL!</h1>
        <p class="text-gray-600 mb-2">Terima kasih telah berbelanja di Maroon Run.</p>
        <p class="text-gray-500 mb-6">Pesanan Anda sedang diproses.</p>
        
        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <p class="font-semibold">Order #<?= $order_number ?></p>
            <p>Total: <?= formatRupiah($order['total_amount']) ?></p>
        </div>
        
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="invoice.php?order=<?= $order_number ?>" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                <i class="fas fa-download"></i> Download Invoice
            </a>
            <a href="index.php" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
                <i class="fas fa-home"></i> Selamat Berbelanja Kembali
            </a>
        </div>
    </div>
</div>

</body>
</html>