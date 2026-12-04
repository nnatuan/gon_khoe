
// Gọn Khoẻ by Qcare - Vanilla JS

// --- Scroll Progress & Parallax & Timeline ---
const progressBar = document.getElementById('scroll-progress');
const heroImg = document.getElementById('hero-image');
const timeline = document.getElementById('timeline-section');
const timelineProgress = document.getElementById('timeline-progress');

window.addEventListener('scroll', () => {
  const docH = document.documentElement.scrollHeight - window.innerHeight;
  const p = docH > 0 ? (window.scrollY / docH) * 100 : 0;
  if(progressBar) progressBar.style.width = p + '%';
  if(heroImg) heroImg.style.transform = `translateY(${window.scrollY * 0.12}px)`;
  if(timeline && timelineProgress){
    const rect = timeline.getBoundingClientRect();
    const vh = window.innerHeight;
    const start = vh * 0.85;
    const end = vh * 0.15;
    const total = rect.height + start - end;
    const current = start - rect.top;
    const tp = Math.max(0, Math.min(1, current / total));
    timelineProgress.style.height = (tp * 100) + '%';
  }
}, {passive:true});

// --- Reveal on Scroll ---
const observer = new IntersectionObserver((entries)=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      e.target.classList.add('in-view');
      if(e.target.classList.contains('stagger-group')){
        e.target.querySelectorAll('.stagger-item').forEach((child,i)=>{
          child.style.transitionDelay = (i*100)+'ms';
          child.classList.add('in-view');
        });
      }
      observer.unobserve(e.target);
    }
  });
},{threshold:0.15, rootMargin:"0px 0px -30px 0px"});
document.querySelectorAll('.reveal, .scale-reveal, .stagger-group').forEach(el=>observer.observe(el));

// --- Count Up ---
function countUp(el){
  const target = parseFloat(el.dataset.target);
  const isFloat = el.dataset.decimals;
  let start = null;
  const duration = 1600;
  const animate = (t)=>{
    if(!start) start = t;
    const progress = Math.min(1, (t-start)/duration);
    const eased = 1 - Math.pow(1-progress,3);
    const val = eased * target;
    el.textContent = isFloat ? val.toFixed(1) + (el.dataset.suffix||'') : Math.round(val).toLocaleString('vi-VN') + (el.dataset.suffix||'');
    if(progress<1) requestAnimationFrame(animate);
    else el.textContent = target.toLocaleString('vi-VN') + (el.dataset.suffix||'');
  };
  requestAnimationFrame(animate);
}
const countObserver = new IntersectionObserver((entries)=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      countUp(e.target);
      countObserver.unobserve(e.target);
    }
  });
},{threshold:0.6});
document.querySelectorAll('[data-target]').forEach(el=>countObserver.observe(el));

// --- Unified Patient Intake ID (CHECK 5’ -> CHECK Plus) ---
window.getOrCreatePatientIntakeId = function() {
  try {
    let id = sessionStorage.getItem('gx_patient_intake_id');
    if (!id) {
      const now = new Date();
      const ymd = now.getFullYear().toString() +
        String(now.getMonth() + 1).padStart(2, '0') +
        String(now.getDate()).padStart(2, '0');
      const rand = Math.random().toString(36).substring(2, 6).toUpperCase() +
        Math.floor(1000 + Math.random() * 9000);
      id = 'GK-' + ymd + '-' + rand;
      sessionStorage.setItem('gx_patient_intake_id', id);
    }
    return id;
  } catch (e) {
    return 'GK-' + Date.now();
  }
};

// --- CHECK 5’ (Health Calculator) ---
const heightInput = document.getElementById('height');
const weightInput = document.getElementById('weight');
const ageInput = document.getElementById('age');
const genderInputs = document.querySelectorAll('input[name="gender"]');
const bmiVal = document.getElementById('bmi-val');
const bmiStatus = document.getElementById('bmi-status');
const bmrVal = document.getElementById('bmr-val');
const tdeeVal = document.getElementById('tdee-val');
const bmiBar = document.getElementById('bmi-bar');
const goalSelects = document.querySelectorAll('.goal-chip');
let selectedGoalKg = 5;
let check5Interacted = false;

goalSelects.forEach(chip => {
  chip.addEventListener('click', () => {
    goalSelects.forEach(c => c.classList.remove('bg-[#A2CF27]', 'text-[#0E3B54]', 'border-[#A2CF27]'));
    chip.classList.add('bg-[#A2CF27]', 'text-[#0E3B54]', 'border-[#A2CF27]');
    selectedGoalKg = parseFloat(chip.dataset.goal) || 0;
    check5Interacted = true;
    calc();
  });
});

