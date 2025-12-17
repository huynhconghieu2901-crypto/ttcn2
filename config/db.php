<?php
// config/db.php

// 1. Thông tin cấu hình (Dành cho XAMPP mặc định)
$host = 'localhost';
$dbname = 'cua_hang_sua'; // Tên database trong phpMyAdmin của bạn
$username = 'root';       // Tên đăng nhập (XAMPP mặc định là root)
$password = '';           // Mật khẩu (XAMPP mặc định để trống)

try {
    // 2. Tạo kết nối PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // 3. Cấu hình chế độ báo lỗi (Rất quan trọng để debug)
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Nếu chạy đến đây mà không lỗi nghĩa là kết nối thành công!
    
} catch(PDOException $e) {
    // Nếu lỗi, dừng chương trình và hiện thông báo
    die("Lỗi kết nối Database: " . $e->getMessage());
}

// --- CẤU HÌNH GOOGLE API (Để dùng chung) ---
// Bạn điền Client ID và Secret lấy từ Google Console vào đây
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID'); 
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET');
// Lưu ý: Đường dẫn này phải khớp 100% với Authorized redirect URI trên Google Console
define('GOOGLE_REDIRECT_URL', 'http://localhost/shop-sua/auth/google_callback.php'); 
?>