<?php
require_once '../config/database.php';
redirectIfNotAdmin();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM produk WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) { die("Produk tidak ditemukan."); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $stok = $_POST['stok'];
    $gambar_url = $_POST['gambar_url'];
    
    $update = $pdo->prepare("UPDATE produk SET nama_produk=?, harga=?, deskripsi=?, stok=?, gambar_url=? WHERE id=?");
    if ($update->execute([$nama, $harga, $deskripsi, $stok, $gambar_url, $id])) {
        header("Location: products.php?success=updated");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">
<div class="container mx-auto px-4 py-12 max-w-2xl">
    <div class="bg-white rounded-lg shadow p-8">
        <div class="flex items-center mb-6">
            <a href="products.php" class="text-indigo-600 hover:text-indigo-800 mr-4"><i class="fas fa-arrow-left fa-lg"></i></a>
            <h1 class="text-2xl font-bold">Edit Produk</h1>
        </div>
        <form method="POST">
            <div class="mb-4"><label class="block text-gray-700 mb-2">Nama Produk</label><input type="text" name="nama_produk" value="<?= htmlspecialchars($product['nama_produk']) ?>" class="w-full px-4 py-2 border rounded-lg" required></div>
            <div class="mb-4"><label class="block text-gray-700 mb-2">Harga</label><input type="number" name="harga" value="<?= $product['harga'] ?>" class="w-full px-4 py-2 border rounded-lg" required></div>
            <div class="mb-4"><label class="block text-gray-700 mb-2">Deskripsi</label><textarea name="deskripsi" rows="4" class="w-full px-4 py-2 border rounded-lg"><?= htmlspecialchars($product['deskripsi']) ?></textarea></div>
            <div class="mb-4"><label class="block text-gray-700 mb-2">Stok</label><input type="number" name="stok" value="<?= $product['stok'] ?>" class="w-full px-4 py-2 border rounded-lg"></div>
            <div class="mb-6"><label class="block text-gray-700 mb-2">URL Gambar</label><input type="url" name="gambar_url" value="<?= htmlspecialchars($product['gambar_url']) ?>" class="w-full px-4 py-2 border rounded-lg"></div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700"><i class="fas fa-save"></i> Update Produk</button>
        </form>
    </div>
</div>
</body>
</html>