function calc(){
  if(!heightInput || !weightInput) return;
  const h = parseFloat(heightInput.value)||165;
  const w = parseFloat(weightInput.value)||68;
  const age = parseFloat(ageInput?.value)||32;
  const gender = document.querySelector('input[name="gender"]:checked')?.value || 'female';
  
  const hDisp = document.getElementById('height-display');
  const wDisp = document.getElementById('weight-display');
  const aDisp = document.getElementById('age-display');
  if(hDisp) hDisp.textContent = h;
  if(wDisp) wDisp.textContent = w;
  if(aDisp) aDisp.textContent = age;
  
  const bmi = w / ((h/100)*(h/100));
  const bmr = gender==='male' ? 10*w + 6.25*h -5*age +5 : 10*w + 6.25*h -5*age -161;
  const tdee = bmr * 1.375;
  
  if(bmiVal) bmiVal.textContent = bmi.toFixed(1);
  if(bmrVal) bmrVal.textContent = Math.round(bmr).toLocaleString('vi-VN');
  if(tdeeVal) tdeeVal.textContent = Math.round(tdee).toLocaleString('vi-VN');
  
  let status='', color='';
  if(bmi<18.5){status='Thiếu cân'; color='#F59E0B'}
  else if(bmi<23){status='Bình thường'; color='#75A015'}
  else if(bmi<25){status='Tiền thừa cân'; color='#F59E0B'}
  else {status='Thừa cân'; color='#EF4444'}
  
  if(bmiStatus){ bmiStatus.textContent=status; bmiStatus.style.color=color; }
  if(bmiBar){ 
    const pct = Math.min(100, Math.max(5, (bmi/35)*100));
    bmiBar.style.width = pct+'%';
    bmiBar.style.background = color;
  }

  // Update check recommendation
  const recEl = document.getElementById('check-rec-text');
  const feeDisp = (typeof window.dbCheckFeeDisp !== 'undefined' && window.dbCheckFeeDisp) ? window.dbCheckFeeDisp : '500.000đ';
  if(recEl){
    let suggestedPackage = selectedGoalKg === 0 ? 'GỌN 3 / GỌN 5' : (selectedGoalKg <= 3 ? 'GỌN 3 (8 tuần)' : selectedGoalKg <= 5 ? 'GỌN 5 (12 tuần)' : 'GỌN 10 (24 tuần)');
    let goalText = selectedGoalKg > 0 ? `mục tiêu giảm <strong>${selectedGoalKg}kg</strong>` : `nhu cầu <strong>tư vấn mục tiêu phù hợp</strong>`;
    recEl.innerHTML = `Với BMI <strong>${bmi.toFixed(1)} (${status})</strong> và ${goalText}, bạn có thể tham khảo lộ trình <strong>${suggestedPackage}</strong>. Khám CHECK bác sĩ ${feeDisp} sẽ được <strong>khấu trừ 100%</strong> vào phí gói khi đăng ký trong 14 ngày.`;
  }

  // Lưu trạng thái CHECK 5’ trong phiên để prefill sang CHECK Plus khi được đồng ý
  try {
    const currentYear = new Date().getFullYear();
    const state = {
      intake_id: window.getOrCreatePatientIntakeId(),
      height: h,
      weight: w,
      age: age,
      birth_year: Math.max(1930, Math.min(currentYear - 12, currentYear - age)),
      gender: gender === 'male' ? 'Nam' : 'Nữ',
      target_kg: selectedGoalKg > 0 ? selectedGoalKg : '',
      bmi: parseFloat(bmi.toFixed(1)),
      interacted: check5Interacted
    };
    sessionStorage.setItem('gx_check5_state', JSON.stringify(state));
  } catch (e) {}
}
window.getCheck5State = function() {
  try {
    const raw = sessionStorage.getItem('gx_check5_state');
    if (raw) return JSON.parse(raw);
  } catch (e) {}
  const h = parseFloat(heightInput?.value) || 165;
  const w = parseFloat(weightInput?.value) || 68;
  const age = parseFloat(ageInput?.value) || 32;
  const gender = document.querySelector('input[name="gender"]:checked')?.value || 'female';
  const currentYear = new Date().getFullYear();
  return {
    intake_id: window.getOrCreatePatientIntakeId(),
    height: h,
    weight: w,
    age: age,
    birth_year: currentYear - age,
    gender: gender === 'male' ? 'Nam' : 'Nữ',
    target_kg: selectedGoalKg > 0 ? selectedGoalKg : 5,
    bmi: parseFloat((w / ((h / 100) * (h / 100))).toFixed(1))
  };
};
[heightInput, weightInput, ageInput].forEach(i=> i && i.addEventListener('input', () => { check5Interacted = true; calc(); }));
genderInputs.forEach(i=> i.addEventListener('change', () => { check5Interacted = true; calc(); }));
calc();

