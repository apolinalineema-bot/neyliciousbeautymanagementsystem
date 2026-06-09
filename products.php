<?php
require_once 'config.php';

header('Content-Type: application/json');

$stmt = $pdo->query('SELECT id, name, category, price, stock, image FROM products ORDER BY name');
echo json_encode($stmt->fetchAll());
?>

