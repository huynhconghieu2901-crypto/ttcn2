<?php
session_start();
require_once '../config/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Dữ liệu không hợp lệ']);
        exit;
    }
    
    $fullname = trim($data['fullname'] ?? '');
    $phone = trim($data['phone'] ?? '');
    $address = trim($data['address'] ?? '');
    $note = trim($data['note'] ?? '');
    $items = $data['items'] ?? [];
    $total = floatval($data['total'] ?? 0);
    $ship = floatval($data['ship'] ?? 0);
    $discount = floatval($data['discount'] ?? 0);
    $finalTotal = floatval($data['finalTotal'] ?? 0);
    
    // Validation
    if (empty($fullname) || empty($phone) || empty($address) || empty($items)) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin']);
        exit;
    }
    
    try {
        $conn->beginTransaction();
        
        // 1. Tìm hoặc tạo khách hàng
        $ma_khach_hang = null;
        
        // Nếu user đã đăng nhập
        if (isset($_SESSION['user'])) {
            $ma_khach_hang = $_SESSION['user']['ma_khach_hang'];
            
            // Cập nhật thông tin
            $stmt = $conn->prepare("UPDATE khach_hang SET so_dien_thoai = ?, dia_chi = ? WHERE ma_khach_hang = ?");
            $stmt->execute([$phone, $address, $ma_khach_hang]);
        } else {
            // Kiểm tra khách hàng đã tồn tại chưa (theo số điện thoại)
            $stmt = $conn->prepare("SELECT ma_khach_hang FROM khach_hang WHERE so_dien_thoai = ?");
            $stmt->execute([$phone]);
            $existCustomer = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existCustomer) {
                $ma_khach_hang = $existCustomer['ma_khach_hang'];
                
                // Cập nhật thông tin
                $stmt = $conn->prepare("UPDATE khach_hang SET ho_ten = ?, dia_chi = ? WHERE ma_khach_hang = ?");
                $stmt->execute([$fullname, $address, $ma_khach_hang]);
            } else {
                // Tạo khách hàng mới (guest)
                $randomEmail = 'guest_' . time() . '_' . rand(1000, 9999) . '@temp.com';
                $stmt = $conn->prepare("INSERT INTO khach_hang (ho_ten, email, so_dien_thoai, dia_chi, role) VALUES (?, ?, ?, ?, 'customer')");
                $stmt->execute([$fullname, $randomEmail, $phone, $address]);
                $ma_khach_hang = $conn->lastInsertId();
            }
        }
        
        // 2. Tạo đơn hàng
        $stmt = $conn->prepare("INSERT INTO don_hang (ma_khach_hang, tong_tien, trang_thai, ngay_tao) VALUES (?, ?, 'cho_xac_nhan', NOW())");
        $stmt->execute([$ma_khach_hang, $finalTotal]);
        $ma_don_hang = $conn->lastInsertId();
        
        // 3. Thêm chi tiết đơn hàng
        $stmt = $conn->prepare("INSERT INTO chi_tiet_don_hang (ma_don_hang, ma_san_pham, so_luong, gia) VALUES (?, ?, ?, ?)");
        
        foreach ($items as $item) {
            // Tìm sản phẩm theo tên (vì localStorage chỉ lưu tên, không có ID)
            $stmtProduct = $conn->prepare("SELECT ma_san_pham FROM san_pham WHERE ten_san_pham = ? LIMIT 1");
            $stmtProduct->execute([$item['name']]);
            $product = $stmtProduct->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                $stmt->execute([
                    $ma_don_hang,
                    $product['ma_san_pham'],
                    1, // Số lượng mặc định là 1
                    $item['price']
                ]);
            }
        }
        
        // 4. Tạo thanh toán
        $stmt = $conn->prepare("INSERT INTO thanh_toan (ma_don_hang, phuong_thuc, so_tien, ngay_thanh_toan) VALUES (?, 'COD', ?, NOW())");
        $stmt->execute([$ma_don_hang, $finalTotal]);
        
        $conn->commit();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Đặt hàng thành công!',
            'order_id' => $ma_don_hang
        ]);
        
    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode([
            'success' => false, 
            'message' => 'Lỗi: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ']);
}
?>