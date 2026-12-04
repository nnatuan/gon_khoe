# Lịch sử phiên làm việc: 2026-11-30 - Cập nhật Scroll Ngang & Thao Tác Cho Listview CMS Admin

### 1. Yêu cầu
- Nâng cấp các trang danh sách (Listview) nhiều cột trong CMS Admin (đặc biệt là `do_order_listview`) hỗ trợ cuộn ngang (`overflow-x: auto`), nới rộng độ rộng các ô để không bị co ép, rớt chữ (drop dòng) và rớt button.
- Hiển thị 2 nút Thao tác (Chỉnh sửa và Xóa) trên cùng 1 hàng ngang.
- Đổi icon con mắt (`fa-eye`) thành icon cây bút edit (`fa-pencil`) theo chuẩn thiết kế Gentelella Admin.
- Đồng bộ thanh công cụ trên đầu (căn lề nút xóa/thao tác sang bên phải, thông tin/ghi chú bên trái theo quy chuẩn `AGENTS.md`).

### 2. Giải pháp & Thay đổi
- **`admin/application/views/order_view/order_listview.php`**:
  - Bổ sung `style="width:100%; min-width:1420px;"` và bao bọc bằng `<div class="table-responsive" style="overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:6px;border:1px solid #e5e7eb;">`.
  - Cố định `white-space: nowrap;` cho header `th` và các cột ngắn (Mã đơn, Ngày lập, Số ĐT, Giá tiền, Trạng thái, Thao tác), ngăn chặn drop chữ "Thao tác" và "đ".
  - Cột Thao tác đặt `width:90px; min-width:90px;` với container `inline-flex` căn giữa, đưa 2 nút Chỉnh sửa (`fa-pencil`) và Xóa (`fa-trash`) về cùng 1 hàng ngang.
  - Đảo vị trí khối trên bảng: Thông tin số lượng đơn bên TRÁI, nút "Xóa các đơn đã chọn" bên PHẢI.
- **`admin/application/views/member_view/member_listview.php`**:
  - Đặt `min-width: 1250px;` cho bảng `#datatable-members`, thêm cuộn ngang `overflow-x: auto;`.
  - Nới rộng cột Thao tác lên `width:190px; min-width:190px;` chứa đủ 4 nút thao tác trên 1 hàng.
  - Căn phải (`justify-content: flex-end`) cho nút Thêm mới và Xóa hàng loạt trên top-filter.
- **`admin/application/views/booking_view/booking_listview.php`**:
  - Đặt `min-width: 1150px;` cho bảng `#datatable`, thêm cuộn ngang `overflow-x: auto;`.
  - Giữ 2 nút Chỉnh sửa và Xóa trên cùng 1 hàng ngang với `min-width: 90px;`.
- **`admin/application/views/fast_track_view/fast_track_listview.php`**:
  - Đặt `min-width: 1280px;` cho bảng `#datatable-fasttrack`, thêm cuộn ngang `overflow-x: auto;`.
  - Nới rộng cột Thao tác lên `min-width: 130px;` để nút "Xem & Duyệt" và "Xóa" không bị co cụm hay tràn viền.
- **`admin/application/views/package_view/ap_package_listview.php` & `ap_product_listview.php`**:
  - Bổ sung `min-width: 950px - 1050px;` và cuộn ngang chống vỡ giao diện trên màn hình nhỏ.

### 3. Trạng thái / Lưu ý
- Đã hoàn thành và kiểm tra toàn bộ các view Listview chính.
- Giao diện hiển thị rộng rãi, thoáng đãng, scroll mượt mà trên cả laptop màn hình nhỏ và tablet/mobile.

---

## Cập nhật: 2026-12-03 - Chuẩn hóa 1 địa chỉ duy nhất (Garden Court 2)

