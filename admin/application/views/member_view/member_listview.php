<!-- page content -->
<form name="frm_main" id="frm_main" method="post" action="<?php echo $link_page; ?>"> 
  <div class="right_col" role="main">
    <div class="">

      <!-- THỐNG KÊ TỔNG QUAN -->
      <div class="row" style="margin-bottom: 15px;">
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="tile-stats" style="padding: 12px 15px; margin-bottom: 10px; border-left: 4px solid #3498db; background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="icon" style="top: 10px; right: 15px; opacity: 0.25; color: #3498db;"><i class="fa fa-users"></i></div>
            <div class="count" style="font-size: 26px; font-weight: bold; color: #3498db; margin: 0;"><?php echo isset($stat_total) ? number_format($stat_total) : 0; ?></div>
            <h3 style="font-size: 13px; color: #73879C; margin-top: 2px;">Tổng số khách hàng thành viên</h3>
          </div>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="tile-stats" style="padding: 12px 15px; margin-bottom: 10px; border-left: 4px solid #1ABB9C; background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="icon" style="top: 10px; right: 15px; opacity: 0.25; color: #1ABB9C;"><i class="fa fa-check-circle"></i></div>
            <div class="count" style="font-size: 26px; font-weight: bold; color: #1ABB9C; margin: 0;"><?php echo isset($stat_active) ? number_format($stat_active) : 0; ?></div>
            <h3 style="font-size: 13px; color: #73879C; margin-top: 2px;">Khách hàng đang hoạt động</h3>
          </div>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="tile-stats" style="padding: 12px 15px; margin-bottom: 10px; border-left: 4px solid #e74c3c; background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="icon" style="top: 10px; right: 15px; opacity: 0.25; color: #e74c3c;"><i class="fa fa-ban"></i></div>
            <div class="count" style="font-size: 26px; font-weight: bold; color: #e74c3c; margin: 0;"><?php echo isset($stat_inactive) ? number_format($stat_inactive) : 0; ?></div>
            <h3 style="font-size: 13px; color: #73879C; margin-top: 2px;">Khách hàng tạm ngưng</h3>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12 col-sm-12 ">
          <div class="x_panel">
            <div class="x_title">
              <h2>QUẢN LÝ KHÁCH HÀNG</h2>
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

                    <!-- BẢNG DỮ LIỆU -->
                    <div class="mgb15" style="overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:6px;border:1px solid #e5e7eb;">
                      <table id="datatable-members" class="table table-striped table-bordered table-hover" style="width:100%;min-width:1250px;font-size:12.5px;margin-bottom:0;">
                        <thead>
                          <tr style="background: #f7f9fa; color: #2A3F54;">
                            <th style="width:40px;min-width:40px;text-align:center;">
                              <div style="display:flex;align-items:center;justify-content:center;gap:4px;">
                                <span>#</span>
                                <span>	
                                  <input name="chkItems" type="checkbox" class="checkbox" style="margin:0;"
                                     onclick="js_CheckAllClick(this,this.name);" />
                                </span>
                              </div>	
                            </th>
                            <th style="width:110px;min-width:110px;white-space:nowrap;">Mã KH</th>
                            <th style="min-width:200px;white-space:nowrap;">Tên khách hàng</th>
                            <th style="width:130px;min-width:130px;white-space:nowrap;">Số điện thoại</th>
                            <th style="width:120px;min-width:120px;text-align:center;white-space:nowrap;">Giới tính</th>
                            <th style="width:160px;min-width:160px;white-space:nowrap;">Chi nhánh</th>
                            <th style="width:140px;min-width:140px;text-align:center;white-space:nowrap;">Ngày tham gia</th>
                            <th style="width:115px;min-width:115px;text-align:center;white-space:nowrap;">Trạng thái</th>
                            <th style="width:190px;min-width:190px;text-align:center;white-space:nowrap;">Thao tác</th>
                          </tr>
                        </thead>
                        <tbody>
                          <!-- HÀNG BỘ LỌC TÌM KIẾM -->
                          <tr class="filter" style="background: #edf2f7;">
                            <td style="text-align:center;">
                              <input name="btn_filter" type="button" class="btn btn-info btn-xs" value="<?php echo $btn_filter; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);" style="padding:4px 8px;"/>
                            </td>
                            <td>
                              <input name="txtf_ccode" type="text" class="form-control input-sm" value="<?php echo htmlspecialchars($txtf_ccode); ?>" id="txtf_ccode" placeholder="Lọc Mã KH..."/>
                            </td>
                            <td>
                              <input name="txtf_cname" type="text" class="form-control input-sm" value="<?php echo htmlspecialchars($txtf_cname); ?>" id="txtf_cname" placeholder="Lọc Tên KH..."/>
                            </td>
                            <td>
                              <input name="txtf_cphone" type="text" class="form-control input-sm" value="<?php echo htmlspecialchars($txtf_cphone); ?>" id="txtf_cphone" placeholder="Lọc SĐT..."/>
                            </td>
                            <td>&nbsp;</td>
                            <td>
                              <select name="cbof_cbranch" class="form-control input-sm" id="cbof_cbranch">
                                <option value="-1">-- Tất cả chi nhánh --</option>
                                <?php if (!empty($branches)): ?>
                                  <?php foreach($branches as $b): ?>
                                    <option value="<?php echo htmlspecialchars($b['cbranch']); ?>" <?php if($cbof_cbranch === $b['cbranch']) echo 'selected'; ?>>
                                      <?php echo htmlspecialchars($b['cbranch']); ?>
                                    </option>
                                  <?php endforeach; ?>
                                <?php endif; ?>
                              </select>
                            </td>
                            <td>&nbsp;</td>
                            <td>
                              <select name="cbof_nstatus" class="form-control input-sm" id="cbof_nstatus">
                                <option value="-1">-- Trạng thái --</option>
                                <option value="1" <?php if($cbof_nstatus === '1') echo 'selected'; ?>>Hoạt động</option>
                                <option value="0" <?php if($cbof_nstatus === '0') echo 'selected'; ?>>Tạm ngưng</option>
                              </select>
                            </td>
                            <td>&nbsp;</td>
                          </tr>

                          <!-- DỮ LIỆU KHÁCH HÀNG -->
                          <?php 
                          $i = 1 + ($txt_current_page - 1) * $txt_row_per_page;
                          if (!empty($data_view)) {
                            foreach($data_view as $data){
                              $nid = $data['nid'];
                              $status_txt = ($data['nstatus'] == 1) ? 'Hoạt động' : 'Tạm ngưng';
                              $status_class = ($data['nstatus'] == 1) ? 'label label-success' : 'label label-danger';

                              // Giới tính: nếu chưa có thông tin thì để "Chưa xác định"
                              $gender_display = !empty($data['cgender']) ? htmlspecialchars($data['cgender']) : '<span class="text-muted" style="font-style:italic;">Chưa xác định</span>';

                              // Ngày tham gia
                              $join_date_display = '--';
                              if (!empty($data['djoin_date'])) {
                                $dt_val = strtotime($data['djoin_date']);
                                if ($dt_val && $dt_val > 0) {
                                  $join_date_display = date('d/m/Y H:i', $dt_val);
                                }
                              }
                          ?>
                          <tr id="member-row-<?php echo $nid; ?>">
                            <td style="text-align:center;">
                              <div style="display:flex;align-items:center;justify-content:center;gap:4px;">
                                <span><?php echo $i; ?></span>
                                <span>	
                                  <input name="chk[]" type="checkbox" value="<?php echo $data['nid']; ?>"
                                    id="chkItems" class="checkbox" style="margin:0;"								   
                                    onclick="js_CheckItemClick(this, 'chkItems','chkItems');" />
                                </span>
                              </div>
                            </td>
                            <td class="text-left">
                              <strong style="color:#0E3B54;font-family:monospace;font-size:12px;">
                                <?php echo htmlspecialchars($data['ccode']); ?>
                              </strong>
                            </td>
                            <td class="text-left">
                              <a href="<?php echo base_url(); ?>index.php/do_member/f_edit/<?php echo $nid; ?>" style="font-weight:bold;color:#0E3B54;font-size:13px;" title="Chỉnh sửa thông tin">
                                <i class="fa fa-user text-primary"></i> <?php echo Fview_text($data['cname']); ?>
                              </a>
                              <?php if(!empty($data['cgroup']) || !empty($data['csource'])): ?>
                                <div style="font-size:11px;color:#888;margin-top:2px;">
                                  <?php if(!empty($data['cgroup'])): ?>
                                    <span class="badge bg-light text-dark" style="border:1px solid #ddd;"><?php echo htmlspecialchars($data['cgroup']); ?></span>
                                  <?php endif; ?>
                                  <?php if(!empty($data['csource'])): ?>
                                    <span class="text-muted" style="margin-left:3px;">Nguồn: <?php echo htmlspecialchars($data['csource']); ?></span>
                                  <?php endif; ?>
                                </div>
                              <?php endif; ?>
                            </td>
                            <td class="text-left">
                              <a href="tel:<?php echo $data['cphone']; ?>" style="font-weight:bold;color:#d9534f;font-size:12.5px;">
                                <i class="fa fa-phone"></i> <?php echo htmlspecialchars($data['cphone']); ?>
                              </a>
                            </td>
                            <td style="text-align:center;">
                              <?php echo $gender_display; ?>
                            </td>
                            <td class="text-left">
                              <?php if(!empty($data['cbranch'])): ?>
                                <span class="badge" style="background:#e0f2fe;color:#0369a1;border:1px solid #bae6fd;font-size:11.5px;padding:3px 7px;">
                                  <i class="fa fa-map-marker"></i> <?php echo htmlspecialchars($data['cbranch']); ?>
                                </span>
                              <?php else: ?>
                                <span class="text-muted">--</span>
                              <?php endif; ?>
                            </td>
                            <td style="text-align:center;font-size:11.5px;color:#555;">
                              <?php echo $join_date_display; ?>
                            </td>
                            <td style="text-align:center;white-space:nowrap;">
                              <div class="btn-group">
                                <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding:2px 8px;font-size:11px;border-radius:3px;">
                                  <span class="<?php echo $status_class; ?>" id="status-badge-<?php echo $nid; ?>" style="font-size:11px;padding:2px 6px;">
                                    <?php echo $status_txt; ?>
                                  </span> <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right" style="min-width:130px;padding:5px 0;margin-top:2px;border:1px solid #ccc;text-align:left;">
                                  <li><a href="<?php echo base_url(); ?>index.php/do_member_listview/f_set_status/<?php echo $nid; ?>/1" style="padding:5px 12px;font-size:12px;color:#16a34a;"><i class="fa fa-check-circle"></i> Hoạt động</a></li>
                                  <li><a href="<?php echo base_url(); ?>index.php/do_member_listview/f_set_status/<?php echo $nid; ?>/0" style="padding:5px 12px;font-size:12px;color:#dc2626;"><i class="fa fa-ban"></i> Tạm ngưng</a></li>
                                </ul>
                              </div>
                            </td>
                            <td style="text-align:center;white-space:nowrap;">
                              <div style="display:inline-flex;align-items:center;gap:4px;">
                                <button type="button" class="btn btn-warning btn-xs" onclick="viewMemberOrders(<?php echo $nid; ?>)" style="padding:2px 7px;font-size:11px;background:#f59e0b;border-color:#d97706;color:#fff;" title="Xem các đơn hàng và dịch vụ đã dùng">
                                  <i class="fa fa-shopping-cart"></i> Lịch sử
                                </button>
                                <button type="button" class="btn btn-info btn-xs" onclick="quickEditMember(<?php echo htmlspecialchars(json_encode($data)); ?>)" style="padding:2px 7px;font-size:11px;" title="Sửa nhanh thông tin">
                                  <i class="fa fa-pencil"></i> Sửa
                                </button>
                                <a href="<?php echo base_url(); ?>index.php/do_member/f_edit/<?php echo $nid; ?>" class="btn btn-default btn-xs" style="padding:2px 6px;font-size:11px;" title="Xem chi tiết đầy đủ">
                                  <i class="fa fa-external-link"></i>
                                </a>
                                <a href="<?php echo base_url() . 'index.php/do_member_listview/f_delete_one/' . $nid; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này?');" class="btn btn-danger btn-xs" style="padding:2px 6px;font-size:11px;" title="Xóa">
                                  <i class="fa fa-trash"></i>
                                </a>
                              </div>
                            </td>
                          </tr>
                          <?php 
                              $i++;
                            } 
                          } else {
                          ?>
                          <tr>
                            <td colspan="9" style="text-align:center;padding:30px;color:#999;font-size:14px;">
                              <i class="fa fa-folder-open-o" style="font-size:26px;display:block;margin-bottom:8px;"></i>
                              Không tìm thấy khách hàng nào phù hợp với bộ lọc tìm kiếm.
                            </td>
                          </tr>
                          <?php } ?>
                        </tbody>
                      </table>
                    </div>

                    <!-- PHÂN TRANG -->
                    <table class="table table-filter" cellspacing="1" style="margin-top:10px;">
                      <tr>						
                        <td class="d-flex"></td>
                        <td>
                          <div class="d-flex justify-content-end align-items-center">	
                            <label class="mg0"><?php echo $lbl_rows_per_page; ?>:</label>&nbsp;
                            <input class="form-control" name="txt_row_per_page" type="text" size="5" value="<?php echo $txt_row_per_page; ?>"
                                style="text-align:center;height:31px;width:70px;" />&nbsp;
                            <input name="btn_row_per_page" type="button" value="<?php echo $btn_choose; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);" class="btn btn-info btn-sm"/>
                          </div>
                        </td>
                        <td>
                          <div class="d-flex justify-content-end align-items-center">		
                            <?php if($txt_current_page > 1): ?>
                            <input class="btn btn-secondary btn-sm" name="btn_previous" type="button" value="<<" 
                              onclick="js_SetSubmitButtonClick(this.form,'btn_previous');"/>&nbsp;	
                            <?php endif; ?>
                            
                            <label class="mg0"><?php echo $txt_current_page . ' / ' . $txt_total_page; ?> (Tổng: <?php echo number_format($total_row); ?> KH)</label>&nbsp;
                            
                            <?php if($txt_current_page < $txt_total_page): ?>
                            <input class="btn btn-secondary btn-sm" name="btn_next" type="button" value=">>" 
                              onclick="js_SetSubmitButtonClick(this.form,'btn_next');"/>&nbsp;
                            <?php endif ?>
                                
                            <input class="form-control" name="txt_current_page" type="text" value="<?php echo $txt_current_page ; ?>"
                              style="text-align:center;height:31px;width:50px;" size="5" />&nbsp;
                                 
                            <input name="btn_page_number" type="button" value="<?php echo $btn_choose; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);" class="btn btn-info btn-sm" />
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

