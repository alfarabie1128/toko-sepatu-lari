<?php
require_once 'config/database.php';

if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }
if (!isset($_SESSION['cart_items'])) { $_SESSION['cart_items'] = []; }

if (isset($_POST['add_to_cart'])) {
    $id = $_POST['product_id'];
    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
        $_SESSION['cart_items'][$id] = ['id' => $id, 'name' => $name, 'price' => $price];
    }
    header('Location: cart.php');
    exit;
}

if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
            unset($_SESSION['cart_items'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header('Location: cart.php');
    exit;
}

if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    unset($_SESSION['cart_items'][$id]);
    header('Location: cart.php');
    exit;
}

if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    $_SESSION['cart_items'] = [];
    header('Location: cart.php');
    exit;
}

$total = 0;
$cart_items = [];
foreach ($_SESSION['cart'] as $id => $qty) {
    if (isset($_SESSION['cart_items'][$id])) {
        $item = $_SESSION['cart_items'][$id];
        $item['quantity'] = $qty;
        $item['subtotal'] = $item['price'] * $qty;
        $cart_items[] = $item;
        $total += $item['subtotal'];
    }
}
$cart_count = array_sum($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow-md p-4">
    <div class="container mx-auto flex justify-between items-center">
        <a href="index.php" class="text-2xl font-bold text-indigo-700">
            <i class="fas fa-shoe-prints"></i> Maroon Run
        </a>
        <a href="shop.php" class="text-gray-600 hover:text-indigo-600">
            <i class="fas fa-arrow-left"></i> Lanjutkan Belanja
        </a>
    </div>
</nav>

<div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">🛒 Keranjang Belanja</h1>
    
    <?php if (empty($cart_items)): ?>
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <i class="fas fa-shopping-cart text-gray-300 text-6xl mb-4"></i>
            <p class="text-gray-500 text-lg">Keranjang belanja masih kosong</p>
            <a href="shop.php" class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                Mulai Belanja
            </a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="p-4 text-left">Produk</th>
                            <th class="p-4 text-left">Harga</th>
                            <th class="p-4 text-left">Jumlah</th>
                            <th class="p-4 text-left">Subtotal</th>
                            <th class="p-4 text-left"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_items as $item): ?>
                        <tr class="border-b">
                            <td class="p-4"><?= htmlspecialchars($item['name']) ?></td>
                            <td class="p-4"><?= formatRupiah($item['price']) ?></td>
                            <td class="p-4">
                                <input type="number" name="quantity[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="1" class="w-20 px-2 py-1 border rounded">
                            </td>
                            <td class="p-4"><?= formatRupiah($item['subtotal']) ?></td>
                            <td class="p-4">
                                <a href="?remove=<?= $item['id'] ?>" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="p-4 text-right font-bold">Total:</td>
                            <td class="p-4 font-bold text-xl text-indigo-600"><?= formatRupiah($total) ?></td>
                            <td class="p-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="flex justify-between mt-6">
                <div>
                    <button type="submit" name="update_cart" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700">
                        <i class="fas fa-sync-alt"></i> Update
                    </button>
                    <a href="?clear=1" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 ml-2" onclick="return confirm('Kosongkan keranjang?')">
                        <i class="fas fa-trash-alt"></i> Kosongkan
                    </a>
                </div>
                <a href="checkout.php" class="bg-indigo-600 text-white px-8 py-2 rounded-lg hover:bg-indigo-700">
                    Checkout <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </form>
    <?php endif; ?>
</div>
</body>
</html>