// --- Refund Simulator Calculator (Minh họa cam kết hoàn phí) ---
const refundPkgSelect = document.getElementById('refund-pkg-select');
const refundKgSlider = document.getElementById('refund-kg-slider');
const refundActualKgDisp = document.getElementById('refund-actual-kg-disp');
const refundMaxKgDisp = document.getElementById('refund-max-kg-disp');
const refundAmountDisp = document.getElementById('refund-amount-disp');
const refundKeptDisp = document.getElementById('refund-kept-disp');
const refundStatusNote = document.getElementById('refund-status-note');

const packagesConfig = {
  'gon3': { name: 'GỌN 3', k: 3, p: 12300000, duration: '8 tuần' },
  'gon5': { name: 'GỌN 5 (Chuẩn)', k: 5, p: 19500000, duration: '12 tuần' },
  'gon5_pilot': { name: 'GỌN 5 (Thử nghiệm Pilot)', k: 5, p: 17500000, duration: '12 tuần' },
  'gon10': { name: 'GỌN 10', k: 10, p: 34900000, duration: '24 tuần' }
};

function updateRefundSim(){
  if(!refundPkgSelect || !refundKgSlider) return;
  const pkgKey = refundPkgSelect.value;
  const pkg = packagesConfig[pkgKey] || packagesConfig['gon5'];
  
  refundKgSlider.max = pkg.k;
  refundKgSlider.step = 0.1;
  if(parseFloat(refundKgSlider.value) > pkg.k){
    refundKgSlider.value = (pkg.k * 0.7).toFixed(1);
  }
  
  const a = Math.min(pkg.k, Math.max(0, parseFloat(refundKgSlider.value) || 0));
  const missingKg = Math.max(0, pkg.k - a);
  // Formula: H = P * (K - A) / K
  const h = Math.round((pkg.p * (pkg.k - a)) / pkg.k);
  const kept = pkg.p - h;
  
  if(refundActualKgDisp) refundActualKgDisp.textContent = a.toFixed(1);
  if(refundMaxKgDisp) refundMaxKgDisp.textContent = pkg.k;
  if(refundAmountDisp) refundAmountDisp.textContent = h.toLocaleString('vi-VN') + '\u00A0đ';
  if(refundKeptDisp) refundKeptDisp.textContent = kept.toLocaleString('vi-VN') + '\u00A0đ';
  
  if(refundStatusNote){
    if(a >= pkg.k){
      refundStatusNote.innerHTML = `<span class="text-emerald-600 font-bold"><i class="fa-solid fa-circle-check mr-1"></i> Chúc mừng bạn đã đạt mục tiêu thỏa thuận (${pkg.k}kg / ${pkg.duration})!</span> Gọn Khoẻ by Qcare tặng thêm quyền lợi chuyển tiếp sang gói KEEP duy trì vóc dáng.`;
    } else {
      refundStatusNote.innerHTML = `Bạn đã giảm <strong>${a.toFixed(1)} kg / ${pkg.k} kg</strong> (còn thiếu ${missingKg.toFixed(1)} kg). Bạn được <strong>hoàn tiền ${h.toLocaleString('vi-VN')}&nbsp;đ</strong> vào tài khoản trong 7 ngày làm việc hoặc tự nguyện nhận thêm <strong>2-4 tuần đồng hành miễn phí</strong> cùng bác sĩ.`;
    }
  }
}

if(refundPkgSelect) refundPkgSelect.addEventListener('change', updateRefundSim);
if(refundKgSlider) refundKgSlider.addEventListener('input', updateRefundSim);
updateRefundSim();

// --- Testimonial Slider ---
let activeTesti = 0;
const testimonialCards = document.querySelectorAll('.testi-card');
const testiDots = document.querySelectorAll('.testi-dot');
function showTesti(idx){
  activeTesti = idx;
  testimonialCards.forEach((c,i)=> c.style.display = i===idx ? 'block' : 'none');
  testiDots.forEach((d,i)=> d.style.background = i===idx ? '#A2CF27' : '#E8DDD0');
}
testiDots.forEach((dot,i)=> dot.addEventListener('click', ()=>showTesti(i)));
if(testimonialCards.length>0) showTesti(0);
setInterval(()=>{ if(testimonialCards.length>0) showTesti((activeTesti+1)%testimonialCards.length); }, 6000);

// --- Floating Contact & Droplet Effect & Scroll To Top ---
const floatingContactWrap = document.getElementById('gx-floating-contact');
const btnScrollTop = document.getElementById('gx-btn-scroll-top');

window.toggleContactDroplet = function(e) {
  if (e && e.stopPropagation) e.stopPropagation();
  if (!floatingContactWrap) return;
  floatingContactWrap.classList.toggle('open');
};

