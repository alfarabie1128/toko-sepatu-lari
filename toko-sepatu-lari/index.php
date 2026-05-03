<?php
require_once 'config/database.php';
$query = $pdo->query("SELECT * FROM produk ORDER BY created_at DESC LIMIT 8");
$products = $query->fetchAll();
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Maroon Run - Toko Sepatu Lari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .hero-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .product-card { transition: transform 0.3s ease; }
        .product-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <a href="index.php" class="text-2xl font-bold text-indigo-700">
            <i class="fas fa-shoe-prints"></i> Maroon Run
        </a>
        <div class="flex items-center gap-4">
            <a href="shop.php" class="text-gray-700 hover:text-indigo-600">Shop</a>
            <a href="cart.php" class="relative text-gray-700 hover:text-indigo-600">
                <i class="fas fa-shopping-cart text-xl"></i>
                <?php if($cart_count > 0): ?>
                <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5"><?= $cart_count ?></span>
                <?php endif; ?>
            </a>
            <a href="admin/login.php" class="text-gray-700 hover:text-indigo-600">
                <i class="fas fa-user-cog"></i>
            </a>
        </div>
    </div>
</nav>

<section class="hero-section text-white py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">PUSAT SEPATU LARI TERBAIK</h1>
        <p class="text-lg md:text-xl mb-8">Temukan sepatu lari favoritmu untuk performa maksimal</p>
        <a href="shop.php" class="bg-white text-indigo-700 px-8 py-3 rounded-full font-semibold hover:bg-gray-100">
            Belanja Sekarang <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

<div class="container mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-center mb-12">Koleksi Sepatu Lari</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach($products as $product): ?>
        <div class="product-card bg-white rounded-xl shadow-md overflow-hidden">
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
    </div>
</div>

<footer class="bg-gray-800 text-white py-8">
    <div class="container mx-auto px-4 text-center">
        <p>&copy; 2026 Maroon Run - Toko Sepatu Lari</p>
        <p class="text-sm text-gray-400 mt-2">Selamat berbelanja!</p>
    </div>
</footer>
</body>
</html>