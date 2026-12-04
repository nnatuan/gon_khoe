<!-- GỌN KHỎE CHECK Plus: SÀNG LỌC & HỒ SƠ SỨC KHỎE (HỢP NHẤT) -->
<div id="fast-track-modal-backdrop" class="fasttrack-backdrop" style="display:none;" onclick="handleFastTrackBackdropClick(event)">
  <div class="fasttrack-modal-card" onclick="event.stopPropagation()">
    
    <!-- Modal Header chuẩn Brand Kit Gọn Khỏe (Không còn nhãn FAST TRACK) -->
    <div class="p-4 sm:p-6 border-b border-[#DCEAC7] bg-[#EFF6E4] flex items-start justify-between gap-3 flex-shrink-0">
      <div class="flex items-start gap-3">
        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-[#DCEAC7] text-[#4A6B0A] grid place-items-center text-[19px] sm:text-[21px] flex-shrink-0 mt-0.5">
          <i class="fa-solid fa-briefcase-medical"></i>
        </div>
        <div>
          <div class="flex items-center gap-2 flex-wrap">
            <span class="text-[11.5px] sm:text-[12px] font-bold text-[#4A6B0A] tracking-wide">GỌN KHỎE by Qcare</span>
            <span id="cp-intake-badge" class="px-2 py-0.5 rounded-full bg-white/80 border border-[#DCEAC7] text-[#0E3B54] text-[10px] font-mono font-bold"></span>
          </div>
          <h3 class="text-[20px] sm:text-[24px] font-extrabold text-slate-900 leading-tight mt-0.5">CHECK Plus</h3>
          <div class="text-[12px] sm:text-[13px] font-medium text-slate-600">Sàng lọc &amp; Hồ sơ sức khỏe</div>
          <p class="mt-2 text-[12px] sm:text-[12.5px] text-slate-700 leading-relaxed max-w-[540px]">
            Thông tin tiền sử giúp bác sĩ Gọn Khỏe đánh giá các yếu tố ảnh hưởng đến cân nặng, sức khỏe chuyển hóa và lựa chọn chương trình phù hợp.
          </p>
        </div>
      </div>
      <div class="flex items-center gap-1.5 flex-shrink-0">
        <button type="button" onclick="switchFromPlusToQuick()" class="hidden sm:inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-white/90 hover:bg-white border border-[#DCEAC7] text-[#0E3B54] text-[11px] font-bold transition cursor-pointer" title="Chuyển sang CHECK 5 phút (bản ngắn)">
          <i class="fa-solid fa-repeat text-[10px] text-[#75A015]"></i> Bản ngắn 5 phút
        </button>
        <span class="w-8 h-8 rounded-full bg-white/70 text-[#4A6B0A] grid place-items-center text-[14px]" title="Bảo mật hồ sơ sức khỏe Qcare">
          <i class="fa-solid fa-shield-halved"></i>
        </span>
        <button type="button" onclick="closeCheckPlusModal()" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition grid place-items-center cursor-pointer" aria-label="Đóng">
          <i class="fa-solid fa-xmark text-[14px]"></i>
        </button>
      </div>
    </div>

    <!-- Thanh điều hướng nhanh 6 bước -->
    <div class="px-4 sm:px-6 py-2 bg-[#F8FAF4] border-b border-[#E8EFE0] flex items-center gap-1.5 overflow-x-auto no-scrollbar text-[11px] font-semibold text-slate-600 flex-shrink-0">
      <button type="button" onclick="scrollToCheckPlusStep('cp-step-1')" class="cp-step-pill px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-[#A2CF27] text-[#0E3B54] whitespace-nowrap transition">01. Cơ bản</button>
      <button type="button" onclick="scrollToCheckPlusStep('cp-step-2')" class="cp-step-pill px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-[#A2CF27] whitespace-nowrap transition">02. Bệnh sử</button>
      <button type="button" onclick="scrollToCheckPlusStep('cp-step-3')" class="cp-step-pill px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-[#A2CF27] whitespace-nowrap transition">03. Cảnh báo</button>
      <button type="button" onclick="scrollToCheckPlusStep('cp-step-4')" class="cp-step-pill px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-[#A2CF27] whitespace-nowrap transition">04. Thuốc/Dị ứng</button>
      <button type="button" onclick="scrollToCheckPlusStep('cp-step-5')" class="cp-step-pill px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-[#A2CF27] whitespace-nowrap transition">05. Lối sống/XN</button>
      <button type="button" onclick="scrollToCheckPlusStep('cp-step-6')" class="cp-step-pill px-2.5 py-1 rounded-full bg-white border border-slate-200 hover:border-[#A2CF27] whitespace-nowrap transition">06. Kết quả</button>
    </div>

    <!-- Modal Body (Scrollable) -->
    <form id="fast-track-form" onsubmit="submitFastTrackForm(event)" class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-6 fasttrack-scroll text-slate-800">
      
      <!-- Thông báo đã liên thông dữ liệu từ CHECK 5’ -->
      <div id="cp-prefill-notice" class="hidden bg-[#F2F9DE] border border-[#A2CF27]/50 rounded-2xl p-3 px-4 text-[12px] text-[#3B5907] flex items-center justify-between gap-2">
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-circle-check text-[#658C0F] text-[14px]"></i>
          <span>Đã chuyển tự động chỉ số thể trạng &amp; mục tiêu từ <strong>CHECK 5’</strong>. Bạn không cần nhập lại.</span>
        </div>
        <span id="cp-draft-saved-indicator" class="text-[10.5px] font-semibold text-slate-500 whitespace-nowrap"></span>
      </div>

      <!-- ========================================================= -->
      <!-- PHẦN 1: 1. THÔNG TIN CƠ BẢN BỆNH NHÂN                     -->
      <!-- ========================================================= -->
      <div id="cp-step-1" class="space-y-3.5">
        <div class="text-[14px] sm:text-[15px] font-extrabold text-slate-900 uppercase tracking-wide flex items-center gap-2">
          <i class="fa-regular fa-circle-user text-slate-600 text-[15px]"></i>
          <span>1. THÔNG TIN CƠ BẢN BỆNH NHÂN</span>
        </div>

        <div>
          <label for="ft-name" class="block text-[12.5px] font-medium text-slate-700 mb-1">Họ và tên bệnh nhân <span class="text-rose-600">*</span></label>
          <input type="text" id="ft-name" name="name" placeholder="Nhập họ và tên đầy đủ" oninput="onCheckPlusInputChange()" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] focus:ring-2 focus:ring-[#A2CF27]/20 transition" required>
        </div>

        <div>
          <label for="ft-phone" class="block text-[12.5px] font-medium text-slate-700 mb-1">Số điện thoại liên hệ <span class="text-rose-600">*</span></label>
          <input type="tel" id="ft-phone" name="phone" placeholder="090xxxxxxx hoặc 035xxxxxxx" oninput="onCheckPlusInputChange()" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] focus:ring-2 focus:ring-[#A2CF27]/20 transition" required>
        </div>

        <div class="grid grid-cols-2 gap-3.5">
          <div>
            <label for="ft-birthyear" class="block text-[12.5px] font-medium text-slate-700 mb-1">Năm sinh</label>
            <input type="number" id="ft-birthyear" name="birth_year" placeholder="1985" min="1925" max="2015" oninput="onCheckPlusInputChange()" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] transition">
          </div>
          <div>
            <label for="ft-gender" class="block text-[12.5px] font-medium text-slate-700 mb-1">Giới tính</label>
            <select id="ft-gender" name="gender" onchange="onCheckPlusInputChange()" class="w-full h-11 px-3.5 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] transition">
              <option value="Nữ">Nữ</option>
              <option value="Nam">Nam</option>
              <option value="Khác">Khác</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3.5">
          <div>
            <label for="ft-height" class="block text-[12.5px] font-medium text-slate-700 mb-1">Chiều cao (cm)</label>
            <input type="number" step="0.1" id="ft-height" name="height" placeholder="160" min="100" max="230" oninput="calcFastTrackBmi(); onCheckPlusInputChange();" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] transition">
          </div>
          <div>
            <label for="ft-weight" class="block text-[12.5px] font-medium text-slate-700 mb-1">Cân nặng (kg)</label>
            <input type="number" step="0.1" id="ft-weight" name="weight" placeholder="65" min="25" max="250" oninput="calcFastTrackBmi(); onCheckPlusInputChange();" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] transition">
          </div>
        </div>

        <!-- HỘP CHỈ SỐ BMI ĐỊNH HƯỚNG (Đúng giao diện mẫu Ảnh 1) -->
        <div id="ft-bmi-box" class="p-3.5 px-4 rounded-2xl bg-[#F4F4F2] border border-slate-200/80 flex items-center justify-between">
          <div>
            <div class="font-bold text-[13.5px] text-slate-900">Chỉ số BMI định hướng</div>
            <div id="ft-bmi-status" class="text-[12px] text-slate-500 mt-0.5">Nhập chiều cao &amp; cân nặng để tính tự động</div>
          </div>
          <div id="ft-bmi-val" class="font-extrabold text-[22px] sm:text-[24px] text-slate-900">--</div>
        </div>

        <div class="grid grid-cols-2 gap-3.5">
          <div>
            <label for="ft-waist" class="block text-[12.5px] font-medium text-slate-700 mb-1">Vòng eo (cm)</label>
            <input type="number" step="0.1" id="ft-waist" name="waist" placeholder="82" min="45" max="180" oninput="onCheckPlusInputChange()" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] transition">
          </div>
          <div>
            <label for="ft-target-kg" class="block text-[12.5px] font-medium text-slate-700 mb-1">Mục tiêu giảm (kg)</label>
            <input type="number" step="0.1" id="ft-target-kg" name="target_kg" placeholder="5" min="0" max="100" oninput="onCheckPlusInputChange()" class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] transition">
          </div>
        </div>

        <div>
          <label class="block text-[12.5px] font-medium text-slate-700 mb-2">Mục tiêu chăm sóc sức khỏe</label>
          <div class="space-y-2 text-[13.5px] text-slate-800">
            <label class="flex items-center gap-2.5 cursor-pointer py-0.5">
              <input type="radio" name="cp_health_goal" value="Giảm cân / Giảm mỡ" checked onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Giảm cân / Giảm mỡ</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer py-0.5">
              <input type="radio" name="cp_health_goal" value="Cải thiện đường huyết, mỡ máu, sức khỏe chuyển hóa" onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Cải thiện đường huyết, mỡ máu, sức khỏe chuyển hóa</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer py-0.5">
              <input type="radio" name="cp_health_goal" value="Duy trì cân nặng / Giữ kết quả" onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Duy trì cân nặng / Giữ kết quả</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer py-0.5">
              <input type="radio" name="cp_health_goal" value="Cần bác sĩ đánh giá và tư vấn" onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Cần bác sĩ đánh giá và tư vấn</span>
            </label>
          </div>
        </div>
      </div>

      <hr class="border-slate-200/80">

      <!-- ========================================================= -->
      <!-- PHẦN 2: 2. TIỀN SỬ BỆNH LÝ NỀN                            -->
      <!-- ========================================================= -->
      <div id="cp-step-2" class="space-y-3">
        <div>
          <div class="text-[14px] sm:text-[15px] font-extrabold text-slate-900 uppercase tracking-wide flex items-center gap-2">
            <i class="fa-solid fa-heart-pulse text-slate-600 text-[15px]"></i>
            <span>2. TIỀN SỬ BỆNH LÝ NỀN</span>
          </div>
          <p class="text-[12.5px] text-slate-500 mt-1">Chọn tất cả các bệnh lý đã được chẩn đoán hoặc đang theo dõi.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-[13px]" id="ft-conditions-list">
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="prediabetes_dm" value="Tiểu đường / Tiền tiểu đường" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Tiểu đường / Tiền tiểu đường</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="hypertension" value="Tăng huyết áp" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Tăng huyết áp</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="dyslipidemia" value="Rối loạn mỡ máu" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Rối loạn mỡ máu</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="fatty_liver" value="Gan nhiễm mỡ / Bệnh gan" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Gan nhiễm mỡ / Bệnh gan</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="thyroid" value="Bệnh tuyến giáp" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Bệnh tuyến giáp</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="pcos" value="Buồng trứng đa nang (PCOS)" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Buồng trứng đa nang (PCOS)</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="cardiovascular" value="Bệnh tim mạch / Tiền sử đột quỵ" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Bệnh tim mạch / Tiền sử đột quỵ</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="kidney_disease" value="Bệnh thận" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Bệnh thận</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="gerd" value="Bệnh dạ dày / Trào ngược" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Bệnh dạ dày / Trào ngược</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="gout_joint" value="Gout / Thoái hóa khớp" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Gout / Thoái hóa khớp</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="osa" value="Ngưng thở khi ngủ" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Ngưng thở khi ngủ</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="active_cancer" value="Bệnh ung thư đang điều trị" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Bệnh ung thư đang điều trị</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="eating_disorder" value="Rối loạn ăn uống" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Rối loạn ăn uống</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" name="condition_item" data-code="pregnancy_lactation" value="Đang mang thai / Cho con bú" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span>Đang mang thai / Cho con bú</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" id="cp-cond-none" name="condition_item" data-code="none" value="Không có bệnh nền đã biết" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span class="font-medium">Không có bệnh nền đã biết</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" id="cp-cond-unknown" name="condition_item" data-code="unknown" value="Chưa rõ / Chưa từng tầm soát" onchange="handleConditionExclusion(this)" class="cp-round-check">
            <span class="text-slate-600">Chưa rõ / Chưa từng tầm soát</span>
          </label>
        </div>

        <div>
          <input type="text" id="ft-condition-other" name="conditions_other" placeholder="Ghi chú bệnh nền khác (nếu có)..." oninput="onCheckPlusInputChange()" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-white text-[12.5px] outline-none focus:border-[#75A015] transition">
        </div>
      </div>

      <hr class="border-slate-200/80">

      <!-- ========================================================= -->
      <!-- PHẦN 3: 3. SÀNG LỌC DẤU HIỆU CẢNH BÁO                     -->
      <!-- ========================================================= -->
      <div id="cp-step-3" class="space-y-3">
        <div>
          <div class="text-[14px] sm:text-[15px] font-extrabold text-slate-900 uppercase tracking-wide flex items-center gap-2">
            <i class="fa-solid fa-shield-virus text-slate-600 text-[15px]"></i>
            <span>3. SÀNG LỌC DẤU HIỆU CẢNH BÁO</span>
          </div>
          <p class="text-[12.5px] text-slate-500 mt-1">Chọn những dấu hiệu đang xảy ra. Nếu có triệu chứng cấp cứu, không tiếp tục quy trình đăng ký giảm cân.</p>
        </div>

        <div class="space-y-2 text-[13px]" id="ft-redflags-list">
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-[#A2CF27] cursor-pointer transition">
            <input type="checkbox" id="cp-rf-none" name="redflag_item" data-code="none" value="Không có dấu hiệu cảnh báo" checked onchange="handleRedFlagExclusion(this)" class="cp-round-check">
            <span class="font-medium">Không có dấu hiệu cảnh báo</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-rose-400 cursor-pointer transition">
            <input type="checkbox" name="redflag_item" data-code="chest_pain" value="Đau ngực mới xuất hiện hoặc dữ dội" onchange="handleRedFlagExclusion(this)" class="cp-round-check">
            <span>Đau ngực mới xuất hiện hoặc dữ dội</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-rose-400 cursor-pointer transition">
            <input type="checkbox" name="redflag_item" data-code="stroke_signs" value="Yếu liệt đột ngột, méo miệng hoặc khó nói" onchange="handleRedFlagExclusion(this)" class="cp-round-check">
            <span>Yếu liệt đột ngột, méo miệng hoặc khó nói</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-rose-400 cursor-pointer transition">
            <input type="checkbox" name="redflag_item" data-code="severe_dyspnea" value="Khó thở nghiêm trọng" onchange="handleRedFlagExclusion(this)" class="cp-round-check">
            <span>Khó thở nghiêm trọng</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-rose-400 cursor-pointer transition">
            <input type="checkbox" name="redflag_item" data-code="syncope_altered_mental" value="Ngất hoặc rối loạn ý thức" onchange="handleRedFlagExclusion(this)" class="cp-round-check">
            <span>Ngất hoặc rối loạn ý thức</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-rose-400 cursor-pointer transition">
            <input type="checkbox" name="redflag_item" data-code="acute_severe_condition" value="Nôn nhiều, mất nước hoặc rối loạn đường huyết nghiêm trọng" onchange="handleRedFlagExclusion(this)" class="cp-round-check">
            <span>Nôn nhiều, mất nước hoặc rối loạn đường huyết nghiêm trọng</span>
          </label>
          <label class="ft-checkbox-card flex items-center gap-2.5 p-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:border-amber-400 cursor-pointer transition">
            <input type="checkbox" name="redflag_item" data-code="other_symptom_consult" value="Có triệu chứng khác cần bác sĩ tư vấn" onchange="handleRedFlagExclusion(this)" class="cp-round-check">
            <span>Có triệu chứng khác cần bác sĩ tư vấn</span>
          </label>
        </div>

        <!-- HỘP CẢNH BÁO CẤP CỨU NỔI BẬT (MÀU ĐỎ - MỤC 2, 3, 5 PDF) -->
        <div id="cp-emergency-banner" class="hidden rounded-2xl bg-rose-50 border-2 border-rose-500 p-4 text-rose-900 space-y-1.5">
          <div class="font-extrabold text-[14px] flex items-center gap-2 text-rose-700">
            <i class="fa-solid fa-triangle-exclamation text-[16px]"></i>
            <span>CẢNH BÁO CẤP CỨU Y TẾ (MỨC ĐỎ)</span>
          </div>
          <p class="text-[12.5px] leading-relaxed">
            Bạn đang chọn dấu hiệu cảnh báo cấp tính nguy hiểm. <strong>Vui lòng ngừng quy trình đăng ký giảm cân, gọi ngay cấp cứu <a href="tel:115" class="underline font-extrabold">115</a> hoặc nhờ người thân đưa đến cơ sở y tế cấp cứu gần nhất ngay lập tức.</strong>
          </p>
          <p class="text-[11.5px] text-rose-700 italic">
            * Lưu ý: Biểu mẫu này và nút "Gửi đến bác sĩ" không có người trực cấp cứu khẩn cấp và hoàn toàn không thay thế xử trí cấp cứu y khoa.
          </p>
        </div>
      </div>

      <hr class="border-slate-200/80">

      <!-- ========================================================= -->
      <!-- PHẦN 4: 4. THUỐC, DỊ ỨNG VÀ ĐIỀU TRỊ TRƯỚC ĐÂY             -->
      <!-- ========================================================= -->
      <div id="cp-step-4" class="space-y-3.5">
        <div class="text-[14px] sm:text-[15px] font-extrabold text-slate-900 uppercase tracking-wide flex items-center gap-2">
          <i class="fa-solid fa-capsules text-slate-600 text-[15px]"></i>
          <span>4. THUỐC, DỊ ỨNG VÀ ĐIỀU TRỊ TRƯỚC ĐÂY</span>
        </div>

        <div>
          <label for="ft-meds" class="block text-[12.5px] font-medium text-slate-700 mb-1">Thuốc hoặc thực phẩm bổ sung đang dùng</label>
          <textarea id="ft-meds" name="medications" rows="2" placeholder="Tên thuốc, liều dùng; ví dụ thuốc tiểu đường, huyết áp, giảm cân..." oninput="onCheckPlusInputChange()" class="w-full p-3.5 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#75A015] transition"></textarea>
        </div>

        <div>
          <label for="ft-allergies" class="block text-[12.5px] font-medium text-slate-700 mb-1">Dị ứng thuốc / Thực phẩm</label>
          <textarea id="ft-allergies" name="allergies" rows="2" placeholder="Tên chất gây dị ứng và phản ứng nếu biết" oninput="onCheckPlusInputChange()" class="w-full p-3.5 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#75A015] transition"></textarea>
        </div>

        <div>
          <label for="ft-past-treatment" class="block text-[12.5px] font-medium text-slate-700 mb-1">Đã từng giảm cân hoặc điều trị bằng phương pháp nào?</label>
          <textarea id="ft-past-treatment" name="past_treatment" rows="2" placeholder="Ăn kiêng, tập luyện, GLP-1, phẫu thuật, kết quả và tác dụng không mong muốn..." oninput="onCheckPlusInputChange()" class="w-full p-3.5 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#75A015] transition"></textarea>
        </div>

        <div>
          <label for="ft-family-history" class="block text-[12.5px] font-medium text-slate-700 mb-1">Tiền sử gia đình</label>
          <textarea id="ft-family-history" name="family_history" rows="2" placeholder="Béo phì, tiểu đường, bệnh tim mạch, bệnh lý di truyền..." oninput="onCheckPlusInputChange()" class="w-full p-3.5 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#75A015] transition"></textarea>
        </div>
      </div>

      <hr class="border-slate-200/80">

      <!-- ========================================================= -->
      <!-- PHẦN 5: 5. LỐI SỐNG & XÉT NGHIỆM                          -->
      <!-- ========================================================= -->
      <div id="cp-step-5" class="space-y-4">
        <div class="text-[14px] sm:text-[15px] font-extrabold text-slate-900 uppercase tracking-wide flex items-center gap-2">
          <i class="fa-solid fa-heart-circle-check text-slate-600 text-[15px]"></i>
          <span>5. LỐI SỐNG &amp; XÉT NGHIỆM</span>
        </div>

        <div>
          <label class="block text-[12.5px] font-medium text-slate-700 mb-2">Mức độ vận động</label>
          <div class="space-y-2 text-[13.5px] text-slate-800">
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="radio" name="cp_activity" value="Ít vận động, ngồi nhiều" checked onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Ít vận động, ngồi nhiều</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="radio" name="cp_activity" value="Tập 1–2 buổi/tuần" onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Tập 1–2 buổi/tuần</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="radio" name="cp_activity" value="Tập 3–5 buổi/tuần" onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Tập 3–5 buổi/tuần</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="radio" name="cp_activity" value="Tập hầu như mỗi ngày" onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Tập hầu như mỗi ngày</span>
            </label>
          </div>
        </div>

        <div>
          <label class="block text-[12.5px] font-medium text-slate-700 mb-2">Thời gian ngủ trung bình</label>
          <div class="space-y-2 text-[13.5px] text-slate-800">
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="radio" name="cp_sleep" value="Dưới 6 giờ/đêm" onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Dưới 6 giờ/đêm</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="radio" name="cp_sleep" value="6–8 giờ/đêm" checked onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>6–8 giờ/đêm</span>
            </label>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input type="radio" name="cp_sleep" value="Trên 8 giờ/đêm" onchange="onCheckPlusInputChange()" class="w-4 h-4 accent-slate-900">
              <span>Trên 8 giờ/đêm</span>
            </label>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-3.5">
          <div>
            <label for="ft-smoking" class="block text-[12.5px] font-medium text-slate-700 mb-1">Hút thuốc</label>
            <select id="ft-smoking" name="smoking" onchange="onCheckPlusInputChange()" class="w-full h-11 px-3.5 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] transition">
              <option value="Không">Không</option>
              <option value="Có">Có</option>
              <option value="Đã bỏ">Đã bỏ</option>
            </select>
          </div>
          <div>
            <label for="ft-alcohol" class="block text-[12.5px] font-medium text-slate-700 mb-1">Rượu / Bia</label>
            <select id="ft-alcohol" name="alcohol" onchange="onCheckPlusInputChange()" class="w-full h-11 px-3.5 rounded-xl border border-slate-200 bg-white text-[13.5px] outline-none focus:border-[#75A015] transition">
              <option value="Không">Không</option>
              <option value="Thỉnh thoảng">Thỉnh thoảng</option>
              <option value="Thường xuyên">Thường xuyên</option>
            </select>
          </div>
        </div>

        <div>
          <label for="ft-lab-results" class="block text-[12.5px] font-medium text-slate-700 mb-1">Kết quả xét nghiệm gần đây (nếu có)</label>
          <textarea id="ft-lab-results" name="lab_results" rows="2" placeholder="Glucose, HbA1c, mỡ máu, chức năng gan thận, huyết áp..." oninput="handleLabResultsInput(); onCheckPlusInputChange();" class="w-full p-3.5 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#75A015] transition"></textarea>
        </div>

        <!-- Trường Ngày xét nghiệm (Hiển thị bắt buộc khi có cung cấp kết quả xét nghiệm - Mục 2 Bước 05 PDF) -->
        <div id="cp-lab-date-wrap" class="hidden bg-slate-50 border border-slate-200 rounded-xl p-3">
          <label for="ft-lab-date" class="block text-[12px] font-semibold text-[#0E3B54] mb-1">
            <i class="fa-regular fa-calendar-check mr-1 text-[#75A015]"></i> Ngày xét nghiệm gần nhất (vui lòng chọn hoặc nhập ngày xét nghiệm bạn đã cung cấp)
          </label>
          <input type="date" id="ft-lab-date" name="lab_date" onchange="onCheckPlusInputChange()" class="w-full sm:w-64 h-10 px-3.5 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#75A015]">
        </div>

        <div>
          <label for="ft-note" class="block text-[12.5px] font-medium text-slate-700 mb-1">Thông tin khác muốn bác sĩ biết</label>
          <textarea id="ft-note" name="note" rows="2" placeholder="Mong muốn, trở ngại, câu hỏi hoặc vấn đề sức khỏe khác..." oninput="onCheckPlusInputChange()" class="w-full p-3.5 rounded-xl border border-slate-200 bg-white text-[13px] outline-none focus:border-[#75A015] transition"></textarea>
        </div>
      </div>

      <hr class="border-slate-200/80">

      <!-- ========================================================= -->
      <!-- PHẦN 6: 6. KẾT QUẢ SÀNG LỌC & GỢI Ý DỊCH VỤ               -->
      <!-- ========================================================= -->
      <div id="cp-step-6" class="space-y-4">
        <div class="text-[14px] sm:text-[15px] font-extrabold text-slate-900 uppercase tracking-wide flex items-center gap-2">
          <i class="fa-solid fa-chart-column text-slate-600 text-[15px]"></i>
          <span>6. KẾT QUẢ SÀNG LỌC &amp; GỢI Ý DỊCH VỤ</span>
        </div>

        <!-- Checkbox Consent (Bắt buộc trước khi xem kết quả & gửi bác sĩ) -->
        <div class="space-y-1.5">
          <label class="flex items-start gap-2.5 cursor-pointer text-[13px] text-slate-800 leading-relaxed select-none">
            <input type="checkbox" id="cp-consent" checked onchange="onCheckPlusInputChange()" class="cp-round-check mt-0.5 flex-shrink-0">
            <span>Tôi đồng ý sử dụng thông tin đã khai để tạo kết quả sàng lọc và chuyển dữ liệu sức khỏe cho bác sĩ Qcare. Tôi hiểu rằng đây không phải kết luận chẩn đoán.</span>
          </label>
          <div class="pl-7 text-[11.5px] text-slate-500">
            <button type="button" onclick="toggleCheckPlusPrivacyBox()" class="underline hover:text-[#0E3B54] font-medium cursor-pointer">Xem thông báo Quyền riêng tư &amp; Bảo vệ dữ liệu y tế cá nhân</button>
          </div>
          <div id="cp-privacy-box" class="hidden mt-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-[11.5px] text-slate-600 space-y-1 leading-relaxed">
            <div><strong>• Mục đích &amp; Phạm vi:</strong> Thông tin sức khỏe bạn cung cấp chỉ được sử dụng để Bác sĩ chuyên khoa và Care Advisor tại Qcare đánh giá sơ bộ trước buổi khám 1:1.</div>
            <div><strong>• Lưu trữ &amp; Bảo mật:</strong> Bản nháp trên thiết bị chỉ lưu tạm thời trong phiên trình duyệt và tự xóa khi đóng tab. Hồ sơ gửi về máy chủ Qcare được phân quyền nghiêm ngặt.</div>
            <div><strong>• Quyền của người bệnh:</strong> Bạn có quyền yêu cầu xem, đính chính hoặc hủy bỏ hồ sơ bất kỳ lúc nào qua Hotline <strong><?php echo !empty($hotline) ? $hotline : '035.353.8887'; ?></strong> hoặc email <strong>lienhe@gonkhoe.vn</strong>.</div>
          </div>
        </div>

        <!-- Nút Xem kết quả CHECK Plus (Đúng giao diện mẫu Ảnh 3 & Ảnh 4) -->
        <button type="button" onclick="renderCheckPlusResult(true)" class="w-full h-11 rounded-full bg-[#1C1D1A] hover:bg-[#0E3B54] text-white font-bold text-[13.5px] flex items-center justify-center gap-2 transition shadow-sm cursor-pointer">
          <span>Xem kết quả CHECK Plus</span>
        </button>

        <!-- KHUNG KẾT QUẢ SƠ BỘ (Đúng giao diện mẫu Ảnh 4 + Mục 3, 4 PDF) -->
        <div id="cp-result-card" class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 space-y-4 shadow-xs">
          <div class="flex items-center justify-between gap-2 flex-wrap">
            <span class="font-bold text-[14.5px] text-slate-900">Kết quả sơ bộ</span>
            <span id="cp-result-badge" class="font-extrabold text-[13.5px] text-amber-700">CHƯA ĐỦ DỮ LIỆU – Cần nhập thông tin</span>
          </div>

          <!-- Khung BMI trong Kết quả -->
          <div class="rounded-xl bg-[#F4F4F2] p-3.5 px-4">
            <div class="text-[11.5px] text-slate-500 font-medium">BMI</div>
            <div id="cp-result-bmi" class="text-[24px] sm:text-[26px] font-extrabold text-slate-900 leading-tight mt-0.5">--</div>
            <div id="cp-result-bmi-note" class="text-[12px] text-slate-500 mt-0.5">Đánh giá từ thông tin tự khai, cần xác minh khi khám.</div>
          </div>

          <!-- Lý do phân loại (Mục 2 Bước 06 & Mục 3 PDF) -->
          <div id="cp-result-reasons-wrap" class="space-y-1">
            <div class="text-[12.5px] font-bold text-slate-800">Lý do phân loại:</div>
            <ul id="cp-result-reasons" class="list-disc pl-5 text-[12.5px] text-slate-600 space-y-1">
              <li>Vui lòng nhập chiều cao, cân nặng và tích chọn Bước 2, Bước 3 rồi bấm "Xem kết quả CHECK Plus".</li>
            </ul>
          </div>

          <!-- Chương trình được gợi ý để tìm hiểu (Tối đa 2 gói - Mục 4 PDF & Ảnh 4) -->
          <div id="cp-result-packages-wrap" class="space-y-2">
            <div class="font-bold text-[13.5px] text-slate-900">Chương trình được gợi ý để tìm hiểu</div>
            <div id="cp-result-packages" class="space-y-2 text-[13.5px] text-slate-800">
              <!-- Render động tối đa 2 gói ưu tiên -->
            </div>
            <!-- CTA "Tìm hiểu gói" riêng với CTA "Gửi đến bác sĩ" (Mục 4 PDF) -->
            <div class="pt-1">
              <button type="button" onclick="goToPackagesFromCheckPlus()" class="inline-flex items-center gap-1.5 text-[12.5px] font-bold text-[#0E3B54] hover:text-[#75A015] underline underline-offset-4 cursor-pointer">
                <span>Tìm hiểu chi tiết các gói dịch vụ</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
              </button>
            </div>
          </div>

          <!-- Tuyên bố miễn trừ y khoa bắt buộc (Đúng từng chữ Ảnh 4 & Mục 2 Bước 06 PDF) -->
          <p class="text-[12px] text-slate-500 leading-relaxed">
            Đây là gợi ý định hướng, không phải chỉ định thuốc, bảo đảm kết quả giảm cân hoặc xác nhận đủ điều kiện tham gia gói. Bác sĩ sẽ xác minh dữ liệu trước khi tư vấn.
          </p>

          <!-- HỘP XÁC NHẬN ĐÃ GỬI THÀNH CÔNG (Chỉ hiển thị sau khi Server API xác nhận - Mục 1 & Mục 5 PDF) -->
          <div id="cp-submitted-confirmation" class="hidden rounded-xl bg-emerald-50 border border-emerald-300 p-4 text-emerald-950 space-y-1.5">
            <div class="flex items-center justify-between gap-2 flex-wrap">
              <span class="font-extrabold text-[14px] text-emerald-800 flex items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-emerald-600"></i> Đã gửi hồ sơ đến Bác sĩ Qcare
              </span>
              <span id="cp-confirmed-intake-id" class="px-2.5 py-0.5 rounded-full bg-white border border-emerald-300 font-mono font-extrabold text-[12px] text-[#0E3B54]"></span>
            </div>
            <div id="cp-confirmed-meta" class="text-[12px] text-slate-700"></div>
            <div id="cp-confirmed-sla" class="text-[12px] text-emerald-900 font-medium"></div>
          </div>

          <!-- Cụm nút hành động cuối form (Gửi đến bác sĩ / Sao chép bản tóm tắt / Xóa thông tin trên thiết bị) -->
          <div class="space-y-2.5 pt-1">
            <button type="submit" id="ft-submit-btn" class="w-full h-11 sm:h-12 rounded-full bg-[#1C1D1A] hover:bg-[#0E3B54] text-white font-bold text-[13.5px] sm:text-[14px] flex items-center justify-center gap-2 transition shadow-md cursor-pointer">
              <i class="fa-regular fa-paper-plane text-[13px]"></i>
              <span>Gửi đến bác sĩ</span>
            </button>

            <button type="button" onclick="copyCheckPlusSummary()" class="w-full h-10 sm:h-11 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-800 font-semibold text-[13px] flex items-center justify-center gap-2 transition cursor-pointer">
              <i class="fa-regular fa-copy text-[13px]"></i>
              <span>Sao chép bản tóm tắt hồ sơ</span>
            </button>

            <button type="button" onclick="clearCheckPlusDeviceData()" class="w-full h-9 rounded-full bg-transparent hover:bg-rose-50 text-slate-500 hover:text-rose-700 font-medium text-[12px] flex items-center justify-center gap-1.5 transition cursor-pointer">
              <i class="fa-solid fa-rotate-left text-[11px]"></i>
              <span>Xóa thông tin trên thiết bị</span>
            </button>
          </div>
        </div>
      </div>

    </form>
  </div>
</div>

<style>
.fasttrack-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.65);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  z-index: 999999;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 12px;
  animation: ftFadeIn 0.22s ease-out;
}
@keyframes ftFadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}
.fasttrack-modal-card {
  background: #ffffff;
  border-radius: 26px;
  max-width: 680px;
  width: 100%;
  max-height: 93vh;
  display: flex;
  flex-direction: column;
  box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.42), 0 0 0 1px rgba(226, 232, 240, 0.9);
  overflow: hidden;
  animation: ftSlideUp 0.26s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes ftSlideUp {
  from { transform: translateY(16px) scale(0.97); opacity: 0; }
  to { transform: translateY(0) scale(1); opacity: 1; }
}
.fasttrack-scroll::-webkit-scrollbar {
  width: 6px;
}
.fasttrack-scroll::-webkit-scrollbar-track {
  background: #F8FAF2;
}
.fasttrack-scroll::-webkit-scrollbar-thumb {
  background: #CBD5E1;
  border-radius: 999px;
}
.fasttrack-scroll::-webkit-scrollbar-thumb:hover {
  background: #94A3B8;
}
.cp-round-check {
  width: 17px;
  height: 17px;
  accent-color: #1C1D1A;
  border-radius: 999px;
  cursor: pointer;
  flex-shrink: 0;
}
.ft-checkbox-card:has(input:checked) {
  border-color: #94A3B8;
  background-color: #F4F4F2;
  color: #0F172A;
  font-weight: 600;
}
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>

