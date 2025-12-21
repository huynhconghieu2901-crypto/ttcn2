<?php
// config.php - Kết nối Database trên WAMP

// THÔNG TIN KẾT NỐI
$host = 'localhost';        // WAMP mặc định là localhost
$dbname = 'cua_hang_sua';   
$username = 'root';         // WAMP mặc định là root
$password = '';             // WAMP 64 thường để TRỐNG
                           // Nếu bạn đặt pass khi cài → điền vào

try {
    // Kết nối PDO với charset utf8
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8", 
        $username, 
        $password
    );
    
    // Bật chế độ báo lỗi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Có thể bỏ comment dòng này để test kết nối
    // echo "✅ Kết nối Database thành công!";
    
} catch(PDOException $e) {
    // Nếu lỗi thì hiển thị
    die("❌ Lỗi kết nối Database: " . $e->getMessage());
}
// CẤU HÌNH GOOGLE API (giữ nguyên của bạn)

 
?>
