<?php
   $this->load->view('header');
   $this->load->view('header_end');	
   $this->load->view('modules/mod_header');

   // Dynamic bindings from Database ($packages & $config)
   $p_check   = isset($packages['check-bac-si']) ? $packages['check-bac-si'] : null;
   $p_gon3    = isset($packages['gon-3']) ? $packages['gon-3'] : null;
   $p_gon5    = isset($packages['gon-5']) ? $packages['gon-5'] : null;
   $p_gon10   = isset($packages['gon-10']) ? $packages['gon-10'] : null;
   $p_medical = isset($packages['medical']) ? $packages['medical'] : null;
   $p_keep    = isset($packages['keep']) ? $packages['keep'] : null;

   $check_fee_num  = isset($check_fee) ? $check_fee : ($p_check ? $p_check['fprice'] : 500000);
   $check_fee_disp = number_format($check_fee_num, 0, ',', '.') . 'đ';

   $gon3_price_num  = $p_gon3 ? $p_gon3['fprice'] : 12300000;
   $gon3_price_disp = number_format($gon3_price_num, 0, ',', '.');
   $gon3_per_kg     = number_format(round($gon3_price_num / 3 / 100000, 1) / 10, 2, ',', '.');

   $gon5_price_num  = $p_gon5 ? $p_gon5['fprice'] : 19500000;
   $gon5_price_disp = number_format($gon5_price_num, 0, ',', '.');
   $gon5_per_kg     = number_format(round($gon5_price_num / 5 / 100000, 1) / 10, 2, ',', '.');
   $gon5_sale_num   = ($p_gon5 && !empty($p_gon5['fprice_sale'])) ? $p_gon5['fprice_sale'] : 17500000;
   $gon5_sale_disp  = number_format($gon5_sale_num, 0, ',', '.');

   $gon10_price_num  = $p_gon10 ? $p_gon10['fprice'] : 34900000;
   $gon10_price_disp = number_format($gon10_price_num, 0, ',', '.');
   $gon10_per_kg     = number_format(round($gon10_price_num / 10 / 100000, 1) / 10, 2, ',', '.');

   $medical_price_num  = $p_medical ? $p_medical['fprice'] : 18900000;
   $medical_price_disp = number_format($medical_price_num, 0, ',', '.');

   $keep_price_num  = $p_keep ? $p_keep['fprice'] : 2970000;
   $keep_price_disp = number_format($keep_price_num, 0, ',', '.');

   // Kiểm tra bộ đếm thống kê: ẩn nếu trống hoặc = 0 (không hiển thị 0+ / 0%)
   $clients_num = intval(preg_replace('/[^0-9]/', '', isset($stat_clients) ? $stat_clients : ''));
   $success_num = intval(preg_replace('/[^0-9]/', '', isset($stat_success) ? $stat_success : ''));
   $clients_suf = (isset($stat_clients) && strpos($stat_clients, '+') !== false) ? '+' : '+';
   $success_suf = (isset($stat_success) && strpos($stat_success, '%') !== false) ? '%' : '%';

   // Helper render danh sách quyền lợi từ cdetail CSDL
   if (!function_exists('gx_render_features')) {
       function gx_render_features($detail_text) {
           if (empty($detail_text)) {
               return '<p class="text-slate-400 italic text-[13px]">Thông tin đang cập nhật</p>';
           }
           $detail_text = trim($detail_text);
           if (strpos($detail_text, '<') !== false && strpos($detail_text, '>') !== false) {
               $detail_text = preg_replace('/(<i[^>]*fa-syringe[^>]*><\/i>\s*){2,}/i', '<i aria-hidden="true" class="fa fa-syringe text-amber-600"></i> ', $detail_text);
               return $detail_text;
           }
           $lines = explode("\n", str_replace("\r", "", $detail_text));
           $html = '';
           foreach ($lines as $line) {
               $line = trim($line);
               if (empty($line)) continue;
               $parts = explode("|", $line);
               if (count($parts) === 1) {
                   $icon = 'fa-solid fa-check'; $bold = ''; $text = $parts[0]; $flag = '';
               } else {
                   $icon = !empty($parts[0]) ? trim($parts[0]) : 'fa-solid fa-check';
                   if (strpos($icon, 'fa-') === 0 && strpos($icon, 'fa-solid') === false && strpos($icon, 'fa-regular') === false) {
                       $icon = 'fa-solid ' . $icon;
                   }
                   $bold = isset($parts[1]) ? trim($parts[1]) : '';
                   $text = isset($parts[2]) ? trim($parts[2]) : '';
                   $flag = isset($parts[3]) ? trim($parts[3]) : '';
               }
               $is_highlight = ($flag === 'highlight' || (!empty($bold) && strpos($bold, 'Đồng hành') !== false) || (!empty($text) && strpos($text, 'Đồng hành') !== false));
               $row_class = $is_highlight ? 'flex items-center gap-2.5 text-[#0E3B54] font-bold' : 'flex items-center gap-2.5';
               $html .= '<div class="' . $row_class . '"><i class="' . $icon . ' text-[#75A015]"></i> ';
               if (!empty($bold)) $html .= '<strong>' . htmlspecialchars($bold) . '</strong> ';
               if (!empty($text)) $html .= htmlspecialchars($text);
               $html .= '</div>';
           }
           return !empty($html) ? $html : '<p class="text-slate-400 italic text-[13px]">Thông tin đang cập nhật</p>';
       }
   }
