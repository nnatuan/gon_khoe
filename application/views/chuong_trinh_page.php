<?php
  $this->load->view('header');
  $this->load->view('header_end');
  $this->load->view('modules/mod_header');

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
  $gon5_price_num  = $p_gon5 ? $p_gon5['fprice'] : 19500000;
  $gon5_price_disp = number_format($gon5_price_num, 0, ',', '.');
  $gon5_sale_num   = ($p_gon5 && !empty($p_gon5['fprice_sale'])) ? $p_gon5['fprice_sale'] : 17500000;
  $gon5_sale_disp  = number_format($gon5_sale_num, 0, ',', '.');
  $gon10_price_num  = $p_gon10 ? $p_gon10['fprice'] : 34900000;
  $gon10_price_disp = number_format($gon10_price_num, 0, ',', '.');
  $medical_price_disp = number_format($p_medical ? $p_medical['fprice'] : 18900000, 0, ',', '.');
  $keep_price_disp    = number_format($p_keep ? $p_keep['fprice'] : 2970000, 0, ',', '.');

  if (!function_exists('gx_render_features')) {
      function gx_render_features($detail_text) {
          if (empty($detail_text)) return '';
          $detail_text = trim($detail_text);
          if (strpos($detail_text, '<') !== false && strpos($detail_text, '>') !== false) {
              return preg_replace('/(<i[^>]*fa-syringe[^>]*><\/i>\s*){2,}/i', '<i aria-hidden="true" class="fa fa-syringe text-amber-600"></i> ', $detail_text);
          }
          return nl2br(htmlspecialchars($detail_text));
      }
  }
?>

