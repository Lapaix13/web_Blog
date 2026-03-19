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
        // เชื่อมต่อกับฐานข้อมูล
        $conn = new mysqli("localhost", "u190237214_sN2X6", "o;w]3lo9@Mw", "u190237214_6dZPx");

        // ตรวจสอบการเชื่อมต่อ
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // เขียน SQL Query
        $sql = "SELECT place_id, review_text, rating, created_at FROM reviews WHERE place_id = 'สวนสันติชัยปราการ' ORDER BY created_at DESC";
        $result = $conn->query($sql);

        // ตรวจสอบว่ามีข้อมูลหรือไม่
        if ($result->num_rows > 0): 
            while ($row = $result->fetch_assoc()): ?>
                <div class="review-item">
                    <p><strong>ผู้ใช้งาน:</strong> <?php echo htmlspecialchars($row['review_text']); ?></p>
                    <p><strong>คะแนน:</strong> <?php echo htmlspecialchars($row['rating']); ?>/5</p>
                    <p><strong>วันที่รีวิว:</strong> <?php echo htmlspecialchars($row['created_at']); ?></p>
                </div>
            <?php endwhile; 
        else: ?>
            <p>ยังไม่มีรีวิวสำหรับสถานที่นี้</p>
        <?php endif;

        // ปิดการเชื่อมต่อ
        $conn->close();
        ?>
    
</body>
</html>



