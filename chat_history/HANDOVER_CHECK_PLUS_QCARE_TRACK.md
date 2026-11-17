# TÀI LIỆU BÀN GIAO & LỊCH SỬ CẬP NHẬT: GỌN KHỎE CHECK PLUS (v1.1)
*(Dùng để gắn ngữ cảnh sang dự án `qcare_track` triển khai đồng bộ tiếp)*

- **Ngày cập nhật:** 02/11/2026
- **Tài liệu gốc tham chiếu:** `Huong_dan_IT_Gon_Khoe_CHECK_Plus_IT_v1_1.pdf` + 11 ảnh yêu cầu & bản mẫu (prototype) của khách hàng trong thư mục `yeu_cau_moi`.
- **Dự án đã hoàn tất:** `c:\xampp\htdocs\gon_khoe`
- **Dự án cần cập nhật tiếp:** `c:\xampp\htdocs\qcare_track`

---

## 1. Tóm tắt yêu cầu cốt lõi từ Khách hàng (Lịch sử Chat & File PDF v1.1)

1. **Hợp nhất 2 công cụ thành 1 điểm truy cập duy nhất (`CHECK Plus`):**
   - Trước đây tồn tại 2 công cụ rời rạc gây trùng lặp và nhầm lẫn:
     1. **Fast Track – Kê khai tiền sử bệnh nhân** (modal trên `gon_khoe` – chỉ mới thu thập thông tin cho bác sĩ, chưa đánh giá gói phù hợp).
     2. **Qcare Fast Track – Chương trình...** (web riêng tại `qcare_track` – có phân loại màu nhưng lại hiển thị thông điệp nguy cơ cao về pháp lý/lâm sàng như *"Bác sĩ phụ trách sẽ thẩm định hồ sơ và ký duyệt đơn thuốc Semaglutide 0.25mg trực tuyến trong vài giờ tới"*, *"Phác đồ đề xuất: Khởi liễu 0.25mg (1.890.000đ / chu kỳ 4 tuần)"*).
   - **Yêu cầu của khách:** Gộp 2 công cụ này lại thành **1 công cụ duy nhất** mang thương hiệu **GỌN KHỎE by Qcare**, đặt tên là:
     - Tên đầy đủ: **`GỌN KHỎE CHECK Plus – Sàng lọc & Hồ sơ sức khỏe`**
     - Tên ngắn trên nút/menu: **`CHECK Plus`**
   - Không tách trang rời rạc gây đứt gãy trải nghiệm; đặt nút **`CHECK Plus`** ngay cạnh **`CHECK 5’`** và **`GÓI DỊCH VỤ`** trên Hero Section và thanh điều hướng.

2. **Chuẩn hóa hành trình 2 tầng (`CHECK 5’` → `CHECK Plus`):**
   - **`CHECK 5’`** (đổi tên từ `CHECK miễn phí 5 phút` / `CHECK 5 PHÚT`): Giữ nguyên công cụ tính nhanh BMI/BMR/TDEE trong 60 giây.
   - Sau khi xem kết quả **`CHECK 5’`**, nếu người dùng đồng ý (tick checkbox), hệ thống truyền dữ liệu đã nhập (`height`, `weight`, `birth_year` quy đổi từ `age`, `gender`, `target_kg`, `name`, `phone`) cùng mã hồ sơ tạm **`patient_intake_id` (`GK-YYYYMMDD-XXXXXX`)** sang **`CHECK Plus`** để không phải nhập lại.

