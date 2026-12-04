# Lịch sử xử lý: Fix lỗi Flmngr Directory not writable và đồng bộ cấu hình upload

### Yêu cầu
- Sửa lỗi Flmngr: `Directory is not writable: ./../fileman/Uploads` khi chạy trên hosting.
- Liệt kê danh sách các file và thư mục cần upload lên host để áp dụng sửa cho website hiện tại và tất cả các web khác dùng chung mã nguồn.

### Giải pháp & Thay đổi
- `flmngr/flmngr.php`: Chuyển đường dẫn tương đối sang tuyệt đối (`dirname(__DIR__) . '/fileman/Uploads'`), tự động kiểm tra/tạo thư mục `fileman/Uploads` và `.cache`, tự động gọi `chmod 0777` cho cả 2 thư mục nếu thiếu quyền ghi.
- `rgn_editor/source_editor/config.js`: Sửa gộp plugin `fontawesome,file-manager`; tự động tính toán Base URL động qua `CKEDITOR.basePath` thay vì hardcode domain hay thư mục con, xóa double slash `//fileman/Uploads/`.
- `fileman/Uploads/.cache/.gitkeep`: Tạo sẵn thư mục cache cục bộ để khi zip/FTP không bị bỏ sót thư mục `.cache`.

### Trạng thái / Lưu ý
- Đã hoàn thiện code backend & client.
- Trên Hosting Linux (cPanel/DirectAdmin/VPS): Bắt buộc kiểm tra và cấp quyền ghi **CHMOD 775 hoặc 777** cho thư mục `fileman/Uploads` (kèm thư mục con `.cache`).
