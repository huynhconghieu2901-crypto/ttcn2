<?php
/**
 * VNPAY PAYMENT SERVICE
 * File: includes/VNPayService.php
 */

require_once __DIR__ . '/../config/email_config.php';

class VNPayService {
    
    private $vnp_TmnCode;
    private $vnp_HashSecret;
    private $vnp_Url;
    private $vnp_ReturnUrl;
    
    public function __construct() {
        $this->vnp_TmnCode = VNPAY_TMN_CODE;
        $this->vnp_HashSecret = VNPAY_HASH_SECRET;
        $this->vnp_Url = VNPAY_URL;
        $this->vnp_ReturnUrl = VNPAY_RETURN_URL;
    }
    
    /**
     * Tạo URL thanh toán VNPay
     * 
     * @param int $orderId Mã đơn hàng
     * @param float $amount Số tiền (VNĐ)
     * @param string $orderInfo Thông tin đơn hàng
     * @param string $customerName Tên khách hàng
     * @return string URL thanh toán
     */
    public function createPaymentUrl($orderId, $amount, $orderInfo, $customerName = '') {
        $vnp_TxnRef = $orderId . '_' . date('YmdHis');
        $vnp_OrderInfo = $orderInfo;
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = $amount * 100; // VNPay tính bằng đơn vị nhỏ nhất (x100)
        $vnp_Locale = 'vn';
        $vnp_BankCode = ''; // Để trống cho phép chọn tất cả ngân hàng
        $vnp_IpAddr = $this->getClientIP();
        
        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $this->vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $this->vnp_ReturnUrl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );
        
        if (!empty($vnp_BankCode)) {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }
        
        if (!empty($customerName)) {
            $inputData['vnp_Bill_FirstName'] = $customerName;
        }
        
        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }
        
        $vnp_Url = $this->vnp_Url . "?" . $query;
        if (isset($this->vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $this->vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }
        
        return $vnp_Url;
    }
    
    /**
     * Xác thực phản hồi từ VNPay
     * 
     * @param array $vnpData Dữ liệu từ VNPay gửi về
     * @return array Kết quả xác thực
     */
    public function validateResponse($vnpData) {
        $vnp_SecureHash = $vnpData['vnp_SecureHash'];
        unset($vnpData['vnp_SecureHash']);
        unset($vnpData['vnp_SecureHashType']);
        
        ksort($vnpData);
        $hashdata = "";
        $i = 0;
        
        foreach ($vnpData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }
        
        $secureHash = hash_hmac('sha512', $hashdata, $this->vnp_HashSecret);
        
        return [
            'valid' => $secureHash === $vnp_SecureHash,
            'response_code' => $vnpData['vnp_ResponseCode'],
            'transaction_no' => $vnpData['vnp_TransactionNo'] ?? '',
            'amount' => $vnpData['vnp_Amount'] / 100,
            'order_id' => explode('_', $vnpData['vnp_TxnRef'])[0],
            'bank_code' => $vnpData['vnp_BankCode'] ?? '',
            'pay_date' => $vnpData['vnp_PayDate'] ?? '',
        ];
    }
    
    /**
     * Lấy IP client
     */
    private function getClientIP() {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP']))
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_X_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        else if(isset($_SERVER['HTTP_FORWARDED']))
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        else if(isset($_SERVER['REMOTE_ADDR']))
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
    
    /**
     * Lấy message theo response code
     */
    public static function getResponseMessage($responseCode) {
        $messages = [
            '00' => 'Giao dịch thành công',
            '07' => 'Trừ tiền thành công. Giao dịch bị nghi ngờ (liên quan tới lừa đảo, giao dịch bất thường).',
            '09' => 'Giao dịch không thành công do: Thẻ/Tài khoản của khách hàng chưa đăng ký dịch vụ InternetBanking tại ngân hàng.',
            '10' => 'Giao dịch không thành công do: Khách hàng xác thực thông tin thẻ/tài khoản không đúng quá 3 lần',
            '11' => 'Giao dịch không thành công do: Đã hết hạn chờ thanh toán. Xin quý khách vui lòng thực hiện lại giao dịch.',
            '12' => 'Giao dịch không thành công do: Thẻ/Tài khoản của khách hàng bị khóa.',
            '13' => 'Giao dịch không thành công do Quý khách nhập sai mật khẩu xác thực giao dịch (OTP).',
            '24' => 'Giao dịch không thành công do: Khách hàng hủy giao dịch',
            '51' => 'Giao dịch không thành công do: Tài khoản của quý khách không đủ số dư để thực hiện giao dịch.',
            '65' => 'Giao dịch không thành công do: Tài khoản của Quý khách đã vượt quá hạn mức giao dịch trong ngày.',
            '75' => 'Ngân hàng thanh toán đang bảo trì.',
            '79' => 'Giao dịch không thành công do: KH nhập sai mật khẩu thanh toán quá số lần quy định.',
            '99' => 'Các lỗi khác'
        ];
        
        return $messages[$responseCode] ?? 'Lỗi không xác định';
    }
}
?>