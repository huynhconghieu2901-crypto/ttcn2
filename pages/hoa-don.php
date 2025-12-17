<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn</title>
    <link rel="stylesheet" href="../assets/css/giao-dien.css">
</head>
<body>

<header>
    <div class="container header-container">
        <div class="logo"><a href="index.php"><img src="../assets/images/logo.jpg" alt="logo"></a></div>
        <nav>
            <ul class="main-menu">
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="phan-loai.php">Phân loại</a></li>
                <li><a href="khuyen-mai.php">Khuyến mãi</a></li>
                <li><a href="gio-hang.php">Giỏ hàng</a></li>
                <li><a href="hoa-don.php">Hóa đơn</a></li>
                <li><a href="tai-khoan.php">Tài khoản</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container" style="margin-top:30px;">
    <h1 class="title">Lịch sử hóa đơn</h1>
    <div id="billList"></div>
</main>

<script>
function renderBills() {
    const bills = JSON.parse(localStorage.getItem("bills")) || [];
    const box = document.getElementById("billList");
    box.innerHTML = "";

    if (bills.length === 0) {
        box.innerHTML = "<p style='text-align:center;'>Bạn chưa có hóa đơn nào.</p>";
        return;
    }

    bills.forEach((bill, index) => {
        let itemsHtml = bill.items.map(it => `
            <li>${it.name} — ${it.price.toLocaleString()}đ</li>
        `).join("");

        box.innerHTML += `
            <div class="bill-card">
                <h3>Hóa đơn #${index + 1}</h3>
                <p><b>Ngày:</b> ${bill.date}</p>
                <p><b>Khách hàng:</b> ${bill.fullname}</p>
                <p><b>Phone:</b> ${bill.phone}</p>
                <p><b>Địa chỉ:</b> ${bill.address}</p>
                <p><b>Phương thức:</b> ${bill.method}</p>
                <hr>
                <p><b>Sản phẩm:</b></p>
                <ul>${itemsHtml}</ul>
                <p><b>Tổng tiền hàng:</b> ${bill.total.toLocaleString()}đ</p>
                <p><b>Phí vận chuyển:</b> ${bill.ship.toLocaleString()}đ</p>
                <p><b>Mã giảm giá:</b> ${bill.discountText || "Không"}</p>
                <h3 style="color:#c0392b">Thanh toán: ${bill.final.toLocaleString()}đ</h3>
                <p><b>Ghi chú:</b> ${bill.note || "-"}</p>
            </div>
        `;
    });
}

window.onload = renderBills;
</script>

</body>
</html>
