<?php
session_start();
require_once '../config/config.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
   header('Location: ../pages/tai-khoan.php');
   exit();
}

$user = $_SESSION['user'];

// Xử lý các actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    // QUẢN LÝ SẢN PHẨM
    if ($action == 'add_product') {
        $ten = $_POST['ten_san_pham'];
        $ma_danh_muc = $_POST['ma_danh_muc'];
        $gia = $_POST['gia'];
        $so_luong = $_POST['so_luong'];
        $mo_ta = $_POST['mo_ta'];
        $hinh_anh = $_POST['hinh_anh'];
        
        $sql = "INSERT INTO san_pham (ma_danh_muc, ten_san_pham, gia, so_luong, mo_ta, hinh_anh) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$ma_danh_muc, $ten, $gia, $so_luong, $mo_ta, $hinh_anh]);
        
        header("Location: admin.php?page=products&msg=added");
        exit();
    }
    
    if ($action == 'update_product') {
        $ma = $_POST['ma_san_pham'];
        $ten = $_POST['ten_san_pham'];
        $ma_danh_muc = $_POST['ma_danh_muc'];
        $gia = $_POST['gia'];
        $so_luong = $_POST['so_luong'];
        $mo_ta = $_POST['mo_ta'];
        $hinh_anh = $_POST['hinh_anh'];
        
        $sql = "UPDATE san_pham SET ten_san_pham=?, ma_danh_muc=?, gia=?, so_luong=?, mo_ta=?, hinh_anh=? 
                WHERE ma_san_pham=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$ten, $ma_danh_muc, $gia, $so_luong, $mo_ta, $hinh_anh, $ma]);
        
        header("Location: admin.php?page=products&msg=updated");
        exit();
    }
    
    if ($action == 'delete_product') {
        $ma = $_POST['ma_san_pham'];
        $conn->prepare("DELETE FROM san_pham WHERE ma_san_pham=?")->execute([$ma]);
        header("Location: admin.php?page=products&msg=deleted");
        exit();
    }
    
    // CẬP NHẬT TRẠNG THÁI ĐỖN HÀNG
    if ($action == 'update_order_status') {
        $ma = $_POST['ma_don_hang'];
        $status = $_POST['trang_thai'];
        $conn->prepare("UPDATE don_hang SET trang_thai=? WHERE ma_don_hang=?")->execute([$status, $ma]);
        header("Location: admin.php?page=orders&msg=updated");
        exit();
    }

    // XÓA ĐƠN HÀNG
    if ($action == 'delete_order') {
        $ma = $_POST['ma_don_hang'];
        
        $conn->prepare("DELETE FROM chi_tiet_don_hang WHERE ma_don_hang=?")->execute([$ma]);
        $conn->prepare("DELETE FROM thanh_toan WHERE ma_don_hang=?")->execute([$ma]);
        $conn->prepare("DELETE FROM phan_cong_giao_hang WHERE ma_don_hang=?")->execute([$ma]);
        $conn->prepare("DELETE FROM don_hang WHERE ma_don_hang=?")->execute([$ma]);
        
        header("Location: admin.php?page=orders&msg=deleted");
        exit();
    }
    // === QUẢN LÝ KHUYẾN MÃI ===
if ($action == 'add_promotion') {
    $ma_giam_gia = strtoupper(trim($_POST['ma_giam_gia']));
    $ten_khuyen_mai = $_POST['ten_khuyen_mai'];
    $loai_giam = $_POST['loai_giam'];
    $gia_tri_giam = $_POST['gia_tri_giam'];
    $don_hang_toi_thieu = $_POST['don_hang_toi_thieu'];
    $so_luong = $_POST['so_luong'] ? $_POST['so_luong'] : NULL;
    $ngay_bat_dau = $_POST['ngay_bat_dau'];
    $ngay_ket_thuc = $_POST['ngay_ket_thuc'];
    $trang_thai = $_POST['trang_thai'];
    $mo_ta = $_POST['mo_ta'];
    
    $sql = "INSERT INTO khuyen_mai (ma_giam_gia, ten_khuyen_mai, loai_giam, gia_tri_giam, don_hang_toi_thieu, so_luong, ngay_bat_dau, ngay_ket_thuc, trang_thai, mo_ta) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$ma_giam_gia, $ten_khuyen_mai, $loai_giam, $gia_tri_giam, $don_hang_toi_thieu, $so_luong, $ngay_bat_dau, $ngay_ket_thuc, $trang_thai, $mo_ta]);
    
    header("Location: admin.php?page=promotions&msg=added");
    exit();
}

if ($action == 'update_promotion') {
    $ma = $_POST['ma_khuyen_mai'];
    $ma_giam_gia = strtoupper(trim($_POST['ma_giam_gia']));
    $ten_khuyen_mai = $_POST['ten_khuyen_mai'];
    $loai_giam = $_POST['loai_giam'];
    $gia_tri_giam = $_POST['gia_tri_giam'];
    $don_hang_toi_thieu = $_POST['don_hang_toi_thieu'];
    $so_luong = $_POST['so_luong'] ? $_POST['so_luong'] : NULL;
    $ngay_bat_dau = $_POST['ngay_bat_dau'];
    $ngay_ket_thuc = $_POST['ngay_ket_thuc'];
    $trang_thai = $_POST['trang_thai'];
    $mo_ta = $_POST['mo_ta'];
    
    $sql = "UPDATE khuyen_mai SET ma_giam_gia=?, ten_khuyen_mai=?, loai_giam=?, gia_tri_giam=?, don_hang_toi_thieu=?, so_luong=?, ngay_bat_dau=?, ngay_ket_thuc=?, trang_thai=?, mo_ta=? 
            WHERE ma_khuyen_mai=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$ma_giam_gia, $ten_khuyen_mai, $loai_giam, $gia_tri_giam, $don_hang_toi_thieu, $so_luong, $ngay_bat_dau, $ngay_ket_thuc, $trang_thai, $mo_ta, $ma]);
    
    header("Location: admin.php?page=promotions&msg=updated");
    exit();
}

if ($action == 'delete_promotion') {
    $ma = $_POST['ma_khuyen_mai'];
    $conn->prepare("DELETE FROM khuyen_mai WHERE ma_khuyen_mai=?")->execute([$ma]);
    header("Location: admin.php?page=promotions&msg=deleted");
    exit();
}
    // QUẢN LÝ DANH MỤC
    if ($action == 'add_category') {
        $ten = $_POST['ten_danh_muc'];
        $conn->prepare("INSERT INTO danh_muc (ten_danh_muc) VALUES (?)")->execute([$ten]);
        header("Location: admin.php?page=categories&msg=added");
        exit();
    }
    
    if ($action == 'delete_category') {
        $ma = $_POST['ma_danh_muc'];
        $conn->prepare("DELETE FROM danh_muc WHERE ma_danh_muc=?")->execute([$ma]);
        header("Location: admin.php?page=categories&msg=deleted");
        exit();
    }
}

