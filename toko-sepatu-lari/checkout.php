<?php
require_once 'config/database.php';

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$total = 0;
foreach ($_SESSION['cart'] as $id => $qty) {
    if (isset($_SESSION['cart_items'][$id])) {
        $total += $_SESSION['cart_items'][$id]['price'] * $qty;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $payment_method = $_POST['payment_method'];
    
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = "Semua field harus diisi!";
    } else {
        $order_number = 'MR' . date('Ymd') . rand(1000, 9999);
        
        try {
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_email, customer_phone, customer_address, total_amount, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$order_number, $name, $email, $phone, $address, $total, $payment_method]);
            $order_id = $pdo->lastInsertId();
            
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)");
            foreach ($_SESSION['cart'] as $id => $qty) {
                if (isset($_SESSION['cart_items'][$id])) {
                    $item = $_SESSION['cart_items'][$id];
                    $stmt->execute([$order_id, $id, $item['name'], $item['price'], $qty]);
                }
            }
            
            $pdo->commit();
            
            $_SESSION['cart'] = [];
            $_SESSION['cart_items'] = [];
            
            header("Location: payment.php?order=$order_number");
            exit;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Gagal memproses pesanan: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow-md p-4">
    <div class="container mx-auto">
        <a href="index.php" class="text-2xl font-bold text-indigo-700">
            <i class="fas fa-shoe-prints"></i> Maroon Run
        </a>
    </div>
</nav>

<div class="container mx-auto px-4 py-12 max-w-4xl">
    <h1 class="text-3xl font-bold mb-8">📝 Checkout Pesanan</h1>
    
    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6"><?= $error ?></div>
    <?php endif; ?>
    
    <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Informasi Pengiriman</h2>
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Nama Lengkap *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Email *</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">No. Telepon *</label>
                    <input type="tel" name="phone" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Alamat Lengkap *</label>
                    <textarea name="address" rows="3" required class="w-full px-4 py-2 border rounded-lg"></textarea>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Metode Pembayaran *</label>
                    <select name="payment_method" required class="w-full px-4 py-2 border rounded-lg">
                        <option value="BCA Virtual Account">BCA Virtual Account</option>
                        <option value="Mandiri Virtual Account">Mandiri Virtual Account</option>
                        <option value="BNI Virtual Account">BNI Virtual Account</option>
                        <option value="QRIS">QRIS (Gopay/OVO/Dana)</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700">
                    Lanjutkan ke Pembayaran
                </button>
            </form>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Ringkasan Pesanan</h2>
            <?php foreach ($_SESSION['cart'] as $id => $qty): 
                if (isset($_SESSION['cart_items'][$id])):
                    $item = $_SESSION['cart_items'][$id];
            ?>
            <div class="flex justify-between py-2 border-b">
                <span><?= htmlspecialchars($item['name']) ?> x<?= $qty ?></span>
                <span><?= formatRupiah($item['price'] * $qty) ?></span>
            </div>
            <?php endif; endforeach; ?>
            <div class="flex justify-between py-3 font-bold text-lg border-t mt-2 pt-3">
                <span>Total</span>
                <span class="text-indigo-600"><?= formatRupiah($total) ?></span>
            </div>
        </div>
    </div>
</div>
</body>
</html>