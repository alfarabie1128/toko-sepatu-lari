<?php
require_once '../config/database.php';
redirectIfNotAdmin();

$total_products = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE payment_status = 'pending'")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE payment_status = 'paid'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex">
    <div class="w-64 bg-indigo-800 min-h-screen text-white">
        <div class="p-6">
            <h2 class="text-2xl font-bold"><i class="fas fa-shoe-prints"></i> Maroon Run</h2>
            <p class="text-sm text-indigo-300 mt-1">Admin Panel</p>
        </div>
        <nav class="mt-6">
            <a href="dashboard.php" class="block py-3 px-6 bg-indigo-900 hover:bg-indigo-700">
                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
            </a>
            <a href="products.php" class="block py-3 px-6 hover:bg-indigo-700">
                <i class="fas fa-boxes mr-2"></i> Produk
            </a>
            <a href="orders.php" class="block py-3 px-6 hover:bg-indigo-700">
                <i class="fas fa-shopping-cart mr-2"></i> Pesanan
            </a>
            <a href="logout.php" class="block py-3 px-6 hover:bg-indigo-700 mt-10">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </nav>
    </div>
    
    <div class="flex-1 p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Dashboard</h1>
            <div class="text-gray-600">Welcome, <?= $_SESSION['admin_username'] ?></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full"><i class="fas fa-boxes text-blue-600 text-2xl"></i></div>
                    <div class="ml-4"><p class="text-gray-500 text-sm">Total Produk</p><p class="text-2xl font-bold"><?= $total_products ?></p></div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-full"><i class="fas fa-shopping-cart text-green-600 text-2xl"></i></div>
                    <div class="ml-4"><p class="text-gray-500 text-sm">Total Pesanan</p><p class="text-2xl font-bold"><?= $total_orders ?></p></div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="bg-yellow-100 p-3 rounded-full"><i class="fas fa-clock text-yellow-600 text-2xl"></i></div>
                    <div class="ml-4"><p class="text-gray-500 text-sm">Pending</p><p class="text-2xl font-bold"><?= $pending_orders ?></p></div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-full"><i class="fas fa-money-bill-wave text-purple-600 text-2xl"></i></div>
                    <div class="ml-4"><p class="text-gray-500 text-sm">Pendapatan</p><p class="text-2xl font-bold"><?= formatRupiah($total_revenue ?? 0) ?></p></div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b"><h2 class="text-xl font-bold">Pesanan Terbaru</h2></div>
            <div class="p-6">
                <?php $recent_orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll(); ?>
                <table class="w-full">
                    <thead><tr class="border-b"><th class="text-left py-2">Order #</th><th class="text-left py-2">Customer</th><th class="text-left py-2">Total</th><th class="text-left py-2">Status</th><th class="text-left py-2">Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach($recent_orders as $order): ?>
                        <tr class="border-b">
                            <td class="py-2"><?= $order['order_number'] ?></td>
                            <td class="py-2"><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td class="py-2"><?= formatRupiah($order['total_amount']) ?></td>
                            <td class="py-2"><span class="px-2 py-1 rounded-full text-xs <?= $order['payment_status'] == 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>"><?= $order['payment_status'] ?></span></td>
                            <td class="py-2"><a href="orders.php?view=<?= $order['id'] ?>" class="text-blue-600"><i class="fas fa-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>