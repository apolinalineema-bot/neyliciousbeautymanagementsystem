<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: orders.php');
    exit;
}

$productPrices = [
    'Luxury Lipstick' => 20000,
    'Signature Perfume' => 50000,
    'Glow Body Lotion' => 15000,
    'Face Powder' => 18000,
];

$product = $_POST['product'] ?? '';
$quantity = max(1, (int) ($_POST['quantity'] ?? 1));
$total = ($productPrices[$product] ?? 0) * $quantity;

$stmt = $pdo->prepare(
    'INSERT INTO orders (customer_name, product_name, quantity, payment_method, total_amount, status)
     VALUES (:customer_name, :product_name, :quantity, :payment_method, :total_amount, :status)'
);

$stmt->execute([
    'customer_name' => trim($_POST['customer'] ?? ''),
    'product_name' => $product,
    'quantity' => $quantity,
    'payment_method' => trim($_POST['payment'] ?? 'Cash'),
    'total_amount' => $total,
    'status' => 'Pending',
]);

header('Location: orders.php?saved=1');
exit;
?>

