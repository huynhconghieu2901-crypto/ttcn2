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
</script>
</body>
</html>