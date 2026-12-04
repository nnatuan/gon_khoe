-- ============================================================================
-- MIGRATION CSDL: GỌN KHỎE BY QCARE - BẢN HỢP NHẤT FITUP PILOT (03/12/2026)
-- Lưu trữ tại: chat_history/sql/2026-12-03_fitup_pilot_locations_partners.sql
-- Hướng dẫn: Chạy script này trong phpMyAdmin / Navicat trên database `gonkhoe`
-- ============================================================================

-- 1. Bảng quản lý Cơ sở & Điểm đối tác (Trung tâm Phú Mỹ Hưng, FitUp Gym, FitUp Spa...)
CREATE TABLE IF NOT EXISTS `gon_khoe_tlocations` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `clocation_type` varchar(20) NOT NULL DEFAULT 'gym' COMMENT 'center | gym | spa',
  `cslug` varchar(120) NOT NULL COMMENT 'URL slug, vd: phu-my-hung, fitup-gym, fitup-spa',
  `cname` varchar(200) NOT NULL COMMENT 'Tên hiển thị công khai hoặc tên mẫu',
  `cpublic_label` varchar(120) DEFAULT NULL COMMENT 'Nhãn hiển thị trước khi xác nhận, vd: Gọn Khỏe tại Gym',
  `ch1_title` varchar(255) NOT NULL COMMENT 'Tiêu đề H1 trang chi tiết điểm',
  `cshort_desc` text DEFAULT NULL COMMENT 'Mô tả ngắn trên thẻ danh sách / khối 3 Giới thiệu',
  `cdescription` text DEFAULT NULL COMMENT 'Mô tả chi tiết đầu trang điểm',
  `cimage` varchar(255) DEFAULT NULL COMMENT 'Đường dẫn ảnh phối cảnh / ảnh thật',
  `cimage_alt` varchar(255) DEFAULT NULL COMMENT 'Thuộc tính alt ảnh chuẩn SEO',
  `caddress` varchar(300) DEFAULT NULL COMMENT 'Địa chỉ điểm',
  `cmap_url` varchar(500) DEFAULT NULL COMMENT 'Link Google Maps chỉ đường',
  `cmap_embed` text DEFAULT NULL COMMENT 'Mã nhúng bản đồ (nếu có)',
  `cworking_hours` varchar(255) DEFAULT NULL COMMENT 'Giờ mở cửa / tiếp nhận',
  `ccontact_name` varchar(150) DEFAULT NULL COMMENT 'Đầu mối phụ trách điểm',
  `ccontact_phone` varchar(50) DEFAULT NULL COMMENT 'SĐT liên hệ / điều phối',
  `cfaq_json` text DEFAULT NULL COMMENT 'Danh sách FAQ dạng JSON [{q, a}]',
  `cservices_json` text DEFAULT NULL COMMENT 'Danh sách trải nghiệm/dịch vụ dạng JSON [{code, name, desc, enabled}]',
  `ccheck_src` varchar(60) DEFAULT NULL COMMENT 'Tham số nguồn CHECK, vd: fitup_gym, fitup_spa',
  `ccta_booking_label` varchar(120) DEFAULT NULL COMMENT 'Nhãn nút đặt lịch phụ, vd: Đặt lịch trải nghiệm',
  `cstatus` varchar(20) NOT NULL DEFAULT 'demo' COMMENT 'draft (Nháp) | demo (Minh họa) | active (Đang hoạt động)',
  `nallow_booking` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0: Chặn đặt lịch | 1: Cho phép đặt lịch',
  `norder` int(11) NOT NULL DEFAULT 0,
  `ddate01` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ddate02` datetime DEFAULT NULL,
  PRIMARY KEY (`nid`),
  UNIQUE KEY `uniq_slug` (`cslug`),
  KEY `idx_type_status` (`clocation_type`, `cstatus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed dữ liệu chuẩn ban đầu (Mặc định FitUp là 'demo' = Minh họa, tắt lịch hẹn thật)
