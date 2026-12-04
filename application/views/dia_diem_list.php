<?php
  $this->load->view('header');
  $this->load->view('header_end');
  $this->load->view('modules/mod_header');

  $centers  = !empty($center_locations) ? $center_locations : array();
  $partners = !empty($partner_locations) ? $partner_locations : array();
?>

<main class="max-w-[1160px] mx-auto px-3.5 sm:px-6 pt-6 sm:pt-10 pb-16 space-y-10">

  <!-- Tiêu đề danh sách (Theo Wireframe Trang 10 PDF) -->
  <div class="max-w-[760px]">
    <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#0F5132]">DANH SÁCH ĐỊA ĐIỂM</div>
    <h1 class="mt-1.5 text-[28px] sm:text-[38px] font-extrabold text-slate-900 leading-tight">
      Cơ sở &amp; Điểm đối tác
    </h1>
    <p class="mt-2 text-[14px] sm:text-[15px] text-slate-600 leading-relaxed">
      Chọn nơi trải nghiệm ban đầu hoặc liên hệ trực tiếp Trung tâm Gọn Khỏe Phú Mỹ Hưng. Trung tâm chuyên môn và các điểm đối tác được tách bạch rõ ràng về phạm vi dịch vụ, giờ tiếp nhận và lịch hẹn.
    </p>
  </div>

  <!-- ========================================================= -->
  <!-- NHÓM 1: TRUNG TÂM GỌN KHỎE (CƠ SỞ CHUYÊN MÔN CHÍNH)       -->
  <!-- ========================================================= -->
  <section>
    <div class="flex items-center gap-2 mb-4">
      <span class="px-3 py-1 rounded-full bg-[#0E3B54] text-white text-[11px] font-extrabold uppercase tracking-wider">Trung tâm Gọn Khỏe</span>
      <span class="text-[12.5px] text-slate-500">Khám bác sĩ 1:1 • Đo InBody &amp; Chuyển hóa nghỉ • Chương trình có cam kết</span>
    </div>

    <?php
      $pmh = !empty($centers) ? $centers[0] : array(
          'cslug'          => 'phu-my-hung',
          'cname'          => 'Trung tâm Phú Mỹ Hưng',
          'caddress'       => $address,
          'cworking_hours' => 'Thứ 2 – Thứ 6 (07:30 – 17:00) | Thứ 7 (07:30 – 12:00)',
          'cshort_desc'    => 'Cơ sở chính thực hiện khám bác sĩ 1:1, đo InBody đa tần số, đo chuyển hóa nghỉ, xét nghiệm theo chỉ định và theo dõi chương trình.',
          'cimage'         => 'images/main.webp',
          'cimage_alt'     => 'Trung tâm Gọn Khỏe by Qcare Phú Mỹ Hưng',
          'cmap_url'       => 'https://maps.google.com/?q=Garden+Court+2+Tan+Hung+TP+HCM',
          'cstatus'        => 'active'
      );
    ?>

    <div class="bg-white rounded-2xl sm:rounded-3xl border-2 border-[#0E3B54]/20 soft-shadow overflow-hidden">
      <div class="grid md:grid-cols-12">
        <div class="md:col-span-5 bg-[#F5EFE6] min-h-[220px]">
          <?php echo gx_render_image(!empty($pmh['cimage']) ? $pmh['cimage'] : '', !empty($pmh['cimage_alt']) ? $pmh['cimage_alt'] : $pmh['cname']); ?>
        </div>
        <div class="md:col-span-7 p-5 sm:p-7 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-2 flex-wrap">
              <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                <i class="fa-solid fa-circle text-[7px] mr-1"></i> Cơ sở chính • Đang hoạt động
              </span>
              <span class="text-[11.5px] font-semibold text-slate-500">Phú Mỹ Hưng, TP.HCM</span>
            </div>
            <h2 class="mt-2.5 text-[22px] sm:text-[26px] font-extrabold text-slate-900">
              <?php echo htmlspecialchars($pmh['cname']); ?>
            </h2>
            <p class="mt-2 text-[13.5px] text-slate-600 leading-relaxed">
              <?php echo htmlspecialchars($pmh['cshort_desc']); ?>
            </p>
            <div class="mt-4 space-y-1.5 text-[13px] text-slate-700">
              <div><i class="fa-solid fa-location-dot text-[#75A015] mr-1.5 w-4 text-center"></i> <strong>Địa chỉ:</strong> <?php echo htmlspecialchars(!empty($pmh['caddress']) ? $pmh['caddress'] : $address); ?></div>
              <div><i class="fa-regular fa-clock text-[#75A015] mr-1.5 w-4 text-center"></i> <strong>Giờ tiếp nhận:</strong> <?php echo htmlspecialchars($pmh['cworking_hours']); ?></div>
              <div><i class="fa-solid fa-phone text-[#75A015] mr-1.5 w-4 text-center"></i> <strong>Hotline điều phối:</strong> <?php echo htmlspecialchars($hotline); ?></div>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap gap-2.5">
            <a href="<?php echo base_url() . 'dia-diem/' . htmlspecialchars($pmh['cslug']); ?>" class="h-10 px-5 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[13px] inline-flex items-center justify-center gap-1.5 transition shadow-xs">
              Xem chi tiết Trung tâm <span aria-hidden="true">›</span>
            </a>
            <a href="<?php echo base_url(); ?>chuong-trinh#dat-lich" class="h-10 px-5 rounded-full bg-[#A2CF27] hover:bg-[#8FB922] text-[#0E3B54] font-bold text-[13px] inline-flex items-center justify-center gap-1.5 transition shadow-xs">
              Đặt lịch khám bác sĩ <i class="fa-solid fa-arrow-right text-[11px]"></i>
            </a>
            <a href="<?php echo base_url(); ?>chuong-trinh" class="h-10 px-5 rounded-full border border-slate-300 hover:border-[#0E3B54] text-slate-700 font-bold text-[13px] inline-flex items-center justify-center transition">
              Chương trình &amp; Giá
            </a>
            <?php if (!empty($pmh['cmap_url'])): ?>
            <a href="<?php echo htmlspecialchars($pmh['cmap_url']); ?>" target="_blank" rel="noopener noreferrer" class="h-10 px-4 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[12.5px] inline-flex items-center justify-center gap-1.5 transition">
              <i class="fa-solid fa-map-location-dot text-[#0E3B54]"></i> Bản đồ
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- NHÓM 2: ĐIỂM ĐỐI TÁC (FITUP GYM & FITUP SPA)              -->
  <!-- ========================================================= -->
  <section>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
      <div class="flex items-center gap-2 flex-wrap">
        <span class="px-3 py-1 rounded-full bg-[#EDF5EF] text-[#0F5132] border border-[#D8E7DC] text-[11px] font-extrabold uppercase tracking-wider">Điểm đối tác</span>
        <span class="text-[12.5px] text-slate-500">Trải nghiệm nhanh &amp; Sàng lọc CHECK ban đầu (Không phải phòng khám)</span>
      </div>
      <a href="<?php echo base_url(); ?>hop-tac" class="text-[12.5px] font-bold text-[#0F5132] hover:underline">
        Bạn là chủ Gym/Spa muốn hợp tác? <i class="fa-solid fa-arrow-right text-[10px]"></i>
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
      <?php foreach ($partners as $p):
        $is_active = (isset($p['cstatus']) && $p['cstatus'] === 'active');
        $img_rel   = !empty($p['cimage']) ? $p['cimage'] : '';
        $img_alt   = !empty($p['cimage_alt']) ? $p['cimage_alt'] : $p['cname'];
      ?>
      <article class="bg-white rounded-2xl sm:rounded-3xl border border-[#DCEAE0] soft-shadow overflow-hidden flex flex-col justify-between">
        <div>
          <div class="relative aspect-[16/9] bg-[#EDF5EF] overflow-hidden">
            <?php echo gx_render_image($img_rel, $img_alt, 'w-full h-full object-cover', 'loading="lazy"'); ?>
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10.5px] font-extrabold uppercase tracking-wide <?php echo $is_active ? 'bg-emerald-600 text-white' : 'bg-white/95 text-[#0F5132] border border-[#D8E7DC]'; ?>">
              <?php echo $is_active ? 'Đang hoạt động' : 'Minh họa'; ?>
            </span>
          </div>
          <div class="p-5 sm:p-6">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#0F5132]">
              ĐIỂM ĐỐI TÁC · <?php echo strtoupper(htmlspecialchars($p['clocation_type'])); ?>
            </div>
            <h3 class="mt-1 text-[22px] font-extrabold text-slate-900"><?php echo htmlspecialchars($p['cname']); ?></h3>
            <p class="mt-1.5 text-[13.5px] text-slate-600 leading-relaxed"><?php echo htmlspecialchars($p['cshort_desc']); ?></p>
            <div class="mt-3 text-[12px] text-slate-500">
              <i class="fa-regular fa-clock mr-1 text-[#0F5132]"></i> <?php echo htmlspecialchars($p['cworking_hours']); ?>
            </div>
          </div>
        </div>
        <div class="px-5 pb-5 sm:px-6 sm:pb-6 flex items-center justify-between gap-3">
          <a href="<?php echo base_url() . 'dia-diem/' . htmlspecialchars($p['cslug']); ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#DFEFE4] hover:bg-[#CDE5D5] text-[#0F5132] font-bold text-[13px] transition">
            Xem <?php echo htmlspecialchars($p['cname']); ?> <span aria-hidden="true">›</span>
          </a>
          <a href="<?php echo base_url() . 'check?variant=quick&src=' . urlencode($p['ccheck_src']); ?>" class="text-[12.5px] font-bold text-[#0E3B54] hover:underline">
            Làm CHECK 5 phút
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

</main>

<?php
  $this->load->view('modules/mod_footer');
  $this->load->view('footer');
?>
