<?php
require_once '../db.php';

$business_id = intval($_POST['business_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$rating = floatval($_POST['rating'] ?? 0);

$errors = [];

// Validate
if ($business_id <= 0) {
    $errors[] = 'Invalid business.';
}
if (!preg_match('/^[A-Za-z\s]{2,50}$/', $name)) {
    $errors[] = 'Name must be 2-50 letters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email.';
}
if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
    $errors[] = 'Invalid phone format.';
}

$ratingStep = round($rating * 2);

if (
    $rating < 0.5 ||
    $rating > 5 ||
    ($ratingStep % 1 !== 0) ||
    $ratingStep < 1 ||
    $ratingStep > 10
) {
    $errors[] = 'Rating must be between 0.5 and 5 in steps of 0.5.';
} else {
    $rating = $ratingStep / 2;
}

if (count($errors) > 0) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Check if rating exists with same email OR same phone for this business
$stmt = $conn->prepare("SELECT id FROM ratings WHERE business_id = ? AND (email = ? OR phone = ?) LIMIT 1");
$stmt->bind_param('iss', $business_id, $email, $phone);
$stmt->execute();
$result = $stmt->get_result();
$existing = $result->fetch_assoc();

if ($existing) {
    // Update existing rating
    $stmt = $conn->prepare("UPDATE ratings SET name=?, email=?, phone=?, rating=? WHERE id=?");
    $stmt->bind_param('sssdi', $name, $email, $phone, $rating, $existing['id']);
} else {
    // Insert new rating
    $stmt = $conn->prepare("INSERT INTO ratings (business_id, name, email, phone, rating) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('isssd', $business_id, $name, $email, $phone, $rating);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
?>