<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รีวิวสถานที่</title>
    <style>
        /* สไตล์สำหรับพื้นที่แสดงคอมเม้นต์ที่สามารถเลื่อนได้ */
        .reviews-container {
            max-height: 300px; /* ความสูงสูงสุด */
            overflow-y: auto; /* เลื่อนแนวตั้ง */
            border: 1px solid #ccc; /* ขอบของกล่อง */
            padding: 10px;
            margin-top: 20px;
        }
        .review-item {
            margin-bottom: 15px;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .review-item p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    
        <?php
        require_once '../connect.php';

        // เขียน SQL Query
        $sql = "SELECT place_id, review_text, rating, created_at FROM reviews WHERE place_id = 'Supanniga Eating Room by the River' ORDER BY created_at DESC";
        $stmt = $pdo->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // ตรวจสอบว่ามีข้อมูลหรือไม่
        if (count($rows) > 0): 
            foreach ($rows as $row): ?>
                <div class="review-item">
                    <p><strong>ผู้ใช้งาน:</strong> <?php echo htmlspecialchars($row['review_text']); ?></p>
                    <p><strong>คะแนน:</strong> <?php echo htmlspecialchars($row['rating']); ?>/5</p>
                    <p><strong>วันที่รีวิว:</strong> <?php echo htmlspecialchars($row['created_at']); ?></p>
                </div>
            <?php endforeach; 
        else: ?>
            <p>ยังไม่มีรีวิวสำหรับสถานที่นี้</p>
        <?php endif;

        // ไม่ต้องปิด connection เพราะ PDO จัดการเอง
        ?>
    
</body>
</html>
