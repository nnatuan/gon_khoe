<!-- page content -->
<div class="right_col" role="main">
	<div class="">
		<div class="page-title">
			<div class="title_left">
				<h3><small></small></h3>
			</div>
			<div class="title_right"></div>
		</div>
		<div class="clearfix"></div>
		<div class="row">
			<div class="col-md-12 col-sm-12 ">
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

						<form name='form_main' method="post" action="<?php echo $link_page; ?>" enctype="multipart/form-data">
							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Tên Nhóm SP/DV <span class="required text-danger">*</span></label>
								<div class="col-md-8 col-sm-9">
									<input type="text" name="txt_ccat_products" value="<?php echo htmlspecialchars(isset($txt_ccat_products) ? $txt_ccat_products : ''); ?>" required="required" class="form-control" placeholder="Ví dụ: YONG HEE, CHĂM SÓC DA, TRIỆT LÔNG..."/>
								</div>
							</div>

							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Mã nhóm (nếu có)</label>
								<div class="col-md-8 col-sm-9">
									<input type="text" id="txt_ccode" name="txt_ccode" value="<?php echo htmlspecialchars(isset($txt_ccode) ? $txt_ccode : ''); ?>" class="form-control" placeholder="Ví dụ: NH-01, YONG-HEE..."/>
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

							<div class="item form-group">
								<label class="col-form-label col-md-2 col-sm-3 label-align">Ghi chú</label>
								<div class="col-md-8 col-sm-9">
									<textarea class="form-control" name="txt_cnote" style="height:80px;"><?php echo htmlspecialchars(isset($txt_cnote) ? $txt_cnote : ''); ?></textarea>
								</div>
							</div>
							
							<div class="ln_solid"></div>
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