window.closeContactDroplet = function() {
  if (floatingContactWrap && floatingContactWrap.classList.contains('open')) {
    floatingContactWrap.classList.remove('open');
  }
};

window.gxScrollToTop = function() {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
};

// Đóng menu giọt nước khi click ra ngoài hoặc bấm Escape
document.addEventListener('click', function(e) {
  if (floatingContactWrap && !floatingContactWrap.contains(e.target)) {
    closeContactDroplet();
  }
});
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeContactDroplet();
  }
});

// Hiển thị nút scroll to top khi cuộn xuống quá 280px
window.addEventListener('scroll', function() {
  if (!btnScrollTop) return;
  if (window.scrollY > 280) {
    btnScrollTop.classList.add('visible');
  } else {
    btnScrollTop.classList.remove('visible');
  }
}, { passive: true });

function addMsg(text, from='bot', isBooking=false){
  if(!chatBody) return;
  const wrap = document.createElement('div');
  wrap.className = `flex ${from==='user' ? 'justify-end' : 'justify-start'} mb-3`;
  if(isBooking){
    const feeDisp = (typeof window.dbCheckFeeDisp !== 'undefined' && window.dbCheckFeeDisp) ? window.dbCheckFeeDisp : '500.000đ';
    wrap.innerHTML = `
      <div class="w-full max-w-[92%] rounded-[18px] bg-white border border-[#E8DDD0] p-4 soft-shadow">
        <div class="text-[13px] font-bold mb-2 text-[#0E3B54]">${text}</div>
        <div class="text-[11px] text-slate-500 mb-3">Phí khám CHECK ${feeDisp} sẽ được khấu trừ 100% vào giá gói khi ký hợp đồng trong 14 ngày.</div>
        <div class="grid gap-2.5">
          <input id="bk-name" placeholder="Họ và tên của bạn" class="h-[40px] rounded-full bg-[#FFFBF5] border border-[#F5EFE6] px-4 text-[13px] outline-none focus:border-[#A2CF27]"/>
          <input id="bk-phone" placeholder="Số điện thoại (09xx xxx xxx)" class="h-[40px] rounded-full bg-[#FFFBF5] border border-[#F5EFE6] px-4 text-[13px] outline-none focus:border-[#A2CF27]"/>
          <select id="bk-goal" class="h-[40px] rounded-full bg-[#FFFBF5] border border-[#F5EFE6] px-4 text-[13px] outline-none text-slate-700 focus:border-[#A2CF27]">
            <option value="gon5">Gói GỌN 5 (Giảm 5kg / 12 tuần) - Phổ biến nhất</option>
            <option value="gon3">Gói GỌN 3 (Giảm 3kg / 8 tuần)</option>
            <option value="gon10">Gói GỌN 10 (Giảm 10kg / 24 tuần)</option>
            <option value="medical">Gói MEDICAL (Bệnh nền & Tư vấn riêng)</option>
          </select>
          <button onclick="submitBooking()" class="h-[42px] rounded-full bg-[#A2CF27] text-[#0E3B54] text-[13px] font-bold flex items-center justify-center gap-1.5 hover:bg-[#8FB922] transition shadow-md">Xác nhận đặt lịch khám <i class="fa-solid fa-arrow-right text-[11px]"></i></button>
        </div>
      </div>`;
  }else{
    wrap.innerHTML = `<div class="max-w-[84%] rounded-[18px] px-4 py-3 text-[13px] leading-[1.5] ${from==='user' ? 'bg-[#1E293B] text-white rounded-br-[6px]' : 'bg-white border border-[#F5EFE6] text-[#1E293B] rounded-bl-[6px] soft-shadow'}">${text.replace(/\n/g,'<br>')}</div>`;
  }
  chatBody.appendChild(wrap);
  chatBody.scrollTop = chatBody.scrollHeight;
}

function showTyping(){
  if(!chatBody) return;
  const el = document.createElement('div');
  el.id='typing';
  el.className='flex justify-start mb-3';
  el.innerHTML='<div class="bg-white border border-[#F5EFE6] rounded-[18px] rounded-bl-[6px] px-4 py-3 soft-shadow flex gap-1"><span class="w-1.5 h-1.5 rounded-full bg-[#1E293B]/40 typing-dot"></span><span class="w-1.5 h-1.5 rounded-full bg-[#1E293B]/40 typing-dot" style="animation-delay:150ms"></span><span class="w-1.5 h-1.5 rounded-full bg-[#1E293B]/40 typing-dot" style="animation-delay:300ms"></span></div>';
  chatBody.appendChild(el);
  chatBody.scrollTop = chatBody.scrollHeight;
}
function hideTyping(){
  const el = document.getElementById('typing');
  if(el) el.remove();
}

