<?php
require_once 'config/database.php';

$order_number = $_GET['order'] ?? '';
if (!$order_number) {
    die("Order tidak ditemukan.");
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$order_number]);
$order = $stmt->fetch();

if (!$order || $order['payment_status'] != 'paid') {
    die("Invoice hanya tersedia untuk pesanan yang sudah lunas.");
}

$items_stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items_stmt->execute([$order['id']]);
$items = $items_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= $order_number ?> - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; padding: 0; margin: 0; }
            .invoice-box { box-shadow: none; padding: 20px; margin: 0; }
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
            background: white;
        }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr.top table td { padding-bottom: 20px; }
        .invoice-box table tr.heading td { background: #f5f5f5; border-bottom: 1px solid #ddd; font-weight: bold; }
        .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
        .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-8">

<div class="no-print text-center mb-4">
    <button onclick="window.print()" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 mr-3">
        <i class="fas fa-print"></i> Cetak Invoice
    </button>
    <button onclick="window.close()" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
        <i class="fas fa-times"></i> Tutup
    </button>
</div>

<div class="invoice-box rounded-xl mx-auto">
    <table>
        <tr class="top">
            <td colspan="2">
                <table>
                    <tr>
                        <td class="title">
                            <i class="fas fa-shoe-prints text-indigo-600"></i>
                            <strong style="font-size: 24px;"> Maroon Run</strong>
                        </td>
                        <td>
                            Invoice #: <?= $order_number ?><br>
                            Tanggal: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?><br>
                            Status: <span class="text-green-600">LUNAS</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <tr class="information">
            <td colspan="2">
                <table>
                    <tr>
                        <td>
                            <strong>PENJUAL</strong><br>
                            Maroon Run - Toko Sepatu Lari<br>
                            Jl. Raya Sepatu No. 123, Jakarta<br>
                            Email: cs@maroonrun.com
                        </td>
                        <td>
                            <strong>PEMBELI</strong><br>
                            <?= htmlspecialchars($order['customer_name']) ?><br>
                            <?= nl2br(htmlspecialchars($order['customer_address'])) ?><br>
                            Email: <?= htmlspecialchars($order['customer_email']) ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <tr class="heading">
            <td colspan="2"><strong>Detail Pesanan</strong></td>
        </tr>
        <tr class="heading">
            <td>Produk</td>
            <td style="text-align: right;">Subtotal</td>
        </tr>
        
        <?php foreach($items as $item): ?>
        <tr class="item">
            <td>
                <?= htmlspecialchars($item['product_name']) ?><br>
                <small><?= $item['quantity'] ?> x <?= formatRupiah($item['price']) ?></small>
            </td>
            <td style="text-align: right;"><?= formatRupiah($item['price'] * $item['quantity']) ?></td>
        </tr>
        <?php endforeach; ?>
        
        <tr class="total">
            <td></td>
            <td style="text-align: right; border-top: 2px solid #eee; padding-top: 10px;">
                <strong>Total: <?= formatRupiah($order['total_amount']) ?></strong>
            </td>
        </tr>
    </table>
    
    <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; text-align: center; font-size: 12px; color: #999;">
        <p>Terima kasih telah berbelanja di Maroon Run!</p>
        <p>Selamat Berbelanja Kembali!</p>
        <p>© 2026 Maroon Run - Toko Sepatu Lari Official</p>
    </div>
</div>

</body>
</html>