<?php
require_once '../config/database.php';
redirectIfNotAdmin();

// Verifikasi pembayaran
if (isset($_POST['verify_payment'])) {
    $order_id = $_POST['order_id'];
    $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'paid', payment_verified_at = NOW() WHERE id = ?");
    $stmt->execute([$order_id]);
    header("Location: orders.php?verified=1");
    exit;
}

if (isset($_POST['reject_payment'])) {
    $order_id = $_POST['order_id'];
    $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'failed', payment_proof = NULL WHERE id = ?");
    $stmt->execute([$order_id]);
    header("Location: orders.php?rejected=1");
    exit;
}

// Update status pesanan
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $payment_status = $_POST['payment_status'];
    $order_status = $_POST['order_status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET payment_status = ?, order_status = ? WHERE id = ?");
    $stmt->execute([$payment_status, $order_status, $order_id]);
    header("Location: orders.php?updated=1");
    exit;
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();

$detail_order = null;
$order_items = [];
if (isset($_GET['view'])) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$_GET['view']]);
    $detail_order = $stmt->fetch();
    if ($detail_order) {
        $items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $items->execute([$detail_order['id']]);
        $order_items = $items->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan - Maroon Run Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100">

<div class="flex">
    <div class="w-64 bg-indigo-800 min-h-screen text-white">
        <div class="p-6"><h2 class="text-2xl font-bold"><i class="fas fa-shoe-prints"></i> Maroon Run</h2></div>
        <nav class="mt-6">
            <a href="dashboard.php" class="block py-3 px-6 hover:bg-indigo-700"><i class="fas fa-tachometer-alt mr-2"></i> Dashboard</a>
            <a href="products.php" class="block py-3 px-6 hover:bg-indigo-700"><i class="fas fa-boxes mr-2"></i> Produk</a>
            <a href="orders.php" class="block py-3 px-6 bg-indigo-900"><i class="fas fa-shopping-cart mr-2"></i> Pesanan</a>
            <a href="logout.php" class="block py-3 px-6 hover:bg-indigo-700 mt-10"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
        </nav>
    </div>
    
    <div class="flex-1 p-8">
        <h1 class="text-3xl font-bold mb-8">Manajemen Pesanan</h1>
        
        <?php if(isset($_GET['verified'])): ?><div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">Pembayaran diverifikasi!</div><?php endif; ?>
        <?php if(isset($_GET['updated'])): ?><div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">Status berhasil diupdate!</div><?php endif; ?>
        
        <div class="grid md:grid-cols-3 gap-6">
            <div class="md:col-span-2 bg-white rounded-lg shadow">
                <div class="p-6 border-b"><h2 class="text-xl font-bold">Semua Pesanan</h2></div>
                <div class="p-6">
                    <table class="w-full">
                        <thead><tr class="border-b"><th class="text-left py-2">Order #</th><th class="text-left py-2">Customer</th><th class="text-left py-2">Total</th><th class="text-left py-2">Status</th><th></th></tr></thead>
                        <tbody>
                            <?php foreach($orders as $order): ?>
                            <tr class="border-b">
                                <td class="py-2"><?= $order['order_number'] ?></td>
                                <td class="py-2"><?= htmlspecialchars($order['customer_name']) ?></td>
                                <td class="py-2"><?= formatRupiah($order['total_amount']) ?></td>
                                <td class="py-2"><span class="px-2 py-1 rounded-full text-xs <?= $order['payment_status']=='paid'?'bg-green-100 text-green-700':'bg-yellow-100 text-yellow-700' ?>"><?= $order['payment_status'] ?></span></td>
                                <td class="py-2"><a href="?view=<?= $order['id'] ?>" class="text-blue-600"><i class="fas fa-eye"></i></a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b"><h2 class="text-xl font-bold">Detail Pesanan</h2></div>
                <div class="p-6">
                    <?php if($detail_order): ?>
                        <p><strong>Order #:</strong> <?= $detail_order['order_number'] ?></p>
                        <p><strong>Customer:</strong> <?= htmlspecialchars($detail_order['customer_name']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($detail_order['customer_email']) ?></p>
                        <p><strong>Telepon:</strong> <?= htmlspecialchars($detail_order['customer_phone']) ?></p>
                        <p><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($detail_order['customer_address'])) ?></p>
                        <p><strong>Metode:</strong> <?= $detail_order['payment_method'] ?></p>
                        <p><strong>Total:</strong> <?= formatRupiah($detail_order['total_amount']) ?></p>
                        
                        <div class="mt-4"><strong>Produk:</strong>
                            <ul class="list-disc pl-5 mt-2">
                                <?php foreach($order_items as $item): ?>
                                <li><?= htmlspecialchars($item['product_name']) ?> x<?= $item['quantity'] ?> - <?= formatRupiah($item['price'] * $item['quantity']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <?php if($detail_order['payment_proof'] && $detail_order['payment_status'] != 'paid'): ?>
                        <div class="mt-4 border-t pt-4">
                            <h4 class="font-bold">Bukti Pembayaran</h4>
                            <?php $ext = pathinfo($detail_order['payment_proof'], PATHINFO_EXTENSION); ?>
                            <?php if(in_array(strtolower($ext), ['jpg','jpeg','png'])): ?>
                                <img src="../<?= $detail_order['payment_proof'] ?>" class="max-w-full max-h-48 mt-2 border rounded">
                            <?php else: ?>
                                <a href="../<?= $detail_order['payment_proof'] ?>" target="_blank" class="text-blue-600">Lihat PDF</a>
                            <?php endif; ?>
                            <div class="flex gap-2 mt-3">
                                <form method="POST"><input type="hidden" name="order_id" value="<?= $detail_order['id'] ?>"><button type="submit" name="verify_payment" class="bg-green-600 text-white px-3 py-1 rounded text-sm">Verifikasi</button></form>
                                <form method="POST"><input type="hidden" name="order_id" value="<?= $detail_order['id'] ?>"><button type="submit" name="reject_payment" class="bg-red-600 text-white px-3 py-1 rounded text-sm">Tolak</button></form>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" class="mt-4 border-t pt-4">
                            <input type="hidden" name="order_id" value="<?= $detail_order['id'] ?>">
                            <div class="mb-2"><label class="text-sm">Payment Status</label><select name="payment_status" class="w-full px-2 py-1 border rounded text-sm"><option value="pending" <?= $detail_order['payment_status']=='pending'?'selected':''?>>Pending</option><option value="paid" <?= $detail_order['payment_status']=='paid'?'selected':''?>>Paid</option><option value="failed" <?= $detail_order['payment_status']=='failed'?'selected':''?>>Failed</option></select></div>
                            <div class="mb-2"><label class="text-sm">Order Status</label><select name="order_status" class="w-full px-2 py-1 border rounded text-sm"><option value="new" <?= $detail_order['order_status']=='new'?'selected':''?>>New</option><option value="processed" <?= $detail_order['order_status']=='processed'?'selected':''?>>Processed</option><option value="shipped" <?= $detail_order['order_status']=='shipped'?'selected':''?>>Shipped</option><option value="completed" <?= $detail_order['order_status']=='completed'?'selected':''?>>Completed</option><option value="cancelled" <?= $detail_order['order_status']=='cancelled'?'selected':''?>>Cancelled</option></select></div>
                            <button type="submit" name="update_status" class="w-full bg-indigo-600 text-white py-1 rounded text-sm">Update Status</button>
                        </form>
                    <?php else: ?>
                        <p class="text-gray-500 text-center">Klik "Detail" pada pesanan</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>