INSERT INTO `gon_khoe_tlocations` (
  `clocation_type`, `cslug`, `cname`, `cpublic_label`, `ch1_title`, `cshort_desc`, `cdescription`,
  `cimage`, `cimage_alt`, `caddress`, `cmap_url`, `cworking_hours`, `ccontact_name`, `ccontact_phone`,
  `cfaq_json`, `cservices_json`, `ccheck_src`, `ccta_booking_label`, `cstatus`, `nallow_booking`, `norder`
) VALUES
(
  'center', 'phu-my-hung', 'Trung tâm Phú Mỹ Hưng', 'Trung tâm Gọn Khỏe',
  'Trung tâm Gọn Khỏe by Qcare – Phú Mỹ Hưng',
  'Cơ sở chính thực hiện khám bác sĩ 1:1, đo InBody đa tần số, đo chuyển hóa nghỉ, xét nghiệm theo chỉ định và theo dõi chương trình có cam kết.',
  'Cơ sở chuyên môn chính của Gọn Khỏe by Qcare tại khu Phú Mỹ Hưng, Phường Tân Hưng, TP.HCM. Tiếp nhận khám trực tiếp cùng Bác sĩ Nội tiết – Chuyển hóa và phối hợp chăm sóc từ xa.',
  'images/main.webp', 'Trung tâm Gọn Khỏe by Qcare Phú Mỹ Hưng',
  'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM',
  'https://maps.google.com/?q=Garden+Court+2+Tan+Hung+TP+HCM',
  'Thứ 2 – Thứ 6 (07:30 – 17:00) | Thứ 7 (07:30 – 12:00)',
  'Đội điều phối Trung tâm Gọn Khỏe', '035.353.8887',
  '[{"q":"Tôi có cần làm CHECK online trước khi đến Trung tâm không?","a":"Bạn có thể làm CHECK 5 phút hoặc CHECK Plus trước để tiết kiệm thời gian khai báo, hoặc đặt lịch khám bác sĩ trực tiếp tại Trung tâm."},{"q":"Buổi khám đầu tiên tại Trung tâm gồm những gì?","a":"Gồm 30–45 phút làm việc cùng Bác sĩ chuyên khoa, đo InBody đa tần số, đo chuyển hóa nghỉ và tư vấn lộ trình cá nhân hóa."}]',
  '[{"code":"doctor_check","name":"Khám Bác sĩ & Đánh giá ban đầu (CHECK)","desc":"Thăm khám 1:1 cùng Bác sĩ chuyên khoa, đo InBody đa tần số và chuyển hóa nghỉ.","enabled":1},{"code":"lose_program","name":"Chương trình Quản lý cân nặng (LOSE)","desc":"GỌN 3, GỌN 5, GỌN 10 có theo dõi y khoa và điều khoản cam kết hoàn phí rõ ràng.","enabled":1},{"code":"keep_program","name":"Chương trình Duy trì kết quả (KEEP)","desc":"Theo dõi định kỳ giúp giữ cân và duy trì thói quen sinh hoạt bền vững.","enabled":1},{"code":"remit_program","name":"Quản lý Sức khỏe chuyển hóa (REMIT)","desc":"Đánh giá và theo dõi các chỉ số chuyển hóa theo chỉ định của Bác sĩ chuyên khoa.","enabled":1}]',
  'center_pmh', 'Đặt lịch khám bác sĩ', 'active', 1, 1
),
(
  'gym', 'fitup-gym', 'FitUp Gym', 'Gọn Khỏe tại Gym',
  'Trạm Sức mạnh 3 phút tại FitUp Gym',
  'Thử Trạm Sức mạnh 3 phút và làm CHECK ngay tại nơi bạn tập.',
  'Thử lực bóp tay để có một mốc ban đầu và so lại sau một thời gian tập. Nếu muốn hiểu thêm về mục tiêu cân nặng, bạn có thể làm CHECK 5 phút miễn phí của Gọn Khỏe.',
  'images/fitup-gym-demo.jpg', 'Phối cảnh minh họa Trạm Sức mạnh 3 phút Gọn Khỏe tại FitUp Gym',
  'Điểm đối tác thí điểm (Địa chỉ chi tiết công bố khi chính thức vận hành)',
  '',
  'Lịch tiếp nhận sẽ được công bố khi điểm chính thức hoạt động',
  'Người phụ trách điểm FitUp Gym', '035.353.8887',
  '[{"q":"Trạm Sức mạnh 3 phút có bao gồm đo thành phần cơ thể (BIA) không?","a":"Không. Trạm Sức mạnh 3 phút tập trung vào đo lực bóp tay để tạo mốc theo dõi sức mạnh. Đo thành phần cơ thể BIA được đặt lịch riêng nếu điểm đã mở dịch vụ này."},{"q":"Tôi có thể khám bác sĩ ngay tại FitUp Gym không?","a":"Không. FitUp Gym là điểm đối tác trải nghiệm và sàng lọc CHECK ban đầu. Mọi nhu cầu thăm khám bác sĩ, xét nghiệm hoặc điều trị y khoa được thực hiện tại Trung tâm Gọn Khỏe Phú Mỹ Hưng."}]',
  '[{"code":"grip_3min","name":"Trạm Sức mạnh 3 phút (Đo lực bóp tay)","desc":"Đo nhanh lực bóp tay để lấy mốc sức mạnh ban đầu và so sánh tiến độ sau thời gian tập luyện (không bao gồm đo BIA).","enabled":1},{"code":"check_5min","name":"CHECK cân nặng 5 phút miễn phí","desc":"Sàng lọc nhanh chỉ số cơ bản trên điện thoại, xem kết quả ngay không cần để lại số điện thoại.","enabled":1},{"code":"bia_scan","name":"Đo thành phần cơ thể (BIA theo lịch)","desc":"Đặt lịch riêng khi dịch vụ được xác nhận mở tại điểm.","enabled":0},{"code":"massage_ai","name":"Massage AI thư giãn theo lịch","desc":"Lựa chọn thư giãn theo lịch — chỉ hiển thị sau khi hoàn tất nghiệm thu thiết bị.","enabled":0}]',
  'fitup_gym', 'Đặt lịch trải nghiệm', 'demo', 0, 2
),
(
  'spa', 'fitup-spa', 'FitUp Spa', 'Gọn Khỏe tại Spa',
  'CHECK cân nặng 5 phút tại FitUp Spa',
  'Làm CHECK 5 phút ngay trên điện thoại trong lúc chờ.',
  'Dành 5 phút trong lúc chờ để hiểu các chỉ số cơ bản liên quan đến cân nặng. Xem kết quả ngay, không cần để lại số điện thoại. Nếu muốn được hỗ trợ thêm, bạn có thể chọn để Gọn Khỏe liên hệ.',
  'images/fitup-spa-demo.jpg', 'Phối cảnh minh họa khu vực trải nghiệm CHECK 5 phút Gọn Khỏe tại FitUp Spa',
  'Điểm đối tác thí điểm (Địa chỉ chi tiết công bố khi chính thức vận hành)',
  '',
  'Lịch tiếp nhận sẽ được công bố khi điểm chính thức hoạt động',
  'Người phụ trách điểm FitUp Spa', '035.353.8887',
  '[{"q":"Làm CHECK 5 phút bản ngắn có cần để lại số điện thoại không?","a":"Không. Bạn có thể làm CHECK 5 phút và xem ngay kết quả cơ bản trên điện thoại mà không cần nhập số điện thoại."},{"q":"Nếu muốn trao đổi chuyên môn với bác sĩ thì làm thế nào?","a":"Sau khi xem kết quả CHECK, bạn có thể chủ động chọn mục Trao đổi với Gọn Khỏe hoặc đặt lịch trực tiếp tại Trung tâm Gọn Khỏe Phú Mỹ Hưng."}]',
  '[{"code":"check_5min","name":"CHECK cân nặng 5 phút online","desc":"Thực hiện ngay trên điện thoại trong lúc chờ tại Spa, xem kết quả ngay không cần để lại số điện thoại.","enabled":1},{"code":"bia_scan","name":"Đo thành phần cơ thể (BIA theo lịch)","desc":"Đo phân tích cơ - mỡ theo lịch hẹn khi dịch vụ được xác nhận mở tại điểm.","enabled":0},{"code":"ipros_body","name":"Chăm sóc vóc dáng chuyên biệt","desc":"Dịch vụ chăm sóc vóc dáng riêng (không phải điều trị béo phì) — mặc định ẩn cho đến khi được duyệt.","enabled":0}]',
  'fitup_spa', 'Đặt lịch đo tại FitUp Spa', 'demo', 0, 3
)
ON DUPLICATE KEY UPDATE `ddate02` = CURRENT_TIMESTAMP;

