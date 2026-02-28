<?php
require_once '../db.php';

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT id, name, address, phone, email FROM businesses WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$business = $result->fetch_assoc();

header('Content-Type: application/json');
echo json_encode($business);
?>