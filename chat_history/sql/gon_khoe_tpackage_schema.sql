/*
 ====================================================================
 Gọn Khỏe by Qcare - Chuyển đổi bảng Gói giảm cân & Dịch vụ khám
 gon_khoe_tcat_package (Danh mục gói) & gon_khoe_tpackage (Gói dịch vụ)
 ====================================================================
*/

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- --------------------------------------------------------
-- 1. Table structure for gon_khoe_tcat_package
-- --------------------------------------------------------
DROP TABLE IF EXISTS `gon_khoe_tcat_package`;
CREATE TABLE `gon_khoe_tcat_package` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `nid_material_products` int(11) DEFAULT NULL,
  `ccode` varchar(50) DEFAULT NULL,
  `ccat_products` varchar(250) DEFAULT NULL,
  `eng_ccat_products` varchar(250) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `cindex` int(11) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `cproduct_fb` varchar(250) DEFAULT NULL,
  `nspecial` char(1) DEFAULT NULL,
  `cbanner1` varchar(200) DEFAULT NULL,
  `cbanner2` varchar(200) DEFAULT NULL,
  `cbanner3` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

INSERT INTO `gon_khoe_tcat_package` (`nid`, `nid_material_products`, `ccode`, `ccat_products`, `eng_ccat_products`, `ctag`, `cimage`, `cnote`, `nstatus`, `cindex`, `niduser01`, `niduser02`, `ddate01`, `ddate02`, `cproduct_fb`, `nspecial`, `cbanner1`, `cbanner2`, `cbanner3`) VALUES
(1, NULL, 'goi-giam-can-cam-ket', 'Gói Giảm Cân Cam Kết Gọn Khoẻ', 'Commitment Weight Loss Packages', 'Gói giảm cân cam kết', NULL, 'Chương trình giảm cân & sức khỏe chuyển hóa chuẩn y khoa', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------
-- 2. Table structure for gon_khoe_tpackage
-- --------------------------------------------------------
DROP TABLE IF EXISTS `gon_khoe_tpackage`;
CREATE TABLE `gon_khoe_tpackage` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `nid_material_products` int(11) DEFAULT NULL,
  `nid_cat_products` int(11) DEFAULT NULL,
  `nid_brand_products` int(11) DEFAULT NULL,
  `ctype` int(11) DEFAULT NULL,
  `ccode` varchar(150) DEFAULT NULL,
  `cproducts` varchar(250) DEFAULT NULL,
  `cloai_tin` char(1) DEFAULT NULL,
  `ctag` varchar(500) DEFAULT NULL,
  `nview` int(11) DEFAULT NULL,
  `fprice` float(12,0) DEFAULT NULL,
  `fprice_sale` float(12,0) DEFAULT NULL,
  `cdescription` text DEFAULT NULL,
  `fb_cdescription` varchar(500) DEFAULT NULL,
  `cgioi_thieu` text DEFAULT NULL,
  `cdia_diem` varchar(200) DEFAULT NULL,
  `nid_loai_tin` int(11) DEFAULT NULL,
  `nid_loai_bds` int(11) DEFAULT NULL,
  `nid_province` int(11) DEFAULT 0,
  `nid_district` int(11) DEFAULT 0,
  `nid_huong` int(11) DEFAULT NULL,
  `cdien_tich` varchar(10) DEFAULT NULL,
  `eng_cdetail` text DEFAULT NULL,
  `cdetail` text DEFAULT NULL,
  `cimage` varchar(100) DEFAULT NULL,
  `cproduct_fb` varchar(150) DEFAULT NULL,
  `cimage_resize` varchar(100) DEFAULT NULL,
  `nspecial_products` int(11) DEFAULT NULL,
  `cnote` text DEFAULT NULL,
  `eng_cnote` text DEFAULT NULL,
  `nstatus` int(11) DEFAULT NULL,
  `ncheck` int(11) DEFAULT NULL,
  `nhome` int(11) NOT NULL,
  `cindex` varchar(4) DEFAULT NULL,
  `niduser01` int(11) DEFAULT NULL,
  `niduser02` int(11) DEFAULT NULL,
  `ddate01` date DEFAULT NULL,
  `ddate02` date DEFAULT NULL,
  `ctime_update` varchar(20) DEFAULT NULL,
  `cphong_an` char(1) DEFAULT '0',
  `cnha_bep` char(1) DEFAULT '0',
  `csan_thuong` char(1) DEFAULT '0',
  `ccho_de_xe` char(1) DEFAULT '0',
  `cchinh_chu` char(1) DEFAULT '0',
  `cchieu_ngang` varchar(10) DEFAULT '0',
  `cchieu_dai` varchar(10) DEFAULT NULL,
  `cso_lau` varchar(10) DEFAULT NULL,
  `cso_phong_ngu` varchar(10) DEFAULT NULL,
  `cphap_ly` varchar(100) DEFAULT NULL,
  `cduong_truoc_nha` varchar(10) DEFAULT NULL,
  `nspecial` char(1) DEFAULT NULL,
  `ccode_product` varchar(50) DEFAULT NULL,
  `ckeyword` varchar(500) DEFAULT NULL,
  `nphobien` int(11) DEFAULT 0 COMMENT '1: Gói phổ biến nổi bật, 0: Thường',
  PRIMARY KEY (`nid`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ROW_FORMAT=DYNAMIC;

INSERT INTO `gon_khoe_tpackage` (`nid`, `nid_material_products`, `nid_cat_products`, `nid_brand_products`, `ctype`, `ccode`, `cproducts`, `cloai_tin`, `ctag`, `nview`, `fprice`, `fprice_sale`, `cdescription`, `fb_cdescription`, `cgioi_thieu`, `cdia_diem`, `nid_loai_tin`, `nid_loai_bds`, `nid_province`, `nid_district`, `nid_huong`, `cdien_tich`, `eng_cdetail`, `cdetail`, `cimage`, `cproduct_fb`, `cimage_resize`, `nspecial_products`, `cnote`, `eng_cnote`, `nstatus`, `ncheck`, `nhome`, `cindex`, `niduser01`, `niduser02`, `ddate01`, `ddate02`, `ctime_update`, `cphong_an`, `cnha_bep`, `csan_thuong`, `ccho_de_xe`, `cchinh_chu`, `cchieu_ngang`, `cchieu_dai`, `cso_lau`, `cso_phong_ngu`, `cphap_ly`, `cduong_truoc_nha`, `nspecial`, `ccode_product`, `ckeyword`, `nphobien`) VALUES
(1, NULL, 1, NULL, NULL, 'check-bac-si', 'Khám CHECK Bác sĩ 1:1', NULL, 'Cửa vào dịch vụ', NULL, 500000, 500000, 'Khấu trừ 100% khi ký gói trong 14 ngày.', NULL, '30-60 phút', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i class=\"fa fa-user-md\" aria-hidden=\"true\"></i> <strong>Khám 1:1:</strong> Bác sĩ chuyên khoa trực tiếp thăm khám</p>\n<p><i class=\"fa fa-calculator\" aria-hidden=\"true\"></i> Đo InBody &amp; tư vấn định lượng dinh dưỡng</p>\n<p><i class=\"fa fa-flask\" aria-hidden=\"true\"></i> Xét nghiệm theo chỉ định chuyên môn</p>\n<p><i class=\"fa fa-credit-card\" aria-hidden=\"true\"></i> Khấu trừ toàn bộ (500.000đ) khi ký gói trong 14 ngày</p>', NULL, NULL, NULL, NULL, 'Khấu trừ 100% vào gói', NULL, 1, NULL, 1, '1', NULL, NULL, NULL, NULL, NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(2, NULL, 1, NULL, NULL, 'gon-3', 'GỌN 3', NULL, 'Lộ trình ngắn', NULL, 12300000, 12300000, 'Quy đổi ~4,10 triệu/kg • Đóng 2 đợt', NULL, '8 tuần', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i aria-hidden=\"true\" class=\"fa fa-bullseye\"></i> <strong>Mục tiêu:</strong> Giảm 3 kg được bác sĩ xác nhận</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-user-md\"></i> <strong>3 buổi bác sĩ</strong> + 3 buổi dinh dưỡng + 3 lần đo</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-check\"></i> <strong>8 lần theo dõi &amp; rà soát nhật ký</strong></p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-syringe\"></i> <i class=\"fa fa-syringe text-amber-600\"></i> <strong>Thuốc (Tùy chọn y khoa):</strong> Tối đa 8 liều tiêm khi BS chỉ định (Không bắt buộc)</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-flask\"></i> Hạn mức xét nghiệm theo chỉ định: 500.000đ</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-file-text\"></i> Báo cáo tiến độ tuần 4 &amp; tuần 8</p>\r\n\r\n<p class=\"highlight\"><i aria-hidden=\"true\" class=\"fa fa-shield\"></i> <strong>Đồng hành thêm tối đa 2 tuần miễn phí nếu chưa đạt</strong></p>\r\n<script data-ts=\"1791860072872\" src=\"https://cdn.n1ed.com/widgets.js?apiKey=FLMNFLMN\"></script>', NULL, NULL, NULL, NULL, 'Cam kết giảm 3kg', NULL, 1, NULL, 1, '2', NULL, 1, NULL, '2026-10-13', NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(3, NULL, 1, NULL, NULL, 'gon-5', 'GỌN 5', NULL, 'Lộ trình chuẩn', NULL, 19500000, 17500000, 'Quy đổi ~3,90 triệu/kg • Đóng 3 đợt linh hoạt', NULL, '12 tuần', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i aria-hidden=\"true\" class=\"fa fa-bullseye\"></i> <strong>Mục tiêu:</strong> Giảm 5 kg được bác sĩ xác nhận</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-user-md\"></i> <strong>4 buổi bác sĩ</strong> + 4 dinh dưỡng + 4 lần đo InBody</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-check\"></i> <strong>12 lần theo dõi &amp; rà soát nhật ký</strong></p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-syringe\"></i> <i class=\"fa fa-syringe text-amber-600\"></i> <strong>Thuốc (Tùy chọn y khoa):</strong> Tối đa 12 liều tiêm khi BS chỉ định (Không bắt buộc)</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-flask\"></i> Hạn mức xét nghiệm chuyển hóa: 1.000.000đ</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-file-text\"></i> Báo cáo đánh giá tuần 4, 8 &amp; 12</p>\r\n\r\n<p class=\"highlight\"><i aria-hidden=\"true\" class=\"fa fa-shield\"></i> <strong>Đồng hành thêm tối đa 4 tuần miễn phí nếu chưa đạt</strong></p>\r\n<script data-ts=\"1791860083498\" src=\"https://cdn.n1ed.com/widgets.js?apiKey=FLMNFLMN\"></script>', NULL, NULL, NULL, NULL, 'Gói phổ biến nhất', NULL, 1, NULL, 1, '3', NULL, 1, NULL, '2026-10-13', NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1),
(4, NULL, 1, NULL, NULL, 'gon-10', 'GỌN 10', NULL, 'Lộ trình chuyên sâu', NULL, 34900000, 34900000, 'Quy đổi ~3,49 triệu/kg • Đóng 3 đợt (~11,63 triệu / đợt)', NULL, '24 tuần', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i aria-hidden=\"true\" class=\"fa fa-bullseye\"></i> <strong>Mục tiêu:</strong> Giảm 10 kg được bác sĩ xác nhận</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-user-md\"></i> <strong>7 buổi bác sĩ</strong> + 7 dinh dưỡng + 7 lần đo</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-check\"></i> <strong>24 lần theo dõi &amp; rà soát nhật ký</strong></p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-syringe\"></i> <i class=\"fa fa-syringe text-amber-600\"></i> <strong>Thuốc (Tùy chọn y khoa):</strong> Tối đa 24 liều tiêm khi BS chỉ định (Không bắt buộc)</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-flask\"></i> Hạn mức xét nghiệm chuyển hóa: 1.500.000đ</p>\r\n\r\n<p><i aria-hidden=\"true\" class=\"fa fa-file-text\"></i> Báo cáo mỗi 4 tuần; Đánh giá lại tuần 12</p>\r\n\r\n<p class=\"highlight\"><i aria-hidden=\"true\" class=\"fa fa-shield\"></i> <strong>Đồng hành thêm tối đa 6 tuần miễn phí nếu chưa đạt</strong></p>\r\n<script data-ts=\"1793170411062\" src=\"https://cdn.n1ed.com/widgets.js?apiKey=FLMNFLMN\"></script>', NULL, NULL, NULL, NULL, 'Lộ trình chuyên sâu', NULL, 1, NULL, 1, '4', NULL, 1, NULL, '2026-10-28', NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(5, NULL, 1, NULL, NULL, 'medical', 'MEDICAL', NULL, 'Lộ trình riêng', NULL, 18900000, 18900000, 'Dành cho người có bệnh lý nền phức tạp (tiểu đường, tim mạch, kháng insulin...). Phác đồ y khoa 1:1 theo đánh giá chuyên môn.', NULL, '12 tuần', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i class=\"fa fa-user-md\" aria-hidden=\"true\"></i> <strong>Phác đồ 1:1:</strong> Được thiết kế riêng theo hồ sơ bệnh lý nền</p>\n<p><i class=\"fa fa-heartbeat\" aria-hidden=\"true\"></i> <strong>Đa chuyên khoa:</strong> Bác sĩ nội tiết, tim mạch, dinh dưỡng</p>\n<p class=\"highlight\"><i class=\"fa fa-shield\" aria-hidden=\"true\"></i> <strong>Kiểm soát an toàn y khoa:</strong> Không ép cân cấp tốc, tập trung ổn định chỉ số sinh hóa</p>', NULL, NULL, NULL, NULL, 'Phí tham khảo: 18.900.000 đ', NULL, 1, NULL, 0, '5', NULL, NULL, NULL, NULL, NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
(6, NULL, 1, NULL, NULL, 'keep', 'GỌN KHOẺ KEEP – Giữ kết quả giảm cân & sức khỏe chuyển hóa', NULL, 'Duy trì vóc dáng', NULL, 2970000, 2970000, 'Theo dõi cân nặng, vòng eo, thói quen và đánh giá lại khi cần sau khi hoàn thành gói kg. Không bắt buộc mua kèm hoặc trừ tự động.', NULL, '3 tháng/quý', NULL, NULL, NULL, 0, 0, NULL, NULL, NULL, '<p><i class=\"fa fa-refresh\" aria-hidden=\"true\"></i> <strong>Duy trì bền vững:</strong> Giữ vững cân nặng mục tiêu sau khi hoàn thành gói kg</p>\n<p><i class=\"fa fa-cutlery\" aria-hidden=\"true\"></i> <strong>Tư vấn dinh dưỡng định kỳ:</strong> Cập nhật thực đơn phù hợp lối sống dài hạn</p>\n<p class=\"highlight\"><i class=\"fa fa-calendar-check\" aria-hidden=\"true\"></i> <strong>Đo InBody kiểm tra mỗi tháng:</strong> Phát hiện sớm dao động cân nặng để điều chỉnh kịp thời</p>', NULL, NULL, NULL, NULL, 'Cơ bản: 2.970.000 đ/quý • Plus: 4.470.000 đ/quý', NULL, 1, NULL, 0, '6', NULL, NULL, NULL, NULL, NULL, '0', '0', '0', '0', '0', '0', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------
-- 3. Views không tiền tố (nếu hệ thống query trực tiếp tên bảng)
-- --------------------------------------------------------
CREATE OR REPLACE VIEW `tcat_package` AS SELECT * FROM `gon_khoe_tcat_package`;
CREATE OR REPLACE VIEW `tpackage` AS SELECT * FROM `gon_khoe_tpackage`;

