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
        <h1>ชื่อสถานที่:พิพิธภัณฑสถานแห่งชาติ พระนคร</h1>
       <img src="../image/พิพิธภัณฑสถานแห่งชาติ พระนคร.jpg" alt="Image">
        <p><strong>คำอธิบาย:</strong> พิพิธภัณฑสถานแห่งชาติ พระนคร เป็นพิพิธภัณฑ์ที่ใหญ่และเก่าแก่ที่สุดของประเทศไทย ตั้งอยู่บริเวณ สนามหลวง ในกรุงเทพฯ เดิมเคยเป็น วังหน้า หรือพระราชวังของกรมพระราชวังบวรมหาสุรสิงหนาทในสมัยรัชกาลที่ 1 ก่อนจะถูกเปลี่ยนเป็นพิพิธภัณฑ์ในสมัยรัชกาลที่ 5</p>
 <p><strong>จุดเด่น:</strong>1.สถาปัตยกรรมและประวัติศาสตร์ของ "วังหน้า"
    เดิมเป็นพระราชวังของกรมพระราชวังบวรสถานมงคล ซึ่งเป็นตำแหน่ง "วังหน้า" ในอดีต
    มีสถาปัตยกรรมแบบไทยดั้งเดิมที่ยังคงความงดงาม</p>
    <p>2.จัดแสดงโบราณวัตถุและศิลปกรรมล้ำค่า
        พระพุทธสิหิงค์ พระพุทธรูปสำคัญที่เป็นศูนย์กลางของพระที่นั่งพุทไธสวรรย์
        ศิลปะสุโขทัย, อยุธยา, และรัตนโกสินทร์ รวมถึงพระพุทธรูปและวัตถุโบราณจากยุคต่าง ๆ
        เครื่องราชกกุธภัณฑ์และของใช้ในราชสำนัก
        จิตรกรรมฝาผนังและศิลปะไทยประเพณี</p>
        <p><strong>เวลาเปิด-ปิด:</strong>วันพุธ - วันอาทิตย์ ⏰ 09:00 - 16:00 น. (ปิดทุกวันจันทร์-อังคาร และวันหยุดนักขัตฤกษ์) ค่าเข้าชม: คนไทย 30 บาท ชาวต่างชาติ 200 บาท</p>
        <p><strong>การเดินทาง:</strong> MRT: ลงสถานีสนามไชย แล้วเดินต่อประมาณ 10 นาที
            เรือด่วนเจ้าพระยา: ลงท่าช้าง หรือท่าพระจันทร์
            รถเมล์: สาย 3, 9, 15, 32, 33, 44, 47, 53</p>
    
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
        <input type="hidden" name="place_id" value="พิพิธภัณฑสถานแห่งชาติ พระนคร">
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
                    url: "../comment/comment13.php", // ไฟล์ PHP ที่ดึงข้อมูลรีวิว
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