<script>
// ============================================================================
// CẤU HÌNH NGHIỆP VỤ RULESET v1.0 & ENGINE PHÂN LOẠI 4 MÀU GỌN KHỎE CHECK Plus
// ============================================================================
window.CHECK_PLUS_RULESET_V1 = {
  ruleset_version: 'ruleset_v1.0_20261031',
  form_version: 'check_plus_v1.1',
  consent_version: 'consent_v1.0_20261031',
  bmi_thresholds: {
    underweight: 18.5,
    overweight: 23.0,
    obese_1: 25.0,
    obese_2: 30.0
  },
  waist_thresholds: {
    female: 80.0,
    male: 90.0
  },
  packages: {
    'gon-3-5': {
      code: 'gon-3-5',
      title: 'GỌN 3 / GỌN 5 – chương trình để tìm hiểu',
      msg: 'Chương trình có thể phù hợp để tìm hiểu'
    },
    'gon-10': {
      code: 'gon-10',
      title: 'GỌN 10 – chương trình để tìm hiểu',
      msg: 'Bác sĩ sẽ xác nhận mục tiêu và liệu trình'
    },
    'remit': {
      code: 'remit',
      title: 'REMIT – đánh giá chuyển hóa',
      msg: 'Cần xét nghiệm và đánh giá chuyên môn'
    },
    'medical': {
      code: 'medical',
      title: 'GỌN KHỎE MEDICAL – đánh giá phù hợp',
      msg: 'Ưu tiên tư vấn bác sĩ trước khi chọn gói'
    },
    'keep': {
      code: 'keep',
      title: 'GỌN KHỎE KEEP – duy trì kết quả',
      msg: 'Chương trình duy trì kết quả để tìm hiểu'
    }
  }
};

