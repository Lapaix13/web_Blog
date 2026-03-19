document.getElementById('reviewForm').addEventListener('submit', (e) => {
    e.preventDefault(); // ป้องกันการส่งฟอร์มแบบปกติ

    const formData = new FormData(e.target);

    fetch('submit_review.php', {
        method: 'POST',
        body: formData,
    })
    .then((response) => response.json())
    .then((data) => {
        if (data.success) {
            // แสดงผลจำนวนรีวิวและคะแนนเฉลี่ย
            document.getElementById('reviewCount').textContent = `จำนวนรีวิว: ${data.total_reviews}`;
            document.getElementById('avgRating').textContent = `คะแนนเฉลี่ย: ${data.avg_rating} ดาว`;
            alert(data.message);
        } else {
            alert(data.message);
        }
    });
});
