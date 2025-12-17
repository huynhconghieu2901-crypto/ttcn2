<?php
session_start();
require_once '../config/config.php';

if (isset($_GET['code'])) {
    // 1. Lấy Access Token
    $token_url = 'https://oauth2.googleapis.com/token';
    $postData = [
        'code' => $_GET['code'],
        'client_id' => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri' => GOOGLE_REDIRECT_URL,
        'grant_type' => 'authorization_code'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $token_url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $token_data = json_decode($response, true);

    if (isset($token_data['access_token'])) {
        // 2. Lấy thông tin User từ Google
        $user_info_url = 'https://www.googleapis.com/oauth2/v2/userinfo?access_token=' . $token_data['access_token'];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $user_info_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $user_info_response = curl_exec($ch);
        curl_close($ch);
        
        $google_user = json_decode($user_info_response, true);
        
        if (isset($google_user['email'])) {
            $email = $google_user['email'];
            $google_id = $google_user['id'];
            $name = $google_user['name'];
            $avatar = $google_user['picture'];

            // 3. Kiểm tra User trong DB
            $stmt = $conn->prepare("SELECT * FROM khach_hang WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Email đã có -> Cập nhật Google ID nếu chưa có
                if (empty($user['google_id'])) {
                    $update = $conn->prepare("UPDATE khach_hang SET google_id = ?, avatar = ? WHERE ma_khach_hang = ?");
                    $update->execute([$google_id, $avatar, $user['ma_khach_hang']]);
                    $user['google_id'] = $google_id;
                    $user['avatar'] = $avatar;
                }
                $_SESSION['user'] = $user;
            } else {
                // Email chưa có -> Tạo tài khoản mới
                $insert = $conn->prepare("INSERT INTO khach_hang (ho_ten, email, google_id, avatar, role) VALUES (?, ?, ?, ?, 'customer')");
                $insert->execute([$name, $email, $google_id, $avatar]);
                
                // Lấy lại user vừa tạo
                $stmt = $conn->prepare("SELECT * FROM khach_hang WHERE email = ?");
                $stmt->execute([$email]);
                $_SESSION['user'] = $stmt->fetch(PDO::FETCH_ASSOC);
            }

            // Chuyển hướng
            if ($_SESSION['user']['role'] == 'admin') {
                header("Location: ../admin/admin.php");
            } else {
                header("Location: ../pages/index.php");
            }
            exit();
        }
    }
}

$_SESSION['error'] = "Đăng nhập Google thất bại!";
header("Location: ../pages/tai-khoan.php");
?>