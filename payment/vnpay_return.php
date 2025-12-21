<?php
/**
 * XỬ LÝ KẾT QUẢ THANH TOÁN TỪ VNPAY
 * File: payment/vnpay_return.php
 */

session_start();
require_once '../config/config.php';
require_once '../includes/VNPayService.php';

$vnpay = new VNPayService();
$result = $vnpay->validateResponse($_GET);

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán - VNPay</title>
    <link rel="stylesheet" href="../assets/css/giao-dien.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .payment-result {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            text-align: center;
        }
        .success-icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 20px;
        }
        .error-icon {
            font-size: 80px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        .result-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        .result-details p {
            margin: 10px 0;
            padding: 8px;
            border-bottom: 1px solid #dee2e6;
        }
        .result-details p:last-child {
            border-bottom: none;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 10px 5px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<header>
    <div class="container header-container">
        <div class="logo">
            <a href="../pages/index.php"><img src="../assets/images/logo.jpg" alt="logo"></a>
        </div>
    </div>
</header>

<div class="container">
    <div class="payment-result">
        <?php if ($result['valid'] && $result['response_code'] == '00'): ?>
            <!-- THANH TOÁN THÀNH CÔNG -->
            <i class="fas fa-check-circle success-icon"></i>
            <h2 style="color: #28a745; margin-bottom: 15px;">Thanh toán thành công!</h2>
            <p>Cảm ơn bạn đã tin tưởng và sử dụng dịch vụ của chúng tôi.</p>
            
            <div class="result-details">
                <p><strong>Mã đơn hàng:</strong> #<?php echo htmlspecialchars($result['order_id']); ?></p>
                <p><strong>Số tiền:</strong> <?php echo number_format($result['amount'], 0, ',', '.'); ?>đ</p>
                <p><strong>Mã giao dịch:</strong> <?php echo htmlspecialchars($result['transaction_no']); ?></p>
                <p><strong>Ngân hàng:</strong> <?php echo htmlspecialchars($result['bank_code']); ?></p>
                <p><strong>Thời gian:</strong> <?php echo date('d/m/Y H:i', strtotime($result['pay_date'])); ?></p>
                <p><strong>Trạng thái:</strong> <span style="color: #28a745;">✓ Đã thanh toán</span></p>
            </div>
            
            <?php
            // Cập nhật trạng thái đơn hàng
            try {
                $stmt = $conn->prepare("UPDATE don_hang SET trang_thai = 'da_xac_nhan' WHERE ma_don_hang = ?");
                $stmt->execute([$result['order_id']]);
                
                $stmt = $conn->prepare("UPDATE thanh_toan SET phuong_thuc = 'VNPay', so_tien = ? WHERE ma_don_hang = ?");
                $stmt->execute([$result['amount'], $result['order_id']]);
            } catch (Exception $e) {
                error_log("Update order error: " . $e->getMessage());
            }
            ?>
            
            <p style="margin-top: 20px;">Đơn hàng của bạn đang được xử lý. Chúng tôi sẽ liên hệ với bạn sớm nhất!</p>
            
            <div style="margin-top: 30px;">
                <a href="../pages/hoa-don.php" class="btn btn-success">
                    <i class="fas fa-receipt"></i> Xem hóa đơn
                </a>
                <a href="../pages/index.php" class="btn btn-primary">
                    <i class="fas fa-home"></i> Về trang chủ
                </a>
            </div>
            
        <?php else: ?>
            <!-- THANH TOÁN THẤT BẠI -->
            <i class="fas fa-times-circle error-icon"></i>
            <h2 style="color: #dc3545; margin-bottom: 15px;">Thanh toán không thành công!</h2>
            <p><?php echo VNPayService::getResponseMessage($result['response_code']); ?></p>
            
            <div class="result-details">
                <p><strong>Mã đơn hàng:</strong> #<?php echo htmlspecialchars($result['order_id']); ?></p>
                <p><strong>Số tiền:</strong> <?php echo number_format($result['amount'], 0, ',', '.'); ?>đ</p>
                <p><strong>Mã lỗi:</strong> <?php echo htmlspecialchars($result['response_code']); ?></p>
                <p><strong>Trạng thái:</strong> <span style="color: #dc3545;">✗ Giao dịch thất bại</span></p>
            </div>
            
            <p style="margin-top: 20px;">Vui lòng thử lại hoặc chọn phương thức thanh toán khác.</p>
            
            <div style="margin-top: 30px;">
                <a href="../pages/gio-hang.php" class="btn btn-primary">
                    <i class="fas fa-redo"></i> Thử lại
                </a>
                <a href="../pages/index.php" class="btn btn-success">
                    <i class="fas fa-home"></i> Về trang chủ
                </a>
            </div>
            
        <?php endif; ?>
    </div>
</div>

<footer style="margin-top: 50px;">
    <div class="container footer-content">
        <div class="footer-section">
            <h3>Về chúng tôi</h3>
            <p>Cửa hàng sữa uy tín – chất lượng hàng đầu.</p>
        </div>
        <div class="footer-section">
            <h3>Liên hệ</h3>
            <p>Email: huynhconghieu2901@gmail.com</p>
            <p>SĐT: 0123 456 789</p>
        </div>
    </div>
</footer>

</body>
</html>