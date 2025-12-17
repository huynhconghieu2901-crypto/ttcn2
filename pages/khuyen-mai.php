<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Khuyến mãi</title>
    <!-- ✅ SỬA ĐƯỜNG DẪN CSS -->
    <link rel="stylesheet" href="../assets/css/giao-dien.css">
</head>
<body>

<header>
    <div class="container header-container">
        <div class="logo">
            <!-- ✅ SỬA ĐƯỜNG DẪN LOGO -->
            <a href="index.php"><img src="../assets/images/logo.jpg" alt="logo"></a>
        </div>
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
    <h1 class="title">Khuyến mãi nổi bật</h1>

    <div id="promoList" class="product-grid">
        <!-- JS sẽ render các sản phẩm khuyến mãi ở đây -->
    </div>
</main>

<!-- ✅ SỬA ĐƯỜNG DẪN JS -->
<script src="../assets/js/chuc-nang.js"></script>
<script>
// Chọn những sản phẩm sale (price < old)
function renderPromos() {
    const promos = products.filter(p => p.price < p.old);
    const box = document.getElementById("promoList");
    box.innerHTML = "";
    promos.forEach(p => renderItem(p, box));
}
window.onload = function() {
    renderPromos();
};
</script>

</body>
</html>