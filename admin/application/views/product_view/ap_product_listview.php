<!-- page content -->
<form name="frm_main" method="post" action="<?php echo $link_page; ?>"> 
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3><small></small></h3>
              </div>
              <div class="title_right text-right"></div>
            </div>

            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>QUẢN LÝ SẢN PHẨM &amp; DỊCH VỤ</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                      <div class="row">
                          <div class="col-sm-12">
                            <div class="card-box table-responsive">
							<div class="top-filter" style="display:flex;justify-content:flex-end;gap:8px;margin-bottom:12px;">
								<input name="btn_header_add" type="button" class="btn btn-primary" value="Thêm mới" 
									onclick="js_SetSubmitButtonClick(this.form,'btn_add');" class="button"/>
								
								<input name="btn_delete" type="button" class="btn btn-danger" value="Xóa các mục đã chọn"  
									   onclick="js_CheckValidBeforeDeleteListview(this.form,'chkItems',
											'<?php echo $msg_confirm_before_delete; ?>' ,
											'<?php echo $msg_invalid_before_delete; ?>' )" class="button" />
			
								<input type="hidden" name="hidden_button" id="hidden_button"/>	
							</div>
							<div class="mgb15" style="overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:6px;border:1px solid #e5e7eb;">
							<table id="datatable" class="table table-striped table-bordered" style="width:100%;min-width:1050px;margin-bottom:0;">
							  <thead>
								<tr>
								  <th style="width:50px;">
									<div class="d-flex align-items-center justify-content-center">
									 <span>#</span>
									 <span>	
										<input name="chkItems" type="checkbox" class="checkbox" 
										   onclick="js_CheckAllClick(this,this.name);" />
										</span>
									</div>	
								  </th>
								  <th style="width:140px;">Mã DV/SP</th>
								  <th>Tên Sản phẩm / Dịch vụ</th>
								  <th style="width:220px;">Nhóm DV/SP</th>
								  <th style="width:140px;">Đơn giá</th>
								  <th style="width:90px;">Số buổi</th>
								  <th style="width:100px;">Trạng thái</th>
								  <th style="width:120px;">Ngày tạo</th>
								</tr>
							  </thead>
								<tbody>
								<tr class="filter">
									<td style="text-align:center;">
										<input name="btn_filter" type="button" class="btn btn-info btn-sm" value="<?php echo $btn_filter; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);"/>
									</td>
									<td>
										<input name="txtf_ccode" type="text" class="form-control" value="<?php echo htmlspecialchars($txtf_ccode); ?>" placeholder="Tìm mã..." id="txtf_ccode"/>					
									</td>
									<td>
										<input name="txtf_cproducts" type="text" class="form-control" value="<?php echo htmlspecialchars($txtf_cproducts); ?>" placeholder="Tìm tên sản phẩm / dịch vụ..." id="txtf_cproducts"/>					
									</td>
									<td><div id="cnid_cat_products"><?php echo $gencbo_cat_product_list; ?></div></td>
									<td>&nbsp;</td>
									<td>&nbsp;</td>
									<td><?php echo $gen_cbo_status; ?></td>
									<td>&nbsp;</td>
								</tr> 
								<?php $i=1; 
								if (!empty($data_view)) {
								foreach($data_view as $data){
								?>
								  <tr>
									 <td>
										 <div class="d-flex align-items-center justify-content-center">
										 <span><?php echo $i; ?></span>	
										 <span>	
											<input name="chk[]" type="checkbox" value="<?php echo $data['nid']; ?>"
												id="chkItems" class="checkbox" 								   
												onclick="js_CheckItemClick(this, 'chkItems','chkItems');" />
											</span>	
										 </div>
									 </td>
									 <td class="text-left font-weight-bold"><code><?php echo Fview_text($data['ccode']); ?></code></td>
									 <td class="text-left font-weight-bold"><a href="<?php echo base_url() . 'index.php/do_product/f_edit/' . $data['nid']; ?>"><?php echo Fview_text($data['cproducts']); ?></a></td>  
									 <td class="text-left"><?php echo Fview_text($data['ccat_products']); ?></td>	
									 <td class="text-right font-weight-bold">
										<?php if ($data['fprice'] > 0): ?>
											<span class="text-success"><?php echo number_format($data['fprice'], 0, ',', '.'); ?> đ</span>
										<?php else: ?>
											<span class="text-muted" style="font-weight:normal;font-style:italic;">Chưa có</span>
										<?php endif; ?>
									 </td>
									 <td><?php echo (!empty($data['nso_buoi_lt']) && $data['nso_buoi_lt'] > 0) ? ($data['nso_buoi_lt'] . ' buổi') : '-'; ?></td>
									 <td>
										<a href="javascript:void(0)" onclick="update_status('tproducts','<?php echo $data['nid']; ?>','nstatus')">
											<i id="i-nstatus-<?php echo $data['nid']; ?>" class="i-status fa <?php if($data['nstatus']==1) echo "fa-check text-success"; else echo "fa-times text-danger"; ?>" aria-hidden="true"></i>
										</a>
									 </td>
									 <td><?php echo Fview_date($data['ddate01']); ?></td>
								  </tr>
								<?php $i++;} } else { ?>
								  <tr>
									<td colspan="8" class="text-center text-muted" style="padding:20px;">Không tìm thấy sản phẩm / dịch vụ nào</td>
								  </tr>
								<?php } ?>
							  </tbody>
							</table>
							</div>
							<table class="table table-filter" cellspacing="1">
								<tr>						
									<td class="d-flex">	
									</td>
									<td>
										<div class="d-flex justify-content-end align-items-center">	
											<label class="mg0"><?php echo $lbl_rows_per_page; ?>:</label>&nbsp;
											
											<input class="form-control" name="txt_row_per_page" type="text" size="5" value="<?php echo $txt_row_per_page; ?>"
													style="text-align:center;height:31px;width:80px;" />&nbsp;
											
											<input name="btn_row_per_page" type="button" value="<?php echo $btn_choose; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);" class="btn btn-info btn-sm"/>
										</div>
									</td>
								</tr>
							</table>
                            </div>
                          </div>
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
</form>
<!-- /page content -->