<style>
.package-features p, .package-features li { display:flex; align-items:center; gap:10px; margin-bottom:9px; line-height:1.45; }
.package-features p:last-child, .package-features li:last-child { margin-bottom:0; }
.package-features i { color:#75A015; font-size:14px; width:18px; text-align:center; flex-shrink:0; }
</style>

<main class="max-w-[1280px] mx-auto px-3.5 sm:px-6 pt-5 sm:pt-8 pb-16 space-y-12">

  <!-- HEADER DANH MỤC TRUNG TÂM -->
  <section class="bg-white rounded-2xl sm:rounded-3xl border border-[#F5EFE6] soft-shadow p-5 sm:p-8 md:p-10">
    <div class="max-w-[820px]">
      <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EBF3F7] text-[#0E3B54] text-[11px] font-bold uppercase tracking-wider">
        <i class="fa-solid fa-hospital text-[#75A015]"></i> Danh mục đầy đủ của Trung tâm Gọn Khỏe Phú Mỹ Hưng
      </div>
      <h1 class="mt-2.5 text-[28px] sm:text-[38px] font-extrabold text-slate-900 leading-tight">
        Chương trình &amp; Bảng giá dịch vụ
      </h1>
      <p class="mt-2.5 text-[14px] sm:text-[15px] text-slate-600 leading-relaxed">
        Dành cho khách hàng đến khám trực tiếp tại <strong>Trung tâm Gọn Khỏe Phú Mỹ Hưng</strong> (<?php echo htmlspecialchars($address); ?>) và khách hàng liên hệ online trực tiếp với Gọn Khỏe. Thứ tự trình bày <strong>CHECK → LOSE → KEEP → REMIT</strong> chỉ mang tính phân nhóm — <strong>không phải lộ trình bắt buộc</strong>, bạn có thể chọn trực tiếp KEEP hoặc REMIT tùy mục tiêu.
      </p>
    </div>

    <!-- 4 NHÓM DỊCH VỤ ĐÚNG THỨ TỰ: CHECK -> LOSE -> KEEP -> REMIT -->
    <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      <a href="#nhom-check" class="group rounded-2xl p-4 bg-[#EDF5EF] border border-[#D8E7DC] hover:border-[#0F5132] transition">
        <div class="text-[11px] font-black uppercase tracking-wider text-[#0F5132]">01 • CHECK</div>
        <div class="mt-1 font-extrabold text-[16px] text-slate-900 group-hover:text-[#0F5132]">Đánh giá ban đầu</div>
        <p class="mt-1 text-[12px] text-slate-600">CHECK 5 phút, CHECK Plus &amp; Khám Bác sĩ 1:1</p>
      </a>
      <a href="#nhom-lose" class="group rounded-2xl p-4 bg-[#EBF3F7]/70 border border-[#CFE2EC] hover:border-[#0E3B54] transition">
        <div class="text-[11px] font-black uppercase tracking-wider text-[#0E3B54]">02 • LOSE</div>
        <div class="mt-1 font-extrabold text-[16px] text-slate-900 group-hover:text-[#0E3B54]">Quản lý cân nặng</div>
        <p class="mt-1 text-[12px] text-slate-600">GỌN 3, GỌN 5, GỌN 10 có theo dõi &amp; cam kết</p>
      </a>
      <a href="#nhom-keep" class="group rounded-2xl p-4 bg-[#FFFBEB] border border-amber-200/80 hover:border-amber-500 transition">
        <div class="text-[11px] font-black uppercase tracking-wider text-amber-800">03 • KEEP</div>
        <div class="mt-1 font-extrabold text-[16px] text-slate-900 group-hover:text-amber-800">Duy trì kết quả</div>
        <p class="mt-1 text-[12px] text-slate-600">Có thể chọn trực tiếp, giữ cân bền vững</p>
      </a>
      <a href="#nhom-remit" class="group rounded-2xl p-4 bg-[#F5F3FF] border border-purple-200/80 hover:border-purple-600 transition">
        <div class="text-[11px] font-black uppercase tracking-wider text-purple-800">04 • REMIT</div>
        <div class="mt-1 font-extrabold text-[16px] text-slate-900 group-hover:text-purple-800">Sức khỏe chuyển hóa</div>
        <p class="mt-1 text-[12px] text-slate-600">Chọn trực tiếp theo đánh giá bác sĩ</p>
      </a>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- NHÓM 01: CHECK – ĐÁNH GIÁ BAN ĐẦU                         -->
  <!-- ========================================================= -->
  <section id="nhom-check" class="scroll-mt-24">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
      <div>
        <span class="text-[11px] font-black uppercase tracking-wider text-[#0F5132] bg-[#EDF5EF] px-3 py-1 rounded-full">01 • CHECK</span>
        <h2 class="mt-2 text-[24px] sm:text-[30px] font-extrabold text-slate-900">Đánh giá ban đầu &amp; Khám Bác sĩ</h2>
      </div>
      <span class="text-[12px] text-slate-500">Nơi thu phí: Trung tâm Gọn Khỏe Phú Mỹ Hưng • Hiệu lực: 27/10/2026</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <!-- CHECK 5 phút -->
      <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2">
            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">Online • Miễn phí</span>
            <span class="text-[12px] font-semibold text-slate-500">~5 phút</span>
          </div>
          <h3 class="mt-2.5 text-[20px] font-extrabold text-slate-900">CHECK 5 phút</h3>
          <div class="mt-1 text-[22px] font-black text-emerald-700">0&nbsp;đ</div>
          <div class="mt-3 space-y-1.5 text-[12.5px] text-slate-600">
            <p><strong>Phù hợp với:</strong> Người muốn kiểm tra nhanh BMI, BMR, TDEE trước khi trao đổi.</p>
            <p><strong>Kênh thực hiện:</strong> Trực tuyến trên điện thoại / máy tính.</p>
            <p><strong>Quyền lợi:</strong> Xem kết quả sàng lọc ngay, không yêu cầu số điện thoại.</p>
            <p><strong>Khoản tính riêng:</strong> Không phát sinh.</p>
          </div>
        </div>
        <a href="<?php echo base_url(); ?>check?variant=quick" class="mt-5 w-full h-10 rounded-full bg-[#EDF5EF] hover:bg-[#DFEFE4] text-[#0F5132] font-bold text-[13px] flex items-center justify-center transition">Làm CHECK 5 phút</a>
      </div>

      <!-- CHECK Plus -->
      <div class="bg-white rounded-2xl p-5 border border-[#F5EFE6] soft-shadow flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2">
            <span class="text-[11px] font-bold text-[#0E3B54] bg-[#EBF3F7] px-2.5 py-0.5 rounded-full">Online • Miễn phí</span>
            <span class="text-[12px] font-semibold text-slate-500">5–8 phút</span>
          </div>
          <h3 class="mt-2.5 text-[20px] font-extrabold text-slate-900">CHECK Plus</h3>
          <div class="mt-1 text-[22px] font-black text-[#0E3B54]">0&nbsp;đ</div>
          <div class="mt-3 space-y-1.5 text-[12.5px] text-slate-600">
            <p><strong>Phù hợp với:</strong> Người có bệnh nền, đang dùng thuốc hoặc muốn gửi hồ sơ trước cho bác sĩ.</p>
            <p><strong>Kênh thực hiện:</strong> Trực tuyến (vào thẳng được, không cần làm bản ngắn trước).</p>
            <p><strong>Quyền lợi:</strong> Sàng lọc 6 bước (bệnh sử, cảnh báo, thuốc/dị ứng, lối sống) &amp; gửi bác sĩ Qcare.</p>
            <p><strong>Khoản tính riêng:</strong> Không phát sinh.</p>
          </div>
        </div>
        <a href="<?php echo base_url(); ?>check?variant=plus" class="mt-5 w-full h-10 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[13px] flex items-center justify-center transition">Làm CHECK Plus</a>
      </div>

      <!-- Khám CHECK Bác sĩ tại Trung tâm -->
      <div class="bg-white rounded-2xl p-5 border-2 border-[#A2CF27] soft-shadow flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2">
            <span class="text-[11px] font-bold text-[#4A6B0A] bg-[#F2F9DE] px-2.5 py-0.5 rounded-full">Tại Trung tâm Phú Mỹ Hưng</span>
            <span class="text-[12px] font-semibold text-slate-500">30–45 phút</span>
          </div>
          <h3 class="mt-2.5 text-[20px] font-extrabold text-slate-900">Khám CHECK Bác sĩ 1:1</h3>
          <div class="mt-1 text-[24px] font-black text-slate-900"><?php echo $check_fee_disp; ?></div>
          <div class="mt-3 space-y-1.5 text-[12.5px] text-slate-600">
            <p><strong>Phù hợp với:</strong> Người cần đánh giá thể trạng trực tiếp cùng Bác sĩ Nội tiết – Chuyển hóa.</p>
            <p><strong>Kênh thực hiện:</strong> Trực tiếp tại Trung tâm Gọn Khỏe Phú Mỹ Hưng.</p>
            <p><strong>Quyền lợi:</strong> Khám 1:1 cùng bác sĩ, đo InBody đa tần số, đo chuyển hóa nghỉ, tư vấn lộ trình; khấu trừ toàn bộ <?php echo $check_fee_disp; ?> vào gói khi đăng ký trong 14 ngày.</p>
            <p><strong>Khoản tính riêng:</strong> Xét nghiệm máu/sinh hóa theo chỉ định chuyên môn (nếu cần).</p>
          </div>
        </div>
        <a href="#dat-lich" onclick="selectBookingPackage('check')" class="mt-5 w-full h-10 rounded-full bg-[#A2CF27] hover:bg-[#8FB922] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center transition">Đặt lịch bác sĩ</a>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- NHÓM 02: LOSE – QUẢN LÝ CÂN NẶNG CÓ THEO DÕI              -->
  <!-- ========================================================= -->
  <section id="nhom-lose" class="scroll-mt-24">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
      <div>
        <span class="text-[11px] font-black uppercase tracking-wider text-[#0E3B54] bg-[#EBF3F7] px-3 py-1 rounded-full">02 • LOSE</span>
        <h2 class="mt-2 text-[24px] sm:text-[30px] font-extrabold text-slate-900">Chương trình Quản lý Cân nặng có Cam kết</h2>
        <p class="mt-1 text-[13px] text-slate-600">Áp dụng điều khoản cam kết hoàn phí theo số kg chưa đạt khi có xác nhận đủ điều kiện của Bác sĩ chuyên khoa.</p>
      </div>
      <button type="button" onclick="openCommitmentModal()" class="text-[12.5px] font-bold text-[#0E3B54] underline underline-offset-4 hover:text-[#75A015] cursor-pointer shrink-0">
        <i class="fa-solid fa-file-contract mr-1 text-[#75A015]"></i> Điều khoản cam kết hoàn phí (Hiệu lực 27/10/2026)
      </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 lg:gap-6 items-stretch">
      <!-- GỌN 3 -->
      <div class="package-card p-5 sm:p-6 flex flex-col justify-between bg-white">
        <div>
          <div class="flex justify-between items-start">
            <div>
              <span class="text-[11px] font-bold text-slate-400 uppercase">Phối hợp Tại chỗ + Online</span>
              <h3 class="text-[24px] font-extrabold text-slate-900 mt-0.5"><?php echo $p_gon3 ? $p_gon3['cproducts'] : 'GỌN 3'; ?></h3>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#F5EFE6] text-[12px] font-bold text-slate-700"><?php echo ($p_gon3 && !empty($p_gon3['cgioi_thieu'])) ? $p_gon3['cgioi_thieu'] : '8 tuần'; ?></span>
          </div>
          <div class="mt-3 pb-3 border-b border-slate-100">
            <div class="text-[28px] font-black text-slate-900 whitespace-nowrap"><?php echo $gon3_price_disp; ?> <span class="text-[14px] font-normal text-slate-500">đ</span></div>
            <div class="text-[12px] text-slate-500 mt-0.5">Phù hợp mục tiêu giảm nhẹ (~3 kg) • Đóng 2 đợt tại Trung tâm</div>
          </div>
          <div class="package-features mt-4 text-[12.5px] text-slate-700">
            <?php echo gx_render_features($p_gon3 ? $p_gon3['cdetail'] : ''); ?>
          </div>
          <div class="mt-4 pt-3 border-t border-slate-100 text-[11.5px] text-slate-500 space-y-1">
            <div><strong>Khoản tính riêng:</strong> Xét nghiệm vượt hạn mức 500k, thuốc bệnh nền khác, sản phẩm mua thêm ngoài gói.</div>
            <div><strong>Cam kết:</strong> Áp dụng công thức H = P × (K - A) / K hoặc gia hạn miễn phí tối đa 2 tuần.</div>
          </div>
        </div>
        <div class="mt-5 flex flex-col gap-2">
          <a href="#dat-lich" onclick="selectBookingPackage('gon3')" class="w-full h-10 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[13px] flex items-center justify-center transition">Trao đổi với Gọn Khỏe</a>
        </div>
      </div>

      <!-- GỌN 5 -->
      <div class="package-card popular p-5 sm:p-6 flex flex-col justify-between relative bg-gradient-to-b from-white to-[#F2F9DE]/30">
        <div class="package-badge-popular"><i class="fa-solid fa-star mr-1"></i> Gói phổ biến nhất</div>
        <div>
          <div class="flex justify-between items-start mt-2">
            <div>
              <span class="text-[11px] font-bold text-[#0E3B54] uppercase">Phối hợp Tại chỗ + Online</span>
              <h3 class="text-[24px] font-extrabold text-slate-900 mt-0.5"><?php echo $p_gon5 ? $p_gon5['cproducts'] : 'GỌN 5'; ?></h3>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#A2CF27] text-[#0E3B54] text-[12px] font-bold"><?php echo ($p_gon5 && !empty($p_gon5['cgioi_thieu'])) ? $p_gon5['cgioi_thieu'] : '12 tuần'; ?></span>
          </div>
          <div class="mt-3 pb-3 border-b border-[#EBF3F7]">
            <div class="text-[28px] font-black text-[#0E3B54] whitespace-nowrap"><?php echo $gon5_price_disp; ?> <span class="text-[14px] font-normal">đ</span></div>
            <div class="text-[12px] text-slate-500 mt-0.5">Phù hợp mục tiêu giảm vừa (~5 kg) • Đóng 3 đợt linh hoạt tại Trung tâm</div>
            <?php if (!empty($gon5_sale_disp) && $gon5_sale_num < $gon5_price_num): ?>
            <div class="mt-1.5 text-[11px] text-amber-800 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200 inline-block">
              <i class="fa-solid fa-tag mr-1"></i> Giá ưu đãi đã duyệt: <strong><?php echo $gon5_sale_disp; ?>&nbsp;đ</strong>
            </div>
            <?php endif; ?>
          </div>
          <div class="package-features mt-4 text-[12.5px] text-slate-700">
            <?php echo gx_render_features($p_gon5 ? $p_gon5['cdetail'] : ''); ?>
          </div>
          <div class="mt-4 pt-3 border-t border-[#EBF3F7] text-[11.5px] text-slate-500 space-y-1">
            <div><strong>Khoản tính riêng:</strong> Xét nghiệm vượt hạn mức 1.000k, thuốc bệnh nền khác, sản phẩm mua thêm ngoài gói.</div>
            <div><strong>Cam kết:</strong> Áp dụng công thức H = P × (K - A) / K hoặc gia hạn miễn phí tối đa 4 tuần.</div>
          </div>
        </div>
        <div class="mt-5 flex flex-col gap-2">
          <a href="#dat-lich" onclick="selectBookingPackage('gon5')" class="w-full h-10 rounded-full bg-[#A2CF27] hover:bg-[#8FB922] text-[#0E3B54] font-bold text-[13px] flex items-center justify-center transition shadow-sm">Trao đổi với Gọn Khỏe</a>
        </div>
      </div>

      <!-- GỌN 10 -->
      <div class="package-card p-5 sm:p-6 flex flex-col justify-between bg-white">
        <div>
          <div class="flex justify-between items-start">
            <div>
              <span class="text-[11px] font-bold text-slate-400 uppercase">Phối hợp Tại chỗ + Online</span>
              <h3 class="text-[24px] font-extrabold text-slate-900 mt-0.5"><?php echo $p_gon10 ? $p_gon10['cproducts'] : 'GỌN 10'; ?></h3>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#F5EFE6] text-[12px] font-bold text-slate-700"><?php echo ($p_gon10 && !empty($p_gon10['cgioi_thieu'])) ? $p_gon10['cgioi_thieu'] : '24 tuần'; ?></span>
          </div>
          <div class="mt-3 pb-3 border-b border-slate-100">
            <div class="text-[28px] font-black text-slate-900 whitespace-nowrap"><?php echo $gon10_price_disp; ?> <span class="text-[14px] font-normal text-slate-500">đ</span></div>
            <div class="text-[12px] text-slate-500 mt-0.5">Phù hợp mục tiêu giảm chuyên sâu (~10 kg) • Đóng 3 đợt tại Trung tâm</div>
          </div>
          <div class="package-features mt-4 text-[12.5px] text-slate-700">
            <?php echo gx_render_features($p_gon10 ? $p_gon10['cdetail'] : ''); ?>
          </div>
          <div class="mt-4 pt-3 border-t border-slate-100 text-[11.5px] text-slate-500 space-y-1">
            <div><strong>Khoản tính riêng:</strong> Xét nghiệm vượt hạn mức 1.500k, thuốc bệnh nền khác, sản phẩm mua thêm ngoài gói.</div>
            <div><strong>Cam kết:</strong> Áp dụng công thức H = P × (K - A) / K hoặc gia hạn miễn phí tối đa 6 tuần.</div>
          </div>
        </div>
        <div class="mt-5 flex flex-col gap-2">
          <a href="#dat-lich" onclick="selectBookingPackage('gon10')" class="w-full h-10 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[13px] flex items-center justify-center transition">Trao đổi với Gọn Khỏe</a>
        </div>
      </div>
    </div>

    <!-- BẢNG MINH BẠCH 3 CỘT -->
    <div class="mt-7 bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-7 shadow-xs">
      <h3 class="text-[16px] sm:text-[18px] font-extrabold text-[#0E3B54] mb-4">Làm rõ: Bao gồm trong gói • Thuốc tùy chọn theo chỉ định • Khoản tính riêng</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-[12.5px]">
        <div class="bg-[#F0FDF4] rounded-xl p-4 border border-emerald-200/80">
          <div class="font-extrabold text-emerald-800 mb-2"><i class="fa-solid fa-circle-check mr-1"></i> ĐÃ BAO GỒM</div>
          <ul class="space-y-1.5 text-slate-700">
            <li>• Các buổi khám trực tiếp 1:1 cùng Bác sĩ &amp; Chuyên gia Dinh dưỡng theo lịch gói.</li>
            <li>• Đo thành phần cơ thể InBody đa tần số &amp; theo dõi định kỳ.</li>
            <li>• Đồng hành rà soát nhật ký dinh dưỡng từ xa cùng Care Advisor.</li>
            <li>• Hạn mức xét nghiệm tương ứng từng gói (500k – 1.500k).</li>
          </ul>
        </div>
        <div class="bg-[#FFFBEB] rounded-xl p-4 border border-amber-300/80">
          <div class="font-extrabold text-amber-900 mb-2"><i class="fa-solid fa-syringe mr-1"></i> THUỐC (TÙY CHỌN Y KHOA)</div>
          <ul class="space-y-1.5 text-slate-800">
            <li>• Không hứa dùng thuốc cho mọi khách; chỉ chỉ định khi Bác sĩ đánh giá thực sự cần thiết.</li>
            <li>• Không bắt buộc dùng thuốc; khách có quyền từ chối hoặc ngưng khi có khó chịu.</li>
            <li>• Không quảng bá gói theo số liều thuốc; không dùng thuốc vẫn bảo toàn quyền lợi cam kết.</li>
          </ul>
        </div>
        <div class="bg-[#F8FAFC] rounded-xl p-4 border border-slate-200">
          <div class="font-extrabold text-slate-800 mb-2"><i class="fa-solid fa-circle-xmark mr-1"></i> KHOẢN TÍNH RIÊNG</div>
          <ul class="space-y-1.5 text-slate-700">
            <li>• Xét nghiệm chuyên sâu ngoài hạn mức gói (nếu có chỉ định riêng).</li>
            <li>• Thuốc điều trị bệnh lý nền mạn tính khác (tim mạch, tiểu đường, huyết áp...).</li>
            <li>• Thực phẩm/dinh dưỡng hỗ trợ mua thêm ngoài gói (nếu khách có nhu cầu).</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- NHÓM 03 & 04: KEEP (DUY TRÌ) & REMIT (CHUYỂN HÓA)         -->
  <!-- ========================================================= -->
  <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- 03 • KEEP -->
    <div id="nhom-keep" class="scroll-mt-24 bg-white rounded-2xl sm:rounded-3xl p-6 sm:p-8 border border-amber-200/80 soft-shadow flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between gap-2 flex-wrap">
          <span class="text-[11px] font-black uppercase tracking-wider text-amber-800 bg-amber-50 px-3 py-1 rounded-full">03 • KEEP • Chọn trực tiếp được</span>
          <span class="text-[12px] font-semibold text-slate-500">Kênh: Online / Phối hợp tại Trung tâm</span>
        </div>
        <h2 class="mt-3 text-[24px] font-extrabold text-slate-900"><?php echo $p_keep ? $p_keep['cproducts'] : 'GỌN KHOẺ KEEP – Duy trì kết quả'; ?></h2>
        <div class="mt-2 text-[22px] font-black text-slate-900"><?php echo ($p_keep && !empty($p_keep['cnote'])) ? $p_keep['cnote'] : ('Cơ bản: ' . $keep_price_disp . ' đ/quý • Plus: 4.470.000 đ/quý'); ?></div>
        <p class="mt-2.5 text-[13.5px] text-slate-600 leading-relaxed">
          <?php echo $p_keep ? $p_keep['cdescription'] : 'Theo dõi cân nặng, vòng eo, thói quen sinh hoạt và đánh giá lại định kỳ. Có thể tham gia trực tiếp mà không cần qua gói LOSE; không bắt buộc mua kèm hoặc gia hạn tự động.'; ?>
        </p>
        <div class="mt-4 space-y-1.5 text-[12.5px] text-slate-700">
          <div>• <strong>Phù hợp với:</strong> Người đã đạt cân nặng mong muốn hoặc muốn giữ cân ổn định, tránh tăng cân lại.</div>
          <div>• <strong>Quyền lợi:</strong> Đo InBody kiểm tra định kỳ tại Trung tâm Phú Mỹ Hưng, cập nhật thực đơn món Việt dài hạn, nhắc lịch theo dõi.</div>
          <div>• <strong>Khoản tính riêng:</strong> Xét nghiệm chuyên sâu theo yêu cầu phát sinh. Không áp dụng điều khoản hoàn phí theo kg của gói LOSE.</div>
        </div>
      </div>
      <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap gap-2.5">
        <a href="#dat-lich" onclick="selectBookingPackage('keep')" class="px-5 h-10 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[13px] inline-flex items-center justify-center transition">Trao đổi gói KEEP</a>
        <a href="<?php echo base_url(); ?>check?variant=quick" class="px-5 h-10 rounded-full border border-slate-300 hover:border-[#A2CF27] text-slate-700 font-bold text-[13px] inline-flex items-center justify-center transition">Làm CHECK 5 phút</a>
      </div>
    </div>

    <!-- 04 • REMIT -->
    <div id="nhom-remit" class="scroll-mt-24 bg-white rounded-2xl sm:rounded-3xl p-6 sm:p-8 border border-purple-200/80 soft-shadow flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between gap-2 flex-wrap">
          <span class="text-[11px] font-black uppercase tracking-wider text-purple-800 bg-purple-50 px-3 py-1 rounded-full">04 • REMIT • Chọn trực tiếp được</span>
          <span class="text-[12px] font-semibold text-slate-500">Kênh: Tại Trung tâm Phú Mỹ Hưng &amp; Phối hợp</span>
        </div>
        <h2 class="mt-3 text-[24px] font-extrabold text-slate-900">REMIT / <?php echo $p_medical ? $p_medical['cproducts'] : 'MEDICAL'; ?> – Quản lý Sức khỏe Chuyển hóa</h2>
        <div class="mt-2 text-[22px] font-black text-slate-900">Phí tham khảo: <?php echo $medical_price_disp; ?>&nbsp;đ / <?php echo ($p_medical && !empty($p_medical['cgioi_thieu'])) ? $p_medical['cgioi_thieu'] : '12 tuần'; ?></div>
        <p class="mt-2.5 text-[13.5px] text-slate-600 leading-relaxed">
          Chương trình quản lý sức khỏe chuyển hóa theo đánh giá trực tiếp của Bác sĩ chuyên khoa (dành cho người có yếu tố tiền tiểu đường, rối loạn mỡ máu, gan nhiễm mỡ, PCOS, bệnh lý nền cần theo dõi sát). <strong>Có thể đăng ký đánh giá trực tiếp; không hứa hẹn thuyên giảm bệnh lý.</strong>
        </p>
        <div class="mt-4 space-y-1.5 text-[12.5px] text-slate-700">
          <div>• <strong>Phù hợp với:</strong> Người ưu tiên cải thiện các chỉ số chuyển hóa an toàn cùng đa chuyên khoa (Nội tiết, Dinh dưỡng lâm sàng).</div>
          <div>• <strong>Quyền lợi:</strong> Phác đồ 1:1 cá nhân hóa theo hồ sơ sinh hóa, theo dõi chỉ số định kỳ tại Trung tâm Phú Mỹ Hưng, không ép cân cấp tốc.</div>
          <div>• <strong>Khoản tính riêng:</strong> Xét nghiệm chuyên sâu và thuốc điều trị bệnh lý nền theo toa bác sĩ (nếu có). Không áp dụng điều khoản cam kết hoàn phí theo kg thương mại.</div>
        </div>
      </div>
      <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap gap-2.5">
        <a href="#dat-lich" onclick="selectBookingPackage('medical')" class="px-5 h-10 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[13px] inline-flex items-center justify-center transition">Đặt lịch bác sĩ đánh giá</a>
        <a href="<?php echo base_url(); ?>check?variant=plus" class="px-5 h-10 rounded-full border border-slate-300 hover:border-[#0E3B54] text-slate-700 font-bold text-[13px] inline-flex items-center justify-center transition">Khai báo CHECK Plus trước</a>
      </div>
    </div>
  </section>

  <!-- ĐỊA CHỈ TRUNG TÂM & ĐỘI NGŨ CHUYÊN MÔN (TÁCH RÕ KHÔNG HIỂN THỊ FITUP NHƯ ĐỊA ĐIỂM KHÁM) -->
  <section class="bg-[#FFFBF5] rounded-2xl sm:rounded-3xl border border-[#F5EFE6] p-5 sm:p-8">
    <div class="grid lg:grid-cols-12 gap-6 items-center">
      <div class="lg:col-span-7">
        <div class="text-[11px] font-bold uppercase tracking-wider text-[#0E3B54]">Đơn vị chuyên môn trực tiếp</div>
        <h3 class="mt-1 text-[22px] sm:text-[26px] font-extrabold text-slate-900">Trung tâm Gọn Khỏe by Qcare – Phú Mỹ Hưng</h3>
        <p class="mt-2 text-[13.5px] text-slate-600 leading-relaxed">
          Mọi hoạt động thăm khám bác sĩ, đo chuyển hóa nghỉ, xét nghiệm theo chỉ định và ký thỏa thuận chương trình đều được thực hiện tại Trung tâm Gọn Khỏe Phú Mỹ Hưng (các điểm đối tác FitUp chỉ hỗ trợ trải nghiệm và sàng lọc CHECK ban đầu, không phải phòng khám).
        </p>
        <div class="mt-4 space-y-1.5 text-[13px] text-slate-700">
          <div><i class="fa-solid fa-location-dot text-[#75A015] mr-1.5"></i> <strong>Địa chỉ:</strong> <?php echo htmlspecialchars($address); ?></div>
          <div><i class="fa-regular fa-clock text-[#75A015] mr-1.5"></i> <strong>Giờ tiếp nhận:</strong> Thứ 2 – Thứ 6 (07:30 – 17:00) | Thứ 7 (07:30 – 12:00)</div>
          <div><i class="fa-solid fa-phone text-[#75A015] mr-1.5"></i> <strong>Hotline điều phối:</strong> <?php echo htmlspecialchars($hotline); ?></div>
        </div>
      </div>
      <div class="lg:col-span-5 bg-[#0E3B54] text-white rounded-2xl p-5 sm:p-6">
        <div class="flex items-center gap-3 pb-3 border-b border-white/10">
          <div class="w-11 h-11 rounded-full bg-[#A2CF27] text-[#0E3B54] grid place-items-center text-[18px] shrink-0"><i class="fa-solid fa-user-doctor"></i></div>
          <div>
            <div class="font-bold text-[15px]"><?php echo htmlspecialchars($doctor_name); ?></div>
            <div class="text-[11.5px] text-[#A3D129]"><?php echo htmlspecialchars($doctor_spec); ?></div>
          </div>
        </div>
        <ul class="mt-3.5 space-y-2 text-[12.5px] text-slate-200">
          <li><i class="fa-solid fa-check text-[#A3D129] mr-1.5"></i> Đội ngũ Bác sĩ có chứng chỉ hành nghề trực tiếp đánh giá hồ sơ.</li>
          <li><i class="fa-solid fa-check text-[#A3D129] mr-1.5"></i> Hội đồng Dinh dưỡng Lâm sàng lên thực đơn món Việt linh hoạt.</li>
          <li><i class="fa-solid fa-check text-[#A3D129] mr-1.5"></i> Cam kết bảo mật hồ sơ sức khỏe khách hàng.</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- FORM ĐẶT LỊCH BÁC SĨ / TRAO ĐỔI VỚI ĐỘI ĐIỀU PHỐI TRUNG TÂM -->
  <section id="dat-lich" class="scroll-mt-24">
    <div id="dang-ky" class="bg-gradient-to-b from-[#F7FBEA] to-[#EEF7DA] rounded-2xl sm:rounded-3xl p-5 sm:p-8 md:p-12 text-center border border-[#A2CF27]/40 shadow-sm">
      <div class="inline-block px-3.5 py-1 rounded-full bg-white text-[#4A6B0A] border border-[#A2CF27]/30 text-[11px] font-bold uppercase tracking-wider mb-2">
        Đội điều phối Trung tâm Phú Mỹ Hưng
      </div>
      <h2 class="text-[24px] sm:text-[32px] font-extrabold text-slate-900">Trao đổi với Gọn Khỏe &amp; Đặt lịch Bác sĩ</h2>
      <p class="mt-2 text-[13.5px] text-slate-600 max-w-[580px] mx-auto">
        Yêu cầu của bạn được gửi trực tiếp về đội điều phối Trung tâm Phú Mỹ Hưng. Đội ngũ sẽ liên hệ xác nhận lịch khám thực tế trước khi bạn đến.
      </p>

      <form class="mt-6 w-full max-w-[520px] mx-auto flex flex-col gap-3">
        <input id="form-name" placeholder="Họ và tên của bạn *" class="w-full h-11 sm:h-12 rounded-full px-5 border border-slate-200 bg-white outline-none text-[13.5px] focus:border-[#A2CF27]">
        <input id="form-phone" placeholder="Số điện thoại liên hệ *" class="w-full h-11 sm:h-12 rounded-full px-5 border border-slate-200 bg-white outline-none text-[13.5px] focus:border-[#A2CF27]">
        <select id="form-package" class="w-full h-11 sm:h-12 rounded-full px-5 border border-slate-200 bg-white outline-none text-[13.5px] text-slate-700 focus:border-[#A2CF27]">
          <option value="check">Đặt lịch khám CHECK Bác sĩ tại Trung tâm (<?php echo $check_fee_disp; ?>)</option>
          <option value="gon5">Trao đổi về gói GỌN 5 (12 tuần – Nhóm LOSE)</option>
          <option value="gon3">Trao đổi về gói GỌN 3 (8 tuần – Nhóm LOSE)</option>
          <option value="gon10">Trao đổi về gói GỌN 10 (24 tuần – Nhóm LOSE)</option>
          <option value="keep">Trao đổi trực tiếp về gói KEEP (Duy trì kết quả)</option>
          <option value="medical">Đặt lịch Bác sĩ đánh giá nhóm REMIT / MEDICAL</option>
        </select>
        <button type="button" onclick="submitBookingForm()" class="w-full h-12 rounded-full bg-[#A2CF27] text-[#0E3B54] font-bold flex items-center justify-center gap-2 hover:bg-[#8FB922] transition text-[14.5px] shadow-md cursor-pointer">
          Gửi yêu cầu về Trung tâm <i class="fa-solid fa-arrow-right text-[12px]"></i>
        </button>
        <div class="text-[11.5px] text-slate-500 mt-1">
          <i class="fa-solid fa-shield-halved text-[#75A015]"></i> Chỉ dùng để liên hệ điều phối lịch tại Trung tâm Phú Mỹ Hưng • Hotline: <strong><?php echo htmlspecialchars($hotline); ?></strong>
        </div>
      </form>
    </div>
  </section>

</main>

<script>
function selectBookingPackage(val) {
  var sel = document.getElementById('form-package');
  if (sel) sel.value = val;
}
</script>

<?php
  $this->load->view('modules/mod_commitment_modal');
  $this->load->view('modules/mod_footer');
  $this->load->view('footer');
?>
