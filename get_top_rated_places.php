<?php

require_once 'connect.php';

// SQL Query
$sql = "
    SELECT 
        place_id,
        AVG(rating) AS average_rating,
        COUNT(*) AS review_count,
        MAX(image_url) AS image_url -- ใช้ MAX หรือ SELECT URL ล่าสุด
    FROM reviews
    GROUP BY place_id
    ORDER BY average_rating DESC, review_count DESC
    LIMIT 5;
";

$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($rows ? $rows : []);

?>