// ==========================================
// CUSTOM POPUP MODAL & TOAST NOTIFICATION SYSTEM
// ==========================================

function getModalContainer() {
  let backdrop = document.getElementById('gx-modal-backdrop');
  if (!backdrop) {
    backdrop = document.createElement('div');
    backdrop.id = 'gx-modal-backdrop';
    backdrop.className = 'gx-modal-backdrop';
    backdrop.innerHTML = `
      <div class="gx-modal-card" onclick="event.stopPropagation()">
        <div id="gx-modal-icon" class="gx-modal-icon-wrap success">
          <i class="fa-solid fa-check"></i>
        </div>
        <h3 id="gx-modal-title" class="gx-modal-title">Thông báo</h3>
        <p id="gx-modal-msg" class="gx-modal-message">Nội dung thông báo</p>
        <div id="gx-modal-info" class="gx-modal-info-box" style="display:none"></div>
        <div class="flex gap-2.5">
          <button id="gx-modal-confirm-btn" class="gx-modal-btn primary" onclick="closeModal()">
            <span>Đã hiểu</span>
          </button>
        </div>
      </div>
    `;
    backdrop.addEventListener('click', closeModal);
    document.body.appendChild(backdrop);
  }
  return backdrop;
}

window.showModal = function({ title = 'Thông báo', message = '', type = 'success', infoHtml = '', confirmText = 'Đã hiểu', onConfirm = null }) {
  const backdrop = getModalContainer();
  const iconWrap = document.getElementById('gx-modal-icon');
  const titleEl = document.getElementById('gx-modal-title');
  const msgEl = document.getElementById('gx-modal-msg');
  const infoEl = document.getElementById('gx-modal-info');
  const btnEl = document.getElementById('gx-modal-confirm-btn');

  // Set type icon
  iconWrap.className = `gx-modal-icon-wrap ${type}`;
  if (type === 'success') {
    iconWrap.innerHTML = '<i class="fa-solid fa-check"></i>';
  } else if (type === 'warning') {
    iconWrap.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i>';
  } else if (type === 'error') {
    iconWrap.innerHTML = '<i class="fa-solid fa-xmark"></i>';
  } else {
    iconWrap.innerHTML = '<i class="fa-solid fa-info"></i>';
  }

  titleEl.innerText = title;
  msgEl.innerHTML = message;

  if (infoHtml) {
    infoEl.innerHTML = infoHtml;
    infoEl.style.display = 'block';
  } else {
    infoEl.style.display = 'none';
  }

  btnEl.innerHTML = `<span>${confirmText}</span>`;
  btnEl.onclick = function() {
    closeModal();
    if (typeof onConfirm === 'function') onConfirm();
  };

  requestAnimationFrame(() => {
    backdrop.classList.add('active');
  });
};

window.closeModal = function() {
  const backdrop = document.getElementById('gx-modal-backdrop');
  if (backdrop) {
    backdrop.classList.remove('active');
  }
};

