<?php
session_start();
// ✅ SỬA ĐƯỜNG DẪN CONFIG
require_once '../config/config.php';

// Tạo link login Google
$login_url = 'https://accounts.google.com/o/oauth2/auth?scope=' . urlencode('email profile') . '&redirect_uri=' . urlencode(GOOGLE_REDIRECT_URL) . '&response_type=code&client_id=' . GOOGLE_CLIENT_ID . '&access_type=online';

// Xử lý đăng xuất
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: tai-khoan.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tài khoản</title>
    <!-- ✅ SỬA ĐƯỜNG DẪN CSS -->
    <link rel="stylesheet" href="../assets/css/giao-dien.css">
    <style>
        .google-btn { background: #db4437; color: white; width: 100%; padding: 10px; text-align: center; display: block; text-decoration: none; border-radius: 6px; margin-top: 10px; }
        .alert { padding: 10px; background: #f8d7da; color: #721c24; margin-bottom: 10px; border-radius: 5px; }
        .success { padding: 10px; background: #d4edda; color: #155724; margin-bottom: 10px; border-radius: 5px; }
        .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.modal-content {
    background: white;
    border-radius: 12px;
    padding: 0;
    max-width: 500px;
    width: 90%;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-header {
    padding: 20px 25px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    margin: 0;
    font-size: 20px;
    color: #333;
}

.close-modal {
    font-size: 28px;
    cursor: pointer;
    color: #999;
    line-height: 1;
}

.close-modal:hover {
    color: #333;
}

.modal-body {
    padding: 25px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.form-control:focus {
    outline: none;
    border-color: #007bff;
}

.alert {
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 15px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-info {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}
    </style>
</head>
<body>

<header>
    <div class="container header-container">
        <div class="logo">
            <!-- ✅ SỬA ĐƯỜNG DẪN LOGO -->
            <a href="index.php"><img src="../assets/images/logo.jpg" alt="logo"></a>
        </div>
        <nav>
            <ul class="main-menu">
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="tai-khoan.php">Tài khoản</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container" style="margin-top:30px; max-width:500px;">
    
    <?php if (isset($_SESSION['user'])): ?>
        <div class="login-box">
            <h2>Xin chào, <?php echo htmlspecialchars($_SESSION['user']['ho_ten']); ?>!</h2>
            <p>Email: <?php echo htmlspecialchars($_SESSION['user']['email']); ?></p>
            <p>Vai trò: <b><?php echo htmlspecialchars($_SESSION['user']['role']); ?></b></p>
            
            <?php if($_SESSION['user']['role'] == 'admin'): ?>
                <a href="../admin/admin.php" class="login-btn" style="display:block; text-align:center; margin-top:10px; text-decoration:none;">Vào trang Admin</a>
            <?php endif; ?>

            <a href="?logout=true" class="login-btn" style="background:#555; display:block; text-align:center; margin-top:10px; text-decoration:none;">Đăng xuất</a>
        </div>
    <?php else: ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div id="loginBox" class="login-box">
            <h2>Đăng nhập</h2>
            <!-- ✅ SỬA ACTION FORM -->
            <form action="../auth/auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
                <button type="submit" class="login-btn">Đăng nhập</button>
                <p style="text-align: center; margin-top: 15px;">
    <a href="#" onclick="openForgotPasswordModal(); return false;" style="color: #007bff; font-size: 14px;">
        Quên mật khẩu?
    </a>
</p>
            </form>

            <div style="text-align: center; margin: 15px 0;">Hoặc</div>
            <a href="<?php echo $login_url; ?>" class="google-btn">Đăng nhập bằng Google</a>

            <p style="margin-top:15px;">Chưa có tài khoản? <a href="#" onclick="toggleForm()">Đăng ký ngay</a></p>
        </div>

        <div id="registerBox" class="login-box" style="display:none;">
            <h2>Đăng ký</h2>
            <!-- ✅ SỬA ACTION FORM -->
            <form action="../auth/auth.php" method="POST">
                <input type="hidden" name="action" value="register">
                <label>Họ và tên</label>
                <input type="text" name="fullname" required>
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
                <button type="submit" class="login-btn">Đăng ký</button>
            </form>
            <p style="margin-top:15px;">Đã có tài khoản? <a href="#" onclick="toggleForm()">Đăng nhập</a></p>
        </div>
    <?php endif; ?>
<div id="forgotPasswordModal" class="modal-overlay" style="display: none;">
    <div class="modal-content" style="max-width: 450px;">
        <div class="modal-header">
            <h2><i class="fas fa-key"></i> Quên mật khẩu</h2>
            <span class="close-modal" onclick="closeForgotPasswordModal()">&times;</span>
        </div>
        <div class="modal-body">
            <p style="color: #666; margin-bottom: 20px;">
                Nhập email của bạn, chúng tôi sẽ gửi mã khôi phục mật khẩu cho bạn.
            </p>
            
            <div id="forgotPasswordMessage" style="display: none; margin-bottom: 15px;"></div>
            
            <form id="forgotPasswordForm" onsubmit="handleForgotPassword(event)">
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" id="forgot_email" class="form-control" required 
                           placeholder="Nhập email đã đăng ký">
                </div>
                
                <button type="submit" class="login-btn" id="forgotPasswordBtn">
                    <i class="fas fa-paper-plane"></i> Gửi mã khôi phục
                </button>
            </form>
        </div>
    </div>
</div>

</main>

<script>
function toggleForm() {
    var login = document.getElementById('loginBox');
    var reg = document.getElementById('registerBox');
    if (login.style.display === 'none') {
        login.style.display = 'block';
        reg.style.display = 'none';
    } else {
        login.style.display = 'none';
        reg.style.display = 'block';
    }
}
function openForgotPasswordModal() {
    document.getElementById('forgotPasswordModal').style.display = 'flex';
    document.getElementById('forgot_email').value = '';
    document.getElementById('forgotPasswordMessage').style.display = 'none';
}

// Đóng modal quên mật khẩu
function closeForgotPasswordModal() {
    document.getElementById('forgotPasswordModal').style.display = 'none';
}

// Xử lý form quên mật khẩu
function handleForgotPassword(event) {
    event.preventDefault();
    
    const email = document.getElementById('forgot_email').value;
    const btn = document.getElementById('forgotPasswordBtn');
    const messageDiv = document.getElementById('forgotPasswordMessage');
    
    // Disable button
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi...';
    
    // Gửi request
    fetch('../auth/forgot_password.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'email=' + encodeURIComponent(email)
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Gửi mã khôi phục';
        
        messageDiv.style.display = 'block';
        
        if (data.success) {
            messageDiv.className = 'alert alert-success';
            messageDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
            
            // Đóng modal sau 3 giây
            setTimeout(() => {
                closeForgotPasswordModal();
            }, 3000);
        } else {
            messageDiv.className = 'alert alert-error';
            messageDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + data.message;
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Gửi mã khôi phục';
        
        messageDiv.style.display = 'block';
        messageDiv.className = 'alert alert-error';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Có lỗi xảy ra. Vui lòng thử lại!';
        
        console.error('Error:', error);
    });
}

// Đóng modal khi click bên ngoài
window.onclick = function(event) {
    const modal = document.getElementById('forgotPasswordModal');
    if (event.target === modal) {
        closeForgotPasswordModal();
    }
}
</script>
</body>
</html>