- **Yêu cầu:** Xóa bỏ địa chỉ cơ sở "Tân Bình (Cộng Hòa)" và rà soát toàn bộ website + CSDL để chỉ giữ duy nhất 1 địa chỉ: `Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM`.
- **Giải pháp & Thay đổi:**
  - Sửa [application/views/home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php#L973-L976): Bỏ hardcode 2 cơ sở ("Tân Bình (Cộng Hòa) & Tân Hưng (Garden Court 2)"), chuyển sang lấy động từ biến `$address` (`gon_khoe_tconfig` nid=20) và đổi nút *"Đặt lịch khám cơ sở gần nhất"* thành *"Đặt lịch khám ngay"*.
  - Rà soát `Home.php`, `mod_footer.php`, `gon_khoe_tconfig` (đã đúng địa chỉ duy nhất).
  - Phát hiện 2 bản ghi còn địa chỉ cũ (`41 Nguyễn Duy Hiệu...`) trong `gon_khoe_tarticle` (`nid=31`) và `gon_khoe_tsetting` (`nid=9`), đã tạo file SQL cập nhật tại `chat_history/sql/2026-12-03_chuan-hoa-dia-chi-duy-nhat.sql`.
- **Trạng thái / Lưu ý:** Giao diện website đã cập nhật xong; người dùng chạy file SQL nếu muốn đồng bộ luôn bài Chính sách bảo mật và bảng `tsetting`.

---

## Cập nhật: 2026-12-03 - Triển khai Bản hợp nhất gonkhoe.vn & FitUp Pilot (P0 + P1)

- **Yêu cầu:** Triển khai toàn bộ kế hoạch P0 + P1 theo tài liệu `chat_history/document/GonKhoe_Ban_giao_IT_Website_Ban_hop_nhat.pdf` (03/12/2026).
- **Giải pháp & Thay đổi:**
  - **Cấu trúc URL & SEO:** Cập nhật `.htaccess` (`[L,QSA]`), `application/config/routes.php` (`/check`, `/chuong-trinh`, `/dia-diem`, `/dia-diem/:slug`, `/hop-tac`), `application/views/header.php` (hỗ trợ `$meta_noindex`), `application/views/modules/mod_header.php` (gỡ link demo ngoài & bỏ từ "Nhượng quyền").
  - **Model dùng chung:** Tạo `application/models/Site_data_model.php` và partial `application/views/modules/mod_commitment_modal.php`.
  - **Trang Giới thiệu (3 khối):** Cập nhật `Home.php` & `home.php` chỉ giữ đúng 3 khối (Hero 2 nút CHECK + Giảm cân có cam kết + Khối 3 mới FitUp Gym/Spa theo mẫu Trang 11-12); ẩn bộ đếm nếu rỗng/0; tạo 2 ảnh phối cảnh sạch + script copy tạm `setup_fitup_assets.php`.
  - **Luồng CHECK (`/check`):** Tạo `Check.php` & `check_page.php` (2 bản độc lập `?variant=quick`/`plus`, bản ngắn xem kết quả không cần SĐT, tự chọn bước tiếp theo Đồng hành 7 ngày / Trao đổi / Điểm đang mở, giữ `src` & `placement`, chặn CTA mua ở ca cảnh báo RED/ORANGE trong `mod_fast_track_modal.php`).
  - **Chương trình & Giá (`/chuong-trinh`):** Tạo `Chuong_trinh.php` & `chuong_trinh_page.php` đúng thứ tự `CHECK → LOSE → KEEP → REMIT`, chọn trực tiếp KEEP/REMIT, không hứa thuyên giảm.
  - **Cơ sở & Điểm đối tác (`/dia-diem`):** Tạo `Dia_diem.php`, `dia_diem_list.php`, `dia_diem_detail.php` tách Trung tâm Phú Mỹ Hưng khỏi điểm đối tác; mặc định FitUp là `demo` (*Minh họa*, `noindex`, khóa đặt lịch cả UI & API).
  - **Hợp tác B2B (`/hop-tac`) & API 3 luồng:** Tạo `Hop_tac.php`, `hop_tac_page.php` và bổ sung `location_booking()` + `partner_inquiry()` trong `Ajax_actions.php`.
  - **CSDL & CMS Admin:** Tạo file SQL `chat_history/sql/2026-12-03_fitup_pilot_locations_partners.sql` (`gon_khoe_tlocations`, `gon_khoe_tpartner_leads`, `gon_khoe_tlocation_bookings`); thêm `Do_location_listview.php`, `location_listview.php`, `Do_partner_listview.php`, `partner_listview.php` và link sidebar CMS.
- **Trạng thái / Lưu ý:** Đã hoàn tất toàn bộ mã nguồn P0 + P1. Người dùng cần: (1) chạy file SQL `chat_history/sql/2026-12-03_fitup_pilot_locations_partners.sql` trong phpMyAdmin, và (2) mở `http://localhost/gon_khoe/setup_fitup_assets.php` 1 lần để copy 2 ảnh phối cảnh FitUp vào thư mục `images/` rồi xóa script tạm.
