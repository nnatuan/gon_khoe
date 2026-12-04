<?php
  $this->load->view('header');
  $this->load->view('header_end');
  $this->load->view('modules/mod_header');

  $loc       = $location;
  $is_active = !empty($is_active);
  $can_book  = !empty($can_book);
  $is_center = (isset($loc['clocation_type']) && $loc['clocation_type'] === 'center');
  $img_rel   = !empty($loc['cimage']) ? $loc['cimage'] : '';
  $img_alt   = !empty($loc['cimage_alt']) ? $loc['cimage_alt'] : $loc['ch1_title'];
  $check_url = base_url() . 'check?variant=quick' . (!empty($loc['ccheck_src']) ? ('&src=' . urlencode($loc['ccheck_src'])) : '');
?>

<main class="max-w-[960px] mx-auto px-3.5 sm:px-6 pt-5 sm:pt-8 pb-16 space-y-6 sm:space-y-8">

  <!-- Breadcrumb -->
  <nav class="text-[12px] text-slate-500 flex items-center gap-1.5 flex-wrap">
    <a href="<?php echo base_url(); ?>" class="hover:text-[#0E3B54]">Giới thiệu</a>
    <span>/</span>
    <a href="<?php echo base_url(); ?>dia-diem" class="hover:text-[#0E3B54]">Cơ sở &amp; Điểm đối tác</a>
    <span>/</span>
    <span class="font-semibold text-slate-800"><?php echo htmlspecialchars($loc['cname']); ?></span>
  </nav>

  <?php if (!$is_active): ?>
  <!-- Nhãn minh họa rõ ràng cho bản thử (Trang 5 & 8 PDF) -->
  <div class="rounded-2xl bg-amber-50 border border-amber-300/80 px-4 py-3 text-[12.5px] text-amber-900 flex items-start gap-2.5">
    <i class="fa-solid fa-circle-info text-amber-600 mt-0.5 shrink-0"></i>
    <div>
      <strong>Hồ sơ điểm đối tác minh họa (Chưa mở lịch hẹn thật):</strong> Nội dung và hình ảnh phối cảnh bên dưới minh họa cách Gọn Khỏe triển khai trải nghiệm CHECK tại điểm đối tác. Trang này chưa mở đặt lịch hẹn trực tiếp và không lập chỉ mục tìm kiếm.
    </div>
  </div>
  <?php endif; ?>

  <!-- 1. TÊN ĐIỂM, H1 & CTA CHECK CHÍNH (Thứ tự đúng Trang 5 & Wireframe Trang 10) -->
  <section class="bg-white rounded-2xl sm:rounded-3xl border border-[#DCEAE0] soft-shadow p-5 sm:p-8">
    <div class="flex items-center gap-2 flex-wrap">
      <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider <?php echo $is_active ? 'bg-emerald-600 text-white' : 'bg-[#EDF5EF] text-[#0F5132] border border-[#D8E7DC]'; ?>">
        <?php echo $is_center ? 'TRUNG TÂM GỌN KHỎE' : ('ĐIỂM ĐỐI TÁC · ' . ($is_active ? 'ĐANG HOẠT ĐỘNG' : 'MINH HỌA')); ?>
      </span>
      <span class="text-[12px] font-bold text-slate-500"><?php echo htmlspecialchars($loc['cname']); ?></span>
    </div>

    <h1 class="mt-3 text-[26px] sm:text-[36px] font-extrabold text-slate-900 leading-tight">
      <?php echo htmlspecialchars($loc['ch1_title']); ?>
    </h1>
    <p class="mt-2.5 text-[14px] sm:text-[15px] text-slate-600 leading-relaxed max-w-[740px]">
      <?php echo htmlspecialchars($loc['cdescription']); ?>
    </p>

    <div class="mt-5 flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5 sm:gap-3">
      <a href="<?php echo htmlspecialchars($check_url); ?>" class="w-full sm:w-auto h-12 px-7 rounded-full bg-[#0F5132] hover:bg-[#0B3D26] text-white font-bold text-[14.5px] inline-flex items-center justify-center gap-2 transition shadow-sm">
        <span>Làm CHECK 5 phút</span>
        <i class="fa-solid fa-arrow-right text-[11px]"></i>
      </a>
      <?php if ($can_book && !$is_center): ?>
      <a href="#dat-trai-nghiem" class="w-full sm:w-auto h-12 px-6 rounded-full border-2 border-[#0F5132] text-[#0F5132] hover:bg-[#EDF5EF] font-bold text-[14px] inline-flex items-center justify-center gap-2 transition">
        <i class="fa-regular fa-calendar-check"></i>
        <span><?php echo htmlspecialchars(!empty($loc['ccta_booking_label']) ? $loc['ccta_booking_label'] : 'Đặt lịch trải nghiệm'); ?></span>
      </a>
      <?php elseif ($is_center): ?>
      <a href="<?php echo base_url(); ?>chuong-trinh#dat-lich" class="w-full sm:w-auto h-12 px-6 rounded-full bg-[#A2CF27] hover:bg-[#8FB922] text-[#0E3B54] font-bold text-[14px] inline-flex items-center justify-center gap-2 transition shadow-sm">
        <i class="fa-solid fa-user-doctor"></i>
        <span>Đặt lịch khám bác sĩ</span>
      </a>
      <?php else: ?>
      <span class="inline-flex items-center gap-1.5 text-[12px] text-slate-500 bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-full">
        <i class="fa-regular fa-calendar-xmark text-slate-400"></i>
        <span><?php echo htmlspecialchars(!empty($loc['ccta_booking_label']) ? $loc['ccta_booking_label'] : 'Đặt lịch trải nghiệm'); ?>: Chưa mở ở bản minh họa</span>
      </span>
      <?php endif; ?>
    </div>
  </section>

  <!-- 2. PHỐI CẢNH / ẢNH THẬT -->
  <section class="relative rounded-2xl sm:rounded-3xl overflow-hidden border border-[#DCEAE0] bg-[#EDF5EF] aspect-[16/9] soft-shadow">
    <?php echo gx_render_image($img_rel, $img_alt); ?>
    <?php if (!$is_active): ?>
    <span class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-slate-900/75 text-white text-[11px] font-semibold backdrop-blur-xs">
      Ảnh phối cảnh minh họa (không dùng làm ảnh cơ sở thật)
    </span>
    <?php endif; ?>
  </section>

  <!-- 3. TRẢI NGHIỆM ĐANG MỞ (Ẩn hoàn toàn dịch vụ chưa bật / chưa nghiệm thu) -->
  <?php if (!empty($enabled_services)): ?>
  <section class="bg-white rounded-2xl sm:rounded-3xl border border-[#F5EFE6] soft-shadow p-5 sm:p-7">
    <h2 class="text-[19px] sm:text-[22px] font-extrabold text-slate-900 flex items-center gap-2">
      <i class="fa-solid fa-sparkles text-[#75A015]"></i>
      <span><?php echo $is_active ? 'Trải nghiệm đang mở' : 'Trải nghiệm dự kiến (Minh họa)'; ?></span>
    </h2>
    <div class="mt-4 grid sm:grid-cols-2 gap-3.5">
      <?php foreach ($enabled_services as $sv): ?>
      <div class="rounded-2xl bg-[#F7FBF8] border border-[#DCEAE0] p-4">
        <div class="font-bold text-[14.5px] text-[#0F5132] flex items-center gap-2">
          <i class="fa-solid fa-circle-check text-[#75A015] text-[13px]"></i>
          <span><?php echo htmlspecialchars($sv['name']); ?></span>
        </div>
        <p class="mt-1.5 text-[12.5px] text-slate-600 leading-relaxed"><?php echo htmlspecialchars($sv['desc']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 4. GIỜ • ĐỊA CHỈ • BẢN ĐỒ • LIÊN HỆ -->
  <section class="bg-white rounded-2xl sm:rounded-3xl border border-[#F5EFE6] soft-shadow p-5 sm:p-7">
    <h2 class="text-[19px] sm:text-[22px] font-extrabold text-slate-900 mb-4">Giờ tiếp nhận, Địa chỉ &amp; Liên hệ</h2>
    <div class="grid sm:grid-cols-2 gap-4 text-[13px] text-slate-700">
      <div class="space-y-2.5">
        <div class="flex items-start gap-2.5">
          <i class="fa-solid fa-location-dot text-[#0F5132] mt-1 w-4 text-center"></i>
          <div><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($loc['caddress']); ?></div>
        </div>
        <div class="flex items-start gap-2.5">
          <i class="fa-regular fa-clock text-[#0F5132] mt-1 w-4 text-center"></i>
          <div><strong>Giờ mở cửa:</strong> <?php echo htmlspecialchars($loc['cworking_hours']); ?></div>
        </div>
        <div class="flex items-start gap-2.5">
          <i class="fa-solid fa-user-tie text-[#0F5132] mt-1 w-4 text-center"></i>
          <div><strong>Đầu mối phụ trách:</strong> <?php echo htmlspecialchars($loc['ccontact_name']); ?></div>
        </div>
        <?php if (!empty($loc['ccontact_phone'])): ?>
        <div class="flex items-start gap-2.5">
          <i class="fa-solid fa-phone text-[#0F5132] mt-1 w-4 text-center"></i>
          <div><strong>Hotline hỗ trợ:</strong> <a href="tel:<?php echo preg_replace('/[^0-9]/', '', $loc['ccontact_phone']); ?>" class="font-bold text-[#0E3B54] hover:underline"><?php echo htmlspecialchars($loc['ccontact_phone']); ?></a></div>
        </div>
        <?php endif; ?>
      </div>
      <div class="rounded-2xl bg-[#F8FAFC] border border-slate-200 p-4 flex flex-col justify-between">
        <div>
          <div class="font-bold text-slate-800 text-[13.5px]">Phạm vi phục vụ tại điểm</div>
          <p class="mt-1 text-[12px] text-slate-600 leading-relaxed">
            <?php if ($is_center): ?>
              Trung tâm Gọn Khỏe Phú Mỹ Hưng tiếp nhận khám bác sĩ trực tiếp, đo InBody, đo chuyển hóa nghỉ, xét nghiệm theo chỉ định và điều phối toàn bộ chương trình CHECK → LOSE → KEEP → REMIT.
            <?php else: ?>
              Điểm đối tác chỉ phụ trách trải nghiệm ban đầu và hỗ trợ làm CHECK 5 phút. Mọi nhu cầu thăm khám bác sĩ, tư vấn bệnh lý hoặc đăng ký chương trình được chuyển trực tiếp về Trung tâm Gọn Khỏe Phú Mỹ Hưng.
            <?php endif; ?>
          </p>
        </div>
        <?php if (!empty($loc['cmap_url'])): ?>
        <a href="<?php echo htmlspecialchars($loc['cmap_url']); ?>" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1.5 text-[12.5px] font-bold text-[#0E3B54] hover:underline">
          <i class="fa-solid fa-map-location-dot text-[#75A015]"></i> Mở chỉ đường Google Maps
        </a>
        <?php else: ?>
        <div class="mt-3 text-[11.5px] text-slate-500 italic">
          <i class="fa-solid fa-map-pin mr-1"></i> Bản đồ chỉ đường &amp; địa chỉ chi tiết sẽ được cập nhật khi điểm chính thức hoạt động.
        </div>
        <?php endif; ?>
      </div>
    </div>
    <?php if (!empty($loc['cmap_embed'])): ?>
    <div class="mt-4 rounded-2xl overflow-hidden border border-slate-200 aspect-[16/7]">
      <?php echo $loc['cmap_embed']; ?>
    </div>
    <?php endif; ?>
  </section>

  <!-- FORM ĐẶT LỊCH TRẢI NGHIỆM (CHỈ HIỂN THỊ KHI ĐIỂM ACTIVE + BẬT NHẬN HẸN) -->
  <?php if ($can_book && !$is_center): ?>
  <section id="dat-trai-nghiem" class="scroll-mt-24 bg-[#EDF5EF] rounded-2xl sm:rounded-3xl border border-[#D8E7DC] p-5 sm:p-8">
    <div class="max-w-[620px]">
      <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#0F5132]">Người phụ trách điểm tiếp nhận</span>
      <h2 class="mt-1 text-[22px] font-extrabold text-slate-900"><?php echo htmlspecialchars(!empty($loc['ccta_booking_label']) ? $loc['ccta_booking_label'] : 'Đặt lịch trải nghiệm'); ?></h2>
      <p class="mt-1 text-[13px] text-slate-600">Chỉ ghi nhận thông tin hành chính cần thiết để xác nhận khung giờ trải nghiệm tại điểm (không hỏi thông tin bệnh sử/sức khỏe).</p>
    </div>

    <form id="loc-booking-form" onsubmit="submitLocationBooking(event)" class="mt-5 grid sm:grid-cols-2 gap-3.5">
      <input type="hidden" id="lb-slug" value="<?php echo htmlspecialchars($loc['cslug']); ?>">
      <input type="text" id="lb-name" placeholder="Họ và tên *" required class="h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#0F5132]">
      <input type="tel" id="lb-phone" placeholder="Số điện thoại liên hệ *" required class="h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#0F5132]">
      <select id="lb-service" class="h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#0F5132]">
        <?php foreach ($enabled_services as $sv): ?>
        <option value="<?php echo htmlspecialchars($sv['code']); ?>"><?php echo htmlspecialchars($sv['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <input type="date" id="lb-date" class="h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#0F5132]">
      <input type="text" id="lb-slot" placeholder="Khung giờ mong muốn (VD: Sáng 9h-11h)" class="h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#0F5132] sm:col-span-2">
      <div class="sm:col-span-2">
        <button type="submit" id="lb-submit-btn" class="h-11 px-7 rounded-full bg-[#0F5132] hover:bg-[#0B3D26] text-white font-bold text-[13.5px] transition cursor-pointer">
          Gửi yêu cầu đặt lịch trải nghiệm
        </button>
      </div>
    </form>
    <div id="lb-feedback" class="hidden mt-3 text-[13px] font-semibold"></div>
  </section>
  <?php endif; ?>

  <!-- 5. FAQ -->
  <?php if (!empty($faqs)): ?>
  <section class="bg-white rounded-2xl sm:rounded-3xl border border-[#F5EFE6] soft-shadow p-5 sm:p-7">
    <h2 class="text-[19px] sm:text-[22px] font-extrabold text-slate-900 mb-4">Câu hỏi thường gặp</h2>
    <div class="space-y-2.5">
      <?php foreach ($faqs as $idx => $f): ?>
      <details class="rounded-xl border border-slate-200/80 p-3.5 sm:p-4 bg-[#FFFBF5]/50" <?php echo ($idx === 0) ? 'open' : ''; ?>>
        <summary class="font-bold text-[13.5px] sm:text-[14px] text-slate-900 cursor-pointer flex items-center justify-between gap-2">
          <span><?php echo htmlspecialchars($f['q']); ?></span>
          <i class="fa-solid fa-chevron-down text-[11px] text-[#75A015] shrink-0"></i>
        </summary>
        <p class="mt-2 pt-2 border-t border-slate-100 text-[13px] text-slate-600 leading-relaxed"><?php echo htmlspecialchars($f['a']); ?></p>
      </details>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 6. CTA TRUNG TÂM GỌN KHỎE (Liên hệ chuyên môn luôn về Trung tâm Phú Mỹ Hưng) -->
  <section class="bg-[#0E3B54] text-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div>
      <div class="text-[11px] font-bold uppercase tracking-wider text-[#A2CF27]">Trung tâm Gọn Khỏe by Qcare – Phú Mỹ Hưng</div>
      <h2 class="mt-1 text-[20px] sm:text-[24px] font-extrabold">Cần khám bác sĩ hoặc tư vấn chuyên môn?</h2>
      <p class="mt-1 text-[13px] text-slate-300">Liên hệ trực tiếp đội điều phối Trung tâm tại <?php echo htmlspecialchars($address); ?>.</p>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
      <a href="<?php echo base_url(); ?>chuong-trinh#dat-lich" class="h-11 px-6 rounded-full bg-[#A2CF27] hover:bg-[#8FB922] text-[#0E3B54] font-bold text-[13.5px] inline-flex items-center justify-center transition whitespace-nowrap">
        Liên hệ Gọn Khỏe
      </a>
      <a href="<?php echo base_url(); ?>chuong-trinh" class="h-11 px-5 rounded-full border border-white/25 hover:bg-white/10 text-white font-bold text-[13px] inline-flex items-center justify-center transition whitespace-nowrap">
        Chương trình &amp; Giá
      </a>
    </div>
  </section>

</main>

<?php if ($can_book && !$is_center): ?>
<script>
function submitLocationBooking(e) {
  e.preventDefault();
  var btn = document.getElementById('lb-submit-btn');
  var fb  = document.getElementById('lb-feedback');
  var fd  = new URLSearchParams();
  fd.append('location_slug', document.getElementById('lb-slug').value);
  fd.append('service_code', document.getElementById('lb-service').value);
  fd.append('name', document.getElementById('lb-name').value.trim());
  fd.append('phone', document.getElementById('lb-phone').value.trim());
  fd.append('preferred_date', document.getElementById('lb-date').value);
  fd.append('preferred_slot', document.getElementById('lb-slot').value.trim());

  if (btn) { btn.disabled = true; btn.textContent = 'Đang gửi...'; }
  fetch('<?php echo base_url(); ?>ajax_actions/location_booking', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: fd.toString()
  })
  .then(function(r) { return r.json(); })
  .then(function(res) {
    if (btn) { btn.disabled = false; btn.textContent = 'Gửi yêu cầu đặt lịch trải nghiệm'; }
    if (fb) {
      fb.classList.remove('hidden');
      if (res.status === 'success') {
        fb.className = 'mt-3 p-3 rounded-xl bg-emerald-100 text-emerald-900 text-[13px] font-semibold';
        fb.textContent = res.message;
        document.getElementById('loc-booking-form').reset();
      } else {
        fb.className = 'mt-3 p-3 rounded-xl bg-rose-100 text-rose-800 text-[13px] font-semibold';
        fb.textContent = res.message || 'Không thể gửi yêu cầu.';
      }
    }
  })
  .catch(function() {
    if (btn) { btn.disabled = false; btn.textContent = 'Gửi yêu cầu đặt lịch trải nghiệm'; }
  });
}
</script>
<?php endif; ?>

<?php
  $this->load->view('modules/mod_footer');
  $this->load->view('footer');
?>