3. **Chuẩn hóa biểu mẫu 6 phần của `CHECK Plus` (theo đúng 6 ảnh chụp bản mẫu của khách):**
   - **Phần 1 – Thông tin cơ bản bệnh nhân:**
     - Họ và tên bệnh nhân (`*`), Số điện thoại liên hệ (`*`), Năm sinh, Giới tính (`Nữ` / `Nam` / `Khác`).
     - Chiều cao (`cm`), Cân nặng (`kg`) — hỗ trợ nhập số thập phân (`.` hoặc `,`), kiểm tra ngưỡng hợp lý (`100–230 cm`, `25–250 kg`).
     - Hộp hiển thị **Chỉ số BMI định hướng** tính tự động theo thời gian thực + phân loại châu Á – Thái Bình Dương (`Thiếu cân < 18.5`, `Bình thường 18.5–22.9`, `Tiền thừa cân 23.0–24.9`, `Thừa cân độ 1 25.0–29.9`, `BMI từ 30 trở lên`).
     - Vòng eo (`cm`), Mục tiêu giảm (`kg`).
     - **Mục tiêu chăm sóc sức khỏe** (4 lựa chọn radio):
       1. `Giảm cân / Giảm mỡ`
       2. `Cải thiện đường huyết, mỡ máu, sức khỏe chuyển hóa`
       3. `Duy trì cân nặng / Giữ kết quả`
       4. `Cần bác sĩ đánh giá và tư vấn`
   - **Phần 2 – Tiền sử bệnh lý nền (14 lựa chọn + 1 nút loại trừ):**
     - `Tiểu đường / Tiền tiểu đường` (`prediabetes_dm`)
     - `Tăng huyết áp` (`hypertension`)
     - `Rối loạn mỡ máu` (`dyslipidemia`)
     - `Gan nhiễm mỡ / Bệnh gan` (`fatty_liver`)
     - `Bệnh tuyến giáp` (`thyroid`)
     - `Buồng trứng đa nang (PCOS)` (`pcos`)
     - `Bệnh tim mạch / Tiền sử đột quỵ` (`cardiovascular`)
     - `Bệnh thận` (`kidney_disease`)
     - `Bệnh dạ dày / Trào ngược` (`gerd`)
     - `Gout / Thoái hóa khớp` (`gout_joint`)
     - `Ngưng thở khi ngủ` (`osa`)
     - `Bệnh ung thư đang điều trị` (`active_cancer`)
     - `Rối loạn ăn uống` (`eating_disorder`)
     - `Đang mang thai / Cho con bú` (`pregnancy_lactation`)
     - `Chưa rõ / cần bác sĩ tư vấn` (`unknown`)
     - **`Không có bệnh nền đã biết`** (`none_known`) — **Loại trừ hai chiều (mutual exclusion):** Chọn mục này sẽ tự động bỏ chọn tất cả bệnh lý trên; ngược lại chọn bất kỳ bệnh lý nào sẽ tự động bỏ chọn mục này.
   - **Phần 3 – Sàng lọc dấu hiệu cảnh báo (Red Flags):**
     - **`Không có dấu hiệu cảnh báo`** (`no_red_flag`) — **Loại trừ hai chiều** với toàn bộ triệu chứng bên dưới.
     - 5 triệu chứng cấp cứu (`RED`):
       1. `Đau ngực mới xuất hiện hoặc dữ dội` (`chest_pain`)
       2. `Yếu liệt đột ngột, méo miệng hoặc khó nói` (`stroke_signs`)
       3. `Khó thở nghiêm trọng` (`severe_dyspnea`)
       4. `Ngất hoặc rối loạn ý thức` (`syncope_altered_mental`)
       5. `Nôn nhiều, mất nước hoặc rối loạn đường huyết nghiêm trọng` (`acute_severe_condition`)
     - 1 triệu chứng cần bác sĩ tư vấn (`ORANGE`):
       6. `Có triệu chứng khác cần bác sĩ tư vấn` (`other_symptom_consult`)
   - **Phần 4 – Thuốc, dị ứng và điều trị trước đây:**
     - `Thuốc hoặc thực phẩm bổ sung đang dùng`
     - `Dị ứng thuốc / Thực phẩm`
     - `Đã từng giảm cân hoặc điều trị bằng phương pháp nào?`
     - `Tiền sử gia đình`
   - **Phần 5 – Lối sống & Xét nghiệm:**
     - `Mức độ vận động` (4 radio: `Ít vận động, ngồi nhiều` / `Tập 1–2 buổi/tuần` / `Tập 3–5 buổi/tuần` / `Tập hầu như mỗi ngày`)
     - `Thời gian ngủ trung bình` (3 radio: `Dưới 6 giờ/đêm` / `6–8 giờ/đêm` / `Trên 8 giờ/đêm`)
     - `Hút thuốc` (`Không` / `Có` / `Đã cai`), `Rượu / Bia` (`Không` / `Thỉnh thoảng` / `Thường xuyên`)
     - `Kết quả xét nghiệm gần đây (nếu có)` + **ô `Ngày xét nghiệm gần nhất`** (Tự động hiển thị và bắt buộc nhập khi người dùng có điền kết quả xét nghiệm).
     - `Thông tin khác muốn bác sĩ biết`
   - **Phần 6 – Kết quả sàng lọc & Gợi ý dịch vụ:**
     - Checkbox đồng ý bắt buộc trước khi xem kết quả hoặc gửi hồ sơ.
     - Nút **`Xem kết quả CHECK Plus`** → Hiển thị thẻ **Kết quả sơ bộ** (Màu phân loại + BMI + Lý do phân loại + Tối đa 2 chương trình được gợi ý để tìm hiểu + Khuyến cáo y khoa).
     - Các nút hành động tách biệt rõ ràng:
       - **`Gửi đến bác sĩ`** (chờ Server API phản hồi thành công mới hiển thị trạng thái **Đã gửi**, mã hồ sơ `GK-...`, thời gian gửi và SLA phản hồi).
       - **`Tìm hiểu các gói dịch vụ`** (cuộn tới bảng gói).
       - **`Sao chép bản tóm tắt hồ sơ`**.
       - **`Xóa thông tin trên thiết bị`** (xóa sạch form + `sessionStorage`).

