<?php 
	$this->load->view('header');
	$this->load->view('header_end');
	$this->load->view('modules/mod_header'); 
?> 
<style>
.order-box {border-radius:10px;margin-bottom:15px;cursor:pointer;}
.order-box:hover {box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;}
.order-box p {margin:0;}
</style>

<!-- 8 mã màu phù hợp #E3F6FF #ebf3ff #f2f0ff #e3faf5 #fff6e6 #FFE5F1 #E0F4FF #EDF6E5 -->
<!-- page content -->
			<div class="right_col" role="main">
				<div class="">
					
					<div class="row">
						<div class="col-md-12 col-sm-12 pd0">
							<div class="x_panel">
								
								<div class="container">
									<div class="d-flex align-items-center justify-content-center" style="width:860px;margin:0 auto;min-height:calc(100vh - 130px);padding:20px 0;">
									<div class="row d-flex align-items-center justify-content-center h100" style="width:100%;">
								
										<div class="col-md-6">
											<div class="order-box" style="padding:20px;background: #eaf7d7;" onclick='location.href="<?php echo base_url(); ?>index.php/do_fast_track_listview"'>
												<div class="d-flex" style="display:flex;align-items:center;">
													<div style="width:50px;height:50px;border-radius:10px;background:#A2CF27;color:#0E3B54;display:grid;place-items:center;font-size:24px;margin-right:12px;flex-shrink:0;">
														<i class="fa fa-user-md"></i>
													</div>
													<div>
														<h5 style="margin-top:0;color:#0E3B54;"><strong>QUẢN LÝ TIỀN SỬ BN</strong></h5>
														<p class="mg0" style="font-size:12px;color:#556b2f;">Hồ sơ bệnh lý nền, thuốc và chỉ số BMI gửi trước</p>
													</div>	
												</div>	
											</div>
										</div>

										<div class="col-md-6">
											<div class="order-box" style="padding:20px;background: #e3f6ff;" onclick='location.href="<?php echo base_url(); ?>index.php/do_booking_listview"'>
												<div class="d-flex" style="display:flex;align-items:center;">
													<div style="width:50px;height:50px;border-radius:10px;background:#3498db;color:#fff;display:grid;place-items:center;font-size:24px;margin-right:12px;flex-shrink:0;">
														<i class="fa fa-calendar-check-o"></i>
													</div>
													<div>
														<h5 style="margin-top:0;color:#0E3B54;"><strong>ĐẶT LỊCH &amp; TƯ VẤN</strong></h5>
														<p class="mg0" style="font-size:12px;color:#2c6b9e;">Danh sách khách hàng đặt lịch khám CHECK &amp; Gói</p>
													</div>	
												</div>	
											</div>
										</div>

										<div class="col-md-6">
											<div class="order-box" style="padding:20px;background: #f2f0ff;" onclick='location.href="<?php echo base_url(); ?>index.php/do_package_listview"'>
												<div class="d-flex" style="display:flex;align-items:center;">
													<div style="width:50px;height:50px;border-radius:10px;background:#8b5cf6;color:#fff;display:grid;place-items:center;font-size:24px;margin-right:12px;flex-shrink:0;">
														<i class="fa fa-cubes"></i>
													</div>
													<div>
														<h5 style="margin-top:0;color:#0E3B54;"><strong>GÓI GIẢM CÂN Y KHOA</strong></h5>
														<p class="mg0" style="font-size:12px;color:#6b21a8;">Quản lý danh mục &amp; danh sách gói Gọn</p>
													</div>	
												</div>	
											</div>
										</div>

										<div class="col-md-6">
											<div class="order-box" style="padding:20px;background: #fff6e6;" onclick='location.href="<?php echo base_url(); ?>index.php/do_product_listview"'>
												<div class="d-flex" style="display:flex;align-items:center;">
													<div style="width:50px;height:50px;border-radius:10px;background:#f59e0b;color:#fff;display:grid;place-items:center;font-size:24px;margin-right:12px;flex-shrink:0;">
														<i class="fa fa-shopping-bag"></i>
													</div>
													<div>
														<h5 style="margin-top:0;color:#0E3B54;"><strong>QUẢN LÝ SẢN PHẨM</strong></h5>
														<p class="mg0" style="font-size:12px;color:#b45309;">9,200+ sản phẩm &amp; dịch vụ theo danh mục</p>
													</div>	
												</div>	
											</div>
										</div>

										<div class="col-md-6">
											<div class="order-box" style="padding:20px;background: #e3faf5;" onclick='location.href="<?php echo base_url(); ?>index.php/do_order_listview"'>
												<div class="d-flex" style="display:flex;align-items:center;">
													<div style="width:50px;height:50px;border-radius:10px;background:#10b981;color:#fff;display:grid;place-items:center;font-size:24px;margin-right:12px;flex-shrink:0;">
														<i class="fa fa-shopping-cart"></i>
													</div>
													<div>
														<h5 style="margin-top:0;color:#0E3B54;"><strong>QUẢN LÝ ĐƠN HÀNG</strong></h5>
														<p class="mg0" style="font-size:12px;color:#047857;">Hóa đơn từ các chi nhánh &amp; doanh thu</p>
													</div>	
												</div>	
											</div>
										</div>

										<div class="col-md-6">
											<div class="order-box" style="padding:20px;background: #E0F4FF;" onclick='location.href="<?php echo base_url(); ?>index.php/do_article_listview"'>
												<div class="d-flex" style="display:flex;align-items:center;">	
													<div><img src="<?php echo base_url(); ?>images/edit.png" style="width:50px;object-fit: contain;margin-right: 12px;border-radius:5px;" /></div>
													<div>
														<h5 style="margin-top:0;color:#0E3B54;"><strong>QUẢN LÝ BÀI VIẾT</strong></h5>
														<p class="mg0" style="font-size:12px;color:#666;">Cập nhật bài viết kiến thức y khoa &amp; phác đồ</p>
													</div>
												</div>					
											</div>
										</div>

										<div class="col-md-6">
											<div class="order-box" style="padding:20px;background: #ebf3ff;" onclick='location.href="<?php echo base_url(); ?>index.php/do_employee_listview"'>
												<div class="d-flex" style="display:flex;align-items:center;">	
													<div><img src="<?php echo base_url(); ?>images/user_config.png" style="width:50px;object-fit: contain;margin-right: 12px;border-radius:5px;" /></div>
													<div>
														<h5 style="margin-top:0;color:#0E3B54;"><strong>QUẢN LÝ NGƯỜI DÙNG</strong></h5>
														<p class="mg0" style="font-size:12px;color:#666;">Quản lý nhân viên y tế &amp; phân quyền</p>
													</div>
												</div>					
											</div>
										</div>

										<div class="col-md-6">
											<div class="order-box" style="padding:20px;background: #FFE5F1;" onclick='location.href="<?php echo base_url(); ?>index.php/do_banner_images_listview"'>
												<div class="d-flex" style="display:flex;align-items:center;">	
													<div><img src="<?php echo base_url(); ?>images/slide.webp" style="width:50px;object-fit: contain;margin-right: 12px;border-radius:5px;" /></div>
													<div>
														<h5 style="margin-top:0;color:#0E3B54;"><strong>QUẢN LÝ SLIDE BANNER</strong></h5>
														<p class="mg0" style="font-size:12px;color:#666;">Cập nhật banner hình ảnh giao diện chính</p>
													</div>
												</div>					
											</div>
										</div>

										<div class="col-md-6">
											<div class="order-box" style="padding:20px;background: #EDF6E5;" onclick='location.href="<?php echo base_url(); ?>index.php/do_config_listview"'>
												<div class="d-flex" style="display:flex;align-items:center;">
													<div><img src="<?php echo base_url(); ?>images/config.webp" style="width:50px;object-fit: contain;margin-right: 12px;border-radius:5px;" /></div>
													<div>
														<h5 style="margin-top:0;color:#0E3B54;"><strong>CẤU HÌNH WEBSITE</strong></h5>
														<p class="mg0" style="font-size:12px;color:#666;">Hotline, địa chỉ phòng khám, liên kết...</p>
													</div>	
												</div>	
											</div>
										</div>
										
									</div>	
								  </div>
							</div>
							</div>
						</div>
					</div>

					
				</div>
			</div>
			<!-- /page content --> 
	
<?php
	$this->load->view('modules/mod_footer');
	$this->load->view('footer');
?>