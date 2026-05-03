<?php
require_once 'config/database.php';

$order_number = $_GET['order'] ?? '';
if (!$order_number) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$order_number]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

$va_number = '888' . date('Ymd') . $order['id'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['payment_proof'])) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $file_ext = strtolower(pathinfo($_FILES["payment_proof"]["name"], PATHINFO_EXTENSION));
    $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '', $order_number) . '.' . $file_ext;
    $target_file = $target_dir . $file_name;
    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
    
    if ($_FILES["payment_proof"]["size"] > 5000000) {
        $error = "Ukuran file terlalu besar (max 5MB)!";
    } elseif (!in_array($file_ext, $allowed)) {
        $error = "Hanya file JPG, JPEG, PNG & PDF yang diperbolehkan!";
    } elseif (move_uploaded_file($_FILES["payment_proof"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("UPDATE orders SET payment_proof = ? WHERE order_number = ?");
        if ($stmt->execute([$target_file, $order_number])) {
            $message = "✅ Bukti pembayaran berhasil diupload! Admin akan segera memverifikasi.";
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
            $stmt->execute([$order_number]);
            $order = $stmt->fetch();
        } else {
            $error = "Gagal menyimpan ke database!";
        }
    } else {
        $error = "Gagal upload file!";
    }
}

$is_verified = ($order['payment_status'] == 'paid');
$has_proof = !empty($order['payment_proof']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Pembayaran - Maroon Run</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @media (max-width: 640px) {
            .va-number { font-size: 1.2rem; word-break: break-all; }
        }
    </style>
</head>
<body class="bg-gray-100">

<div class="container mx-auto px-4 py-8 max-w-3xl">
    <div class="bg-white rounded-xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-6 text-white">
            <div class="flex justify-between items-start flex-wrap gap-2">
                <div>
                    <i class="fas fa-receipt text-3xl mb-2"></i>
                    <h1 class="text-2xl font-bold">Detail Pembayaran</h1>
                    <p class="text-indigo-200 text-sm mt-1">Order #<?= $order_number ?></p>
                </div>
                <?php if($is_verified): ?>
                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm">
                    <i class="fas fa-check-circle"></i> LUNAS
                </span>
                <?php elseif($has_proof): ?>
                <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm">
                    <i class="fas fa-clock"></i> Menunggu Verifikasi
                </span>
                <?php else: ?>
                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm">
                    <i class="fas fa-hourglass-half"></i> Belum Bayar
                </span>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="p-6">
            <?php if($message): ?>
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6"><?= $message ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6"><?= $error ?></div>
            <?php endif; ?>

            <?php if($is_verified): ?>
                <div class="text-center mb-6">
                    <i class="fas fa-check-circle text-green-500 text-5xl mb-3"></i>
                    <h2 class="text-2xl font-bold text-green-600">PEMBAYARAN TELAH DIVERIFIKASI!</h2>
                    <p class="text-gray-600 mt-2">Terima kasih telah berbelanja di Maroon Run.</p>
                    <p class="text-gray-500 mt-1">Selamat Berbelanja Kembali!</p>
                </div>
                <div class="text-center">
                    <a href="invoice.php?order=<?= $order_number ?>" target="_blank" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 inline-flex items-center">
                        <i class="fas fa-download mr-2"></i> Download Invoice
                    </a>
                    <a href="index.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 inline-flex items-center ml-3">
                        <i class="fas fa-home mr-2"></i> Beranda
                    </a>
                </div>
            <?php else: ?>
                <div class="bg-gray-50 rounded-lg p-6 mb-6 border-2 border-dashed border-indigo-200 text-center">
                    <h3 class="font-bold text-lg mb-3">
                        <i class="fas fa-credit-card text-indigo-600 mr-2"></i>
                        Virtual Account Number
                    </h3>
                    <p class="text-2xl md:text-3xl font-mono font-bold text-indigo-700 tracking-wider va-number"><?= $va_number ?></p>
                    <button onclick="copyVA()" class="mt-2 text-sm text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-copy"></i> Salin Nomor VA
                    </button>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="font-bold text-lg mb-3">Informasi Pembayaran</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between border-b py-2">
                            <span class="text-gray-600">Metode</span>
                            <span class="font-medium"><?= $order['payment_method'] ?></span>
                        </div>
                        <div class="flex justify-between border-b py-2">
                            <span class="text-gray-600">Total Pembayaran</span>
                            <span class="font-bold text-indigo-600 text-xl"><?= formatRupiah($order['total_amount']) ?></span>
                        </div>
                        <div class="flex justify-between border-b py-2">
                            <span class="text-gray-600">Batas Pembayaran</span>
                            <span class="text-red-600"><?= date('d/m/Y H:i', strtotime('+24 hours')) ?> WIB</span>
                        </div>
                    </div>
                </div>
                
                <div class="border rounded-lg p-6 mb-6">
                    <h3 class="font-bold text-lg mb-3">
                        <i class="fas fa-upload text-indigo-600 mr-2"></i>
                        Upload Bukti Pembayaran
                    </h3>
                    
                    <?php if($has_proof): ?>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <p class="text-green-700">✅ Bukti pembayaran sudah diupload. Menunggu verifikasi admin.</p>
                            <div class="mt-2">
                                <a href="<?= $order['payment_proof'] ?>" target="_blank" class="text-indigo-600">Lihat Bukti</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-indigo-400 transition"
                                 onclick="document.getElementById('fileInput').click()">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2"></i>
                                <p class="text-gray-500">Klik untuk upload bukti transfer</p>
                                <p class="text-xs text-gray-400">Format: JPG, PNG, PDF (Max 5MB)</p>
                                <input type="file" name="payment_proof" id="fileInput" class="hidden" accept="image/*,application/pdf" required onchange="this.form.submit()">
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
                
                <div class="bg-blue-50 rounded-lg p-4 text-sm">
                    <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                    <strong class="text-blue-800">Instruksi Pembayaran:</strong>
                    <ol class="list-decimal list-inside mt-2 text-blue-800">
                        <li>Transfer sesuai nominal ke Virtual Account</li>
                        <li>Upload bukti transfer melalui form di atas</li>
                        <li>Admin akan verifikasi dalam max 1x24 jam</li>
                        <li>Invoice akan tersedia setelah pembayaran diverifikasi</li>
                    </ol>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function copyVA() {
    const va = document.querySelector('.va-number').innerText;
    navigator.clipboard.writeText(va);
    alert('Nomor VA berhasil disalin: ' + va);
}
</script>
</body>
</html>