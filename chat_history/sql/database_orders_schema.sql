/*
 ====================================================================
 Gọn Khỏe by Qcare - Database Schema for Orders & Products
 Tables:
   - gon_khoe_tcat_product   (Nhóm DV/SP)
   - gon_khoe_tproducts      (Sản phẩm, Dịch vụ, Thẻ liệu trình)
   - gon_khoe_torder         (Đơn hàng, Doanh thu, Thanh toán, Khách hàng)
   - gon_khoe_torder_detail  (Chi tiết dịch vụ/sản phẩm của từng đơn hàng)
 Views:
   - tcat_product, tproducts, torder, torder_detail
 ====================================================================
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- 1. Table structure for gon_khoe_tcat_product
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tcat_product`;
CREATE TABLE `gon_khoe_tcat_product` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `ccat_products` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Tên nhóm DV/SP (vd: YONG HEE, Thẻ liệu trình, Triệt lông, Chăm sóc da...)',
  `ccode` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Mã nhóm DV/SP (nếu có)',
  `nstatus` int(11) NOT NULL DEFAULT 1 COMMENT '1: Hoạt động, 0: Tạm ngưng',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo',
  `cnote` text COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Ghi chú',
  PRIMARY KEY (`nid`),
  KEY `idx_cat_name` (`ccat_products`),
  KEY `idx_cat_code` (`ccode`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Danh mục Nhóm Dịch Vụ / Sản Phẩm Gọn Khỏe';

-- ----------------------------
-- 2. Table structure for gon_khoe_tproducts
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_tproducts`;
CREATE TABLE `gon_khoe_tproducts` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Mã DV/SP (vd: DV-00723, THE-LT-31145...)',
  `ccode2` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Mã DV/SP 2',
  `cproducts` varchar(255) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Tên sản phẩm / dịch vụ',
  `nid_cat_products` int(11) DEFAULT 0 COMMENT 'ID nhóm DV/SP (gon_khoe_tcat_product.nid)',
  `ccat_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Tên nhóm DV/SP',
  `fprice` decimal(15,2) DEFAULT 0.00 COMMENT 'Đơn giá niêm yết DV/SP',
  `nso_buoi_lt` int(11) DEFAULT 0 COMMENT 'Số buổi liệu trình (nếu là thẻ liệu trình)',
  `nstatus` int(11) NOT NULL DEFAULT 1 COMMENT '1: Hoạt động, 0: Tạm ngưng',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo',
  PRIMARY KEY (`nid`),
  KEY `idx_product_code` (`ccode`),
  KEY `idx_product_cat` (`nid_cat_products`),
  KEY `idx_product_name` (`cproducts`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Danh mục Dịch Vụ và Sản Phẩm Gọn Khỏe';

-- ----------------------------
-- 3. Table structure for gon_khoe_torder
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_torder`;
CREATE TABLE `gon_khoe_torder` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `ccode` varchar(50) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Mã đơn hàng (vd: ĐH-94079)',
  `dorder_date` datetime DEFAULT NULL COMMENT 'Ngày giờ lập đơn hàng',
  `cmember_code` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Mã khách hàng gốc (vd: KH-39261)',
  `cmember_code2` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Mã khách hàng 2',
  `cfullname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Họ tên khách hàng tại thời điểm mua',
  `cphone` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Số điện thoại khách hàng tại thời điểm mua',
  `cemail` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Email khách hàng tại thời điểm mua',
  `caddress` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Địa chỉ khách hàng tại thời điểm mua',
  `csource` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Nguồn khách hàng',
  `cgroup` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Nhóm khách hàng',
  `cbranch` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Tên chi nhánh thực hiện',
  `ftotal_price` decimal(15,2) DEFAULT 0.00 COMMENT 'Tổng giá trị đơn hàng / thẻ liệu trình trước chiết khấu',
  `fdiscount` decimal(15,2) DEFAULT 0.00 COMMENT 'Chiết khấu đơn hàng',
  `fvat` decimal(15,2) DEFAULT 0.00 COMMENT 'Thuế VAT',
  `ftotal_amount` decimal(15,2) DEFAULT 0.00 COMMENT 'Thành tiền thực tế đơn hàng',
  `fpay_atm` decimal(15,2) DEFAULT 0.00 COMMENT 'Cà thẻ ATM',
  `fpay_transfer` decimal(15,2) DEFAULT 0.00 COMMENT 'Chuyển khoản',
  `fpay_momo` decimal(15,2) DEFAULT 0.00 COMMENT 'MOMO',
  `fpay_mpos` decimal(15,2) DEFAULT 0.00 COMMENT 'MPOS (ATM, Visa, Master,...)',
  `fpay_payon` decimal(15,2) DEFAULT 0.00 COMMENT 'PAYON (QR Code)',
  `fpay_payoo` decimal(15,2) DEFAULT 0.00 COMMENT 'PAYOO',
  `fpay_payoo_qr` decimal(15,2) DEFAULT 0.00 COMMENT 'PAYOO (QR Code)',
  `fpay_cash` decimal(15,2) DEFAULT 0.00 COMMENT 'Tiền mặt',
  `fpay_home_credit` decimal(15,2) DEFAULT 0.00 COMMENT 'Trả góp Home Credit',
  `fpay_other` decimal(15,2) DEFAULT 0.00 COMMENT 'Phương thức thanh toán khác',
  `fpay_point_tt` decimal(15,2) DEFAULT 0.00 COMMENT 'Tài khoản TT',
  `fpay_point_reward` decimal(15,2) DEFAULT 0.00 COMMENT 'Tài khoản thưởng',
  `cnote` text COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Ghi chú đơn hàng',
  `nstatus` int(11) NOT NULL DEFAULT 1 COMMENT '1: Hoàn tất, 0: Tạm hoãn',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày ghi nhận hệ thống',
  PRIMARY KEY (`nid`),
  UNIQUE KEY `idx_order_code` (`ccode`),
  KEY `idx_order_member_code` (`cmember_code`),
  KEY `idx_order_phone` (`cphone`),
  KEY `idx_order_date` (`dorder_date`),
  KEY `idx_order_branch` (`cbranch`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Bảng Đơn Hàng & Doanh Thu Chi Nhánh Gọn Khỏe';

-- ----------------------------
-- 4. Table structure for gon_khoe_torder_detail
-- ----------------------------
DROP TABLE IF EXISTS `gon_khoe_torder_detail`;
CREATE TABLE `gon_khoe_torder_detail` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `nid_order` int(11) NOT NULL COMMENT 'ID đơn hàng (gon_khoe_torder.nid)',
  `corder_code` varchar(50) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Mã đơn hàng (vd: ĐH-94079)',
  `nid_product` int(11) DEFAULT 0 COMMENT 'ID sản phẩm/dịch vụ (gon_khoe_tproducts.nid)',
  `cproduct_code` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Mã DV/SP',
  `cproduct_code2` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Mã DV/SP 2',
  `cproduct_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Tên sản phẩm / dịch vụ',
  `ccat_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Tên nhóm DV/SP',
  `nquantity` int(11) DEFAULT 1 COMMENT 'Số lượng',
  `nso_buoi_lt` int(11) DEFAULT 0 COMMENT 'Số buổi liệu trình',
  `fprice` decimal(15,2) DEFAULT 0.00 COMMENT 'Đơn giá DV/SP',
  `fdiscount` decimal(15,2) DEFAULT 0.00 COMMENT 'Chiết khấu DV/SP',
  `fsubtotal` decimal(15,2) DEFAULT 0.00 COMMENT 'Thành tiền DV/SP',
  `ccommission` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Hoa hồng nhân viên kỹ thuật thực hiện',
  `cnote` text COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Ghi chú chi tiết / Thẻ liệu trình sử dụng',
  `dorder_date` datetime DEFAULT NULL COMMENT 'Ngày giờ thực hiện',
  `cbranch` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Tên chi nhánh',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo',
  PRIMARY KEY (`nid`),
  KEY `idx_detail_order` (`nid_order`),
  KEY `idx_detail_order_code` (`corder_code`),
  KEY `idx_detail_product` (`nid_product`),
  KEY `idx_detail_product_code` (`cproduct_code`),
  KEY `idx_detail_branch` (`cbranch`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Bảng Chi Tiết Sản Phẩm & Dịch Vụ Theo Đơn Hàng Gọn Khỏe';

-- ----------------------------
-- 5. Views alias without prefix (để tương thích truy vấn torder, tproducts...)
-- ----------------------------
CREATE OR REPLACE VIEW `tcat_product` AS SELECT * FROM `gon_khoe_tcat_product`;
CREATE OR REPLACE VIEW `tproducts` AS SELECT * FROM `gon_khoe_tproducts`;
CREATE OR REPLACE VIEW `torder` AS SELECT * FROM `gon_khoe_torder`;
CREATE OR REPLACE VIEW `torder_detail` AS SELECT * FROM `gon_khoe_torder_detail`;

SET FOREIGN_KEY_CHECKS = 1;

