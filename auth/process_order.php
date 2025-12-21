<?php
/**
 * XỬ LÝ ĐẶT HÀNG VỚI GỬI EMAIL
 * File: auth/process_order.php (CẬP NHẬT)
 */

session_start();
require_once '../config/config.php';
require_once '../includes/EmailService.php';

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
    $paymentMethod = $data['paymentMethod'] ?? 'COD';
    
    // Validation
    if (empty($fullname) || empty($phone) || empty($address) || empty($items)) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin']);
        exit;
    }
    
    try {
        $conn->beginTransaction();
        
        // 1. Tìm hoặc tạo khách hàng
        $ma_khach_hang = null;
        $customerEmail = '';
        
        if (isset($_SESSION['user'])) {
            $ma_khach_hang = $_SESSION['user']['ma_khach_hang'];
            $customerEmail = $_SESSION['user']['email'];
            
            $stmt = $conn->prepare("UPDATE khach_hang SET so_dien_thoai = ?, dia_chi = ? WHERE ma_khach_hang = ?");
            $stmt->execute([$phone, $address, $ma_khach_hang]);
        } else {
            $stmt = $conn->prepare("SELECT ma_khach_hang, email FROM khach_hang WHERE so_dien_thoai = ?");
            $stmt->execute([$phone]);
            $existCustomer = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existCustomer) {
                $ma_khach_hang = $existCustomer['ma_khach_hang'];
                $customerEmail = $existCustomer['email'];
                
                $stmt = $conn->prepare("UPDATE khach_hang SET ho_ten = ?, dia_chi = ? WHERE ma_khach_hang = ?");
                $stmt->execute([$fullname, $address, $ma_khach_hang]);
            } else {
                $randomEmail = 'guest_' . time() . '_' . rand(1000, 9999) . '@temp.com';
                $stmt = $conn->prepare("INSERT INTO khach_hang (ho_ten, email, so_dien_thoai, dia_chi, role) VALUES (?, ?, ?, ?, 'customer')");
                $stmt->execute([$fullname, $randomEmail, $phone, $address]);
                $ma_khach_hang = $conn->lastInsertId();
                $customerEmail = $randomEmail;
            }
        }
        
        // 2. Tạo đơn hàng
        $stmt = $conn->prepare("INSERT INTO don_hang (ma_khach_hang, tong_tien, trang_thai, ngay_tao) VALUES (?, ?, 'cho_xac_nhan', NOW())");
        $stmt->execute([$ma_khach_hang, $finalTotal]);
        $ma_don_hang = $conn->lastInsertId();
        
        // 3. Thêm chi tiết đơn hàng
        $stmt = $conn->prepare("INSERT INTO chi_tiet_don_hang (ma_don_hang, ma_san_pham, so_luong, gia) VALUES (?, ?, ?, ?)");
        
        foreach ($items as $item) {
            $stmtProduct = $conn->prepare("SELECT ma_san_pham FROM san_pham WHERE ten_san_pham = ? LIMIT 1");
            $stmtProduct->execute([$item['name']]);
            $product = $stmtProduct->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                $stmt->execute([
                    $ma_don_hang,
                    $product['ma_san_pham'],
                    1,
                    $item['price']
                ]);
            }
        }
        
        // 4. Tạo thanh toán
        $stmt = $conn->prepare("INSERT INTO thanh_toan (ma_don_hang, phuong_thuc, so_tien, ngay_thanh_toan) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$ma_don_hang, $paymentMethod, $finalTotal]);
        
        $conn->commit();
        
        // 5. GỬI EMAIL XÁC NHẬN (chỉ gửi nếu có email thật)
        if ($customerEmail && !str_contains($customerEmail, '@temp.com')) {
            $emailService = new EmailService();
            
            $orderData = [
                'order_id' => $ma_don_hang,
                'date' => date('d/m/Y H:i'),
                'fullname' => $fullname,
                'phone' => $phone,
                'address' => $address,
                'note' => $note ?: 'Không có ghi chú',
                'items' => array_map(function($item) {
                    return [
                        'name' => $item['name'],
                        'quantity' => 1,
                        'price' => $item['price']
                    ];
                }, $items),
                'subtotal' => $total,
                'ship' => $ship,
                'discount' => $discount,
                'total' => $finalTotal,
                'method' => $paymentMethod == 'COD' ? 'Thanh toán khi nhận hàng (COD)' : 'VNPay'
            ];
            
            $emailService->sendOrderConfirmation($customerEmail, $fullname, $orderData);
        }
        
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