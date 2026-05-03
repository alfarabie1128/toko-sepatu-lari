<?php
require_once '../config/database.php';
redirectIfNotAdmin();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
$stmt->execute([$id]);

header("Location: products.php?success=deleted");
exit;
?>