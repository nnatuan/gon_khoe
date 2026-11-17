<!-- page content -->
<div class="right_col" role="main">
	<div class="">
		<div class="page-title">
			<div class="title_left">
				<h3>QUẢN LÝ SẢN PHẨM &amp; DỊCH VỤ</h3>
			</div>
			<div class="title_right"></div>
		</div>
		<div class="clearfix"></div>

		<div class="row">
			<div class="col-md-12 col-sm-12">
				<div class="x_panel">
					<div class="x_title">
						<h2><?php echo $lbl_form_title; ?></h2>
						<ul class="nav navbar-right panel_toolbox">
							<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						</ul>
						<div class="clearfix"></div>
					</div>

					<div class="x_content">
						<?php if (!empty($m_message)): ?>
						<div class="alert alert-danger alert-dismissible" role="alert">
							<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
							<strong>Lỗi: </strong> <?php echo $m_message; ?>
						</div>
						<?php endif; ?>

						<form name="form_main" id="form_main" method="post" action="<?php echo $link_page; ?>" enctype="multipart/form-data">
							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Mã DV/SP <span class="required text-danger">*</span></label>
								<div class="col-md-8 col-sm-9">
									<input type="text" id="txt_ccode" name="txt_ccode" value="<?php echo htmlspecialchars(isset($txt_ccode) ? $txt_ccode : ''); ?>" required="required" class="form-control" placeholder="Ví dụ: DV-00723, SP-0012, THE-LT-31145..."/>
								</div>
							</div>

							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Mã nội bộ phụ</label>
								<div class="col-md-8 col-sm-9">
									<input type="text" id="txt_ccode2" name="txt_ccode2" value="<?php echo htmlspecialchars(isset($txt_ccode2) ? $txt_ccode2 : ''); ?>" class="form-control" placeholder="Mã phụ nếu có"/>
								</div>
							</div>

							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Tên Sản phẩm / Dịch vụ <span class="required text-danger">*</span></label>
								<div class="col-md-8 col-sm-9">
									<input type="text" name="txt_cproducts" value="<?php echo htmlspecialchars(isset($txt_cproducts) ? $txt_cproducts : ''); ?>" required="required" class="form-control" placeholder="Ví dụ: YONGHEE_Giảm béo bụng, Triệt lông nách..."/>
								</div>
							</div>

							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Nhóm danh mục DV/SP</label>
								<div class="col-md-8 col-sm-9">
									<select class="form-control" name="cbo_nid_cat_products" id="cbo_nid_cat_products">
										<option value="0">-- Chọn nhóm danh mục --</option>
										<?php if (!empty($cat_product_view)): ?>
											<?php foreach($cat_product_view as $data): ?>	
												<option <?php if(isset($cbo_nid_cat_products) && $data['nid'] == $cbo_nid_cat_products){echo 'selected="selected"';} ?> value="<?php echo $data['nid']; ?>"><?php echo htmlspecialchars($data['ccat_products']); ?></option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>	
							</div>

							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Đơn giá niêm yết (VNĐ)</label>
								<div class="col-md-8 col-sm-9">
									<input type="text" name="txt_fprice" value="<?php echo !empty($txt_fprice) ? number_format($txt_fprice, 0, ',', '.') : '0'; ?>" class="form-control" placeholder="Ví dụ: 1.500.000"/>
								</div>
							</div>

							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Số buổi liệu trình</label>
								<div class="col-md-8 col-sm-9">
									<input type="number" name="txt_nso_buoi_lt" value="<?php echo isset($txt_nso_buoi_lt) ? $txt_nso_buoi_lt : 0; ?>" class="form-control" style="width:120px;" placeholder="0 nếu là SP"/>
								</div>
							</div>

							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Trạng thái</label>
								<div class="col-md-8 col-sm-9">
									<select class="form-control" name="txt_nstatus">
										<option value="1" <?php if(isset($txt_nstatus) && $txt_nstatus == 1) echo 'selected'; ?>>Hoạt động</option>
										<option value="0" <?php if(isset($txt_nstatus) && $txt_nstatus == 0) echo 'selected'; ?>>Tạm ngưng</option>
									</select>
								</div>
							</div>

							<div class="ln_solid" style="margin-top:25px;"></div>
							<div class="item form-group">
								<div class="col-md-8 col-sm-9 offset-md-2 offset-sm-3">
									<button type="button" class="btn btn-primary" name="btn_submit" value="<?php echo $btn_update; ?>" 
										onclick="js_SetSubmitButtonClick(this.form, this.name);"><i class="fa fa-check"></i> Xác nhận</button>
									<button class="btn btn-danger" type="button" name="btn_cancel" value="<?php echo $btn_cancel; ?>" 
										onclick="location.href='<?php echo $link_cancel; ?>'"><i class="fa fa-arrow-left"></i> Quay về</button>
								</div>
							</div>

							<input name="hidden_nid" type="hidden" value="<?php echo isset($nid) ? $nid : ''; ?>" />
							<input name="hidden_event" type="hidden" value="<?php echo isset($event) ? $event : ''; ?>" />
							<input type="hidden" name="hidden_button" value="" />
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- /page content -->
