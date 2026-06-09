<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: beautyregister.php');
    exit;
}

$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$dateOfBirth = $_POST['date_of_birth'] ?? null;
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if ($password !== $confirmPassword) {
    header('Location: beautyregister.php?error=password-mismatch');
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO users (username, first_name, last_name, email, phone, date_of_birth, password_hash, role)
     VALUES (:username, :first_name, :last_name, :email, :phone, :date_of_birth, :password_hash, :role)'
);

$stmt->execute([
    'username' => strtolower($firstname . '.' . $lastname),
    'first_name' => $firstname,
    'last_name' => $lastname,
    'email' => $email,
    'phone' => $phone,
    'date_of_birth' => $dateOfBirth ?: null,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    'role' => 'customer',
]);

header('Location: beautymanagementsystem.php?registered=1');
exit;
?>

