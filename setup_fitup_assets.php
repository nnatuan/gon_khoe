<?php
/**
 * Script tạm để copy 2 ảnh phối cảnh minh họa FitUp Gym & FitUp Spa vào thư mục images/
 * Truy cập: http://localhost/gon_khoe/setup_fitup_assets.php (xóa file này sau khi chạy xong)
 */
header('Content-Type: text/html; charset=utf-8');
$files = array(
    'C:/Users/TUAN/.gemini/antigravity/brain/f8b9220a-ca86-4622-804f-98fccae92a95/fitup_gym_demo_1796288195931.jpg' => __DIR__ . '/images/fitup-gym-demo.jpg',
    'C:/Users/TUAN/.gemini/antigravity/brain/f8b9220a-ca86-4622-804f-98fccae92a95/fitup_spa_demo_1796288208151.jpg' => __DIR__ . '/images/fitup-spa-demo.jpg',
);
echo '<h3>Copy ảnh phối cảnh FitUp Pilot</h3><ul>';
foreach ($files as $src => $dst) {
    if (!file_exists($src)) {
        echo '<li style="color:red;">Không tìm thấy nguồn: ' . htmlspecialchars($src) . '</li>';
        continue;
    }
    if (@copy($src, $dst)) {
        echo '<li style="color:green;">Đã copy thành công: <strong>' . htmlspecialchars(basename($dst)) . '</strong></li>';
    } else {
        echo '<li style="color:red;">Lỗi copy tới: ' . htmlspecialchars($dst) . '</li>';
    }
}
echo '</ul><p>Sau khi xong, bạn có thể xóa file <code>setup_fitup_assets.php</code> này.</p>';