<!-- MODAL SỬA NHANH THÔNG TIN KHÁCH HÀNG -->
<div class="modal fade" id="modalQuickEditMember" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 600px;">
    <div class="modal-content" style="border-radius: 8px; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.25);">
      <div class="modal-header" style="background: linear-gradient(135deg, #0E3B54 0%, #1A5477 100%); color: #fff; padding: 14px 20px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:0.85; font-size:24px; margin:0; padding:0; background:none; border:none; outline:none; cursor:pointer;">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" style="font-size: 16px; font-weight: bold; margin: 0; color: #fff;">
          <i class="fa fa-pencil-square-o"></i> CẬP NHẬT THÔNG TIN KHÁCH HÀNG
        </h4>
      </div>
      <div class="modal-body" style="padding: 20px; background: #fbfcfd;">
        <form id="frmQuickEdit">
          <input type="hidden" id="edit_nid" name="nid" value="0" />
          
          <div class="row">
            <div class="col-md-6 col-sm-12 form-group">
              <label style="font-weight:600;font-size:12.5px;">Mã khách hàng:</label>
              <input type="text" class="form-control input-sm" id="edit_ccode" name="ccode" />
            </div>
            <div class="col-md-6 col-sm-12 form-group">
              <label style="font-weight:600;font-size:12.5px;">Họ tên khách hàng <span class="text-danger">*</span>:</label>
              <input type="text" class="form-control input-sm" id="edit_cname" name="cname" required />
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 col-sm-12 form-group">
              <label style="font-weight:600;font-size:12.5px;">Số điện thoại <span class="text-danger">*</span>:</label>
              <input type="text" class="form-control input-sm" id="edit_cphone" name="cphone" required />
            </div>
            <div class="col-md-6 col-sm-12 form-group">
              <label style="font-weight:600;font-size:12.5px;">Giới tính:</label>
              <select class="form-control input-sm" id="edit_cgender" name="cgender">
                <option value="">Chưa xác định</option>
                <option value="Nữ">Nữ</option>
                <option value="Nam">Nam</option>
                <option value="Khác">Khác</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 col-sm-12 form-group">
              <label style="font-weight:600;font-size:12.5px;">Chi nhánh:</label>
              <input type="text" class="form-control input-sm" id="edit_cbranch" name="cbranch" placeholder="Ví dụ: Chi nhánh Long An..." />
            </div>
            <div class="col-md-6 col-sm-12 form-group">
              <label style="font-weight:600;font-size:12.5px;">Ngày tham gia:</label>
              <input type="text" class="form-control input-sm" id="edit_djoin_date" name="djoin_date" placeholder="YYYY-MM-DD HH:ii:ss" />
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 col-sm-12 form-group">
              <label style="font-weight:600;font-size:12.5px;">Nhóm khách hàng:</label>
              <input type="text" class="form-control input-sm" id="edit_cgroup" name="cgroup" />
            </div>
            <div class="col-md-6 col-sm-12 form-group">
              <label style="font-weight:600;font-size:12.5px;">Nguồn khách hàng:</label>
              <input type="text" class="form-control input-sm" id="edit_csource" name="csource" />
            </div>
          </div>

          <div class="form-group">
            <label style="font-weight:600;font-size:12.5px;">Ghi chú:</label>
            <textarea class="form-control input-sm" id="edit_cnote" name="cnote" rows="2"></textarea>
          </div>

          <div class="form-group">
            <label style="font-weight:600;font-size:12.5px;">Trạng thái:</label>
            <select class="form-control input-sm" id="edit_nstatus" name="nstatus">
              <option value="1">1. Đang hoạt động</option>
              <option value="0">0. Tạm ngưng</option>
            </select>
          </div>

          <div id="quickEditAlert" style="margin-top:10px;"></div>
        </form>
      </div>
      <div class="modal-footer" style="padding: 10px 20px; background: #f0f3f6;">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-success btn-sm" onclick="submitQuickEditMember()" style="font-weight:bold;">
          <i class="fa fa-floppy-o"></i> Lưu thay đổi
        </button>
      </div>
    </div>
  </div>
