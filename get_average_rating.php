<?php

require_once 'connect.php';

// รับค่า place_id จาก URL หรือ request
$place_id = isset($_GET['place_id']) ? $_GET['place_id'] : '';

header('Content-Type: application/json; charset=utf-8');

if ($place_id === '') {
    echo json_encode(['average_rating' => 0, 'review_count' => 0]);
    exit;
}

// คำนวณคะแนนเฉลี่ยจากการรีวิว
$sql = "SELECT AVG(rating) AS average_rating, COUNT(id) AS review_count FROM reviews WHERE place_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$place_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo json_encode(['average_rating' => 0, 'review_count' => 0]);
    exit;
}

// ส่งค่าคะแนนเฉลี่ยและจำนวนรีวิวกลับไป
$average_rating = round($row['average_rating'], 1);
$review_count = $row['review_count'];

echo json_encode(['average_rating' => $average_rating, 'review_count' => $review_count]);
?>
