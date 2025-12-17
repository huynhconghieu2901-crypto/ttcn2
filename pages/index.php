<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cửa hàng sữa - Trang chủ</title>
    <!-- ✅ SỬA ĐƯỜNG DẪN CSS -->
    <link rel="stylesheet" href="../assets/css/giao-dien.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- HEADER -->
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

        <a href="gio-hang.php" class="cart-btn">
            <i class="fa fa-shopping-cart"></i>
            Giỏ hàng <span id="cartCount" class="cart-count">0</span>
        </a>
    </div>
</header>

<!-- BANNER -->
<div class="promo-banner">
    <!-- ✅ SỬA ĐƯỜNG DẪN BANNER -->
    <img src="../assets/images/promo-banner.jpg" alt="promo">
    <div class="promo-text">
        <h2>Giảm ngay <span class="highlight">30.000đ</span></h2>
        <p>Áp dụng cho đơn từ 400.000đ</p>
    </div>
</div>

<!-- SEARCH + SORT -->
<main class="container">
    <h1 style="margin:20px 0;">Sản phẩm nổi bật</h1>

    <div class="controls">
        <input id="searchBox" class="search-input" type="text" placeholder="Tìm kiếm sản phẩm..." onkeyup="searchProduct()">
        <select id="sortSelect" class="search-input" onchange="sortProducts()">
            <option value="none">-- Sắp xếp --</option>
            <option value="asc">Giá tăng dần</option>
            <option value="desc">Giá giảm dần</option>
            <option value="new">HSD mới nhất</option>
        </select>
    </div>

    <div class="product-grid" id="productList"></div>
</main>

 <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Về chúng tôi</h3>
                    <p>Suacuahieu.com - Chuyên cung cấp các sản phẩm sữa tươi chất lượng cao.</p>
                </div>
                <div class="footer-section">
                    <h3>Liên hệ</h3>
                    <p>Email: suacuahieu@gmail.com</p>
                    <p>Điện thoại: 0123456789</p>
                </div>
                <div class="footer-section">
                    <h3>Theo dõi chúng tôi</h3>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/hius2901"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
            </div>
        </div>
    </footer>

<!-- ✅ SỬA ĐƯỜNG DẪN JS -->
<script src="../assets/js/chuc-nang.js"></script>
</body>
</html>