---

## 2. Quy tắc an toàn y khoa & Phân loại 4 màu (`RED > ORANGE > YELLOW > GREEN`)

### Nguyên tắc bắt buộc (Mục 4 Tài liệu IT v1.1):
- **Không tự động duyệt thuốc:** Tuyệt đối **KHÔNG** hiển thị tự động đủ điều kiện dùng thuốc giảm cân / GLP-1 (`Semaglutide`), không hiển thị liều thuốc hoặc giá thuốc trên màn hình kết quả sàng lọc.
- **Không gắn giá tiền cố định vào kết quả sàng lọc** để tránh xung đột với bảng giá gói trên website.
- **Thiếu dữ liệu (`INCOMPLETE`) $\neq$ Xanh (`GREEN`):** Nếu chưa nhập chiều cao/cân nặng hợp lệ hoặc chưa chọn mục Bệnh nền (Bước 2) / Dấu hiệu cảnh báo (Bước 3), trả về trạng thái `INCOMPLETE` (*"CHƯA ĐỦ DỮ LIỆU – Cần bổ sung thông tin"*), không trả về màu Xanh.

### Thứ tự ưu tiên phân loại:
1. **`RED` (`ĐỎ – Cảnh báo cấp cứu y tế`):**
   - Điều kiện: Chọn bất kỳ dấu hiệu nào trong 5 dấu hiệu cấp cứu ở Bước 3.
   - Hành động: Hiển thị cảnh báo đỏ yêu cầu gọi `115` hoặc đến cơ sở y tế gần nhất; **ẩn toàn bộ gợi ý gói giảm cân thương mại** (`recommended_packages = []`).
2. **`ORANGE` (`CAM – Cần đánh giá bác sĩ trước lựa chọn gói`):**
   - Điều kiện: Có bất kỳ yếu tố nào sau đây:
     - Đang mang thai / cho con bú (`pregnancy_lactation`)
     - Bệnh ung thư đang điều trị (`active_cancer`)
     - Rối loạn ăn uống (`eating_disorder`)
     - Bệnh tim mạch / Tiền sử đột quỵ (`cardiovascular`)
     - Bệnh thận (`kidney_disease`)
     - Ngưng thở khi ngủ (`osa`)
     - Có triệu chứng khác cần bác sĩ tư vấn (`other_symptom_consult`)
     - Tuổi `< 18` hoặc `BMI < 18.5` (khi mục tiêu không phải duy trì)
     - Hoặc có từ **2 bệnh lý nền chuyển hóa trở lên**.
   - Gợi ý tối đa: **`GỌN KHỎE MEDICAL – đánh giá phù hợp`**.
