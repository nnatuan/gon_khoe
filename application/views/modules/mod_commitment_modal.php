<!-- MODAL ĐIỀU KHOẢN & CHÍNH SÁCH CAM KẾT HOÀN PHÍ -->
<div id="commitment-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-5 hidden">
  <div class="bg-white rounded-2xl sm:rounded-3xl max-w-[680px] w-full max-h-[90vh] flex flex-col shadow-2xl overflow-hidden border border-[#F5EFE6]">
    <div class="p-4 sm:p-6 bg-[#0E3B54] text-white flex items-center justify-between">
      <div class="flex items-center gap-2.5">
        <span class="w-9 h-9 rounded-full bg-[#A2CF27] text-[#0E3B54] grid place-items-center text-[15px]"><i class="fa-solid fa-file-shield"></i></span>
        <div>
          <h3 class="font-extrabold text-[16px] sm:text-[18px]">Chính sách &amp; Điều khoản Cam kết Hoàn phí</h3>
          <p class="text-[11px] text-slate-300">Phiên bản 1.0 • Có hiệu lực từ ngày 27/10/2026</p>
        </div>
      </div>
      <button type="button" onclick="closeCommitmentModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white grid place-items-center transition"><i class="fa-solid fa-xmark text-[14px]"></i></button>
    </div>

    <div class="p-5 sm:p-6 overflow-y-auto space-y-4 text-[13px] text-slate-700 leading-relaxed">
      <div class="bg-blue-50 p-3.5 rounded-xl border border-blue-200 text-blue-900">
        <strong>Nguyên tắc cốt lõi:</strong> Cam kết là bằng chứng về trách nhiệm dịch vụ y khoa và sự tôn trọng của Qcare đối với khách hàng. Cam kết được ghi nhận bằng văn bản thỏa thuận có chữ ký của Bác sĩ phụ trách chuyên môn (chỉ áp dụng cho các gói có điều khoản cam kết GỌN 3, GỌN 5, GỌN 10).
      </div>

      <div>
        <h4 class="font-bold text-slate-900 text-[14px] flex items-center gap-1.5"><i class="fa-solid fa-calculator text-[#75A015]"></i> 1. Công thức và cơ sở tính hoàn phí (P)</h4>
        <p class="mt-1">Số tiền hoàn trả (H) được tính theo công thức: <strong>H = P × (K - A) / K</strong></p>
        <ul class="list-disc pl-5 mt-1.5 space-y-1 text-slate-600 text-[12.5px]">
          <li><strong>P (Cơ sở tính phí):</strong> Toàn bộ số tiền thực tế khách hàng thanh toán cho gói dịch vụ sau khi trừ ưu đãi hợp lệ được duyệt. Trường hợp thanh toán theo nhiều đợt, nếu hoàn tất các đợt thì P là toàn bộ giá gói đã ký.</li>
          <li><strong>K (Mục tiêu thỏa thuận):</strong> Số kg cam kết được Bác sĩ chuyên khoa xác nhận trong thỏa thuận ban đầu dựa trên hồ sơ thể trạng.</li>
          <li><strong>A (Kết quả thực tế):</strong> Số kg giảm thực tế được đo kiểm trên cân chuẩn tại cơ sở (A = Cân nặng ban đầu W0 - Cân nặng kết thúc W1).</li>
        </ul>
      </div>

      <div>
        <h4 class="font-bold text-slate-900 text-[14px] flex items-center gap-1.5"><i class="fa-solid fa-arrows-split-up-and-left text-[#75A015]"></i> 2. Cơ chế chặn biên &amp; Giới hạn hoàn phí</h4>
        <ul class="list-disc pl-5 mt-1 space-y-1 text-slate-600 text-[12.5px]">
          <li><strong>Đạt hoặc vượt mục tiêu (A ≥ K):</strong> H = 0 đ (Khách hàng đạt toàn bộ mục tiêu thỏa thuận).</li>
          <li><strong>Đạt một phần (0 &lt; A &lt; K):</strong> Khách hàng được hoàn trả đúng số tiền tương ứng với phần kg chưa đạt.</li>
          <li><strong>Không giảm hoặc tăng cân (A ≤ 0):</strong> Khách hàng được hoàn tối đa toàn bộ giá gói dịch vụ (H = P). Số tiền hoàn không âm và không vượt quá P.</li>
        </ul>
      </div>

      <div>
        <h4 class="font-bold text-slate-900 text-[14px] flex items-center gap-1.5"><i class="fa-solid fa-clock-rotate-left text-[#75A015]"></i> 3. Thời hạn giải quyết &amp; Quyền gia hạn miễn phí</h4>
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
        <h4 class="font-bold text-slate-900 text-[14px] flex items-center gap-1.5"><i class="fa-solid fa-user-doctor text-[#75A015]"></i> 4. Quy định về thuốc &amp; Lý do chuyên môn y tế</h4>
        <p class="mt-1 text-slate-600 text-[12.5px]">
          Việc từ chối thuốc, không dung nạp thuốc hoặc Bác sĩ quyết định ngưng thuốc vì an toàn sức khỏe <strong>không làm mất quyền lợi cam kết hoàn phí</strong>. Khách hàng vẫn được chuyển sang phác đồ Dinh dưỡng - Vận động chuyên sâu và bảo toàn trọn vẹn quyền lợi tài chính.
        </p>
      </div>
    </div>

    <div class="p-4 bg-slate-50 border-t border-slate-200 flex justify-end">
      <button type="button" onclick="closeCommitmentModal()" class="px-5 py-2.5 rounded-full bg-[#0E3B54] text-white text-[13px] font-bold hover:bg-[#144f6f] transition cursor-pointer">Đã hiểu &amp; Đóng</button>
    </div>
  </div>
</div>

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
document.addEventListener('click', function(e) {
  var m = document.getElementById('commitment-modal');
  if (m && !m.classList.contains('hidden') && e.target === m) {
    closeCommitmentModal();
  }
});
</script>
