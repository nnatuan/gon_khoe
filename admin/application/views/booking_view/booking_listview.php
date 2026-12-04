<!-- page content -->
<form name="frm_main" id="frm_main" method="post" action="<?php echo $link_page; ?>"> 
  <div class="right_col" role="main">
    <div class="">
      <div class="page-title">
        <div class="title_left">
          <h3><small></small></h3>
        </div>
        <div class="title_right text-right">
        </div>
      </div>

      <div class="clearfix"></div>

      <div class="row">
        <div class="col-md-12 col-sm-12 ">
          <div class="x_panel">
            <div class="x_title">
              <h2>QUẢN LÝ ĐẶT LỊCH KHÁM CHECK &amp; TƯ VẤN GÓI</h2>
              <ul class="nav navbar-right panel_toolbox">
                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
              </ul>
              <div class="clearfix"></div>
            </div>
            <div class="x_content">
              <div class="row">
                <div class="col-sm-12">
                  <div class="card-box table-responsive">
                    <div class="top-filter" style="display:flex;justify-content:flex-end;margin-bottom:12px;">
                      <input name="btn_delete" type="button" class="btn btn-danger" value="Xóa các mục đã chọn"  
                             onclick="js_CheckValidBeforeDeleteListview(this.form,'chkItems',
                                  '<?php echo $msg_confirm_before_delete; ?>' ,
                                  '<?php echo $msg_invalid_before_delete;  ?>' )" class="button" />
                      <input type="hidden" name="hidden_button" id="hidden_button"/>	
                    </div>
                    <div class="mgb15" style="overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:6px;border:1px solid #e5e7eb;">
                      <table id="datatable" class="table table-striped table-bordered" style="width:100%;min-width:1150px;margin-bottom:0;">
                        <thead>
                          <tr style="background:#f7f9fa;color:#2A3F54;">
                            <th style="width:50px;min-width:50px;text-align:center;">
                              <div class="d-flex align-items-center justify-content-center" style="display:flex;align-items:center;justify-content:center;gap:4px;">
                                <span>#</span>
                                <span>	
                                  <input name="chkItems" type="checkbox" class="checkbox" style="margin:0;"
                                     onclick="js_CheckAllClick(this,this.name);" />
                                </span>
                              </div>	
                            </th>
                            <th style="width:160px;min-width:160px;white-space:nowrap;">Họ tên</th>
                            <th style="width:120px;min-width:120px;white-space:nowrap;">Số điện thoại</th>
                            <th style="width:140px;min-width:140px;white-space:nowrap;">Gói quan tâm</th>
                            <th style="min-width:200px;white-space:nowrap;">Chỉ số thể trạng</th>
                            <th style="width:120px;min-width:120px;text-align:center;white-space:nowrap;">Trạng thái</th>
                            <th style="width:130px;min-width:130px;text-align:center;white-space:nowrap;">Ngày đăng ký</th>
                            <th style="width:90px;min-width:90px;text-align:center;white-space:nowrap;">Thao tác</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr class="filter">
                            <td style="text-align:center;">
                              <input name="btn_filter" type="button" class="btn btn-info btn-sm" value="<?php echo $btn_filter; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);"/>
                            </td>
                            <td>
                              <input name="txtf_cfullname" type="text" class="form-control" value="<?php echo $txtf_cfullname; ?>" id="txtf_cfullname" placeholder="Họ tên..."/>					
                            </td>
                            <td>
                              <input name="txtf_cphone" type="text" class="form-control" value="<?php echo $txtf_cphone; ?>" id="txtf_cphone" placeholder="SĐT..."/>					
                            </td>
                            <td>
                              <select name="cbof_cpackage" class="form-control" id="cbof_cpackage">
                                <option value="">-- Tất cả --</option>
                                <option value="FAST_TRACK" <?php if($cbof_cpackage=='FAST_TRACK') echo 'selected'; ?>>Hồ sơ Fast Track (Tiền sử BN)</option>
                                <option value="check" <?php if($cbof_cpackage=='check'||$cbof_cpackage=='check-bac-si') echo 'selected'; ?>>Khám CHECK Bác sĩ</option>
                                <option value="gon5" <?php if($cbof_cpackage=='gon5'||$cbof_cpackage=='gon-5') echo 'selected'; ?>>Gói GỌN 5</option>
                                <option value="gon3" <?php if($cbof_cpackage=='gon3'||$cbof_cpackage=='gon-3') echo 'selected'; ?>>Gói GỌN 3</option>
                                <option value="gon10" <?php if($cbof_cpackage=='gon10'||$cbof_cpackage=='gon-10') echo 'selected'; ?>>Gói GỌN 10</option>
                                <option value="medical" <?php if($cbof_cpackage=='medical') echo 'selected'; ?>>Gói MEDICAL</option>
                                <option value="keep" <?php if($cbof_cpackage=='keep') echo 'selected'; ?>>Gói KEEP</option>
                              </select>
                            </td>
                            <td>&nbsp;</td>
                            <td>
                              <select name="cbof_nstatus" class="form-control" id="cbof_nstatus">
                                <option value="-1">-- Tất cả --</option>
                                <option value="0" <?php if($cbof_nstatus==='0') echo 'selected'; ?>>Mới</option>
                                <option value="1" <?php if($cbof_nstatus==='1') echo 'selected'; ?>>Đã liên hệ</option>
                                <option value="2" <?php if($cbof_nstatus==='2') echo 'selected'; ?>>Đã khám</option>
                                <option value="3" <?php if($cbof_nstatus==='3') echo 'selected'; ?>>Đã ký HĐ</option>
                                <option value="4" <?php if($cbof_nstatus==='4') echo 'selected'; ?>>Đã hủy</option>
                              </select>
                            </td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                          </tr> 
                          <?php 
                          $i = 1 + ($txt_current_page - 1) * $txt_row_per_page;
                          if (!empty($data_view)) {
                            foreach($data_view as $data){
                              $nid = $data['nid'];
                              $status_txt = 'Mới';
                              $status_class = 'label label-warning';
                              if ($data['nstatus'] == 1) { $status_txt = 'Đã liên hệ'; $status_class = 'label label-info'; }
                              elseif ($data['nstatus'] == 2) { $status_txt = 'Đã khám'; $status_class = 'label label-primary'; }
                              elseif ($data['nstatus'] == 3) { $status_txt = 'Đã ký HĐ'; $status_class = 'label label-success'; }
                              elseif ($data['nstatus'] == 4) { $status_txt = 'Đã hủy'; $status_class = 'label label-danger'; }

                              $pkg = $data['cpackage'];
                              $pkg_label = $pkg;
                              if ($pkg == 'FAST_TRACK') $pkg_label = 'Hồ sơ Fast Track';
                              elseif (stripos($pkg, 'check') !== false) $pkg_label = 'Khám CHECK Bác sĩ';
                              elseif (stripos($pkg, 'gon5') !== false || stripos($pkg, 'gon-5') !== false) $pkg_label = 'Gói GỌN 5 (12w)';
                              elseif (stripos($pkg, 'gon3') !== false || stripos($pkg, 'gon-3') !== false) $pkg_label = 'Gói GỌN 3 (8w)';
                              elseif (stripos($pkg, 'gon10') !== false || stripos($pkg, 'gon-10') !== false) $pkg_label = 'Gói GỌN 10 (24w)';
                              elseif (stripos($pkg, 'medical') !== false) $pkg_label = 'Gói MEDICAL';
                              elseif (stripos($pkg, 'keep') !== false) $pkg_label = 'Gói KEEP';
                          ?>
                          <tr>
                            <td style="text-align:center;">
                              <div class="d-flex align-items-center justify-content-center" style="display:flex;align-items:center;justify-content:center;gap:4px;">
                                <span><?php echo $i; ?></span>	
                                <span>	
                                  <input name="chk[]" type="checkbox" value="<?php echo $data['nid']; ?>"
                                    id="chkItems" class="checkbox" style="margin:0;"								   
                                    onclick="js_CheckItemClick(this, 'chkItems','chkItems');" />
                                </span>	
                              </div>
                            </td>
                            <td class="text-left">
                              <a href="javascript:void(0)" onclick="showBookingDetail(<?php echo htmlspecialchars(json_encode($data)); ?>);" style="font-weight:bold;color:#1ABB9C;">
                                <?php echo Fview_text($data['cfullname']); ?>
                              </a>
                            </td>  
                            <td class="text-left">
                              <a href="tel:<?php echo $data['cphone']; ?>"><?php echo $data['cphone']; ?></a>
                            </td>
                            <td class="text-left"><span class="badge badge-secondary" style="font-weight:normal;"><?php echo $pkg_label; ?></span></td>
                            <td class="text-left">
                              <?php if(!empty($data['fbmi']) || !empty($data['fweight'])): ?>
                                <span style="font-size:12px;">BMI: <strong><?php echo $data['fbmi']; ?></strong> | Nặng: <strong><?php echo $data['fweight']; ?>kg</strong> | Cao: <strong><?php echo $data['nheight']; ?>cm</strong></span>
                              <?php else: ?>
                                <small class="text-muted">Chưa có chỉ số</small>
                              <?php endif; ?>
                            </td>
                            <td style="text-align:center;white-space:nowrap;position:relative;">
                              <div class="btn-group">
                                <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding:2px 8px;font-size:11px;border-radius:3px;">
                                  <span class="<?php echo $status_class; ?>" style="font-size:11px;padding:2px 5px;margin-right:2px;"><?php echo $status_txt; ?></span> <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right" style="min-width:140px;padding:5px 0;margin-top:2px;border:1px solid #ccc;box-shadow:0 6px 12px rgba(0,0,0,0.175);text-align:left;">
                                  <li><a href="<?php echo base_url(); ?>index.php/do_booking_listview/f_set_status/<?php echo $nid; ?>/0" style="padding:5px 12px;font-size:12px;color:#333;display:block;"><span class="label label-warning" style="margin-right:5px;">Mới</span> Chưa xử lý</a></li>
                                  <li><a href="<?php echo base_url(); ?>index.php/do_booking_listview/f_set_status/<?php echo $nid; ?>/1" style="padding:5px 12px;font-size:12px;color:#333;display:block;"><span class="label label-info" style="margin-right:5px;">Liên hệ</span> Đã gọi điện</a></li>
                                  <li><a href="<?php echo base_url(); ?>index.php/do_booking_listview/f_set_status/<?php echo $nid; ?>/2" style="padding:5px 12px;font-size:12px;color:#333;display:block;"><span class="label label-primary" style="margin-right:5px;">Đã khám</span> Đã tư vấn 1:1</a></li>
                                  <li><a href="<?php echo base_url(); ?>index.php/do_booking_listview/f_set_status/<?php echo $nid; ?>/3" style="padding:5px 12px;font-size:12px;color:#333;display:block;"><span class="label label-success" style="margin-right:5px;">Ký HĐ</span> Đã chốt gói</a></li>
                                  <li role="separator" class="divider" style="margin:4px 0;height:1px;background:#e5e5e5;"></li>
                                  <li><a href="<?php echo base_url(); ?>index.php/do_booking_listview/f_set_status/<?php echo $nid; ?>/4" style="padding:5px 12px;font-size:12px;color:#d9534f;display:block;"><span class="label label-danger" style="margin-right:5px;">Đã hủy</span> Không nhu cầu</a></li>
                                </ul>
                              </div>
                            </td>															
                            <td style="text-align:center;font-size:12px;white-space:nowrap;"><?php echo !empty($data['ddate01']) ? date('d/m/Y H:i', strtotime($data['ddate01'])) : '--'; ?></td>
                            <td style="text-align:center;white-space:nowrap;">
                              <div style="display:inline-flex;align-items:center;gap:3px;">
                                <a href="javascript:void(0)" onclick="showBookingDetail(<?php echo htmlspecialchars(json_encode($data)); ?>);" class="btn btn-info btn-xs" style="padding:2px 6px;margin:0;font-size:11px;" title="Xem &amp; Chỉnh sửa"><i class="fa fa-pencil"></i></a>
                                <a href="<?php echo base_url().'index.php/do_booking_listview/f_delete_one/'.$nid; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa mục này?');" class="btn btn-danger btn-xs" style="padding:2px 6px;margin:0;font-size:11px;" title="Xóa"><i class="fa fa-trash"></i></a>
                              </div>
                            </td>
                          </tr>
                          <?php 
                              $i++;
                            } 
                          } else {
                          ?>
                          <tr>
                            <td colspan="8" style="text-align:center;padding:20px;color:#999;">Không có dữ liệu hiển thị</td>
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
                        
                        <td>
                          <div class="d-flex justify-content-end align-items-center">		
                            <?php if($txt_current_page > 1): ?>
                            <input class="btn btn-secondary btn-sm" name="btn_previous" type="button" value="<<" 
                              onclick="js_SetSubmitButtonClick(this.form,'btn_previous');"/>&nbsp;	
                            <?php endif; ?>
                            
                            <label class="mg0"><?php echo $txt_current_page . ' / ' . $txt_total_page; ?></label>&nbsp;
                            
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

<!-- MODAL CHI TIẾT KHÁCH HÀNG ĐẶT LỊCH -->
<div class="modal fade" id="modalBookingDetail" tabindex="-1" role="dialog" aria-labelledby="modalBookingDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="border-radius: 6px; overflow: hidden; box-shadow: 0 5px 25px rgba(0,0,0,0.2);">
      <div class="modal-header" style="position: relative; padding: 15px 20px; border-bottom: 1px solid #e9ecef; background: #fbfbfb;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 20px; top: 14px; font-size: 26px; color: #73879C; opacity: 0.8; background: none; border: none; outline: none; margin: 0; padding: 0; cursor: pointer;">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="modalBookingDetailLabel" style="font-size: 17px; font-weight: bold; color: #2A3F54; margin: 0; padding-right: 40px;">
          <i class="fa fa-user-md text-success" style="margin-right: 6px;"></i> Chi Tiết Khách Hàng Đặt Lịch &amp; Hồ Sơ Sức Khỏe
        </h4>
      </div>
      <div class="modal-body" id="modalBookingDetailBody" style="padding: 20px;">
        <!-- Content filled dynamically -->
      </div>
      <div class="modal-footer" style="padding: 10px 20px; background: #f8f9fa; border-top: 1px solid #e9ecef;">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" style="min-width: 80px;">Đóng</button>
      </div>
    </div>
  </div>
</div>

<script>
function showBookingDetail(data) {
  if (!data) return;
  var statusLabels = {
    0: '<span class="label label-warning" style="font-size:11px;padding:3px 8px;">Mới (Chưa xử lý)</span>',
    1: '<span class="label label-info" style="font-size:11px;padding:3px 8px;">Đã liên hệ tư vấn</span>',
    2: '<span class="label label-primary" style="font-size:11px;padding:3px 8px;">Đã khám trực tiếp</span>',
    3: '<span class="label label-success" style="font-size:11px;padding:3px 8px;">Đã ký hợp đồng</span>',
    4: '<span class="label label-danger" style="font-size:11px;padding:3px 8px;">Đã hủy</span>'
  };

  var pkgMap = {
    'FAST_TRACK': 'Hồ sơ tiền sử bệnh nhân (Fast Track)',
    'check': 'Khám CHECK Bác sĩ 1:1',
    'check-bac-si': 'Khám CHECK Bác sĩ 1:1',
    'gon5': 'Gói GỌN 5 (12 tuần - Cam kết giảm 5kg)',
    'gon-5': 'Gói GỌN 5 (12 tuần - Cam kết giảm 5kg)',
    'gon3': 'Gói GỌN 3 (8 tuần - Cam kết giảm 3kg)',
    'gon-3': 'Gói GỌN 3 (8 tuần - Cam kết giảm 3kg)',
    'gon10': 'Gói GỌN 10 (24 tuần - Giảm 10kg)',
    'gon-10': 'Gói GỌN 10 (24 tuần - Giảm 10kg)',
    'medical': 'Gói MEDICAL (Bệnh nền & Chuyển hóa)',
    'keep': 'Gói KEEP (Duy trì thể trạng)'
  };
  var pkgName = pkgMap[data.cpackage] || data.cpackage || 'Tư vấn chung';

  // Xử lý hiển thị BMR / TDEE
  var bmrText = '--';
  if (data.fbmr && data.fbmr > 100) {
    bmrText = Number(data.fbmr).toLocaleString('vi-VN') + ' kcal/ngày';
  } else if (data.cnote) {
    var mBmr = data.cnote.match(/BMR:\s*([\d\.,]+)/i);
    if (mBmr) bmrText = mBmr[1] + ' kcal/ngày';
  }

  var tdeeText = '--';
  if (data.ftdee && data.ftdee > 100) {
    tdeeText = Number(data.ftdee).toLocaleString('vi-VN') + ' kcal/ngày';
  } else if (data.cnote) {
    var mTdee = data.cnote.match(/TDEE:\s*([\d\.,]+)/i);
    if (mTdee) tdeeText = mTdee[1] + ' kcal/ngày';
  }

  var html = '<div class="row">' +
    '<div class="col-md-6 col-sm-12" style="margin-bottom: 15px;">' +
      '<div style="background: #fff; border: 1px solid #e0e0e0; border-top: 3px solid #1ABB9C; border-radius: 4px; padding: 15px;">' +
        '<h5 style="color: #1ABB9C; font-weight: bold; margin-top: 0; margin-bottom: 15px; font-size: 15px;"><i class="fa fa-user"></i> Thông tin khách hàng</h5>' +
        '<table class="table table-striped table-bordered" style="margin-bottom: 0; font-size: 13px;">' +
          '<tr><td style="width: 120px; font-weight: 600; color: #555;">Họ và tên:</td><td><strong>' + (data.cfullname || '--') + '</strong></td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Số điện thoại:</td><td><a href="tel:' + (data.cphone || '') + '" style="color: #d9534f; font-weight: bold; font-size: 15px;"><i class="fa fa-phone"></i> ' + (data.cphone || '--') + '</a></td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Email:</td><td>' + (data.cemail || '--') + '</td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Gói quan tâm:</td><td><span class="badge badge-info" style="font-size: 12px; font-weight: normal;">' + pkgName + '</span></td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Trạng thái:</td><td>' + (statusLabels[data.nstatus] || 'Mới') + '</td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Ngày đăng ký:</td><td>' + (data.ddate01 || '--') + '</td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Địa chỉ IP:</td><td><code style="font-size: 12px;">' + (data.cip || '--') + '</code></td></tr>' +
        '</table>' +
      '</div>' +
    '</div>' +
    '<div class="col-md-6 col-sm-12" style="margin-bottom: 15px;">' +
      '<div style="background: #fff; border: 1px solid #e0e0e0; border-top: 3px solid #3498db; border-radius: 4px; padding: 15px;">' +
        '<h5 style="color: #3498db; font-weight: bold; margin-top: 0; margin-bottom: 15px; font-size: 15px;"><i class="fa fa-heartbeat"></i> Chỉ số thể trạng & Mục tiêu</h5>' +
        '<table class="table table-striped table-bordered" style="margin-bottom: 0; font-size: 13px;">' +
          '<tr><td style="width: 140px; font-weight: 600; color: #555;">Chiều cao:</td><td><strong>' + (data.nheight ? data.nheight + ' cm' : '--') + '</strong></td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Cân nặng:</td><td><strong>' + (data.fweight ? data.fweight + ' kg' : '--') + '</strong></td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Chỉ số BMI:</td><td><span class="badge badge-warning" style="font-size: 13px; font-weight: bold;">' + (data.fbmi || '--') + '</span></td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">BMR (Năng lượng nghỉ):</td><td><strong>' + bmrText + '</strong></td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">TDEE (Tiêu thụ/ngày):</td><td><strong>' + tdeeText + '</strong></td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Mục tiêu mong muốn:</td><td>' + (data.cgoal || '--') + '</td></tr>' +
          '<tr><td style="font-weight: 600; color: #555;">Ghi chú / Thể trạng:</td><td style="color: #555; font-size: 12px; font-style: italic;">' + (data.cnote || 'Không có') + '</td></tr>' +
        '</table>' +
      '</div>' +
    '</div>' +
  '</div>';

  $('#modalBookingDetailBody').html(html);
  $('#modalBookingDetail').modal('show');
}
</script>
