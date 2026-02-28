<?php
require_once '../db.php';

$name = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');

$errors = [];

// Validation with regex
if (!preg_match('/^[A-Za-z0-9\s&.-]{2,100}$/', $name)) {
    $errors[] = 'Invalid business name.';
}
if (!preg_match('/^[A-Za-z0-9\s,.-]{5,200}$/', $address)) {
    $errors[] = 'Invalid address.';
}
if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
    $errors[] = 'Invalid phone format.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email.';
}

if (count($errors) > 0) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO businesses (name, address, phone, email) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $name, $address, $phone, $email);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
?>