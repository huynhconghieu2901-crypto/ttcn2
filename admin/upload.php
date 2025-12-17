<?php
session_start();
require_once '../config/config.php';

// Kiểm tra quyền admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập']);
    exit();
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    
    // Kiểm tra lỗi upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi upload file']);
        exit();
    }
    
    // Kiểm tra kích thước file (max 5MB)
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        echo json_encode(['success' => false, 'message' => 'File quá lớn (tối đa 5MB)']);
        exit();
    }
    
    // Kiểm tra loại file
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $fileType = mime_content_type($file['tmp_name']);
    
    if (!in_array($fileType, $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Chỉ chấp nhận file ảnh (JPG, PNG, GIF, WEBP)']);
        exit();
    }
    
    // Tạo tên file unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newFileName = 'product_' . time() . '_' . uniqid() . '.' . $extension;
    
    // Đường dẫn lưu file
    $uploadDir = '../assets/images/';
    
    // Tạo thư mục nếu chưa có
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $uploadPath = $uploadDir . $newFileName;
    
    // Di chuyển file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        // Tối ưu ảnh (resize nếu quá lớn)
        optimizeImage($uploadPath, 800, 800);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Upload thành công',
            'filename' => $newFileName,
            'path' => '../assets/images/' . $newFileName
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Không thể lưu file']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Không có file được upload']);
}

// Hàm tối ưu ảnh
function optimizeImage($filePath, $maxWidth, $maxHeight) {
    $imageInfo = getimagesize($filePath);
    if (!$imageInfo) return false;
    
    list($width, $height, $type) = $imageInfo;
    
    // Không cần resize nếu ảnh đã nhỏ hơn max
    if ($width <= $maxWidth && $height <= $maxHeight) {
        return true;
    }
    
    // Tính tỷ lệ
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    $newWidth = round($width * $ratio);
    $newHeight = round($height * $ratio);
    
    // Tạo ảnh từ file gốc
    switch ($type) {
        case IMAGETYPE_JPEG:
            $source = imagecreatefromjpeg($filePath);
            break;
        case IMAGETYPE_PNG:
            $source = imagecreatefrompng($filePath);
            break;
        case IMAGETYPE_GIF:
            $source = imagecreatefromgif($filePath);
            break;
        case IMAGETYPE_WEBP:
            $source = imagecreatefromwebp($filePath);
            break;
        default:
            return false;
    }
    
    // Tạo ảnh mới
    $newImage = imagecreatetruecolor($newWidth, $newHeight);
    
    // Giữ transparent cho PNG và GIF
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagealphablending($newImage, false);
        imagesavealpha($newImage, true);
        $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
        imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
    }
    
    // Resize
    imagecopyresampled($newImage, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    // Lưu ảnh mới
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($newImage, $filePath, 85);
            break;
        case IMAGETYPE_PNG:
            imagepng($newImage, $filePath, 8);
            break;
        case IMAGETYPE_GIF:
            imagegif($newImage, $filePath);
            break;
        case IMAGETYPE_WEBP:
            imagewebp($newImage, $filePath, 85);
            break;
    }
    
    // Giải phóng bộ nhớ
    imagedestroy($source);
    imagedestroy($newImage);
    
    return true;
}
?>