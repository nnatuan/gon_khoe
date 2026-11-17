<!-- NAVBAR -->
<nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#F5EFE6]">
  <div class="w-full px-3 sm:px-4 lg:px-6 xl:px-8 h-[66px] md:h-[74px] flex items-center justify-between gap-2 lg:gap-4 xl:gap-6">
    <a href="<?php echo base_url(); ?>" class="flex items-center gap-2 shrink-0">
      <img src="<?php echo base_url(); ?>images/logo.png" alt="Gọn Khoẻ by Qcare" class="h-8 sm:h-9 md:h-10 w-auto object-contain">
    </a>
    <div class="hidden lg:flex items-center gap-3.5 xl:gap-6 text-slate-700 whitespace-nowrap shrink-0 text-[13px] font-medium">
      <a href="#gioi-thieu" class="gx-nav-link">Giới thiệu</a>
      <a href="#chuong-trinh" class="gx-nav-link">Chương trình</a>
      <a href="https://demo.anmydesign.com/metabolic_market/" target="_blank" class="gx-nav-link">Metabolic Market</a>
      <a href="https://demo.anmydesign.com/gym" target="_blank" class="gx-nav-link">Hợp tác & Nhượng quyền</a>
      <a href="#khoa-hoc" class="gx-nav-link">Kiến thức</a>
    </div>
    <div class="flex items-center gap-2 sm:gap-2.5 shrink-0 whitespace-nowrap">
      <a href="#check" class="hidden md:inline-flex h-9 sm:h-10 px-3.5 sm:px-4 rounded-full border border-slate-300 text-slate-700 text-[12px] sm:text-[13px] font-bold tracking-wide items-center justify-center hover:border-[#A2CF27] hover:bg-[#F2F9DE] transition whitespace-nowrap shrink-0">
        CHECK 5’
      </a>
      <button type="button" onclick="openCheckPlusModal({source: 'nav_button'})" class="hidden sm:inline-flex h-9 sm:h-10 px-3.5 sm:px-4 rounded-full bg-[#EBF3F7] text-[#0E3B54] text-[12px] sm:text-[13px] font-extrabold tracking-wide items-center justify-center hover:bg-[#d8e9f1] transition shadow-xs whitespace-nowrap shrink-0 cursor-pointer">
        <i class="fa-solid fa-kit-medical mr-1.5 text-[#75A015]"></i> CHECK Plus
      </button>
      <a href="#dang-ky" class="h-9 sm:h-10 px-3.5 sm:px-5 rounded-full bg-[#A2CF27] text-[#0E3B54] text-[12px] sm:text-[13px] font-extrabold uppercase tracking-wide grid place-items-center hover:bg-[#8FB922] transition shadow-sm whitespace-nowrap shrink-0">
        ĐẶT LỊCH BÁC SĨ
      </a>
      <button id="mobile-menu-btn" onclick="toggleMobileMenu()" class="lg:hidden w-9 h-9 rounded-full bg-slate-100 text-slate-700 grid place-items-center hover:bg-[#F2F9DE] hover:text-[#0E3B54] transition shrink-0" aria-label="Toggle menu">
        <i id="mobile-menu-icon" class="fa-solid fa-bars text-[15px]"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Dropdown Menu -->
  <div id="mobile-menu" class="lg:hidden hidden bg-white border-b border-[#F5EFE6] px-4 py-3 space-y-1 shadow-lg transition-all">
    <a href="#gioi-thieu" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-[14px] font-semibold text-slate-700 hover:bg-[#F2F9DE] hover:text-[#0E3B54] transition">Giới thiệu</a>
    <a href="#chuong-trinh" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-[14px] font-semibold text-slate-700 hover:bg-[#F2F9DE] hover:text-[#0E3B54] transition">Chương trình</a>
    <a href="https://demo.anmydesign.com/metabolic_market/" target="_blank" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-[14px] font-semibold text-slate-700 hover:bg-[#F2F9DE] hover:text-[#0E3B54] transition">Metabolic Market</a>
    <a href="https://demo.anmydesign.com/gym" target="_blank" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-[14px] font-semibold text-slate-700 hover:bg-[#F2F9DE] hover:text-[#0E3B54] transition">Hợp tác & Nhượng quyền</a>
    <a href="#khoa-hoc" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-[14px] font-semibold text-slate-700 hover:bg-[#F2F9DE] hover:text-[#0E3B54] transition">Kiến thức</a>
    <a href="#check" class="mobile-nav-link block px-3.5 py-2.5 rounded-xl text-[14px] font-semibold text-slate-700 hover:bg-[#F2F9DE] hover:text-[#0E3B54] transition">CHECK 5’</a>
    <a href="javascript:void(0)" onclick="toggleMobileMenu(); openCheckPlusModal({source: 'mobile_menu'});" class="mobile-nav-link flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[14px] font-bold text-[#0E3B54] bg-[#F2F9DE]/60 hover:bg-[#F2F9DE] transition">
      <span class="flex items-center gap-2"><i class="fa-solid fa-kit-medical text-[#75A015]"></i> CHECK Plus</span>
      <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#A2CF27] text-[#0E3B54]">Plus</span>
    </a>
  </div>
</nav>

<script>
function toggleMobileMenu() {
  var menu = document.getElementById('mobile-menu');
  var icon = document.getElementById('mobile-menu-icon');
  if (!menu) return;
  var isOpen = !menu.classList.contains('hidden');
  if (isOpen) {
    menu.classList.add('hidden');
    if (icon) { icon.classList.remove('fa-xmark'); icon.classList.add('fa-bars'); }
  } else {
    menu.classList.remove('hidden');
    if (icon) { icon.classList.remove('fa-bars'); icon.classList.add('fa-xmark'); }
  }
}
document.addEventListener('DOMContentLoaded', function() {
  var mobileLinks = document.querySelectorAll('.mobile-nav-link');
  mobileLinks.forEach(function(link) {
    link.addEventListener('click', function() {
      var menu = document.getElementById('mobile-menu');
      var icon = document.getElementById('mobile-menu-icon');
      if (menu) menu.classList.add('hidden');
      if (icon) { icon.classList.remove('fa-xmark'); icon.classList.add('fa-bars'); }
    });
  });
});
</script>
