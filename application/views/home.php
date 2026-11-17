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

   // Helper render danh sách quyền lợi từ cdetail CSDL
   if (!function_exists('gx_render_features')) {
       function gx_render_features($detail_text) {
           if (empty($detail_text)) {
               return '<p class="text-slate-400 italic text-[13px]">Thông tin đang update</p>';
           }
           $detail_text = trim($detail_text);
           // Nếu người dùng nhập trực tiếp định dạng HTML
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
                   $icon = 'fa-solid fa-check';
                   $bold = '';
                   $text = $parts[0];
                   $flag = '';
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
               
               $html .= '<div class="' . $row_class . '">';
               $html .= '<i class="' . $icon . ' text-[#75A015]"></i> ';
               if (!empty($bold)) {
                   $html .= '<strong>' . htmlspecialchars($bold) . '</strong> ';
               }
               if (!empty($text)) {
                   $html .= htmlspecialchars($text);
               }
               $html .= '</div>';
           }
           return !empty($html) ? $html : '<p class="text-slate-400 italic text-[13px]">Thông tin đang update</p>';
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
.package-features p:last-child, .package-features li:last-child {
  margin-bottom: 0;
}
.package-features ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.package-features i {
  color: #75A015;
  font-size: 15px;
  width: 18px;
  text-align: center;
  flex-shrink: 0;
}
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

<!-- HERO SECTION -->
<section class="max-w-[1280px] mx-auto px-3.5 sm:px-6 pt-4 sm:pt-6 md:pt-8 pb-10 sm:pb-14">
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
        <?php echo !empty($hero_sub) ? $hero_sub : 'Giảm cân & Sức khỏe chuyển hóa'; ?>
      </div>

      <p class="mt-3 sm:mt-4 text-[14px] sm:text-[15px] leading-[1.65] text-slate-600 max-w-[520px]">
        <?php echo !empty($hero_desc) ? $hero_desc : 'Kế hoạch phù hợp với cuộc sống của bạn, do bác sĩ nội tiết đánh giá và theo dõi. Đăng ký nhanh, chăm sóc thuận tiện, cam kết hoàn phí nếu chưa đạt mục tiêu.'; ?>
      </p>
      
      <div class="stagger-group mt-6 sm:mt-7 grid grid-cols-3 gap-2 sm:gap-3">
        <div class="stagger-item bg-[#FFFBF5] border border-[#F5EFE6] rounded-xl sm:rounded-[20px] p-2.5 sm:p-4 text-center sm:text-left">
          <div class="text-[18px] sm:text-[22px] font-extrabold text-slate-800"><span data-target="<?php echo preg_replace('/[^0-9]/', '', !empty($stat_clients) ? $stat_clients : '15000'); ?>" data-suffix="<?php echo (strpos(!empty($stat_clients)?$stat_clients:'', '+') !== false ? '+' : ''); ?>">0+</span></div>
          <div class="text-[10px] sm:text-[11px] text-slate-500 leading-tight mt-0.5">Khách hàng đồng hành</div>
        </div>
        <div class="stagger-item bg-[#FFFBF5] border border-[#F5EFE6] rounded-xl sm:rounded-[20px] p-2.5 sm:p-4 text-center sm:text-left">
          <div class="text-[18px] sm:text-[22px] font-extrabold text-[#0E3B54]"><span data-target="<?php echo preg_replace('/[^0-9]/', '', !empty($stat_success) ? $stat_success : '92'); ?>" data-suffix="<?php echo (strpos(!empty($stat_success)?$stat_success:'', '%') !== false ? '%' : ''); ?>">0%</span></div>
          <div class="text-[10px] sm:text-[11px] text-slate-500 leading-tight mt-0.5">Tỷ lệ đạt mục tiêu</div>
        </div>
        <div class="stagger-item bg-[#FFFBF5] border border-[#F5EFE6] rounded-xl sm:rounded-[20px] p-2.5 sm:p-4 text-center sm:text-left">
          <div class="text-[18px] sm:text-[22px] font-extrabold text-slate-800"><?php echo !empty($stat_doctor) ? $stat_doctor : '1:1'; ?></div>
          <div class="text-[10px] sm:text-[11px] text-slate-500 leading-tight mt-0.5">Bác sĩ đồng hành</div>
        </div>
      </div>

      <div class="mt-6 sm:mt-8 flex flex-wrap sm:flex-nowrap items-center gap-2.5 sm:gap-3">
        <a href="#check" class="w-full sm:w-auto h-12 px-5 sm:px-6 rounded-full bg-[#A2CF27] text-[#0E3B54] font-extrabold flex items-center justify-center gap-2 hover:bg-[#8FB922] transition text-[14px] shadow-md whitespace-nowrap">
          CHECK 5’ <i class="fa-solid fa-arrow-right text-[12px]"></i>
        </a>
        <button type="button" onclick="openCheckPlusModal({source: 'hero_cta', prefillFromCheck5: true})" class="w-full sm:w-auto h-12 px-5 sm:px-6 rounded-full bg-[#0E3B54] text-white font-extrabold flex items-center justify-center gap-2 hover:bg-[#144d6d] transition text-[14px] shadow-md whitespace-nowrap cursor-pointer">
          <i class="fa-solid fa-kit-medical text-[#A2CF27] text-[13px]"></i> CHECK Plus
        </button>
        <a href="#cac-goi" class="w-full sm:w-auto h-12 px-5 sm:px-6 rounded-full border border-slate-300 text-slate-700 font-bold uppercase flex items-center justify-center hover:border-[#A2CF27] hover:bg-[#F2F9DE] transition text-[14px] whitespace-nowrap">
          GÓI DỊCH VỤ
        </a>
      </div>

      <div class="mt-6 sm:mt-8 flex flex-wrap items-center gap-x-3 gap-y-2 text-[11px] sm:text-[12px] text-slate-600">
        <span class="flex items-center gap-1.5"><span class="px-2 py-0.5 rounded-full bg-[#F2F9DE] text-[#4A6B0A] font-bold text-[10px]">01</span> CHECK định hướng</span> 
        <span class="hidden sm:inline-block w-4 h-[1px] bg-[#E8DDD0]"></span> 
        <span class="flex items-center gap-1.5"><span class="px-2 py-0.5 rounded-full bg-[#F5EFE6] font-bold text-[10px]">02</span> Bác sĩ xác nhận & Ký cam kết</span> 
        <span class="hidden sm:inline-block w-4 h-[1px] bg-[#E8DDD0]"></span> 
        <span class="flex items-center gap-1.5"><span class="px-2 py-0.5 rounded-full bg-[#F5EFE6] font-bold text-[10px]">03</span> Điều trị & Hoàn phí theo kg</span>
      </div>
    </div>
    
    <div class="relative rounded-2xl sm:rounded-3xl md:rounded-[32px] overflow-hidden bg-[#F5EFE6] h-[320px] sm:h-[420px] md:h-[580px]">
      <img id="hero-image" src="<?php echo base_url(); ?>images/main.webp" class="absolute inset-0 w-full h-[120%] object-cover -top-[10%] will-change-transform" alt="Gọn Khoẻ Clinic">
      <div class="absolute bottom-3 left-3 right-3 sm:bottom-6 sm:left-6 sm:right-6 bg-white/95 backdrop-blur-sm rounded-xl sm:rounded-[20px] p-3.5 sm:p-4 soft-shadow flex items-center justify-between border border-[#F5EFE6]">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-[#F2F9DE] text-[#55780D] grid place-items-center text-[18px]">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <div>
            <div class="text-[11px] text-slate-500">Gói GỌN 5 • Cam kết trách nhiệm</div>
            <div class="font-bold text-[13px] sm:text-[14px] text-slate-800">Hoàn phí nếu chưa đạt số kg thỏa thuận</div>
          </div>
        </div>
        <div class="w-2.5 h-2.5 rounded-full bg-[#22C55E] animate-pulse"></div>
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

<!-- 4 PILLARS (ĐỊNH VỊ BẮT BUỘC: NHANH - THUẬN TIỆN - Y KHOA - CAM KẾT) -->
<section id="gioi-thieu" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-6 sm:py-10">
  <div class="text-center max-w-[680px] mx-auto mb-8">
    <h2 class="text-[24px] sm:text-[32px] font-extrabold text-slate-900">Vì sao chọn Gọn Khoẻ by Qcare?</h2>
    <p class="mt-2 text-[13px] sm:text-[14px] text-slate-600">Giảm cân không phải là sự tự ép buộc kham khổ. Đó là khoa học chuyển hóa được thiết kế thuận tiện cho cuộc sống thực tế của bạn.</p>
  </div>

  <div class="stagger-group grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
    <div class="stagger-item method-card theme-teal">
      <div class="method-icon w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-[#F2F9DE] text-[#55780D] grid place-items-center text-[18px] sm:text-[20px] shadow-sm">
        <i class="fa-solid fa-bolt"></i>
      </div>
      <h3 class="method-title mt-3 sm:mt-4 font-bold text-[15px] sm:text-[16px] text-slate-800">Nhanh gọn & Dễ bắt đầu</h3>
      <p class="mt-1.5 sm:mt-2 text-[12px] sm:text-[13px] opacity-75 leading-relaxed">CHECK online 5 phút định hướng ngay, đặt lịch khám trong vài thao tác, không chờ đợi thủ tục rườm rà.</p>
    </div>

    <div class="stagger-item method-card theme-orange">
      <div class="method-icon w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-[#FFF7ED] text-[#EA580C] grid place-items-center text-[18px] sm:text-[20px] shadow-sm">
        <i class="fa-solid fa-mobile-screen-button"></i>
      </div>
      <h3 class="method-title mt-3 sm:mt-4 font-bold text-[15px] sm:text-[16px] text-slate-800">Thuận tiện theo dõi</h3>
      <p class="mt-1.5 sm:mt-2 text-[12px] sm:text-[13px] opacity-75 leading-relaxed">Ít phải nhập lại thông tin, nhật ký ăn uống đơn giản, nhận phản hồi định kỳ trực tiếp từ bác sĩ và dinh dưỡng.</p>
    </div>

    <div class="stagger-item method-card theme-green">
      <div class="method-icon w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-[#F0FDF4] text-[#16A34A] grid place-items-center text-[18px] sm:text-[20px] shadow-sm">
        <i class="fa-solid fa-user-doctor"></i>
      </div>
      <h3 class="method-title mt-3 sm:mt-4 font-bold text-[15px] sm:text-[16px] text-slate-800">Nền tảng y khoa</h3>
      <p class="mt-1.5 sm:mt-2 text-[12px] sm:text-[13px] opacity-75 leading-relaxed">Bác sĩ nội tiết trực tiếp thăm khám, đo InBody, đo chuyển hóa nghỉ, xác nhận điều kiện và cá nhân hóa phác đồ.</p>
    </div>

    <div class="stagger-item method-card theme-gold">
      <div class="method-icon w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-[#FEFCE8] text-[#CA8A04] grid place-items-center text-[18px] sm:text-[20px] shadow-sm">
        <i class="fa-solid fa-hand-holding-dollar"></i>
      </div>
      <h3 class="method-title mt-3 sm:mt-4 font-bold text-[15px] sm:text-[16px] text-slate-800">Cam kết hoàn phí rõ ràng</h3>
      <p class="mt-1.5 sm:mt-2 text-[12px] sm:text-[13px] opacity-75 leading-relaxed">Chưa đạt số kg theo thỏa thuận sẽ được hoàn phí theo công thức minh bạch hoặc tiếp tục đồng hành miễn phí.</p>
    </div>
  </div>
</section>

<!-- ĐỐI TƯỢNG PHÙ HỢP (Mã 07 P1) -->
<section class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-6 sm:py-8">
  <div class="bg-[#FFFBF5] rounded-2xl sm:rounded-3xl border border-[#F5EFE6] p-5 sm:p-8 md:p-10">
    <div class="text-center max-w-[680px] mx-auto mb-8">
      <div class="inline-block px-3 py-1 rounded-full bg-[#F2F9DE] text-[#4A6B0A] text-[11px] font-bold uppercase tracking-wider mb-2 border border-[#A2CF27]/30">Đánh giá ban đầu</div>
      <h2 class="text-[22px] sm:text-[30px] font-extrabold text-slate-900">Gọn Khoẻ phù hợp với ai?</h2>
      <p class="mt-2 text-[13px] sm:text-[14px] text-slate-600">Được thiết kế cho từng nhóm mục tiêu riêng biệt, có sự đồng hành trực tiếp của bác sĩ và chuyên gia dinh dưỡng.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col justify-between">
        <div>
          <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 grid place-items-center text-[16px] mb-3"><i class="fa-solid fa-person"></i></span>
          <h3 class="font-bold text-[15px] text-slate-900">Thừa cân / Béo bụng</h3>
          <p class="text-[12px] text-slate-600 mt-2 leading-relaxed">Cần giảm mỡ cơ thể và thon gọn vòng eo an toàn, không nhịn ăn kham khổ, bảo tồn cơ bắp.</p>
        </div>
        <a href="#check" class="mt-4 text-[12px] font-bold text-[#0E3B54] flex items-center gap-1 hover:text-[#75A015] transition">Kiểm tra ngay <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col justify-between">
        <div>
          <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 grid place-items-center text-[16px] mb-3"><i class="fa-solid fa-heart-pulse"></i></span>
          <h3 class="font-bold text-[15px] text-slate-900">Vấn đề Chuyển hóa</h3>
          <p class="text-[12px] text-slate-600 mt-2 leading-relaxed">Người có chỉ số đường huyết, mỡ máu, gan nhiễm mỡ, tiền tiểu đường hoặc hội chứng buồng trứng đa nang (PCOS).</p>
        </div>
        <a href="#dang-ky" class="mt-4 text-[12px] font-bold text-[#0E3B54] flex items-center gap-1 hover:text-[#75A015] transition">Tư vấn bác sĩ <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col justify-between">
        <div>
          <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 grid place-items-center text-[16px] mb-3"><i class="fa-solid fa-arrows-rotate"></i></span>
          <h3 class="font-bold text-[15px] text-slate-900">Tái tăng cân (Yo-yo)</h3>
          <p class="text-[12px] text-slate-600 mt-2 leading-relaxed">Từng thử nhiều phương pháp giảm cân cấp tốc nhưng bị tăng cân lại nhanh chóng do mất cơ và rối loạn chuyển hóa.</p>
        </div>
        <a href="#check" class="mt-4 text-[12px] font-bold text-[#0E3B54] flex items-center gap-1 hover:text-[#75A015] transition">Đo lại chỉ số <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col justify-between">
        <div>
          <span class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 grid place-items-center text-[16px] mb-3"><i class="fa-solid fa-shield-halved"></i></span>
          <h3 class="font-bold text-[15px] text-slate-900">Duy trì sau giảm cân</h3>
          <p class="text-[12px] text-slate-600 mt-2 leading-relaxed">Đã đạt mức cân mong muốn và cần xây dựng thói quen dinh dưỡng - sinh hoạt bền vững dài hạn cùng chuyên gia.</p>
        </div>
        <a href="#cac-goi" class="mt-4 text-[12px] font-bold text-[#0E3B54] flex items-center gap-1 hover:text-[#75A015] transition">Gói KEEP duy trì <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- HÀNH TRÌNH CHĂM SÓC 4 BƯỚC: CHECK - LOSE - REMIT - KEEP (Mã 06 P1 & Pitch Deck) -->
<section class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-6 sm:py-10">
  <div class="text-center max-w-[700px] mx-auto mb-8">
    <div class="inline-block px-3 py-1 rounded-full bg-[#EBF3F7] text-[#0E3B54] text-[11px] font-bold uppercase tracking-wider mb-2">Hành trình y khoa toàn diện</div>
    <h2 class="text-[15px] min-[360px]:text-[17px] min-[410px]:text-[20px] sm:text-[28px] md:text-[32px] font-extrabold text-slate-900 tracking-tight whitespace-nowrap flex items-center justify-center gap-1 sm:gap-2">
      <span>CHECK</span> <span class="text-[#75A015] font-normal">→</span>
      <span>LOSE</span> <span class="text-[#75A015] font-normal">→</span>
      <span>REMIT</span> <span class="text-[#75A015] font-normal">→</span>
      <span>KEEP</span>
    </h2>
    <p class="mt-2 text-[13px] sm:text-[14px] text-slate-600">Mô hình chăm sóc sức khỏe chuyển hóa khép kín, tập trung cải thiện các nguyên nhân ảnh hưởng đến cân nặng, thay vì chỉ giảm cân trong thời gian ngắn.</p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- CHECK -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border-2 border-emerald-500/20 soft-shadow relative">
      <div class="text-[11px] font-black uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md inline-block mb-3">01 • CHECK</div>
      <h3 class="text-[18px] font-bold text-slate-900">Hiểu thể trạng & nguy cơ</h3>
      <p class="mt-2 text-[13px] text-slate-600 leading-relaxed">Đo chỉ số chuyển hóa nghỉ, phân tích thành phần cơ - mỡ InBody và xét nghiệm đánh giá nguy cơ tim mạch - chuyển hóa.</p>
    </div>

    <!-- LOSE -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border-2 border-blue-500/20 soft-shadow relative">
      <div class="text-[11px] font-black uppercase tracking-wider text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md inline-block mb-3">02 • LOSE</div>
      <h3 class="text-[18px] font-bold text-slate-900">Giảm mỡ, bảo tồn cơ</h3>
      <p class="mt-2 text-[13px] text-slate-600 leading-relaxed">Phác đồ dinh dưỡng thuận tiện, hỗ trợ vận động cá nhân hóa, kết hợp theo dõi y khoa chặt chẽ giúp giảm cân an toàn.</p>
    </div>

    <!-- REMIT -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border-2 border-amber-500/20 soft-shadow relative">
      <div class="text-[11px] font-black uppercase tracking-wider text-amber-700 bg-amber-50 px-2.5 py-1 rounded-md inline-block mb-3">03 • REMIT</div>
      <h3 class="text-[18px] font-bold text-slate-900">Cải thiện chuyển hóa</h3>
      <p class="mt-2 text-[13px] text-slate-600 leading-relaxed">Cải thiện độ nhạy insulin, kiểm soát chỉ số sinh hóa và đánh giá khả năng thuyên giảm bệnh lý ở người phù hợp.</p>
    </div>

    <!-- KEEP -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border-2 border-purple-500/20 soft-shadow relative">
      <div class="text-[11px] font-black uppercase tracking-wider text-purple-700 bg-purple-50 px-2.5 py-1 rounded-md inline-block mb-3">04 • KEEP</div>
      <h3 class="text-[18px] font-bold text-slate-900">Giữ kết quả lâu dài</h3>
      <p class="mt-2 text-[13px] text-slate-600 leading-relaxed">Theo dõi cân nặng, vòng eo, củng cố thói quen sinh hoạt và đánh giá lại định kỳ giúp duy trì vóc dáng bền vững.</p>
    </div>
  </div>
</section>

<!-- SECTION CHECK 5’ & TÍNH CHỈ SỐ -->
<section id="check" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-6 sm:py-10">
  <div class="reveal bg-white rounded-2xl sm:rounded-3xl md:rounded-[32px] border border-[#F5EFE6] soft-shadow p-4 sm:p-6 md:p-10">
    <div class="grid md:grid-cols-2 gap-6 md:gap-10">
      <div>
        <div class="inline-block px-3 py-1 rounded-full bg-[#F2F9DE] text-[#4A6B0A] text-[11px] font-bold uppercase tracking-wider mb-2 border border-[#A2CF27]/30">Bước 1 • Cửa vào dịch vụ</div>
        <h2 class="text-[26px] sm:text-[32px] font-extrabold leading-tight text-slate-900">CHECK 5’ <span class="text-[16px] sm:text-[18px] font-semibold text-slate-500">(Định hướng nhanh 5 phút)</span></h2>
        <p class="mt-2 text-[13px] sm:text-[14px] text-slate-600">Nhập thông tin thể trạng của bạn để nhận ngay kết quả định hướng và chỉ số chuyển hóa chuẩn y khoa, hoặc chuyển tiếp sang <strong>GỌN KHỎE CHECK Plus</strong> để sàng lọc bệnh sử chuyên sâu.</p>
        
        <!-- Goal Selection -->
        <div class="mt-5">
          <label class="block text-[12px] font-bold text-slate-700 uppercase tracking-wide mb-2">1. Chọn mục tiêu giảm cân của bạn:</label>
          <div class="grid grid-cols-4 gap-2">
            <button type="button" data-goal="3" class="goal-chip py-2 px-1 text-center rounded-xl border border-slate-200 text-[12px] font-bold hover:border-[#A2CF27] transition">Giảm 3kg</button>
            <button type="button" data-goal="5" class="goal-chip py-2 px-1 text-center rounded-xl border border-[#A2CF27] bg-[#A2CF27] text-[#0E3B54] text-[12px] font-bold hover:border-[#8FB922] transition">Giảm 5kg</button>
            <button type="button" data-goal="10" class="goal-chip py-2 px-1 text-center rounded-xl border border-slate-200 text-[12px] font-bold hover:border-[#A2CF27] transition">Giảm 10kg</button>
            <button type="button" data-goal="0" class="goal-chip py-2 px-1 text-center rounded-xl border border-slate-200 text-[12px] font-bold hover:border-[#A2CF27] transition">Chưa rõ</button>
          </div>
        </div>

        <div class="mt-5 grid gap-4">
          <div>
            <div class="flex justify-between text-[13px] font-semibold text-slate-700"><span>Chiều cao</span><span><span id="height-display">165</span> cm</span></div>
            <input id="height" type="range" min="140" max="195" value="165" class="w-full mt-1.5">
          </div>
          <div>
            <div class="flex justify-between text-[13px] font-semibold text-slate-700"><span>Cân nặng</span><span><span id="weight-display">68</span> kg</span></div>
            <input id="weight" type="range" min="40" max="130" value="68" class="w-full mt-1.5">
          </div>
          <div>
            <div class="flex justify-between text-[13px] font-semibold text-slate-700"><span>Độ tuổi</span><span><span id="age-display">32</span> tuổi</span></div>
            <input id="age" type="range" min="18" max="70" value="32" class="w-full mt-1.5">
          </div>
          <div class="flex gap-5 pt-1">
            <label class="flex items-center gap-2 text-[13px] cursor-pointer text-slate-700"><input type="radio" name="gender" value="female" checked> Nữ</label>
            <label class="flex items-center gap-2 text-[13px] cursor-pointer text-slate-700"><input type="radio" name="gender" value="male"> Nam</label>
          </div>
        </div>
      </div>

      <div class="bg-[#FFFBF5] rounded-2xl sm:rounded-[24px] border border-[#F5EFE6] p-4 sm:p-6 flex flex-col justify-between">
        <div>
          <div class="text-[12px] font-bold text-slate-500 uppercase tracking-wider mb-3">Kết quả định hướng chỉ số cơ thể</div>
          <div class="grid grid-cols-3 gap-2 sm:gap-3">
            <div class="bg-white rounded-xl p-3 border border-[#F5EFE6] text-center sm:text-left">
              <div class="text-[10px] sm:text-[11px] opacity-60">BMI</div>
              <div id="bmi-val" class="text-[20px] sm:text-[24px] font-extrabold text-slate-800">24.9</div>
              <div id="bmi-status" class="text-[10px] sm:text-[11px] font-bold">Tiền thừa cân</div>
              <div class="mt-2 h-1.5 bg-[#F5EFE6] rounded-full overflow-hidden"><div id="bmi-bar" class="h-full w-[60%] bg-[#F59E0B]"></div></div>
            </div>
            <div class="bg-white rounded-xl p-3 border border-[#F5EFE6] text-center sm:text-left">
              <div class="text-[10px] sm:text-[11px] opacity-60">BMR</div>
              <div class="flex items-baseline justify-center sm:justify-start gap-0.5"><span id="bmr-val" class="text-[17px] sm:text-[20px] font-extrabold text-slate-800">1,420</span><span class="text-[10px]">kcal</span></div>
              <div class="text-[9px] sm:text-[10px] opacity-60 mt-1 leading-tight">Chuyển hóa nghỉ</div>
            </div>
            <div class="bg-white rounded-xl p-3 border border-[#F5EFE6] text-center sm:text-left">
              <div class="text-[10px] sm:text-[11px] opacity-60">TDEE</div>
              <div class="flex items-baseline justify-center sm:justify-start gap-0.5"><span id="tdee-val" class="text-[17px] sm:text-[20px] font-extrabold text-slate-800">1,952</span><span class="text-[10px]">kcal</span></div>
              <div class="text-[9px] sm:text-[10px] opacity-60 mt-1 leading-tight">Năng lượng/ngày</div>
            </div>
          </div>

          <div class="mt-4 bg-[#1E293B] text-white rounded-xl p-4 sm:p-5">
            <div class="flex items-center justify-between">
              <span class="text-[13px] font-bold text-[#A3D129] flex items-center gap-1.5"><i class="fa-solid fa-calculator"></i> Gợi ý tự động ban đầu</span>
              <span class="text-[10px] bg-white/10 px-2 py-0.5 rounded text-slate-300">Tham khảo sơ bộ</span>
            </div>
            <div id="check-rec-text" class="text-[12px] sm:text-[13px] text-slate-200 mt-2.5 leading-[1.6]">
              Với BMI <strong>24.9 (Tiền thừa cân)</strong> và mục tiêu giảm <strong>5kg</strong>, bạn có thể tham khảo lộ trình <strong>GỌN 5 (12 tuần)</strong> có cam kết hoàn phí.
            </div>
            <p class="text-[10px] text-slate-400 mt-2 italic leading-relaxed">
              * Lưu ý: BMI, BMR và TDEE được tính/ước tính từ dữ liệu bạn nhập; không thay thế đánh giá chuyên môn của bác sĩ tại cơ sở.
            </p>
          </div>
        </div>

        <div class="mt-4 pt-3 border-t border-[#E8DDD0] space-y-3">
          <!-- CTA LIÊN THÔNG SANG CHECK PLUS (CÓ CONSENT CHUYỂN DỮ LIỆU) -->
          <div class="bg-[#F2F9DE]/70 border border-[#A2CF27]/50 rounded-xl p-3 sm:p-3.5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
              <div>
                <div class="text-[12.5px] font-extrabold text-[#0E3B54] flex items-center gap-1.5">
                  <i class="fa-solid fa-kit-medical text-[#75A015]"></i> Tiếp tục sang GỌN KHỎE CHECK Plus
                </div>
                <label class="mt-1 flex items-start gap-2 text-[11.5px] text-slate-600 cursor-pointer select-none">
                  <input type="checkbox" id="check5-prefill-consent" checked class="mt-0.5 accent-[#75A015] rounded">
                  <span>Đồng ý chuyển tự động chiều cao, cân nặng, độ tuổi, giới tính & mục tiêu đã chọn sang CHECK Plus (không cần nhập lại).</span>
                </label>
              </div>
              <button type="button" onclick="openCheckPlusModal({source: 'check5_section', prefillFromCheck5: document.getElementById('check5-prefill-consent') ? document.getElementById('check5-prefill-consent').checked : true})" class="w-full sm:w-auto h-10 px-4 rounded-full bg-[#0E3B54] text-white text-[12.5px] font-bold flex items-center justify-center gap-1.5 hover:bg-[#144d6d] transition shadow-xs whitespace-nowrap shrink-0 cursor-pointer">
                <span>Mở CHECK Plus</span>
                <i class="fa-solid fa-arrow-right text-[11px] text-[#A2CF27]"></i>
              </button>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div>
              <div class="text-[13px] font-bold text-slate-900">Đặt CHECK Bác sĩ trực tiếp: <?php echo $check_fee_disp; ?></div>
              <div class="text-[11px] text-[#0E3B54] font-medium"><i class="fa-solid fa-circle-check mr-1"></i> Khấu trừ toàn bộ phí khám vào giá gói khi đăng ký trong 14 ngày</div>
            </div>
            <a href="#dang-ky" class="w-full sm:w-auto h-10 px-5 rounded-full bg-[#A2CF27] text-[#0E3B54] text-[13px] font-bold flex items-center justify-center gap-1.5 hover:bg-[#8FB922] transition shadow-md whitespace-nowrap">
              Đặt lịch khám ngay <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- DANH MỤC GÓI GIẢM CÂN CÓ CAM KẾT (GỌN 3 / GỌN 5 / GỌN 10 / MEDICAL / KEEP) -->
<section id="cac-goi" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-8 sm:py-12 relative">
  <span id="chuong-trinh" class="absolute -top-20"></span>
  <div class="text-center max-w-[720px] mx-auto mb-10">
    <div class="inline-block px-3 py-1 rounded-full bg-[#F2F9DE] text-[#4A6B0A] text-[11px] font-bold uppercase tracking-wider mb-2 border border-[#A2CF27]/30">Bảng giá & Quyền lợi minh bạch</div>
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
        <a href="#dang-ky" class="w-full h-11 rounded-full border-2 border-[#0E3B54] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center hover:bg-[#A2CF27] hover:border-[#A2CF27] hover:text-[#0E3B54] transition shadow-sm">Đăng ký tư vấn</a>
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
        <a href="#dang-ky" class="w-full h-11 rounded-full bg-[#A2CF27] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center hover:bg-[#8FB922] transition shadow-md">Đăng ký tư vấn</a>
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
          <div class="text-[12px] text-slate-500 mt-0.5"><?php echo ($p_gon10 && !empty($p_gon10['cdescription'])) ? $p_gon10['cdescription'] : ('Quy đổi ~' . $gon10_per_kg . ' triệu/kg • Đóng 3 đợt (8,3 tr / đợt)'); ?></div>
        </div>

        <div class="package-features mt-5 space-y-2.5 text-[13px] text-slate-700">
          <?php echo gx_render_features($p_gon10 ? $p_gon10['cdetail'] : ''); ?>
        </div>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100">
        <a href="#dang-ky" class="w-full h-11 rounded-full border-2 border-[#0E3B54] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center hover:bg-[#A2CF27] hover:border-[#A2CF27] hover:text-[#0E3B54] transition shadow-sm">Đăng ký tư vấn</a>
      </div>
    </div>
  </div>

  <!-- GÓI MEDICAL & GÓI KEEP -->
  <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div>
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[11px] font-bold"><?php echo ($p_medical && !empty($p_medical['ctag'])) ? $p_medical['ctag'] : 'Lộ trình riêng'; ?></span>
          <h4 class="font-bold text-[16px] text-slate-800"><?php echo $p_medical ? $p_medical['cproducts'] : 'MEDICAL'; ?> (<?php echo ($p_medical && !empty($p_medical['cgioi_thieu'])) ? $p_medical['cgioi_thieu'] : '12 tuần'; ?>)</h4>
        </div>
        <p class="text-[12px] text-slate-600 mt-1"><?php echo $p_medical ? $p_medical['cdescription'] : 'Dành cho người có bệnh lý nền phức tạp (tiểu đường, tim mạch, kháng insulin...). Phác đồ y khoa 1:1 theo đánh giá chuyên môn.'; ?></p>
        <div class="text-[13px] font-bold text-slate-800 mt-1.5">Phí tham khảo: <?php echo $medical_price_disp; ?> đ</div>
      </div>
      <a href="#dang-ky" class="h-9 px-5 rounded-full border border-slate-300 text-[12px] font-semibold flex items-center justify-center hover:bg-slate-50 transition whitespace-nowrap">Đăng ký tư vấn</a>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div>
        <div class="flex items-center gap-2">
          <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold"><?php echo ($p_keep && !empty($p_keep['ctag'])) ? $p_keep['ctag'] : 'Duy trì vóc dáng'; ?></span>
          <h4 class="font-bold text-[16px] text-slate-800"><?php echo $p_keep ? $p_keep['cproducts'] : 'KEEP'; ?> (<?php echo ($p_keep && !empty($p_keep['cgioi_thieu'])) ? $p_keep['cgioi_thieu'] : '3 tháng/quý'; ?>)</h4>
        </div>
        <p class="text-[12px] text-slate-600 mt-1"><?php echo $p_keep ? $p_keep['cdescription'] : 'Duy trì thói quen và giữ cân bền vững sau khi hoàn thành gói kg. Không bắt buộc mua kèm hoặc trừ tự động.'; ?></p>
        <div class="text-[13px] font-bold text-slate-800 mt-1.5"><?php echo ($p_keep && !empty($p_keep['cnote'])) ? $p_keep['cnote'] : ('Cơ bản: ' . $keep_price_disp . ' đ/quý • Plus: 4.470.000 đ/quý'); ?></div>
      </div>
      <a href="#dang-ky" class="h-9 px-5 rounded-full border border-slate-300 text-[12px] font-semibold flex items-center justify-center hover:bg-slate-50 transition whitespace-nowrap">Đăng ký tư vấn</a>
    </div>
  </div>

  <!-- BẢNG MINH BẠCH QUYỀN LỢI & PHÂN ĐỊNH THUỐC Y KHOA (Mã 16 P0) -->
  <div class="mt-8 bg-white rounded-2xl sm:rounded-3xl border border-[#E2E8F0] p-6 sm:p-8 shadow-[0_10px_35px_-5px_rgba(14,59,84,0.07)]">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
      <div>
        <span class="text-[11px] font-bold uppercase tracking-wider text-[#0E3B54] bg-[#EBF3F7] px-3.5 py-1 rounded-full border border-[#0E3B54]/15">
          <i class="fa-solid fa-shield-halved text-[#75A015] mr-1"></i> Chuẩn mực Y khoa Minh bạch
        </span>
        <h4 class="text-[18px] sm:text-[20px] font-extrabold text-[#0E3B54] mt-1.5">Làm rõ: Quyền lợi bao gồm • Thuốc tùy chọn theo chỉ định • Không bao gồm</h4>
      </div>
      <span class="text-[12px] text-slate-500 italic"><i class="fa-solid fa-certificate text-[#75A015] mr-1"></i> Duyệt bởi Hội đồng Chuyên môn Qcare</span>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-6">
      <!-- Cột 1: Đã bao gồm trong gói -->
      <div class="bg-[#F0FDF4] rounded-2xl p-5 border border-emerald-200/90 flex flex-col justify-between shadow-xs">
        <div>
          <div class="flex items-center gap-2 text-emerald-800 font-extrabold text-[14px] mb-3.5 pb-2.5 border-b border-emerald-200/60">
            <i class="fa-solid fa-circle-check text-emerald-600 text-[17px]"></i> ĐÃ BAO GỒM TRONG GÓI
          </div>
          <ul class="space-y-2.5 text-[12.5px] text-slate-700 leading-relaxed">
            <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 mt-1 shrink-0 font-bold"></i> <span>Đầy đủ các buổi khám trực tiếp 1:1 cùng Bác sĩ chuyên khoa & Chuyên gia Dinh dưỡng theo lộ trình.</span></li>
            <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 mt-1 shrink-0 font-bold"></i> <span>Toàn bộ các lần đo phân tích thành phần cơ thể InBody đa tần số và chuyển hóa.</span></li>
            <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 mt-1 shrink-0 font-bold"></i> <span>Chuyên viên Care Advisor đồng hành theo dõi & rà soát nhật ký dinh dưỡng hàng tuần.</span></li>
            <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 mt-1 shrink-0 font-bold"></i> <span>Hạn mức xét nghiệm máu/chuyển hóa tương ứng từng gói (500k - 1.500k).</span></li>
            <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-600 mt-1 shrink-0 font-bold"></i> <span>Hợp đồng bảo đảm cam kết hoàn tiền tài chính theo số kg chưa đạt.</span></li>
          </ul>
        </div>
      </div>

      <!-- Cột 2: Thuốc (Tùy chọn theo chỉ định y khoa) -->
      <div class="bg-[#FFFBEB] rounded-2xl p-5 border border-amber-300/90 flex flex-col justify-between shadow-xs">
        <div>
          <div class="flex items-center gap-2 text-amber-900 font-extrabold text-[14px] mb-3.5 pb-2.5 border-b border-amber-200">
            <i class="fa-solid fa-syringe text-amber-600 text-[17px]"></i> THUỐC (TÙY CHỌN Y KHOA)
          </div>
          <ul class="space-y-2.5 text-[12.5px] text-slate-800 leading-relaxed">
            <li class="flex items-start gap-2"><i class="fa-solid fa-circle-info text-amber-600 mt-1 shrink-0"></i> <span><strong>Không hứa dùng thuốc cho mọi khách:</strong> Thuốc chỉ được chỉ định khi Bác sĩ đánh giá thực sự cần thiết dựa trên chỉ số sinh hóa & tiền sử bệnh.</span></li>
            <li class="flex items-start gap-2"><i class="fa-solid fa-circle-info text-amber-600 mt-1 shrink-0"></i> <span><strong>Không bắt buộc dùng thuốc:</strong> Khách hàng có quyền từ chối thuốc hoặc ngưng dùng khi gặp bất kỳ khó chịu nào.</span></li>
            <li class="flex items-start gap-2"><i class="fa-solid fa-circle-info text-amber-600 mt-1 shrink-0"></i> <span><strong>Quyền lợi cam kết bảo toàn:</strong> Phác đồ không dùng thuốc vẫn được bảo toàn trọn vẹn quyền lợi cam kết hoàn tiền theo kg như đã thỏa thuận.</span></li>
          </ul>
        </div>
      </div>

      <!-- Cột 3: Không bao gồm & Chi phí phát sinh -->
      <div class="bg-[#F8FAFC] rounded-2xl p-5 border border-slate-200/90 flex flex-col justify-between shadow-xs">
        <div>
          <div class="flex items-center gap-2 text-slate-800 font-extrabold text-[14px] mb-3.5 pb-2.5 border-b border-slate-200">
            <i class="fa-solid fa-circle-xmark text-slate-500 text-[17px]"></i> KHÔNG BAO GỒM / PHÁT SINH
          </div>
          <ul class="space-y-2.5 text-[12.5px] text-slate-700 leading-relaxed">
            <li class="flex items-start gap-2"><i class="fa-solid fa-xmark text-slate-400 mt-1 shrink-0 font-bold"></i> <span>Các xét nghiệm chuyên sâu ngoài danh mục gói (nếu phát sinh chỉ định tầm soát riêng từ bệnh viện).</span></li>
            <li class="flex items-start gap-2"><i class="fa-solid fa-xmark text-slate-400 mt-1 shrink-0 font-bold"></i> <span>Thuốc điều trị bệnh lý nền chuyên biệt khác (tim mạch, huyết áp, tiểu đường mạn tính...).</span></li>
            <li class="flex items-start gap-2"><i class="fa-solid fa-xmark text-slate-400 mt-1 shrink-0 font-bold"></i> <span>Sản phẩm dinh dưỡng, thực phẩm bổ sung mua thêm ngoài gói tại Metabolic Market.</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CAM KẾT & CÔNG CỤ MINH HỌA HOÀN PHÍ (SIMULATOR) -->
<section id="cam-ket" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-8 sm:py-12">
  <div class="bg-gradient-to-br from-[#1E293B] to-[#0F172A] rounded-2xl sm:rounded-3xl md:rounded-[32px] p-5 sm:p-8 md:p-12 text-white overflow-hidden shadow-xl">
    <div class="grid lg:grid-cols-12 gap-8 items-center">
      
      <!-- Cột trái: Diễn giải chính sách -->
      <div class="lg:col-span-6">
        <div class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#A3D129] text-[11px] font-bold uppercase tracking-wider mb-3">Minh bạch tài chính</div>
        <h2 class="text-[26px] sm:text-[34px] font-extrabold leading-tight">Cam kết hoàn phí theo kg chưa đạt</h2>
        <p class="mt-3 text-[14px] text-slate-300 leading-relaxed">
          Cam kết là bằng chứng về trách nhiệm dịch vụ y khoa. Nếu hết thời hạn thỏa thuận mà bạn chưa đạt đủ số kg đã ký, Gọn Khoẻ sẽ hoàn lại phí tương ứng theo công thức minh bạch:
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

      <!-- Cột phải: Công cụ tương tác minh họa -->
      <div class="lg:col-span-6 bg-white text-slate-800 rounded-2xl p-5 sm:p-7 shadow-2xl">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div>
            <h3 class="font-bold text-[16px] text-slate-900">Công cụ minh họa hoàn phí</h3>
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

          <div id="refund-status-note" class="bg-slate-50 p-3 rounded-xl border border-slate-200 text-[12px] text-slate-600 leading-relaxed">
            <!-- Dynamic text by JS -->
          </div>

          <a href="#dang-ky" class="w-full h-11 rounded-full bg-[#A2CF27] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center gap-1.5 hover:bg-[#8FB922] transition shadow-md">
            Tìm hiểu chính sách cam kết <i class="fa-solid fa-arrow-right text-[11px]"></i>
          </a>
          <button type="button" onclick="openCommitmentModal()" class="w-full text-center text-[12px] text-slate-500 hover:text-[#0E3B54] font-semibold underline underline-offset-4 mt-2 transition">
            <i class="fa-solid fa-file-contract mr-1 text-[#75A015]"></i> Xem chi tiết điều khoản & chính sách hoàn phí (Hiệu lực: 27/10/2026)
          </button>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- MODAL ĐIỀU KHOẢN & CHÍNH SÁCH CAM KẾT HOÀN PHÍ (Mã 17, 18, 20 P0) -->
<div id="commitment-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden">
  <div class="bg-white rounded-2xl sm:rounded-3xl max-w-[680px] w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden border border-[#F5EFE6]">
    <div class="p-4 sm:p-6 bg-[#0E3B54] text-white flex items-center justify-between">
      <div class="flex items-center gap-2.5">
        <span class="w-9 h-9 rounded-full bg-[#A2CF27] text-[#0E3B54] grid place-items-center text-[15px]"><i class="fa-solid fa-file-shield"></i></span>
        <div>
          <h3 class="font-extrabold text-[16px] sm:text-[18px]">Chính sách & Điều khoản Cam kết Hoàn phí</h3>
          <p class="text-[11px] text-slate-300">Phiên bản 1.0 • Có hiệu lực từ ngày 27/10/2026</p>
        </div>
      </div>
      <button type="button" onclick="closeCommitmentModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white grid place-items-center transition"><i class="fa-solid fa-xmark text-[14px]"></i></button>
    </div>

    <div class="p-5 sm:p-6 overflow-y-auto space-y-4 text-[13px] text-slate-700 leading-relaxed">
      <div class="bg-blue-50 p-3.5 rounded-xl border border-blue-200 text-blue-900">
        <strong>Nguyên tắc cốt lõi:</strong> Cam kết là bằng chứng về trách nhiệm dịch vụ y khoa và sự tôn trọng của Qcare đối với khách hàng. Cam kết được ghi nhận bằng văn bản thỏa thuận có chữ ký của Bác sĩ phụ trách chuyên môn.
      </div>

      <div>
        <h4 class="font-bold text-slate-900 text-[14px] flex items-center gap-1.5"><i class="fa-solid fa-calculator text-[#75A015]"></i> 1. Công thức và cơ sở tính hoàn phí (P)</h4>
        <p class="mt-1">Số tiền hoàn trả (H) được tính theo công thức: <strong>H = P × (K - A) / K</strong></p>
        <ul class="list-disc pl-5 mt-1.5 space-y-1 text-slate-600 text-[12.5px]">
          <li><strong>P (Cơ sở tính phí):</strong> Toàn bộ số tiền thực tế khách hàng thanh toán cho gói dịch vụ sau khi trừ ưu đãi hợp lệ được duyệt (ví dụ gói thử nghiệm pilot GỌN 5 là 17.500.000đ). Trường hợp thanh toán theo nhiều đợt, nếu hoàn tất các đợt thì P là toàn bộ giá gói đã ký.</li>
          <li><strong>K (Mục tiêu thỏa thuận):</strong> Số kg cam kết được Bác sĩ chuyên khoa xác nhận trong thỏa thuận ban đầu dựa trên hồ sơ thể trạng.</li>
          <li><strong>A (Kết quả thực tế):</strong> Số kg giảm thực tế được đo kiểm trên cân chuẩn tại cơ sở (A = Cân nặng ban đầu W0 - Cân nặng kết thúc W1).</li>
        </ul>
      </div>

      <div>
        <h4 class="font-bold text-slate-900 text-[14px] flex items-center gap-1.5"><i class="fa-solid fa-arrows-split-up-and-left text-[#75A015]"></i> 2. Cơ chế chặn biên & Giới hạn hoàn phí</h4>
        <ul class="list-disc pl-5 mt-1 space-y-1 text-slate-600 text-[12.5px]">
          <li><strong>Đạt hoặc vượt mục tiêu (A ≥ K):</strong> H = 0 đ (Khách hàng đạt toàn bộ mục tiêu thỏa thuận).</li>
          <li><strong>Đạt một phần (0 < A < K):</strong> Khách hàng được hoàn trả đúng số tiền tương ứng với phần kg chưa đạt.</li>
          <li><strong>Không giảm hoặc tăng cân (A ≤ 0):</strong> Khách hàng được hoàn tối đa toàn bộ giá gói dịch vụ (H = P). Số tiền hoàn không âm và không vượt quá P.</li>
        </ul>
      </div>

      <div>
        <h4 class="font-bold text-slate-900 text-[14px] flex items-center gap-1.5"><i class="fa-solid fa-clock-rotate-left text-[#75A015]"></i> 3. Thời hạn giải quyết & Quyền gia hạn miễn phí</h4>
        <p class="mt-1 text-slate-600 text-[12.5px]">
          Tại mốc kết thúc gói, nếu chưa đạt đủ K kg, khách hàng được quyền tự do lựa chọn 1 trong 2 phương án:
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-2">
          <div class="p-3 rounded-xl border border-rose-200 bg-rose-50/40">
            <strong class="text-rose-800 block text-[13px]">(1) Quyết toán hoàn tiền:</strong>
            <span class="text-[12px] text-slate-600">Qcare chuyển hoàn số tiền H trực tiếp vào tài khoản ngân hàng của bạn trong vòng <strong>7 ngày làm việc</strong>.</span>
          </div>
          <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50/40">
            <strong class="text-emerald-800 block text-[13px]">(2) Gia hạn đồng hành:</strong>
            <span class="text-[12px] text-slate-600">Tự nguyện nhận thêm <strong>2-6 tuần</strong> đồng hành cùng Bác sĩ và chuyên gia dinh dưỡng hoàn toàn miễn phí.</span>
          </div>
        </div>
      </div>

      <div>
        <h4 class="font-bold text-slate-900 text-[14px] flex items-center gap-1.5"><i class="fa-solid fa-user-doctor text-[#75A015]"></i> 4. Quy định về thuốc & Lý do chuyên môn y tế</h4>
        <p class="mt-1 text-slate-600 text-[12.5px]">
          Việc từ chối thuốc, không dung nạp thuốc hoặc Bác sĩ quyết định ngưng thuốc vì an toàn sức khỏe <strong>không làm mất quyền lợi cam kết hoàn phí</strong>. Khách hàng vẫn được chuyển sang phác đồ Dinh dưỡng - Vận động chuyên sâu và bảo toàn trọn vẹn quyền lợi tài chính.
        </p>
      </div>
    </div>

    <div class="p-4 bg-slate-50 border-t border-slate-200 flex justify-end">
      <button type="button" onclick="closeCommitmentModal()" class="px-5 py-2.5 rounded-full bg-[#0E3B54] text-white text-[13px] font-bold hover:bg-[#144f6f] transition">Đã hiểu & Đóng</button>
    </div>
  </div>
</div>

<!-- LỘ TRÌNH 3 BƯỚC THỰC HIỆN -->
<section id="lo-trinh" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-8 sm:py-14">
  <div class="text-center max-w-[680px] mx-auto mb-10">
    <div class="inline-block px-3 py-1 rounded-full bg-[#F2F9DE] text-[#4A6B0A] border border-[#A2CF27]/30 text-[11px] font-bold uppercase tracking-wider mb-2">Quy trình y khoa</div>
    <h2 class="text-[26px] sm:text-[32px] font-extrabold text-slate-900">Hành trình 3 bước tại Gọn Khoẻ</h2>
    <p class="mt-2 text-[13px] sm:text-[14px] text-slate-600">Từ đánh giá thể trạng, xác nhận đủ điều kiện đến đồng hành điều trị và bảo đảm quyền lợi tài chính.</p>
  </div>

  <div id="timeline-section" class="relative bg-white rounded-2xl sm:rounded-3xl md:rounded-[32px] border border-[#F5EFE6] p-5 sm:p-8 md:p-10 soft-shadow">
    <div class="timeline-line"><div id="timeline-progress" class="timeline-progress"></div></div>
    
    <div class="ml-6 sm:ml-10 md:ml-12 grid gap-8 sm:gap-12">
      <!-- Bước 1 -->
      <div class="reveal">
        <div class="flex items-center gap-2">
          <span class="inline-block px-3 py-1 rounded-full bg-[#A2CF27] text-[#0E3B54] text-[11px] font-bold shadow-xs">BƯỚC 01</span>
          <span class="text-[12px] text-[#0E3B54] font-bold">CHECK 5 phút & Khám Bác sĩ</span>
        </div>
        <h3 class="mt-2.5 text-[20px] sm:text-[24px] font-bold text-slate-900">Đánh giá thể trạng ban đầu</h3>
        <p class="mt-1.5 text-[13px] sm:text-[14px] text-slate-600 max-w-[640px] leading-relaxed">
          30 - 45 phút đánh giá chuyên sâu cùng Bác sĩ: đo InBody phân tích mỡ nội tạng/cơ nạc, đo chuyển hóa nghỉ, xét nghiệm sinh hóa theo chỉ định và đánh giá thói quen ăn uống. Hỗ trợ bạn hiểu rõ các yếu tố ảnh hưởng khiến việc kiểm soát cân nặng gặp khó khăn. Phí khám <?php echo $check_fee_disp; ?> được khấu trừ toàn bộ vào gói khi đăng ký.
        </p>
      </div>

      <!-- Bước 2 -->
      <div class="reveal">
        <div class="flex items-center gap-2">
          <span class="inline-block px-3 py-1 rounded-full bg-[#F5EFE6] text-slate-800 text-[11px] font-bold">BƯỚC 02</span>
          <span class="text-[12px] text-slate-500 font-bold">Xác nhận điều kiện & Ký thỏa thuận</span>
        </div>
        <h3 class="mt-2.5 text-[20px] sm:text-[24px] font-bold text-slate-900">Thiết lập phác đồ cá nhân hóa</h3>
        <p class="mt-1.5 text-[13px] sm:text-[14px] text-slate-600 max-w-[640px] leading-relaxed">
          Bác sĩ xác nhận mục tiêu số kg cam kết (K) và cân nặng ban đầu (W0). Xây dựng phác đồ kết hợp Y khoa - Dinh dưỡng món Việt linh hoạt - Vận động phù hợp. Ký thỏa thuận cam kết trách nhiệm dịch vụ và tài chính minh bạch trước khi bắt đầu.
        </p>
      </div>

      <!-- Bước 3 -->
      <div class="reveal">
        <div class="flex items-center gap-2">
          <span class="inline-block px-3 py-1 rounded-full bg-[#F5EFE6] text-slate-800 text-[11px] font-bold">BƯỚC 03</span>
          <span class="text-[12px] text-slate-500 font-bold">Đồng hành & Nghiệm thu cam kết</span>
        </div>
        <h3 class="mt-2.5 text-[20px] sm:text-[24px] font-bold text-slate-900">Theo dõi 24/7 & Quyết toán quyền lợi</h3>
        <p class="mt-1.5 text-[13px] sm:text-[14px] text-slate-600 max-w-[640px] leading-relaxed">
          Check-in hàng tuần qua App, bác sĩ rà soát nhật ký và điều chỉnh calo liên tục. Tại mốc kết thúc, cân đo kiểm tra W1 tại cơ sở. Nếu đạt mục tiêu: chuyển tiếp duy trì KEEP; nếu chưa đạt: hoàn tiền phần kg còn thiếu trong 7 ngày hoặc đồng hành miễn phí thêm.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- BÁC SĨ & KHOA HỌC CHUYỂN HÓA (KIẾN THỨC) -->
<section id="khoa-hoc" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-8 sm:py-12 relative">
  <span id="kien-thuc" class="absolute -top-20"></span>
  <div class="reveal grid md:grid-cols-2 gap-6 bg-[#1E293B] rounded-2xl sm:rounded-3xl md:rounded-[32px] p-5 sm:p-8 md:p-10 text-white overflow-hidden shadow-xl">
    <div class="rounded-xl sm:rounded-[20px] overflow-hidden max-h-[300px] md:max-h-none">
      <img src="<?php echo base_url(); ?>images/main2.webp" class="w-full h-full object-cover" alt="Bác sĩ Qcare">
    </div>
    <div class="flex flex-col justify-between">
      <div>
        <div class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#A3D129] text-[11px] font-bold uppercase tracking-wider mb-2">Hệ điều hành chuyển hóa</div>
        <h2 class="text-[24px] sm:text-[30px] font-bold leading-tight">Cơ chế khoa học đằng sau kết quả</h2>
        <p class="mt-3 text-[13px] sm:text-[14px] text-slate-300 leading-relaxed">
          Giảm cân không phải là ý chí đơn thuần. Đó là một phương trình y sinh: Năng lượng vào - ra, tỷ lệ cơ nạc, kháng insulin và hormone đói no.
        </p>
        
        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-[12px]">
          <div class="bg-white/10 rounded-xl p-3 flex items-center gap-2.5">
            <i class="fa-solid fa-bolt text-[#F59E0B] text-[16px] flex-shrink-0"></i>
            <span><strong>RMR:</strong> Đo tốc độ đốt calo nghỉ ngơi</span>
          </div>
          <div class="bg-white/10 rounded-xl p-3 flex items-center gap-2.5">
            <i class="fa-solid fa-dumbbell text-[#A3D129] text-[16px] flex-shrink-0"></i>
            <span><strong>Cơ nạc:</strong> Tăng tỷ lệ cơ để đốt mỡ nền</span>
          </div>
          <div class="bg-white/10 rounded-xl p-3 flex items-center gap-2.5">
            <i class="fa-solid fa-dna text-[#FB923C] text-[16px] flex-shrink-0"></i>
            <span><strong>Nội tiết:</strong> Kiểm soát nhạy cảm Insulin</span>
          </div>
          <div class="bg-white/10 rounded-xl p-3 flex items-center gap-2.5">
            <i class="fa-solid fa-moon text-[#C084FC] text-[16px] flex-shrink-0"></i>
            <span><strong>Giấc ngủ & Stress:</strong> Cân bằng Ghrelin</span>
          </div>
        </div>
      </div>

      <div class="mt-6 pt-4 border-t border-white/10 flex items-center gap-3">
        <div class="w-11 h-11 rounded-full bg-[#0E3B54] text-white grid place-items-center font-bold text-[18px]">
          <i class="fa-solid fa-user-doctor"></i>
        </div>
        <div>
          <div class="font-bold text-[14px]"><?php echo !empty($doctor_name) ? $doctor_name : 'ThS.BS Lê Minh Quang & Đội ngũ Chuyên gia'; ?></div>
          <div class="text-[11px] text-slate-400"><?php echo !empty($doctor_spec) ? $doctor_spec : 'Chuyên khoa Nội tiết • Tiểu đường • Y học chuyển hóa'; ?></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ĐỘI NGŨ CHUYÊN MÔN QCARE & MÔ HÌNH CHĂM SÓC KẾT HỢP TẠI CƠ SỞ / TẠI NHÀ (Mã 09 P1) -->
<section id="doi-ngu-qcare" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-8 sm:py-14">
  <div class="text-center max-w-[760px] mx-auto mb-10">
    <div class="inline-block px-3.5 py-1 rounded-full bg-[#EBF3F7] text-[#0E3B54] text-[11px] font-bold uppercase tracking-wider mb-2 border border-[#0E3B54]/15">
      <i class="fa-solid fa-hospital-user text-[#75A015] mr-1"></i> Đơn vị vận hành chuyên môn: Qcare Medical
    </div>
    <h2 class="text-[26px] sm:text-[34px] font-extrabold text-slate-900">Đội ngũ Y khoa & Mô hình Chăm sóc kết hợp</h2>
    <p class="mt-2 text-[13px] sm:text-[14px] text-slate-600">
      Phối hợp nhịp nhàng giữa thăm khám trực tiếp cùng Bác sĩ tại phòng khám và đồng hành từ xa sát sao tại nhà, giúp bạn giảm cân bền vững mà không bị gián đoạn công việc.
    </p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
    <!-- Cột trái: Mô hình Chăm sóc kết hợp (Tại nhà & Tại cơ sở) -->
    <div class="lg:col-span-7 bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 border border-[#F5EFE6] soft-shadow flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-5">
          <h3 class="text-[17px] sm:text-[19px] font-bold text-slate-900 flex items-center gap-2">
            <span class="w-8 h-8 rounded-full bg-[#F2F9DE] text-[#4A6B0A] grid place-items-center text-[13px]"><i class="fa-solid fa-arrows-split-up-and-left"></i></span>
            Mô hình Chăm sóc Kết hợp (Hybrid Care)
          </h3>
          <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">Tiêu chuẩn Qcare</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Nhánh 1: Tại nhà (Hỗ trợ từ xa 1:1) -->
          <div class="bg-[#FFFBF5] rounded-xl p-4 border border-[#F5EFE6]">
            <div class="text-[13px] font-bold text-[#0E3B54] flex items-center gap-1.5 mb-2">
              <i class="fa-solid fa-house-chimney-medical text-[#75A015]"></i> HỖ TRỢ TẠI NHÀ (TỪ XA)
            </div>
            <p class="text-[11.5px] text-slate-500 mb-3">Thuận tiện, không cần di chuyển liên tục</p>
            <ul class="space-y-2 text-[12px] text-slate-700">
              <li class="flex items-start gap-1.5"><i class="fa-solid fa-check text-emerald-600 mt-0.5 text-[11px]"></i> <span>Rà soát nhật ký calo món Việt mỗi ngày qua App.</span></li>
              <li class="flex items-start gap-1.5"><i class="fa-solid fa-check text-emerald-600 mt-0.5 text-[11px]"></i> <span>Chuyên gia dinh dưỡng hướng dẫn cách ăn ngoài tiệc tùng.</span></li>
              <li class="flex items-start gap-1.5"><i class="fa-solid fa-check text-emerald-600 mt-0.5 text-[11px]"></i> <span>Care Advisor nhắc lịch, giải đáp thắc mắc sức khỏe tức thì.</span></li>
              <li class="flex items-start gap-1.5"><i class="fa-solid fa-check text-emerald-600 mt-0.5 text-[11px]"></i> <span>Theo dõi chỉ số huyết áp, đường huyết tại nhà khi có chỉ định.</span></li>
            </ul>
          </div>

          <!-- Nhánh 2: Tại cơ sở (Khám trực tiếp) -->
          <div class="bg-[#EBF3F7]/50 rounded-xl p-4 border border-[#0E3B54]/15">
            <div class="text-[13px] font-bold text-[#0E3B54] flex items-center gap-1.5 mb-2">
              <i class="fa-solid fa-stethoscope text-[#0E3B54]"></i> TẠI CƠ SỞ (KHÁM TRỰC TIẾP)
            </div>
            <p class="text-[11.5px] text-slate-500 mb-3">Khi nào cần đặt lịch đến phòng khám</p>
            <ul class="space-y-2 text-[12px] text-slate-700">
              <li class="flex items-start gap-1.5"><i class="fa-solid fa-location-dot text-[#0E3B54] mt-0.5 text-[11px]"></i> <span><strong>Buổi đầu CHECK:</strong> Đo InBody đa tần số, đo chuyển hóa nghỉ & xét nghiệm máu.</span></li>
              <li class="flex items-start gap-1.5"><i class="fa-solid fa-location-dot text-[#0E3B54] mt-0.5 text-[11px]"></i> <span><strong>Mốc định kỳ (mỗi 4 tuần):</strong> Bác sĩ thăm khám lâm sàng & tái đánh giá mỡ nội tạng.</span></li>
              <li class="flex items-start gap-1.5"><i class="fa-solid fa-location-dot text-[#0E3B54] mt-0.5 text-[11px]"></i> <span><strong>Buổi kết thúc:</strong> Cân đo chuẩn W1 nghiệm thu cam kết hoàn phí.</span></li>
              <li class="flex items-start gap-1.5"><i class="fa-solid fa-location-dot text-[#0E3B54] mt-0.5 text-[11px]"></i> <span>Khi có dấu hiệu bất thường cần Bác sĩ can thiệp y khoa.</span></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="mt-5 pt-3.5 border-t border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-[12px] text-slate-600">
        <div><i class="fa-solid fa-map-location-dot text-[#75A015] mr-1"></i> Cơ sở: <strong>Tân Bình (Cộng Hòa)</strong> & <strong>Tân Hưng (Garden Court 2)</strong></div>
        <a href="#dang-ky" class="text-[#0E3B54] font-bold hover:underline">Đặt lịch khám cơ sở gần nhất <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
      </div>
    </div>

    <!-- Cột phải: Hồ sơ Đội ngũ Bác sĩ Qcare -->
    <div class="lg:col-span-5 bg-gradient-to-b from-[#1E293B] to-[#0E3B54] text-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 shadow-xl flex flex-col justify-between">
      <div>
        <div class="flex items-center gap-3 pb-4 border-b border-white/10">
          <div class="w-12 h-12 rounded-full bg-[#A2CF27] text-[#0E3B54] grid place-items-center font-black text-[20px]">
            <i class="fa-solid fa-user-doctor"></i>
          </div>
          <div>
            <h3 class="font-extrabold text-[16px] text-white"><?php echo !empty($doctor_name) ? $doctor_name : 'ThS.BS Lê Minh Quang & Đội ngũ Chuyên gia'; ?></h3>
            <p class="text-[11px] text-[#A3D129] font-medium"><?php echo !empty($doctor_spec) ? $doctor_spec : 'Chuyên khoa Nội tiết • Tiểu đường • Y học chuyển hóa'; ?></p>
          </div>
        </div>

        <div class="mt-4 space-y-3 text-[12.5px] text-slate-300 leading-relaxed">
          <p>
            Đội ngũ phụ trách chuyên môn tại <strong>Gọn Khoẻ by Qcare</strong> gồm các Bác sĩ chuyên khoa Nội tiết - Chuyển hóa, Bác sĩ Dinh dưỡng lâm sàng và Dược sĩ lâm sàng giàu kinh nghiệm.
          </p>
          <div class="space-y-2 pt-1">
            <div class="flex items-start gap-2">
              <i class="fa-solid fa-circle-check text-[#A3D129] mt-1 shrink-0 text-[12px]"></i>
              <span><strong>Đội ngũ Bác sĩ có chứng chỉ hành nghề:</strong> Trực tiếp đánh giá tiền sử bệnh và phê duyệt chỉ số cam kết kg.</span>
            </div>
            <div class="flex items-start gap-2">
              <i class="fa-solid fa-circle-check text-[#A3D129] mt-1 shrink-0 text-[12px]"></i>
              <span><strong>Hội đồng Dinh dưỡng Lâm sàng:</strong> Lên thực đơn món Việt thực tế, không ép nhịn ăn tiêu cực.</span>
            </div>
            <div class="flex items-start gap-2">
              <i class="fa-solid fa-circle-check text-[#A3D129] mt-1 shrink-0 text-[12px]"></i>
              <span><strong>Bảo mật thông tin bệnh nhân:</strong> Cam kết không chia sẻ hồ sơ sức khỏe cho bất kỳ bên thứ ba hay nhãn hàng nào.</span>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-400">
        <span><i class="fa-solid fa-shield-halved text-[#A3D129] mr-1"></i> Tiêu chuẩn an toàn y khoa</span>
        <span class="text-slate-300 font-semibold">Qcare Healthcare System</span>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS (KẾT QUẢ THẬT) -->
<section id="ket-qua" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-6 sm:py-10">
  <h2 class="reveal text-[24px] sm:text-[28px] font-bold text-center text-slate-900">Kết quả thật • Trải nghiệm thật</h2>
  <div class="mt-6 sm:mt-8 max-w-[700px] mx-auto">
    <div class="testi-card bg-white rounded-2xl sm:rounded-[24px] p-5 sm:p-8 border border-[#F5EFE6] soft-shadow">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-full bg-[#EBF3F7] text-[#0E3B54] grid place-items-center font-bold text-[15px]">MA</div>
        <div>
          <div class="font-bold text-[14px] sm:text-[15px] text-slate-900">Minh Anh, 29 tuổi (Quận 1, TP.HCM)</div>
          <div class="text-[11px] sm:text-[12px] text-[#0E3B54] font-medium">-5.2kg sau gói GỌN 5 • Hội chứng PCOS</div>
        </div>
      </div>
      <p class="mt-3.5 text-[13px] sm:text-[14px] leading-[1.65] text-slate-600">
        "Trước đây mình từng thử đủ loại thuốc giảm cân và nhịn ăn nhưng cứ yo-yo. Ở Gọn Khoẻ, Bác sĩ giải thích cặn kẽ cơ chế chuyển hóa và cho mình thực đơn món Việt bình thường. Rất an tâm vì có hợp đồng cam kết rõ ràng."
      </p>
    </div>
    
    <div class="testi-card bg-white rounded-2xl sm:rounded-[24px] p-5 sm:p-8 border border-[#F5EFE6] soft-shadow" style="display:none">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-full bg-[#FFF7ED] text-[#EA580C] grid place-items-center font-bold text-[15px]">QB</div>
        <div>
          <div class="font-bold text-[14px] sm:text-[15px] text-slate-900">Quốc Bảo, 36 tuổi (Bình Thạnh, TP.HCM)</div>
          <div class="text-[11px] sm:text-[12px] text-[#EA580C] font-medium">-10.4kg sau gói GỌN 10 • Kháng Insulin</div>
        </div>
      </div>
      <p class="mt-3.5 text-[13px] sm:text-[14px] leading-[1.65] text-slate-600">
        "Phác đồ 1:1 và app theo dõi hàng tuần giúp mình duy trì kỷ luật mà không cảm thấy bị áp lực. Không chỉ giảm mỡ bụng mà chỉ số đường huyết và mỡ máu khi xét nghiệm lại cải thiện rất rõ rệt."
      </p>
    </div>

    <div class="testi-card bg-white rounded-2xl sm:rounded-[24px] p-5 sm:p-8 border border-[#F5EFE6] soft-shadow" style="display:none">
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-full bg-[#F0FDF4] text-[#16A34A] grid place-items-center font-bold text-[15px]">LC</div>
        <div>
          <div class="font-bold text-[14px] sm:text-[15px] text-slate-900">Lan Chi, 43 tuổi (TP. Thủ Đức)</div>
          <div class="text-[11px] sm:text-[12px] text-[#16A34A] font-medium">-3.5kg sau gói GỌN 3 • Tiền mãn kinh</div>
        </div>
      </div>
      <p class="mt-3.5 text-[13px] sm:text-[14px] leading-[1.65] text-slate-600">
        "Bác sĩ và chuyên gia dinh dưỡng rất ân cần, giải thích kỹ từng mốc xét nghiệm. Lần đầu tiên giảm cân mà mình thấy ngủ ngon hơn, tràn đầy năng lượng chứ không hề mệt mỏi."
      </p>
    </div>

    <div class="mt-5 flex justify-center gap-2">
      <button class="testi-dot w-2.5 h-2.5 rounded-full bg-[#A2CF27]"></button>
      <button class="testi-dot w-2.5 h-2.5 rounded-full bg-[#E8DDD0]"></button>
      <button class="testi-dot w-2.5 h-2.5 rounded-full bg-[#E8DDD0]"></button>
    </div>
  </div>
</section>

<!-- FAQ SECTION -->
<section id="faq" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-8 sm:py-12">
  <div class="text-center max-w-[680px] mx-auto mb-8">
    <div class="inline-block px-3 py-1 rounded-full bg-[#F2F9DE] text-[#4A6B0A] border border-[#A2CF27]/30 text-[11px] font-bold uppercase tracking-wider mb-2">Giải đáp thắc mắc</div>
    <h2 class="text-[26px] sm:text-[32px] font-extrabold text-slate-900">Câu hỏi thường gặp</h2>
    <p class="mt-2 text-[13px] sm:text-[14px] text-slate-600">Những điều bạn cần biết về gói khám, cam kết tài chính và quy trình đồng hành.</p>
  </div>

  <div class="max-w-[800px] mx-auto space-y-3 faq-item">
    <details class="bg-white rounded-2xl border border-[#F5EFE6] p-4 sm:p-5 soft-shadow" open>
      <summary class="flex justify-between items-center font-bold text-[14px] sm:text-[15px] text-slate-800">
        <span>Cam kết hoàn phí theo số kg hoạt động như thế nào?</span>
        <i class="fa-solid fa-chevron-down faq-icon text-[#75A015] text-[12px]"></i>
      </summary>
      <div class="mt-3 text-[13px] text-slate-600 leading-relaxed pt-2 border-t border-slate-100">
        Trước khi bắt đầu, Bác sĩ xác nhận số kg mục tiêu (K) và cân nặng ban đầu (W0) trong thỏa thuận. Nếu hết thời hạn thỏa thuận mà bạn chưa giảm đủ K kg, bạn sẽ được hoàn tiền theo công thức: <strong>H = P × (K - A) / K</strong> (trong đó A là số kg đã giảm, P là giá gói). Tiền hoàn sẽ được chuyển trực tiếp vào tài khoản ngân hàng của bạn trong vòng 7 ngày làm việc hoặc bạn có thể chọn tiếp tục đồng hành miễn phí thêm 2-6 tuần.
      </div>
    </details>

    <details class="bg-white rounded-2xl border border-[#F5EFE6] p-4 sm:p-5 soft-shadow">
      <summary class="flex justify-between items-center font-bold text-[14px] sm:text-[15px] text-slate-800">
        <span>Phí khám CHECK Bác sĩ <?php echo $check_fee_disp; ?> có được trừ vào gói không?</span>
        <i class="fa-solid fa-chevron-down faq-icon text-[#75A015] text-[12px]"></i>
      </summary>
      <div class="mt-3 text-[13px] text-slate-600 leading-relaxed pt-2 border-t border-slate-100">
        <strong>Có.</strong> Khi bạn tham gia buổi khám CHECK Bác sĩ trực tiếp (<?php echo $check_fee_disp; ?>), bạn được đo chỉ số cơ thể, xét nghiệm chuyển hóa và nhận kế hoạch 1 trang. Nếu bạn quyết định đăng ký gói giảm cân (GỌN 3, GỌN 5 hoặc GỌN 10) trong vòng 14 ngày, toàn bộ <?php echo $check_fee_disp; ?> sẽ được khấu trừ toàn bộ vào đợt thanh toán đầu tiên của gói.
      </div>
    </details>

    <details class="bg-white rounded-2xl border border-[#F5EFE6] p-4 sm:p-5 soft-shadow">
      <summary class="flex justify-between items-center font-bold text-[14px] sm:text-[15px] text-slate-800">
        <span>Tôi có bắt buộc phải dùng thuốc giảm cân không?</span>
        <i class="fa-solid fa-chevron-down faq-icon text-[#75A015] text-[12px]"></i>
      </summary>
      <div class="mt-3 text-[13px] text-slate-600 leading-relaxed pt-2 border-t border-slate-100">
        <strong>Hoàn toàn không bắt buộc.</strong> Thuốc chỉ được bác sĩ chỉ định khi thực sự cần thiết và có sự đồng thuận từ bạn. Việc từ chối dùng thuốc hoặc không dung nạp thuốc không làm ảnh hưởng đến quyền lợi cam kết hoàn phí của bạn.
      </div>
    </details>

    <details class="bg-white rounded-2xl border border-[#F5EFE6] p-4 sm:p-5 soft-shadow">
      <summary class="flex justify-between items-center font-bold text-[14px] sm:text-[15px] text-slate-800">
        <span>Những trường hợp nào không nhận vào gói cam kết kg tiêu chuẩn?</span>
        <i class="fa-solid fa-chevron-down faq-icon text-[#75A015] text-[12px]"></i>
      </summary>
      <div class="mt-3 text-[13px] text-slate-600 leading-relaxed pt-2 border-t border-slate-100">
        Theo quy chuẩn an toàn y khoa, người dưới 18 tuổi, phụ nữ mang thai hoặc đang cho con bú, người có nghi ngờ rối loạn ăn uống, bệnh lý nền chưa ổn định hoặc có mục tiêu thiếu cân sẽ được chuyển sang gói theo dõi chuyên biệt <strong>MEDICAL</strong>, không áp dụng gói kg thương mại thông thường.
      </div>
    </details>
  </div>
</section>

<!-- CTA / FORM ĐẶT LỊCH KHÁM CHECK BÁC SĨ -->
<section id="dang-ky" class="max-w-[1280px] mx-auto px-3.5 sm:px-6 py-8 sm:py-14">
  <div class="reveal bg-gradient-to-b from-[#F7FBEA] to-[#EEF7DA] rounded-2xl sm:rounded-3xl md:rounded-[32px] p-4 sm:p-8 md:p-12 text-center border border-[#A2CF27]/40 shadow-sm overflow-hidden">
    <div class="inline-block px-3.5 py-1 rounded-full bg-white text-[#4A6B0A] border border-[#A2CF27]/30 text-[11px] font-bold uppercase tracking-wider mb-2 shadow-xs">Khám trực tiếp 1:1 cùng Bác sĩ</div>
    <h2 class="text-[26px] sm:text-[34px] font-extrabold text-slate-900">Sẵn sàng bắt đầu hành trình Gọn Khoẻ?</h2>
    <p class="mt-2 text-[13px] sm:text-[15px] text-slate-600 max-w-[560px] mx-auto">
      Đặt lịch khám CHECK Bác sĩ (<?php echo $check_fee_disp; ?> - được khấu trừ toàn bộ vào gói). Đánh giá chỉ số, nhận kế hoạch cá nhân hóa và tư vấn cam kết hoàn phí.
    </p>
    
    <form class="mt-7 w-full max-w-[500px] mx-auto flex flex-col gap-3">
      <input id="form-name" placeholder="Họ và tên của bạn *" class="w-full max-w-full h-11 sm:h-12 rounded-full px-5 border border-slate-200 bg-white outline-none text-[13px] sm:text-[14px] focus:border-[#A2CF27] box-border">
      <input id="form-phone" placeholder="Số điện thoại (09xx xxx xxx) *" class="w-full max-w-full h-11 sm:h-12 rounded-full px-5 border border-slate-200 bg-white outline-none text-[13px] sm:text-[14px] focus:border-[#A2CF27] box-border">
      <select id="form-package" class="w-full max-w-full h-11 sm:h-12 rounded-full px-4 sm:px-5 pr-8 border border-slate-200 bg-white outline-none text-[13px] sm:text-[14px] text-slate-700 focus:border-[#A2CF27] box-border truncate">
        <option value="gon5">Quan tâm: Gói <?php echo ($p_gon5 && !empty($p_gon5['cproducts'])) ? $p_gon5['cproducts'] : 'GỌN 5'; ?> (<?php echo ($p_gon5 && !empty($p_gon5['cgioi_thieu'])) ? $p_gon5['cgioi_thieu'] : '12 tuần'; ?> - Phổ biến)</option>
        <option value="gon3">Quan tâm: Gói <?php echo ($p_gon3 && !empty($p_gon3['cproducts'])) ? $p_gon3['cproducts'] : 'GỌN 3'; ?> (<?php echo ($p_gon3 && !empty($p_gon3['cgioi_thieu'])) ? $p_gon3['cgioi_thieu'] : '8 tuần'; ?>)</option>
        <option value="gon10">Quan tâm: Gói <?php echo ($p_gon10 && !empty($p_gon10['cproducts'])) ? $p_gon10['cproducts'] : 'GỌN 10'; ?> (<?php echo ($p_gon10 && !empty($p_gon10['cgioi_thieu'])) ? $p_gon10['cgioi_thieu'] : '24 tuần'; ?>)</option>
        <option value="medical">Quan tâm: Gói <?php echo ($p_medical && !empty($p_medical['cproducts'])) ? $p_medical['cproducts'] : 'MEDICAL'; ?> (Bệnh nền & Tư vấn riêng)</option>
        <option value="check">Chỉ đặt lịch khám CHECK Bác sĩ (<?php echo $check_fee_disp; ?>)</option>
      </select>
      <button type="button" onclick="submitBookingForm()" class="w-full h-12 rounded-full bg-[#A2CF27] text-[#0E3B54] font-bold flex items-center justify-center gap-2 hover:bg-[#8FB922] transition text-[14px] sm:text-[15px] shadow-md cursor-pointer">
        Đặt lịch CHECK Bác sĩ ngay <i class="fa-solid fa-arrow-right text-[13px]"></i>
      </button>
      <div class="text-[11px] text-slate-500 mt-1">
        <i class="fa-solid fa-shield-halved text-[#75A015]"></i> Bảo mật y tế • Hotline: <strong><?php echo !empty($hotline) ? $hotline : '035.353.8887'; ?></strong>
      </div>
    </form>
  </div>
</section>

<script>
function openCommitmentModal() {
  var m = document.getElementById('commitment-modal');
  if (m) {
    m.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }
}
function closeCommitmentModal() {
  var m = document.getElementById('commitment-modal');
  if (m) {
    m.classList.add('hidden');
    document.body.style.overflow = '';
  }
}
// Đóng khi click ngoài backdrop
document.addEventListener('click', function(e) {
  var m = document.getElementById('commitment-modal');
  if (m && !m.classList.contains('hidden') && e.target === m) {
    closeCommitmentModal();
  }
});
</script>

<?php 
   $this->load->view('modules/mod_footer');
   $this->load->view('footer');
?>