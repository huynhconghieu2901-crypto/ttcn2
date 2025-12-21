<?php
/**
 * XỬ LÝ THANH TOÁN VNPAY
 * File: payment/vnpay_payment.php
 */

session_start();
require_once '../config/config.php';
require_once '../includes/VNPayService.php';

// Nhận dữ liệu từ form giỏ hàng
$orderId = $_POST['order_id'] ?? 0;
$amount = $_POST['amount'] ?? 0;
$orderInfo = $_POST['order_info'] ?? 'Thanh toán đơn hàng';
$customerName = $_POST['customer_name'] ?? '';

if ($orderId <= 0 || $amount <= 0) {
    $_SESSION['error'] = 'Thông tin thanh toán không hợp lệ!';
    header('Location: ../pages/gio-hang.php');
    exit;
}

// Tạo URL thanh toán
$vnpay = new VNPayService();
$paymentUrl = $vnpay->createPaymentUrl($orderId, $amount, $orderInfo, $customerName);

// Chuyển hướng đến trang thanh toán VNPay
header('Location: ' . $paymentUrl);
exit;
?>