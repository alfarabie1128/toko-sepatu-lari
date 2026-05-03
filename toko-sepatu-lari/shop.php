<?php
require_once 'config/database.php';
$search = isset($_GET['search']) ? '%' . $_GET['search'] . '%' : '%';
$stmt = $pdo->prepare("SELECT * FROM produk WHERE nama_produk LIKE ? ORDER BY created_at DESC");
$stmt->execute([$search]);
$products = $stmt->fetchAll();
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Produk - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <a href="index.php" class="text-2xl font-bold text-indigo-700">
            <i class="fas fa-shoe-prints"></i> Maroon Run
        </a>
        <div class="flex items-center gap-4">
            <a href="cart.php" class="relative text-gray-700 hover:text-indigo-600">
                <i class="fas fa-shopping-cart text-xl"></i>
                <?php if($cart_count > 0): ?>
                <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5"><?= $cart_count ?></span>
                <?php endif; ?>
            </a>
            <a href="index.php" class="text-gray-700 hover:text-indigo-600">Beranda</a>
        </div>
    </div>
</nav>

<div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Semua Produk</h1>
    
    <form method="GET" class="mb-8">
        <div class="flex gap-2">
            <input type="text" name="search" placeholder="Cari sepatu lari..." 
                   class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                   value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                <i class="fas fa-search"></i> Cari
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php if(count($products) > 0): ?>
            <?php foreach($products as $product): ?>
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                <img src="<?= htmlspecialchars($product['gambar_url'] ?: 'https://via.placeholder.com/300') ?>" class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="font-bold text-lg"><?= htmlspecialchars($product['nama_produk']) ?></h3>
                    <p class="text-indigo-600 font-bold text-xl"><?= formatRupiah($product['harga']) ?></p>
                    <p class="text-gray-500 text-sm">Stok: <?= $product['stok'] ?></p>
                    <form action="cart.php" method="POST" class="mt-3">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['nama_produk']) ?>">
                        <input type="hidden" name="product_price" value="<?= $product['harga'] ?>">
                        <button type="submit" name="add_to_cart" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">
                            <i class="fas fa-cart-plus"></i> Tambah
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full text-center py-12">
                <i class="fas fa-box-open text-gray-400 text-5xl mb-3"></i>
                <p class="text-gray-500">Produk tidak ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>