3. **`YELLOW` (`VÀNG – Cần đánh giá chuyển hóa`):**
   - Điều kiện: Không thuộc Đỏ/Cam nhưng có ít nhất 1 trong các yếu tố:
     - Có 1 bệnh lý nền chuyển hóa (`prediabetes_dm`, `hypertension`, `dyslipidemia`, `fatty_liver`, `thyroid`, `pcos`, `gerd`, `gout_joint`, `unknown`)
     - Hoặc `BMI >= 23.0` (hoặc `BMI >= 27.5` / `>= 30.0` khi không kèm bệnh nền phức tạp)
     - Hoặc vòng eo tăng (`Nam >= 90 cm`, `Nữ >= 80 cm`).
   - Gợi ý tối đa **2 chương trình** theo thứ tự ưu tiên:
     - Nếu mục tiêu là cải thiện đường huyết/mỡ máu hoặc có `prediabetes_dm`/`dyslipidemia`/`fatty_liver`/`pcos`: thêm **`REMIT – đánh giá chuyển hóa`**.
     - Nếu `BMI >= 27.5` hoặc `target_kg >= 7`: thêm **`GỌN 10 – chương trình để tìm hiểu`** (ngược lại thêm **`GỌN 3 / GỌN 5 – chương trình để tìm hiểu`**).
     - Nếu `BMI >= 30.0` hoặc mục tiêu `Cần bác sĩ đánh giá và tư vấn`: thêm **`GỌN KHỎE MEDICAL – đánh giá phù hợp`**.
     - Cắt giữ tối đa 2 gói đầu tiên (`slice(0, 2)`).
     - *Ví dụ khớp ảnh mẫu khách hàng:* Cao `150 cm`, Nặng `80 kg` (`BMI = 35.6`), `Không có bệnh nền đã biết`, `Không có dấu hiệu cảnh báo` → Kết quả: **`VÀNG – Cần đánh giá chuyển hóa`**, gợi ý: **`GỌN 10 – chương trình để tìm hiểu`** và **`GỌN KHỎE MEDICAL – đánh giá phù hợp`**.
4. **`GREEN` (`XANH – Chưa phát hiện cảnh báo từ thông tin đã khai`):**
   - Điều kiện: Đã khai đủ thông tin, chọn `Không có bệnh nền đã biết`, `Không có dấu hiệu cảnh báo`, `18.5 <= BMI < 23.0` (hoặc dưới ngưỡng nguy cơ) và vòng eo bình thường.
   - Gợi ý tối đa 2 chương trình: **`GỌN 3 / GỌN 5 – chương trình để tìm hiểu`** và **`GỌN KHỎE KEEP – duy trì kết quả`**.

---

## 3. Cấu trúc Cơ sở dữ liệu đã cập nhật (Database `gon_khoe`)

Toàn bộ script cập nhật CSDL được lưu tại file `c:\xampp\htdocs\gon_khoe\update_check_plus.sql` (và đã tích hợp vào `gon_khoe.sql`):

1. **Bảng `gon_khoe_tfast_track` (Lưu hồ sơ CHECK Plus):**
   - Đã mở rộng thêm các cột:
     - `cintake_id` (`varchar(64)`): Mã hồ sơ hợp nhất `GK-YYYYMMDD-XXXXXX`.
     - `fwaist` (`float(5,1)`), `ctarget_kg` (`varchar(50)`).
     - `cred_flags`, `cpast_treatment`, `cfamily_history`, `clifestyle_json`, `clab_results`, `dlab_date`.
     - `ctriage_color`, `ctriage_reasons`, `crecommended_pkgs`.
     - `cform_version` (`check_plus_v1.1`), `cruleset_version` (`ruleset_v1.0_20261031`), `cconsent_version` (`consent_v1.0_20261031`), `nconsent` (`tinyint(1)`).
     - **3 lớp dữ liệu JSON tách biệt (Mục 6 PDF):**
       - `cpatient_entered_json`: Toàn bộ dữ liệu do bệnh nhân tự khai (các trường bỏ trống ghi nhận rõ là `"unanswered"`).
       - `ccalculated_json`: Chỉ số BMI, phân loại BMI, màu phân loại, lý do, gói gợi ý, phiên bản ruleset, thời điểm tính.
       - `cclinician_verified_json`: Trạng thái chờ bác sĩ xác minh (`pending_clinician_review`).
     - `cutm_source`, `crequest_hash` (chống gửi trùng hồ sơ trong 60 giây).

2. **Bảng `gon_khoe_tcheck_events` (Lưu sự kiện phễu ẩn danh - Không chứa PII):**
   - Lưu các sự kiện: `open`, `start`, `section_complete`, `result_viewed`, `submit_attempt`, `submit_success`, `submit_failure`.

