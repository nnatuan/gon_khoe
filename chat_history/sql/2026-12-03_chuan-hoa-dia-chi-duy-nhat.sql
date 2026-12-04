-- Đồng bộ địa chỉ duy nhất: Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM
-- Ngày tạo: 2026-12-03

-- 1. Kiểm tra & đảm bảo cấu hình chính (tconfig nid=20)
UPDATE `gon_khoe_tconfig`
SET `cvalue` = 'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM'
WHERE `nid` = 20;

-- 2. Cập nhật địa chỉ cũ (41 Nguyễn Duy Hiệu) trong bài viết Chính sách bảo mật (tarticle nid=31)
UPDATE `gon_khoe_tarticle`
SET `ccontent` = REPLACE(`ccontent`, '41 Nguyễn Duy Hiệu, Phường An Khánh, TP. Thủ Đức, TP.HCM', 'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM')
WHERE `nid` = 31;

-- 3. Cập nhật địa chỉ cũ (41 Nguyễn Duy Hiệu) trong cài đặt QCARE HEALTH (tsetting nid=9)
UPDATE `gon_khoe_tsetting`
SET `caddress` = 'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM'
WHERE `nid` = 9;