var cpSessionStarted = false;
var cpDraftTTLMs = 30 * 60 * 1000; // Tự động hết hạn nháp sau 30 phút

function getCheckPlusIntakeId() {
  if (typeof window.getOrCreatePatientIntakeId === 'function') {
    return window.getOrCreatePatientIntakeId();
  }
  try {
    var id = sessionStorage.getItem('gx_patient_intake_id');
    if (!id) {
      id = 'GK-' + new Date().toISOString().slice(0,10).replace(/-/g,'') + '-' + Math.floor(100000 + Math.random() * 900000);
      sessionStorage.setItem('gx_patient_intake_id', id);
    }
    return id;
  } catch (e) {
    return 'GK-' + Date.now();
  }
}

function getCheckPlusUtmSource() {
  try {
    var params = new URLSearchParams(window.location.search);
    var src = params.get('src') || params.get('utm_source') || params.get('source') || '';
    var placement = params.get('placement') || '';
    if (src) sessionStorage.setItem('gx_check_src', src);
    if (placement) sessionStorage.setItem('gx_check_placement', placement);
    var savedSrc = src || sessionStorage.getItem('gx_check_src') || '';
    var savedPlacement = placement || sessionStorage.getItem('gx_check_placement') || '';
    if (savedSrc && savedPlacement) return savedSrc + '|' + savedPlacement;
    if (savedSrc) return savedSrc;
    return sessionStorage.getItem('gx_utm_source') || 'direct_website';
  } catch (e) {
    return 'direct_website';
  }
}

