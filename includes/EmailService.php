<?php
/**
 * EMAIL SERVICE CLASS
 * File: includes/EmailService.php
 * 
 * Class xử lý gửi email cho hệ thống
 */

require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';
require_once __DIR__ . '/../PHPMailer/Exception.php';
require_once __DIR__ . '/../config/email_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailService {
    
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->setupSMTP();
    }
    
    /**
     * Cấu hình SMTP
     */
    private function setupSMTP() {
        try {
            // Server settings
            $this->mail->isSMTP();
            $this->mail->Host       = SMTP_HOST;
            $this->mail->SMTPAuth   = true;
            $this->mail->Username   = SMTP_USERNAME;
            $this->mail->Password   = SMTP_PASSWORD;
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mail->Port       = SMTP_PORT;
            $this->mail->CharSet    = 'UTF-8';
            
            // Sender
            $this->mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        } catch (Exception $e) {
            error_log("Email setup error: " . $e->getMessage());
        }
    }
    
    /**
     * Gửi email quên mật khẩu
     * 
     * @param string $toEmail Email người nhận
     * @param string $toName Tên người nhận
     * @param string $resetCode Mã reset 8 số
     * @param string $loginLink Link đăng nhập
     * @return bool
     */
    public function sendPasswordReset($toEmail, $toName, $resetCode, $loginLink) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($toEmail, $toName);
            
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Khôi phục mật khẩu - Cửa Hàng Sữa';
            
            $body = $this->getPasswordResetTemplate($toName, $resetCode, $loginLink);
            $this->mail->Body = $body;
            $this->mail->AltBody = strip_tags($body);
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Email send error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    /**
     * Gửi email xác nhận đơn hàng
     * 
     * @param string $toEmail Email khách hàng
     * @param string $toName Tên khách hàng
     * @param array $orderData Thông tin đơn hàng
     * @return bool
     */
    public function sendOrderConfirmation($toEmail, $toName, $orderData) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($toEmail, $toName);
            
            $this->mail->isHTML(true);
            $this->mail->Subject = 'Xác nhận đơn hàng #' . $orderData['order_id'] . ' - Cửa Hàng Sữa';
            
            $body = $this->getOrderConfirmationTemplate($toName, $orderData);
            $this->mail->Body = $body;
            $this->mail->AltBody = strip_tags($body);
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Email send error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    /**
     * Template email quên mật khẩu
     */
    private function getPasswordResetTemplate($name, $code, $link) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #007bff; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
                .code-box { background: #fff; border: 2px dashed #007bff; padding: 20px; text-align: center; margin: 20px 0; border-radius: 8px; }
                .code { font-size: 32px; font-weight: bold; color: #007bff; letter-spacing: 5px; }
                .button { display: inline-block; padding: 12px 30px; background: #28a745; color: white; text-decoration: none; border-radius: 6px; margin: 20px 0; }
                .footer { text-align: center; padding: 20px; color: #777; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🔐 Khôi Phục Mật Khẩu</h1>
                </div>
                <div class='content'>
                    <p>Xin chào <strong>{$name}</strong>,</p>
                    <p>Chúng tôi nhận được yêu cầu khôi phục mật khẩu cho tài khoản của bạn.</p>
                    
                    <div class='code-box'>
                        <p style='margin: 0; color: #666;'>Mã khôi phục của bạn là:</p>
                        <div class='code'>{$code}</div>
                        <p style='margin: 10px 0 0 0; color: #999; font-size: 13px;'>Mã này có hiệu lực trong 15 phút</p>
                    </div>
                    
                    <p><strong>Bạn có thể sử dụng mã này để đăng nhập tạm thời</strong>, sau đó vui lòng đổi mật khẩu mới trong phần Tài khoản.</p>
                    
                    <p style='text-align: center;'>
                        <a href='{$link}' class='button'>Đăng nhập ngay</a>
                    </p>
                    
                    <p style='color: #d70000; font-size: 13px;'>
                        ⚠️ <strong>Lưu ý:</strong> Nếu bạn không yêu cầu khôi phục mật khẩu, vui lòng bỏ qua email này hoặc liên hệ với chúng tôi ngay.
                    </p>
                </div>
                <div class='footer'>
                    <p>Email này được gửi tự động, vui lòng không trả lời.</p>
                    <p>&copy; 2025 Cửa Hàng Sữa. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email xác nhận đơn hàng
     */
    private function getOrderConfirmationTemplate($name, $order) {
        $items_html = '';
        foreach ($order['items'] as $item) {
            $items_html .= "
                <tr>
                    <td style='padding: 10px; border-bottom: 1px solid #eee;'>{$item['name']}</td>
                    <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: center;'>{$item['quantity']}</td>
                    <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: right;'>" . number_format($item['price'], 0, ',', '.') . "đ</td>
                </tr>
            ";
        }
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #28a745; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
                .order-info { background: white; padding: 20px; margin: 20px 0; border-radius: 8px; border: 1px solid #ddd; }
                table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                th { background: #f8f9fa; padding: 10px; text-align: left; border-bottom: 2px solid #ddd; }
                .total-row { background: #e8f5e9; font-weight: bold; font-size: 16px; }
                .footer { text-align: center; padding: 20px; color: #777; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>✅ Đặt Hàng Thành Công!</h1>
                    <p style='margin: 0; font-size: 18px;'>Đơn hàng #{$order['order_id']}</p>
                </div>
                <div class='content'>
                    <p>Xin chào <strong>{$name}</strong>,</p>
                    <p>Cảm ơn bạn đã đặt hàng tại <strong>Cửa Hàng Sữa</strong>! Đơn hàng của bạn đã được tiếp nhận và đang được xử lý.</p>
                    
                    <div class='order-info'>
                        <h3 style='margin-top: 0; color: #28a745;'>📋 Thông tin đơn hàng</h3>
                        <p><strong>Mã đơn hàng:</strong> #{$order['order_id']}</p>
                        <p><strong>Ngày đặt:</strong> {$order['date']}</p>
                        <p><strong>Người nhận:</strong> {$order['fullname']}</p>
                        <p><strong>Số điện thoại:</strong> {$order['phone']}</p>
                        <p><strong>Địa chỉ:</strong> {$order['address']}</p>
                        <p><strong>Ghi chú:</strong> {$order['note']}</p>
                    </div>
                    
                    <h3>🛒 Chi tiết sản phẩm</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th style='text-align: center; width: 80px;'>SL</th>
                                <th style='text-align: right; width: 120px;'>Giá</th>
                            </tr>
                        </thead>
                        <tbody>
                            {$items_html}
                            <tr>
                                <td colspan='2' style='padding: 10px; text-align: right;'><strong>Tổng tiền hàng:</strong></td>
                                <td style='padding: 10px; text-align: right;'>" . number_format($order['subtotal'], 0, ',', '.') . "đ</td>
                            </tr>
                            <tr>
                                <td colspan='2' style='padding: 10px; text-align: right;'><strong>Phí vận chuyển:</strong></td>
                                <td style='padding: 10px; text-align: right;'>" . number_format($order['ship'], 0, ',', '.') . "đ</td>
                            </tr>
                            <tr>
                                <td colspan='2' style='padding: 10px; text-align: right;'><strong>Giảm giá:</strong></td>
                                <td style='padding: 10px; text-align: right; color: #d70000;'>-" . number_format($order['discount'], 0, ',', '.') . "đ</td>
                            </tr>
                            <tr class='total-row'>
                                <td colspan='2' style='padding: 15px; text-align: right;'>TỔNG THANH TOÁN:</td>
                                <td style='padding: 15px; text-align: right; color: #d70000; font-size: 18px;'>" . number_format($order['total'], 0, ',', '.') . "đ</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <p><strong>Phương thức thanh toán:</strong> {$order['method']}</p>
                    
                    <p style='background: #fff3cd; padding: 15px; border-radius: 6px; border-left: 4px solid #ffc107;'>
                        📞 Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất để xác nhận đơn hàng.
                    </p>
                    
                    <p style='text-align: center; margin-top: 30px;'>
                        <a href='http://localhost/shop-sua/pages/hoa-don.php' style='display: inline-block; padding: 12px 30px; background: #007bff; color: white; text-decoration: none; border-radius: 6px;'>Xem chi tiết đơn hàng</a>
                    </p>
                </div>
                <div class='footer'>
                    <p>Nếu có bất kỳ thắc mắc nào, vui lòng liên hệ:</p>
                    <p>📧 Email: huynhconghieu2901@gmail.com | 📞 Hotline: 0123 456 789</p>
                    <p>&copy; 2025 Cửa Hàng Sữa. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
}
?>