-- 2. Bảng tiếp nhận Yêu cầu Hợp tác B2B (Đích nhận riêng: Đội phát triển đối tác - KHÔNG chứa dữ liệu sức khỏe)
CREATE TABLE IF NOT EXISTS `gon_khoe_tpartner_leads` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cpartner_type` varchar(50) NOT NULL COMMENT 'gym | spa | clinic | other',
  `cbrand_name` varchar(200) NOT NULL COMMENT 'Tên Gym / Spa / Doanh nghiệp',
  `ccontact_name` varchar(150) NOT NULL COMMENT 'Họ tên người phụ trách',
  `carea` varchar(200) NOT NULL COMMENT 'Khu vực / Quận / Thành phố',
  `cphone` varchar(30) NOT NULL COMMENT 'SĐT / Zalo liên hệ',
  `cemail` varchar(150) DEFAULT NULL COMMENT 'Email liên hệ',
  `cnote` text DEFAULT NULL COMMENT 'Ghi chú / Nhu cầu hợp tác',
  `csource` varchar(100) DEFAULT 'hop_tac_page' COMMENT 'Nguồn CTA B2B',
  `nstatus` tinyint(2) NOT NULL DEFAULT 0 COMMENT '0: Mới | 1: Đã liên hệ | 2: Đang khảo sát | 3: Đã ký hợp tác | 4: Hủy',
  `ddate01` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ddate02` datetime DEFAULT NULL,
  `cip` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`nid`),
  KEY `idx_status` (`nstatus`),
  KEY `idx_phone` (`cphone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng Lịch trải nghiệm tại Điểm đối tác (Đích nhận riêng: Người phụ trách điểm - CHỈ lưu thông tin hành chính)
CREATE TABLE IF NOT EXISTS `gon_khoe_tlocation_bookings` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `clocation_slug` varchar(120) NOT NULL COMMENT 'Slug điểm đối tác, vd: fitup-gym, fitup-spa',
  `cservice_code` varchar(80) NOT NULL COMMENT 'Mã dịch vụ trải nghiệm',
  `cfullname` varchar(150) NOT NULL,
  `cphone` varchar(30) NOT NULL,
  `cpreferred_date` varchar(30) DEFAULT NULL,
  `cpreferred_slot` varchar(50) DEFAULT NULL,
  `cnote` varchar(500) DEFAULT NULL,
  `nstatus` tinyint(2) NOT NULL DEFAULT 0 COMMENT '0: Mới | 1: Đã xác nhận | 2: Đã đến | 3: Hủy',
  `ddate01` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ddate02` datetime DEFAULT NULL,
  `cip` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`nid`),
  KEY `idx_loc_status` (`clocation_slug`, `nstatus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