function switchFromPlusToQuick() {
  closeCheckPlusModal();
  try {
    var src = sessionStorage.getItem('gx_check_src') || '';
    var placement = sessionStorage.getItem('gx_check_placement') || '';
    var q = new URLSearchParams();
    q.set('variant', 'quick');
    if (src) q.set('src', src);
    if (placement) q.set('placement', placement);
    if (typeof window.switchCheckVariant === 'function') {
      window.switchCheckVariant('quick');
    } else {
      window.location.href = '<?php echo base_url(); ?>check?' + q.toString();
    }
  } catch (e) {
    window.location.href = '<?php echo base_url(); ?>check?variant=quick';
  }
}

/**
 * Ghi nhận 7 sự kiện analytics ẩn danh (không gửi dữ liệu bệnh sử định danh - Mục 6 PDF)
 */
function trackCheckPlusEvent(eventName, stepName, triageColor) {
  try {
    var endpoint = (typeof ci_base_url !== 'undefined' && ci_base_url) ? (ci_base_url + 'ajax_actions/check_plus_event') : '<?php echo base_url(); ?>ajax_actions/check_plus_event';
    var fd = new URLSearchParams();
    fd.append('intake_id', getCheckPlusIntakeId());
    fd.append('event_name', eventName);
    fd.append('step', stepName || '');
    fd.append('triage_color', triageColor || '');
    fd.append('utm_source', getCheckPlusUtmSource());
    fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: fd.toString()
    }).catch(function() {});
  } catch (e) {}
}

/**
 * Mở công cụ GỌN KHỎE CHECK Plus (Hỗ trợ prefill từ CHECK 5’)
 */
function openCheckPlusModal(options) {
  options = options || {};
  var modal = document.getElementById('fast-track-modal-backdrop');
  if (!modal) return;

  var intakeId = getCheckPlusIntakeId();
  var badgeEl = document.getElementById('cp-intake-badge');
  if (badgeEl) badgeEl.textContent = 'Mã phiên: ' + intakeId;

  // Khôi phục bản nháp trong phiên nếu còn hạn
  var restoredDraft = restoreCheckPlusDraft();

  // Nếu có yêu cầu prefill từ CHECK 5’ (khi người dùng đồng ý)
  var shouldPrefill = options.prefillFromCheck5 !== false;
  if (shouldPrefill && typeof window.getCheck5State === 'function') {
    var c5 = window.getCheck5State();
    var hEl = document.getElementById('ft-height');
    var wEl = document.getElementById('ft-weight');
    var byEl = document.getElementById('ft-birthyear');
    var gEl = document.getElementById('ft-gender');
    var tkEl = document.getElementById('ft-target-kg');
    var nameEl = document.getElementById('ft-name');
    var phoneEl = document.getElementById('ft-phone');
    var prefillNotice = document.getElementById('cp-prefill-notice');

    var didPrefill = false;
    if (hEl && (!hEl.value || !restoredDraft) && c5.height) { hEl.value = c5.height; didPrefill = true; }
    if (wEl && (!wEl.value || !restoredDraft) && c5.weight) { wEl.value = c5.weight; didPrefill = true; }
    if (byEl && (!byEl.value || !restoredDraft) && c5.birth_year) { byEl.value = c5.birth_year; didPrefill = true; }
    if (gEl && (!restoredDraft) && c5.gender) { gEl.value = c5.gender; didPrefill = true; }
    if (tkEl && (!tkEl.value || !restoredDraft) && c5.target_kg !== undefined && c5.target_kg !== '') {
      tkEl.value = c5.target_kg;
      didPrefill = true;
    }

    try {
      var savedLeadName = sessionStorage.getItem('gx_lead_name');
      var savedLeadPhone = sessionStorage.getItem('gx_lead_phone');
      if (nameEl && !nameEl.value && savedLeadName) nameEl.value = savedLeadName;
      if (phoneEl && !phoneEl.value && savedLeadPhone) phoneEl.value = savedLeadPhone;
    } catch (e) {}

    if (didPrefill && prefillNotice) {
      prefillNotice.classList.remove('hidden');
    }
  }

  calcFastTrackBmi();
  renderCheckPlusResult(false);

  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';

  trackCheckPlusEvent('open', options.source || 'modal_open', '');

  setTimeout(function() {
    var nameInput = document.getElementById('ft-name');
    if (nameInput && !nameInput.value) nameInput.focus();
  }, 180);
}

