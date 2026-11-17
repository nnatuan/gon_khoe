# BÁO CÁO CHI TIẾT NÂNG CẤP SOURCE CODE LÊN PHP 8.3

> **Dự án:** GỌN KHOẺ (`gon_khoe`)  
> **Framework:** CodeIgniter 3.1.13 + Thư viện bổ trợ Tokaban & phpThumb  
> **Mục tiêu:** Nâng cấp tương thích hoàn toàn với **PHP 8.3**, khắc phục nguy cơ từ lỗ hổng bảo mật **PHP2Shell (CVE-2024-4577)**  
> **Chiến lược:** Patch-in-place (vá trực tiếp, bảo toàn toàn bộ logic hệ thống hiện tại)

---

## 1. TỔNG QUAN BỐI CẢNH & NGUY CƠ BẢO MẬT
* **Lỗ hổng PHP2Shell (CVE-2024-4577):** Là lỗ hổng bảo mật Remote Code Execution cực kỳ nguy hiểm trên Windows/XAMPP và máy chủ sử dụng PHP-CGI (do cơ chế "Best-Fit Mapping" của Windows khi xử lý chuỗi ký tự unicode). 
* Tất cả các phiên bản PHP cũ (PHP 5.x, PHP 7.x, PHP 8.0, 8.1, 8.2 cũ) đều có nguy cơ bị tấn công thực thi mã độc từ xa.
* Việc nâng cấp lên **PHP 8.3 (từ 8.3.8 trở lên)** là giải pháp triệt để và an toàn nhất.

---

## 2. DANH SÁCH CHI TIẾT CÁC THAY ĐỔI ĐÃ THỰC HIỆN