3. **Bảng `gon_khoe_tcheck_rulesets` (Bảng riêng quản lý phiên bản Ruleset 4 màu & gợi ý gói):**
   - Lưu cấu hình JSON cho ngưỡng BMI, vòng eo, danh sách gói gợi ý theo từng `cruleset_version` (`nis_active = 1`).
   - Không can thiệp vào bảng `gon_khoe_tmodule` và `gon_khoe_ttopmenu`.

---

## 4. Danh sách các file đã thay đổi bên dự án `gon_khoe`

1. **`c:\xampp\htdocs\gon_khoe\update_check_plus.sql`** & **`c:\xampp\htdocs\gon_khoe\gon_khoe.sql`**:
   - Script SQL chuẩn hóa bảng `gon_khoe_tfast_track`, `gon_khoe_tcheck_events`, `gon_khoe_tcheck_rulesets`.
2. **`c:\xampp\htdocs\gon_khoe\application\views\modules\mod_header.php`**:
   - Menu điều hướng gồm 5 mục chính cân đối: `Giới thiệu`, `Chương trình`, `Metabolic Market`, `Hợp tác & Nhượng quyền`, `Kiến thức`.
   - Cụm nút hành động bên phải gồm 3 nút chuẩn theo tài liệu nghiệm thu:
     - **`CHECK 5’`** (dẫn cuộn xuống công cụ tính nhanh `#check`).
     - **`CHECK Plus`** (mở popup sàng lọc & hồ sơ sức khỏe 6 phần `openCheckPlusModal()`).
     - **`ĐẶT LỊCH BÁC SĨ`** (cuộn xuống `#dang-ky`).
   - Đã gỡ bỏ hoàn toàn nút dẫn sang `/qcare_track` để tuân thủ triệt để tiêu chí: **"Một điểm truy cập duy nhất, không tạo hai hồ sơ; gỡ/redirect link đến biểu mẫu cũ"**.
   - Cập nhật đồng bộ trên cả Desktop Navbar và Mobile Dropdown Menu.
3. **`c:\xampp\htdocs\gon_khoe\application\views\home.php`**:
   - Đặt 3 nút Hero cạnh nhau: **`CHECK 5’`** — **`CHECK Plus`** — **`GÓI DỊCH VỤ`** (đã viết hoa đồng bộ).
   - Thêm khối chuyển tiếp kèm checkbox đồng ý dưới kết quả `CHECK 5’` để mở `CHECK Plus` có điền sẵn dữ liệu (prefill).
   - Đồng bộ giá khám CHECK Bác sĩ từ CSDL (`window.dbCheckFeeDisp`).
4. **`c:\xampp\htdocs\gon_khoe\js\main.js`**:
   - Quản lý mã `patient_intake_id` (`window.getOrCreatePatientIntakeId()`) và `window.getCheck5State()`.
   - Sửa `submitBookingForm()` chờ kết quả trả về từ Server mới báo thành công.
   - Thay thế toàn bộ giá cứng `790k` / `790.000đ` trong chat widget bằng biến động `window.dbCheckFeeDisp`.
5. **`c:\xampp\htdocs\gon_khoe\application\views\modules\mod_fast_track_modal.php`**:
   - Toàn bộ giao diện 6 phần của **GỌN KHỎE CHECK Plus**, bộ máy tính toán `window.evaluateCheckPlusRules()`, lưu nháp `sessionStorage` tự hết hạn sau 30 phút, nút sao chép tóm tắt, nút xóa dữ liệu thiết bị, và bộ 10 ca kiểm thử lâm sàng `window.runCheckPlusUnitTests()`.
6. **`c:\xampp\htdocs\gon_khoe\application\controllers\Ajax_actions.php`**:
   - Các hàm sạch, không kiểm tra tạo bảng lúc runtime:
     - `get_check_plus_ruleset()`: Đọc cấu hình từ bảng `tcheck_rulesets`.
     - `evaluate_check_plus()`: Đánh giá phân loại 4 màu & gợi ý tối đa 2 gói phía Server.
     - `fast_track()` / `check_plus()`: Kiểm tra consent, chống gửi trùng 60s, lưu 3 lớp JSON vào `tfast_track`, trả về `intake_id` và `submitted_at`.
     - `check_plus_event()`: Ghi log phễu ẩn danh vào `tcheck_events`.