// Giữ hàm alias tương thích ngược với mọi chỗ gọi cũ
function openFastTrackModal() {
  openCheckPlusModal({ source: 'legacy_fast_track_redirect', prefillFromCheck5: true });
}

function closeCheckPlusModal() {
  var modal = document.getElementById('fast-track-modal-backdrop');
  if (modal) {
    modal.style.display = 'none';
    document.body.style.overflow = '';
  }
}
function closeFastTrackModal() {
  closeCheckPlusModal();
}

function handleFastTrackBackdropClick(event) {
  if (event.target && event.target.id === 'fast-track-modal-backdrop') {
    closeCheckPlusModal();
  }
}

function scrollToCheckPlusStep(stepId) {
  var el = document.getElementById(stepId);
  var formEl = document.getElementById('fast-track-form');
  if (el && formEl) {
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    trackCheckPlusEvent('section_complete', stepId, '');
  }
}

function toggleCheckPlusPrivacyBox() {
  var box = document.getElementById('cp-privacy-box');
  if (box) box.classList.toggle('hidden');
}

/**
 * Tính BMI định hướng (hỗ trợ số thập phân, kiểm tra biên hợp lý)
 */
function calcFastTrackBmi() {
  var hEl = document.getElementById('ft-height');
  var wEl = document.getElementById('ft-weight');
  var valEl = document.getElementById('ft-bmi-val');
  var statusEl = document.getElementById('ft-bmi-status');
  if (!hEl || !wEl || !valEl || !statusEl) return null;

  var h = parseFloat(String(hEl.value).replace(',', '.'));
  var w = parseFloat(String(wEl.value).replace(',', '.'));

  if (!isNaN(h) && !isNaN(w) && h >= 100 && h <= 230 && w >= 25 && w <= 250) {
    var bmi = w / ((h / 100) * (h / 100));
    var bmiFixed = bmi.toFixed(1);
    valEl.textContent = bmiFixed;

    if (bmi < 18.5) {
      statusEl.textContent = 'Thiếu cân (BMI dưới 18.5)';
    } else if (bmi < 23.0) {
      statusEl.textContent = 'Bình thường (BMI 18.5 – 22.9)';
    } else if (bmi < 25.0) {
      statusEl.textContent = 'Tiền thừa cân (BMI 23.0 – 24.9)';
    } else if (bmi < 30.0) {
      statusEl.textContent = 'Thừa cân độ 1 (BMI 25.0 – 29.9)';
    } else {
      statusEl.textContent = 'BMI từ 30 trở lên';
    }
    return parseFloat(bmiFixed);
  } else {
    valEl.textContent = '--';
    statusEl.textContent = 'Nhập chiều cao (100–230cm) & cân nặng (25–250kg)';
    return null;
  }
}

/**
 * Logic loại trừ 2 chiều cho Bước 02: "Không có bệnh nền đã biết"
 */
function handleConditionExclusion(changedCheckbox) {
  var allCbs = document.querySelectorAll('input[name="condition_item"]');
  var noneCb = document.getElementById('cp-cond-none');
  if (!changedCheckbox || !noneCb) return;

  if (changedCheckbox === noneCb && noneCb.checked) {
    allCbs.forEach(function(cb) {
      if (cb !== noneCb) cb.checked = false;
    });
  } else if (changedCheckbox !== noneCb && changedCheckbox.checked) {
    noneCb.checked = false;
  }
  onCheckPlusInputChange();
}

/**
 * Logic loại trừ 2 chiều cho Bước 03: "Không có dấu hiệu cảnh báo" + Hiển thị cảnh báo ĐỎ tức thì
 */
function handleRedFlagExclusion(changedCheckbox) {
  var allRfs = document.querySelectorAll('input[name="redflag_item"]');
  var noneRf = document.getElementById('cp-rf-none');
  if (!changedCheckbox || !noneRf) return;

  if (changedCheckbox === noneRf && noneRf.checked) {
    allRfs.forEach(function(cb) {
      if (cb !== noneRf) cb.checked = false;
    });
  } else if (changedCheckbox !== noneRf && changedCheckbox.checked) {
    noneRf.checked = false;
  }

  // Kiểm tra nếu không có ô nào được chọn thì không tự động ép, nhưng kiểm tra banner cấp cứu
  var emergencyCodes = ['chest_pain', 'stroke_signs', 'severe_dyspnea', 'syncope_altered_mental', 'acute_severe_condition'];
  var hasEmergency = false;
  allRfs.forEach(function(cb) {
    if (cb.checked && emergencyCodes.indexOf(cb.getAttribute('data-code')) !== -1) {
      hasEmergency = true;
    }
  });

  var emergencyBanner = document.getElementById('cp-emergency-banner');
  if (emergencyBanner) {
    if (hasEmergency) {
      emergencyBanner.classList.remove('hidden');
    } else {
      emergencyBanner.classList.add('hidden');
    }
  }
  onCheckPlusInputChange();
}

/**
 * Hiển thị bắt buộc trường Ngày xét nghiệm khi có nhập kết quả xét nghiệm (Mục 2 Bước 05 PDF)
 */
function handleLabResultsInput() {
  var labEl = document.getElementById('ft-lab-results');
  var wrapEl = document.getElementById('cp-lab-date-wrap');
  var dateEl = document.getElementById('ft-lab-date');
  if (!labEl || !wrapEl) return;

  if (labEl.value.trim().length > 0) {
    wrapEl.classList.remove('hidden');
    if (dateEl && !dateEl.value) {
      dateEl.value = new Date().toISOString().slice(0, 10);
    }
  } else {
    wrapEl.classList.add('hidden');
  }
}

/**
 * Thu thập dữ liệu hiện tại trên biểu mẫu CHECK Plus
 */
function collectCheckPlusFormData() {
  var name = document.getElementById('ft-name')?.value.trim() || '';
  var phone = document.getElementById('ft-phone')?.value.trim() || '';
  var birthYear = document.getElementById('ft-birthyear')?.value.trim() || '';
  var gender = document.getElementById('ft-gender')?.value || 'Nữ';
  var height = document.getElementById('ft-height')?.value.trim() || '';
  var weight = document.getElementById('ft-weight')?.value.trim() || '';
  var waist = document.getElementById('ft-waist')?.value.trim() || '';
  var targetKg = document.getElementById('ft-target-kg')?.value.trim() || '';
  var healthGoal = document.querySelector('input[name="cp_health_goal"]:checked')?.value || 'Giảm cân / Giảm mỡ';

  var condLabels = [];
  var condCodes = [];
  document.querySelectorAll('input[name="condition_item"]:checked').forEach(function(cb) {
    condLabels.push(cb.value);
    condCodes.push(cb.getAttribute('data-code') || cb.value);
  });

  var rfLabels = [];
  var rfCodes = [];
  document.querySelectorAll('input[name="redflag_item"]:checked').forEach(function(cb) {
    rfLabels.push(cb.value);
    rfCodes.push(cb.getAttribute('data-code') || cb.value);
  });

  var conditionsOther = document.getElementById('ft-condition-other')?.value.trim() || '';
  var medications = document.getElementById('ft-meds')?.value.trim() || '';
  var allergies = document.getElementById('ft-allergies')?.value.trim() || '';
  var pastTreatment = document.getElementById('ft-past-treatment')?.value.trim() || '';
  var familyHistory = document.getElementById('ft-family-history')?.value.trim() || '';
  var activityLevel = document.querySelector('input[name="cp_activity"]:checked')?.value || 'Ít vận động, ngồi nhiều';
  var sleepDuration = document.querySelector('input[name="cp_sleep"]:checked')?.value || '6–8 giờ/đêm';
  var smoking = document.getElementById('ft-smoking')?.value || 'Không';
  var alcohol = document.getElementById('ft-alcohol')?.value || 'Không';
  var labResults = document.getElementById('ft-lab-results')?.value.trim() || '';
  var labDate = document.getElementById('ft-lab-date')?.value.trim() || '';
  var note = document.getElementById('ft-note')?.value.trim() || '';
  var consentAgreed = document.getElementById('cp-consent')?.checked ? 1 : 0;

  return {
    intake_id: getCheckPlusIntakeId(),
    name: name,
    phone: phone,
    birth_year: birthYear,
    gender: gender,
    height: height,
    weight: weight,
    waist: waist,
    target_kg: targetKg,
    health_goal: healthGoal,
    conditions_labels: condLabels,
    conditions_codes: condCodes,
    conditions_other: conditionsOther,
    red_flags_labels: rfLabels,
    red_flags_codes: rfCodes,
    medications: medications,
    allergies: allergies,
    past_treatment: pastTreatment,
    family_history: familyHistory,
    activity_level: activityLevel,
    sleep_duration: sleepDuration,
    smoking: smoking,
    alcohol: alcohol,
    lab_results: labResults,
    lab_date: labDate,
    note: note,
    consent_agreed: consentAgreed
  };
}

/**
 * ENGINE PHÂN LOẠI 4 MÀU & GỢI Ý TỐI ĐA 2 GÓI DỊCH VỤ (Mục 3 & Mục 4 PDF)
 * Logic bắt buộc: RED > ORANGE > YELLOW > GREEN; thiếu dữ liệu quan trọng -> INCOMPLETE (không mặc định Xanh)
 */
