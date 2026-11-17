<!-- FOOTER -->
<footer class="border-t border-[#F5EFE6] bg-white py-10 px-4 text-center text-[12px] text-slate-500 leading-relaxed">
  <div class="max-w-[1280px] mx-auto">
    <div class="font-bold text-slate-800 text-[14px] mb-1">Gọn Khoẻ by Qcare – Trung tâm Giảm cân & Sức khỏe Chuyển hóa</div>
    <div class="text-[12px] text-slate-600">Địa chỉ: <?php echo !empty($address) ? $address : 'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM'; ?></div>
    <div class="text-[12px] text-slate-600 mt-0.5">Giờ làm việc: Thứ 2 – Thứ 6 (07:30 – 17:00) | Thứ 7 (07:30 – 12:00) • Hotline: <?php echo !empty($hotline) ? $hotline : '035.353.8887'; ?></div>
    <div class="mt-4 text-[11px] text-slate-400">© <?php echo date('Y'); ?> Gọn Khoẻ by Qcare. All rights reserved. Các cam kết tài chính được quy định rõ trong thỏa thuận dịch vụ.</div>
  </div>
</footer>

<?php
// Lấy cấu hình liên hệ từ controller hoặc fallback query từ tconfig
$cfg_hotline = !empty($hotline) ? $hotline : (function_exists('get_config_byid2') ? (get_config_byid2(12)['cvalue'] ?? '035.353.8887') : '035.353.8887');
$cfg_clean_phone = preg_replace('/[^0-9]/', '', $cfg_hotline);
$cfg_tel = !empty($cfg_clean_phone) ? ('tel:' . $cfg_clean_phone) : 'tel:0353538887';

$cfg_zalo_raw = !empty($zalo) ? $zalo : (function_exists('get_config_byid2') ? (get_config_byid2(17)['cvalue'] ?? '') : '');
if (!empty($cfg_zalo_raw)) {
    if (strpos($cfg_zalo_raw, 'http') === 0) {
        $cfg_zalo = $cfg_zalo_raw;
    } else {
        $cfg_zalo = 'https://zalo.me/' . preg_replace('/[^0-9]/', '', $cfg_zalo_raw);
    }
} else {
    $cfg_zalo = 'https://zalo.me/' . (!empty($cfg_clean_phone) ? $cfg_clean_phone : '0353538887');
}

$cfg_email = !empty($email) ? $email : (function_exists('get_config_byid2') ? (get_config_byid2(1)['cvalue'] ?? 'lienhe@gonkhoe.vn') : 'lienhe@gonkhoe.vn');
?>

<!-- FLOATING CONTACT & SCROLL TOP WIDGET -->
<div id="gx-floating-contact" class="gx-floating-contact">
  <!-- Scroll to Top Button (Nút scroll top phía trên icon liên hệ) -->
  <button id="gx-btn-scroll-top" class="gx-btn-scroll-top" onclick="gxScrollToTop()" title="Lên đầu trang" aria-label="Lên đầu trang">
    <i class="fa-solid fa-arrow-up"></i>
  </button>

  <!-- Droplet items (Xổ hiệu ứng giọt nước ra 3 mục) -->
  <div class="gx-droplet-container">
    <!-- 1. Gửi Email (nid = 1) -->
    <a href="mailto:<?php echo htmlspecialchars($cfg_email); ?>" class="gx-droplet-item gx-item-email" title="Gửi mail" aria-label="Gửi email">
      <span class="gx-droplet-label"><?php echo htmlspecialchars($cfg_email); ?></span>
      <span class="gx-droplet-bubble">
        <i class="fa-solid fa-envelope"></i>
      </span>
    </a>

    <!-- 2. Chat Zalo (nid = 17) -->
    <a href="<?php echo htmlspecialchars($cfg_zalo); ?>" target="_blank" rel="noopener noreferrer" class="gx-droplet-item gx-item-zalo" title="Chat Zalo" aria-label="Chat Zalo">
      <span class="gx-droplet-label">Chat Zalo</span>
      <span class="gx-droplet-bubble">
        <svg viewBox="0 0 48 48" class="gx-zalo-svg" width="22" height="22" fill="currentColor">
          <path d="M24 4C12.95 4 4 12.06 4 22c0 5.46 2.72 10.33 7.08 13.68-.31 2.33-1.63 5.86-3.88 8.1 0 0 6.64-.47 11.45-3.69 1.7.46 3.49.71 5.35.71 11.05 0 20-8.06 20-18S35.05 4 24 4zm-9.33 24.5v-2.22l7.1-8.28h-6.6v-2.5h10.33v2.22l-7.1 8.28h6.6v2.5H14.67zm12.33 0V15.5h2.8v13h-2.8zm8 0V15.5h2.8v10.5h4.2v2.5H35z" fill="#fff"/>
        </svg>
      </span>
    </a>

    <!-- 3. Hotline (nid = 12) -->
    <a href="<?php echo htmlspecialchars($cfg_tel); ?>" class="gx-droplet-item gx-item-hotline" title="Gọi Hotline: <?php echo htmlspecialchars($cfg_hotline); ?>" aria-label="Gọi hotline">
      <span class="gx-droplet-label">Hotline: <?php echo htmlspecialchars($cfg_hotline); ?></span>
      <span class="gx-droplet-bubble">
        <i class="fa-solid fa-phone"></i>
      </span>
    </a>
  </div>

  <!-- Nút Icon Liên Hệ (Người đeo tai nghe) -->
  <button id="gx-contact-toggle" class="gx-contact-toggle" onclick="toggleContactDroplet(event)" title="Liên hệ tư vấn" aria-label="Liên hệ tư vấn">
    <span class="gx-pulse-wave"></span>
    <span class="gx-pulse-wave-2"></span>
    <span class="gx-contact-icon-inner">
      <i class="fa-solid fa-headset gx-icon-headset"></i>
      <i class="fa-solid fa-xmark gx-icon-close"></i>
    </span>
  </button>
</div>

<?php 
  // Load Fast Track Medical History Modal
  $this->load->view('modules/mod_fast_track_modal');
?>