?>

<style>
.package-features p, .package-features li {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 10px;
  line-height: 1.45;
}
.package-features p:last-child, .package-features li:last-child { margin-bottom: 0; }
.package-features ul { list-style: none; padding: 0; margin: 0; }
.package-features i { color: #75A015; font-size: 15px; width: 18px; text-align: center; flex-shrink: 0; }
.package-features .highlight,
.package-features p[class*="text-[#0D9488]"],
.package-features p[class*="text-[#0E3B54]"],
.package-features li[class*="text-[#0D9488]"],
.package-features li[class*="text-[#0E3B54]"] {
  color: #0E3B54 !important;
  font-weight: 700 !important;
}
</style>

<!-- SCRIPT TRUYỀN DỮ LIỆU CSDL ĐỘNG VÀO JS SIMULATOR -->
<script>
  window.dbCheckFeeNum = <?php echo intval($check_fee_num); ?>;
  window.dbCheckFeeDisp = '<?php echo addslashes($check_fee_disp); ?>';
  window.dbPackagesConfig = {
    'gon3': { name: '<?php echo $p_gon3 ? addslashes($p_gon3['cproducts']) : "GỌN 3"; ?>', k: 3, p: <?php echo $gon3_price_num; ?>, duration: '8 tuần' },
    'gon5': { name: '<?php echo $p_gon5 ? addslashes($p_gon5['cproducts']) : "GỌN 5"; ?>', k: 5, p: <?php echo $gon5_price_num; ?>, duration: '12 tuần' },
    'gon5_pilot': { name: 'GỌN 5 (Pilot)', k: 5, p: <?php echo $gon5_sale_num; ?>, duration: '12 tuần' },
    'gon10': { name: '<?php echo $p_gon10 ? addslashes($p_gon10['cproducts']) : "GỌN 10"; ?>', k: 10, p: <?php echo $gon10_price_num; ?>, duration: '24 tuần' }
  };
</script>

<!-- ====================================================================== -->
<!-- KHỐI 01: GIẢM CÂN, ĐÂU CẦN PHẢI KHỔ (GIỮ NGUYÊN BỐ CỤC HERO HIỆN CÓ)   -->
<!-- ====================================================================== -->
<section id="gioi-thieu" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 pt-4 sm:pt-6 md:pt-8 pb-8 sm:pb-12">
  <div class="hero-grid grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10 items-center bg-white rounded-2xl sm:rounded-3xl md:rounded-[32px] soft-shadow border border-[#F5EFE6] p-4 sm:p-6 md:p-10 overflow-hidden">
    <div class="reveal">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F2F9DE] text-[#4A6B0A] text-[11px] sm:text-[12px] font-bold border border-[#A2CF27]/30">
        <span class="w-4 h-4 rounded-full bg-[#A2CF27] text-[#0E3B54] grid place-items-center text-[9px]"><i class="fa-solid fa-user-doctor"></i></span>
        Định vị chuẩn Y khoa • Cam kết hoàn phí theo kg
      </div>
      
      <h1 class="mt-4 sm:mt-5 text-[34px] sm:text-[46px] md:text-[54px] leading-[1.2] font-extrabold tracking-tight text-slate-900">
        <?php echo !empty($hero_title) ? $hero_title : 'GIẢM CÂN,<br><span class="text-[#0E3B54]">ĐÂU CẦN PHẢI KHỔ.</span>'; ?>
      </h1>
      
      <div class="mt-2 text-[15px] sm:text-[17px] font-semibold text-[#0E3B54]">
        <?php echo !empty($hero_sub) ? $hero_sub : 'Giảm cân &amp; Sức khỏe chuyển hóa'; ?>
      </div>

      <p class="mt-3 sm:mt-4 text-[14px] sm:text-[15px] leading-[1.65] text-slate-600 max-w-[520px]">
        <?php echo !empty($hero_desc) ? $hero_desc : 'Kế hoạch phù hợp với cuộc sống của bạn, do bác sĩ nội tiết đánh giá và theo dõi. Đăng ký nhanh, chăm sóc thuận tiện, cam kết hoàn phí nếu chưa đạt mục tiêu.'; ?>
      </p>

      <?php if ($clients_num > 0 || $success_num > 0 || !empty($stat_doctor)): ?>
      <div class="stagger-group mt-6 sm:mt-7 grid grid-cols-3 gap-2 sm:gap-3">
        <?php if ($clients_num > 0): ?>
        <div class="stagger-item bg-[#FFFBF5] border border-[#F5EFE6] rounded-xl sm:rounded-[20px] p-2.5 sm:p-4 text-center sm:text-left">
          <div class="text-[18px] sm:text-[22px] font-extrabold text-slate-800"><?php echo number_format($clients_num, 0, ',', '.') . $clients_suf; ?></div>
          <div class="text-[10px] sm:text-[11px] text-slate-500 leading-tight mt-0.5">Khách hàng đồng hành</div>
        </div>
        <?php endif; ?>
        <?php if ($success_num > 0): ?>
        <div class="stagger-item bg-[#FFFBF5] border border-[#F5EFE6] rounded-xl sm:rounded-[20px] p-2.5 sm:p-4 text-center sm:text-left">
          <div class="text-[18px] sm:text-[22px] font-extrabold text-[#0E3B54]"><?php echo $success_num . $success_suf; ?></div>
          <div class="text-[10px] sm:text-[11px] text-slate-500 leading-tight mt-0.5">Tỷ lệ đạt mục tiêu</div>
        </div>
        <?php endif; ?>
        <?php if (!empty($stat_doctor)): ?>
        <div class="stagger-item bg-[#FFFBF5] border border-[#F5EFE6] rounded-xl sm:rounded-[20px] p-2.5 sm:p-4 text-center sm:text-left">
          <div class="text-[18px] sm:text-[22px] font-extrabold text-slate-800"><?php echo htmlspecialchars($stat_doctor); ?></div>
          <div class="text-[10px] sm:text-[11px] text-slate-500 leading-tight mt-0.5">Bác sĩ đồng hành</div>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <div class="mt-6 sm:mt-8 flex flex-wrap sm:flex-nowrap items-center gap-2.5 sm:gap-3">
        <a href="<?php echo base_url(); ?>check?variant=quick" class="w-full sm:w-auto h-12 px-5 sm:px-6 rounded-full bg-[#A2CF27] text-[#0E3B54] font-extrabold flex items-center justify-center gap-2 hover:bg-[#8FB922] transition text-[14px] shadow-md whitespace-nowrap">
          CHECK 5 phút <i class="fa-solid fa-arrow-right text-[12px]"></i>
        </a>
        <a href="<?php echo base_url(); ?>check?variant=plus" class="w-full sm:w-auto h-12 px-5 sm:px-6 rounded-full bg-[#0E3B54] text-white font-extrabold flex items-center justify-center gap-2 hover:bg-[#144d6d] transition text-[14px] shadow-md whitespace-nowrap">
          <i class="fa-solid fa-kit-medical text-[#A2CF27] text-[13px]"></i> CHECK Plus
        </a>
        <a href="#cac-goi" class="w-full sm:w-auto h-12 px-5 sm:px-6 rounded-full border border-slate-300 text-slate-700 font-bold uppercase flex items-center justify-center hover:border-[#A2CF27] hover:bg-[#F2F9DE] transition text-[14px] whitespace-nowrap">
          GÓI DỊCH VỤ
        </a>
      </div>

      <div class="mt-6 sm:mt-8 flex flex-wrap items-center gap-x-3 gap-y-2 text-[11px] sm:text-[12px] text-slate-600">
        <span class="flex items-center gap-1.5"><span class="px-2 py-0.5 rounded-full bg-[#F2F9DE] text-[#4A6B0A] font-bold text-[10px]">01</span> CHECK định hướng</span> 
        <span class="hidden sm:inline-block w-4 h-[1px] bg-[#E8DDD0]"></span> 
        <span class="flex items-center gap-1.5"><span class="px-2 py-0.5 rounded-full bg-[#F5EFE6] font-bold text-[10px]">02</span> Bác sĩ xác nhận &amp; Ký cam kết</span> 
        <span class="hidden sm:inline-block w-4 h-[1px] bg-[#E8DDD0]"></span> 
        <span class="flex items-center gap-1.5"><span class="px-2 py-0.5 rounded-full bg-[#F5EFE6] font-bold text-[10px]">03</span> Theo dõi &amp; Hoàn phí theo kg</span>
      </div>
    </div>
    
    <div class="relative rounded-2xl sm:rounded-3xl md:rounded-[32px] overflow-hidden bg-[#F5EFE6] h-[320px] sm:h-[420px] md:h-[580px]">
      <?php echo gx_render_image('images/main.webp', 'Trung tâm Gọn Khoẻ by Qcare – Giảm cân và Sức khỏe chuyển hóa', 'absolute inset-0 w-full h-[120%] object-cover -top-[10%] will-change-transform', 'id="hero-image"'); ?>
      <div class="absolute bottom-3 left-3 right-3 sm:bottom-6 sm:left-6 sm:right-6 bg-white/95 backdrop-blur-sm rounded-xl sm:rounded-[20px] p-3.5 sm:p-4 soft-shadow flex items-center justify-between border border-[#F5EFE6]">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-[#F2F9DE] text-[#55780D] grid place-items-center text-[18px] shrink-0">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <div>
            <div class="text-[11px] text-slate-500">Gói GỌN 5 • Cam kết trách nhiệm</div>
            <div class="font-bold text-[13px] sm:text-[14px] text-slate-800">Hoàn phí nếu chưa đạt số kg thỏa thuận</div>
          </div>
        </div>
        <div class="w-2.5 h-2.5 rounded-full bg-[#22C55E] animate-pulse shrink-0"></div>
      </div>
    </div>
  </div>
  
  <div class="mt-4 sm:mt-6 flex flex-wrap gap-2 sm:gap-3 justify-center text-[10px] sm:text-[11px] text-slate-600">
    <span class="px-3 py-1.5 rounded-full bg-white border border-[#E8DDD0] flex items-center gap-1.5"><i class="fa-solid fa-circle-check text-[#75A015]"></i> Tiêu chuẩn Y khoa Chuyển hóa</span>
    <span class="px-3 py-1.5 rounded-full bg-white border border-[#E8DDD0] flex items-center gap-1.5"><i class="fa-solid fa-receipt text-[#75A015]"></i> Khấu trừ toàn bộ phí khám vào gói</span>
    <span class="px-3 py-1.5 rounded-full bg-white border border-[#E8DDD0] flex items-center gap-1.5"><i class="fa-solid fa-scale-balanced text-[#75A015]"></i> Hoàn tiền minh bạch theo số kg</span>
    <span class="px-3 py-1.5 rounded-full bg-white border border-[#E8DDD0] flex items-center gap-1.5"><i class="fa-solid fa-lock text-[#75A015]"></i> Bảo mật hồ sơ y tế</span>
  </div>
</section>

<!-- ====================================================================== -->
<!-- KHỐI 02: GIẢM CÂN CÓ CAM KẾT (GIỮ NGUYÊN BỐ CỤC, GIÁ & QUY TẮC HIỆN CÓ)-->
<!-- ====================================================================== -->
<section id="cac-goi" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-8 sm:py-12 relative">
  <span id="chuong-trinh" class="absolute -top-20"></span>
  <div class="text-center max-w-[720px] mx-auto mb-10">
    <div class="inline-block px-3 py-1 rounded-full bg-[#F2F9DE] text-[#4A6B0A] text-[11px] font-bold uppercase tracking-wider mb-2 border border-[#A2CF27]/30">Bảng giá &amp; Quyền lợi minh bạch</div>
    <h2 class="text-[19px] min-[360px]:text-[21px] min-[400px]:text-[24px] sm:text-[34px] font-extrabold text-slate-900 tracking-tight whitespace-nowrap">Các gói giảm cân có cam kết</h2>
    <p class="mt-2 text-[13px] sm:text-[14px] text-slate-600">Mỗi gói gắn liền với thời hạn, số buổi bác sĩ trực tiếp, xét nghiệm và chính sách hoàn phí nếu chưa đạt mục tiêu kg thỏa thuận.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6 items-stretch">
    <!-- GÓI GỌN 3 -->
    <div class="package-card p-5 sm:p-7 flex flex-col justify-between">
      <div>
        <div class="flex justify-between items-start">
          <div>
            <span class="text-[12px] font-bold text-slate-400 uppercase tracking-wider"><?php echo ($p_gon3 && !empty($p_gon3['ctag'])) ? $p_gon3['ctag'] : 'Lộ trình ngắn'; ?></span>
            <h3 class="text-[24px] font-extrabold text-slate-900 mt-0.5"><?php echo ($p_gon3 && !empty($p_gon3['cproducts'])) ? $p_gon3['cproducts'] : 'GỌN 3'; ?></h3>
          </div>
          <span class="px-3 py-1 rounded-full bg-[#F5EFE6] text-[12px] font-bold text-slate-700"><?php echo ($p_gon3 && !empty($p_gon3['cgioi_thieu'])) ? $p_gon3['cgioi_thieu'] : '8 tuần'; ?></span>
        </div>
        <div class="mt-4 pb-4 border-b border-slate-100">
          <div class="text-[28px] font-black text-slate-900 whitespace-nowrap"><?php echo $gon3_price_disp; ?> <span class="text-[14px] font-normal text-slate-500">đ</span></div>
          <div class="text-[12px] text-slate-500 mt-0.5"><?php echo ($p_gon3 && !empty($p_gon3['cdescription'])) ? $p_gon3['cdescription'] : ('Quy đổi ~' . $gon3_per_kg . ' triệu/kg • Đóng 2 đợt'); ?></div>
        </div>
        <div class="package-features mt-5 space-y-2.5 text-[13px] text-slate-700">
          <?php echo gx_render_features($p_gon3 ? $p_gon3['cdetail'] : ''); ?>
        </div>
      </div>
      <div class="mt-6 pt-4 border-t border-slate-100">
        <a href="<?php echo base_url(); ?>chuong-trinh#dat-lich" class="w-full h-11 rounded-full border-2 border-[#0E3B54] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center hover:bg-[#A2CF27] hover:border-[#A2CF27] hover:text-[#0E3B54] transition shadow-sm">Trao đổi với Gọn Khỏe</a>
      </div>
    </div>

    <!-- GÓI GỌN 5 (NỔI BẬT) -->
    <div class="package-card popular p-5 sm:p-7 flex flex-col justify-between relative bg-gradient-to-b from-white to-[#F2F9DE]/30">
      <?php if ((isset($p_gon5['nphobien']) && $p_gon5['nphobien'] == 1) || !empty($p_gon5['nspecial_products']) || !empty($p_gon5['cnote'])): ?>
      <div class="package-badge-popular"><i class="fa-solid fa-star mr-1"></i> <?php echo !empty($p_gon5['cnote']) ? $p_gon5['cnote'] : 'Gói phổ biến nhất'; ?></div>
      <?php endif; ?>
      <div>
        <div class="flex justify-between items-start mt-2">
          <div>
            <span class="text-[12px] font-bold text-[#0E3B54] uppercase tracking-wider"><?php echo ($p_gon5 && !empty($p_gon5['ctag'])) ? $p_gon5['ctag'] : 'Lộ trình chuẩn'; ?></span>
            <h3 class="text-[26px] font-extrabold text-slate-900 mt-0.5"><?php echo ($p_gon5 && !empty($p_gon5['cproducts'])) ? $p_gon5['cproducts'] : 'GỌN 5'; ?></h3>
          </div>
          <span class="px-3 py-1 rounded-full bg-[#A2CF27] text-[#0E3B54] text-[12px] font-bold"><?php echo ($p_gon5 && !empty($p_gon5['cgioi_thieu'])) ? $p_gon5['cgioi_thieu'] : '12 tuần'; ?></span>
        </div>
        <div class="mt-4 pb-4 border-b border-[#EBF3F7]">
          <div class="flex items-baseline gap-2">
            <span class="text-[30px] font-black text-[#0E3B54] whitespace-nowrap"><?php echo $gon5_price_disp; ?> <span class="text-[14px] font-normal">đ</span></span>
          </div>
          <div class="text-[12px] text-slate-500 mt-0.5"><?php echo ($p_gon5 && !empty($p_gon5['cdescription'])) ? $p_gon5['cdescription'] : ('Quy đổi ~' . $gon5_per_kg . ' triệu/kg • Đóng 3 đợt linh hoạt'); ?></div>
          <?php if (!empty($gon5_sale_disp) && $gon5_sale_num < $gon5_price_num): ?>
          <div class="mt-1 text-[11px] text-amber-700 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200 inline-block">
            <i class="fa-solid fa-tag mr-1"></i> Giá thử nghiệm Pilot: <strong><?php echo $gon5_sale_disp; ?>&nbsp;đ</strong> (Đóng 3 đợt linh hoạt)
          </div>
          <?php endif; ?>
        </div>
        <div class="package-features mt-5 space-y-2.5 text-[13px] text-slate-700">
          <?php echo gx_render_features($p_gon5 ? $p_gon5['cdetail'] : ''); ?>
        </div>
      </div>
      <div class="mt-6 pt-4 border-t border-[#EBF3F7]">
        <a href="<?php echo base_url(); ?>chuong-trinh#dat-lich" class="w-full h-11 rounded-full bg-[#A2CF27] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center hover:bg-[#8FB922] transition shadow-md">Trao đổi với Gọn Khỏe</a>
      </div>
    </div>

    <!-- GÓI GỌN 10 -->
    <div class="package-card p-5 sm:p-7 flex flex-col justify-between">
      <div>
        <div class="flex justify-between items-start">
          <div>
            <span class="text-[12px] font-bold text-slate-400 uppercase tracking-wider"><?php echo ($p_gon10 && !empty($p_gon10['ctag'])) ? $p_gon10['ctag'] : 'Lộ trình chuyên sâu'; ?></span>
            <h3 class="text-[24px] font-extrabold text-slate-900 mt-0.5"><?php echo ($p_gon10 && !empty($p_gon10['cproducts'])) ? $p_gon10['cproducts'] : 'GỌN 10'; ?></h3>
          </div>
          <span class="px-3 py-1 rounded-full bg-[#F5EFE6] text-[12px] font-bold text-slate-700"><?php echo ($p_gon10 && !empty($p_gon10['cgioi_thieu'])) ? $p_gon10['cgioi_thieu'] : '24 tuần'; ?></span>
        </div>
        <div class="mt-4 pb-4 border-b border-slate-100">
          <div class="text-[28px] font-black text-slate-900 whitespace-nowrap"><?php echo $gon10_price_disp; ?> <span class="text-[14px] font-normal text-slate-500">đ</span></div>
          <div class="text-[12px] text-slate-500 mt-0.5"><?php echo ($p_gon10 && !empty($p_gon10['cdescription'])) ? $p_gon10['cdescription'] : ('Quy đổi ~' . $gon10_per_kg . ' triệu/kg • Đóng 3 đợt'); ?></div>
        </div>
        <div class="package-features mt-5 space-y-2.5 text-[13px] text-slate-700">
          <?php echo gx_render_features($p_gon10 ? $p_gon10['cdetail'] : ''); ?>
        </div>
      </div>
      <div class="mt-6 pt-4 border-t border-slate-100">
        <a href="<?php echo base_url(); ?>chuong-trinh#dat-lich" class="w-full h-11 rounded-full border-2 border-[#0E3B54] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center hover:bg-[#A2CF27] hover:border-[#A2CF27] hover:text-[#0E3B54] transition shadow-sm">Trao đổi với Gọn Khỏe</a>
      </div>
    </div>
  </div>

  <!-- GÓI KEEP & GÓI MEDICAL (CHỌN TRỰC TIẾP) -->
  <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div>
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold"><?php echo ($p_keep && !empty($p_keep['ctag'])) ? $p_keep['ctag'] : 'Duy trì vóc dáng'; ?></span>
          <h4 class="font-bold text-[16px] text-slate-800"><?php echo $p_keep ? $p_keep['cproducts'] : 'KEEP'; ?> (<?php echo ($p_keep && !empty($p_keep['cgioi_thieu'])) ? $p_keep['cgioi_thieu'] : '3 tháng/quý'; ?>)</h4>
        </div>
        <p class="text-[12px] text-slate-600 mt-1"><?php echo $p_keep ? $p_keep['cdescription'] : 'Duy trì thói quen và giữ cân bền vững, có thể tham gia trực tiếp. Không bắt buộc mua kèm hoặc trừ tự động.'; ?></p>
        <div class="text-[13px] font-bold text-slate-800 mt-1.5"><?php echo ($p_keep && !empty($p_keep['cnote'])) ? $p_keep['cnote'] : ('Cơ bản: ' . $keep_price_disp . ' đ/quý • Plus: 4.470.000 đ/quý'); ?></div>
      </div>
      <a href="<?php echo base_url(); ?>chuong-trinh#keep" class="h-9 px-5 rounded-full border border-slate-300 text-[12px] font-semibold flex items-center justify-center hover:bg-slate-50 transition whitespace-nowrap">Xem chi tiết</a>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div>
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[11px] font-bold"><?php echo ($p_medical && !empty($p_medical['ctag'])) ? $p_medical['ctag'] : 'Lộ trình riêng'; ?></span>
          <h4 class="font-bold text-[16px] text-slate-800"><?php echo $p_medical ? $p_medical['cproducts'] : 'MEDICAL / REMIT'; ?> (<?php echo ($p_medical && !empty($p_medical['cgioi_thieu'])) ? $p_medical['cgioi_thieu'] : '12 tuần'; ?>)</h4>
        </div>
        <p class="text-[12px] text-slate-600 mt-1"><?php echo $p_medical ? $p_medical['cdescription'] : 'Dành cho người có bệnh lý nền hoặc nhu cầu quản lý sức khỏe chuyển hóa theo đánh giá trực tiếp của bác sĩ.'; ?></p>
        <div class="text-[13px] font-bold text-slate-800 mt-1.5">Phí tham khảo: <?php echo $medical_price_disp; ?>&nbsp;đ</div>
      </div>
      <a href="<?php echo base_url(); ?>chuong-trinh#remit" class="h-9 px-5 rounded-full border border-slate-300 text-[12px] font-semibold flex items-center justify-center hover:bg-slate-50 transition whitespace-nowrap">Xem chi tiết</a>
    </div>
  </div>

  <!-- CAM KẾT & CÔNG CỤ MINH HỌA HOÀN PHÍ -->
  <div id="cam-ket" class="mt-8 bg-gradient-to-br from-[#1E293B] to-[#0F172A] rounded-2xl sm:rounded-3xl md:rounded-[32px] p-5 sm:p-8 md:p-12 text-white overflow-hidden shadow-xl">
    <div class="grid lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-6">
        <div class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#A3D129] text-[11px] font-bold uppercase tracking-wider mb-3">Minh bạch tài chính</div>
        <h3 class="text-[26px] sm:text-[34px] font-extrabold leading-tight">Cam kết hoàn phí theo kg chưa đạt</h3>
        <p class="mt-3 text-[14px] text-slate-300 leading-relaxed">
          Cam kết là bằng chứng về trách nhiệm dịch vụ y khoa. Nếu hết thời hạn thỏa thuận mà bạn chưa đạt đủ số kg đã ký (áp dụng cho GỌN 3, GỌN 5, GỌN 10), Gọn Khoẻ hoàn lại phí tương ứng theo công thức minh bạch:
        </p>
        <div class="mt-5 bg-white/10 rounded-2xl p-4 border border-white/10">
          <div class="text-[12px] text-slate-300 uppercase tracking-wider font-bold">Công thức hoàn phí:</div>
          <div class="text-[20px] font-black text-[#A3D129] mt-1 font-mono">H = P × (K - A) / K</div>
          <div class="mt-2 text-[12px] text-slate-300 space-y-1">
            <div>• <strong>K</strong>: Số kg mục tiêu đã ký trong thỏa thuận (VD: 5 kg).</div>
            <div>• <strong>A</strong>: Số kg thực tế bạn đã giảm được xác nhận.</div>
            <div>• <strong>P</strong>: Phí chương trình thực tế sau ưu đãi.</div>
            <div>• <strong>H</strong>: Số tiền bạn được hoàn trả trực tiếp.</div>
          </div>
        </div>
        <div class="mt-5 space-y-2.5 text-[13px] text-slate-300">
          <div class="flex items-start gap-2.5">
            <i class="fa-solid fa-check text-[#A3D129] mt-1"></i>
            <span><strong>2 lựa chọn cuối kỳ nếu chưa đạt:</strong> (1) Chốt nhận tiền hoàn trong 7 ngày làm việc; hoặc (2) Tự nguyện nhận thêm 2-6 tuần đồng hành cùng bác sĩ miễn phí.</span>
          </div>
          <div class="flex items-start gap-2.5">
            <i class="fa-solid fa-check text-[#A3D129] mt-1"></i>
            <span><strong>Không bắt buộc dùng thuốc:</strong> Khách hàng từ chối thuốc hoặc gặp khó khăn khi dùng thuốc vẫn giữ nguyên trọn vẹn quyền lợi cam kết hoàn phí.</span>
          </div>
        </div>
      </div>

      <div class="lg:col-span-6 bg-white text-slate-800 rounded-2xl p-5 sm:p-7 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div>
            <h4 class="font-bold text-[16px] text-slate-900">Công cụ minh họa hoàn phí</h4>
            <p class="text-[11px] text-slate-500">Kéo thử số kg giả định để xem mức hoàn tiền</p>
          </div>
          <span class="w-8 h-8 rounded-full bg-[#EBF3F7] text-[#0E3B54] grid place-items-center text-[14px]"><i class="fa-solid fa-calculator"></i></span>
        </div>

        <div class="mt-5 space-y-4">
          <div>
            <label class="block text-[12px] font-bold text-slate-700 mb-1.5">1. Chọn gói tham gia:</label>
            <select id="refund-pkg-select" class="w-full h-11 rounded-xl bg-[#FFFBF5] border border-[#E8DDD0] px-3.5 text-[13px] font-semibold text-slate-800 outline-none">
              <option value="gon5">Gói <?php echo ($p_gon5 && !empty($p_gon5['cproducts'])) ? $p_gon5['cproducts'] : 'GỌN 5'; ?> (<?php echo ($p_gon5 && !empty($p_gon5['cgioi_thieu'])) ? $p_gon5['cgioi_thieu'] : '12 tuần'; ?> • <?php echo $gon5_price_disp; ?>đ • Mục tiêu 5kg)</option>
              <?php if (!empty($gon5_sale_disp) && $gon5_sale_num < $gon5_price_num): ?>
              <option value="gon5_pilot">Gói <?php echo ($p_gon5 && !empty($p_gon5['cproducts'])) ? $p_gon5['cproducts'] : 'GỌN 5'; ?> Pilot (<?php echo ($p_gon5 && !empty($p_gon5['cgioi_thieu'])) ? $p_gon5['cgioi_thieu'] : '12 tuần'; ?> • <?php echo $gon5_sale_disp; ?>đ • Mục tiêu 5kg)</option>
              <?php endif; ?>
              <option value="gon3">Gói <?php echo ($p_gon3 && !empty($p_gon3['cproducts'])) ? $p_gon3['cproducts'] : 'GỌN 3'; ?> (<?php echo ($p_gon3 && !empty($p_gon3['cgioi_thieu'])) ? $p_gon3['cgioi_thieu'] : '8 tuần'; ?> • <?php echo $gon3_price_disp; ?>đ • Mục tiêu 3kg)</option>
              <option value="gon10">Gói <?php echo ($p_gon10 && !empty($p_gon10['cproducts'])) ? $p_gon10['cproducts'] : 'GỌN 10'; ?> (<?php echo ($p_gon10 && !empty($p_gon10['cgioi_thieu'])) ? $p_gon10['cgioi_thieu'] : '24 tuần'; ?> • <?php echo $gon10_price_disp; ?>đ • Mục tiêu 10kg)</option>
            </select>
          </div>

          <div>
            <div class="flex justify-between text-[13px] font-semibold text-slate-700 mb-1">
              <span>Số kg thực tế giảm được:</span>
              <span class="text-[#0E3B54] font-bold"><span id="refund-actual-kg-disp">3.5</span> / <span id="refund-max-kg-disp">5</span> kg</span>
            </div>
            <input id="refund-kg-slider" type="range" min="0" max="5" step="0.1" value="3.5" class="w-full">
            <div class="flex justify-between text-[10px] text-slate-400 mt-1">
              <span>0 kg (Không giảm)</span>
              <span>Đạt mục tiêu thỏa thuận</span>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-2 sm:gap-3 pt-2">
            <div class="bg-[#FFFBF5] p-2.5 sm:p-3.5 rounded-xl border border-[#F5EFE6] text-center flex flex-col justify-between">
              <div class="text-[11px] text-slate-500 font-medium">Số tiền hoàn trả (H):</div>
              <div id="refund-amount-disp" class="text-[15px] min-[380px]:text-[17px] sm:text-[20px] font-black text-rose-600 mt-0.5 whitespace-nowrap">3.870.000&nbsp;đ</div>
              <div class="text-[9px] text-slate-400 mt-0.5">Chuyển tiền hoàn vào tài khoản</div>
            </div>
            <div class="bg-[#F0FDF4] p-2.5 sm:p-3.5 rounded-xl border border-emerald-100 text-center flex flex-col justify-between">
              <div class="text-[11px] text-slate-500 font-medium">Phí dịch vụ giữ lại:</div>
              <div id="refund-kept-disp" class="text-[15px] min-[380px]:text-[17px] sm:text-[20px] font-black text-emerald-700 mt-0.5 whitespace-nowrap">9.030.000&nbsp;đ</div>
              <div class="text-[9px] text-slate-400 mt-0.5">Phần kg đã đạt được</div>
            </div>
          </div>

          <div id="refund-status-note" class="bg-slate-50 p-3 rounded-xl border border-slate-200 text-[12px] text-slate-600 leading-relaxed"></div>

          <a href="<?php echo base_url(); ?>chuong-trinh" class="w-full h-11 rounded-full bg-[#A2CF27] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center gap-1.5 hover:bg-[#8FB922] transition shadow-md">
            Xem danh mục Chương trình &amp; Giá Trung tâm <i class="fa-solid fa-arrow-right text-[11px]"></i>
          </a>
          <button type="button" onclick="openCommitmentModal()" class="w-full text-center text-[12px] text-slate-500 hover:text-[#0E3B54] font-semibold underline underline-offset-4 mt-2 transition cursor-pointer">
            <i class="fa-solid fa-file-contract mr-1 text-[#75A015]"></i> Xem chi tiết điều khoản &amp; chính sách hoàn phí (Hiệu lực: 27/10/2026)
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ====================================================================== -->
<!-- KHỐI 03: GỌN KHỎE GẦN BẠN – ĐIỂM ĐỐI TÁC FITUP (THEO MẪU TRANG 11–12) -->
<!-- ====================================================================== -->
<section id="gon-khoe-gan-ban" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 pt-4 pb-12 sm:pb-16">
  <div class="reveal bg-[#EDF5EF] border border-[#D8E7DC] rounded-2xl sm:rounded-3xl md:rounded-[32px] p-5 sm:p-8 md:p-11">
    <div class="max-w-[760px]">
      <div class="text-[11px] sm:text-[12px] font-extrabold uppercase tracking-wider text-[#0F5132]">
        GỌN KHỎE GẦN BẠN
      </div>
      <h2 class="mt-2 text-[28px] sm:text-[38px] md:text-[44px] font-extrabold text-slate-900 leading-[1.15] tracking-tight">
        Giảm cân không phải đi xa vất vả.
      </h2>
      <p class="mt-3 text-[14px] sm:text-[15.5px] text-slate-600 leading-relaxed">
        <?php if (!empty($has_active_partner)): ?>
          Gọn Khỏe có mặt ngay cạnh bạn. Bắt đầu với CHECK ngay tại nơi bạn tập luyện hoặc chăm sóc bản thân.
        <?php else: ?>
          Khám phá cách Gọn Khỏe đưa CHECK tới các điểm tập luyện và chăm sóc vóc dáng.
        <?php endif; ?>
      </p>
    </div>

    <?php
      // Dữ liệu thẻ FitUp Gym & FitUp Spa (ưu tiên đọc từ tlocations; fallback an toàn nếu chưa seed)
      $cards = !empty($partner_locations) ? $partner_locations : array(
          array(
              'cslug'       => 'fitup-gym',
              'cname'       => 'FitUp Gym',
              'cshort_desc' => 'Thử Trạm Sức mạnh 3 phút và làm CHECK ngay tại nơi bạn tập.',
              'cimage'      => 'images/fitup-gym-demo.jpg',
              'cimage_alt'  => 'Phối cảnh minh họa Trạm Sức mạnh 3 phút Gọn Khỏe tại FitUp Gym',
              'cstatus'     => 'demo'
          ),
          array(
              'cslug'       => 'fitup-spa',
              'cname'       => 'FitUp Spa',
              'cshort_desc' => 'Làm CHECK 5 phút ngay trên điện thoại trong lúc chờ.',
              'cimage'      => 'images/fitup-spa-demo.jpg',
              'cimage_alt'  => 'Phối cảnh minh họa khu vực CHECK 5 phút Gọn Khỏe tại FitUp Spa',
              'cstatus'     => 'demo'
          )
      );
    ?>

    <div class="mt-6 sm:mt-8 grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
      <?php foreach ($cards as $card):
        $is_active  = (isset($card['cstatus']) && $card['cstatus'] === 'active');
        $badge_text = $is_active ? 'ĐIỂM ĐỐI TÁC · ĐANG HOẠT ĐỘNG' : 'ĐIỂM ĐỐI TÁC · MINH HỌA';
        $img_rel    = !empty($card['cimage']) ? $card['cimage'] : '';
        $img_alt    = !empty($card['cimage_alt']) ? $card['cimage_alt'] : ('Phối cảnh minh họa ' . $card['cname']);
        $detail_url = base_url() . 'dia-diem/' . $card['cslug'];
      ?>
      <article class="bg-white rounded-2xl sm:rounded-[24px] p-4 sm:p-5 border border-[#DCEAE0] shadow-xs flex flex-col justify-between hover:shadow-md transition">
        <div>
          <div class="relative rounded-xl sm:rounded-2xl overflow-hidden bg-[#E6EFE9] aspect-[16/9]">
            <?php echo gx_render_image($img_rel, $img_alt, 'w-full h-full object-cover', 'loading="lazy"'); ?>
            <?php if (!$is_active): ?>
            <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-xs text-[#0F5132] text-[10px] font-bold tracking-wide border border-[#D8E7DC]">
              Phối cảnh minh họa
            </span>
            <?php endif; ?>
          </div>

          <div class="mt-4 px-1">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#0F5132]">
              <?php echo $badge_text; ?>
            </div>
            <h3 class="mt-1 text-[22px] sm:text-[24px] font-extrabold text-slate-900">
              <?php echo htmlspecialchars($card['cname']); ?>
            </h3>
            <p class="mt-1.5 text-[13.5px] sm:text-[14px] text-slate-600 leading-relaxed">
              <?php echo htmlspecialchars($card['cshort_desc']); ?>
            </p>
          </div>
        </div>

        <div class="mt-5 px-1 pb-1">
          <a href="<?php echo htmlspecialchars($detail_url); ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#DFEFE4] hover:bg-[#CDE5D5] text-[#0F5132] font-bold text-[13px] transition">
            <span>Xem <?php echo htmlspecialchars($card['cname']); ?></span>
            <span aria-hidden="true">›</span>
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <!-- Thanh CTA cuối khối 3 (Mẫu Desktop trang 11 & Mobile trang 12) -->
    <div class="mt-6 sm:mt-7 bg-[#DFEFE4] rounded-2xl px-5 py-4 sm:px-6 sm:py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
      <div class="text-[14px] sm:text-[15px] font-extrabold text-[#0F5132] text-center sm:text-left">
        Muốn bắt đầu ngay tại nhà?
      </div>
      <a href="<?php echo base_url(); ?>check?variant=quick" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#0F5132] hover:bg-[#0B3D26] text-white font-bold text-[13.5px] transition shadow-sm whitespace-nowrap">
        <span>Làm CHECK 5 phút online</span>
        <span aria-hidden="true">›</span>
      </a>
    </div>
  </div>
</section>

<?php
   $this->load->view('modules/mod_commitment_modal');
   $this->load->view('modules/mod_footer');
   $this->load->view('footer');
?>