window.evaluateCheckPlusRules = function(data, ruleset) {
  ruleset = ruleset || window.CHECK_PLUS_RULESET_V1;
  var h = parseFloat(String(data.height || '').replace(',', '.'));
  var w = parseFloat(String(data.weight || '').replace(',', '.'));
  var waist = parseFloat(String(data.waist || '').replace(',', '.'));
  var targetKg = parseFloat(String(data.target_kg || '').replace(',', '.'));
  var birthYear = parseInt(data.birth_year, 10);
  var gender = data.gender || 'Nữ';
  var healthGoal = data.health_goal || '';
  var condCodes = Array.isArray(data.conditions_codes) ? data.conditions_codes : [];
  var rfCodes = Array.isArray(data.red_flags_codes) ? data.red_flags_codes : [];

  var bmi = null;
  var bmiCat = 'Chưa đủ dữ liệu';
  if (!isNaN(h) && !isNaN(w) && h >= 100 && h <= 230 && w >= 25 && w <= 250) {
    bmi = parseFloat((w / ((h / 100) * (h / 100))).toFixed(1));
    if (bmi < ruleset.bmi_thresholds.underweight) {
      bmiCat = 'Thiếu cân (BMI < 18.5)';
    } else if (bmi < ruleset.bmi_thresholds.overweight) {
      bmiCat = 'Bình thường (BMI 18.5 – 22.9)';
    } else if (bmi < ruleset.bmi_thresholds.obese_1) {
      bmiCat = 'Tiền thừa cân (BMI 23.0 – 24.9)';
    } else if (bmi < ruleset.bmi_thresholds.obese_2) {
      bmiCat = 'Thừa cân độ 1 (BMI 25.0 – 29.9)';
    } else {
      bmiCat = 'BMI từ 30 trở lên';
    }
  }

  var emergencyMap = {
    'chest_pain': 'Đau ngực mới xuất hiện hoặc dữ dội',
    'stroke_signs': 'Yếu liệt đột ngột, méo miệng hoặc khó nói',
    'severe_dyspnea': 'Khó thở nghiêm trọng',
    'syncope_altered_mental': 'Ngất hoặc rối loạn ý thức',
    'acute_severe_condition': 'Nôn nhiều, mất nước hoặc rối loạn đường huyết nghiêm trọng'
  };

  var reasons = [];
  var hasRed = false;
  rfCodes.forEach(function(code) {
    if (emergencyMap[code]) {
      hasRed = true;
      reasons.push('Dấu hiệu cấp cứu: ' + emergencyMap[code]);
    }
  });

  // 1. ƯU TIÊN CAO NHẤT: ĐỎ (RED)
  if (hasRed) {
    return {
      triage_color: 'RED',
      triage_label: 'ĐỎ – Cảnh báo cấp cứu y tế',
      bmi: bmi,
      bmi_category: bmiCat,
      reasons: reasons,
      recommended_packages: [],
      ruleset_version: ruleset.ruleset_version
    };
  }

  // 2. KIỂM TRA THIẾU DỮ LIỆU QUAN TRỌNG (Thiếu != Xanh)
  var hasAnsweredConditions = condCodes.length > 0 || (data.conditions_other && data.conditions_other.length > 0);
  var hasAnsweredRedFlags = rfCodes.length > 0;
  if (bmi === null || !hasAnsweredConditions || !hasAnsweredRedFlags) {
    var missingReasons = [];
    if (bmi === null) missingReasons.push('Chưa nhập chiều cao (100–230cm) và cân nặng (25–250kg) hợp lệ.');
    if (!hasAnsweredConditions) missingReasons.push('Chưa chọn mục 2. Tiền sử bệnh lý nền (nếu khỏe mạnh, vui lòng tích "Không có bệnh nền đã biết").');
    if (!hasAnsweredRedFlags) missingReasons.push('Chưa chọn mục 3. Sàng lọc dấu hiệu cảnh báo.');
    return {
      triage_color: 'INCOMPLETE',
      triage_label: 'CHƯA ĐỦ DỮ LIỆU – Cần bổ sung thông tin',
      bmi: bmi,
      bmi_category: bmiCat,
      reasons: missingReasons,
      recommended_packages: [],
      ruleset_version: ruleset.ruleset_version
    };
  }

  // 3. MÀU CAM (ORANGE): Tiền sử/hoàn cảnh cần bác sĩ đánh giá trước khi chọn gói
  var orangeMap = {
    'pregnancy_lactation': 'Đang mang thai hoặc cho con bú',
    'cardiovascular': 'Bệnh tim mạch / Tiền sử đột quỵ',
    'kidney_disease': 'Bệnh thận cần đánh giá chuyên khoa',
    'active_cancer': 'Bệnh ung thư đang điều trị',
    'eating_disorder': 'Rối loạn ăn uống cần bác sĩ đánh giá'
  };
  var hasOrange = false;
  condCodes.forEach(function(code) {
    if (orangeMap[code]) {
      hasOrange = true;
      reasons.push(orangeMap[code]);
    }
  });
  if (rfCodes.indexOf('other_symptom_consult') !== -1) {
    hasOrange = true;
    reasons.push('Có triệu chứng lâm sàng khác cần bác sĩ tư vấn trực tiếp');
  }
  var currentYear = new Date().getFullYear();
  if (!isNaN(birthYear) && birthYear > 1900 && (currentYear - birthYear) < 18) {
    hasOrange = true;
    reasons.push('Người dưới 18 tuổi cần bác sĩ chuyên khoa đánh giá trực tiếp');
  }
  if (bmi < ruleset.bmi_thresholds.underweight && healthGoal !== 'Duy trì cân nặng / Giữ kết quả') {
    hasOrange = true;
    reasons.push('Chỉ số BMI dưới 18.5 (Thiếu cân) cần bác sĩ đánh giá trước khi chọn chương trình');
  }

  if (hasOrange) {
    var medPkg = Object.assign({}, ruleset.packages['medical'], {
      reason: 'Ưu tiên khám và tư vấn bác sĩ chuyên khoa trước khi lựa chọn gói dịch vụ.'
    });
    return {
      triage_color: 'ORANGE',
      triage_label: 'CAM – Cần đánh giá bác sĩ trước lựa chọn gói',
      bmi: bmi,
      bmi_category: bmiCat,
      reasons: reasons,
      recommended_packages: [medPkg],
      ruleset_version: ruleset.ruleset_version
    };
  }

  // 4. MÀU VÀNG (YELLOW): Có yếu tố nguy cơ chuyển hóa hoặc BMI tăng
  var yellowMap = {
    'prediabetes_dm': 'Tiểu đường / Tiền tiểu đường',
    'hypertension': 'Tăng huyết áp',
    'dyslipidemia': 'Rối loạn mỡ máu',
    'fatty_liver': 'Gan nhiễm mỡ / Bệnh gan',
    'thyroid': 'Bệnh tuyến giáp',
    'pcos': 'Buồng trứng đa nang (PCOS)',
    'gerd': 'Bệnh dạ dày / Trào ngược (GERD)',
    'gout_joint': 'Gout / Thoái hóa khớp',
    'osa': 'Ngưng thở khi ngủ (OSA)',
    'unknown': 'Tiền sử bệnh nền chưa rõ / cần tầm soát'
  };
  var hasYellow = false;
  var metabolicCount = 0;
  var hasGlycemicOrLipid = false;

  condCodes.forEach(function(code) {
    if (yellowMap[code]) {
      hasYellow = true;
      metabolicCount++;
      reasons.push('Bệnh sử ghi nhận: ' + yellowMap[code]);
      if (['prediabetes_dm', 'dyslipidemia', 'fatty_liver', 'pcos'].indexOf(code) !== -1) {
        hasGlycemicOrLipid = true;
      }
    }
  });
  if (data.conditions_other && data.conditions_other.length > 0 && condCodes.indexOf('none') === -1) {
    hasYellow = true;
    metabolicCount++;
    reasons.push('Bệnh sử khác cần bác sĩ rà soát: ' + data.conditions_other);
  }
  if (bmi >= ruleset.bmi_thresholds.overweight) {
    hasYellow = true;
    reasons.push('Chỉ số BMI tăng (' + bmi.toFixed(1) + ' – ' + bmiCat + ')');
  }
  var waistThreshold = (gender === 'Nam') ? ruleset.waist_thresholds.male : ruleset.waist_thresholds.female;
  if (!isNaN(waist) && waist >= waistThreshold) {
    hasYellow = true;
    reasons.push('Vòng eo tăng (' + waist + ' cm, ngưỡng tham chiếu ' + waistThreshold + ' cm)');
  }

  if (hasYellow) {
    var recs = [];
    var addedCodes = {};
    function addPkg(code, customReason) {
      if (!addedCodes[code] && ruleset.packages[code] && recs.length < 2) {
        addedCodes[code] = true;
        recs.push(Object.assign({}, ruleset.packages[code], { reason: customReason || ruleset.packages[code].msg }));
      }
    }

    if (healthGoal === 'Cải thiện đường huyết, mỡ máu, sức khỏe chuyển hóa' || hasGlycemicOrLipid) {
      addPkg('remit', 'Cần xét nghiệm và đánh giá chuyên môn về đường huyết/chuyển hóa');
    }
    if (bmi >= 27.5 || (!isNaN(targetKg) && targetKg >= 7)) {
      addPkg('gon-10', 'Bác sĩ sẽ xác nhận mục tiêu và liệu trình');
    } else if (healthGoal === 'Duy trì cân nặng / Giữ kết quả') {
      addPkg('keep', 'Chương trình duy trì kết quả để tìm hiểu');
    } else {
      addPkg('gon-3-5', 'Chương trình có thể phù hợp để tìm hiểu');
    }
    if (bmi >= 30.0 || metabolicCount >= 2 || healthGoal === 'Cần bác sĩ đánh giá và tư vấn') {
      addPkg('medical', 'Ưu tiên tư vấn bác sĩ trước khi chọn gói');
    }
    if (recs.length < 2) {
      addPkg('medical', 'Ưu tiên tư vấn bác sĩ trước khi chọn gói');
    }

    return {
      triage_color: 'YELLOW',
      triage_label: 'VÀNG – Cần đánh giá chuyển hóa',
      bmi: bmi,
      bmi_category: bmiCat,
      reasons: reasons,
      recommended_packages: recs.slice(0, 2),
      ruleset_version: ruleset.ruleset_version
    };
  }

  // 5. MÀU XANH (GREEN): Không phát hiện cảnh báo từ thông tin đã khai
  reasons.push('Không phát hiện cảnh báo từ thông tin đã khai (lưu ý: không đồng nghĩa "không bệnh", cần đánh giá trước đăng ký).');
  var greenRecs = [];
  if (healthGoal === 'Duy trì cân nặng / Giữ kết quả') {
    greenRecs.push(Object.assign({}, ruleset.packages['keep'], { reason: 'Chương trình duy trì kết quả để tìm hiểu' }));
    greenRecs.push(Object.assign({}, ruleset.packages['gon-3-5'], { reason: 'Chương trình có thể phù hợp để tìm hiểu' }));
  } else {
    greenRecs.push(Object.assign({}, ruleset.packages['gon-3-5'], { reason: 'Chương trình có thể phù hợp để tìm hiểu (cần đánh giá trước đăng ký)' }));
    greenRecs.push(Object.assign({}, ruleset.packages['keep'], { reason: 'Chương trình duy trì kết quả để tìm hiểu' }));
  }

  return {
    triage_color: 'GREEN',
    triage_label: 'XANH – Không phát hiện cảnh báo từ thông tin đã khai',
    bmi: bmi,
    bmi_category: bmiCat,
    reasons: reasons,
    recommended_packages: greenRecs.slice(0, 2),
    ruleset_version: ruleset.ruleset_version
  };
};

/**
 * Hiển thị kết quả lên Khung Kết quả sơ bộ (Bước 06)
 */
