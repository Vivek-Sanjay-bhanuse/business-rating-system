<?php
require_once '../db.php';

$id = intval($_POST['id'] ?? 0);

$stmt = $conn->prepare("DELETE FROM businesses WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}
?>