window.showToast = function(message, type = 'success', duration = 3500) {
  let container = document.getElementById('gx-toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'gx-toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = `gx-toast ${type}`;
  
  let icon = '<i class="fa-solid fa-circle-check text-[#75A015] text-[16px]"></i>';
  if (type === 'warning') icon = '<i class="fa-solid fa-triangle-exclamation text-[#F59E0B] text-[16px]"></i>';
  if (type === 'error') icon = '<i class="fa-solid fa-circle-xmark text-[#EF4444] text-[16px]"></i>';

  toast.innerHTML = `${icon} <span class="flex-1">${message}</span>`;
  container.appendChild(toast);

  requestAnimationFrame(() => {
    toast.classList.add('show');
  });

  setTimeout(() => {
    toast.classList.remove('show');
    setTimeout(() => toast.remove(), 350);
  }, duration);
};

// Helper Validation Functions
function validateLeadInput(name, phone) {
  // 1. Validate Họ và tên (ít nhất 5 ký tự)
  if (!name || name.length < 5) {
    return {
      valid: false,
      title: 'Họ và tên chưa hợp lệ',
      message: 'Họ và tên phải có <strong>ít nhất 5 ký tự</strong> (ví dụ: <em>Nguyễn Văn An</em>). Vui lòng nhập đầy đủ họ tên.'
    };
  }

  // Kiểm tra tên không được chỉ toàn ký tự số hoặc ký tự đặc biệt
  if (!/[a-zA-Zà-ỹÀ-Ỹ]/.test(name)) {
    return {
      valid: false,
      title: 'Họ và tên chưa hợp lệ',
      message: 'Họ và tên phải chứa các chữ cái tiếng Việt hoặc tiếng Anh. Vui lòng kiểm tra lại.'
    };
  }

  // 2. Validate Số điện thoại (chỉ chứa số, ít nhất 9 - 11 chữ số)
  if (!phone) {
    return {
      valid: false,
      title: 'Thiếu số điện thoại',
      message: 'Vui lòng nhập <strong>Số điện thoại</strong> để Bác sĩ tiện liên hệ tư vấn.'
    };
  }

  if (/[a-zA-Z]/.test(phone)) {
    return {
      valid: false,
      title: 'Số điện thoại không hợp lệ',
      message: 'Số điện thoại <strong>không được chứa chữ cái</strong>. Vui lòng chỉ nhập các chữ số (ví dụ: <em>035.353.8887</em>).'
    };
  }

  const cleanPhone = phone.replace(/[^0-9]/g, '');
  if (cleanPhone.length < 9 || cleanPhone.length > 12) {
    return {
      valid: false,
      title: 'Số điện thoại không hợp lệ',
      message: `Số điện thoại "<strong>${phone}</strong>" không đúng độ dài (cần <strong>từ 9 đến 11 chữ số</strong>). Vui lòng kiểm tra lại.`
    };
  }

  return {
    valid: true,
    cleanName: name,
    cleanPhone: cleanPhone
  };
}

// Global Submit Form Handler
window.submitBookingForm = function(){
  const name = document.getElementById('form-name')?.value.trim();
  const phone = document.getElementById('form-phone')?.value.trim();
  const pkg = document.getElementById('form-package')?.value;
  const height = document.getElementById('height')?.value || '';
  const weight = document.getElementById('weight')?.value || '';
  const bmi = document.getElementById('bmi-val')?.innerText || '';
  const bmr = document.getElementById('bmr-val')?.innerText || '';
  const tdee = document.getElementById('tdee-val')?.innerText || '';
  
  // Thực hiện kiểm tra tính hợp lệ
  const check = validateLeadInput(name, phone);
  if (!check.valid) {
    showModal({
      title: check.title,
      message: check.message,
      type: 'warning',
      confirmText: 'Tôi hiểu rồi'
    });
    return;
  }

  // Package mapping
  const feeDisp = (typeof window.dbCheckFeeDisp !== 'undefined' && window.dbCheckFeeDisp) ? window.dbCheckFeeDisp : '500.000đ';
  const pkgMap = {
    'gon5': 'Gói GỌN 5 (Giảm 5kg / 12 tuần) • Cam kết hoàn phí',
    'gon3': 'Gói GỌN 3 (Giảm 3kg / 8 tuần) • Cam kết hoàn phí',
    'gon10': 'Gói GỌN 10 (Giảm 10kg / 24 tuần) • Cam kết hoàn phí',
    'medical': 'Gói MEDICAL (Bệnh nền & Tư vấn 1:1)',
    'check': 'Khám CHECK Bác sĩ trực tiếp (' + feeDisp + ')'
  };
  const pkgName = pkgMap[pkg] || 'Khám CHECK Bác sĩ 1:1';

  // Lưu tạm họ tên & SĐT vào session để prefill sang CHECK Plus nếu khách mở tiếp
  try {
    sessionStorage.setItem('gx_lead_name', check.cleanName);
    sessionStorage.setItem('gx_lead_phone', check.cleanPhone);
  } catch (e) {}

  // Gửi AJAX tới Controller CodeIgniter và CHỜ SERVER XÁC NHẬN mới hiển thị thành công
  const endpoint = (typeof ci_base_url !== 'undefined' ? ci_base_url : '') + 'ajax_actions/booking';
  const bodyParams = new URLSearchParams();
  bodyParams.append('name', check.cleanName);
  bodyParams.append('phone', check.cleanPhone);
  bodyParams.append('package', pkg || 'check');
  bodyParams.append('height', height);
  bodyParams.append('weight', weight);
  bodyParams.append('bmi', bmi);
  bodyParams.append('bmr', bmr);
  bodyParams.append('tdee', tdee);
  bodyParams.append('intake_id', window.getOrCreatePatientIntakeId());

  fetch(endpoint, {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: bodyParams.toString()
  })
  .then(r => r.json())
  .then(res => {
    if (res.status === 'error') {
      showModal({
        title: 'Thông tin chưa hợp lệ',
        message: res.message,
        type: 'warning',
        confirmText: 'Kiểm tra lại'
      });
      return;
    }
    const bookingCodeHtml = res.booking_code ? `<div class="flex justify-between"><strong>Mã tiếp nhận:</strong> <span class="font-mono font-bold text-[#0E3B54]">${res.booking_code}</span></div>` : '';
    const infoHtml = `
      <div class="space-y-1.5 text-slate-700">
        ${bookingCodeHtml}
        <div class="flex justify-between"><strong>Khách hàng:</strong> <span>${check.cleanName}</span></div>
        <div class="flex justify-between"><strong>Số điện thoại:</strong> <span>${check.cleanPhone}</span></div>
        <div class="flex justify-between"><strong>Dịch vụ:</strong> <span class="text-[#0E3B54] font-bold text-right ml-2">${pkgName}</span></div>
        ${bmi ? `<div class="flex justify-between"><strong>Chỉ số định hướng:</strong> <span>BMI ${bmi} • ${weight}kg</span></div>` : ''}
      </div>
    `;
    showModal({
      title: 'ĐẶT LỊCH THÀNH CÔNG!',
      message: res.message || `Cảm ơn bạn <strong>${check.cleanName}</strong>! Gọn Khoẻ by Qcare đã tiếp nhận yêu cầu đặt lịch hẹn. Bác sĩ nội tiết & Care Advisor sẽ gọi điện xác nhận trong <strong>15 phút</strong> tới.`,
      type: 'success',
      infoHtml: infoHtml,
      confirmText: 'Hoàn tất'
    });
    if(document.getElementById('form-name')) document.getElementById('form-name').value = '';
    if(document.getElementById('form-phone')) document.getElementById('form-phone').value = '';
  })
  .catch(() => {
    showToast('Không thể kết nối máy chủ. Vui lòng kiểm tra mạng và thử lại!', 'error');
  });
};

window.submitBooking = function(){
  const name = document.getElementById('bk-name')?.value.trim();
  const phone = document.getElementById('bk-phone')?.value.trim();
  const goal = document.getElementById('bk-goal')?.value;
  
  const check = validateLeadInput(name, phone);
  if (!check.valid) {
    showToast(check.message.replace(/<[^>]*>/g, ''), 'warning');
    return;
  }

  // Gửi AJAX lưu lead từ chat widget
  try {
    const xhr = new XMLHttpRequest();
    const endpoint = (typeof ci_base_url !== 'undefined' ? ci_base_url : '') + 'ajax_actions/booking';
    xhr.open("POST", endpoint, true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.send("name=" + encodeURIComponent(check.cleanName) + "&phone=" + encodeURIComponent(check.cleanPhone) + "&package=" + encodeURIComponent(goal || 'chat_widget'));
  } catch(e) {}

  showToast('Đặt lịch CHECK Bác sĩ thành công!', 'success');
  addMsg(`Tuyệt vời! Cảm ơn bạn <strong>${check.cleanName}</strong>. Gọn Khoẻ đã ghi nhận thông tin đặt lịch CHECK Bác sĩ với SĐT <strong>${check.cleanPhone}</strong>. Bác sĩ và Care Advisor sẽ liên hệ xác nhận khung giờ khám trong 15 phút tới nhé! <i class="fa-solid fa-heart text-rose-500 ml-1"></i>`, 'bot');
};

function handleUserMessage(raw){
  const text = raw.trim();
  if(!text) return;
  addMsg(text, 'user');
  if(chatInput) chatInput.value='';
  showTyping();
  setTimeout(()=>{
    hideTyping();
    const lower = text.toLowerCase();
    const kgMatch = text.match(/(\d+\.?\d*)\s*kg/i);
    const cmMatch = text.match(/(\d+)\s*cm/i);
    
    const feeDisp = (typeof window.dbCheckFeeDisp !== 'undefined' && window.dbCheckFeeDisp) ? window.dbCheckFeeDisp : '500.000đ';
    if(kgMatch && cmMatch){
      const w = parseFloat(kgMatch[1]);
      const h = parseFloat(cmMatch[1]);
      const bmi = w / ((h/100)*(h/100));
      let status = bmi<23 ? 'bình thường' : bmi<25 ? 'tiền thừa cân' : 'thừa cân';
      addMsg(`Bạn cao ${h}cm nặng ${w}kg → BMI = ${bmi.toFixed(1)} (${status}).\nVới chỉ số này, bạn phù hợp tham gia lộ trình GỌN 5 hoặc GỌN 10 có cam kết hoàn phí theo số kg chưa đạt. Bạn có muốn đặt lịch CHECK Bác sĩ (${feeDisp} - được hoàn 100% vào gói) không?`, 'bot');
      setTimeout(()=>addMsg('Để lại thông tin để Bác sĩ chuẩn bị kế hoạch cho bạn nhé:', 'bot', true), 800);
    }else if(lower.includes('hoàn phí') || lower.includes('cam kết') || lower.includes('tiền')){
      addMsg('Chính sách cam kết của Gọn Khoẻ rất minh bạch:\n• Nếu kết thúc gói chưa đạt số kg đã ký trong thỏa thuận, bạn được hoàn lại phí chương trình tương ứng theo công thức: H = P × (K - A) / K.\n• Hoặc bạn có thể chọn tiếp tục đồng hành miễn phí thêm 2-6 tuần cùng bác sĩ.\nBạn muốn tính thử mức hoàn phí cho gói nào không?', 'bot');
    }else if(lower.includes('gói') || lower.includes('giá') || lower.includes('chi phí')){
      addMsg('Các gói giảm cân có cam kết tại Gọn Khoẻ:\n• GỌN 3: 3kg / 8 tuần (9,9 tr - đóng 2 đợt)\n• GỌN 5: 5kg / 12 tuần (14,9 tr, ưu đãi 12,9 tr - đóng 3 đợt)\n• GỌN 10: 10kg / 24 tuần (24,9 tr - đóng 3 đợt)\n• MEDICAL: 12 tuần (18,9 tr cho người có bệnh lý nền)\nTất cả gói đều có Bác sĩ nội tiết trực tiếp theo dõi 1:1 và cam kết hoàn phí.', 'bot');
    }else if(lower.includes('bác sĩ') || lower.includes('check') || lower.includes('đặt lịch')){
      addMsg(`Buổi CHECK Bác sĩ (${feeDisp}) kéo dài 30 phút gồm:\n1. Đo InBody, huyết áp, vòng eo, mỡ nội tạng\n2. Bác sĩ đánh giá chuyển hóa và lập Kế hoạch 1 trang\n3. Phí ${feeDisp} được trừ thẳng vào gói khi bạn đăng ký trong 14 ngày.`, 'bot', true);
    }else{
      addMsg('Chào bạn! Gọn Khoẻ là chương trình giảm cân và sức khỏe chuyển hóa chuẩn y khoa có cam kết hoàn phí theo số kg.\nBạn có thể gửi chiều cao + cân nặng (VD: 65kg 160cm) để mình tính nhanh chỉ số và gợi ý gói phù hợp nhé!', 'bot');
    }
  }, 800);
}

function sendChat(){
  if(typeof chatInput !== 'undefined' && chatInput) handleUserMessage(chatInput.value);
}
if(typeof chatSend !== 'undefined' && chatSend) chatSend.addEventListener('click', sendChat);
if(typeof chatInput !== 'undefined' && chatInput) chatInput.addEventListener('keydown', (e)=>{ if(e.key==='Enter') sendChat(); });

// Quick replies
document.querySelectorAll('.quick-reply').forEach(btn=>{
  btn.addEventListener('click', ()=> handleUserMessage(btn.textContent));
});

// Smooth scroll with navbar offset
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', (e) => {
    const href = a.getAttribute('href');
    if (!href || href === '#') return;
    const id = href.slice(1);
    const target = document.getElementById(id);
    if (target) {
      e.preventDefault();
      const navEl = document.querySelector('nav');
      const navH = navEl ? navEl.offsetHeight : 70;
      const targetTop = target.getBoundingClientRect().top + window.pageYOffset - navH + 10;
      window.scrollTo({ top: targetTop, behavior: 'smooth' });
    }
  });
});