function renderCheckPlusResult(scrollToCard) {
  var data = collectCheckPlusFormData();
  var res = window.evaluateCheckPlusRules(data);

  var badgeEl = document.getElementById('cp-result-badge');
  var bmiEl = document.getElementById('cp-result-bmi');
  var reasonsEl = document.getElementById('cp-result-reasons');
  var pkgWrapEl = document.getElementById('cp-result-packages-wrap');
  var pkgListEl = document.getElementById('cp-result-packages');

  if (badgeEl) {
    badgeEl.textContent = res.triage_label;
    if (res.triage_color === 'RED') {
      badgeEl.className = 'font-extrabold text-[13.5px] px-3 py-1 rounded-full bg-rose-100 text-rose-700 border border-rose-300';
    } else if (res.triage_color === 'ORANGE') {
      badgeEl.className = 'font-extrabold text-[13.5px] px-3 py-1 rounded-full bg-orange-100 text-orange-800 border border-orange-300';
    } else if (res.triage_color === 'YELLOW') {
      badgeEl.className = 'font-extrabold text-[13.5px] text-amber-700';
    } else if (res.triage_color === 'GREEN') {
      badgeEl.className = 'font-extrabold text-[13.5px] px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300';
    } else {
      badgeEl.className = 'font-bold text-[13px] text-slate-500';
    }
  }

  if (bmiEl) {
    bmiEl.textContent = res.bmi !== null ? res.bmi.toFixed(1) : '--';
  }

  if (reasonsEl) {
    reasonsEl.innerHTML = '';
    res.reasons.forEach(function(r) {
      var li = document.createElement('li');
      li.textContent = r;
      reasonsEl.appendChild(li);
    });
  }

  if (pkgWrapEl && pkgListEl) {
    // Ca cảnh báo (RED / ORANGE) đi tới nhánh chuyên môn, KHÔNG hiện gợi ý mua gói
    if (res.triage_color === 'RED' || res.triage_color === 'ORANGE' || res.recommended_packages.length === 0) {
      pkgWrapEl.classList.add('hidden');
      pkgListEl.innerHTML = '';
    } else {
      pkgWrapEl.classList.remove('hidden');
      pkgListEl.innerHTML = '';
      res.recommended_packages.forEach(function(pkg) {
        var row = document.createElement('div');
        row.className = 'flex items-start gap-2.5';
        row.innerHTML = '<i class="fa-regular fa-circle-check text-amber-700 mt-1 text-[14px] flex-shrink-0"></i>' +
          '<div><div class="font-semibold text-slate-900">' + pkg.title + '</div>' +
          '<div class="text-[12px] text-slate-500">' + (pkg.msg || pkg.reason || '') + '</div></div>';
        pkgListEl.appendChild(row);
      });
    }
  }

  if (scrollToCard) {
    trackCheckPlusEvent('result_viewed', '06_result', res.triage_color);
    var cardEl = document.getElementById('cp-result-card');
    if (cardEl) cardEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  return res;
}

/**
 * Lưu nháp an toàn trong sessionStorage (tự động hết hạn, không dùng localStorage lưu bệnh sử trên máy dùng chung - Mục 6 PDF)
 */
function saveCheckPlusDraft() {
  try {
    var data = collectCheckPlusFormData();
    var payload = {
      saved_at: Date.now(),
      expires_at: Date.now() + cpDraftTTLMs,
      // Chỉ lưu thông tin cơ bản & lựa chọn mã trong phiên làm việc hiện tại
      basic: {
        name: data.name,
        phone: data.phone,
        birth_year: data.birth_year,
        gender: data.gender,
        height: data.height,
        weight: data.weight,
        waist: data.waist,
        target_kg: data.target_kg,
        health_goal: data.health_goal
      },
      conditions_codes: data.conditions_codes,
      red_flags_codes: data.red_flags_codes,
      activity_level: data.activity_level,
      sleep_duration: data.sleep_duration,
      smoking: data.smoking,
      alcohol: data.alcohol
    };
    sessionStorage.setItem('gx_check_plus_session_draft', JSON.stringify(payload));
    var ind = document.getElementById('cp-draft-saved-indicator');
    if (ind) ind.textContent = 'Đã lưu nháp phiên';
  } catch (e) {}
}

function restoreCheckPlusDraft() {
  try {
    var raw = sessionStorage.getItem('gx_check_plus_session_draft');
    if (!raw) return false;
    var draft = JSON.parse(raw);
    if (!draft || !draft.expires_at || Date.now() > draft.expires_at) {
      sessionStorage.removeItem('gx_check_plus_session_draft');
      return false;
    }
    if (draft.basic) {
      if (draft.basic.name && document.getElementById('ft-name')) document.getElementById('ft-name').value = draft.basic.name;
      if (draft.basic.phone && document.getElementById('ft-phone')) document.getElementById('ft-phone').value = draft.basic.phone;
      if (draft.basic.birth_year && document.getElementById('ft-birthyear')) document.getElementById('ft-birthyear').value = draft.basic.birth_year;
      if (draft.basic.gender && document.getElementById('ft-gender')) document.getElementById('ft-gender').value = draft.basic.gender;
      if (draft.basic.height && document.getElementById('ft-height')) document.getElementById('ft-height').value = draft.basic.height;
      if (draft.basic.weight && document.getElementById('ft-weight')) document.getElementById('ft-weight').value = draft.basic.weight;
      if (draft.basic.waist && document.getElementById('ft-waist')) document.getElementById('ft-waist').value = draft.basic.waist;
      if (draft.basic.target_kg && document.getElementById('ft-target-kg')) document.getElementById('ft-target-kg').value = draft.basic.target_kg;
      if (draft.basic.health_goal) {
        var r = document.querySelector('input[name="cp_health_goal"][value="' + draft.basic.health_goal + '"]');
        if (r) r.checked = true;
      }
    }
    if (Array.isArray(draft.conditions_codes) && draft.conditions_codes.length > 0) {
      document.querySelectorAll('input[name="condition_item"]').forEach(function(cb) {
        cb.checked = draft.conditions_codes.indexOf(cb.getAttribute('data-code')) !== -1;
      });
    }
    if (Array.isArray(draft.red_flags_codes) && draft.red_flags_codes.length > 0) {
      document.querySelectorAll('input[name="redflag_item"]').forEach(function(cb) {
        cb.checked = draft.red_flags_codes.indexOf(cb.getAttribute('data-code')) !== -1;
      });
    }
    return true;
  } catch (e) {
    return false;
  }
}

function onCheckPlusInputChange() {
  if (!cpSessionStarted) {
    cpSessionStarted = true;
    trackCheckPlusEvent('start', '01_basic', '');
  }
  saveCheckPlusDraft();
  renderCheckPlusResult(false);
}

/**
 * Sao chép bản tóm tắt hồ sơ vào Clipboard (Đúng nút trên Ảnh 4)
 */
function copyCheckPlusSummary() {
  var data = collectCheckPlusFormData();
  var evalRes = window.evaluateCheckPlusRules(data);
  var pkgs = evalRes.recommended_packages.map(function(p) { return p.title; }).join(', ') || 'Chưa có gợi ý gói';
  var lines = [
    '=== TÓM TẮT HỒ SƠ GỌN KHỎE CHECK PLUS ===',
    '• Mã hồ sơ: ' + data.intake_id,
    '• Họ tên: ' + (data.name || 'Chưa nhập') + ' | SĐT: ' + (data.phone || 'Chưa nhập'),
    '• Năm sinh: ' + (data.birth_year || '--') + ' | Giới tính: ' + data.gender,
    '• Chiều cao: ' + (data.height || '--') + ' cm | Cân nặng: ' + (data.weight || '--') + ' kg | BMI: ' + (evalRes.bmi !== null ? evalRes.bmi : '--'),
    '• Vòng eo: ' + (data.waist || '--') + ' cm | Mục tiêu giảm: ' + (data.target_kg || '--') + ' kg',
    '• Mục tiêu sức khỏe: ' + data.health_goal,
    '• Tiền sử bệnh nền: ' + (data.conditions_labels.join(', ') || 'Chưa chọn'),
    '• Dấu hiệu cảnh báo: ' + (data.red_flags_labels.join(', ') || 'Không có'),
    '• Kết quả sàng lọc: ' + evalRes.triage_label,
    '• Chương trình gợi ý tìm hiểu: ' + pkgs
  ];
  var text = lines.join('\n');
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text).then(function() {
      if (typeof showToast === 'function') showToast('Đã sao chép bản tóm tắt hồ sơ!', 'success');
    });
  } else {
    var ta = document.createElement('textarea');
    ta.value = text;
    document.body.appendChild(ta);
    ta.select();
    document.execCommand('copy');
    ta.remove();
    if (typeof showToast === 'function') showToast('Đã sao chép bản tóm tắt hồ sơ!', 'success');
  }
}

/**
 * Xóa toàn bộ thông tin tạm thời trên thiết bị (Đúng nút trên Ảnh chat 3)
 */
function clearCheckPlusDeviceData() {
  try {
    sessionStorage.removeItem('gx_check_plus_session_draft');
    sessionStorage.removeItem('gx_check5_state');
    sessionStorage.removeItem('gx_patient_intake_id');
    sessionStorage.removeItem('gx_lead_name');
    sessionStorage.removeItem('gx_lead_phone');
    localStorage.removeItem('gx_check_plus_session_draft');
  } catch (e) {}

  var form = document.getElementById('fast-track-form');
  if (form) form.reset();

  var rfNone = document.getElementById('cp-rf-none');
  if (rfNone) rfNone.checked = true;

  var emergencyBanner = document.getElementById('cp-emergency-banner');
  if (emergencyBanner) emergencyBanner.classList.add('hidden');

  var labWrap = document.getElementById('cp-lab-date-wrap');
  if (labWrap) labWrap.classList.add('hidden');

  var confirmBox = document.getElementById('cp-submitted-confirmation');
  if (confirmBox) confirmBox.classList.add('hidden');

  var prefillNotice = document.getElementById('cp-prefill-notice');
  if (prefillNotice) prefillNotice.classList.add('hidden');

  calcFastTrackBmi();
  renderCheckPlusResult(false);

  if (typeof showToast === 'function') {
    showToast('Đã xóa toàn bộ thông tin hồ sơ tạm trên thiết bị này.', 'success');
  }
}

/**
 * CTA "Tìm hiểu gói" riêng với CTA "Gửi đến bác sĩ" (Mục 4 PDF)
 */
function goToPackagesFromCheckPlus() {
  closeCheckPlusModal();
  window.location.href = '<?php echo base_url(); ?>chuong-trinh';
}

/**
 * Gửi hồ sơ CHECK Plus đến Bác sĩ qua API (Không báo thành công trước khi Server xác nhận - Mục 1 & Mục 5 PDF)
 */
