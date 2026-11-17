-- =========================================================================
-- SCRIPT CẬP NHẬT CƠ SỞ DỮ LIỆU GỌN KHỎE CHECK PLUS (v1.1)
-- Tương thích MariaDB 10.5+ (hỗ trợ IF NOT EXISTS không báo lỗi trùng cột)
-- =========================================================================

SET NAMES utf8mb4;

-- 1. Mở rộng bảng `gon_khoe_tfast_track` để lưu trữ đầy đủ hồ sơ CHECK Plus 6 phần & 3 lớp JSON
ALTER TABLE `gon_khoe_tfast_track`
  MODIFY COLUMN `nheight` float(5,1) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `cintake_id` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `nid`,
  ADD COLUMN IF NOT EXISTS `fwaist` float(5,1) DEFAULT NULL AFTER `fbmi`,
  ADD COLUMN IF NOT EXISTS `ctarget_kg` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `fwaist`,
  ADD COLUMN IF NOT EXISTS `cred_flags` text COLLATE utf8_unicode_ci DEFAULT NULL AFTER `cconditions_other`,
  ADD COLUMN IF NOT EXISTS `cpast_treatment` text COLLATE utf8_unicode_ci DEFAULT NULL AFTER `callergies`,
  ADD COLUMN IF NOT EXISTS `cfamily_history` text COLLATE utf8_unicode_ci DEFAULT NULL AFTER `cpast_treatment`,
  ADD COLUMN IF NOT EXISTS `clifestyle_json` text COLLATE utf8_unicode_ci DEFAULT NULL AFTER `cfamily_history`,
  ADD COLUMN IF NOT EXISTS `clab_results` text COLLATE utf8_unicode_ci DEFAULT NULL AFTER `clifestyle_json`,
  ADD COLUMN IF NOT EXISTS `dlab_date` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `clab_results`,
  ADD COLUMN IF NOT EXISTS `ctriage_color` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `cnote`,
  ADD COLUMN IF NOT EXISTS `ctriage_reasons` text COLLATE utf8_unicode_ci DEFAULT NULL AFTER `ctriage_color`,
  ADD COLUMN IF NOT EXISTS `crecommended_pkgs` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `ctriage_reasons`,
  ADD COLUMN IF NOT EXISTS `cform_version` varchar(30) COLLATE utf8_unicode_ci DEFAULT 'check_plus_v1.1' AFTER `crecommended_pkgs`,
  ADD COLUMN IF NOT EXISTS `cruleset_version` varchar(30) COLLATE utf8_unicode_ci DEFAULT 'ruleset_v1.0_20261031' AFTER `cform_version`,
  ADD COLUMN IF NOT EXISTS `cconsent_version` varchar(30) COLLATE utf8_unicode_ci DEFAULT 'consent_v1.0_20261031' AFTER `cruleset_version`,
  ADD COLUMN IF NOT EXISTS `nconsent` tinyint(1) DEFAULT 1 AFTER `cconsent_version`,
  ADD COLUMN IF NOT EXISTS `cpatient_entered_json` longtext COLLATE utf8_unicode_ci DEFAULT NULL AFTER `nconsent`,
  ADD COLUMN IF NOT EXISTS `ccalculated_json` text COLLATE utf8_unicode_ci DEFAULT NULL AFTER `cpatient_entered_json`,
  ADD COLUMN IF NOT EXISTS `cclinician_verified_json` text COLLATE utf8_unicode_ci DEFAULT NULL AFTER `ccalculated_json`,
  ADD COLUMN IF NOT EXISTS `cutm_source` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `cclinician_verified_json`,
  ADD COLUMN IF NOT EXISTS `crequest_hash` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `cutm_source`,
  ADD INDEX IF NOT EXISTS `idx_intake_id` (`cintake_id`),
  ADD INDEX IF NOT EXISTS `idx_request_hash` (`crequest_hash`);

-- 2. Tạo bảng `gon_khoe_tcheck_events` để ghi nhận sự kiện phễu ẩn danh (không chứa PII)
CREATE TABLE IF NOT EXISTS `gon_khoe_tcheck_events` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cintake_id` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cevent_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cstep` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ctriage_color` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cutm_source` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cmeta_json` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ddate01` datetime DEFAULT current_timestamp(),
  `cip_hash` varchar(64) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`nid`),
  KEY `idx_intake` (`cintake_id`),
  KEY `idx_event` (`cevent_name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- 3. Tạo bảng riêng `gon_khoe_tcheck_rulesets` quản lý phiên bản Ruleset phân loại 4 màu & gợi ý gói
CREATE TABLE IF NOT EXISTS `gon_khoe_tcheck_rulesets` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cruleset_version` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `cform_version` varchar(50) COLLATE utf8_unicode_ci DEFAULT 'check_plus_v1.1',
  `cconsent_version` varchar(50) COLLATE utf8_unicode_ci DEFAULT 'consent_v1.0_20261031',
  `ctitle` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cconfig_json` longtext COLLATE utf8_unicode_ci DEFAULT NULL,
  `nis_active` tinyint(1) DEFAULT 1,
  `ddate01` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uk_ruleset_version` (`cruleset_version`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- 4. Nạp cấu hình mặc định cho bảng `gon_khoe_tcheck_rulesets`
REPLACE INTO `gon_khoe_tcheck_rulesets` (`nid`, `cruleset_version`, `cform_version`, `cconsent_version`, `ctitle`, `cconfig_json`, `nis_active`, `ddate01`) VALUES
(1, 'ruleset_v1.0_20261031', 'check_plus_v1.1', 'consent_v1.0_20261031', 'Cấu hình quy tắc phân loại 4 màu & gợi ý gói CHECK Plus v1.0', '{"ruleset_version":"ruleset_v1.0_20261031","form_version":"check_plus_v1.1","consent_version":"consent_v1.0_20261031","bmi_thresholds":{"underweight":18.5,"overweight":23.0,"obese_1":25.0,"obese_2":30.0},"waist_thresholds":{"female":80.0,"male":90.0},"packages":{"gon-3-5":{"code":"gon-3-5","title":"GỌN 3 / GỌN 5 – chương trình để tìm hiểu","msg":"Chương trình có thể phù hợp để tìm hiểu"},"gon-10":{"code":"gon-10","title":"GỌN 10 – chương trình để tìm hiểu","msg":"Bác sĩ sẽ xác nhận mục tiêu và liệu trình"},"remit":{"code":"remit","title":"REMIT – đánh giá chuyển hóa","msg":"Cần xét nghiệm và đánh giá chuyên môn"},"medical":{"code":"medical","title":"GỌN KHỎE MEDICAL – đánh giá phù hợp","msg":"Ưu tiên tư vấn bác sĩ trước khi chọn gói"},"keep":{"code":"keep","title":"GỌN KHỎE KEEP – duy trì kết quả","msg":"Chương trình duy trì kết quả để tìm hiểu"}}}', 1, '2026-11-02 10:00:00');

-- 5. Đồng bộ địa chỉ phòng khám trong bảng `gon_khoe_tconfig`
UPDATE `gon_khoe_tconfig`
SET `cvalue` = 'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM'
WHERE `nid` = 20;