</div>

<!-- MODAL XEM ĐƠN HÀNG VÀ DỊCH VỤ ĐÃ SỬ DỤNG CỦA KHÁCH HÀNG -->
<div class="modal fade" id="modalMemberOrders" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width: 1050px; width: 95%;">
    <div class="modal-content" style="border-radius: 8px; overflow: hidden; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.25);">
      <div class="modal-header" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #fff; padding: 14px 20px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff; opacity:0.85; font-size:24px; margin:0; padding:0; background:none; border:none; outline:none; cursor:pointer;">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" style="font-size: 16px; font-weight: bold; margin: 0; color: #fff;">
          <i class="fa fa-shopping-cart"></i> HỒ SƠ ĐƠN HÀNG &amp; DỊCH VỤ ĐÃ SỬ DỤNG
        </h4>
        <div style="font-size:12px;opacity:0.95;margin-top:4px;">
          <strong id="ord_modal_name">...</strong> • SĐT: <strong id="ord_modal_phone">...</strong> • Mã: <span id="ord_modal_code">...</span> • Chi nhánh: <span id="ord_modal_branch">...</span>
        </div>
      </div>
      
      <div class="modal-body" style="padding: 20px; background: #fbfcfd;">
        <!-- Thống kê tổng quan -->
        <div class="row" style="margin-bottom:15px;">
          <div class="col-md-4 col-sm-4 col-xs-12" style="margin-bottom:10px;">
            <div style="background:#fff;border-radius:6px;padding:12px 16px;border-left:4px solid #10b981;box-shadow:0 1px 3px rgba(0,0,0,0.06);">
              <div style="font-size:11px;color:#6b7280;text-transform:uppercase;font-weight:600;">Tổng chi tiêu</div>
              <div id="ord_stat_spent" style="font-size:18px;font-weight:bold;color:#059669;">0 đ</div>
            </div>
          </div>
          <div class="col-md-4 col-sm-4 col-xs-12" style="margin-bottom:10px;">
            <div style="background:#fff;border-radius:6px;padding:12px 16px;border-left:4px solid #3b82f6;box-shadow:0 1px 3px rgba(0,0,0,0.06);">
              <div style="font-size:11px;color:#6b7280;text-transform:uppercase;font-weight:600;">Tổng đơn hàng</div>
              <div id="ord_stat_orders" style="font-size:18px;font-weight:bold;color:#1e40af;">0 đơn</div>
            </div>
          </div>
          <div class="col-md-4 col-sm-4 col-xs-12" style="margin-bottom:10px;">
            <div style="background:#fff;border-radius:6px;padding:12px 16px;border-left:4px solid #8b5cf6;box-shadow:0 1px 3px rgba(0,0,0,0.06);">
              <div style="font-size:11px;color:#6b7280;text-transform:uppercase;font-weight:600;">Dịch vụ &amp; Sản phẩm đã dùng</div>
              <div id="ord_stat_services" style="font-size:18px;font-weight:bold;color:#6d28d9;">0 lượt</div>
            </div>
          </div>
        </div>

        <!-- Loading -->
        <div id="ord_loading" style="text-align:center;padding:40px;color:#666;">
          <i class="fa fa-spinner fa-spin" style="font-size:32px;color:#059669;"></i>
          <p style="margin-top:10px;font-size:13px;">Đang tải lịch sử đơn hàng và dịch vụ...</p>
        </div>

        <!-- Empty -->
        <div id="ord_empty" style="display:none;text-align:center;padding:35px 20px;color:#888;">
          <i class="fa fa-folder-open-o" style="font-size:36px;color:#ccc;display:block;margin-bottom:8px;"></i>
          Khách hàng này chưa có đơn hàng hoặc dịch vụ nào được ghi nhận trong hệ thống.
        </div>

        <!-- Content container -->
        <div id="ord_content" style="display:none;">
          <!-- Tabs -->
          <ul class="nav nav-tabs" style="margin-bottom:15px;">
            <li class="active">
              <a href="#tab_member_services" data-toggle="tab" style="font-weight:600;font-size:13px;">
                <i class="fa fa-list-alt text-primary"></i> Dịch vụ &amp; Sản phẩm đã dùng (<span id="tab_badge_services">0</span>)
              </a>
            </li>
            <li>
              <a href="#tab_member_orders" data-toggle="tab" style="font-weight:600;font-size:13px;">
                <i class="fa fa-file-text-o text-success"></i> Hóa đơn / Đơn hàng (<span id="tab_badge_orders">0</span>)
              </a>
            </li>
          </ul>

          <div class="tab-content">
            <!-- Tab 1: Dịch vụ đã dùng -->
            <div class="tab-pane active" id="tab_member_services">
              <div class="table-responsive" style="max-height:420px;overflow-y:auto;">
                <table class="table table-bordered table-striped" style="font-size:12.5px;margin-bottom:0;">
                  <thead>
                    <tr style="background:#f1f5f9;color:#334155;">
                      <th style="width:30px;text-align:center;">#</th>
                      <th style="width:110px;">Ngày</th>
                      <th style="width:95px;">Mã đơn</th>
                      <th>Dịch vụ / Sản phẩm</th>
                      <th style="width:120px;">Nhóm DV</th>
                      <th style="width:70px;text-align:center;">Buổi LT</th>
                      <th style="width:45px;text-align:center;">SL</th>
                      <th style="width:95px;text-align:right;">Đơn giá</th>
                      <th style="width:105px;text-align:right;">Thành tiền</th>
                      <th>KTV / Chi nhánh</th>
                    </tr>
                  </thead>
                  <tbody id="tb_member_services">
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Tab 2: Danh sách đơn hàng -->
            <div class="tab-pane" id="tab_member_orders">
              <div class="table-responsive" style="max-height:420px;overflow-y:auto;">
                <table class="table table-bordered table-striped" style="font-size:12.5px;margin-bottom:0;">
                  <thead>
                    <tr style="background:#f1f5f9;color:#334155;">
                      <th style="width:30px;text-align:center;">#</th>
                      <th style="width:105px;">Mã đơn</th>
                      <th style="width:120px;">Ngày lập</th>
                      <th style="width:130px;">Chi nhánh</th>
                      <th style="width:105px;text-align:right;">Tổng tiền</th>
                      <th style="width:95px;text-align:right;">Giảm giá</th>
                      <th style="width:115px;text-align:right;">Thực thu</th>
                      <th>Thanh toán</th>
                      <th style="width:90px;text-align:center;">Trạng thái</th>
                      <th style="width:60px;text-align:center;">Xem</th>
                    </tr>
                  </thead>
                  <tbody id="tb_member_orders">
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

      </div>

      <div class="modal-footer" style="padding: 10px 20px; background: #f0f3f6; display:flex; justify-content:space-between; align-items:center;">
        <div>
          <a id="btn_goto_orders" href="#" target="_blank" class="btn btn-primary btn-sm">
            <i class="fa fa-external-link"></i> Mở trong Quản Lý Đơn Hàng
          </a>
        </div>
        <div>
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Đóng</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function viewMemberOrders(nid) {
  if (!nid) return;

  $('#modalMemberOrders').modal('show');
  $('#ord_loading').show();
  $('#ord_content').hide();
  $('#ord_empty').hide();

  $('#ord_modal_name').text('...');
  $('#ord_modal_phone').text('...');
  $('#ord_modal_code').text('...');
  $('#ord_modal_branch').text('...');

  $.ajax({
    url: '<?php echo base_url(); ?>index.php/do_member_listview/f_get_orders_ajax/' + nid,
    type: 'GET',
    dataType: 'json',
    success: function(res) {
      $('#ord_loading').hide();

      if (!res || res.status !== 'success') {
        alert(res ? res.message : 'Lỗi khi tải dữ liệu đơn hàng');
        $('#modalMemberOrders').modal('hide');
        return;
      }

      var m = res.member;
      $('#ord_modal_name').text(m.cname || 'Chưa có tên');
      $('#ord_modal_phone').text(m.cphone || 'Chưa có SĐT');
      $('#ord_modal_code').text(m.ccode || 'Vãng lai');
      $('#ord_modal_branch').text(m.cbranch || 'Chưa rõ');

      $('#ord_stat_spent').text(res.total_spent_formatted || '0 đ');
      $('#ord_stat_orders').text((res.order_count || 0) + ' đơn');
      $('#ord_stat_services').text((res.service_count || 0) + ' lượt');

      $('#tab_badge_services').text(res.service_count || 0);
      $('#tab_badge_orders').text(res.order_count || 0);

      $('#btn_goto_orders').attr('href', res.order_filter_url || '<?php echo base_url(); ?>index.php/do_order_listview');

      if ((!res.orders || res.orders.length === 0) && (!res.details || res.details.length === 0)) {
        $('#ord_empty').show();
        return;
      }

      // Render Dịch vụ đã dùng
      var htmlServices = '';
      if (res.details && res.details.length > 0) {
        for (var i = 0; i < res.details.length; i++) {
          var d = res.details[i];
          htmlServices += '<tr>';
          htmlServices += '<td style="text-align:center;color:#888;">' + (i + 1) + '</td>';
          htmlServices += '<td style="font-size:11.5px;color:#555;">' + (d.dorder_date || '--') + '</td>';
          htmlServices += '<td><a href="' + d.link_order + '" target="_blank" style="font-weight:600;color:#1e40af;">' + (d.corder_code || '') + '</a></td>';
          htmlServices += '<td><strong style="color:#0f172a;">' + (d.cproduct_name || '') + '</strong>' + (d.cproduct_code ? ('<br><span style="font-size:11px;color:#64748b;">Mã: ' + d.cproduct_code + '</span>') : '') + '</td>';
          htmlServices += '<td><span style="font-size:11px;color:#2563eb;">' + (d.ccat_name || '') + '</span></td>';
          htmlServices += '<td style="text-align:center;">' + (d.nso_buoi_lt > 0 ? ('<span class="badge" style="background:#e0e7ff;color:#4338ca;font-size:10px;">' + d.nso_buoi_lt + ' buổi</span>') : '-') + '</td>';
          htmlServices += '<td style="text-align:center;font-weight:bold;">' + (d.nquantity || 1) + '</td>';
          htmlServices += '<td style="text-align:right;color:#64748b;">' + (d.fprice || '0 đ') + '</td>';
          htmlServices += '<td style="text-align:right;font-weight:bold;color:#059669;">' + (d.fsubtotal || '0 đ') + '</td>';
          htmlServices += '<td style="font-size:11.5px;">';
          if (d.cbranch) htmlServices += '<span class="badge" style="background:#e0f2fe;color:#0369a1;font-size:10.5px;margin-bottom:2px;">' + d.cbranch + '</span><br>';
          if (d.ccommission) htmlServices += '<span style="color:#16a34a;"><i class="fa fa-user-md"></i> ' + d.ccommission + '</span>';
          if (d.cnote) htmlServices += '<div style="color:#d97706;font-style:italic;">' + d.cnote + '</div>';
          htmlServices += '</td>';
          htmlServices += '</tr>';
        }
      } else {
        htmlServices = '<tr><td colspan="10" style="text-align:center;color:#888;padding:20px;">Không có dịch vụ/sản phẩm chi tiết nào.</td></tr>';
      }
      $('#tb_member_services').html(htmlServices);

      // Render Đơn hàng
      var htmlOrders = '';
      if (res.orders && res.orders.length > 0) {
        for (var j = 0; j < res.orders.length; j++) {
          var o = res.orders[j];
          var statusBadge = o.nstatus === 1 ? '<span class="label label-success" style="font-size:11px;">Hoàn tất</span>' : '<span class="label label-warning" style="font-size:11px;">Tạm hoãn</span>';
          htmlOrders += '<tr>';
          htmlOrders += '<td style="text-align:center;color:#888;">' + (j + 1) + '</td>';
          htmlOrders += '<td><a href="' + o.link_edit + '" target="_blank" style="font-weight:bold;color:#1e40af;">' + (o.ccode || '') + '</a></td>';
          htmlOrders += '<td style="font-size:11.5px;color:#555;">' + (o.dorder_date || '--') + '</td>';
          htmlOrders += '<td><span style="font-size:11.5px;font-weight:500;">' + (o.cbranch || '') + '</span></td>';
          htmlOrders += '<td style="text-align:right;color:#64748b;">' + (o.ftotal_price || '0 đ') + '</td>';
          htmlOrders += '<td style="text-align:right;color:#d97706;">' + (o.fdiscount || '0 đ') + '</td>';
          htmlOrders += '<td style="text-align:right;font-weight:bold;color:#059669;">' + (o.ftotal_amount || '0 đ') + '</td>';
          htmlOrders += '<td style="font-size:11.5px;color:#4b5563;">' + (o.payments || '') + '</td>';
          htmlOrders += '<td style="text-align:center;">' + statusBadge + '</td>';
          htmlOrders += '<td style="text-align:center;"><a href="' + o.link_edit + '" target="_blank" class="btn btn-info btn-xs" title="Xem chi tiết hóa đơn"><i class="fa fa-eye"></i></a></td>';
          htmlOrders += '</tr>';
        }
      } else {
        htmlOrders = '<tr><td colspan="10" style="text-align:center;color:#888;padding:20px;">Không có hóa đơn nào.</td></tr>';
      }
      $('#tb_member_orders').html(htmlOrders);

      $('#ord_content').show();
    },
    error: function() {
      $('#ord_loading').hide();
      alert('Không thể kết nối đến máy chủ. Vui lòng thử lại!');
      $('#modalMemberOrders').modal('hide');
    }
  });
}

