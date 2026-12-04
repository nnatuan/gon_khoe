<?php
  $this->load->view('header');
  $this->load->view('header_end');
  $this->load->view('modules/mod_header');

  $partners = !empty($partner_locations) ? $partner_locations : array();
?>

<main class="max-w-[1160px] mx-auto px-3.5 sm:px-6 pt-6 sm:pt-10 pb-16 space-y-10">

  <!-- 1. HERO HỢP TÁC GỌN KHỎE (PARTNERSHIP - KHÔNG GỌI LÀ NHƯỢNG QUYỀN) -->
  <section class="bg-gradient-to-br from-[#0E3B54] to-[#0F5132] text-white rounded-2xl sm:rounded-3xl p-6 sm:p-10 md:p-12 shadow-lg">
    <div class="max-w-[780px]">
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[#A2CF27] text-[11px] font-extrabold uppercase tracking-wider">
        <i class="fa-solid fa-handshake"></i> Hợp tác Gọn Khỏe (Gọn Khỏe Partnership)
      </span>
      <h1 class="mt-3 text-[28px] sm:text-[40px] font-extrabold leading-[1.15]">
        Đưa trải nghiệm sàng lọc CHECK về ngay không gian Gym &amp; Spa của bạn
      </h1>
      <p class="mt-3 text-[14px] sm:text-[15.5px] text-slate-200 leading-relaxed">
        Mô hình hợp tác vận hành linh hoạt dành cho chủ phòng tập Gym và Spa: gia tăng giá trị trải nghiệm cho hội viên/khách hàng tại điểm, phối hợp giới thiệu hai chiều minh bạch khi khách chủ động đồng ý.
      </p>
      <div class="mt-6 flex flex-wrap gap-3">
        <a href="#form-hop-tac" class="h-12 px-7 rounded-full bg-[#A2CF27] hover:bg-[#8FB922] text-[#0E3B54] font-extrabold text-[14px] inline-flex items-center justify-center gap-2 transition shadow-md">
          Đăng ký trao đổi hợp tác <i class="fa-solid fa-arrow-right text-[11px]"></i>
        </a>
        <a href="#van-hanh-gym-spa" class="h-12 px-6 rounded-full border border-white/30 hover:bg-white/10 text-white font-bold text-[13.5px] inline-flex items-center justify-center transition">
          Xem cách vận hành tại Gym &amp; Spa
        </a>
      </div>
    </div>
  </section>

  <!-- LỢI ÍCH CỐT LÕI CỦA MÔ HÌNH HỢP TÁC -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F5EFE6] soft-shadow">
      <div class="w-10 h-10 rounded-xl bg-[#EDF5EF] text-[#0F5132] grid place-items-center text-[17px] mb-3"><i class="fa-solid fa-diagram-project"></i></div>
      <h2 class="font-extrabold text-[16px] text-slate-900">Phân vai vận hành rõ ràng</h2>
      <p class="mt-1.5 text-[13px] text-slate-600 leading-relaxed">
        Điểm đối tác phụ trách không gian, trải nghiệm tại chỗ (PT/lịch đo). Toàn bộ đánh giá chuyên môn y khoa và theo dõi điều trị do Trung tâm Gọn Khỏe by Qcare đảm nhận.
      </p>
    </div>
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F5EFE6] soft-shadow">
      <div class="w-10 h-10 rounded-xl bg-[#EBF3F7] text-[#0E3B54] grid place-items-center text-[17px] mb-3"><i class="fa-solid fa-arrows-left-right"></i></div>
      <h2 class="font-extrabold text-[16px] text-slate-900">Giới thiệu hai chiều khi khách đồng ý</h2>
      <p class="mt-1.5 text-[13px] text-slate-600 leading-relaxed">
        Tôn trọng quyền riêng tư tuyệt đối: khách xem kết quả CHECK ngắn miễn phí, chỉ kết nối trao đổi với Gọn Khỏe hoặc quay lại điểm tập/spa khi khách chủ động lựa chọn.
      </p>
    </div>
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F5EFE6] soft-shadow">
      <div class="w-10 h-10 rounded-xl bg-[#F2F9DE] text-[#4A6B0A] grid place-items-center text-[17px] mb-3"><i class="fa-solid fa-qrcode"></i></div>
      <h2 class="font-extrabold text-[16px] text-slate-900">Luồng CHECK &amp; QR đồng bộ</h2>
      <p class="mt-1.5 text-[13px] text-slate-600 leading-relaxed">
        Mỗi điểm đối tác có mã nguồn web/QR riêng giúp đo lường minh bạch lượt quét, lượt hoàn tất CHECK và lịch trải nghiệm mà không làm lộ dữ liệu sức khỏe cá nhân.
      </p>
    </div>
  </section>

  <!-- 2. XEM GỌN KHỎE VẬN HÀNH TẠI GYM VÀ SPA (2 HỒ SƠ MẪU) -->
  <section id="van-hanh-gym-spa" class="scroll-mt-24">
    <div class="max-w-[760px] mb-6">
      <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#0F5132]">MÔ HÌNH TRIỂN KHAI THỰC TẾ</div>
      <h2 class="mt-1 text-[24px] sm:text-[32px] font-extrabold text-slate-900">Xem Gọn Khỏe vận hành tại Gym và Spa</h2>
      <p class="mt-1.5 text-[13.5px] text-slate-600">
        Hai hồ sơ mô hình đối tác thí điểm dưới đây minh họa rõ cách phối hợp tại điểm tập luyện và không gian chăm sóc sắc đẹp.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Thẻ 1: Gọn Khỏe tại Gym -->
      <?php
        $gym_loc = null; $spa_loc = null;
        foreach ($partners as $pt) {
            if ($pt['clocation_type'] === 'gym') $gym_loc = $pt;
            if ($pt['clocation_type'] === 'spa') $spa_loc = $pt;
        }
        $gym_active = ($gym_loc && $gym_loc['cstatus'] === 'active');
        $spa_active = ($spa_loc && $spa_loc['cstatus'] === 'active');
        $gym_img    = ($gym_loc && !empty($gym_loc['cimage'])) ? $gym_loc['cimage'] : 'images/fitup-gym-demo.jpg';
        $spa_img    = ($spa_loc && !empty($spa_loc['cimage'])) ? $spa_loc['cimage'] : 'images/fitup-spa-demo.jpg';
      ?>

      <article class="bg-white rounded-2xl sm:rounded-3xl border border-[#DCEAE0] soft-shadow overflow-hidden flex flex-col justify-between">
        <div>
          <div class="relative aspect-[16/9] bg-[#EDF5EF]">
            <?php echo gx_render_image($gym_img, 'Mô hình Gọn Khỏe vận hành tại Gym', 'w-full h-full object-cover', 'loading="lazy"'); ?>
            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[10.5px] font-extrabold uppercase <?php echo $gym_active ? 'bg-emerald-600 text-white' : 'bg-white/95 text-[#0F5132] border border-[#D8E7DC]'; ?>">
              <?php echo $gym_active ? 'Đang hoạt động' : 'Mô hình minh họa'; ?>
            </span>
          </div>
          <div class="p-5 sm:p-6">
            <h3 class="text-[20px] sm:text-[22px] font-extrabold text-slate-900">
              <?php echo $gym_active ? ('Gọn Khỏe tại ' . htmlspecialchars($gym_loc['cname'])) : 'Gọn Khỏe tại Gym (FitUp Gym – Minh họa)'; ?>
            </h3>
            <ul class="mt-3 space-y-2 text-[13px] text-slate-600 leading-relaxed">
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#75A015] mt-1 shrink-0"></i> <span><strong>Trải nghiệm hội viên:</strong> Thử Trạm Sức mạnh 3 phút (đo lực bóp tay) để có mốc so sánh và làm CHECK 5 phút ngay tại phòng tập.</span></li>
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#75A015] mt-1 shrink-0"></i> <span><strong>Vai trò Gym:</strong> Phụ trách trải nghiệm tại trạm, hướng dẫn tập luyện/PT và hẹn đo lại theo định kỳ.</span></li>
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#75A015] mt-1 shrink-0"></i> <span><strong>Vai trò Gọn Khỏe:</strong> Tiếp nhận yêu cầu tư vấn cân nặng/y khoa khi hội viên chủ động đăng ký.</span></li>
            </ul>
          </div>
        </div>
        <div class="px-5 pb-5 sm:px-6 sm:pb-6 flex flex-wrap gap-2.5">
          <a href="<?php echo base_url() . 'dia-diem/' . ($gym_loc ? htmlspecialchars($gym_loc['cslug']) : 'fitup-gym'); ?>" class="h-10 px-4 rounded-full bg-[#EDF5EF] hover:bg-[#DFEFE4] text-[#0F5132] font-bold text-[12.5px] inline-flex items-center justify-center gap-1 transition">
            Xem cách vận hành <span aria-hidden="true">›</span>
          </a>
          <button type="button" onclick="selectPartnerTypeAndScroll('gym')" class="h-10 px-4 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[12.5px] inline-flex items-center justify-center transition cursor-pointer">
            Tôi muốn triển khai tại Gym
          </button>
        </div>
      </article>

      <!-- Thẻ 2: Gọn Khỏe tại Spa -->
      <article class="bg-white rounded-2xl sm:rounded-3xl border border-[#DCEAE0] soft-shadow overflow-hidden flex flex-col justify-between">
        <div>
          <div class="relative aspect-[16/9] bg-[#EDF5EF]">
            <?php echo gx_render_image($spa_img, 'Mô hình Gọn Khỏe vận hành tại Spa', 'w-full h-full object-cover', 'loading="lazy"'); ?>
            <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[10.5px] font-extrabold uppercase <?php echo $spa_active ? 'bg-emerald-600 text-white' : 'bg-white/95 text-[#0F5132] border border-[#D8E7DC]'; ?>">
              <?php echo $spa_active ? 'Đang hoạt động' : 'Mô hình minh họa'; ?>
            </span>
          </div>
          <div class="p-5 sm:p-6">
            <h3 class="text-[20px] sm:text-[22px] font-extrabold text-slate-900">
              <?php echo $spa_active ? ('Gọn Khỏe tại ' . htmlspecialchars($spa_loc['cname'])) : 'Gọn Khỏe tại Spa (FitUp Spa – Minh họa)'; ?>
            </h3>
            <ul class="mt-3 space-y-2 text-[13px] text-slate-600 leading-relaxed">
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#75A015] mt-1 shrink-0"></i> <span><strong>Trải nghiệm khách hàng:</strong> Khách quét QR làm CHECK 5 phút ngay trên điện thoại ở khu vực chờ và xem kết quả riêng tư.</span></li>
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#75A015] mt-1 shrink-0"></i> <span><strong>Vai trò Spa:</strong> Phụ trách không gian đón tiếp, trải nghiệm chăm sóc vóc dáng tại điểm theo quy chuẩn.</span></li>
              <li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#75A015] mt-1 shrink-0"></i> <span><strong>Vai trò Gọn Khỏe:</strong> Tiếp nhận và hỗ trợ chuyên môn những khách chủ động yêu cầu kết nối.</span></li>
            </ul>
          </div>
        </div>
        <div class="px-5 pb-5 sm:px-6 sm:pb-6 flex flex-wrap gap-2.5">
          <a href="<?php echo base_url() . 'dia-diem/' . ($spa_loc ? htmlspecialchars($spa_loc['cslug']) : 'fitup-spa'); ?>" class="h-10 px-4 rounded-full bg-[#EDF5EF] hover:bg-[#DFEFE4] text-[#0F5132] font-bold text-[12.5px] inline-flex items-center justify-center gap-1 transition">
            Xem cách vận hành <span aria-hidden="true">›</span>
          </a>
          <button type="button" onclick="selectPartnerTypeAndScroll('spa')" class="h-10 px-4 rounded-full bg-[#0E3B54] hover:bg-[#144d6d] text-white font-bold text-[12.5px] inline-flex items-center justify-center transition cursor-pointer">
            Tôi muốn triển khai tại Spa
          </button>
        </div>
      </article>
    </div>
  </section>

  <!-- 3. FORM ĐĂNG KÝ TRAO ĐỔI HỢP TÁC B2B (GỬI ĐỘI PHÁT TRIỂN ĐỐI TÁC - KHÔNG HỎI DỮ LIỆU SỨC KHỎE) -->
  <section id="form-hop-tac" class="scroll-mt-24 bg-[#EDF5EF] rounded-2xl sm:rounded-3xl border border-[#D8E7DC] p-5 sm:p-8 md:p-10">
    <div class="max-w-[700px] mx-auto">
      <div class="text-center mb-6">
        <span class="inline-block px-3 py-1 rounded-full bg-white text-[#0F5132] border border-[#D8E7DC] text-[11px] font-extrabold uppercase tracking-wider">
          Đội Phát triển Đối tác Gọn Khỏe
        </span>
        <h2 class="mt-2 text-[24px] sm:text-[32px] font-extrabold text-slate-900">Đăng ký trao đổi hợp tác</h2>
        <p class="mt-1.5 text-[13.5px] text-slate-600">
          Để lại thông tin cơ sở để Đội phát triển đối tác Gọn Khỏe liên hệ trao đổi trực tiếp về phương án triển khai phù hợp.
        </p>
      </div>

      <form id="partner-b2b-form" onsubmit="submitPartnerB2BForm(event)" class="bg-white rounded-2xl p-5 sm:p-7 border border-[#DCEAE0] shadow-xs space-y-4">
        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="pt-type" class="block text-[12px] font-bold text-slate-700 mb-1">Loại điểm dự kiến triển khai <span class="text-rose-600">*</span></label>
            <select id="pt-type" required class="w-full h-11 px-3.5 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#0F5132]">
              <option value="gym">Gym / Trung tâm thể hình</option>
              <option value="spa">Spa / Chăm sóc sắc đẹp</option>
              <option value="studio">Pilates / Yoga / Studio</option>
              <option value="other">Mô hình khác</option>
            </select>
          </div>
          <div>
            <label for="pt-brand" class="block text-[12px] font-bold text-slate-700 mb-1">Tên Gym / Spa / Doanh nghiệp <span class="text-rose-600">*</span></label>
            <input type="text" id="pt-brand" required placeholder="VD: FitUp Gym Quận 7" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#0F5132]">
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="pt-contact" class="block text-[12px] font-bold text-slate-700 mb-1">Họ tên người liên hệ <span class="text-rose-600">*</span></label>
            <input type="text" id="pt-contact" required placeholder="Họ tên chủ cơ sở / quản lý" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#0F5132]">
          </div>
          <div>
            <label for="pt-area" class="block text-[12px] font-bold text-slate-700 mb-1">Khu vực (Quận / Thành phố) <span class="text-rose-600">*</span></label>
            <input type="text" id="pt-area" required placeholder="VD: Quận 7, TP.HCM" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#0F5132]">
          </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label for="pt-phone" class="block text-[12px] font-bold text-slate-700 mb-1">Số điện thoại / Zalo liên hệ <span class="text-rose-600">*</span></label>
            <input type="tel" id="pt-phone" required placeholder="09xx xxx xxx" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#0F5132]">
          </div>
          <div>
            <label for="pt-email" class="block text-[12px] font-bold text-slate-700 mb-1">Email (không bắt buộc)</label>
            <input type="email" id="pt-email" placeholder="ten@congty.vn" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#0F5132]">
          </div>
        </div>

        <div>
          <label for="pt-note" class="block text-[12px] font-bold text-slate-700 mb-1">Ghi chú thêm (quy mô hội viên, khung giờ trao đổi...)</label>
          <textarea id="pt-note" rows="3" placeholder="Chia sẻ thêm về không gian hoặc nhu cầu hợp tác của bạn..." class="w-full p-3.5 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#0F5132]"></textarea>
        </div>

        <button type="submit" id="pt-submit-btn" class="w-full h-12 rounded-full bg-[#0F5132] hover:bg-[#0B3D26] text-white font-bold text-[14.5px] flex items-center justify-center gap-2 transition shadow-md cursor-pointer">
          <span>Gửi đăng ký trao đổi hợp tác</span>
          <i class="fa-solid fa-paper-plane text-[12px]"></i>
        </button>

        <div id="pt-feedback" class="hidden p-3.5 rounded-xl text-[13px] font-semibold"></div>
      </form>
    </div>
  </section>

