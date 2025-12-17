<?php
session_start();
// ✅ SỬA ĐƯỜNG DẪN CONFIG
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // --- ĐĂNG NHẬP ---
    if ($action == 'login') {
        $stmt = $conn->prepare("SELECT * FROM khach_hang WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $checkPass = false;
            if (password_verify($password, $user['mat_khau'])) {
                $checkPass = true;
            } elseif ($password === $user['mat_khau']) {
                $checkPass = true;
            }

            if ($checkPass) {
                $_SESSION['user'] = $user;
                if ($user['role'] == 'admin') {
                    header("Location: ../admin/admin.php");
                } else {
                    header("Location: ../pages/index.php");
                }
                exit();
            }
        }
        
        $_SESSION['error'] = "Email hoặc mật khẩu không đúng!";
        header("Location: ../pages/tai-khoan.php");
    }

    // --- ĐĂNG KÝ ---
    elseif ($action == 'register') {
        $fullname = trim($_POST['fullname']);
        
        $stmt = $conn->prepare("SELECT COUNT(*) FROM khach_hang WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $_SESSION['error'] = "Email đã tồn tại!";
            header("Location: ../pages/tai-khoan.php");
            exit();
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO khach_hang (ho_ten, email, mat_khau, role) VALUES (?, ?, ?, 'customer')";
        $stmt = $conn->prepare($sql);
        
        if ($stmt->execute([$fullname, $email, $hashed_password])) {
            $_SESSION['success'] = "Đăng ký thành công! Vui lòng đăng nhập.";
            header("Location: ../pages/tai-khoan.php");
        } else {
            $_SESSION['error'] = "Có lỗi xảy ra, vui lòng thử lại.";
            header("Location: ../pages/tai-khoan.php");
        }
    }
}
?>