// Active nav link indicator on scroll
window.addEventListener('scroll', () => {
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.gx-nav-link[href^="#"], .mobile-nav-link[href^="#"]');
  const scrollPos = window.scrollY + 120;

  sections.forEach(sec => {
    const top = sec.offsetTop;
    const height = sec.offsetHeight;
    const id = sec.getAttribute('id');
    if (scrollPos >= top && scrollPos < top + height) {
      navLinks.forEach(link => {
        if (link.getAttribute('href') === '#' + id) {
          link.classList.add('active');
        } else {
          link.classList.remove('active');
        }
      });
    }
  });
});

// Fallback toàn cục: mọi thẻ <img> bị lỗi tải hoặc không tồn tại sẽ tự động thay bằng icon Font Awesome picture
window.gxHandleImgError = function(img) {
  if (!img || img.dataset.gxFallbackApplied === '1') return;
  img.dataset.gxFallbackApplied = '1';
  var altText = img.getAttribute('alt') || 'Chưa có hình ảnh';
  var ph = document.createElement('div');
  ph.className = 'gx-img-placeholder w-full h-full min-h-[120px] flex flex-col items-center justify-center gap-2 bg-[#EDF5EF] text-[#0F5132]/35 select-none p-4';
  ph.setAttribute('aria-label', altText);
  ph.innerHTML = '<i class="fa-regular fa-image text-[40px] sm:text-[48px]"></i><span class="text-[11px] font-semibold text-slate-400">Chưa có hình ảnh</span>';
  img.style.display = 'none';
  if (img.parentNode) {
    img.parentNode.insertBefore(ph, img.nextSibling);
  }
};

document.addEventListener('error', function(e) {
  if (e.target && e.target.tagName === 'IMG') {
    window.gxHandleImgError(e.target);
  }
}, true);


