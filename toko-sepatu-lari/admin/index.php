<?php
session_start();
require_once '../config/database.php';

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

// Hitung statistik
$totalProduk = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$totalStok = $pdo->query("SELECT SUM(stok) FROM produk")->fetchColumn();
$totalNilai = $pdo->query("SELECT SUM(harga * stok) FROM produk")->fetchColumn();

$query = $pdo->query("SELECT * FROM produk ORDER BY created_at DESC");
$produk = $query->fetchAll();

$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">

<!-- Navbar Admin -->
<nav class="bg-gray-900 shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center flex-wrap gap-3">
        <div class="flex items-center gap-3">
            <i class="fas fa-shield-alt text-indigo-400 text-2xl"></i>
            <span class="text-white text-xl font-bold">Admin Panel - Maroon Run</span>
        </div>
        <div class="flex items-center gap-4 flex-wrap">
            <span class="text-gray-300">
                <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['admin_username']) ?>
            </span>
            <a href="../index.php" target="_blank" class="text-gray-300 hover:text-white transition">
                <i class="fas fa-store"></i> Lihat Toko
            </a>
            <a href="logout.php" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mx-auto px-4 py-8">
    <!-- Success Messages -->
    <?php if ($success === 'created'): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-check-circle mr-2"></i> Produk berhasil ditambahkan!
        </div>
    <?php elseif ($success === 'updated'): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-check-circle mr-2"></i> Produk berhasil diperbarui!
        </div>
    <?php elseif ($success === 'deleted'): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-6">
            <i class="fas fa-check-circle mr-2"></i> Produk berhasil dihapus!
        </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Produk</p>
                    <p class="text-3xl font-bold text-gray-800"><?= $totalProduk ?></p>
                </div>
                <i class="fas fa-boxes text-4xl text-indigo-500 opacity-50"></i>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Stok</p>
                    <p class="text-3xl font-bold text-gray-800"><?= number_format($totalStok) ?></p>
                </div>
                <i class="fas fa-cubes text-4xl text-green-500 opacity-50"></i>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Nilai Inventory</p>
                    <p class="text-3xl font-bold text-gray-800">Rp <?= number_format($totalNilai, 0, ',', '.') ?></p>
                </div>
                <i class="fas fa-chart-line text-4xl text-yellow-500 opacity-50"></i>
            </div>
        </div>
    </div>

    <div class="flex justify-between items-center mb-6 flex-wrap gap-3">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-list"></i> Manajemen Produk
        </h1>
        <a href="create.php" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition flex items-center gap-2 shadow-md">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gambar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (count($produk) > 0): ?>
                    <?php foreach ($produk as $item): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $item['id'] ?></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <img src="<?= htmlspecialchars($item['gambar_url'] ?: 'https://via.placeholder.com/50x50?text=No+Image') ?>" 
                                     class="w-12 h-12 object-cover rounded" alt="">
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                <?= htmlspecialchars($item['nama_produk']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 rounded-full text-xs <?= $item['stok'] > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                    <?= $item['stok'] ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="edit.php?id=<?= $item['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="delete.php?id=<?= $item['id'] ?>" class="text-red-600 hover:text-red-900" 
                                   onclick="return confirm('Yakin ingin menghapus produk <?= htmlspecialchars($item['nama_produk']) ?>?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-box-open text-4xl mb-3 block"></i>
                            Belum ada produk. Silakan tambah produk baru.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

<a href="cart/index.php" class="text-white hover:bg-indigo-600 px-3 py-2 rounded-lg transition relative">
    <i class="fas fa-shopping-cart"></i> Keranjang
    <?php if (!empty($_SESSION['cart'])): ?>
        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
            <?= array_sum(array_column($_SESSION['cart'], 'quantity')) ?>
        </span>
    <?php endif; ?>
</a>