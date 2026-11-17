# TỔNG HỢP TOÀN BỘ LỊCH SỬ TRÒ CHUYỆN & TIẾN TRÌNH DỰ ÁN GỌN KHOẺ (THERAX)

> **Dự án:** Landing Page & Hệ thống Quản trị Y khoa (CMS Admin) - Gói Giảm Cân Có Cam Kết  
> **Thương hiệu:** Gọn Khoẻ by Qcare – Trung tâm Giảm cân & Sức khỏe Chuyển hóa  
> **Nền tảng kỹ thuật:** PHP 5.6, Framework CodeIgniter 3, MySQL, Tailwind CSS / Vanilla CSS, Gentelella Admin  
> **Thời gian thực hiện:** Tháng 10/2026  
> **Tài liệu tham chiếu:**  
> - `Gon_Khoe_Bang_Yeu_Cau_IT_Website_v1_0.pdf` (39 yêu cầu P0, P1, P2)  
> - `Gon_Khoe_Metabolic_Market_Partner_Pitch_Deck_v1.0.pdf` (Hành trình CHECK-LOSE-REMIT-KEEP)  
> - `goi_kham.jpg`  
> - `gonkhoe.sql` / `therax_tproducts.sql`  

---

## MỤC LỤC
1. [Tổng quan tiến trình các yêu cầu (Chronological Requests)](#1-tổng-quan-tiến-trình-các-yêu-cầu-chronological-requests)
2. [Chi tiết từng giai đoạn thực hiện & Quyết định kỹ thuật](#2-chi-tiết-từng-giai-đoạn-thực-hiện--quyết-định-kỹ-thuật)
   - [Giai đoạn 1: Chuẩn hóa Giao diện Frontend, Logo & Icon](#giai-đoạn-1-chuẩn-hóa-giao-diện-frontend-logo--icon)
   - [Giai đoạn 2: Tối ưu Trải nghiệm Mobile & Hiệu ứng tương tác](#giai-đoạn-2-tối-ưu-trải-nghiệm-mobile--hiệu-ứng-tương-tác)
   - [Giai đoạn 3: Phân tích tài liệu sản phẩm & Đại tu nội dung gói khám](#giai-đoạn-3-phân-tích-tài-liệu-sản-phẩm--đại-tu-nội-dung-gói-khám)
   - [Giai đoạn 4: Cập nhật Thông tin thương hiệu & Menu Fast Track](#giai-đoạn-4-cập-nhật-thông-tin-thương-hiệu--menu-fast-track)
   - [Giai đoạn 5: Tách CSDL Chuyên biệt cho Tiền sử BN (`tfast_track`) & Đặt khám (`tbooking`)](#giai-đoạn-5-tách-csdl-chuyên-biệt-cho-tiền-sử-bn-tfast_track--đặt-khám-tbooking)
   - [Giai đoạn 6: Xây dựng Module CMS Admin cho Bác sĩ (Quản Lý Tiền Sử BN)](#giai-đoạn-6-xây-dựng-module-cms-admin-cho-bác-sĩ-quản-lý-tiền-sử-bn)
   - [Giai đoạn 7: Tinh chỉnh UX/UI CMS theo phản hồi thực tế của Bác sĩ](#giai-đoạn-7-tinh-chỉnh-uxui-cms-theo-phản-hồi-thực-tế-của-bác-sĩ)
   - [Giai đoạn 8: Cập nhật Bảng giá thực tế theo ảnh `goi_kham.jpg`](#giai-đoạn-8-cập-nhật-bảng-giá-thực-tế-theo-ảnh-goi_khamjpg)
   - [Giai đoạn 9: Phân tích 2 PDF (Yêu cầu IT v1.0 & Pitch Deck) và Cập nhật toàn diện `gonkhoe.sql`](#giai-đoạn-9-phân-tích-2-pdf-yêu-cầu-it-v10--pitch-deck-và-cập-nhật-toàn-diện-gonkhoesql)
3. [Kiến trúc CSDL & Ánh xạ dữ liệu chuyên biệt](#3-kiến-trúc-csdl--ánh-xạ-dữ-liệu-chuyên-biệt)
4. [Quy chuẩn giao diện CMS Admin (Workspace Rules)](#4-quy-chuẩn-giao-diện-cms-admin-workspace-rules)
5. [Danh mục tệp tin & Thành phần cốt lõi trong Source Code](#5-danh-mục-tệp-tin--thành-phần-cốt-lõi-trong-source-code)

---

## 1. TỔNG QUAN TIẾN TRÌNH CÁC YÊU CẦU (CHRONOLOGICAL REQUESTS)

| STT | Nội dung yêu cầu của người dùng | Phân loại | Trạng thái |
|:---:|:---|:---|:---:|
| **1** | Cập nhật Logo TheraX dùng đường dẫn PHP `base_url()` và thay toàn bộ emoji lỗi bằng Font Awesome | Frontend / UI | Hoàn tất |
| **2** | Tối ưu hover cho 4 box phương pháp, tinh chỉnh giao diện mobile không bị bó hẹp viền | Frontend / UX | Hoàn tất |
| **3** | Phân tích tài liệu guideline sản phẩm, xây dựng simulator hoàn phí và công thức $H = P \times \frac{K-A}{K}$ | Business Logic | Hoàn tất |
| **4** | Format slogan: Thử nghiệm text màu trắng + uppercase, sau đó giữ nguyên màu sắc gốc và chỉ áp dụng uppercase | Frontend / Style | Hoàn tất |
| **5** | Kiểm tra form "Kê khai tiền sử bệnh nhân" (`mod_fast_track_modal.php`) xem 13 trường đã lưu CSDL chưa, thêm mục quản lý vào CMS Admin | Fullstack / Admin | Hoàn tất |
| **6** | Tách riêng bảng CSDL: Bảng `therax_tfast_track` cho Kê khai tiền sử, bảng `therax_tbooking` cho Đặt khám CHECK & các Gói | Database Architecture | Hoàn tất |
| **7** | Loại bỏ hoàn toàn thông tin kỹ thuật, tên bảng database (`therax_tfast_track`, `therax_tbooking`, cảnh báo alert) trên giao diện CMS vì đây là công cụ cho Bác sĩ | Admin UX / Policy | Hoàn tất |
| **8** | Chuẩn hóa Sidebar Menu: Đổi tên thành **"Quản Lý Tiền Sử BN"**, sửa icon Font Awesome 4.7 (`fa fa-user-md`), bỏ badge thừa làm rớt dòng | Admin UI | Hoàn tất |
| **9** | Chuẩn hóa Listview: Nút hành động (*Xóa các mục đã chọn*) luôn căn **PHẢI**, dòng mô tả y khoa bảo mật căn **TRÁI**. Lưu quy tắc vào `AGENTS.md` | Admin Standard | Hoàn tất |
| **10** | Màn hình chính Dashboard (`do_home`): Bỏ viền `border-left` và border của các card tính năng để giao diện phẳng, đồng bộ pastel | Admin UI | Hoàn tất |
| **11** | Đổi nút xem từ icon con mắt / bác sĩ thành icon **cây bút edit (`fa-pencil`)** đồng bộ trên cả Quản lý Tiền sử và Quản lý Đặt lịch | Admin UI | Hoàn tất |
| **12** | Tóm tắt toàn bộ lịch sử trò chuyện thành file Markdown (`.md`) | Documentation | Hoàn tất |
| **13** | Sinh SQL cập nhật lại toàn bộ giá và chi tiết các gói khám theo bảng giá thực tế từ ảnh `goi_kham.jpg` | Database / Pricing | Hoàn tất |
| **14** | Phân tích 2 tệp PDF (`Gon_Khoe_Bang_Yeu_Cau_IT_Website_v1_0.pdf` & `Gon_Khoe_Metabolic_Market_Partner_Pitch_Deck_v1.0.pdf`), cập nhật trực tiếp `gonkhoe.sql` và giao diện website (Trang Metabolic Market chờ source xử lý sau) | Fullstack / Database / Medical UI | Hoàn tất |
| **15** | Mở rộng Navbar Full-width, đưa Logo về sát mép trái màn hình và giải phóng không gian cho menu | Frontend / Layout | Hoàn tất |
| **16** | Hoàn thiện Mã 09 P1 (Qcare vận hành & Chăm sóc kết hợp Onsite/Remote) và toàn bộ các mã Trang 4 (Mã 16 P0 phân định thuốc y khoa, Mã 17, 18, 20 P0 điều khoản cam kết có ngày hiệu lực 27/10/2026) | Fullstack / Medical Compliance | Hoàn tất |
| **17** | Chuẩn hóa thời gian khám CHECK Bác sĩ thành 30 - 45 phút và sửa thuật ngữ đo chuyển hóa nghỉ (Mã 13 P0) trong Bước 1 lộ trình | Medical Content / UX | Hoàn tất |

---

## 2. CHI TIẾT TỪNG GIAI ĐOẠN THỰC HIỆN & QUYẾT ĐỊNH KỸ THUẬT

### Giai đoạn 1: Chuẩn hóa Giao diện Frontend, Logo & Icon
- **Bối cảnh & Vấn đề:**
  - Logo ban đầu hiển thị dạng text cứng và một số icon biểu tượng cảm xúc (emoji) bị vỡ hình, lỗi font trên hệ điều hành Windows cũ và một số trình duyệt.
- **Giải pháp:**
  - Cập nhật logo gọi động theo cấu hình CodeIgniter: `<?php echo base_url(); ?>images/logo.png`.
  - Tích hợp bộ thư viện **Font Awesome 6** trên Frontend, thay thế toàn bộ emoji sang các icon vector sắc nét (`fa-solid fa-comments`, `fa-paper-plane`, `fa-shield-halved`, `fa-chart-line`,...).

### Giai đoạn 2: Tối ưu Trải nghiệm Mobile & Hiệu ứng tương tác
- **Giải pháp:**
  - Bổ sung hiệu ứng hover mượt mà với đường cong chuyển động tự nhiên (`cubic-bezier(0.16, 1, 0.3, 1)`) cho 4 trụ cột định vị.
  - Trên màn hình di động (`max-width: 768px`), điều chỉnh padding từ lề lớn xuống `16px`, co giãn linh hoạt các container giúp người đọc dễ tiếp cận nội dung mà không cảm thấy chật chội.

### Giai đoạn 3: Phân tích 2 tài liệu sản phẩm & Đại tu nội dung gói khám
- **Nguồn tài liệu:**
  1. `Gon_Khoe_Huong_dan_Website_Goi_Kg_Cam_Ket_v2_1.pdf` (Guideline website v2.1)
  2. `goi_kham.jpg` (Quy chế triển khai sản phẩm nội bộ v1.0)
- **Định vị cốt lõi:**
  - Thương hiệu: **Gọn Khoẻ** (by TheraX) – "Giảm cân & Sức khỏe chuyển hóa".
  - Thông điệp: *"GIẢM CÂN, ĐÂU CẦN PHẢI KHỔ"*.
  - 2 Cửa ngõ dịch vụ:
    - **Cửa 1 (Online):** CHECK 5 phút online (sàng lọc sơ bộ BMI, BMR, TDEE).
    - **Cửa 2 (Offline):** Đặt khám CHECK Bác sĩ trực tiếp (790.000đ - hoàn phí 100% khi vào gói).
  - 5 Gói dịch vụ: **GỌN 3** (9.9tr / 3kg / 8w), **GỌN 5** (14.9tr -> pilot 12.9tr / 5kg / 12w), **GỌN 10** (24.9tr / 10kg / 24w), **MEDICAL** (18.9tr - bệnh lý nền), **KEEP** (2.97tr - 4.47tr/quý - duy trì cân).
  - Công thức hoàn phí theo số kg chưa giảm được:
    $$\mathbf{H = P \times \frac{K - A}{K}}$$
    *(Trong đó: $K$ là số kg cam kết, $A$ là số kg thực tế giảm được, $P$ là số tiền đã đóng, $H$ là số tiền hoàn lại).*
  - Xây dựng công cụ tương tác: **Refund Simulator** (Thanh trượt mô phỏng hoàn tiền trực quan) và **Interactive Screening Tool** (Tính real-time BMI, BMR theo công thức Mifflin-St Jeor và TDEE).

### Giai đoạn 4: Cập nhật Thông tin thương hiệu & Menu Fast Track
- Bổ sung modal và đường dẫn menu "Kê khai tiền sử bệnh nhân" (Fast Track) để người bệnh có thể chủ động điền hồ sơ y tế bảo mật trước khi đến khám.
- Cập nhật định dạng chữ hoa (`text-transform: uppercase`) cho các khẩu hiệu thương hiệu theo đúng nhận diện thương hiệu.

### Giai đoạn 5: Tách CSDL Chuyên biệt cho Tiền sử BN (`tfast_track`) & Đặt khám (`tbooking`)
- **Phân tích vấn đề:**
  - Ban đầu dữ liệu Fast Track được thử nghiệm lưu chung vào bảng `therax_tbooking` khiến các trường y khoa (bệnh nền, thuốc, dị ứng, mục tiêu) phải nhồi nhét vào cột `cnote` hoặc `cgoal`.
  - Người dùng yêu cầu tách bạch rõ ràng cấu trúc dữ liệu:
    - **`therax_tbooking`**: Dành riêng cho form **ĐẶT CHECK BÁC SĨ** và các gói khám.
    - **`therax_tfast_track`**: Dành riêng cho form **KÊ KHAI TIỀN SỬ BỆNH NHÂN**.
- **Triển khai kỹ thuật:**
  - Khởi tạo file SQL [tao_bang_tfast_track.sql](file:///c:/xampp56/htdocs/therax/tao_bang_tfast_track.sql) và [update_fast_track_database.sql](file:///c:/xampp56/htdocs/therax/update_fast_track_database.sql).
  - Backend [Ajax_actions.php](file:///c:/xampp56/htdocs/therax/application/controllers/Ajax_actions.php):
    - Tách thành 2 action riêng biệt: `fast_track()` và `booking()`.
    - Thu thập đủ 13 trường dữ liệu y khoa, lưu trực tiếp vào bảng `tfast_track` (`therax_tfast_track`).
    - Bổ sung cơ chế fallback tự động ghi nhận vào `tbooking` nếu người quản trị chưa kịp import bảng mới trên phpMyAdmin, bảo đảm không bao giờ mất dữ liệu bệnh nhân.

### Giai đoạn 6: Xây dựng Module CMS Admin cho Bác sĩ (Quản Lý Tiền Sử BN)
- **Model** ([Fast_track_model.php](file:///c:/xampp56/htdocs/therax/admin/application/models/Fast_track_model.php)):
  - Tạo model độc lập thao tác với bảng `tfast_track`.
  - Khai báo helper [Vfast_track_view()](file:///c:/xampp56/htdocs/therax/admin/application/helpers/ap_view_helper.php) trong hệ thống helper của admin.
- **Controller** ([Do_fast_track_listview.php](file:///c:/xampp56/htdocs/therax/admin/application/controllers/Do_fast_track_listview.php)):
  - Hỗ trợ phân trang, lọc trạng thái hồ sơ (0: Chờ duyệt/Mới, 1: Đã liên hệ, 2: Đã lập bệnh án, 3: Không nghe máy, 4: Hủy).
  - Xử lý cập nhật trạng thái nhanh, xóa một hồ sơ, xóa hàng loạt (Bulk Delete).
- **View & Modal Bệnh Án** ([fast_track_listview.php](file:///c:/xampp56/htdocs/therax/admin/application/views/fast_track_view/fast_track_listview.php)):
  - Thiết kế bảng danh sách trực quan: Họ tên, Giới tính/Năm sinh, Thể trạng (Chiều cao, Cân nặng, BMI kèm badge mức độ béo phì), Tóm tắt tiền sử bệnh lý nền, Thời gian gửi.
  - Modal **Hồ Sơ Tiền Sử Chi Tiết**: Bác sĩ có thể đọc toàn diện:
    - Chỉ số thể chất & phân loại nguy cơ tim mạch / chuyển hóa.
    - Danh sách bệnh lý nền đã chọn & bệnh nền bổ sung.
    - Danh mục thuốc/TPCN đang điều trị hàng ngày.
    - Tiền sử dị ứng thuốc và thực phẩm.
    - Mục tiêu giảm cân và rào cản/khó khăn lớn nhất của bệnh nhân.
    - Ghi chú hoặc lời nhắn riêng cho bác sĩ.

### Giai đoạn 7: Tinh chỉnh UX/UI CMS theo phản hồi thực tế của Bác sĩ
Nhằm đáp ứng tiêu chuẩn phần mềm chuyên nghiệp phục vụ Bác sĩ và Nhân viên y tế (không phải phần mềm cho IT):

1. **Loại bỏ hoàn toàn tên bảng CSDL kỹ thuật:**
   - Xóa bỏ mọi nhãn `therax_tfast_track`, `therax_tbooking` và cảnh báo lỗi SQL trên giao diện.
   - Thay thế bằng thông điệp y khoa bảo mật: *"Hồ sơ y khoa bảo mật 1:1 • Dữ liệu do bệnh nhân trực tiếp kê khai trước khám"*.

2. **Chuẩn hóa Sidebar Menu:**
   - Đổi tên menu từ *"Tiền Sử BN (Fast Track)"* thành **"Quản Lý Tiền Sử BN"** ngắn gọn, cân đối.
   - Sửa icon từ FA5 (`fa-notes-medical` bị lỗi hiển thị thành ô vuông) sang **Font Awesome 4.7**: `<i class="fa fa-user-md"></i>`.
   - Bỏ badge nhãn xanh `pull-right` bị rớt dòng khi co hẹp menu.

3. **Quy chuẩn căn lề thanh công cụ `.top-filter`:**
   - Nút hành động (*"Xóa các mục đã chọn"*) đưa về góc **PHẢI** (Right).
   - Dòng mô tả hướng dẫn/bảo mật đưa về góc **TRÁI** (Left).
   - Đã lưu vào file quy tắc workspace [AGENTS.md](file:///c:/xampp56/htdocs/therax/AGENTS.md) để áp dụng cho mọi trang listview tiếp theo.

4. **Đồng bộ Dashboard `do_home`:**
   - Gỡ bỏ thuộc tính `border-left: 4px solid ...` và viền cứng ở tất cả các box chức năng trên màn hình chính, tạo giao diện phẳng hiện đại với các gam màu pastel dịu mắt (`#eaf7d7`, `#e3f6ff`, `#f2f0ff`, `#EDF6E5`,...).

5. **Đổi icon thao tác bảng thành Cây Bút Edit:**
   - Thay thế các nút có chữ *"Xem"* hoặc icon con mắt / bác sĩ thành nút vuông icon **cây bút edit (`<i class="fa fa-pencil"></i>`)**.
   - Áp dụng đồng bộ trên cả [fast_track_listview.php](file:///c:/xampp56/htdocs/therax/admin/application/views/fast_track_view/fast_track_listview.php) và [booking_listview.php](file:///c:/xampp56/htdocs/therax/admin/application/views/booking_view/booking_listview.php).
   - Cặp nút hành động chuẩn: **Cây bút xanh (Xem & Sửa)** + **Thùng rác đỏ (Xóa)**.

### Giai đoạn 8: Cập nhật giá các gói khám theo bảng giá thực tế từ ảnh `goi_kham.jpg`
- **Nguồn tài liệu:** [goi_kham.jpg](file:///c:/xampp/htdocs/gon_khoe/goi_kham.jpg) ("GIÁ CHI TIẾT TỪNG GÓI TRONG CHƯƠNG TRÌNH GỌN KHOẺ").
- **Phân tích thay đổi giá và quyền lợi y khoa:**
  1. **CHECK BÁC SĨ:** Giá chuyển từ 790.000 VNĐ -> **500.000 VNĐ** (Khấu trừ 100% khi vào gói).
  2. **GỌN 3:** Giá chuyển từ 9.900.000 VNĐ -> **12.300.000 VNĐ** (Quy đổi ~4,10 tr/kg • 8 tuần • 3 BS • 3 Dinh dưỡng • 3 Cân đo • 8 NV theo dõi • 8 liều thuốc tiêm • Xét nghiệm 500k • Đồng hành thêm tối đa 2 tuần).
  3. **GỌN 5:** Giá chuẩn chuyển từ 14.900.000 VNĐ -> **19.500.000 VNĐ** (Quy đổi ~3,90 tr/kg • 12 tuần • 4 BS • 4 Dinh dưỡng • 4 Cân đo • 12 NV theo dõi • 12 liều thuốc tiêm • Xét nghiệm 1.000k • Đồng hành thêm tối đa 4 tuần).
     - **GỌN 5 THỬ NGHIỆM:** Giá ưu đãi **17.500.000 VNĐ** (`fprice_sale`).
  4. **GỌN 10:** Giá chuyển từ 24.900.000 VNĐ -> **34.900.000 VNĐ** (Quy đổi ~3,49 tr/kg • 24 tuần • 7 BS • 7 Dinh dưỡng • 7 Cân đo • 24 NV theo dõi • 24 liều thuốc tiêm • Xét nghiệm 1.500k • Đồng hành thêm tối đa 6 tuần).
  5. **KEEP (Duy trì vóc dáng):** Cơ bản **2.970.000 VNĐ/quý** • Plus **4.470.000 VNĐ/quý** (12 tuần • không bao gồm thuốc tiêm).
  6. **CHECK Online (Sàng lọc ban đầu):** 0 VNĐ (1 tuần • 1 Dinh dưỡng • 1 Cân đo • 0 thuốc tiêm).
- **Hành động kỹ thuật:**
### Giai đoạn 9: Phân tích 2 PDF (Yêu cầu IT v1.0 & Pitch Deck) và Cập nhật toàn diện `gonkhoe.sql`
- **Nguồn tài liệu:**
  1. `Gon_Khoe_Bang_Yeu_Cau_IT_Website_v1_0.pdf`: Bảng 39 yêu cầu hoàn thiện website phân bổ theo mức độ ưu tiên P0 (18 mục), P1 (18 mục), P2 (3 mục).
  2. `Gon_Khoe_Metabolic_Market_Partner_Pitch_Deck_v1.0.pdf`: Slide Pitch Deck đối tác Metabolic Market, triết lý lâm sàng 4 giai đoạn CHECK -> LOSE -> REMIT -> KEEP, nguyên tắc "Commercial access ≠ clinical recommendation".
  3. Yêu cầu của người dùng: Cập nhật trực tiếp `gonkhoe.sql` và giao diện website; trang Metabolic Market người dùng sẽ gửi source code để xử lý sau.
- **Các quyết định kỹ thuật & chuẩn hóa y khoa:**
  - **Mã 01 P0 - Thống nhất thương hiệu:** Bỏ hoàn toàn tiền tố/hậu tố TheraX. Tên chuẩn: **Gọn Khoẻ by Qcare – Trung tâm Giảm cân & Sức khỏe Chuyển hóa**.
  - **Mã 02 P1 - Menu chuẩn 5 mục:** Giới thiệu • Chương trình • Metabolic Market • Hợp tác & Nhượng quyền • Kiến thức. Thêm 2 nút: `CHECK 5 PHÚT` (Online 0đ) và `ĐẶT LỊCH BÁC SĨ` (500k).
  - **Mã 05 P1 & 06 P1 - Hành trình Y khoa:** Bổ sung mô hình CHECK (Khám & Đánh giá) -> LOSE (Giảm cân có cam kết) -> REMIT (Ổn định chuyển hóa) -> KEEP (Duy trì bền vững) lên trang chủ.
  - **Mã 07 P1 - Phân khúc khách hàng mục tiêu:** Bổ sung 4 nhóm đối tượng phù hợp: (1) Thừa cân & Béo bụng, (2) Kháng insulin & Rối loạn chuyển hóa, (3) Thất bại sau nhiều lần giảm cân Yo-yo, (4) Duy trì cân nặng sau can thiệp y khoa.
  - **Mã 11 P0 - Định hướng y khoa BMI:** Thay nhãn "Khuyến nghị từ Bác sĩ" thành "Gợi ý tự động ban đầu" kèm tuyên bố miễn trừ trách nhiệm y tế: *BMI, BMR và TDEE được tính/ước tính từ dữ liệu bạn nhập; không thay thế đánh giá của bác sĩ tại cơ sở*.
  - **Mã 13 P0 - Chuẩn hóa thuật ngữ RMR:** Bỏ chữ "xét nghiệm chuyển hóa RMR" -> thay bằng "đo chuyển hóa nghỉ".
  - **Mã 14 P0 - Bỏ nhãn AI DOCTOR:** Thay bằng "Trợ lý Gọn Khoẻ" với tuyên bố miễn trừ y khoa.
  - **Mã 15 P0 - Nền tảng chuyên môn:** Sửa "Nền tảng Y khoa Hoa Kỳ" -> "Tiêu chuẩn Y khoa Chuyển hóa".
  - **Mã 19 P0 & 20 P0 - Công thức & Nút cam kết:** Giữ công thức $H = P \times (K - A) / K$ với cơ chế chặn biên rõ ràng; đổi nút "Đăng ký nhận cam kết bảo lãnh" thành "Tìm hiểu chính sách cam kết".
  - **Mã 08 P1 - Gói KEEP:** Đổi tên đầy đủ thành: **GỌN KHOẺ KEEP – Giữ kết quả giảm cân & sức khỏe chuyển hóa**.
- **Cập nhật CSDL `gonkhoe.sql`:**
### Giai đoạn 10: Hoàn thiện Mã 09 P1 (Trang 2) & Toàn bộ các mã Trang 4 (Mã 16, 17, 18, 20 P0)
- **Hoàn thiện Mã 16 P0 (Làm rõ gói có thuốc/không thuốc, bao gồm & không bao gồm):**
  - Cập nhật [gon_khoe.sql](file:///c:/xampp/htdocs/gon_khoe/gon_khoe.sql): Sửa cột `cdetail` của các gói GỌN 3, GỌN 5, GỌN 10 từ việc ghi cứng liều tiêm thành: `Thuốc (Tùy chọn y khoa): Tối đa 8/12/24 liều tiêm khi BS chỉ định (Không bắt buộc)`.
  - Bổ sung bảng phân định quyền lợi 3 cột minh bạch trên [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php):
    + **ĐÃ BAO GỒM:** 100% các buổi khám Bác sĩ, chuyên gia Dinh dưỡng, đo InBody, nhân viên theo dõi hàng tuần, xét nghiệm chuyển hóa, hợp đồng cam kết hoàn phí.
    + **THUỐC (TÙY CHỌN Y KHOA):** Thuốc tiêm/uống chỉ áp dụng khi Bác sĩ đánh giá thực sự cần thiết dựa trên chỉ số sinh hóa & tiền sử. Không ép buộc; khách từ chối hoặc ngưng thuốc vẫn giữ nguyên 100% quyền lợi cam kết hoàn tiền.
    + **KHÔNG BAO GỒM / PHÁT SINH:** Xét nghiệm chuyên sâu ngoài danh mục, thuốc điều trị bệnh lý nền khác, sản phẩm mua thêm ngoài gói tại Metabolic Market.
- **Hoàn thiện Mã 09 P1 (Qcare vận hành & Mô hình chăm sóc kết hợp Onsite / Remote):**
  - Bổ sung Section `#doi-ngu-qcare`: Giới thiệu đơn vị vận hành y khoa Qcare Medical, Bác sĩ chuyên khoa Nội tiết - Chuyển hóa và Dinh dưỡng lâm sàng.
  - Phân định rõ 2 nhánh:
    + *Tại nhà (Hỗ trợ từ xa 1:1):* Rà soát nhật ký calo món Việt qua App, tư vấn dinh dưỡng hàng ngày, theo dõi huyết áp/đường huyết tại nhà.
    + *Tại cơ sở (Khi nào cần đặt lịch khám trực tiếp):* Khám 1:1 ban đầu, đo InBody đa tần số, đo chuyển hóa nghỉ, xét nghiệm máu, tái khám mốc 4 tuần và cân nghiệm thu kết thúc gói W1.
- **Hoàn thiện Mã 17, 18, 20 P0 (Thống nhất P, quy định K & A, văn bản điều khoản có ngày hiệu lực):**
  - Gắn liên kết: *"Xem chi tiết điều khoản & chính sách hoàn phí (Hiệu lực: 27/10/2026)"* dưới công cụ mô phỏng hoàn phí.
  - Bổ sung Modal popup `#commitment-modal` quy định minh bạch: Cơ sở tính hoàn phí $P$ sau ưu đãi, mục tiêu $K$, kết quả $A$, cơ chế chặn biên, thời hạn giải quyết 7 ngày hoặc nhận thêm 2-6 tuần đồng hành miễn phí, trường hợp ngừng vì lý do chuyên môn y tế.

---

## 3. KIẾN TRÚC CSDL & ÁNH XẠ DỮ LIỆU CHUYÊN BIỆT

### 3.1. Bảng `therax_tfast_track` (Hồ sơ tiền sử bệnh nhân)
File khởi tạo: [tao_bang_tfast_track.sql](file:///c:/xampp56/htdocs/therax/tao_bang_tfast_track.sql)

```sql
CREATE TABLE IF NOT EXISTS `therax_tfast_track` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cfullname` varchar(250) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL COMMENT 'Họ và tên bệnh nhân',
  `cphone` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL COMMENT 'Số điện thoại liên hệ',
  `cgender` varchar(20) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Giới tính (Nam, Nữ, Khác)',
  `nbirth_year` int(11) DEFAULT NULL COMMENT 'Năm sinh',
  `nheight` int(11) DEFAULT NULL COMMENT 'Chiều cao (cm)',
  `fweight` float(5,1) DEFAULT NULL COMMENT 'Cân nặng (kg)',
  `fbmi` float(4,1) DEFAULT NULL COMMENT 'Chỉ số BMI định hướng',
  `cconditions` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Tiền sử bệnh lý nền đã chọn',
  `cconditions_other` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Bệnh lý nền khác ghi chú thêm',
  `cmedications` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Thuốc hoặc TPCN đang điều trị hàng ngày',
  `callergies` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Tiền sử dị ứng thuốc và thực phẩm',
  `cgoals` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Mục tiêu ưu tiên của bệnh nhân',
  `cobstacle` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Khó khăn lớn nhất khi giảm cân',
  `cnote` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Ghi chú / Lời nhắn cho Bác sĩ',
  `nstatus` tinyint(2) NOT NULL DEFAULT '0' COMMENT 'Trạng thái: 0: Mới, 1: Đã liên hệ, 2: Đã lập bệnh án, 3: Không nghe máy, 4: Hủy',
  `ddate01` datetime NOT NULL COMMENT 'Thời gian bệnh nhân kê khai',
  `ddate02` datetime DEFAULT NULL COMMENT 'Thời gian cập nhật gần nhất',
  PRIMARY KEY (`nid`),
  KEY `idx_phone` (`cphone`),
  KEY `idx_status` (`nstatus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
```

### 3.2. Bảng `therax_tbooking` (Đặt lịch khám CHECK & Gói giảm cân)
- Quản lý các lượt khách đăng ký khám trực tiếp và tư vấn gói:
  - `cfullname`: Họ tên khách hàng
  - `cphone`: Số điện thoại liên hệ
  - `cpackage`: Mã gói (`CHECK`, `GON3`, `GON5`, `GON10`, `MEDICAL`, `KEEP`)
  - `fweight`, `nheight`, `fbmi`: Chỉ số thể trạng đo nhanh từ Calculator
  - `cgoal`: Mục tiêu số kg muốn giảm
  - `caddress`, `cnote`: Địa chỉ / Lời nhắn hẹn giờ khám
  - `nstatus`: Trạng thái xử lý của bộ phận Care Advisor / Bác sĩ tiếp nhận

---

## 4. QUY CHUẨN GIAO DIỆN CMS ADMIN (WORKSPACE RULES)

Đã được bổ sung và chuẩn hóa chính thức trong [AGENTS.md](file:///c:/xampp56/htdocs/therax/AGENTS.md):

1. **Tuyệt đối không dùng terminal / command line (`run_command`):**
   - Mọi thao tác đều thực hiện qua các công cụ đọc/chỉnh sửa file của IDE (`view_file`, `replace_file_content`, `write_to_file`).
2. **Quy chuẩn thanh công cụ `.top-filter` trong các trang danh sách (Listview):**
   - Các nút hành động / thao tác (*"Xóa các mục đã chọn"*, *"Thêm mới"*,...) luôn được căn lề bên **PHẢI** (Right).
   - Các dòng ghi chú, mô tả bảo mật, hướng dẫn người dùng luôn căn lề bên **TRÁI** (Left).
3. **Chuẩn hóa thông điệp chuyên môn y tế:**
   - Tuyệt đối không hiển thị tên bảng CSDL kỹ thuật (ví dụ `therax_tfast_track`, `therax_tbooking`, `nid`,...) lên giao diện người dùng. CMS hướng đến trải nghiệm trực quan, lịch sự cho Bác sĩ và chuyên viên y tế.
4. **Chuẩn hóa Icon thao tác:**
   - Dùng icon chuẩn của Font Awesome 4.7 có sẵn trong Gentelella Admin (`fa-user-md`, `fa-calendar-check-o`, `fa-pencil`, `fa-trash`, `fa-cogs`).
   - Cặp nút hành động tiêu chuẩn ở cột Thao tác: **Cây bút xanh (`fa-pencil`)** và **Thùng rác đỏ (`fa-trash`)**.

---

## 5. DANH MỤC TỆP TIN & THÀNH PHẦN CỐT LÕI TRONG SOURCE CODE

### Frontend (Khách hàng & Bệnh nhân)
| Tệp tin | Đường dẫn | Chức năng |
|:---|:---|:---|
| **`index.php`** | [therax/index.php](file:///c:/xampp56/htdocs/therax/index.php) | Landing Page chính tích hợp CodeIgniter 3, gọi động `base_url()` |
| **`mod_fast_track_modal.php`** | [application/views/modules/mod_fast_track_modal.php](file:///c:/xampp56/htdocs/therax/application/views/modules/mod_fast_track_modal.php) | Form Modal Kê khai tiền sử bệnh nhân 13 trường dữ liệu chuẩn y khoa |
| **`Ajax_actions.php`** | [application/controllers/Ajax_actions.php](file:///c:/xampp56/htdocs/therax/application/controllers/Ajax_actions.php) | Controller tiếp nhận AJAX: `fast_track()` (lưu `tfast_track`) & `booking()` (lưu `tbooking`) |
| **`style.css`** | [css/style.css](file:///c:/xampp56/htdocs/therax/css/style.css) | Toàn bộ CSS phong cách Clean Medical, Responsive Mobile, Pastel color tokens |
| **`main.js`** | [js/main.js](file:///c:/xampp56/htdocs/therax/js/main.js) | Logic Calculator BMI/BMR/TDEE, Refund Simulator, Parallax timeline |

### Backend CMS Admin (Bác sĩ & Quản trị viên)
| Tệp tin | Đường dẫn | Chức năng |
|:---|:---|:---|
| **`Do_fast_track_listview.php`** | [admin/application/controllers/Do_fast_track_listview.php](file:///c:/xampp56/htdocs/therax/admin/application/controllers/Do_fast_track_listview.php) | Controller quản lý danh sách hồ sơ tiền sử bệnh nhân |
| **`Fast_track_model.php`** | [admin/application/models/Fast_track_model.php](file:///c:/xampp56/htdocs/therax/admin/application/models/Fast_track_model.php) | Model kết nối bảng `tfast_track` (`therax_tfast_track`) |
| **`fast_track_listview.php`** | [admin/application/views/fast_track_view/fast_track_listview.php](file:///c:/xampp56/htdocs/therax/admin/application/views/fast_track_view/fast_track_listview.php) | Giao diện danh sách tiền sử, Modal xem chi tiết bệnh án, icon cây bút edit |
| **`booking_listview.php`** | [admin/application/views/booking_view/booking_listview.php](file:///c:/xampp56/htdocs/therax/admin/application/views/booking_view/booking_listview.php) | Giao diện quản lý đặt lịch khám CHECK & Gói, icon cây bút edit |
| **`index.php` (Dashboard)** | [admin/application/views/home_view/index.php](file:///c:/xampp56/htdocs/therax/admin/application/views/home_view/index.php) | Màn hình chính Dashboard quản trị, đồng bộ không border-left |
| **`mod_header.php`** | [admin/application/views/modules/mod_header.php](file:///c:/xampp56/htdocs/therax/admin/application/views/modules/mod_header.php) | Menu Sidebar: Mục *"Quản Lý Tiền Sử BN"* với icon `<i class="fa fa-user-md"></i>` |
| **`ap_view_helper.php`** | [admin/application/helpers/ap_view_helper.php](file:///c:/xampp56/htdocs/therax/admin/application/helpers/ap_view_helper.php) | Khai báo helper truy vấn `Vfast_track_view()` |

### Cơ sở dữ liệu (Database Scripts)
| Tệp tin | Đường dẫn | Chức năng |
|:---|:---|:---|
| **`tao_bang_tfast_track.sql`** | [therax/tao_bang_tfast_track.sql](file:///c:/xampp56/htdocs/therax/tao_bang_tfast_track.sql) | Script tạo bảng độc lập `therax_tfast_track` sạch sẽ, an toàn |
| **`update_fast_track_database.sql`** | [therax/update_fast_track_database.sql](file:///c:/xampp56/htdocs/therax/update_fast_track_database.sql) | Script cập nhật database fast track đang mở trong workspace |
| **`AGENTS.md`** | [therax/AGENTS.md](file:///c:/xampp56/htdocs/therax/AGENTS.md) | File quy chuẩn workspace dành cho AI Agents và các lượt phát triển tiếp theo |

---

## 6. RÀ SOÁT & CHUẨN HÓA TỪ NGỮ QUẢNG CÁO Y TẾ TRUNG TÍNH

Nhằm đảm bảo tuân thủ nghiêm ngặt Luật Quảng cáo y tế và tiêu chuẩn chuyên môn của Qcare, toàn bộ các từ ngữ mang tính khẳng định tuyệt đối (như *"100%"*, *"nguyên nhân gốc rễ"*, *"tận gốc"*, *"an toàn tuyệt đối"*, *"an toàn nhất"*, *"đánh giá chính xác"*...) đã được rà soát và chuẩn hóa:

| Vị trí | Câu từ trước khi sửa (Vi phạm tuyệt đối) | Câu từ sau chuẩn hóa (Y khoa trung tính) | Tệp tin áp dụng |
|:---|:---|:---|:---|
| **Hành trình 4 bước** | *"giải quyết tận gốc nguyên nhân thay vì chỉ giảm cân tạm thời"* | *"tập trung cải thiện các nguyên nhân ảnh hưởng đến cân nặng, thay vì chỉ giảm cân trong thời gian ngắn"* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Bước 1 Lộ trình** | *"Hiểu rõ nguyên nhân gốc rễ vì sao bạn khó giảm cân. Phí khám 500k được khấu trừ 100% vào gói."* | *"Hỗ trợ bạn hiểu rõ các yếu tố ảnh hưởng khiến việc kiểm soát cân nặng gặp khó khăn. Phí khám 500k được khấu trừ toàn bộ vào gói khi đăng ký."* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Quyền lợi khám** | *"100% các buổi khám trực tiếp 1:1 cùng Bác sĩ..."* | *"Đầy đủ các buổi khám trực tiếp 1:1 cùng Bác sĩ chuyên khoa & Chuyên gia Dinh dưỡng theo lộ trình."* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Bảo lưu cam kết** | *"Phác đồ không dùng thuốc vẫn được giữ nguyên 100% điều khoản cam kết..."* | *"Phác đồ không dùng thuốc vẫn được bảo toàn trọn vẹn quyền lợi cam kết hoàn tiền theo kg như đã thỏa thuận."* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Không dùng thuốc** | *"giữ nguyên 100% quyền lợi cam kết hoàn phí"* | *"giữ nguyên trọn vẹn quyền lợi cam kết hoàn phí"* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Thanh slider mô phỏng** | *"Đạt 100% mục tiêu"* | *"Đạt mục tiêu thỏa thuận"* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Modal cam kết P, K, A** | *"Khách hàng đạt 100% mục tiêu thỏa thuận"* / *"hoàn tối đa 100% giá gói"* | *"Khách hàng đạt toàn bộ mục tiêu thỏa thuận"* / *"hoàn tối đa toàn bộ giá gói dịch vụ"* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Khấu trừ phí CHECK** | *"Khấu trừ 100% phí khám vào gói"* (4 vị trí) | *"Khấu trừ toàn bộ phí khám vào gói"* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Đội ngũ chuyên môn** | *"100% Bác sĩ có chứng chỉ hành nghề:..."* | *"Đội ngũ Bác sĩ có chứng chỉ hành nghề:..."* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Bảo mật bệnh nhân** | *"Tuyệt đối không chia sẻ hồ sơ sức khỏe..."* | *"Cam kết không chia sẻ hồ sơ sức khỏe cho bất kỳ bên thứ ba hay nhãn hàng nào."* | [home.php](file:///c:/xampp/htdocs/gon_khoe/application/views/home.php) |
| **Modal Fast-Track** | *"đánh giá chính xác nguyên nhân... an toàn nhất cho bạn"* | *"nhận diện các yếu tố ảnh hưởng đến cân nặng, phòng ngừa tương tác thuốc và xây dựng phác đồ phù hợp cho bạn"* | [mod_fast_track_modal.php](file:///c:/xampp/htdocs/gon_khoe/application/views/modules/mod_fast_track_modal.php) |
| **Gói MEDICAL (CSDL)** | *"Kiểm soát an toàn tuyệt đối:"* | *"Kiểm soát an toàn y khoa:"* | [gon_khoe.sql](file:///c:/xampp/htdocs/gon_khoe/gon_khoe.sql), [gon_khoe_tproducts.sql](file:///c:/xampp/htdocs/gon_khoe/gon_khoe_tproducts.sql) |

---
*Tài liệu tổng hợp toàn diện lịch sử trao đổi, phân tích và triển khai kỹ thuật của dự án Gọn Khoẻ by Qcare.*