//หน้ารีวิว

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review</title>
    <style>
        textarea {
            width: 100%; /* ทำให้กล่องข้อความเต็มความกว้าง */
            height: 150px; /* ความสูงของกล่องข้อความ */
            padding: 10px; /* เพิ่มพื้นที่ภายในกล่อง */
            font-size: 16px; /* ขนาดตัวอักษร */
            border: 1px solid #ccc; /* กรอบรอบๆ กล่อง */
            border-radius: 5px; /* มุมกล่องมีความโค้ง */
        }

        .rating {
            display: inline-flex;
            flex-direction: row-reverse;
            gap: 5px;
            font-size: 30px;
            cursor: pointer;
            color: #ccc;
        }

        .rating span.selected,
        .rating span.selected ~ span {
            color: gold; /* เปลี่ยนสีเฉพาะดาวที่เลือกและดาวก่อนหน้า */
        }

        .reviews-container {
            max-height: 400px; /* ความสูงสูงสุด */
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

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 18px; /* ปรับขนาดตัวอักษรให้ใหญ่ขึ้น */
        }

        header {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 10px 20px;
            background-color: white;
        }

        header img {
            height: 150px;
            margin-right: 20px;
        }

        .hero {
            background-image: url('../image/28458093993_09a8804263_k1.jpg');
            height: 500px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .hero h1 {
            position: absolute;
            bottom: 20px;
            left: 20px;
            color: white;
            font-size: 60px; /* ปรับขนาดตัวอักษรใน hero */
            background-color: rgba(0, 0, 0, 0.5);
            padding: 10px;
        }

        .tab-bar {
            display: flex;
            background-color: #8f0606;
            padding: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .tab-bar a {
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 20px;
            transition: background-color 0.3s;
            margin: 5px;
            font-size: 18px; /* ปรับขนาดตัวอักษรในเมนู */
        }

        .tab-bar a:hover {
            background-color: #e59400;
        }

        .tab-bar a.active {
            background-color: gray;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            text-align: center;
        }

        .container h1 {
            font-size: 36px; /* ปรับขนาดตัวอักษรในหัวข้อ */
        }

        .container img {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 10px;
        }

        footer {
            background-color: #8f0606;
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        footer .container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        footer .container .links,
        footer .container .contact {
            width: auto;
        }

        footer .container .links ul {
            list-style: none;
            padding: 0;
        }

        footer .container .links ul li {
            margin-bottom: 10px;
            font-size: 18px; /* ปรับขนาดตัวอักษรในลิงค์ */
        }

        footer .container .contact p {
            margin: 5px 0;
            font-size: 18px; /* ปรับขนาดตัวอักษรในติดต่อ */
        }

        footer p {
            font-size: 18px; /* ปรับขนาดตัวอักษรในข้อความลิขสิทธิ์ */
        }
    </style>
</head>
<body>
    <header>
        <img src="../image/LOGO2.png" alt="Logo">
    </header>

    <section class="hero">
        <h1>BKK Guide</h1>
    </section>

    <div class="tab-bar">
        <a href="../index.html">หน้าหลัก</a>
        <a href="../Resort.html">ที่พัก</a>
        <a href="../Travel.html">สถานที่ท่องเที่ยว</a>
        <a href="../restaurants.html">ร้านอาหาร</a>
    </div>
    
    <div class="container">
        <h1>ชื่อสถานที่:สวนสันติชัยปราการ </h1>
        <img src="../image/สวนสันติชัยปราการ.jpg" alt="Image">
        <p><strong>คำอธิบาย:</strong> สวนสันติชัยปราการ เป็นสวนสาธารณะริมแม่น้ำเจ้าพระยา ตั้งอยู่บริเวณถนนพระอาทิตย์ เขตพระนคร กรุงเทพฯ จุดเด่นของสวนแห่งนี้คือ ป้อมพระสุเมรุ ป้อมปืนโบราณที่สร้างขึ้นในสมัยรัชกาลที่ 1 และยังคงอยู่ในสภาพสมบูรณ์ ทำให้สวนนี้เป็นทั้งสถานที่พักผ่อนและแหล่งเรียนรู้ประวัติศาสตร์ที่สำคัญ</p>
 <p><strong>จุดเด่น:</strong>1.ป้อมพระสุเมรุ  ป้อมปืนที่สร้างขึ้นในสมัยรัชกาลที่ 1 เพื่อป้องกันข้าศึกทางน้ำป็นหนึ่งในไม่กี่ป้อมที่ยังคงเหลืออยู่ของกรุงเทพฯสถาปัตยกรรมไทยผสมผสานกับศิลปะตะวันตกที่โดดเด่น</p>
    <p>2.วิวริมแม่น้ำเจ้าพระยาเป็นจุดชมพระอาทิตย์ตกที่สวยงามในกรุงเทพฯบรรยากาศเงียบสงบ เหมาะสำหรับพักผ่อนและถ่ายภาพ</p>
        <p><strong>เวลาเปิดทำการ: </strong> เวลาเปิดทำการ: ⏰ 05:00 - 21:00 น. ค่าเข้าชม: ฟรี</p>
        <p><strong>การเดินทาง:</strong> MRT สนามไชย: แล้วต่อรถแท็กซี่หรือเดินประมาณ 15 นาที รถเมล์: สาย 3, 6, 9, 30, 33, 53  เรือด่วนเจ้าพระยา: ลงที่ ท่าพระอาทิตย์ แล้วเดินเพียง 5 นาที</p>
    
      <form id="reviewForm">
        <textarea name="review_text" placeholder="เขียนรีวิว..." required></textarea>
        <div class="rating" id="ratingStars">
            <span data-value="5">★</span>
            <span data-value="4">★</span>
            <span data-value="3">★</span>
            <span data-value="2">★</span>
            <span data-value="1">★</span>
        </div>
        <input type="hidden" name="rating" id="ratingValue" required>
        <input type="hidden" name="place_id" value="สวนสันติชัยปราการ ">
        <button type="submit">ส่งรีวิว</button>
      </form>

      <div class="reviews-container" id="reviewsContainer">
        <!-- รีวิวที่จะแสดงจะอยู่ที่นี่ -->
      </div>

    </div>
    

 <footer>
        <div class="container">
            <div class="links" style="margin-left: 20px;">
                <h4>จัดทำโดย</h4>
                <p>นาย กิตติพัทธ์ ศรเสนา</p>
                <p>นาย ปาณรวัฐ เมล็ดกุล</p>
            </div>
             <div class="contact" style="margin-right: 20px;">
                <h4>CONTACT</h4>
                <p>ติดต่อสอบถาม: 093 492 5966</p>
                <p>อีเมล: Kittipatsorsena1234@gmail.com</p>
            </div>
        </div>
        <p>©BKK Guid For everyone</p>
    </footer>
    
    
     <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/67842aebaf5bfec1dbea8d60/1ihe4facn';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".rating span").on("click", function() {
                var rating = $(this).data("value");
                $("#ratingValue").val(rating);

                $(".rating span").removeClass("selected");
                $(this).addClass("selected");
                $(this).nextAll().addClass("selected");
            });

            $("#reviewForm").on("submit", function(e) {
                e.preventDefault();

                $.ajax({
                    url: "../submit_review.php", 
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        alert(response);
                        loadReviews(); // เรียกฟังก์ชันโหลดรีวิวใหม่หลังจากส่งข้อมูล
                    },
                    error: function() {
                        alert("เกิดข้อผิดพลาด โปรดลองอีกครั้ง");
                    }
                });
            });

            // ฟังก์ชันโหลดรีวิว
            function loadReviews() {
                $.ajax({
                    url: "../comment/comment17.php", // ไฟล์ PHP ที่ดึงข้อมูลรีวิว
                    method: "GET",
                    success: function(data) {
                        $("#reviewsContainer").html(data);
                    }
                });
            }

            // โหลดรีวิวเมื่อโหลดหน้าเว็บ
            loadReviews();
        });
    </script>
</body>
</html>