<?php
require_once '../config/database.php';
redirectIfNotAdmin();

$products = $pdo->query("SELECT * FROM produk ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex">
    <div class="w-64 bg-indigo-800 min-h-screen text-white">
        <div class="p-6"><h2 class="text-2xl font-bold"><i class="fas fa-shoe-prints"></i> Maroon Run</h2><p class="text-sm text-indigo-300">Admin Panel</p></div>
        <nav class="mt-6">
            <a href="dashboard.php" class="block py-3 px-6 hover:bg-indigo-700"> <i class="fas fa-tachometer-alt mr-2"></i> Dashboard</a>
            <a href="products.php" class="block py-3 px-6 bg-indigo-900 hover:bg-indigo-700"> <i class="fas fa-boxes mr-2"></i> Produk</a>
            <a href="orders.php" class="block py-3 px-6 hover:bg-indigo-700"> <i class="fas fa-shopping-cart mr-2"></i> Pesanan</a>
            <a href="logout.php" class="block py-3 px-6 hover:bg-indigo-700 mt-10"> <i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
        </nav>
    </div>
    
    <div class="flex-1 p-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Manajemen Produk</h1>
            <a href="create.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"><i class="fas fa-plus"></i> Tambah Produk</a>
        </div>
        
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b"><tr><th class="p-4 text-left">ID</th><th class="p-4 text-left">Gambar</th><th class="p-4 text-left">Nama</th><th class="p-4 text-left">Harga</th><th class="p-4 text-left">Stok</th><th class="p-4 text-left">Aksi</th></tr></thead>
                <tbody>
                    <?php foreach($products as $product): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4"><?= $product['id'] ?></td>
                        <td class="p-4"><img src="<?= htmlspecialchars($product['gambar_url'] ?: 'https://via.placeholder.com/50') ?>" class="w-12 h-12 object-cover rounded"></td>
                        <td class="p-4"><?= htmlspecialchars($product['nama_produk']) ?></td>
                        <td class="p-4"><?= formatRupiah($product['harga']) ?></td>
                        <td class="p-4"><?= $product['stok'] ?></td>
                        <td class="p-4">
                            <a href="edit.php?id=<?= $product['id'] ?>" class="text-blue-600 hover:text-blue-800 mr-3"><i class="fas fa-edit"></i></a>
                            <a href="delete.php?id=<?= $product['id'] ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin hapus?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>