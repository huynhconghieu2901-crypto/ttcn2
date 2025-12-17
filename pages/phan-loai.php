<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh mục phân loại</title>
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
    <h1 class="title">Danh mục sản phẩm</h1>

    <div class="category-grid">
        <!-- ✅ SỬA ĐƯỜNG DẪN ẢNH -->
        <div class="category-card">
            <img src="../assets/images/product5.jpg" alt="">
            <h3>Sữa tươi</h3>
        </div>
        <div class="category-card">
            <img src="../assets/images/product3.jpg" alt="">
            <h3>Sữa bột</h3>
        </div>
        <div class="category-card">
            <img src="../assets/images/product4.jpg" alt="">
            <h3>Sữa hữu cơ</h3>
        </div>
        <div class="category-card">
            <img src="../assets/images/product2.jpg" alt="">
            <h3>Sữa ít đường</h3>
        </div>
        <div class="category-card">
            <img src="../assets/images/product8.jpg" alt="">
            <h3>Sữa trẻ em</h3>
        </div>
    </div>
</main>

<!-- ✅ SỬA ĐƯỜNG DẪN JS -->
<script src="../assets/js/chuc-nang.js"></script>
</body>
</html>