# BÁO CÁO TỔNG HỢP DỮ LIỆU ĐƠN HÀNG VÀ SẢN PHẨM GỌN KHỎE

> **Thời gian trích xuất & tổng hợp:** 06/11/2026 09:06:43
> **Nguồn dữ liệu:** 3 Chi nhánh (Bình Dương, Hồ Chí Minh, Long An) & Danh sách khách hàng `gon_khoe_tmember`

---

## 1. TỔNG QUAN DỮ LIỆU ĐÃ TRÍCH XUẤT

| Chỉ số | Giá trị | Ghi chú |
| :--- | :--- | :--- |
| **Tổng số dòng CSV đã đọc** | **53,083** dòng | Cả 3 file báo cáo chi nhánh |
| **Tổng số Đơn hàng (`torder`)** | **27,690** đơn | Đã gom nhóm theo `Mã đơn hàng` |
| **Tổng dòng Chi tiết Đơn hàng (`torder_detail`)** | **44,396** dòng | Mỗi dòng là 1 dịch vụ / sản phẩm |
| **Số đơn hàng có Mã KH (`cmember_code`)** | **27,688** đơn (100%) | Ghi nhận độc lập thông tin Snapshot |
| **Số nhóm Dịch vụ / Sản phẩm (`tcat_product`)** | **20** nhóm | Tự động phân loại từ cột `Nhóm DV/SP` |
| **Số Dịch vụ / Sản phẩm (`tproducts`)** | **9,226** DV/SP | Tự động trích xuất từ cột `Mã DV/SP` |
| **Tổng doanh thu ghi nhận** | **31,120,218,000 VNĐ** | Căn cứ cột `Thành tiền ĐH/TLT` |

---

## 2. PHÂN TÍCH THEO CHI NHÁNH

| Chi nhánh | Số dòng CSV | Số đơn hàng | Khớp khách hàng | Tỷ lệ khớp | Doanh thu ghi nhận (VNĐ) |
| :--- | :---: | :---: | :---: | :---: | :---: |
| **Chi nhánh Bình Dương** | 25,802 | 13,033 | 13,032 | **100%** | **11,903,145,000 VNĐ** |
| **Chi nhánh Hồ Chí Minh** | 4,322 | 2,966 | 2,966 | **100%** | **1,547,318,000 VNĐ** |
| **Chi nhánh Long An** | 22,959 | 11,691 | 11,690 | **100%** | **17,669,755,000 VNĐ** |

---

## 3. CẤU TRÚC CÁC BẢNG DỮ LIỆU ĐÃ TẠO

### 3.1. Bảng `gon_khoe_tcat_product` (Nhóm Dịch Vụ / Sản Phẩm)
- **nid**: Khóa chính tự tăng
- **ccat_products**: Tên nhóm DV/SP (vd: `YONG HEE`, `Thẻ liệu trình`, `Triệt lông`, `Chăm sóc da`, `Giảm béo`...)
- **ccode**: Mã nhóm (nếu có)
- **nstatus**: Trạng thái (1: Hoạt động)
- **ddate01**: Ngày tạo

### 3.2. Bảng `gon_khoe_tproducts` (Dịch Vụ & Sản Phẩm)
- **nid**: Khóa chính tự tăng
- **ccode**: Mã DV/SP (vd: `DV-00723`, `THE-LT-31145`, `DV-00192`...)
- **ccode2**: Mã DV/SP 2
- **cproducts**: Tên sản phẩm / dịch vụ
- **nid_cat_products**: Khóa ngoại liên kết `gon_khoe_tcat_product.nid`
- **ccat_name**: Tên nhóm để tra cứu nhanh
- **fprice**: Đơn giá niêm yết
- **nso_buoi_lt**: Số buổi liệu trình
- **nstatus**: Trạng thái (1: Đang kinh doanh)

### 3.3. Bảng `gon_khoe_torder` (Đơn Hàng & Doanh Thu - Dữ liệu Snapshot độc lập)
- **nid**: Khóa chính tự tăng
- **ccode**: Mã đơn hàng (vd: `ĐH-94079`)
- **dorder_date**: Ngày giờ lập đơn hàng
- **cmember_code**, **cmember_code2**: Mã khách hàng gốc (dùng để truy cứu lịch sử khi cần)
- **cfullname**, **cphone**, **cemail**, **caddress**: Thông tin khách hàng đóng băng tại thời điểm giao dịch
- **csource**, **cgroup**: Nguồn & nhóm khách hàng
- **cbranch**: Tên chi nhánh thực hiện
- **ftotal_price**, **fdiscount**, **fvat**, **ftotal_amount**: Tài chính đơn hàng
- **fpay_atm**, **fpay_transfer**, **fpay_momo**, **fpay_mpos**, **fpay_payon**, **fpay_payoo**, **fpay_payoo_qr**, **fpay_cash**, **fpay_home_credit**, **fpay_other**, **fpay_point_tt**, **fpay_point_reward**: Các phương thức thanh toán
- **cnote**: Ghi chú đơn hàng

### 3.4. Bảng `gon_khoe_torder_detail` (Chi Tiết Đơn Hàng)
- **nid**: Khóa chính tự tăng
- **nid_order**: Khóa ngoại `gon_khoe_torder.nid`
- **corder_code**: Mã đơn hàng
- **nid_product**: Khóa ngoại `gon_khoe_tproducts.nid`
- **cproduct_code**, **cproduct_name**, **ccat_name**: Thông tin mặt hàng
- **nquantity**, **nso_buoi_lt**: Số lượng & số buổi
- **fprice**, **fdiscount**, **fsubtotal**: Đơn giá, giảm giá, thành tiền dòng
- **ccommission**: Commission nhân viên kỹ thuật
- **cnote**: Ghi chú dòng

---

## 4. DANH SÁCH FILE SQL ĐÃ SINH RA

Các file SQL đã được lưu trực tiếp vào thư mục gốc của dự án `c:\xampp\htdocs\gon_khoe\`:

1. **`database_orders_schema.sql`** : Lệnh tạo cấu trúc 4 bảng và các View alias.
2. **`import_1_categories.sql`** : Dữ liệu bảng nhóm sản phẩm/dịch vụ (`gon_khoe_tcat_product`).
3. **`import_2_products.sql`** : Dữ liệu bảng sản phẩm/dịch vụ (`gon_khoe_tproducts`).
4. **`import_3_orders.sql`** : Dữ liệu bảng đơn hàng (`gon_khoe_torder`) đã map `nid_member`.
5. **`import_4_order_details.sql`** : Dữ liệu chi tiết đơn hàng (`gon_khoe_torder_detail`).
6. **`import_all_orders.sql`** : File gộp toàn bộ (Cấu trúc + Toàn bộ dữ liệu) để import 1 lần duy nhất trong Navicat / phpMyAdmin.

---

## 5. HƯỚNG DẪN IMPORT VÀO CƠ SỞ DỮ LIỆU

### Cách 1: Import 1 lần qua file gộp (Khuyến nghị)
1. Mở Navicat / phpMyAdmin / DBeaver và chọn database `gon_khoe`.
2. Chạy file **`import_all_orders.sql`** (File này đã tích hợp sẵn DDL tạo bảng và dữ liệu 4 bảng theo đúng thứ tự).

### Cách 2: Import từng phần
1. Chạy `database_orders_schema.sql` để tạo cấu trúc 4 bảng.
2. Chạy lần lượt `import_1_categories.sql` -> `import_2_products.sql` -> `import_3_orders.sql` -> `import_4_order_details.sql`.
