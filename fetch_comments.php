<?php

require_once 'connect.php';

// Query ดึงคอมเมนต์ทั้งหมด
$stmt = $pdo->query("SELECT place_id, review_text, rating, created_at FROM reviews ORDER BY place_id, created_at DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// เริ่มแสดงผล

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ความคิดเห็นสถานที่</title>
    <link rel ="stylesheet" href="css/fetch.comment.css">
</head>
<body>
    <h1>ความคิดเห็นเกี่ยวกับสถานที่</h1>
    <?php
    if (count($rows) > 0) {
        $currentPlace = '';
        foreach ($rows as $row) {
            if ($currentPlace !== $row['place_id']) {
                if ($currentPlace !== '') {
                    echo "</div>";
                }
                $currentPlace = $row['place_id'];
                echo "<div class='place'><h2>" . htmlspecialchars($currentPlace) . "</h2>";
            }
            echo "<div class='comment'>";
            echo "<p><strong>ความคิดเห็น:</strong> " . htmlspecialchars($row['review_text']) . "</p>";
            echo "<p><strong>คะแนน:</strong> " . htmlspecialchars($row['rating']) . " ดาว</p>";
            echo "<p><em>วันที่: " . htmlspecialchars($row['created_at']) . "</em></p>";
            echo "</div>";
        }
        echo "</div>";
    } else {
        echo "<p>ไม่มีความคิดเห็นในระบบ</p>";
    }
    ?>
</body>
</html>