function quickEditMember(data) {
  if (!data) return;
  $('#edit_nid').val(data.nid);
  $('#edit_ccode').val(data.ccode || '');
  $('#edit_cname').val(data.cname || '');
  $('#edit_cphone').val(data.cphone || '');
  $('#edit_cgender').val(data.cgender || '');
  $('#edit_cbranch').val(data.cbranch || '');
  $('#edit_djoin_date').val(data.djoin_date || '');
  $('#edit_cgroup').val(data.cgroup || '');
  $('#edit_csource').val(data.csource || '');
  $('#edit_cnote').val(data.cnote || '');
  $('#edit_nstatus').val(data.nstatus != null ? data.nstatus : 1);
  $('#quickEditAlert').html('');
  $('#modalQuickEditMember').modal('show');
}

function submitQuickEditMember() {
  var nid = $('#edit_nid').val();
  var cname = $('#edit_cname').val().trim();
  var cphone = $('#edit_cphone').val().trim();

  if (!cname || !cphone) {
    $('#quickEditAlert').html('<div class="alert alert-danger" style="padding:6px 10px;font-size:12px;margin:0;">Vui lòng nhập Tên khách hàng và Số điện thoại!</div>');
    return;
  }

  $('#quickEditAlert').html('<span class="text-muted"><i class="fa fa-spinner fa-spin"></i> Đang lưu thay đổi...</span>');

  $.ajax({
    url: '<?php echo base_url(); ?>index.php/do_member_listview/f_save_ajax',
    type: 'POST',
    dataType: 'json',
    data: $('#frmQuickEdit').serialize(),
    success: function(res) {
      if (res && res.status === 'success') {
        $('#quickEditAlert').html('<div class="alert alert-success" style="padding:6px 10px;font-size:12px;margin:0;"><i class="fa fa-check"></i> ' + res.message + '</div>');
        setTimeout(function() {
          $('#modalQuickEditMember').modal('hide');
          location.reload();
        }, 700);
      } else {
        $('#quickEditAlert').html('<div class="alert alert-danger" style="padding:6px 10px;font-size:12px;margin:0;">' + (res.message || 'Lỗi khi lưu') + '</div>');
      }
    },
    error: function() {
      $('#quickEditAlert').html('<div class="alert alert-danger" style="padding:6px 10px;font-size:12px;margin:0;">Lỗi kết nối máy chủ!</div>');
    }
  });
}
</script>
