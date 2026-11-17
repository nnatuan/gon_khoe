<!-- page content -->
<div class="right_col" role="main">
	<div class="">
		<div class="page-title">
			<div class="title_left">
				<h3>QUẢN LÝ GÓI GIẢM CÂN / DỊCH VỤ</h3>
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

						<?php
							$val_name = isset($txt_cpackage) && $txt_cpackage !== '' ? $txt_cpackage : (isset($txt_cproducts) ? $txt_cproducts : '');
							$val_cat = isset($cbo_nid_cat_package) && $cbo_nid_cat_package !== '' ? $cbo_nid_cat_package : (isset($cbo_nid_cat_products) ? $cbo_nid_cat_products : '');
							$cats = !empty($cat_package_view) ? $cat_package_view : (!empty($cat_product_view) ? $cat_product_view : array());
						?>

						<form name="form_main" id="form_main" method="post" action="<?php echo $link_page; ?>" enctype="multipart/form-data">
							<ul class="nav nav-tabs bar_tabs" id="myTab" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="tab1-tab" data-toggle="tab" href="#tab1" role="tab" aria-controls="tab1" aria-selected="true"><i class="fa fa-info-circle"></i> Thông tin cơ bản &amp; Giá</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="tab2-tab" data-toggle="tab" href="#tab2" role="tab" aria-controls="tab2" aria-selected="false"><i class="fa fa-file-text-o"></i> Chi tiết quyền lợi &amp; Mô tả</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="tab3-tab" data-toggle="tab" href="#tab3" role="tab" aria-controls="tab3" aria-selected="false"><i class="fa fa-picture-o"></i> Hình ảnh đại diện</a>
								</li>
							</ul>
							
							<div class="tab-content" id="myTabContent" style="padding-top:15px;">
								<!-- TAB 1: THÔNG TIN CƠ BẢN -->
								<div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab1-tab">
									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Tên gói <span class="required text-danger">*</span></label>
										<div class="col-md-8 col-sm-9">
											<input type="text" name="txt_cpackage" value="<?php echo htmlspecialchars($val_name); ?>" required="required" class="form-control" onkeyup="document.getElementById('txt_ccode').value = locdau(this.value);" placeholder="Ví dụ: GÓI GỌN 5 (12 tuần)"/>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Mã Code / Slug <span class="required text-danger">*</span></label>
										<div class="col-md-8 col-sm-9">
											<input type="text" id="txt_ccode" name="txt_ccode" value="<?php echo htmlspecialchars(isset($txt_ccode) ? $txt_ccode : ''); ?>" required="required" class="form-control" placeholder="Ví dụ: gon-5, check-bac-si..."/>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Nhóm danh mục</label>
										<div class="col-md-8 col-sm-9">
											<select class="form-control" name="cbo_nid_cat_package" id="cbo_nid_cat_package">
												<option value="1">-- Gói Giảm Cân Cam Kết Gọn Khoẻ --</option>
												<?php if (!empty($cats)): ?>
													<?php foreach($cats as $data): 
														$cname = isset($data['ccat_package']) ? $data['ccat_package'] : (isset($data['ccat_products']) ? $data['ccat_products'] : '');
													?>	
														<option <?php if($data['nid'] == $val_cat){echo 'selected="selected"';} ?> value="<?php echo $data['nid']; ?>"><?php echo $cname; ?></option>
													<?php endforeach; ?>
												<?php endif; ?>
											</select>
										</div>	
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Giá niêm yết (VNĐ)</label>
										<div class="col-md-8 col-sm-9">
											<input type="text" name="txt_fprice" value="<?php echo !empty($txt_fprice) ? number_format($txt_fprice, 0, ',', '.') : ''; ?>" class="form-control" placeholder="Ví dụ: 16.900.000 hoặc 790.000"/>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Giá ưu đãi (VNĐ)</label>
										<div class="col-md-8 col-sm-9">
											<input type="text" name="txt_fprice_sale" value="<?php echo !empty($txt_fprice_sale) ? number_format($txt_fprice_sale, 0, ',', '.') : ''; ?>" class="form-control" placeholder="Giá khuyến mãi nếu có"/>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Tag / Phụ đề ngắn</label>
										<div class="col-md-8 col-sm-9">
											<input type="text" name="txt_ctag" value="<?php echo htmlspecialchars(isset($txt_ctag) ? $txt_ctag : ''); ?>" class="form-control" placeholder="Ví dụ: Giảm 5kg / 12 tuần, Cửa vào dịch vụ..."/>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Thời lượng / Cam kết</label>
										<div class="col-md-8 col-sm-9">
											<input type="text" name="cgioi_thieu" value="<?php echo htmlspecialchars(isset($cgioi_thieu) ? $cgioi_thieu : ''); ?>" class="form-control" placeholder="Ví dụ: 12 tuần, 30-60 phút, 8 tuần..."/>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Điểm nổi bật / Cam kết</label>
										<div class="col-md-8 col-sm-9">
											<input type="text" name="txt_cnote" value="<?php echo htmlspecialchars(isset($txt_cnote) ? $txt_cnote : ''); ?>" class="form-control" placeholder="Ví dụ: Cam kết giảm 5kg mỡ thừa hoặc hoàn tiền 100%"/>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Gói phổ biến nhất</label>
										<div class="col-md-8 col-sm-9">
											<select class="form-control" name="nphobien">
												<option value="0" <?php if(isset($nphobien) && $nphobien == 0) echo 'selected'; ?>>Bình thường</option>
												<option value="1" <?php if(isset($nphobien) && $nphobien == 1) echo 'selected'; ?>>Nổi bật (Đánh dấu 'Phổ biến nhất' trên bảng giá)</option>
											</select>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Trạng thái</label>
										<div class="col-md-8 col-sm-9">
											<select class="form-control" name="txt_nstatus">
												<option value="1" <?php if(isset($txt_nstatus) && $txt_nstatus == 1) echo 'selected'; ?>>Hoạt động (Hiển thị)</option>
												<option value="0" <?php if(isset($txt_nstatus) && $txt_nstatus == 0) echo 'selected'; ?>>Tạm ẩn</option>
											</select>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Thứ tự sắp xếp</label>
										<div class="col-md-8 col-sm-9">
											<input type="number" name="txt_cindex" value="<?php echo isset($txt_cindex) ? $txt_cindex : 1; ?>" class="form-control" style="width:100px;"/>
										</div>
									</div>
								</div>

								<!-- TAB 2: NỘI DUNG & QUYỀN LỢI CHI TIẾT -->
								<div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2-tab">
									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Mô tả ngắn</label>
										<div class="col-md-8 col-sm-9">
											<textarea class="form-control" name="txt_cdescription" style="height:90px;"><?php echo htmlspecialchars(isset($txt_cdescription) ? $txt_cdescription : ''); ?></textarea>
										</div>
									</div>

									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Chi tiết quyền lợi gói</label>
										<div class="col-md-8 col-sm-9">
											<textarea class="form-control" id="editor2" name="txt_cdetail" style="height:350px;"><?php echo isset($txt_cdetail) ? $txt_cdetail : ''; ?></textarea>
										</div>	
									</div>
								</div>

								<!-- TAB 3: HÌNH ẢNH ĐẠI DIỆN -->
								<div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
									<div class="item form-group">
										<label class="col-form-label col-md-2 col-sm-3 label-align">Hình ảnh đại diện</label>
										<div class="col-md-8 col-sm-9">
											<input name="txt_cimage" type="file" id="txt_cimage" class="form-control-file"/>
											<?php if(!empty($txt_cimage)): ?>
											<div style="margin-top:10px;">
												<img width="180" src="<?php echo $fr_img.'upload/images_product/full_images/'.$txt_cimage; ?>" style="border-radius:4px;border:1px solid #ddd;padding:4px;"/>
												<p class="text-muted" style="margin-top:5px;font-size:12px;">Ảnh hiện tại: <?php echo $txt_cimage; ?></p>
											</div>
											<?php endif; ?>
										</div>
									</div>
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
							<input name="hidden_image_old" type="hidden" value="<?php echo isset($txt_cimage) ? $txt_cimage : ''; ?>" />
							<input type="hidden" name="hidden_button" value="" />
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

