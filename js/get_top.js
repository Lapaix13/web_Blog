
$(document).ready(function () {
    $.ajax({
        url: "get_top_rated_places.php",
        method: "GET",
        dataType: "json",
        success: function (data) {
            console.log("Data received:", data); // Debug: ตรวจสอบข้อมูลที่รับมา

            var places = data;
            var list = $("#topPlacesList");
            list.empty();

            // วนลูปเพื่อแสดงรายการ
            places.forEach(function (place) {
                var imageUrl = place.image_url || "https://via.placeholder.com/250x150"; // รูปสำรองถ้าไม่มีรูปจริง
                if (
                    imageUrl &&
                    !/^https?:\/\//i.test(imageUrl) &&
                    !imageUrl.startsWith("/") &&
                    !imageUrl.startsWith("image/")
                ) {
                    imageUrl = "image/" + imageUrl;
                }

                var listItem = `
                        <li>
                            <img src="${imageUrl}" alt="${place.place_id}" class="place-image">
                            <div class="place-name">${place.place_id}</div>
                            <div class="rating">⭐ คะแนนเฉลี่ย: ${parseFloat(place.average_rating).toFixed(1)}</div>
                            <div class="review-count">💬 รีวิว: ${place.review_count}</div>
                        </li>
                    `; // ✅ ต้องใช้ Backticks (``) ครอบข้อความทั้งหมด

                list.append(listItem);
            });
        },
        error: function (xhr, status, error) {
            console.error("AJAX Error:", status, error); // Debug: ตรวจสอบ Error
            console.log("Response:", xhr.responseText); // Debug: ตรวจสอบ Response
            $("#topPlacesList").html("<li>ไม่สามารถโหลดข้อมูลได้</li>");
        }
    });
});