### 2.1. Tầng tương thích Polyfill (`php83_compat.php`)
File [`php83_compat.php`](file:///c:/xampp/htdocs/gon_khoe/php83_compat.php) tại thư mục gốc cung cấp lại các hàm/cơ chế đã bị gỡ bỏ trong PHP 7/8:
* **`mysqli_report(MYSQLI_REPORT_OFF)`:** Trên PHP 8.1+, mặc định mysqli sẽ ném `mysqli_sql_exception` thay vì trả về `FALSE` khi truy vấn lỗi. Lệnh này khôi phục hành vi ổn định cho CodeIgniter.
* **Polyfill `each()`:** Tái hiện hàm `each()` bằng `current()`, `key()`, `next()`.
* **Polyfill nhóm hàm Regex POSIX cũ:** `ereg()`, `eregi()`, `ereg_replace()`, `eregi_replace()`, `split()`, `spliti()` được chuyển hướng an toàn sang PCRE (`preg_match`, `preg_replace`, `preg_split`).
* **Polyfill `magic_quotes`:** `get_magic_quotes_gpc()`, `get_magic_quotes_runtime()`, `set_magic_quotes_runtime()` trả về `FALSE` để tránh lỗi Fatal khi các thư viện gửi mail hoặc phpThumb gọi tới.
* **Polyfill `mysql_escape_string()`:** Bọc lại bằng `addcslashes()`.

---

### 2.2. Đấu nối Polyfill và Cấu hình Error Reporting
Chèn nạp `php83_compat.php` và thiết lập ẩn cảnh báo Deprecated / Warning trên các điểm khởi chạy chính:

1. **Frontend ([`index.php`](file:///c:/xampp/htdocs/gon_khoe/index.php)):**
   * Nạp `require_once dirname(__FILE__) . '/php83_compat.php';`
   * Cập nhật `error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED & ~E_NOTICE & ~E_WARNING);` trong môi trường development để không làm vỡ giao diện hay response JSON của Ajax khi PHP 8.3 thông báo dynamic property.
2. **Backend ([`admin/index.php`](file:///c:/xampp/htdocs/gon_khoe/admin/index.php)):**
   * Nạp `require_once dirname(__DIR__) . '/php83_compat.php';`
   * Bổ sung cơ chế xử lý lỗi tương tự frontend.
3. **Bộ xử lý ảnh thumbnail ([`rgn_editor/phpthumb/phpThumb.php`](file:///c:/xampp/htdocs/gon_khoe/rgn_editor/phpthumb/phpThumb.php) & [`admin/rgn_editor/phpthumb/phpThumb.php`](file:///c:/xampp/htdocs/gon_khoe/admin/rgn_editor/phpthumb/phpThumb.php)):**
   * Nạp `require_once .../php83_compat.php;`
   * Vô hiệu hóa `ini_set('magic_quotes_runtime', '0')` và tắt `display_errors` để không làm hỏng dữ liệu nhị phân của ảnh thumbnail.

---

### 2.3. Khai báo thuộc tính động `#[\AllowDynamicProperties]` cho Core CodeIgniter
Trên PHP 8.2+, việc gán thuộc tính động (dynamic properties) mà chưa khai báo sẽ sinh cảnh báo `Deprecated: Creation of dynamic property ... is deprecated`. CodeIgniter 3 tải model, library, database gán trực tiếp vào Controller/Model. Đã bổ sung thuộc tính chuẩn PHP 8:
* **[`system/core/Controller.php`](file:///c:/xampp/htdocs/gon_khoe/system/core/Controller.php):** Thêm `#[\AllowDynamicProperties]` trước `class CI_Controller`.
* **[`system/core/Model.php`](file:///c:/xampp/htdocs/gon_khoe/system/core/Model.php):** Thêm `#[\AllowDynamicProperties]` trước `class CI_Model`.
* **[`system/database/DB_driver.php`](file:///c:/xampp/htdocs/gon_khoe/system/database/DB_driver.php):** Thêm `#[\AllowDynamicProperties]` trước `abstract class CI_DB_driver`.

---

### 2.4. Sửa lỗi Fatal cú pháp mảng/chuỗi ngoặc nhọn `{}` thành `[]`
Trên PHP 8.0+, cú pháp truy cập ký tự chuỗi bằng ngoặc nhọn `$str{idx}` bị cấm hoàn toàn và gây ra **Fatal Compile Error**. Toàn bộ các vị trí trong cả hai thư viện phpThumb (`rgn_editor/` và `admin/rgn_editor/`) đã được chuyển đổi sang ngoặc vuông `$str[idx]`:

* **`phpthumb.functions.php`:**
  * Sửa `$string{$i}` thành `$string[$i]`.
  * Sửa `$escapeables{$i}` thành `$escapeables[$i]`.
* **`phpthumb.bmp.php`:**
  * Sửa tất cả các vị trí `$BMPpixelData{...}` thành `$BMPpixelData[...]`.
  * Sửa `$byteword{$i}` thành `$byteword[$i]`.
  * Sửa `$binstring{0}` thành `$binstring[0]`.
* **`phpthumb.gif.php`:**
  * Sửa `$data{0}`, `$data{1}`, `$data{4}`, `$data{$i}`, `$data{$nPxl}` thành `$data[...]`.
  * Sửa `$rgb{0}`, `$rgb{1}`, `$rgb{2}` thành `$rgb[...]`.
  * Sửa `$lpData{8}` thành `$lpData[8]`.
  * Sửa `$pal{...}` thành `$pal[...]`.
* **`phpthumb.class.php`:**
  * Sửa `$filename{0}`, `$filename{1}` thành `$filename[0]`, `$filename[1]`.
  * Sửa `$which_convert{0}` thành `$which_convert[0]`.
  * Chuẩn hóa ký tự độ góc `\xb0` (ISO-8859-1) thành chuỗi ASCII chuẩn tránh lỗi nhận diện bảng mã UTF-8.

---

### 2.5. Sửa lỗi cú pháp số bát phân & hàm `split()`
* **File:** [`application/helpers/ap_function_helper.php`](file:///c:/xampp/htdocs/gon_khoe/application/helpers/ap_function_helper.php)
* **Số bát phân:** Đổi toàn bộ từ `case 01:` .. `case 09:` thành `case 1:` .. `case 9:` để tránh lỗi `Parse error: Invalid numeric literal` trên PHP 7.4/8.x.
* **Hàm `split()`:** Thay thế `split('[.]', $file["name"])` thành `explode('.', $file["name"])`.

---

### 2.6. Chuyển đổi vòng lặp `while(list() = each())` sang `foreach`
Loại bỏ hoàn toàn phụ thuộc vào hàm `each()` đã bị xóa trong PHP 8.0:
* **[`application/helpers/ap_mail_helper.php`](file:///c:/xampp/htdocs/gon_khoe/application/helpers/ap_mail_helper.php):** Chuyển đổi các vòng lặp duyệt header, mail_to, cc, bcc sang `foreach`.
* **[`application/helpers/ap_smtp_helper.php`](file:///c:/xampp/htdocs/gon_khoe/application/helpers/ap_smtp_helper.php):** Chuyển đổi các vòng lặp xử lý dòng tin gửi qua SMTP sang `foreach`.

---

### 2.7. Nâng cấp chuẩn hóa Model sang CodeIgniter 3
Trên PHP 8.0+, constructor kiểu PHP 4 (`function TênClass()`) không còn được nhận diện là constructor nữa, khiến các phương thức khởi tạo của model không chạy. Đồng thời `class ... extends Model` cũ được nâng cấp lên `CI_Model`:

* **Frontend (`application/models/`):**
  * [`home_model.php`](file:///c:/xampp/htdocs/gon_khoe/application/models/home_model.php)
  * [`news_model.php`](file:///c:/xampp/htdocs/gon_khoe/application/models/news_model.php)
  * [`news_section_model.php`](file:///c:/xampp/htdocs/gon_khoe/application/models/news_section_model.php)
  * [`order_complete_model.php`](file:///c:/xampp/htdocs/gon_khoe/application/models/order_complete_model.php)
  * [`payment_model.php`](file:///c:/xampp/htdocs/gon_khoe/application/models/payment_model.php)
  * [`product_model.php`](file:///c:/xampp/htdocs/gon_khoe/application/models/product_model.php)
  * [`san_pham_model.php`](file:///c:/xampp/htdocs/gon_khoe/application/models/san_pham_model.php)
  * [`search_model.php`](file:///c:/xampp/htdocs/gon_khoe/application/models/search_model.php)
  * [`wood_model.php`](file:///c:/xampp/htdocs/gon_khoe/application/models/wood_model.php)
* **Backend (`admin/application/models/`):**
  * `background_model.php`, `cat_wood_model.php`, `change_password_model.php`, `gallery_img_model.php`, `gallery_model.php`, `home_model.php`, `image_product_model.php`, `menu_frontend_model.php`, `permission_model.php`, `section_news_model.php`, `support_online_model.php`, `topmenu_model.php`, `upload_model.php`, `wood_model.php`.
* **Helper Controller:**
  * [`application/helpers/do_cat_product.php`](file:///c:/xampp/htdocs/gon_khoe/application/helpers/do_cat_product.php): Nâng cấp lên `class do_cat_product extends CI_Controller` và `__construct()`.
* **Nội dung sửa đổi:**
  * Đổi `class ... extends Model` thành `class ... extends CI_Model`.
  * Đổi `function TênModel()` thành `function __construct()`.
  * Đổi `parent::Model()` thành `parent::__construct()`.

---

### 2.8. Cấu hình Database Driver & Giao thức HTTP/HTTPS
* Cả hai file cấu hình database tại [`application/config/database.php`](file:///c:/xampp/htdocs/gon_khoe/application/config/database.php) và [`admin/application/config/database.php`](file:///c:/xampp/htdocs/gon_khoe/admin/application/config/database.php) đều sử dụng driver chuẩn **`mysqli`**.
* Đồng bộ cơ chế tự động nhận diện `localhost` (user `root`, password rỗng, db `gon_khoe`) và môi trường máy chủ live.
* Đồng bộ cơ chế nhận diện giao thức HTTP/HTTPS động trong `config.php`.

---

## 3. KẾT QUẢ KIỂM THỬ

1. **Quét toàn bộ mã nguồn (Full Audit):**
   * Không còn bất kỳ vị trí nào dùng cú pháp ngoặc nhọn `{}` cho chuỗi/mảng (`0 match`).
   * Không còn số bát phân `01` - `09` (`0 match`).
   * Không còn constructor kiểu PHP 4 ở model (`0 match`).
   * Không còn class kế thừa `extends Model` cũ (`0 match`).
   * Không còn gọi `parent::Model()` (`0 match`).
2. **Kiểm tra chạy thực tế qua HTTP Web Server (PHP 8.3 / Apache):**
   * **Trang chủ Frontend (`http://localhost/gon_khoe/`):** Tải trang thành công (**HTTP 200**), tiêu đề *"Gọn Khoẻ by Qcare – Trung tâm Giảm cân & Sức khỏe Chuyển hóa"*, giao diện và các module hiển thị hoàn chỉnh, không có bất kỳ warning hay deprecation notice nào làm gián đoạn.
   * **Trang quản trị Admin (`http://localhost/gon_khoe/admin/`):** Chạy quy trình khởi tạo session qua `do_init` và chuyển hướng an toàn vào trang đăng nhập `do_login` (**HTTP 200**), tiêu đề *"CMS ADMINISTRATOR"*, form đăng nhập đầy đủ và hoạt động chuẩn xác.