// Xử lý AJAX request cho chi tiết đơn hàng
if (isset($_GET['action']) && $_GET['action'] == 'get_order_details' && isset($_GET['id'])) {
    $orderId = $_GET['id'];
    
    $stmt = $conn->prepare("SELECT dh.*, kh.ho_ten, kh.email 
                            FROM don_hang dh 
                            LEFT JOIN khach_hang kh ON dh.ma_khach_hang = kh.ma_khach_hang 
                            WHERE dh.ma_don_hang = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $stmt = $conn->prepare("SELECT ct.*, sp.ten_san_pham 
                            FROM chi_tiet_don_hang ct 
                            LEFT JOIN san_pham sp ON ct.ma_san_pham = sp.ma_san_pham 
                            WHERE ct.ma_don_hang = ?");
    $stmt->execute([$orderId]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $response = [
        'customer' => $order['ho_ten'] ?? 'Khách lẻ',
        'email' => $order['email'] ?? '',
        'total' => number_format($order['tong_tien'], 0, ',', '.') . ' ₫',
        'items' => array_map(function($item) {
            return [
                'name' => $item['ten_san_pham'],
                'quantity' => $item['so_luong'],
                'price' => number_format($item['gia'], 0, ',', '.') . ' ₫'
            ];
        }, $items)
    ];
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// Xử lý AJAX cho dữ liệu biểu đồ
if (isset($_GET['action']) && $_GET['action'] == 'get_chart_data') {
    $type = $_GET['type'] ?? 'day';
    $customDate = $_GET['date'] ?? null;
    $chartData = [];
    
    switch($type) {
        case 'day':
            if ($customDate) {
                // Doanh thu của ngày cụ thể
                $targetDate = date('Y-m-d', strtotime($customDate));
                $sql = "SELECT HOUR(ngay_tao) as hour, SUM(tong_tien) as total 
                        FROM don_hang 
                        WHERE DATE(ngay_tao) = ?
                        AND trang_thai = 'hoan_thanh'
                        GROUP BY HOUR(ngay_tao) 
                        ORDER BY hour ASC";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$targetDate]);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($data as $row) {
                    $chartData['labels'][] = $row['hour'] . ':00';
                    $chartData['values'][] = (float)$row['total'];
                }
                $chartData['title'] = 'Doanh thu ngày ' . date('d/m/Y', strtotime($targetDate));
            } else {
                // Doanh thu 7 ngày gần nhất
                $sql = "SELECT DATE(ngay_tao) as date, SUM(tong_tien) as total 
                        FROM don_hang 
                        WHERE ngay_tao >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                        AND trang_thai = 'hoan_thanh'
                        GROUP BY DATE(ngay_tao) 
                        ORDER BY date ASC";
                $stmt = $conn->query($sql);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($data as $row) {
                    $chartData['labels'][] = date('d/m', strtotime($row['date']));
                    $chartData['values'][] = (float)$row['total'];
                }
                $chartData['title'] = 'Doanh thu 7 ngày gần nhất';
            }
            break;
            
        case 'week':
            if ($customDate) {
                // Doanh thu của tuần cụ thể
                $targetDate = date('Y-m-d', strtotime($customDate));
                $weekNumber = date('W', strtotime($targetDate));
                $year = date('Y', strtotime($targetDate));
                
                $sql = "SELECT DATE(ngay_tao) as date, SUM(tong_tien) as total 
                        FROM don_hang 
                        WHERE WEEK(ngay_tao) = ? AND YEAR(ngay_tao) = ?
                        AND trang_thai = 'hoan_thanh'
                        GROUP BY DATE(ngay_tao) 
                        ORDER BY date ASC";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$weekNumber, $year]);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $daysOfWeek = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
                foreach($data as $row) {
                    $dayNum = date('w', strtotime($row['date']));
                    $chartData['labels'][] = $daysOfWeek[$dayNum] . ' ' . date('d/m', strtotime($row['date']));
                    $chartData['values'][] = (float)$row['total'];
                }
                $chartData['title'] = 'Doanh thu tuần ' . $weekNumber . ' năm ' . $year;
            } else {
                // Doanh thu 4 tuần gần nhất
                $sql = "SELECT WEEK(ngay_tao) as week, YEAR(ngay_tao) as year, SUM(tong_tien) as total 
                        FROM don_hang 
                        WHERE ngay_tao >= DATE_SUB(CURDATE(), INTERVAL 4 WEEK)
                        AND trang_thai = 'hoan_thanh'
                        GROUP BY YEAR(ngay_tao), WEEK(ngay_tao) 
                        ORDER BY year ASC, week ASC";
                $stmt = $conn->query($sql);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($data as $row) {
                    $chartData['labels'][] = 'Tuần ' . $row['week'];
                    $chartData['values'][] = (float)$row['total'];
                }
                $chartData['title'] = 'Doanh thu 4 tuần gần nhất';
            }
            break;
            
        case 'month':
            if ($customDate) {
                // Doanh thu của tháng cụ thể
                $targetDate = date('Y-m-d', strtotime($customDate));
                $month = date('m', strtotime($targetDate));
                $year = date('Y', strtotime($targetDate));
                
                $sql = "SELECT DAY(ngay_tao) as day, SUM(tong_tien) as total 
                        FROM don_hang 
                        WHERE MONTH(ngay_tao) = ? AND YEAR(ngay_tao) = ?
                        AND trang_thai = 'hoan_thanh'
                        GROUP BY DAY(ngay_tao) 
                        ORDER BY day ASC";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$month, $year]);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($data as $row) {
                    $chartData['labels'][] = 'Ngày ' . $row['day'];
                    $chartData['values'][] = (float)$row['total'];
                }
                $chartData['title'] = 'Doanh thu tháng ' . $month . '/' . $year;
            } else {
                // Doanh thu 6 tháng gần nhất
                $sql = "SELECT MONTH(ngay_tao) as month, YEAR(ngay_tao) as year, SUM(tong_tien) as total 
                        FROM don_hang 
                        WHERE ngay_tao >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
                        AND trang_thai = 'hoan_thanh'
                        GROUP BY YEAR(ngay_tao), MONTH(ngay_tao) 
                        ORDER BY year ASC, month ASC";
                $stmt = $conn->query($sql);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $monthNames = ['', 'T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'];
                foreach($data as $row) {
                    $chartData['labels'][] = $monthNames[(int)$row['month']] . '/' . $row['year'];
                    $chartData['values'][] = (float)$row['total'];
                }
                $chartData['title'] = 'Doanh thu 6 tháng gần nhất';
            }
            break;
            
        case 'year':
            if ($customDate) {
                // Doanh thu của năm cụ thể
                $year = date('Y', strtotime($customDate));
                
                $sql = "SELECT MONTH(ngay_tao) as month, SUM(tong_tien) as total 
                        FROM don_hang 
                        WHERE YEAR(ngay_tao) = ?
                        AND trang_thai = 'hoan_thanh'
                        GROUP BY MONTH(ngay_tao) 
                        ORDER BY month ASC";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$year]);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $monthNames = ['', 'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 
                               'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
                foreach($data as $row) {
                    $chartData['labels'][] = $monthNames[(int)$row['month']];
                    $chartData['values'][] = (float)$row['total'];
                }
                $chartData['title'] = 'Doanh thu năm ' . $year;
            } else {
                // Doanh thu theo năm
                $sql = "SELECT YEAR(ngay_tao) as year, SUM(tong_tien) as total 
                        FROM don_hang 
                        WHERE trang_thai = 'hoan_thanh'
                        GROUP BY YEAR(ngay_tao) 
                        ORDER BY year ASC";
                $stmt = $conn->query($sql);
                $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($data as $row) {
                    $chartData['labels'][] = 'Năm ' . $row['year'];
                    $chartData['values'][] = (float)$row['total'];
                }
                $chartData['title'] = 'Doanh thu theo năm';
            }
            break;
    }
    
    header('Content-Type: application/json');
    echo json_encode($chartData);
    exit();
}

// Lấy trang hiện tại
$page = $_GET['page'] ?? 'dashboard';

// Thống kê Dashboard
$stmt = $conn->query("SELECT SUM(tong_tien) as total FROM don_hang WHERE trang_thai = 'hoan_thanh'");
$revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$stmt = $conn->query("SELECT COUNT(*) as total FROM don_hang");
$totalOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM san_pham");
$totalProducts = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $conn->query("SELECT COUNT(*) as total FROM khach_hang WHERE role = 'customer'");
$totalCustomers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

function formatCurrency($n) {
    return number_format($n, 0, ',', '.') . ' ₫';
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Admin Dashboard - Cửa hàng Sữa</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    :root { 
        --primary: #4a90e2; 
        --sidebar: #2c3e50; 
        --bg: #f8f9fa; 
        --card: #ffffff; 
        --text: #2d3436;
        --success: #27ae60;
        --danger: #e74c3c;
        --warning: #f39c12;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body { background: var(--bg); display: flex; min-height: 100vh; }
    
    /* SIDEBAR */
    .sidebar { 
        width: 260px; 
        background: var(--sidebar); 
        color: white; 
        padding: 20px;
        position: fixed;
        height: 100vh;
        overflow-y: auto;
    }
    .sidebar h2 { margin-bottom: 10px; }
    .sidebar-menu { list-style: none; margin-top: 30px; }
    .sidebar-menu li { margin: 5px 0; }
    .sidebar-menu a { 
        color: white; 
        text-decoration: none; 
        padding: 12px 15px; 
        display: block; 
        border-radius: 6px;
        transition: 0.3s;
    }
    .sidebar-menu a:hover, .sidebar-menu a.active { 
        background: rgba(255,255,255,0.1); 
    }
    .logout-btn { 
        color: #ff6b6b; 
        text-decoration: none; 
        margin-top: 20px; 
        display: inline-block;
        padding: 10px 15px;
        background: rgba(255,255,255,0.1);
        border-radius: 6px;
    }
    
    /* MAIN */
    .main { 
        flex: 1; 
        padding: 30px; 
        margin-left: 260px;
        width: calc(100% - 260px);
    }
    
    /* STATS */
    .stats { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
        gap: 20px; 
        margin-bottom: 30px; 
    }
    .stat-card { 
        background: white; 
        padding: 25px; 
        border-radius: 10px; 
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .stat-icon.blue { background: #e3f2fd; color: #2196f3; }
    .stat-icon.green { background: #e8f5e9; color: #4caf50; }
    .stat-icon.orange { background: #fff3e0; color: #ff9800; }
    .stat-icon.purple { background: #f3e5f5; color: #9c27b0; }
    .stat-info h3 { font-size: 14px; color: #777; margin-bottom: 8px; }
    .stat-info .value { font-size: 28px; font-weight: bold; color: var(--text); }
    
    /* CARD */
    .card { 
        background: white; 
        padding: 25px; 
        border-radius: 10px; 
        box-shadow: 0 2px 10px rgba(0,0,0,0.08); 
        margin-bottom: 25px;
    }
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }
    .card-header h2 { font-size: 20px; color: var(--text); }
    
    /* CHART CONTAINER */
    .chart-container {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-bottom: 25px;
    }
    .chart-controls {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
        align-items: center;
    }
    .chart-btn {
        padding: 8px 16px;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
        font-size: 14px;
    }
    .chart-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
    }
    .chart-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }
    .date-picker-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-left: auto;
    }
    .date-picker-wrapper label {
        font-size: 14px;
        font-weight: 600;
        color: #555;
    }
    .date-picker-wrapper input[type="date"] {
        padding: 8px 12px;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
    }
    .date-picker-wrapper input[type="date"]:focus {
        outline: none;
        border-color: var(--primary);
    }
    .date-picker-wrapper button {
        padding: 8px 16px;
        background: var(--success);
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        transition: 0.3s;
    }
    .date-picker-wrapper button:hover {
        background: #229954;
    }
    .reset-btn {
        padding: 8px 16px;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        transition: 0.3s;
    }
    .reset-btn:hover {
        background: #5a6268;
    }
    .chart-wrapper {
        position: relative;
        height: 400px;
    }
    
    /* TABLE */
    table { 
        width: 100%; 
        border-collapse: collapse; 
        background: white; 
    }
    th, td { 
        padding: 12px; 
        border-bottom: 1px solid #f0f0f0; 
        text-align: left; 
    }
    th { 
        background: #f8f9fa; 
        font-weight: 600; 
        color: #555;
        text-transform: uppercase;
        font-size: 12px;
    }
    tr:hover { background: #f8f9fa; }
    
    /* BUTTONS */
    .btn { 
        padding: 10px 20px; 
        border: none; 
        border-radius: 6px; 
        cursor: pointer; 
        font-size: 14px;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
    }
    .btn-primary { background: var(--primary); color: white; }
    .btn-primary:hover { background: #357abd; }
    .btn-success { background: var(--success); color: white; }
    .btn-success:hover { background: #229954; }
    .btn-danger { background: var(--danger); color: white; }
    .btn-danger:hover { background: #c0392b; }
    .btn-warning { background: var(--warning); color: white; }
    .btn-warning:hover { background: #d68910; }
    .btn-sm { padding: 6px 12px; font-size: 13px; }
    
    /* STATUS BADGES */
    .status { 
        padding: 6px 12px; 
        border-radius: 20px; 
        font-size: 12px; 
        font-weight: 600;
        display: inline-block;
    }
    .status.hoan_thanh { background: #d4edda; color: #155724; }
    .status.cho_xac_nhan { background: #fff3cd; color: #856404; }
    .status.da_xac_nhan { background: #cce5ff; color: #004085; }
    .status.dang_chuan_bi { background: #e7e7ff; color: #0000cc; }
    .status.dang_giao { background: #d1ecf1; color: #0c5460; }
    .status.huy { background: #f8d7da; color: #721c24; }
    
    /* FORMS */
    .form-group { margin-bottom: 20px; }
    .form-group label { 
        display: block; 
        margin-bottom: 8px; 
        font-weight: 600; 
        color: #555;
    }
    .form-control { 
        width: 100%; 
        padding: 10px; 
        border: 1px solid #ddd; 
        border-radius: 6px; 
        font-size: 14px;
    }
    .form-control:focus { 
        outline: none; 
        border-color: var(--primary); 
    }
    
    /* MODAL */
    .modal { 
        display: none; 
        position: fixed; 
        top: 0; 
        left: 0; 
        width: 100%; 
        height: 100%; 
        background: rgba(0,0,0,0.5); 
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }
    .modal.active { display: flex; }
    .modal-content { 
        background: white; 
        padding: 30px; 
        border-radius: 10px; 
        max-width: 600px; 
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .close-modal {
        font-size: 28px;
        cursor: pointer;
        color: #999;
    }
    
    /* ALERT */
    .alert {
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
    .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    
    /* IMAGE */
    .product-img { 
        width: 60px; 
        height: 60px; 
        object-fit: contain; 
        border-radius: 6px;
        border: 1px solid #f0f0f0;
    }
    
    /* IMAGE UPLOAD */
    .image-upload-container {
        margin: 15px 0;
        padding: 20px;
        border: 2px dashed #ddd;
        border-radius: 8px;
        text-align: center;
        background: #f8f9fa;
        transition: 0.3s;
    }
    .image-upload-container:hover {
        border-color: var(--primary);
        background: #e3f2fd;
    }
    .image-upload-container.dragover {
        border-color: var(--success);
        background: #d4edda;
    }
    .upload-btn-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
    }
    .upload-btn {
        padding: 10px 20px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        transition: 0.3s;
    }
    .upload-btn:hover {
        background: #357abd;
    }
    .upload-btn-wrapper input[type=file] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }
    .image-preview {
        margin-top: 15px;
        max-width: 300px;
        margin-left: auto;
        margin-right: auto;
    }
    .image-preview img {
        width: 100%;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .image-preview-actions {
        margin-top: 10px;
        display: flex;
        gap: 10px;
        justify-content: center;
    }
    .remove-image-btn {
        padding: 6px 12px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
    }
    .upload-info {
        margin-top: 10px;
        font-size: 13px;
        color: #666;
    }
    .uploading {
        display: none;
        padding: 10px;
        background: #fff3cd;
        border-radius: 6px;
        margin-top: 10px;
    }
  </style>
</head>
<body>

  <aside class="sidebar">
    <h2><i class="fas fa-mug-hot"></i> Cửa Hàng Sữa</h2>
    <p style="opacity:0.7; font-size:14px;">Admin Panel</p>
    <p style="margin-top:10px;">Xin chào, <strong><?php echo htmlspecialchars($user['ho_ten']); ?></strong></p>
    
    <ul class="sidebar-menu">
        <li><a href="?page=dashboard" class="<?= $page=='dashboard'?'active':'' ?>">
            <i class="fas fa-chart-line"></i> Dashboard
        </a></li>
        <li><a href="?page=products" class="<?= $page=='products'?'active':'' ?>">
            <i class="fas fa-box"></i> Sản phẩm
        </a></li>
        <li><a href="?page=categories" class="<?= $page=='categories'?'active':'' ?>">
            <i class="fas fa-tags"></i> Danh mục
        </a></li>
        <li><a href="?page=orders" class="<?= $page=='orders'?'active':'' ?>">
            <i class="fas fa-shopping-cart"></i> Đơn hàng
        </a></li>
        <li><a href="?page=promotions" class="<?= $page=='promotions'?'active':'' ?>">
         <i class="fas fa-percent"></i> Khuyến mãi
        </a></li>
        <li><a href="?page=customers" class="<?= $page=='customers'?'active':'' ?>">
            <i class="fas fa-users"></i> Khách hàng
        </a></li>
    </ul>
    
    <hr style="margin:30px 0; opacity:0.3">
    <a href="../pages/index.php" class="btn btn-primary btn-sm" style="width:100%; text-align:center; margin-bottom:10px;">
        <i class="fas fa-home"></i> Về trang chủ
    </a>
    <a href="../pages/tai-khoan.php" class="logout-btn" style="width:100%; text-align:center;">
        <i class="fas fa-sign-out-alt"></i> Đăng xuất
    </a>
  </aside>

  <main class="main">
    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?php 
                $msgs = [
                    'added' => 'Thêm mới thành công!',
                    'updated' => 'Cập nhật thành công!',
                    'deleted' => 'Xóa thành công!'
                ];
                echo $msgs[$_GET['msg']] ?? 'Thao tác thành công!';
            ?>
        </div>
    <?php endif; ?>

    <?php if($page == 'dashboard'): ?>
        <h1 style="margin-bottom:30px;">Dashboard</h1>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-info">
                    <h3>Doanh thu</h3>
                    <div class="value"><?php echo formatCurrency($revenue); ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="stat-info">
                    <h3>Đơn hàng</h3>
                    <div class="value"><?php echo $totalOrders; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-info">
                    <h3>Sản phẩm</h3>
                    <div class="value"><?php echo $totalProducts; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>Khách hàng</h3>
                    <div class="value"><?php echo $totalCustomers; ?></div>
                </div>
            </div>
        </div>

        <!-- BIỂU ĐỒ DOANH THU -->
        <div class="chart-container">
            <div class="card-header">
                <h2><i class="fas fa-chart-bar"></i> Thống kê doanh thu</h2>
            </div>
            
            <div class="chart-controls">
                <button class="chart-btn active" onclick="changeChartType('day')" id="btn-day">
                    <i class="fas fa-calendar-day"></i> Theo ngày
                </button>
                <button class="chart-btn" onclick="changeChartType('week')" id="btn-week">
                    <i class="fas fa-calendar-week"></i> Theo tuần
                </button>
                <button class="chart-btn" onclick="changeChartType('month')" id="btn-month">
                    <i class="fas fa-calendar-alt"></i> Theo tháng
                </button>
                <button class="chart-btn" onclick="changeChartType('year')" id="btn-year">
                    <i class="fas fa-calendar"></i> Theo năm
                </button>
                
                <div class="date-picker-wrapper">
                    <label id="dateLabel">Chọn ngày:</label>
                    <input type="date" id="customDate" value="<?php echo date('Y-m-d'); ?>">
                    <button onclick="loadCustomDate()">
                        <i class="fas fa-search"></i> Xem
                    </button>
                    <button class="reset-btn" onclick="resetChart()">
                        <i class="fas fa-redo"></i> Mặc định
                    </button>
                </div>
            </div>
            
            <div class="chart-wrapper">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-clock"></i> Đơn hàng mới nhất</h2>
                <a href="?page=orders" class="btn btn-primary btn-sm">Xem tất cả</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT dh.*, kh.ho_ten 
                            FROM don_hang dh 
                            LEFT JOIN khach_hang kh ON dh.ma_khach_hang = kh.ma_khach_hang 
                            ORDER BY dh.ngay_tao DESC LIMIT 10";
                    $recentOrders = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach($recentOrders as $order): 
                    ?>
                    <tr>
                        <td><strong>#<?php echo $order['ma_don_hang']; ?></strong></td>
                        <td><?php echo htmlspecialchars($order['ho_ten'] ?? 'Khách lẻ'); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['ngay_tao'])); ?></td>
                        <td><strong><?php echo formatCurrency($order['tong_tien']); ?></strong></td>
                        <td><span class="status <?php echo $order['trang_thai']; ?>">
                            <?php echo str_replace('_', ' ', ucfirst($order['trang_thai'])); ?>
                        </span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php elseif($page == 'products'): ?>
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-box"></i> Quản lý sản phẩm</h2>
                <button class="btn btn-success" onclick="openModal('addProductModal')">
                    <i class="fas fa-plus"></i> Thêm sản phẩm
                </button>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $products = $conn->query("SELECT sp.*, dm.ten_danh_muc 
                                              FROM san_pham sp 
                                              LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.ma_danh_muc 
                                              ORDER BY sp.ma_san_pham DESC")->fetchAll(PDO::FETCH_ASSOC);
                    foreach($products as $p): 
                    ?>
                    <tr>
                        <td><?php echo $p['ma_san_pham']; ?></td>
                        <td>
                            <?php if($p['hinh_anh']): ?>
                                <img src="../assets/images/<?php echo $p['hinh_anh']; ?>" class="product-img" alt="">
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($p['ten_san_pham']); ?></strong></td>
                        <td><?php echo htmlspecialchars($p['ten_danh_muc'] ?? '-'); ?></td>
                        <td><?php echo formatCurrency($p['gia']); ?></td>
                        <td><?php echo $p['so_luong']; ?></td>
                        <td>
                            <button class="btn btn-primary btn-sm" onclick='editProduct(<?php echo json_encode($p); ?>)'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Xác nhận xóa?')">
                                <input type="hidden" name="action" value="delete_product">
                                <input type="hidden" name="ma_san_pham" value="<?php echo $p['ma_san_pham']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div id="addProductModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Thêm sản phẩm mới</h2>
                    <span class="close-modal" onclick="closeModal('addProductModal')">&times;</span>
                </div>
                <form method="POST" id="addProductForm">
                    <input type="hidden" name="action" value="add_product">
                    
                    <div class="form-group">
                        <label>Tên sản phẩm *</label>
                        <input type="text" name="ten_san_pham" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Danh mục *</label>
                        <select name="ma_danh_muc" class="form-control" required>
                            <?php
                            $categories = $conn->query("SELECT * FROM danh_muc")->fetchAll(PDO::FETCH_ASSOC);
                            foreach($categories as $cat):
                            ?>
                            <option value="<?php echo $cat['ma_danh_muc']; ?>">
                                <?php echo htmlspecialchars($cat['ten_danh_muc']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Giá *</label>
                        <input type="number" name="gia" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Số lượng *</label>
                        <input type="number" name="so_luong" class="form-control" value="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Hình ảnh *</label>
                        <input type="hidden" name="hinh_anh" id="add_hinh_anh_hidden" required>
                        
                        <div class="image-upload-container" id="addImageUploadContainer">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 40px; color: #999; margin-bottom: 10px;"></i>
                            <div class="upload-btn-wrapper">
                                <button type="button" class="upload-btn">
                                    <i class="fas fa-upload"></i> Chọn ảnh
                                </button>
                                <input type="file" id="addImageInput" accept="image/*" onchange="handleImageUpload(this, 'add')">
                            </div>
                            <div class="upload-info">
                                Hoặc kéo thả ảnh vào đây<br>
                                <small>JPG, PNG, GIF, WEBP (Tối đa 5MB)</small>
                            </div>
                            <div class="uploading" id="addUploading">
                                <i class="fas fa-spinner fa-spin"></i> Đang upload...
                            </div>
                        </div>
                        
                        <div class="image-preview" id="addImagePreview" style="display: none;">
                            <img id="addPreviewImg" src="" alt="Preview">
                            <div class="image-preview-actions">
                                <button type="button" class="remove-image-btn" onclick="removeImage('add')">
                                    <i class="fas fa-trash"></i> Xóa ảnh
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Mô tả</label>
                        <textarea name="mo_ta" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success" style="width:100%;">
                        <i class="fas fa-save"></i> Lưu
                    </button>
                </form>
            </div>
        </div>
        
        <div id="editProductModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Sửa sản phẩm</h2>
                    <span class="close-modal" onclick="closeModal('editProductModal')">&times;</span>
                </div>
                <form method="POST" id="editProductForm">
                    <input type="hidden" name="action" value="update_product">
                    <input type="hidden" name="ma_san_pham" id="edit_ma_san_pham">
                    
                    <div class="form-group">
                        <label>Tên sản phẩm *</label>
                        <input type="text" name="ten_san_pham" id="edit_ten_san_pham" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Danh mục *</label>
                        <select name="ma_danh_muc" id="edit_ma_danh_muc" class="form-control" required>
                            <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['ma_danh_muc']; ?>">
                                <?php echo htmlspecialchars($cat['ten_danh_muc']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Giá *</label>
                        <input type="number" name="gia" id="edit_gia" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Số lượng *</label>
                        <input type="number" name="so_luong" id="edit_so_luong" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Hình ảnh</label>
                        <input type="hidden" name="hinh_anh" id="edit_hinh_anh_hidden">
                        
                        <div class="image-upload-container" id="editImageUploadContainer">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 40px; color: #999; margin-bottom: 10px;"></i>
                            <div class="upload-btn-wrapper">
                                <button type="button" class="upload-btn">
                                    <i class="fas fa-upload"></i> Chọn ảnh mới
                                </button>
                                <input type="file" id="editImageInput" accept="image/*" onchange="handleImageUpload(this, 'edit')">
                            </div>
                            <div class="upload-info">
                                Hoặc kéo thả ảnh vào đây<br>
                                <small>JPG, PNG, GIF, WEBP (Tối đa 5MB)</small>
                            </div>
                            <div class="uploading" id="editUploading">
                                <i class="fas fa-spinner fa-spin"></i> Đang upload...
                            </div>
                        </div>
                        
                        <div class="image-preview" id="editImagePreview" style="display: none;">
                            <img id="editPreviewImg" src="" alt="Preview">
                            <div class="image-preview-actions">
                                <button type="button" class="remove-image-btn" onclick="removeImage('edit')">
                                    <i class="fas fa-trash"></i> Xóa ảnh
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Mô tả</label>
                        <textarea name="mo_ta" id="edit_mo_ta" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success" style="width:100%;">
                        <i class="fas fa-save"></i> Cập nhật
                    </button>
                </form>
            </div>
        </div>

    <?php elseif($page == 'categories'): ?>
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-tags"></i> Quản lý danh mục</h2>
                <button class="btn btn-success" onclick="openModal('addCategoryModal')">
                    <i class="fas fa-plus"></i> Thêm danh mục
                </button>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên danh mục</th>
                        <th>Số sản phẩm</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $categories = $conn->query("SELECT dm.*, COUNT(sp.ma_san_pham) as total_products 
                                                FROM danh_muc dm 
                                                LEFT JOIN san_pham sp ON dm.ma_danh_muc = sp.ma_danh_muc 
                                                GROUP BY dm.ma_danh_muc 
                                                ORDER BY dm.ma_danh_muc")->fetchAll(PDO::FETCH_ASSOC);
                    foreach($categories as $cat): 
                    ?>
                    <tr>
                        <td><?php echo $cat['ma_danh_muc']; ?></td>
                        <td><strong><?php echo htmlspecialchars($cat['ten_danh_muc']); ?></strong></td>
                        <td><?php echo $cat['total_products']; ?> sản phẩm</td>
                        <td>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Xác nhận xóa danh mục này?')">
                                <input type="hidden" name="action" value="delete_category">
                                <input type="hidden" name="ma_danh_muc" value="<?php echo $cat['ma_danh_muc']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div id="addCategoryModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Thêm danh mục mới</h2>
                    <span class="close-modal" onclick="closeModal('addCategoryModal')">&times;</span>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="add_category">
                    
                    <div class="form-group">
                        <label>Tên danh mục *</label>
                        <input type="text" name="ten_danh_muc" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-success" style="width:100%;">
                        <i class="fas fa-save"></i> Lưu
                    </button>
                </form>
            </div>
        </div>

    <?php elseif($page == 'orders'): ?>
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-shopping-cart"></i> Quản lý đơn hàng</h2>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $orders = $conn->query("SELECT dh.*, kh.ho_ten, kh.email, kh.so_dien_thoai
                                            FROM don_hang dh 
                                            LEFT JOIN khach_hang kh ON dh.ma_khach_hang = kh.ma_khach_hang 
                                            ORDER BY dh.ngay_tao DESC")->fetchAll(PDO::FETCH_ASSOC);
                    foreach($orders as $order): 
                    ?>
                    <tr>
                        <td><strong>#<?php echo $order['ma_don_hang']; ?></strong></td>
                        <td>
                            <?php echo htmlspecialchars($order['ho_ten'] ?? 'Khách lẻ'); ?><br>
                            <small style="color:#777;"><?php echo htmlspecialchars($order['email'] ?? ''); ?></small>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($order['ngay_tao'])); ?></td>
                        <td><strong><?php echo formatCurrency($order['tong_tien']); ?></strong></td>
                        <td><span class="status <?php echo $order['trang_thai']; ?>">
                            <?php echo str_replace('_', ' ', ucfirst($order['trang_thai'])); ?>
                        </span></td>
                        <td>
                            <button class="btn btn-primary btn-sm" onclick='viewOrderDetails(<?php echo $order["ma_don_hang"]; ?>)'>
                                <i class="fas fa-eye"></i> Chi tiết
                            </button>
                            <button class="btn btn-warning btn-sm" onclick='updateOrderStatus(<?php echo json_encode($order); ?>)'>
                                <i class="fas fa-edit"></i> Cập nhật
                            </button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('CẢNH BÁO: Bạn có chắc chắn muốn xóa đơn hàng #<?php echo $order['ma_don_hang']; ?>?\nHành động này sẽ xóa cả chi tiết đơn hàng và không thể hoàn tác!')">
                                <input type="hidden" name="action" value="delete_order">
                                <input type="hidden" name="ma_don_hang" value="<?php echo $order['ma_don_hang']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div id="orderDetailModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Chi tiết đơn hàng</h2>
                    <span class="close-modal" onclick="closeModal('orderDetailModal')">&times;</span>
                </div>
                <div id="orderDetailContent"></div>
            </div>
        </div>
        
        <div id="updateStatusModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Cập nhật trạng thái đơn hàng</h2>
                    <span class="close-modal" onclick="closeModal('updateStatusModal')">&times;</span>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="update_order_status">
                    <input type="hidden" name="ma_don_hang" id="status_ma_don_hang">
                    
                    <div class="form-group">
                        <label>Trạng thái mới *</label>
                        <select name="trang_thai" id="status_trang_thai" class="form-control" required>
                            <option value="cho_xac_nhan">Chờ xác nhận</option>
                            <option value="da_xac_nhan">Đã xác nhận</option>
                            <option value="dang_chuan_bi">Đang chuẩn bị</option>
                            <option value="dang_giao">Đang giao</option>
                            <option value="hoan_thanh">Hoàn thành</option>
                            <option value="huy">Hủy</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success" style="width:100%;">
                        <i class="fas fa-save"></i> Cập nhật
                    </button>
                </form>
            </div>
        </div>

   
        <?php elseif($page == 'promotions'): ?>
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-percent"></i> Quản lý khuyến mãi</h2>
            <button class="btn btn-success" onclick="openModal('addPromotionModal')">
                <i class="fas fa-plus"></i> Thêm khuyến mãi
            </button>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>Mã giảm giá</th>
                    <th>Tên khuyến mãi</th>
                    <th>Loại</th>
                    <th>Giá trị</th>
                    <th>ĐH tối thiểu</th>
                    <th>Số lượng</th>
                    <th>Thời gian</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $promotions = $conn->query("SELECT * FROM khuyen_mai ORDER BY ma_khuyen_mai DESC")->fetchAll(PDO::FETCH_ASSOC);
                foreach($promotions as $promo): 
                    $today = date('Y-m-d');
                    $is_expired = ($promo['ngay_ket_thuc'] && $promo['ngay_ket_thuc'] < $today);
                    $is_upcoming = ($promo['ngay_bat_dau'] && $promo['ngay_bat_dau'] > $today);
                ?>
                <tr>
                    <td><?php echo $promo['ma_khuyen_mai']; ?></td>
                    <td><strong><?php echo htmlspecialchars($promo['ma_giam_gia']); ?></strong></td>
                    <td><?php echo htmlspecialchars($promo['ten_khuyen_mai']); ?></td>
                    <td>
                        <?php if($promo['loai_giam'] == 'phan_tram'): ?>
                            <span class="status dang_giao">Phần trăm</span>
                        <?php else: ?>
                            <span class="status da_xac_nhan">Tiền mặt</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php 
                        if($promo['loai_giam'] == 'phan_tram') {
                            echo number_format($promo['gia_tri_giam'], 0) . '%';
                        } else {
                            echo formatCurrency($promo['gia_tri_giam']);
                        }
                        ?>
                    </td>
                    <td><?php echo formatCurrency($promo['don_hang_toi_thieu']); ?></td>
                    <td>
                        <?php 
                        if($promo['so_luong'] === null) {
                            echo '<span style="color: #27ae60;">Không giới hạn</span>';
                        } else {
                            $remaining = $promo['so_luong'] - $promo['da_su_dung'];
                            echo $remaining . '/' . $promo['so_luong'];
                        }
                        ?>
                    </td>
                    <td>
                        <small>
                            <?php echo $promo['ngay_bat_dau'] ? date('d/m/Y', strtotime($promo['ngay_bat_dau'])) : '-'; ?>
                            <br>đến<br>
                            <?php echo $promo['ngay_ket_thuc'] ? date('d/m/Y', strtotime($promo['ngay_ket_thuc'])) : '-'; ?>
                        </small>
                    </td>
                    <td>
                        <?php if($is_expired): ?>
                            <span class="status huy">Hết hạn</span>
                        <?php elseif($is_upcoming): ?>
                            <span class="status cho_xac_nhan">Sắp diễn ra</span>
                        <?php elseif($promo['trang_thai'] == 'active'): ?>
                            <span class="status hoan_thanh">Đang hoạt động</span>
                        <?php else: ?>
                            <span class="status huy">Ngừng hoạt động</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick='editPromotion(<?php echo json_encode($promo); ?>)'>
                            <i class="fas fa-edit"></i>
                        </button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Xác nhận xóa khuyến mãi này?')">
                            <input type="hidden" name="action" value="delete_promotion">
                            <input type="hidden" name="ma_khuyen_mai" value="<?php echo $promo['ma_khuyen_mai']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- MODAL THÊM KHUYẾN MÃI -->
    <div id="addPromotionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Thêm khuyến mãi mới</h2>
                <span class="close-modal" onclick="closeModal('addPromotionModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add_promotion">
                
                <div class="form-group">
                    <label>Mã giảm giá * <small>(VD: GIAM20, SUMMER2025)</small></label>
                    <input type="text" name="ma_giam_gia" class="form-control" required 
                           style="text-transform:uppercase;" placeholder="VD: GIAM50K">
                </div>
                
                <div class="form-group">
                    <label>Tên khuyến mãi *</label>
                    <input type="text" name="ten_khuyen_mai" class="form-control" required 
                           placeholder="VD: Giảm 50K cho đơn từ 500K">
                </div>
                
                <div class="form-group">
                    <label>Loại giảm giá *</label>
                    <select name="loai_giam" id="add_loai_giam" class="form-control" required onchange="updateLabel('add')">
                        <option value="tien_mat">Tiền mặt (VNĐ)</option>
                        <option value="phan_tram">Phần trăm (%)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label id="add_gia_tri_label">Giá trị giảm * <small>(VNĐ)</small></label>
                    <input type="number" name="gia_tri_giam" class="form-control" required 
                           placeholder="50000" step="0.01" min="0">
                </div>
                
                <div class="form-group">
                    <label>Đơn hàng tối thiểu <small>(VNĐ)</small></label>
                    <input type="number" name="don_hang_toi_thieu" class="form-control" 
                           value="0" step="0.01" min="0" placeholder="0">
                </div>
                
                <div class="form-group">
                    <label>Số lượng <small>(Để trống = không giới hạn)</small></label>
                    <input type="number" name="so_luong" class="form-control" 
                           placeholder="Không giới hạn" min="1">
                </div>
                
                <div class="form-group">
                    <label>Ngày bắt đầu</label>
                    <input type="date" name="ngay_bat_dau" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Ngày kết thúc</label>
                    <input type="date" name="ngay_ket_thuc" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Trạng thái *</label>
                    <select name="trang_thai" class="form-control" required>
                        <option value="active">Hoạt động</option>
                        <option value="inactive">Ngừng hoạt động</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea name="mo_ta" class="form-control" rows="3" 
                              placeholder="Mô tả chi tiết về khuyến mãi"></textarea>
                </div>
                
                <button type="submit" class="btn btn-success" style="width:100%;">
                    <i class="fas fa-save"></i> Lưu
                </button>
            </form>
        </div>
    </div>
    
    <!-- MODAL SỬA KHUYẾN MÃI -->
    <div id="editPromotionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Sửa khuyến mãi</h2>
                <span class="close-modal" onclick="closeModal('editPromotionModal')">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="update_promotion">
                <input type="hidden" name="ma_khuyen_mai" id="edit_ma_khuyen_mai">
                
                <div class="form-group">
                    <label>Mã giảm giá *</label>
                    <input type="text" name="ma_giam_gia" id="edit_ma_giam_gia" class="form-control" required 
                           style="text-transform:uppercase;">
                </div>
                
                <div class="form-group">
                    <label>Tên khuyến mãi *</label>
                    <input type="text" name="ten_khuyen_mai" id="edit_ten_khuyen_mai" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Loại giảm giá *</label>
                    <select name="loai_giam" id="edit_loai_giam" class="form-control" required onchange="updateLabel('edit')">
                        <option value="tien_mat">Tiền mặt (VNĐ)</option>
                        <option value="phan_tram">Phần trăm (%)</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label id="edit_gia_tri_label">Giá trị giảm *</label>
                    <input type="number" name="gia_tri_giam" id="edit_gia_tri_giam" class="form-control" required 
                           step="0.01" min="0">
                </div>
                
                <div class="form-group">
                    <label>Đơn hàng tối thiểu <small>(VNĐ)</small></label>
                    <input type="number" name="don_hang_toi_thieu" id="edit_don_hang_toi_thieu" class="form-control" 
                           step="0.01" min="0">
                </div>
                
                <div class="form-group">
                    <label>Số lượng <small>(Để trống = không giới hạn)</small></label>
                    <input type="number" name="so_luong" id="edit_so_luong" class="form-control" min="1">
                </div>
                
                <div class="form-group">
                    <label>Ngày bắt đầu</label>
                    <input type="date" name="ngay_bat_dau" id="edit_ngay_bat_dau" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Ngày kết thúc</label>
                    <input type="date" name="ngay_ket_thuc" id="edit_ngay_ket_thuc" class="form-control">
                </div>
                
                <div class="form-group">
                    <label>Trạng thái *</label>
                    <select name="trang_thai" id="edit_trang_thai" class="form-control" required>
                        <option value="active">Hoạt động</option>
                        <option value="inactive">Ngừng hoạt động</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Mô tả</label>
                    <textarea name="mo_ta" id="edit_mo_ta" class="form-control" rows="3"></textarea>
                </div>
                
                <button type="submit" class="btn btn-success" style="width:100%;">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
            </form>
        </div>
    </div>
 <?php elseif($page == 'customers'): ?>
        <div class="card">
            <div class="card-header">
                <h2><i class="fas fa-users"></i> Quản lý khách hàng</h2>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Mã KH</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Vai trò</th>
                        <th>Ngày tạo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $customers = $conn->query("SELECT * FROM khach_hang ORDER BY ngay_tao DESC")->fetchAll(PDO::FETCH_ASSOC);
                    foreach($customers as $cus): 
                    ?>
                    <tr>
                        <td><?php echo $cus['ma_khach_hang']; ?></td>
                        <td><strong><?php echo htmlspecialchars($cus['ho_ten']); ?></strong></td>
                        <td><?php echo htmlspecialchars($cus['email']); ?></td>
                        <td><?php echo htmlspecialchars($cus['so_dien_thoai'] ?? '-'); ?></td>
                        <td>
                            <span class="status <?php echo $cus['role']=='admin'?'cho_xac_nhan':'hoan_thanh'; ?>">
                                <?php echo ucfirst($cus['role']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($cus['ngay_tao'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

  </main>

  <script>
    // Chart instance
    let revenueChart = null;
    let currentChartType = 'day';
    
    // Khởi tạo biểu đồ khi trang load
    window.addEventListener('load', function() {
        if (document.getElementById('revenueChart')) {
            loadChartData('day');
        }
        
        // Setup drag and drop cho upload ảnh
        setupDragDrop('addImageUploadContainer', 'addImageInput');
        setupDragDrop('editImageUploadContainer', 'editImageInput');
    });
    
    // Setup drag and drop
    function setupDragDrop(containerId, inputId) {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        container.addEventListener('dragover', (e) => {
            e.preventDefault();
            container.classList.add('dragover');
        });
        
        container.addEventListener('dragleave', (e) => {
            e.preventDefault();
            container.classList.remove('dragover');
        });
        
        container.addEventListener('drop', (e) => {
            e.preventDefault();
            container.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const input = document.getElementById(inputId);
                input.files = files;
                
                // Trigger change event
                const event = new Event('change', { bubbles: true });
                input.dispatchEvent(event);
            }
        });
    }
    
    // Xử lý upload ảnh
    function handleImageUpload(input, mode) {
        const file = input.files[0];
        if (!file) return;
        
        // Kiểm tra loại file
        if (!file.type.match('image.*')) {
            alert('Vui lòng chọn file ảnh!');
            input.value = '';
            return;
        }
        
        // Kiểm tra kích thước (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('File quá lớn! Vui lòng chọn file nhỏ hơn 5MB.');
            input.value = '';
            return;
        }
        
        // Hiển thị loading
        document.getElementById(mode + 'Uploading').style.display = 'block';
        document.getElementById(mode + 'ImageUploadContainer').style.opacity = '0.5';
        
        // Upload file
        const formData = new FormData();
        formData.append('image', file);
        
        fetch('../admin/upload.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById(mode + 'Uploading').style.display = 'none';
            document.getElementById(mode + 'ImageUploadContainer').style.opacity = '1';
            
            if (data.success) {
                // Lưu tên file
                document.getElementById(mode + '_hinh_anh_hidden').value = data.filename;
                
                // Hiển thị preview
                document.getElementById(mode + 'ImageUploadContainer').style.display = 'none';
                document.getElementById(mode + 'ImagePreview').style.display = 'block';
                document.getElementById(mode + 'PreviewImg').src = data.path;
            } else {
                alert('Lỗi: ' + data.message);
                input.value = '';
            }
        })
        .catch(error => {
            document.getElementById(mode + 'Uploading').style.display = 'none';
            document.getElementById(mode + 'ImageUploadContainer').style.opacity = '1';
            alert('Có lỗi xảy ra khi upload ảnh!');
            console.error('Error:', error);
            input.value = '';
        });
    }
    
    // Xóa ảnh
    function removeImage(mode) {
        document.getElementById(mode + '_hinh_anh_hidden').value = '';
        document.getElementById(mode + 'ImageUploadContainer').style.display = 'block';
        document.getElementById(mode + 'ImagePreview').style.display = 'none';
        document.getElementById(mode + 'PreviewImg').src = '';
        document.getElementById(mode + 'ImageInput').value = '';
    }
    
    // Thay đổi loại biểu đồ
    function changeChartType(type) {
        currentChartType = type;
        
        // Update active button
        document.querySelectorAll('.chart-btn').forEach(btn => btn.classList.remove('active'));
        document.getElementById('btn-' + type).classList.add('active');
        
        // Update label
        const labels = {
            'day': 'Chọn ngày:',
            'week': 'Chọn tuần:',
            'month': 'Chọn tháng:',
            'year': 'Chọn năm:'
        };
        document.getElementById('dateLabel').textContent = labels[type];
        
        // Load default data
        loadChartData(type);
    }
    
    // Load dữ liệu biểu đồ mặc định
    function loadChartData(type, customDate = null) {
        let url = '?action=get_chart_data&type=' + type;
        if (customDate) {
            url += '&date=' + customDate;
        }
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                updateChart(data, type);
            })
            .catch(error => console.error('Error:', error));
    }
    
    // Load dữ liệu với ngày tùy chọn
    function loadCustomDate() {
        const customDate = document.getElementById('customDate').value;
        if (!customDate) {
            alert('Vui lòng chọn ngày!');
            return;
        }
        loadChartData(currentChartType, customDate);
    }
    
    // Reset về biểu đồ mặc định
    function resetChart() {
        document.getElementById('customDate').value = '<?php echo date('Y-m-d'); ?>';
        loadChartData(currentChartType);
    }
    
    // Cập nhật biểu đồ
    function updateChart(data, type) {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        // Destroy existing chart
        if (revenueChart) {
            revenueChart.destroy();
        }
        
        // Sử dụng title từ server hoặc tạo mặc định
        let title = data.title || 'Doanh thu';
        
        // Kiểm tra nếu không có dữ liệu
        if (!data.labels || data.labels.length === 0) {
            ctx.fillStyle = '#999';
            ctx.font = '16px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('Không có dữ liệu cho khoảng thời gian này', ctx.canvas.width / 2, ctx.canvas.height / 2);
            return;
        }
        
        // Create new chart
        revenueChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Doanh thu (₫)',
                    data: data.values,
                    backgroundColor: 'rgba(74, 144, 226, 0.7)',
                    borderColor: 'rgba(74, 144, 226, 1)',
                    borderWidth: 2,
                    borderRadius: 6,
                    hoverBackgroundColor: 'rgba(74, 144, 226, 0.9)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: title,
                        font: {
                            size: 16,
                            weight: 'bold'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += new Intl.NumberFormat('vi-VN').format(context.parsed.y) + 'đ';
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return new Intl.NumberFormat('vi-VN', {
                                    notation: 'compact',
                                    compactDisplay: 'short'
                                }).format(value) + 'đ';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
    
    // Modal functions
    function openModal(id) {
        document.getElementById(id).classList.add('active');
        
        // Reset upload form khi mở modal thêm mới
        if (id === 'addProductModal') {
            removeImage('add');
        }
    }
    
    function closeModal(id) {
        document.getElementById(id).classList.remove('active');
    }
    
    // Edit product
    function editProduct(product) {
        document.getElementById('edit_ma_san_pham').value = product.ma_san_pham;
        document.getElementById('edit_ten_san_pham').value = product.ten_san_pham;
        document.getElementById('edit_ma_danh_muc').value = product.ma_danh_muc;
        document.getElementById('edit_gia').value = product.gia;
        document.getElementById('edit_so_luong').value = product.so_luong;
        document.getElementById('edit_mo_ta').value = product.mo_ta || '';
        
        // Xử lý hình ảnh
        if (product.hinh_anh) {
            document.getElementById('edit_hinh_anh_hidden').value = product.hinh_anh;
            document.getElementById('editImageUploadContainer').style.display = 'none';
            document.getElementById('editImagePreview').style.display = 'block';
            document.getElementById('editPreviewImg').src = '../assets/images/' + product.hinh_anh;
        } else {
            removeImage('edit');
        }
        
        openModal('editProductModal');
    }
    
    // View order details
    function viewOrderDetails(orderId) {
        fetch('?page=orders&action=get_order_details&id=' + orderId)
            .then(response => response.json())
            .then(data => {
                let html = '<div style="padding:20px;">';
                html += '<h3>Đơn hàng #' + orderId + '</h3>';
                html += '<p><strong>Khách hàng:</strong> ' + (data.customer || 'Khách lẻ') + '</p>';
                html += '<p><strong>Email:</strong> ' + (data.email || '-') + '</p>';
                html += '<p><strong>Tổng tiền:</strong> ' + data.total + '</p>';
                html += '<hr><h4>Chi tiết sản phẩm:</h4>';
                html += '<table style="width:100%;"><thead><tr><th>Sản phẩm</th><th>SL</th><th>Giá</th></tr></thead><tbody>';
                data.items.forEach(item => {
                    html += '<tr><td>' + item.name + '</td><td>' + item.quantity + '</td><td>' + item.price + '</td></tr>';
                });
                html += '</tbody></table></div>';
                document.getElementById('orderDetailContent').innerHTML = html;
                openModal('orderDetailModal');
            })
            .catch(err => alert('Không thể tải chi tiết đơn hàng'));
    }
    
    // Update order status
    function updateOrderStatus(order) {
        document.getElementById('status_ma_don_hang').value = order.ma_don_hang;
        document.getElementById('status_trang_thai').value = order.trang_thai;
        openModal('updateStatusModal');
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.classList.remove('active');
        }
    }
    // Update label khi thay đổi loại giảm giá
function updateLabel(mode) {
    const select = document.getElementById(mode + '_loai_giam');
    const label = document.getElementById(mode + '_gia_tri_label');
    
    if (select.value === 'phan_tram') {
        label.innerHTML = 'Giá trị giảm * <small>(%)</small>';
    } else {
        label.innerHTML = 'Giá trị giảm * <small>(VNĐ)</small>';
    }
}

// Edit promotion
function editPromotion(promo) {
    document.getElementById('edit_ma_khuyen_mai').value = promo.ma_khuyen_mai;
    document.getElementById('edit_ma_giam_gia').value = promo.ma_giam_gia;
    document.getElementById('edit_ten_khuyen_mai').value = promo.ten_khuyen_mai;
    document.getElementById('edit_loai_giam').value = promo.loai_giam;
    document.getElementById('edit_gia_tri_giam').value = promo.gia_tri_giam;
    document.getElementById('edit_don_hang_toi_thieu').value = promo.don_hang_toi_thieu;
    document.getElementById('edit_so_luong').value = promo.so_luong || '';
    document.getElementById('edit_ngay_bat_dau').value = promo.ngay_bat_dau || '';
    document.getElementById('edit_ngay_ket_thuc').value = promo.ngay_ket_thuc || '';
    document.getElementById('edit_trang_thai').value = promo.trang_thai;
    document.getElementById('edit_mo_ta').value = promo.mo_ta || '';
    
    updateLabel('edit');
    openModal('editPromotionModal');
}
  </script>
</body>
</html>