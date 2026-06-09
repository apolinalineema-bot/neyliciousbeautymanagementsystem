<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: appointments.php');
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO appointments (customer_name, phone, service, staff, appointment_date, appointment_time, notes)
     VALUES (:customer_name, :phone, :service, :staff, :appointment_date, :appointment_time, :notes)'
);

$stmt->execute([
    'customer_name' => trim($_POST['customer_name'] ?? ''),
    'phone' => trim($_POST['phone'] ?? ''),
    'service' => trim($_POST['service'] ?? ''),
    'staff' => trim($_POST['staff'] ?? ''),
    'appointment_date' => $_POST['appointment_date'] ?? null,
    'appointment_time' => $_POST['appointment_time'] ?? null,
    'notes' => trim($_POST['notes'] ?? ''),
]);

header('Location: appointments.php?booked=1');
exit;
?>