7. **Nâng cấp Module Quản trị CMS Admin (`admin/`)**:
   - **`admin/application/views/modules/mod_header.php`**: Đổi tên menu từ *"Quản Lý Tiền Sử BN"* thành **`Hồ Sơ CHECK Plus`**.
   - **`admin/application/controllers/Do_fast_track_listview.php`**:
     - Thêm bộ lọc: Màu phân loại 4 màu (`cbof_triage_color`), Mã hồ sơ (`txtf_cintake_id`).
     - Thêm thống kê số liệu trực quan: Tổng hồ sơ, Khẩn cấp/Cảnh báo (`RED`/`ORANGE`), Cần ĐG chuyển hóa (`YELLOW`), Nguy cơ thấp (`GREEN`).
     - Thêm API Controller `f_save_doctor_note()`: Cho phép Bác sĩ / Care Advisor nhập nhận định lâm sàng (`cdoctor_note`) và cập nhật trạng thái hồ sơ (`nstatus`) lưu trực tiếp bằng AJAX.
   - **`admin/application/views/fast_track_view/fast_track_listview.php`**:
     - Cập nhật bảng danh sách hiển thị nhãn màu phân loại (`🔴 ĐỎ`, `🟠 CAM`, `🟡 VÀNG`, `🟢 XANH`), mã hồ sơ `GK-...`, dấu hiệu cảnh báo đỏ nổi bật, thể trạng (BMI, Cao, Nặng, Vòng eo).
     - Nâng cấp Modal chi tiết hồ sơ bệnh án 6 phần đầy đủ chuẩn y khoa kèm **Khu vực làm việc lâm sàng của Bác sĩ**: Bác sĩ có thể nhập ghi chú khám, chỉ định xét nghiệm/phác đồ và chuyển trạng thái điều trị có lưu AJAX tức thì.
     - Tích hợp tính năng In bệnh án chuẩn phòng khám Gọn Khỏe.
   - **`admin/application/helpers/ap_view_helper.php`**: Khai báo hàm view `Vfast_track_view()` an toàn.

---

## 5. Hướng dẫn cập nhật tiếp bên dự án `qcare_track`

Khi chuyển sang workspace `c:\xampp\htdocs\qcare_track`, cần thực hiện các hạng mục sau để đồng bộ hoàn toàn với `gon_khoe`:

1. **Loại bỏ hoàn toàn nội dung duyệt thuốc GLP-1 / Semaglutide tự động:**
   - Gỡ bỏ các thông điệp *"Bác sĩ phụ trách sẽ thẩm định hồ sơ và ký duyệt đơn thuốc Semaglutide 0.25mg trực tuyến trong vài giờ tới"*, *"Phác đồ đề xuất: Khởi liều 0.25mg (1.890.000đ / chu kỳ 4 tuần)"*, *"Giao thuốc Cold-Chain..."*.
2. **Đồng bộ thương hiệu & luồng hoạt động:**
   - Phương án A (Khuyên dùng theo Mục 1 PDF - *Một điểm truy cập duy nhất*): Chuyển hướng (Redirect) hoặc nhúng giao diện chuẩn **GỌN KHỎE CHECK Plus (6 phần)** sử dụng chung API/CSDL `gon_khoe_tfast_track` và `gon_khoe_tcheck_rulesets` để mọi hồ sơ từ link cũ `qcare_track` đều đổ về một nguồn dữ liệu duy nhất.
   - Phương án B (Nếu giữ giao diện trang độc lập tại `qcare_track` hoặc trang Quản trị Bác sĩ xem hồ sơ):
     - Cập nhật giao diện form và kết quả tại `qcare_track` khớp 100% với 6 phần của **GỌN KHỎE CHECK Plus** (copy logic từ `mod_fast_track_modal.php` và `Ajax_actions.php`).
     - Nếu `qcare_track` có trang Admin/Bác sĩ tra cứu hồ sơ: cập nhật trang danh sách & chi tiết hồ sơ để đọc các cột mới từ `gon_khoe_tfast_track` (`cintake_id`, `ctriage_color`, `ctriage_reasons`, `crecommended_pkgs`, `cpatient_entered_json`, `ccalculated_json`, `cclinician_verified_json`) và cho phép Bác sĩ cập nhật trạng thái xác minh vào `cclinician_verified_json`.

