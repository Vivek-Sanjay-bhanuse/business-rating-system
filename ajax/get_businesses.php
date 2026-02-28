<?php
require_once '../db.php';

$query = "SELECT b.*, 
                 COALESCE(AVG(r.rating), 0) as avg_rating,
                 COUNT(r.id) as rating_count
          FROM businesses b
          LEFT JOIN ratings r ON b.id = r.business_id
          GROUP BY b.id
          ORDER BY b.id DESC";

$result = $conn->query($query);
$businesses = [];

while ($row = $result->fetch_assoc()) {
    $row['avg_rating'] = round($row['avg_rating'], 1);
    $businesses[] = $row;
}

header('Content-Type: application/json');
echo json_encode($businesses);
?>