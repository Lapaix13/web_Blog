<?php
require_once 'connect.php';

// รับข้อมูลจากฟอร์ม
$place_id = $_POST['place_id'];
$review_text = $_POST['review_text'];
$rating = $_POST['rating'];

// ตรวจสอบว่าค่าที่ส่งมาถูกต้อง
if (empty($place_id) || empty($rating) || $rating < 1 || $rating > 5) {
    echo "ข้อมูลไม่ถูกต้อง";
    exit;
}

// บันทึกข้อมูลลงฐานข้อมูล
$sql = "INSERT INTO reviews (place_id, review_text, rating) VALUES (:place_id, :review_text, :rating)";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':place_id' => $place_id,
        ':review_text' => $review_text,
        ':rating' => (int)$rating,
    ]);

    echo "Thank you for review🥰 ";
} catch (PDOException $e) {
    echo "เกิดข้อผิดพลาด: " . $e->getMessage();
}
?>
