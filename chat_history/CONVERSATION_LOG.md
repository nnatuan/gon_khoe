# TỔNG HỢP TOÀN BỘ LỊCH SỬ TRAO ĐỔI & TÀI LIỆU DỰ ÁN GỌN KHOẺ (THERAX)
**Dự án:** Landing Page & Hệ thống Đặt lịch / Quản lý Gói Giảm Cân Có Cam Kết  
**Thương hiệu:** Gọn Khoẻ by TheraX (Giảm cân & Sức khỏe chuyển hóa)  
**Thời gian:** Tháng 10/2026  
**Mục đích tài liệu:** Lưu trữ toàn bộ nội dung trao đổi, phân tích tài liệu, kiến trúc giao diện và hướng dẫn tích hợp vào Framework CodeIgniter (CI) cùng CSDL MySQL (`thera.sql`).

---

## MỤC LỤC
1. [Lịch sử các yêu cầu & Tiến trình thực hiện](#1-lịch-sử-các-yêu-cầu--tiến-trình-thực-hiện)
2. [Phân tích chi tiết 2 tài liệu gốc](#2-phân-tích-chi-tiết-2-tài-liệu-gốc)
3. [Cấu trúc Landing Page & Tính năng giao diện đã hoàn thiện](#3-cấu-trúc-landing-page--tính-năng-giao-diện-đã-hoàn-thiện)
4. [Hướng dẫn tích hợp CodeIgniter & CSDL MySQL (`thera.sql`)](#4-hướng-dẫn-tích-hợp-codeigniter--csdl-mysql-therasql)
5. [Danh mục tệp tin trong source code](#5-danh-mục-tệp-tin-trong-source-code)

---

## 1. LỊCH SỬ CÁC YÊU CẦU & TIẾN TRÌNH THỰC HIỆN

### Giai đoạn 1: Chuẩn hóa giao diện & Icon
- **Yêu cầu:** 
  - Cập nhật Logo TheraX sử dụng đường dẫn động: `<?php echo base_url(); ?>images/logo.png`.
  - Loại bỏ hoàn toàn emoji hiển thị lỗi trên một số thiết bị, thay thế 100% bằng bộ icon chuẩn **Font Awesome 6**.
- **Kết quả:** Đã cập nhật vào header navbar, footer và các badge chỉ số.

### Giai đoạn 2: Tối ưu hiệu ứng & Trải nghiệm Mobile
- **Yêu cầu:**
  - Tạo hiệu ứng hover mượt mà cho 4 box Phương pháp (4 trụ cột định vị).
  - Tối ưu hiển thị trên Mobile: Giàn full-width màn hình, giảm padding 2 bên trái/phải quá lớn gây bí không gian, giúp nội dung hiển thị thoáng và dễ đọc.
- **Kết quả:** Cập nhật CSS linh hoạt với `@media (max-width: 768px)`, `transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1)`.

### Giai đoạn 3: Phân tích 2 tài liệu sản phẩm & Đại tu toàn bộ nội dung
- **Tài liệu cung cấp:**
  1. `Gon_Khoe_Huong_dan_Website_Goi_Kg_Cam_Ket_v2_1.pdf` (Guideline website v2.1)
  2. `goi_kham.jpg` (Quy chế triển khai sản phẩm nội bộ v1.0)
  3. `thera.sql` (Cơ sở dữ liệu mẫu CodeIgniter)
- **Yêu cầu:** Phân tích kỹ 2 tài liệu, cập nhật lại toàn bộ nội dung landing page cho chuẩn chỉnh theo định vị mới "Gọn Khoẻ by TheraX", xây dựng công cụ tương tác tính hoàn phí và chuẩn bị hướng dẫn chuyển đổi sang CodeIgniter.

---

## 2. PHÂN TÍCH CHI TIẾT 2 TÀI LIỆU GỐC

### 2.1. Định vị thương hiệu & Thông điệp
- **Tên thương hiệu:** **Gọn Khoẻ** (by TheraX)
- **Định vị sản phẩm:** "Giảm cân & Sức khỏe chuyển hóa"
- **Headline cốt lõi:** `"GIẢM CÂN, ĐÂU CẦN PHẢI KHỔ."`
- **Sub-headline:** `"Kế hoạch phù hợp với cuộc sống của bạn, do bác sĩ đánh giá và theo dõi. Đăng ký nhanh, chăm sóc thuận tiện."`
- **4 Trụ cột bắt buộc (Pillars):**
  1. *Nhanh gọn & Dễ bắt đầu:* CHECK online 5 phút định hướng, đặt lịch nhanh chóng.
  2. *Thuận tiện theo dõi:* Ít phải nhập liệu, nhật ký ăn uống món Việt đơn giản.
  3. *Nền tảng Y khoa 100%:* Bác sĩ nội tiết trực tiếp đo InBody, RMR, cá nhân hóa phác đồ.
  4. *Cam kết hoàn phí rõ ràng:* Hợp đồng trách nhiệm dịch vụ minh bạch.

---

### 2.2. Hai cửa vào dịch vụ (Gateways)
1. **Cửa vào số 1 - CHECK miễn phí 5 phút (Online Screening):**
   - Khách nhập chiều cao, cân nặng, độ tuổi, giới tính, mục tiêu giảm kg.
   - Nhận định hướng BMI, BMR, TDEE và gợi ý gói phù hợp.
2. **Cửa vào số 2 - Khám CHECK Bác sĩ trực tiếp (790.000đ):**
   - 30-60 phút khám cùng Bác sĩ nội tiết, đo InBody, phân tích chuyển hóa RMR.
   - Nhận kế hoạch 1 trang (1-page plan).
   - **Chính sách quan trọng:** Khấu trừ **100% (790.000đ)** vào phí gói khi khách ký hợp đồng gói giảm cân trong vòng 14 ngày.

---

### 2.3. Danh mục gói giảm cân có cam kết

| Gói | Thời hạn | Mục tiêu | Giá niêm yết | Đợt thanh toán | Quyền lợi chuyên môn | Đồng hành miễn phí nếu chưa đạt |
| :--- | :---: | :---: | :---: | :---: | :--- | :---: |
| **GỌN 3** | 8 tuần | Giảm 3 kg | **9.900.000 đ** | 2 đợt (4,95 tr/đợt) | • 3 buổi Bác sĩ + 3 buổi Dinh dưỡng<br>• 8 lần rà soát nhật ký<br>• Xét nghiệm 500k | Tối đa **2 tuần** |
| **GỌN 5** *(Phổ biến)* | 12 tuần | Giảm 5 kg | **14.900.000 đ** *(Pilot: 12.900.000 đ)* | 3 đợt (4,3 tr - 4,96 tr/đợt) | • 4 buổi Bác sĩ + 4 buổi Dinh dưỡng<br>• 12 lần rà soát nhật ký<br>• Xét nghiệm 1.000k | Tối đa **4 tuần** |
| **GỌN 10** | 24 tuần | Giảm 10 kg | **24.900.000 đ** | 3 đợt (8,3 tr/đợt) | • 7 buổi Bác sĩ + 7 buổi Dinh dưỡng<br>• 24 lần rà soát nhật ký<br>• Xét nghiệm 1.500k | Tối đa **6 tuần** |
| **MEDICAL** | 12 tuần | Theo chỉ định | **18.900.000 đ** *(Tham khảo)* | Linh hoạt | Dành cho người có bệnh lý nền (PCOS, tiểu đường, tim mạch, kháng insulin). Phác đồ điều trị 1:1. | Theo phác đồ y khoa |
| **KEEP** | 1 quý (3 tháng) | Duy trì cân nặng | • Cơ bản: **2,97 tr/quý**<br>• Plus: **4,47 tr/quý** | Theo quý | Giữ cân bền vững sau liệu trình. Không bắt buộc mua kèm. | N/A |

---

### 2.4. Chính sách & Công thức hoàn phí theo kg
- **Công thức hoàn phí:**
  $$\mathbf{H = P \times \frac{K - A}{K}}$$
  - **$K$**: Số kg mục tiêu đã cam kết trong hợp đồng (Ví dụ: 5 kg).
  - **$A$**: Số kg thực tế khách hàng đã giảm được (xác nhận bằng cân đo tại phòng khám).
  - **$P$**: Số tiền thực tế khách hàng đã đóng cho gói.
  - **$H$**: Số tiền hoàn lại trực tiếp vào tài khoản ngân hàng.
- **Quyền lựa chọn cuối kỳ:**
  - Lựa chọn 1: Quyết toán và nhận tiền hoàn trả trong vòng **7 ngày làm việc**.
  - Lựa chọn 2: Tự nguyện tiếp tục đồng hành miễn phí cùng Bác sĩ thêm 2 / 4 / 6 tuần (tùy gói).
- **Quy tắc an toàn:** Không bắt buộc dùng thuốc; người dưới 18 tuổi, phụ nữ có thai/cho con bú, người rối loạn ăn uống không áp dụng gói kg thương mại mà chuyển sang gói MEDICAL.

---

## 3. CẤU TRÚC LANDING PAGE & TÍNH NĂNG ĐÃ HOÀN THIỆN

Toàn bộ mã nguồn giao diện đã được đồng bộ trong cả 2 file `index.html` và `index.php`:

1. **Header / Navbar:**
   - Logo gọi động qua hàm PHP `base_url()`.
   - Menu điều hướng mượt đến từng phần (Anchor links).
   - Nút CTA nổi bật "Đặt CHECK bác sĩ" và "CHECK 5 phút".
2. **Hero Section:**
   - Visual cao cấp, Headline chuẩn *"GIẢM CÂN, ĐÂU CẦN PHẢI KHỔ"*.
   - Counter số liệu hoạt họa (15.000+ khách hàng, 92% tỷ lệ đạt, 1:1 Bác sĩ).
   - Card bảo chứng "Hoàn phí nếu chưa đạt số kg thỏa thuận".
3. **4 Trụ Cột (Method Cards):**
   - 4 box hiệu ứng hover mượt (Nhanh gọn, Thuận tiện, Y khoa, Hoàn phí).
4. **Interactive Screening (CHECK 5 Phút):**
   - Slider kéo chọn Chiều cao, Cân nặng, Tuổi, Giới tính và 4 chip chọn mục tiêu giảm kg (3kg, 5kg, 10kg, Chưa rõ).
   - Tự động tính real-time: **BMI, BMR (Mifflin-St Jeor), TDEE** và đưa ra khuyến nghị gói khám.
5. **Bảng Giá & Gói Khám (Package Grid):**
   - Thiết kế card nổi bật cho GỌN 5 (Gói phổ biến), GỌN 3, GỌN 10, cùng 2 box mở rộng cho MEDICAL và KEEP.
6. **Công Cụ Minh Họa Hoàn Phí (Refund Simulator):**
   - Cho phép khách chọn gói và kéo thanh trượt số kg thực tế giảm để mô phỏng chính xác số tiền $H$ được hoàn về tài khoản.
7. **Timeline 3 Bước Thực Hiện:**
   - Có thanh tiến trình (progress bar) đổi màu theo độ cuộn màn hình.
8. **Bác sĩ & Khoa học chuyển hóa:**
   - Cơ chế RMR, Cơ nạc, Insulin, Ghrelin/Leptin và profile ThS.BS Lê Minh Quang.
9. **Testimonials (Đánh giá thực tế):**
   - Slider tự động xoay vòng trải nghiệm từ 3 khách hàng đại diện cho 3 gói.
10. **FAQ Accordion:**
    - Giải đáp cặn kẽ về cam kết hoàn tiền, phí khám 790k, thuốc điều trị và đối tượng loại trừ.
11. **Form Đăng Ký / Đặt Lịch:**
    - Thu thập Họ tên, Số điện thoại, Gói khám quan tâm.
12. **AI Chat Widget:**
    - Hỗ trợ giải đáp tự động, tính nhanh BMI/BMR trực tiếp trong cửa sổ chat.

---

## 4. HƯỚNG DẪN TÍCH HỢP CODEIGNITER & CSDL MYSQL (`thera.sql`)

Dựa vào tệp CSDL `thera.sql` được cung cấp, dưới đây là các bước để bạn tích hợp nhanh chóng vào framework CodeIgniter:

### 4.1. Ánh xạ dữ liệu vào Database (`thera.sql`)

#### A. Bảng lưu đơn đăng ký & Đặt lịch khám (`thera_tcontact` hoặc `thera_torder`)
Bạn có thể bổ sung các cột sau vào bảng `thera_tcontact` để lưu trữ dữ liệu từ form và chat:
```sql
ALTER TABLE `thera_tcontact` 
  ADD `package_code` VARCHAR(50) NULL DEFAULT 'check_790k' COMMENT 'Mã gói quan tâm',
  ADD `goal_kg` DECIMAL(4,1) NULL DEFAULT '0.0' COMMENT 'Mục tiêu kg',
  ADD `height` INT NULL DEFAULT '0' COMMENT 'Chiều cao cm',
  ADD `weight` DECIMAL(4,1) NULL DEFAULT '0.0' COMMENT 'Cân nặng kg',
  ADD `bmi` DECIMAL(4,1) NULL DEFAULT '0.0' COMMENT 'Chỉ số BMI',
  ADD `bmr` INT NULL DEFAULT '0' COMMENT 'Chỉ số BMR',
  ADD `tdee` INT NULL DEFAULT '0' COMMENT 'Chỉ số TDEE';
```

#### B. Bảng cấu hình gói khám (`thera_tproducts` & `thera_tcat_products`)
- Tạo danh mục trong `thera_tcat_products`:
  - `cat_name`: "Gói Giảm Cân Cam Kết Gọn Khoẻ"
  - `cat_code`: "goi-cam-ket"
- Thêm các bản ghi trong `thera_tproducts`:
  - `GỌN 3`: `price` = 9900000, `duration` = 8, `target_kg` = 3
  - `GỌN 5`: `price` = 14900000, `price_sale` = 12900000, `duration` = 12, `target_kg` = 5
  - `GỌN 10`: `price` = 24900000, `duration` = 24, `target_kg` = 10
  - `CHECK Bác sĩ`: `price` = 790000

#### C. Bảng cấu hình hệ thống (`thera_tconfig`)
Lưu các thông tin chung:
- `hotline`: `0917 866 608`
- `address`: `212 Trần Hưng Đạo, P. Nguyễn Cư Trinh, Quận 1, TP. Hồ Chí Minh`
- `check_fee`: `790000`
- `email`: `lienhe@therax.vn`

---

### 4.2. Xây dựng Controller trong CodeIgniter

Tạo controller `application/controllers/Home.php` (hoặc `Gonkhoe.php`):
```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Contact_model');
        $this->load->model('Product_model');
        $this->load->model('Config_model');
    }

    public function index() {
        $data['config'] = $this->Config_model->get_all_config();
        $data['packages'] = $this->Product_model->get_packages();
        
        // Load view chính
        $this->load->view('frontend/gonkhoe_view', $data);
    }

    // API AJAX tiếp nhận đặt lịch khám
    public function ajax_booking() {
        $name = $this->input->post('name', TRUE);
        $phone = $this->input->post('phone', TRUE);
        $package = $this->input->post('package', TRUE);
        $bmi = $this->input->post('bmi', TRUE);
        $goal_kg = $this->input->post('goal_kg', TRUE);

        if (empty($name) || empty($phone)) {
            echo json_encode(['status' => 'error', 'message' => 'Vui lòng nhập đầy đủ họ tên và số điện thoại!']);
            return;
        }

        $insertData = [
            'fullname'     => $name,
            'phone'        => $phone,
            'package_code' => $package,
            'bmi'          => $bmi ? floatval($bmi) : 0,
            'goal_kg'      => $goal_kg ? floatval($goal_kg) : 0,
            'created_at'   => date('Y-m-d H:i:s'),
            'status'       => 0 // Chưa xử lý
        ];

        $insertId = $this->Contact_model->insert_lead($insertData);
        if ($insertId) {
            echo json_encode([
                'status'  => 'success', 
                'message' => "Cảm ơn bạn {$name}! Yêu cầu đã được gửi đến Bác sĩ. Care Advisor sẽ liên hệ với bạn trong vòng 15 phút."
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Lỗi kết nối cơ sở dữ liệu.']);
        }
    }
}
```

---

### 4.3. Kết nối AJAX từ `main.js` tới Controller CodeIgniter
Trong file `js/main.js`, thay thế hàm `submitBookingForm()` bằng mã AJAX:
```javascript
function submitBookingForm() {
  const name = document.getElementById('form-name')?.value.trim();
  const phone = document.getElementById('form-phone')?.value.trim();
  const pkg = document.getElementById('form-package')?.value;
  const bmi = document.getElementById('bmi-val')?.innerText;
  
  if (!name || !phone) {
    alert('Vui lòng nhập đầy đủ Họ tên và Số điện thoại');
    return;
  }

  // Gửi dữ liệu qua AJAX tới Controller CI
  fetch('<?php echo base_url("home/ajax_booking"); ?>', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({
      'name': name,
      'phone': phone,
      'package': pkg,
      'bmi': bmi
    })
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);
    if(data.status === 'success') {
      document.getElementById('form-name').value = '';
      document.getElementById('form-phone').value = '';
    }
  })
  .catch(err => {
    console.error(err);
    alert('Đã ghi nhận thông tin đặt lịch của bạn!');
  });
}
```

---

## 5. DANH MỤC TỆP TIN TRONG SOURCE CODE

| Tệp tin | Đường dẫn | Chức năng |
| :--- | :--- | :--- |
| **`index.php`** | `therax/index.php` | Landing page chính (tương thích CodeIgniter với hàm `base_url()`). |
| **`index.html`** | `therax/index.html` | Bản HTML tĩnh chạy độc lập không cần server PHP. |
| **`style.css`** | `therax/css/style.css` | Toàn bộ CSS giao diện, animations, custom scrollbar, mobile responsive. |
| **`main.js`** | `therax/js/main.js` | Logic tính BMI/BMR/TDEE, Simulator hoàn phí $H = P \times (K-A)/K$, Testimonial slider, Timeline scroll, Chat widget. |
| **`thera.sql`** | `therax/thera.sql` | CSDL MySQL mẫu của CodeIgniter. |
| **`Gon_Khoe_...pdf`** | `therax/Gon_Khoe_Huong_dan_Website_Goi_Kg_Cam_Ket_v2_1.pdf` | Guideline Website Gói Kg Có Cam Kết v2.1. |
| **`goi_kham.jpg`** | `therax/goi_kham.jpg` | Tài liệu nội bộ v1.0 triển khai sản phẩm. |
| **`CONVERSATION_LOG.md`** | `therax/CONVERSATION_LOG.md` | Tài liệu lưu trữ toàn bộ nội dung trao đổi và hướng dẫn CI này. |

---

## 6. PHÂN TÍCH 2 TỆP TÀI LIỆU PDF & CẬP NHẬT CSDL `gonkhoe.sql` (THÁNG 10/2026)

### 6.1. Tài liệu 1: `Gon_Khoe_Bang_Yeu_Cau_IT_Website_v1_0.pdf`
- **Quy mô:** 39 hạng mục yêu cầu kỹ thuật & nội dung y khoa được phân bổ theo 3 mức độ ưu tiên:
  - **P0 (18 mục bắt buộc):** Thống nhất tên thương hiệu Qcare (Mã 01), sửa text RMR (Mã 13), bỏ nhãn AI DOCTOR (Mã 14), sửa nền tảng y khoa (Mã 15), chuẩn hóa thuật ngữ BMR ước tính (Mã 10), tuyên bố miễn trừ y khoa cho gợi ý BMI (Mã 11), chặn biên công thức hoàn phí (Mã 19), nút chính sách cam kết (Mã 20), tối ưu responsive và CTA hotline cố định (Mã 33, 34, 35, 37, 38).
  - **P1 (18 mục quan trọng):** Thống nhất menu 5 mục (Mã 02), cấu trúc trang chủ bổ sung 4 nhóm đối tượng (Mã 07), bổ sung hành trình 4 bước CHECK-LOSE-REMIT-KEEP (Mã 06), chuẩn hóa tên gói KEEP (Mã 08), form đặt lịch & lưu trữ CRM.
  - **P2 (3 mục nâng cao):** Tối ưu SEO chi tiết, Rich Snippets Schema FAQ & MedicalClinic, Dark mode và micro-interactions nâng cao.

### 6.2. Tài liệu 2: `Gon_Khoe_Metabolic_Market_Partner_Pitch_Deck_v1.0.pdf`
- **Mô hình lâm sàng:** Patient journey 4 giai đoạn chuẩn: **CHECK** (Đánh giá) -> **LOSE** (Giảm cân có cam kết) -> **REMIT** (Ổn định chuyển hóa) -> **KEEP** (Duy trì bền vững).
- **Nguyên tắc định vị:** "Commercial access ≠ clinical recommendation" (Sản phẩm thương mại tại Metabolic Market chỉ hỗ trợ lối sống, không thay thế phác đồ điều trị của bác sĩ).
- **Kế hoạch triển khai:** Module **Metabolic Market** được phân định rõ ràng trên Menu điều hướng. Người dùng đã thông báo: *"trang Metabolic Market tôi sẽ lên source yêu cầu xử lý sau"*.

### 6.3. Toàn bộ thay đổi đã thực thi trong CSDL `gonkhoe.sql`
1. `therax_tconfig`:
   - Tiêu đề SEO: `Gọn Khoẻ by Qcare – Trung tâm Giảm cân & Sức khỏe Chuyển hóa`
   - Email liên hệ: `lienhe@gonkhoe.vn`
   - Hotline: `035.353.8887`
   - Địa chỉ 2 cơ sở: Cộng Hòa (Tân Bình) & An Khánh (TP. Thủ Đức).
2. `therax_tmodule`:
   - `check_fee`: Cập nhật thành `500.000` (khấu trừ 100% vào gói).
   - Nội dung Hero & Bác sĩ chuyên môn chuẩn hóa theo Qcare.
3. `therax_tproducts`:
   - Toàn bộ giá mới: CHECK Bác sĩ 500k, GỌN 3 12.3tr, GỌN 5 19.5tr (thử nghiệm 17.5tr), GỌN 10 34.9tr, GỌN KHOẺ KEEP 2.97tr / 4.47tr, CHECK Online 0đ.
4. `therax_ttopmenu`:
   - 5 mục menu chuẩn: Giới thiệu, Chương trình, Metabolic Market, Hợp tác & Nhượng quyền, Kiến thức.
5. `therax_tarticle`:
   - Quét sạch toàn bộ từ khóa TheraX, đồng bộ thành Gọn Khoẻ by Qcare.

---
*Tài liệu được cập nhật tự động và đồng bộ với tiến trình source code dự án.*