</main>

<script>
function selectPartnerTypeAndScroll(typeVal) {
  var sel = document.getElementById('pt-type');
  if (sel) sel.value = typeVal;
  var formSec = document.getElementById('form-hop-tac');
  if (formSec) formSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function submitPartnerB2BForm(e) {
  e.preventDefault();
  var btn = document.getElementById('pt-submit-btn');
  var fb  = document.getElementById('pt-feedback');

  var fd = new URLSearchParams();
  fd.append('partner_type', document.getElementById('pt-type').value);
  fd.append('brand_name', document.getElementById('pt-brand').value.trim());
  fd.append('contact_name', document.getElementById('pt-contact').value.trim());
  fd.append('area', document.getElementById('pt-area').value.trim());
  fd.append('phone', document.getElementById('pt-phone').value.trim());
  fd.append('email', document.getElementById('pt-email').value.trim());
  fd.append('note', document.getElementById('pt-note').value.trim());

  if (btn) { btn.disabled = true; btn.innerHTML = '<span>Đang gửi thông tin...</span>'; }
  fetch('<?php echo base_url(); ?>ajax_actions/partner_inquiry', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: fd.toString()
  })
  .then(function(r) { return r.json(); })
  .then(function(res) {
    if (btn) { btn.disabled = false; btn.innerHTML = '<span>Gửi đăng ký trao đổi hợp tác</span> <i class="fa-solid fa-paper-plane text-[12px]"></i>'; }
    if (fb) {
      fb.classList.remove('hidden');
      if (res.status === 'success') {
        fb.className = 'p-3.5 rounded-xl bg-emerald-100 text-emerald-900 text-[13px] font-semibold';
        fb.textContent = res.message;
        document.getElementById('partner-b2b-form').reset();
      } else {
        fb.className = 'p-3.5 rounded-xl bg-rose-100 text-rose-800 text-[13px] font-semibold';
        fb.textContent = res.message || 'Vui lòng kiểm tra lại thông tin đăng ký.';
      }
    }
  })
  .catch(function() {
    if (btn) { btn.disabled = false; btn.innerHTML = '<span>Gửi đăng ký trao đổi hợp tác</span> <i class="fa-solid fa-paper-plane text-[12px]"></i>'; }
    if (fb) {
      fb.classList.remove('hidden');
      fb.className = 'p-3.5 rounded-xl bg-rose-100 text-rose-800 text-[13px] font-semibold';
      fb.textContent = 'Kết nối bị gián đoạn, vui lòng thử lại sau.';
    }
  });
}
</script>

<?php
  $this->load->view('modules/mod_footer');
  $this->load->view('footer');
?>
