
$(document).ready(function () {
    $(".place").each(function () {
        // ดึงข้อมูลสถานที่จาก data-place-id
        var placeElement = $(this);
        var placeId = placeElement.data("place-id");

        // เรียก API สำหรับสถานที่นั้น ๆ
        $.ajax({
            url: "get_average_rating.php",
            method: "GET",
            data: { place_id: placeId },
            dataType: "json",
            success: function (data) {
                var result = data;

                var averageRating = result.average_rating;
                var reviewCount = result.review_count;

                // แสดงคะแนนเฉลี่ยและจำนวนรีวิว
                placeElement.find(".averageRating").text(
                    "คะแนนเฉลี่ย: " + averageRating + " จาก " + reviewCount + " รีวิว"
                );
                displayStars(placeElement.find(".starRating"), averageRating);
            },
            error: function () {
                placeElement.find(".averageRating").text(
                    "ไม่สามารถโหลดข้อมูลได้"
                );
            },
        });

        // ฟังก์ชันแสดงดาวตามคะแนนเฉลี่ย
        function displayStars(element, rating) {
            var stars = "";
            for (var i = 1; i <= 5; i++) {
                if (i <= rating) {
                    stars += "★";
                } else {
                    stars += "☆";
                }
            }
            element.text(stars);
        }
    });
});