function submitFastTrackForm(event) {
  event.preventDefault();
  var data = collectCheckPlusFormData();
  var nameEl = document.getElementById('ft-name');
  var phoneEl = document.getElementById('ft-phone');
  var consentEl = document.getElementById('cp-consent');
  var btn = document.getElementById('ft-submit-btn');

  // 1. Kiểm tra Họ tên
  if (!data.name || data.name.length < 2) {
    if (typeof showToast === 'function') {
      showToast('Vui lòng nhập họ và tên bệnh nhân (*)', 'warning');
    }
    if (nameEl) nameEl.focus();
    return;
  }

  // 2. Kiểm tra Số điện thoại
  var cleanPhone = data.phone.replace(/[^0-9]/g, '');
  if (!data.phone || /[a-zA-Z]/.test(data.phone) || cleanPhone.length < 9 || cleanPhone.length > 12) {
    if (typeof showToast === 'function') {
      showToast('Vui lòng nhập số điện thoại hợp lệ (9–11 chữ số) (*)', 'warning');
    }
    if (phoneEl) phoneEl.focus();
    return;
  }

  // 3. Kiểm tra Consent bắt buộc (Mục 5 PDF)
  if (!data.consent_agreed) {
    if (typeof showToast === 'function') {
      showToast('Vui lòng tích đồng ý xử lý và chuyển dữ liệu sức khỏe cho bác sĩ Qcare trước khi gửi.', 'warning');
    }
    if (consentEl) consentEl.focus();
    return;
  }

  var evalRes = renderCheckPlusResult(false);
  trackCheckPlusEvent('submit_attempt', '06_submit', evalRes.triage_color);

  var originalBtnHtml = btn ? btn.innerHTML : '';
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Đang gửi hồ sơ đến máy chủ Qcare...</span>';
  }

  var formData = new URLSearchParams();
  formData.append('intake_id', data.intake_id);
  formData.append('name', data.name);
  formData.append('phone', data.phone);
  formData.append('gender', data.gender);
  formData.append('birth_year', data.birth_year);
  formData.append('height', data.height);
  formData.append('weight', data.weight);
  formData.append('waist', data.waist);
  formData.append('target_kg', data.target_kg);
  formData.append('goals', data.health_goal);
  formData.append('conditions', data.conditions_labels.join(', '));
  formData.append('conditions_codes', data.conditions_codes.join(','));
  formData.append('conditions_other', data.conditions_other);
  formData.append('red_flags', data.red_flags_labels.join(', '));
  formData.append('red_flags_codes', data.red_flags_codes.join(','));
  formData.append('medications', data.medications);
  formData.append('allergies', data.allergies);
  formData.append('past_treatment', data.past_treatment);
  formData.append('family_history', data.family_history);
  formData.append('activity_level', data.activity_level);
  formData.append('sleep_duration', data.sleep_duration);
  formData.append('smoking', data.smoking);
  formData.append('alcohol', data.alcohol);
  formData.append('lab_results', data.lab_results);
  formData.append('lab_date', data.lab_date);
  formData.append('note', data.note);
  formData.append('consent_agreed', String(data.consent_agreed));
  formData.append('utm_source', getCheckPlusUtmSource());

  var endpoint = (typeof ci_base_url !== 'undefined' && ci_base_url) ? (ci_base_url + 'ajax_actions/fast_track') : '<?php echo base_url(); ?>ajax_actions/fast_track';

  fetch(endpoint, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: formData.toString()
  })
  .then(function(res) {
    if (!res.ok) throw new Error('HTTP ' + res.status);
    return res.json();
  })
  .then(function(res) {
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = originalBtnHtml;
    }

    if (res.status === 'success') {
      // Xóa nháp nhạy cảm sau khi đã gửi thành công
      try { sessionStorage.removeItem('gx_check_plus_session_draft'); } catch (e) {}

      // Hiển thị hộp xác nhận ngay trong Bước 06 kèm Mã hồ sơ từ Server
      var confirmBox = document.getElementById('cp-submitted-confirmation');
      var confirmIdEl = document.getElementById('cp-confirmed-intake-id');
      var confirmMetaEl = document.getElementById('cp-confirmed-meta');
      var confirmSlaEl = document.getElementById('cp-confirmed-sla');

      if (confirmBox) {
        confirmBox.classList.remove('hidden');
        if (confirmIdEl) confirmIdEl.textContent = 'Mã hồ sơ: ' + (res.intake_id || data.intake_id);
        if (confirmMetaEl) confirmMetaEl.innerHTML = '<strong>Bệnh nhân:</strong> ' + data.name + ' (' + cleanPhone + ') • <strong>Thời gian tiếp nhận:</strong> ' + (res.submitted_at || 'Vừa xong');
        if (confirmSlaEl) confirmSlaEl.textContent = res.expected_sla || 'Bác sĩ chuyên khoa và Care Advisor Qcare sẽ rà soát hồ sơ và liên hệ sớm nhất.';
        confirmBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }

      if (typeof showModal === 'function') {
        var modalType = (res.triage_color === 'RED') ? 'warning' : 'success';
        var modalTitle = (res.triage_color === 'RED')
          ? 'ĐÃ GHI NHẬN HỒ SƠ – LƯU Ý CẤP CỨU Y TẾ!'
          : 'ĐÃ GỬI HỒ SƠ ĐẾN BÁC SĨ QCARE!';

        showModal({
          title: modalTitle,
          message: res.message,
          type: modalType,
          confirmText: 'Tôi đã hiểu',
          infoHtml: '<div class="space-y-1.5 text-slate-700 text-left text-[12.5px]">' +
            '<div><strong>Mã hồ sơ tiếp nhận:</strong> <span class="font-mono font-bold text-[#0E3B54]">' + (res.intake_id || data.intake_id) + '</span></div>' +
            '<div><strong>Bệnh nhân:</strong> ' + data.name + ' • <strong>SĐT:</strong> ' + cleanPhone + '</div>' +
            '<div><strong>Phân loại sàng lọc:</strong> ' + (res.triage_label || evalRes.triage_label) + '</div>' +
            '<div><strong>Thời gian xác nhận:</strong> ' + (res.submitted_at || '') + '</div>' +
            '<div class="pt-1 text-slate-600">' + (res.expected_sla || '') + '</div>' +
          '</div>'
        });
      }
    } else {
      trackCheckPlusEvent('submit_failure', '06_submit', evalRes.triage_color);
      if (typeof showModal === 'function') {
        showModal({
          title: 'Chưa thể gửi hồ sơ',
          message: res.message || 'Vui lòng kiểm tra lại các trường thông tin bắt buộc.',
          type: 'warning',
          confirmText: 'Kiểm tra lại'
        });
      }
      if (res.field) {
        var errInput = document.getElementById(res.field);
        if (errInput) errInput.focus();
      }
    }
  })
  .catch(function() {
    trackCheckPlusEvent('submit_failure', '06_submit', evalRes.triage_color);
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa-solid fa-rotate-right"></i> <span>Thử gửi lại đến bác sĩ</span>';
    }
    if (typeof showToast === 'function') {
      showToast('Kết nối mạng gián đoạn. Dữ liệu của bạn vẫn được giữ nguyên, vui lòng bấm "Thử gửi lại đến bác sĩ"!', 'error', 5000);
    }
  });
}

/**
 * Tự động mở CHECK Plus nếu URL có ?open=check-plus, ?fast_track=1 hoặc #check-plus / #fast-track (Redirect link cũ - Mục 1 PDF)
 */
document.addEventListener('DOMContentLoaded', function() {
  try {
    var params = new URLSearchParams(window.location.search);
    var hash = window.location.hash.toLowerCase();
    if (params.get('open') === 'check-plus' || params.get('open') === 'check_plus' || params.get('fast_track') === '1' || hash === '#check-plus' || hash === '#fast-track') {
      setTimeout(function() {
        openCheckPlusModal({ source: 'url_redirect', prefillFromCheck5: true });
      }, 250);
    }
  } catch (e) {}
});

/**
 * BỘ UNIT TESTS LÂM SÀNG KIỂM TRA QUY TẮC PHÂN LOẠI 4 MÀU & GỢI Ý GÓI (Checklist P0/P1 - Mục 7 PDF)
 * Gọi window.runCheckPlusUnitTests() trong Console để kiểm tra tự động
 */
window.runCheckPlusUnitTests = function() {
  var tests = [
    {
      name: 'TC01 [RED > ALL]: Đau ngực cấp + BMI bình thường + Không bệnh nền -> Phải trả về RED & 0 gói gợi ý',
      input: { height: 165, weight: 58, gender: 'Nữ', conditions_codes: ['none'], red_flags_codes: ['chest_pain'] },
      expectColor: 'RED',
      expectMaxPkgs: 0
    },
    {
      name: 'TC02 [INCOMPLETE != GREEN]: Thiếu cân nặng hoặc chưa chọn bệnh sử -> Phải trả về INCOMPLETE, tuyệt đối không trả GREEN',
      input: { height: 165, weight: '', gender: 'Nữ', conditions_codes: [], red_flags_codes: ['none'] },
      expectColor: 'INCOMPLETE',
      expectMaxPkgs: 0
    },
    {
      name: 'TC03 [ORANGE > YELLOW]: Đang mang thai/cho con bú + BMI 28 -> Phải ưu tiên trả về ORANGE & gợi ý MEDICAL',
      input: { height: 160, weight: 72, gender: 'Nữ', conditions_codes: ['pregnancy_lactation', 'prediabetes_dm'], red_flags_codes: ['none'] },
      expectColor: 'ORANGE',
      expectPkgCode: 'medical'
    },
    {
      name: 'TC04 [YELLOW - Ảnh mẫu khách]: Cao 150cm, nặng 80kg (BMI 35.6), Không bệnh nền, Không cảnh báo -> Trả về YELLOW & gợi ý GỌN 10 + MEDICAL',
      input: { height: 150, weight: 80, waist: 88, target_kg: 5, gender: 'Nữ', health_goal: 'Duy trì cân nặng / Giữ kết quả', conditions_codes: ['none'], red_flags_codes: ['none'] },
      expectColor: 'YELLOW',
      expectMaxPkgs: 2
    },
    {
      name: 'TC05 [YELLOW - Số thập phân & Tiền tiểu đường]: Cao 162.5cm, nặng 64.5kg, Tiền tiểu đường -> Trả về YELLOW & ưu tiên gói REMIT',
      input: { height: '162.5', weight: '64.5', gender: 'Nữ', health_goal: 'Cải thiện đường huyết, mỡ máu, sức khỏe chuyển hóa', conditions_codes: ['prediabetes_dm'], red_flags_codes: ['none'] },
      expectColor: 'YELLOW',
      expectPkgCode: 'remit'
    },
    {
      name: 'TC06 [GREEN]: Cao 165cm, nặng 56kg (BMI 20.6), Không bệnh nền, Không cảnh báo -> Trả về GREEN & tối đa 2 gói',
      input: { height: 165, weight: 56, waist: 70, gender: 'Nữ', health_goal: 'Giảm cân / Giảm mỡ', conditions_codes: ['none'], red_flags_codes: ['none'] },
      expectColor: 'GREEN',
      expectMaxPkgs: 2
    }
  ];

  var passed = 0;
  var results = tests.map(function(tc) {
    var out = window.evaluateCheckPlusRules(tc.input);
    var ok = (out.triage_color === tc.expectColor) &&
             (tc.expectMaxPkgs === undefined || out.recommended_packages.length <= tc.expectMaxPkgs) &&
             (!tc.expectPkgCode || out.recommended_packages.some(function(p) { return p.code === tc.expectPkgCode; }));
    if (ok) passed++;
    return { test: tc.name, passed: ok, actualColor: out.triage_color, actualBmi: out.bmi, packages: out.recommended_packages.map(function(p){return p.code;}) };
  });

  console.table(results);
  return { total: tests.length, passed: passed, allPassed: passed === tests.length, details: results };
};
</script>
