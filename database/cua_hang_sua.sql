-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th10 30, 2025 lúc 06:46 AM
-- Phiên bản máy phục vụ: 8.4.7
-- Phiên bản PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `cua_hang_sua`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_don_hang`
--

DROP TABLE IF EXISTS `chi_tiet_don_hang`;
CREATE TABLE IF NOT EXISTS `chi_tiet_don_hang` (
  `ma_chi_tiet` int NOT NULL AUTO_INCREMENT,
  `ma_don_hang` int DEFAULT NULL,
  `ma_san_pham` int DEFAULT NULL,
  `so_luong` int DEFAULT NULL,
  `gia` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`ma_chi_tiet`),
  KEY `ma_don_hang` (`ma_don_hang`),
  KEY `ma_san_pham` (`ma_san_pham`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_don_hang`
--

INSERT INTO `chi_tiet_don_hang` (`ma_chi_tiet`, `ma_don_hang`, `ma_san_pham`, `so_luong`, `gia`) VALUES
(1, 1, 1, 1, 455000.00),
(2, 1, 3, 2, 30000.00),
(3, 2, 4, 1, 34000.00),
(4, 2, 7, 1, 32000.00),
(5, 3, 2, 1, 480000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_muc`
--

DROP TABLE IF EXISTS `danh_muc`;
CREATE TABLE IF NOT EXISTS `danh_muc` (
  `ma_danh_muc` int NOT NULL AUTO_INCREMENT,
  `ten_danh_muc` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`ma_danh_muc`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_muc`
--

INSERT INTO `danh_muc` (`ma_danh_muc`, `ten_danh_muc`) VALUES
(1, 'Sữa bột'),
(2, 'Sữa tươi'),
(3, 'Sữa đặc'),
(4, 'Sữa hạt'),
(5, 'Sữa chua');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang`
--

DROP TABLE IF EXISTS `don_hang`;
CREATE TABLE IF NOT EXISTS `don_hang` (
  `ma_don_hang` int NOT NULL AUTO_INCREMENT,
  `ma_khach_hang` int DEFAULT NULL,
  `tong_tien` decimal(10,2) DEFAULT NULL,
  `trang_thai` enum('cho_xac_nhan','da_xac_nhan','dang_chuan_bi','dang_giao','hoan_thanh','huy') COLLATE utf8mb4_unicode_ci DEFAULT 'cho_xac_nhan',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ma_don_hang`),
  KEY `ma_khach_hang` (`ma_khach_hang`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hang`
--

INSERT INTO `don_hang` (`ma_don_hang`, `ma_khach_hang`, `tong_tien`, `trang_thai`, `ngay_tao`) VALUES
(1, 1, 515000.00, 'hoan_thanh', '2025-11-24 12:51:23'),
(2, 2, 70000.00, 'dang_giao', '2025-11-24 12:51:23'),
(3, 3, 480000.00, 'cho_xac_nhan', '2025-11-24 12:51:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `gio_hang`
--

DROP TABLE IF EXISTS `gio_hang`;
CREATE TABLE IF NOT EXISTS `gio_hang` (
  `ma_gio` int NOT NULL AUTO_INCREMENT,
  `ma_khach_hang` int DEFAULT NULL,
  `ma_san_pham` int DEFAULT NULL,
  `so_luong` int DEFAULT '1',
  `ngay_them` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ma_gio`),
  KEY `ma_khach_hang` (`ma_khach_hang`),
  KEY `ma_san_pham` (`ma_san_pham`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khach_hang`
--

DROP TABLE IF EXISTS `khach_hang`;
CREATE TABLE IF NOT EXISTS `khach_hang` (
  `ma_khach_hang` int NOT NULL AUTO_INCREMENT,
  `ho_ten` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `so_dien_thoai` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mat_khau` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dia_chi` text COLLATE utf8mb4_unicode_ci,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('customer','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'customer',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ma_khach_hang`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `khach_hang`
--

INSERT INTO `khach_hang` (`ma_khach_hang`, `ho_ten`, `email`, `so_dien_thoai`, `mat_khau`, `google_id`, `dia_chi`, `avatar`, `role`, `ngay_tao`) VALUES
(1, 'Nguyễn Văn A', 'vana@gmail.com', '0901002001', '123456', NULL, 'HCM', NULL, 'admin', '2025-11-24 12:51:23'),
(2, 'Trần Thị B', 'thib@gmail.com', '0902003002', '123456', NULL, 'HN', NULL, 'customer', '2025-11-24 12:51:23'),
(3, 'Huỳnh Công Hiếu', 'hieu@gmail.com', '0903004003', '123456', NULL, 'Cần Thơ', NULL, 'customer', '2025-11-24 12:51:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoi_giao_hang`
--

DROP TABLE IF EXISTS `nguoi_giao_hang`;
CREATE TABLE IF NOT EXISTS `nguoi_giao_hang` (
  `ma_shipper` int NOT NULL AUTO_INCREMENT,
  `ho_ten` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `so_dien_thoai` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trang_thai` enum('san_sang','ban') COLLATE utf8mb4_unicode_ci DEFAULT 'san_sang',
  PRIMARY KEY (`ma_shipper`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoi_giao_hang`
--

INSERT INTO `nguoi_giao_hang` (`ma_shipper`, `ho_ten`, `so_dien_thoai`, `trang_thai`) VALUES
(1, 'Shipper 1', '0911111111', 'san_sang'),
(2, 'Shipper 2', '0922222222', 'ban'),
(3, 'Shipper 3', '0933333333', 'san_sang');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhan_vien_kho`
--

DROP TABLE IF EXISTS `nhan_vien_kho`;
CREATE TABLE IF NOT EXISTS `nhan_vien_kho` (
  `ma_nhan_vien` int NOT NULL AUTO_INCREMENT,
  `ho_ten` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `so_dien_thoai` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `chuc_vu` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'nhan_vien_kho',
  PRIMARY KEY (`ma_nhan_vien`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `nhan_vien_kho`
--

INSERT INTO `nhan_vien_kho` (`ma_nhan_vien`, `ho_ten`, `so_dien_thoai`, `chuc_vu`) VALUES
(1, 'Kho A', '0944444444', 'nhan_vien_kho'),
(2, 'Kho B', '0955555555', 'nhan_vien_kho');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phan_cong_giao_hang`
--

DROP TABLE IF EXISTS `phan_cong_giao_hang`;
CREATE TABLE IF NOT EXISTS `phan_cong_giao_hang` (
  `ma_phan_cong` int NOT NULL AUTO_INCREMENT,
  `ma_don_hang` int DEFAULT NULL,
  `ma_shipper` int DEFAULT NULL,
  `ngay_phan_cong` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ma_phan_cong`),
  KEY `ma_don_hang` (`ma_don_hang`),
  KEY `ma_shipper` (`ma_shipper`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `phan_cong_giao_hang`
--

INSERT INTO `phan_cong_giao_hang` (`ma_phan_cong`, `ma_don_hang`, `ma_shipper`, `ngay_phan_cong`) VALUES
(1, 2, 1, '2025-11-24 12:51:23'),
(2, 1, 2, '2025-11-24 12:51:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham`
--

DROP TABLE IF EXISTS `san_pham`;
CREATE TABLE IF NOT EXISTS `san_pham` (
  `ma_san_pham` int NOT NULL AUTO_INCREMENT,
  `ma_danh_muc` int DEFAULT NULL,
  `ten_san_pham` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gia` decimal(10,2) NOT NULL,
  `so_luong` int DEFAULT '0',
  `mo_ta` text COLLATE utf8mb4_unicode_ci,
  `hinh_anh` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ma_san_pham`),
  KEY `ma_danh_muc` (`ma_danh_muc`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham`
--

INSERT INTO `san_pham` (`ma_san_pham`, `ma_danh_muc`, `ten_san_pham`, `gia`, `so_luong`, `mo_ta`, `hinh_anh`, `ngay_tao`) VALUES
(1, 1, 'Sữa bột Vinamilk Optimum Gold 4 850g', 455000.00, 50, 'Dành cho trẻ 2-6 tuổi', 'optimum4.png', '2025-11-24 12:51:23'),
(2, 1, 'Sữa bột Nan Optipro 4 900g', 480000.00, 40, 'Tăng sức đề kháng cho trẻ', 'nan4.png', '2025-11-24 12:51:23'),
(3, 2, 'Sữa tươi Vinamilk 100% 1L', 35000.00, 200, 'Sữa tươi tiệt trùng nguyên chất', 'suatuoi1l.png', '2025-11-24 12:51:23'),
(4, 2, 'Sữa tươi TH True Milk 1L', 34000.00, 150, 'Sữa tươi sạch TH', 'thmilk1l.png', '2025-11-24 12:51:23'),
(5, 3, 'Sữa đặc Ông Thọ Đỏ 380g', 23000.00, 120, 'Sữa đặc truyền thống', 'ongtho.png', '2025-11-24 12:51:23'),
(6, 4, 'Sữa hạt TH True Nut Hạnh nhân 1L', 45000.00, 60, 'Sữa hạt tốt cho sức khỏe', 'nut-hanhnhan.png', '2025-11-24 12:51:23'),
(7, 5, 'Sữa chua Vinamilk Có Đường 4 hộp', 32000.00, 100, 'Sữa chua dẻo ngon', 'suachua4.png', '2025-11-24 12:51:23'),
(8, 5, 'Sữa chua không đường Vinamilk 4 hộp', 32000.00, 90, 'Ít đường, tốt cho sức khỏe', 'suachuakd.png', '2025-11-24 12:51:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thanh_toan`
--

DROP TABLE IF EXISTS `thanh_toan`;
CREATE TABLE IF NOT EXISTS `thanh_toan` (
  `ma_thanh_toan` int NOT NULL AUTO_INCREMENT,
  `ma_don_hang` int DEFAULT NULL,
  `phuong_thuc` enum('COD','Chuyen_khoan','Momo','ZaloPay') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `so_tien` decimal(10,2) DEFAULT NULL,
  `ngay_thanh_toan` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ma_thanh_toan`),
  KEY `ma_don_hang` (`ma_don_hang`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `thanh_toan`
--

INSERT INTO `thanh_toan` (`ma_thanh_toan`, `ma_don_hang`, `phuong_thuc`, `so_tien`, `ngay_thanh_toan`) VALUES
(1, 1, 'Chuyen_khoan', 515000.00, '2025-11-24 12:51:23'),
(2, 2, 'COD', 70000.00, '2025-11-24 12:51:23');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
