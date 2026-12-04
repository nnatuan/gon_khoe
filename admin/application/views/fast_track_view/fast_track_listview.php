<!-- page content -->
<form name="frm_main" id="frm_main" method="post" action="<?php echo $link_page; ?>"> 
  <div class="right_col" role="main">
    <div class="">

      <!-- STATS SUMMARY CARDS: CHECK PLUS & PHÂN LOẠI 4 MÀU -->
      <div class="row" style="margin-bottom: 15px;">
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="tile-stats" style="padding: 12px 15px; margin-bottom: 10px; border-left: 4px solid #3498db; background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="icon" style="top: 10px; right: 15px; opacity: 0.25; color: #3498db;"><i class="fa fa-folder-open"></i></div>
            <div class="count" style="font-size: 26px; font-weight: bold; color: #3498db; margin: 0;"><?php echo isset($stat_total) ? $stat_total : 0; ?></div>
            <h3 style="font-size: 13px; color: #73879C; margin-top: 2px;">Tổng hồ sơ CHECK Plus</h3>
          </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="tile-stats" style="padding: 12px 15px; margin-bottom: 10px; border-left: 4px solid #d9534f; background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="icon" style="top: 10px; right: 15px; opacity: 0.25; color: #d9534f;"><i class="fa fa-exclamation-triangle"></i></div>
            <div class="count" style="font-size: 26px; font-weight: bold; color: #d9534f; margin: 0;"><?php echo isset($stat_urgent) ? $stat_urgent : 0; ?></div>
            <h3 style="font-size: 13px; color: #73879C; margin-top: 2px;">Khẩn cấp &amp; Cảnh báo (Đỏ / Cam)</h3>
          </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="tile-stats" style="padding: 12px 15px; margin-bottom: 10px; border-left: 4px solid #f0ad4e; background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="icon" style="top: 10px; right: 15px; opacity: 0.25; color: #f0ad4e;"><i class="fa fa-heartbeat"></i></div>
            <div class="count" style="font-size: 26px; font-weight: bold; color: #f0ad4e; margin: 0;"><?php echo isset($stat_yellow) ? $stat_yellow : 0; ?></div>
            <h3 style="font-size: 13px; color: #73879C; margin-top: 2px;">Cần đánh giá chuyển hóa (Vàng)</h3>
          </div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12">
          <div class="tile-stats" style="padding: 12px 15px; margin-bottom: 10px; border-left: 4px solid #1ABB9C; background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="icon" style="top: 10px; right: 15px; opacity: 0.25; color: #1ABB9C;"><i class="fa fa-check-circle"></i></div>
            <div class="count" style="font-size: 26px; font-weight: bold; color: #1ABB9C; margin: 0;"><?php echo isset($stat_green) ? $stat_green : 0; ?></div>
            <h3 style="font-size: 13px; color: #73879C; margin-top: 2px;">Nguy cơ thấp (Xanh) • Mới: <?php echo isset($stat_new) ? $stat_new : 0; ?></h3>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12 col-sm-12 ">
          <div class="x_panel">
            <div class="x_title">
              <h2><i class="fa fa-user-md text-success"></i> QUẢN LÝ HỒ SƠ SỨC KHỎE BỆNH NHÂN – GỌN KHỎE CHECK PLUS</h2>
              <ul class="nav navbar-right panel_toolbox">
                <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
              </ul>
              <div class="clearfix"></div>
            </div>
            <div class="x_content">
              <div class="row">
                <div class="col-sm-12">
                  <div class="card-box table-responsive">
                    <div class="top-filter" style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                      <div class="text-muted" style="font-size: 12.5px; text-align: left;">
                        <i class="fa fa-shield text-success"></i> Hồ sơ y tế chuẩn lâm sàng • Phân loại 4 màu nguy cơ &amp; Gợi ý gói phác đồ y khoa
                      </div>
                      <div style="text-align: right;">
                        <input name="btn_delete" type="button" class="btn btn-danger btn-sm" value="Xóa các mục đã chọn"  
                               onclick="js_CheckValidBeforeDeleteListview(this.form,'chkItems',
                                    '<?php echo $msg_confirm_before_delete; ?>' ,
                                    '<?php echo $msg_invalid_before_delete; ?>' )" />
                      </div>
                      <input type="hidden" name="hidden_button" id="hidden_button"/>	
                    </div>
                    <div class="mgb15" style="overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:6px;border:1px solid #e5e7eb;">
                      <table id="datatable-fasttrack" class="table table-striped table-bordered" style="width:100%;min-width:1280px;font-size:12px;margin-bottom:0;">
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
                            <th style="width:115px;min-width:115px;text-align:center;white-space:nowrap;">Phân loại</th>
                            <th style="width:140px;min-width:140px;white-space:nowrap;">Mã hồ sơ / Giờ gửi</th>
                            <th style="width:170px;min-width:170px;white-space:nowrap;">Bệnh nhân</th>
                            <th style="width:130px;min-width:130px;white-space:nowrap;">Thể trạng (BMI)</th>
                            <th style="min-width:200px;white-space:nowrap;">Cảnh báo &amp; Bệnh nền</th>
                            <th style="width:130px;min-width:130px;white-space:nowrap;">Gói gợi ý</th>
                            <th style="width:120px;min-width:120px;text-align:center;white-space:nowrap;">Trạng thái</th>
                            <th style="width:130px;min-width:130px;text-align:center;white-space:nowrap;">Thao tác</th>
                          </tr>
                        </thead>
                        <tbody>
                          <!-- HÀNG BỘ LỌC TÌM KIẾM -->
                          <tr class="filter" style="background: #edf2f7;">
                            <td style="text-align:center;">
                              <input name="btn_filter" type="button" class="btn btn-info btn-xs" value="<?php echo $btn_filter; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);" style="padding:4px 8px;"/>
                            </td>
                            <td>
                              <select name="cbof_triage_color" class="form-control input-sm" id="cbof_triage_color" style="font-size:11.5px;">
                                <option value="-1">-- Màu phân loại --</option>
                                <option value="RED" <?php if(isset($cbof_triage_color) && $cbof_triage_color==='RED') echo 'selected'; ?>>🔴 ĐỎ (Cấp cứu)</option>
                                <option value="ORANGE" <?php if(isset($cbof_triage_color) && $cbof_triage_color==='ORANGE') echo 'selected'; ?>>🟠 CAM (Thận trọng)</option>
                                <option value="YELLOW" <?php if(isset($cbof_triage_color) && $cbof_triage_color==='YELLOW') echo 'selected'; ?>>🟡 VÀNG (Chuyển hóa)</option>
                                <option value="GREEN" <?php if(isset($cbof_triage_color) && $cbof_triage_color==='GREEN') echo 'selected'; ?>>🟢 XANH (Nguy cơ thấp)</option>
                              </select>
                            </td>
                            <td>
                              <input name="txtf_cintake_id" type="text" class="form-control input-sm" value="<?php echo isset($txtf_cintake_id) ? $txtf_cintake_id : ''; ?>" id="txtf_cintake_id" placeholder="Mã GK-..."/>					
                            </td>
                            <td>
                              <input name="txtf_cfullname" type="text" class="form-control input-sm" value="<?php echo $txtf_cfullname; ?>" id="txtf_cfullname" placeholder="Tên / SĐT..." style="margin-bottom:2px;"/>					
                              <input name="txtf_cphone" type="text" class="form-control input-sm" value="<?php echo $txtf_cphone; ?>" id="txtf_cphone" placeholder="Số ĐT..."/>					
                            </td>
                            <td>&nbsp;</td>
                            <td>
                              <select name="cbof_condition" class="form-control input-sm" id="cbof_condition">
                                <option value="">-- Bệnh lý nền --</option>
                                <option value="Tiểu đường" <?php if(strpos($cbof_condition, 'Tiểu đường')!==false) echo 'selected'; ?>>Tiểu đường / Tiền tiểu đường</option>
                                <option value="huyết áp" <?php if(strpos($cbof_condition, 'huyết áp')!==false) echo 'selected'; ?>>Tăng huyết áp</option>
                                <option value="mỡ máu" <?php if(strpos($cbof_condition, 'mỡ máu')!==false) echo 'selected'; ?>>Mỡ máu / Gan nhiễm mỡ</option>
                                <option value="giáp" <?php if(strpos($cbof_condition, 'giáp')!==false) echo 'selected'; ?>>Bệnh tuyến giáp</option>
                                <option value="PCOS" <?php if(strpos($cbof_condition, 'PCOS')!==false) echo 'selected'; ?>>Buồng trứng đa nang (PCOS)</option>
                                <option value="tim mạch" <?php if(strpos($cbof_condition, 'tim mạch')!==false) echo 'selected'; ?>>Tim mạch / Đột quỵ</option>
                                <option value="dạ dày" <?php if(strpos($cbof_condition, 'dạ dày')!==false) echo 'selected'; ?>>Dạ dày / Trào ngược</option>
                                <option value="Gout" <?php if(strpos($cbof_condition, 'Gout')!==false) echo 'selected'; ?>>Bệnh Gout / Khớp</option>
                              </select>
                            </td>
                            <td>&nbsp;</td>
                            <td>
                              <select name="cbof_nstatus" class="form-control input-sm" id="cbof_nstatus">
                                <option value="-1">-- Trạng thái --</option>
                                <option value="0" <?php if($cbof_nstatus==='0') echo 'selected'; ?>>Mới</option>
                                <option value="1" <?php if($cbof_nstatus==='1') echo 'selected'; ?>>Đã liên hệ</option>
                                <option value="2" <?php if($cbof_nstatus==='2') echo 'selected'; ?>>Đã khám</option>
                                <option value="3" <?php if($cbof_nstatus==='3') echo 'selected'; ?>>Đã lên phác đồ</option>
                                <option value="4" <?php if($cbof_nstatus==='4') echo 'selected'; ?>>Đã hủy</option>
                              </select>
                            </td>
                            <td>&nbsp;</td>
                          </tr> 

                          <?php 
                          $i = 1 + ($txt_current_page - 1) * $txt_row_per_page;
                          if (!empty($data_view)) {
                            foreach($data_view as $data){
                              $nid = $data['nid'];
                              $status_txt = 'Mới tiếp nhận';
                              $status_class = 'label label-warning';
                              if ($data['nstatus'] == 1) { $status_txt = 'Đã liên hệ'; $status_class = 'label label-info'; }
                              elseif ($data['nstatus'] == 2) { $status_txt = 'Đã khám 1:1'; $status_class = 'label label-primary'; }
                              elseif ($data['nstatus'] == 3) { $status_txt = 'Đã lên phác đồ'; $status_class = 'label label-success'; }
                              elseif ($data['nstatus'] == 4) { $status_txt = 'Đã hủy'; $status_class = 'label label-danger'; }

                              // Phân loại 4 màu Badge
                              $triage_color = !empty($data['ctriage_color']) ? strtoupper(trim($data['ctriage_color'])) : 'GREEN';
                              $triage_badge = '<span class="badge" style="background:#10b981;color:#fff;padding:4px 8px;font-size:11px;">🟢 XANH</span>';
                              if ($triage_color === 'RED') {
                                $triage_badge = '<span class="badge" style="background:#ef4444;color:#fff;padding:4px 8px;font-size:11px;box-shadow:0 0 6px rgba(239,68,68,0.5);">🔴 ĐỎ KHẨN</span>';
                              } elseif ($triage_color === 'ORANGE') {
                                $triage_badge = '<span class="badge" style="background:#f97316;color:#fff;padding:4px 8px;font-size:11px;">🟠 CAM NGUY CƠ</span>';
                              } elseif ($triage_color === 'YELLOW') {
                                $triage_badge = '<span class="badge" style="background:#f59e0b;color:#fff;padding:4px 8px;font-size:11px;">🟡 VÀNG CH.HÓA</span>';
                              }

                              // Phân tích BMI & Nhãn thể trạng
                              $bmi = !empty($data['fbmi']) ? floatval($data['fbmi']) : 0;
                              $bmi_badge = '<span class="badge" style="background:#bbb;">--</span>';
                              if ($bmi > 0) {
                                if ($bmi < 18.5) {
                                  $bmi_badge = '<span class="badge" style="background:#f0ad4e;">BMI ' . $bmi . '</span>';
                                } elseif ($bmi < 23) {
                                  $bmi_badge = '<span class="badge" style="background:#5cb85c;">BMI ' . $bmi . '</span>';
                                } elseif ($bmi < 25) {
                                  $bmi_badge = '<span class="badge" style="background:#ec971f;">BMI ' . $bmi . '</span>';
                                } elseif ($bmi < 30) {
                                  $bmi_badge = '<span class="badge" style="background:#d9534f;">BMI ' . $bmi . '</span>';
                                } else {
                                  $bmi_badge = '<span class="badge" style="background:#c9302c;">BMI ' . $bmi . ' (Béo phì)</span>';
                                }
                              }

                              // Mã hồ sơ intake_id
                              $intake_id = !empty($data['cintake_id']) ? $data['cintake_id'] : ('GK-OLD-' . str_pad($nid, 5, '0', STR_PAD_LEFT));

                              // Thông tin giới tính, năm sinh
                              $gender_txt = !empty($data['cgender']) ? $data['cgender'] : '';
                              $birth_txt = !empty($data['nbirth_year']) ? $data['nbirth_year'] : '';

                              // Dấu hiệu cảnh báo cấp cứu
                              $has_warning = !empty($data['cwarning_signs']) && strpos($data['cwarning_signs'], 'Không có') === false;

                              // Gói gợi ý
                              $pkgs_txt = !empty($data['crecommended_pkgs']) ? $data['crecommended_pkgs'] : (!empty($data['cgoals']) ? $data['cgoals'] : '--');
                          ?>
                          <tr id="row-ft-<?php echo $nid; ?>">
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
                            <td style="text-align:center;white-space:nowrap;">
                              <?php echo $triage_badge; ?>
                              <?php if(!empty($data['cdoctor_note'])): ?>
                                <div style="margin-top:3px;"><span class="label label-default" style="font-size:10px;" title="Đã có ghi chú Bác sĩ"><i class="fa fa-commenting-o"></i> Có note</span></div>
                              <?php endif; ?>
                            </td>
                            <td class="text-left" style="font-size:11.5px;">
                              <strong style="color:#0E3B54;font-family:monospace;"><?php echo htmlspecialchars($intake_id); ?></strong>
                              <div style="color:#888;font-size:11px;margin-top:2px;">
                                <i class="fa fa-clock-o"></i> <?php echo !empty($data['ddate01']) ? date('d/m/Y H:i', strtotime($data['ddate01'])) : '--'; ?>
                              </div>
                            </td>
                            <td class="text-left">
                              <a href="javascript:void(0)" onclick="showFastTrackDetail(<?php echo htmlspecialchars(json_encode($data)); ?>);" style="font-weight:bold;color:#0E3B54;font-size:13px;display:block;">
                                <i class="fa fa-user-circle text-success"></i> <?php echo Fview_text($data['cfullname']); ?>
                              </a>
                              <div style="margin-top:2px;">
                                <a href="tel:<?php echo $data['cphone']; ?>" style="font-weight:bold;color:#d9534f;font-size:12px;">
                                  <i class="fa fa-phone"></i> <?php echo $data['cphone']; ?>
                                </a>
                                <small class="text-muted" style="display:inline-block;margin-left:4px;">
                                  (<?php echo !empty($gender_txt) ? $gender_txt : '--'; ?><?php echo !empty($birth_txt) ? (', ' . $birth_txt) : ''; ?>)
                                </small>
                              </div>
                            </td>  
                            <td class="text-left">
                              <div style="line-height:1.3;">
                                <?php echo $bmi_badge; ?>
                                <div style="font-size:11px;color:#666;margin-top:2px;">
                                  <?php if (!empty($data['nheight']) || !empty($data['fweight'])): ?>
                                    <?php echo $data['nheight']; ?>cm / <?php echo $data['fweight']; ?>kg
                                  <?php endif; ?>
                                  <?php if (!empty($data['nwaist'])): ?>
                                    | Eo: <strong><?php echo $data['nwaist']; ?>cm</strong>
                                  <?php endif; ?>
                                </div>
                              </div>
                            </td>
                            <td class="text-left" style="font-size:11.5px;max-width:220px;">
                              <?php if($has_warning): ?>
                                <div style="color:#b91c1c;background:#fee2e2;padding:2px 6px;border-radius:3px;font-weight:bold;margin-bottom:3px;font-size:11px;">
                                  <i class="fa fa-exclamation-circle"></i> CẢNH BÁO: <?php echo htmlspecialchars($data['cwarning_signs']); ?>
                                </div>
                              <?php endif; ?>
                              <span style="display:inline-block;line-height:1.3;color:#333;">
                                <?php echo !empty($data['cconditions']) ? htmlspecialchars($data['cconditions']) : '<span class="text-muted">Không có bệnh nền</span>'; ?>
                              </span>
                            </td>
                            <td class="text-left" style="font-size:11px;">
                              <span class="badge badge-secondary" style="font-weight:normal;background:#f0f3f6;color:#0E3B54;border:1px solid #d1d5db;white-space:normal;text-align:left;display:block;line-height:1.3;padding:4px 6px;">
                                <?php echo htmlspecialchars($pkgs_txt); ?>
                              </span>
                            </td>
                            <td style="text-align:center;white-space:nowrap;position:relative;">
                              <div class="btn-group">
                                <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding:2px 8px;font-size:11px;border-radius:3px;">
                                  <span class="<?php echo $status_class; ?>" id="status-badge-<?php echo $nid; ?>" style="font-size:11px;padding:2px 5px;margin-right:2px;"><?php echo $status_txt; ?></span> <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right" style="min-width:150px;padding:5px 0;margin-top:2px;border:1px solid #ccc;box-shadow:0 6px 12px rgba(0,0,0,0.175);text-align:left;">
                                  <li><a href="<?php echo base_url(); ?>index.php/do_fast_track_listview/f_set_status/<?php echo $nid; ?>/0" style="padding:5px 12px;font-size:12px;color:#333;display:block;"><span class="label label-warning" style="margin-right:5px;">Mới</span> Mới tiếp nhận</a></li>
                                  <li><a href="<?php echo base_url(); ?>index.php/do_fast_track_listview/f_set_status/<?php echo $nid; ?>/1" style="padding:5px 12px;font-size:12px;color:#333;display:block;"><span class="label label-info" style="margin-right:5px;">Liên hệ</span> Đã gọi điện</a></li>
                                  <li><a href="<?php echo base_url(); ?>index.php/do_fast_track_listview/f_set_status/<?php echo $nid; ?>/2" style="padding:5px 12px;font-size:12px;color:#333;display:block;"><span class="label label-primary" style="margin-right:5px;">Đã khám</span> Bác sĩ khám 1:1</a></li>
                                  <li><a href="<?php echo base_url(); ?>index.php/do_fast_track_listview/f_set_status/<?php echo $nid; ?>/3" style="padding:5px 12px;font-size:12px;color:#333;display:block;"><span class="label label-success" style="margin-right:5px;">Phác đồ</span> Đã lên phác đồ</a></li>
                                  <li role="separator" class="divider" style="margin:4px 0;height:1px;background:#e5e5e5;"></li>
                                  <li><a href="<?php echo base_url(); ?>index.php/do_fast_track_listview/f_set_status/<?php echo $nid; ?>/4" style="padding:5px 12px;font-size:12px;color:#d9534f;display:block;"><span class="label label-danger" style="margin-right:5px;">Đã hủy</span> Không liên lạc được / Hủy</a></li>
                                </ul>
                              </div>
                            </td>															
                            <td style="text-align:center;white-space:nowrap;">
                              <div style="display:inline-flex;align-items:center;gap:3px;">
                                <a href="javascript:void(0)" onclick="showFastTrackDetail(<?php echo htmlspecialchars(json_encode($data)); ?>);" class="btn btn-primary btn-xs" style="padding:2px 8px;margin:0;font-size:11px;font-weight:600;" title="Xem &amp; Thẩm định y khoa"><i class="fa fa-user-md"></i> Xem &amp; Duyệt</a>
                                <a href="<?php echo base_url().'index.php/do_fast_track_listview/f_delete_one/'.$nid; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa hồ sơ CHECK Plus này?');" class="btn btn-danger btn-xs" style="padding:2px 6px;margin:0;font-size:11px;" title="Xóa"><i class="fa fa-trash"></i></a>
                              </div>
                            </td>
                          </tr>
                          <?php 
                              $i++;
                            } 
                          } else {
                          ?>
                          <tr>
                            <td colspan="9" style="text-align:center;padding:25px;color:#999;font-size:14px;">
                              <i class="fa fa-folder-open-o" style="font-size:24px;display:block;margin-bottom:6px;"></i>
                              Chưa có hồ sơ CHECK Plus nào phù hợp với bộ lọc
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

<!-- MODAL XEM CHI TIẾT & THẨM ĐỊNH BÁC SĨ (CHECK PLUS) -->
<div class="modal fade" id="modalFastTrackDetail" tabindex="-1" role="dialog" aria-labelledby="modalFastTrackDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 880px;">
    <div class="modal-content" style="border-radius: 8px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); border: none;">
      
      <!-- MODAL HEADER -->
      <div class="modal-header" style="position: relative; padding: 16px 22px; background: linear-gradient(135deg, #0E3B54 0%, #1A5477 100%); color: #fff;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 20px; top: 15px; font-size: 26px; color: #fff; opacity: 0.85; background: none; border: none; outline: none; margin: 0; padding: 0; cursor: pointer;">
          <span aria-hidden="true">&times;</span>
        </button>
        <div style="display:flex; align-items:center; gap:12px;">
          <div style="width:42px;height:42px;border-radius:10px;background:#A2CF27;color:#0E3B54;display:grid;place-items:center;font-size:22px;font-weight:bold;">
            <i class="fa fa-user-md"></i>
          </div>
          <div>
            <h4 class="modal-title" id="modalFastTrackDetailLabel" style="font-size: 18px; font-weight: bold; margin: 0; color: #fff;">
              HỒ SƠ SỨC KHỎE BỆNH NHÂN – GỌN KHỎE CHECK PLUS
            </h4>
            <div style="font-size: 12px; color: #c0d9e8; margin-top: 2px;" id="modalIntakeHeaderSub">
              Bảo mật y tế 1:1 • Hồ sơ tiền sử lâm sàng &amp; Thẩm định Bác sĩ
            </div>
          </div>
        </div>
      </div>

      <!-- MODAL BODY -->
      <div class="modal-body" id="modalFastTrackDetailBody" style="padding: 22px; background: #f8fafc; max-height: 80vh; overflow-y: auto;">
        <!-- Nội dung sinh tự động qua JS -->
      </div>

      <!-- MODAL FOOTER -->
      <div class="modal-footer" style="padding: 12px 22px; background: #f0f3f6; border-top: 1px solid #e1e4e8; display:flex; justify-content:space-between; align-items:center;">
        <div>
          <button type="button" class="btn btn-default btn-sm" onclick="printFastTrackRecord()" style="border-radius:4px;">
            <i class="fa fa-print"></i> In bệnh án
          </button>
        </div>
        <div>
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" style="min-width: 85px; border-radius:4px;">Đóng</button>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
var currentFastTrackRecord = null;

function showFastTrackDetail(data) {
  if (!data) return;
  currentFastTrackRecord = data;

  var statusMap = {
    0: '<span class="label label-warning" style="font-size:12px;padding:3px 10px;">Mới tiếp nhận</span>',
    1: '<span class="label label-info" style="font-size:12px;padding:3px 10px;">Đã gọi điện tư vấn</span>',
    2: '<span class="label label-primary" style="font-size:12px;padding:3px 10px;">Đã khám trực tiếp 1:1</span>',
    3: '<span class="label label-success" style="font-size:12px;padding:3px 10px;">Đã lên phác đồ điều trị</span>',
    4: '<span class="label label-danger" style="font-size:12px;padding:3px 10px;">Đã hủy</span>'
  };

  // Cố gắng parse các trường JSON nếu có
  var patientEntered = null;
  var calculated = null;
  if (data.cpatient_entered_json) {
    try { patientEntered = JSON.parse(data.cpatient_entered_json); } catch(e){}
  }
  if (data.ccalculated_json) {
    try { calculated = JSON.parse(data.ccalculated_json); } catch(e){}
  }

  // Thông tin cơ bản
  var pIntakeId = data.cintake_id || ('GK-OLD-' + ('00000' + data.nid).slice(-5));
  var pName = data.cfullname || (patientEntered ? patientEntered.fullname : '--');
  var pPhone = data.cphone || (patientEntered ? patientEntered.phone : '--');
  var pGender = data.cgender || (patientEntered ? patientEntered.gender : '--');
  var pBirthYear = data.nbirth_year || (patientEntered ? patientEntered.birth_year : '');
  var pAge = pBirthYear ? (new Date().getFullYear() - parseInt(pBirthYear)) : '';
  var pHeight = (data.nheight ? data.nheight : (patientEntered ? patientEntered.height : '')) || '--';
  var pWeight = (data.fweight ? data.fweight : (patientEntered ? patientEntered.weight : '')) || '--';
  var pBmi = (data.fbmi ? data.fbmi : (calculated ? calculated.bmi : (patientEntered ? patientEntered.bmi : ''))) || '--';
  var pWaist = data.nwaist || (patientEntered ? patientEntered.waist : '') || '--';
  var pLossTarget = data.floss_target || (patientEntered ? patientEntered.loss_target : '') || '--';
  
  // Phân loại 4 màu
  var triageColor = (data.ctriage_color || (calculated ? calculated.triage_color : 'GREEN')).toUpperCase();
  var triageReasons = data.ctriage_reasons || (calculated ? calculated.triage_reasons : 'Chưa có phân tích');
  var recPkgs = data.crecommended_pkgs || (calculated ? calculated.recommended_packages : 'Chưa gợi ý');

  // Dấu hiệu cảnh báo
  var pWarning = data.cwarning_signs || (patientEntered ? patientEntered.warning_signs : '');
  var hasWarning = pWarning && pWarning.indexOf('Không có') === -1;

  // Bệnh lý & Gia đình
  var pConditions = data.cconditions || (patientEntered ? patientEntered.conditions : '');
  var pConditionsOther = data.cconditions_other || (patientEntered ? patientEntered.conditions_other : '');
  var pFamilyHistory = data.cfamily_history || (patientEntered ? patientEntered.family_history : '');

  // Thuốc & Dị ứng & Phương pháp trước đây
  var pMeds = data.cmedications || (patientEntered ? patientEntered.medications : '');
  var pAllergies = data.callergies || (patientEntered ? patientEntered.allergies : '');
  var pPrevTreatments = data.cprevious_treatments || (patientEntered ? patientEntered.previous_treatments : '');

  // Lối sống & Xét nghiệm
  var pLifestyle = data.clifestyle_json || (patientEntered ? patientEntered.lifestyle : '');
  if (typeof pLifestyle === 'object' && pLifestyle !== null) {
    pLifestyle = JSON.stringify(pLifestyle);
  }
  var pLabResults = data.clab_results || (patientEntered ? patientEntered.lab_results : '');
  var pLabDate = data.dlab_date || (patientEntered ? patientEntered.lab_date : '');

  // Mục tiêu & Khó khăn & Ghi chú BN
  var pGoals = data.cgoals || (patientEntered ? patientEntered.goals : '');
  var pObstacle = data.cobstacle || (patientEntered ? patientEntered.obstacle : '');
  var pNote = data.cnote || (patientEntered ? patientEntered.note : '');
  var pDoctorNote = data.cdoctor_note || '';

  // Banner phân loại màu
  var triageBannerBg = '#ecfdf5';
  var triageBannerBorder = '#10b981';
  var triageBannerColor = '#065f46';
  var triageTitle = '🟢 PHÂN LOẠI MỨC GREEN (NGUY CƠ THẤP / ĐỦ ĐIỀU KIỆN)';
  if (triageColor === 'RED') {
    triageBannerBg = '#fef2f2';
    triageBannerBorder = '#ef4444';
    triageBannerColor = '#991b1b';
    triageTitle = '🔴 PHÂN LOẠI MỨC RED (NGUY CƠ KHẨN CẤP / CẦN CẤP CỨU HOẶC CHUYỂN VIỆN)';
  } else if (triageColor === 'ORANGE') {
    triageBannerBg = '#fff7ed';
    triageBannerBorder = '#f97316';
    triageBannerColor = '#9a3412';
    triageTitle = '🟠 PHÂN LOẠI MỨC ORANGE (NGUY CƠ CAO / CẦN BÁC SĨ KHÁM 1:1)';
  } else if (triageColor === 'YELLOW') {
    triageBannerBg = '#fffbeb';
    triageBannerBorder = '#f59e0b';
    triageBannerColor = '#92400e';
    triageTitle = '🟡 PHÂN LOẠI MỨC YELLOW (CẦN ĐÁNH GIÁ CHUYỂN HÓA & XÉT NGHIỆM)';
  }

  // Đánh giá BMI
  var bmiVal = parseFloat(pBmi);
  var bmiText = 'Chưa xác định';
  var bmiClass = 'badge-warning';
  if (bmiVal > 0) {
    if (bmiVal < 18.5) { bmiText = 'Thiếu cân (< 18.5)'; bmiClass = 'badge-warning'; }
    else if (bmiVal < 23) { bmiText = 'Bình thường (18.5 - 22.9)'; bmiClass = 'badge-success'; }
    else if (bmiVal < 25) { bmiText = 'Tiền thừa cân (23 - 24.9)'; bmiClass = 'badge-warning'; }
    else if (bmiVal < 30) { bmiText = 'Thừa cân độ 1 (25 - 29.9)'; bmiClass = 'badge-danger'; }
    else { bmiText = 'Béo phì độ 2+ (≥ 30)'; bmiClass = 'badge-danger'; }
  }

  var html = '<div id="printableRecord">' +
    '<!-- BANNER PHÂN LOẠI LÂM SÀNG -->' +
    '<div style="background:' + triageBannerBg + ';border:2px solid ' + triageBannerBorder + ';border-radius:8px;padding:14px 18px;margin-bottom:18px;">' +
      '<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">' +
        '<div style="font-size:15px;font-weight:bold;color:' + triageBannerColor + ';">' +
          triageTitle +
        '</div>' +
        '<div style="font-size:12.5px;background:#fff;padding:3px 10px;border-radius:12px;font-weight:bold;border:1px solid ' + triageBannerBorder + ';color:' + triageBannerColor + ';">' +
          'Mã hồ sơ: ' + pIntakeId +
        '</div>' +
      '</div>' +
      '<div style="font-size:13px;color:' + triageBannerColor + ';margin-top:6px;line-height:1.4;">' +
        '<strong>Lý do phân loại:</strong> ' + (triageReasons || 'Theo quy tắc sàng lọc y học chuyển hóa') +
      '</div>' +
      '<div style="font-size:13px;color:#0E3B54;margin-top:6px;background:#fff;padding:8px 12px;border-radius:6px;border:1px dashed ' + triageBannerBorder + ';">' +
        '<strong>Gói dịch vụ gợi ý định hướng:</strong> <span style="font-weight:600;color:#10b981;">' + recPkgs + '</span>' +
      '</div>' +
    '</div>' +

    '<!-- CẢNH BÁO CẤP CỨU NẾU CÓ -->' +
    (hasWarning ? (
      '<div style="background:#fef2f2;border:2px solid #ef4444;border-radius:8px;padding:12px 16px;margin-bottom:18px;color:#991b1b;">' +
        '<div style="font-size:14px;font-weight:bold;"><i class="fa fa-exclamation-triangle"></i> CẢNH BÁO DẤU HIỆU NGUY CƠ CAO / CẤP CỨU:</div>' +
        '<div style="font-size:13.5px;font-weight:600;margin-top:4px;">' + pWarning + '</div>' +
        '<div style="font-size:12px;margin-top:4px;color:#b91c1c;">* Khuyến cáo: Bác sĩ cần liên hệ ngay để hướng dẫn bệnh nhân tới cơ sở y tế gần nhất hoặc kiểm tra loại trừ trước khi nhận vào phác đồ.</div>' +
      '</div>'
    ) : '') +

    '<!-- PHẦN 1: THÔNG TIN CƠ BẢN & THỂ TRẠNG -->' +
    '<div class="row" style="margin-bottom: 16px;">' +
      '<div class="col-md-7 col-sm-12">' +
        '<div style="background:#fff;border:1px solid #e2e8f0;border-left:4px solid #1ABB9C;border-radius:6px;padding:14px 16px;box-shadow:0 1px 3px rgba(0,0,0,0.05);height:100%;">' +
          '<h5 style="margin-top:0;margin-bottom:10px;font-weight:bold;color:#0E3B54;font-size:14px;"><i class="fa fa-id-card-o text-success"></i> 1. Thông tin bệnh nhân &amp; Liên hệ</h5>' +
          '<table class="table table-sm table-borderless" style="margin-bottom:0;font-size:12.5px;">' +
            '<tr><td style="width:110px;color:#64748b;font-weight:600;">Họ và tên:</td><td><strong style="font-size:15px;color:#0E3B54;">' + pName + '</strong></td></tr>' +
            '<tr><td style="color:#64748b;font-weight:600;">Số điện thoại:</td><td><a href="tel:' + pPhone + '" style="font-size:15px;font-weight:bold;color:#d9534f;"><i class="fa fa-phone"></i> ' + pPhone + '</a></td></tr>' +
            '<tr><td style="color:#64748b;font-weight:600;">Giới tính / Tuổi:</td><td><strong>' + pGender + '</strong>' + (pBirthYear ? (' • Năm sinh: <strong>' + pBirthYear + '</strong> (' + pAge + ' tuổi)') : '') + '</td></tr>' +
            '<tr><td style="color:#64748b;font-weight:600;">Ngày giờ gửi:</td><td><i class="fa fa-calendar-check-o text-muted"></i> ' + (data.ddate01 || '--') + '</td></tr>' +
          '</table>' +
        '</div>' +
      '</div>' +
      '<div class="col-md-5 col-sm-12">' +
        '<div style="background:#fff;border:1px solid #e2e8f0;border-left:4px solid #3498db;border-radius:6px;padding:14px 16px;box-shadow:0 1px 3px rgba(0,0,0,0.05);height:100%;">' +
          '<h5 style="margin-top:0;margin-bottom:10px;font-weight:bold;color:#0E3B54;font-size:14px;"><i class="fa fa-heartbeat text-info"></i> Chỉ số thể trạng &amp; Thừa cân</h5>' +
          '<div style="text-align:center;padding:6px 0;background:#f8fafc;border-radius:6px;margin-bottom:8px;">' +
            '<div style="font-size:11px;color:#64748b;text-transform:uppercase;font-weight:bold;">Chỉ số BMI định hướng</div>' +
            '<div style="font-size:28px;font-weight:900;color:#0E3B54;line-height:1.2;">' + pBmi + '</div>' +
            '<span class="badge ' + bmiClass + '" style="font-size:11px;padding:2px 8px;">' + bmiText + '</span>' +
          '</div>' +
          '<div style="display:flex;justify-content:space-around;font-size:12px;color:#475569;border-top:1px dashed #e2e8f0;padding-top:6px;">' +
            '<div>Cao: <strong>' + pHeight + 'cm</strong></div>' +
            '<div>Nặng: <strong>' + pWeight + 'kg</strong></div>' +
            '<div>Vòng eo: <strong>' + pWaist + (pWaist !== '--' ? 'cm' : '') + '</strong></div>' +
          '</div>' +
          (pLossTarget !== '--' ? '<div style="text-align:center;font-size:11.5px;color:#0E3B54;margin-top:4px;">Mục tiêu giảm: <strong>' + pLossTarget + ' kg</strong></div>' : '') +
        '</div>' +
      '</div>' +
    '</div>' +

    '<!-- PHẦN 2: TIỀN SỬ BỆNH LÝ & GIA ĐÌNH -->' +
    '<div style="background:#fff;border:1px solid #e2e8f0;border-left:4px solid #f59e0b;border-radius:6px;padding:14px 16px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,0.05);">' +
      '<h5 style="margin-top:0;margin-bottom:8px;font-weight:bold;color:#0E3B54;font-size:14px;"><i class="fa fa-stethoscope text-warning"></i> 2. Tiền sử bệnh lý nền &amp; Gia đình</h5>' +
      '<div style="font-size:13px;line-height:1.5;color:#333;">' +
        '<strong>Các bệnh lý nền đã ghi nhận:</strong> ' + (pConditions ? ('<span style="color:#d9534f;font-weight:600;">' + pConditions + '</span>') : '<span class="text-muted">Không có bệnh lý nền</span>') +
        (pConditionsOther ? (' (Khác: <em>' + pConditionsOther + '</em>)') : '') +
      '</div>' +
      (pFamilyHistory ? (
        '<div style="font-size:12.5px;color:#64748b;margin-top:6px;border-top:1px dashed #f1f5f9;padding-top:6px;">' +
          '<strong>Tiền sử gia đình (Tiểu đường, béo phì, tim mạch...):</strong> ' + pFamilyHistory +
        '</div>'
      ) : '') +
    '</div>' +

    '<!-- PHẦN 3: THUỐC, DỊ ỨNG & ĐIỀU TRỊ TRƯỚC ĐÂY -->' +
    '<div class="row" style="margin-bottom: 16px;">' +
      '<div class="col-md-6 col-sm-12">' +
        '<div style="background:#fff;border:1px solid #e2e8f0;border-left:4px solid #06b6d4;border-radius:6px;padding:12px 14px;box-shadow:0 1px 3px rgba(0,0,0,0.05);height:100%;">' +
          '<h5 style="margin-top:0;margin-bottom:6px;font-weight:bold;color:#0E3B54;font-size:13.5px;"><i class="fa fa-medkit text-info"></i> Thuốc / TPCN đang điều trị</h5>' +
          '<div style="font-size:12.5px;color:#334155;background:#f0f9ff;border:1px solid #bae6fd;padding:8px 10px;border-radius:4px;line-height:1.4;">' +
            (pMeds ? pMeds : '<span class="text-muted">Không sử dụng thuốc thường xuyên</span>') +
          '</div>' +
        '</div>' +
      '</div>' +
      '<div class="col-md-6 col-sm-12">' +
        '<div style="background:#fff;border:1px solid #e2e8f0;border-left:4px solid #ef4444;border-radius:6px;padding:12px 14px;box-shadow:0 1px 3px rgba(0,0,0,0.05);height:100%;">' +
          '<h5 style="margin-top:0;margin-bottom:6px;font-weight:bold;color:#b91c1c;font-size:13.5px;"><i class="fa fa-exclamation-triangle text-danger"></i> Tiền sử dị ứng (Thuốc &amp; Thực phẩm)</h5>' +
          '<div style="font-size:12.5px;color:#7f1d1d;background:#fef2f2;border:1px solid #fecaca;padding:8px 10px;border-radius:4px;line-height:1.4;">' +
            (pAllergies ? ('<strong>' + pAllergies + '</strong>') : '<span class="text-muted">Không có tiền sử dị ứng thuốc/thực phẩm</span>') +
          '</div>' +
        '</div>' +
      '</div>' +
    '</div>' +

    '<!-- PHẦN 4: LỐI SỐNG, XÉT NGHIỆM & PHƯƠNG PHÁP TỪNG ÁP DỤNG -->' +
    '<div style="background:#fff;border:1px solid #e2e8f0;border-left:4px solid #8b5cf6;border-radius:6px;padding:14px 16px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,0.05);">' +
      '<h5 style="margin-top:0;margin-bottom:8px;font-weight:bold;color:#0E3B54;font-size:14px;"><i class="fa fa-flask" style="color:#8b5cf6;"></i> 4. Lối sống, Xét nghiệm &amp; Phương pháp giảm cân trước đây</h5>' +
      '<table class="table table-sm table-bordered" style="margin-bottom:0;font-size:12.5px;">' +
        '<tr><td style="width:200px;background:#f8fafc;font-weight:600;color:#475569;">Đã từng giảm cân bằng cách:</td><td>' + (pPrevTreatments || '<span class="text-muted">Chưa ghi nhận</span>') + '</td></tr>' +
        '<tr><td style="background:#f8fafc;font-weight:600;color:#475569;">Lối sống &amp; Vận động / Rượu bia:</td><td>' + (pLifestyle || '<span class="text-muted">Bình thường</span>') + '</td></tr>' +
        '<tr><td style="background:#f8fafc;font-weight:600;color:#475569;">Kết quả xét nghiệm gần đây:</td><td>' + (pLabResults ? ('<strong>' + pLabResults + '</strong>' + (pLabDate ? (' (Ngày: ' + pLabDate + ')') : '')) : '<span class="text-muted">Chưa có kết quả gần đây</span>') + '</td></tr>' +
        '<tr><td style="background:#f8fafc;font-weight:600;color:#475569;">Khó khăn lớn nhất khi giảm cân:</td><td>' + (pObstacle ? ('<span style="color:#d9534f;">' + pObstacle + '</span>') : '<span class="text-muted">Chưa ghi nhận</span>') + '</td></tr>' +
        '<tr><td style="background:#f8fafc;font-weight:600;color:#475569;">Lời nhắn / Câu hỏi cho Bác sĩ:</td><td>' + (pNote ? ('<em style="color:#0E3B54;">' + pNote + '</em>') : '<span class="text-muted">Không có</span>') + '</td></tr>' +
      '</table>' +
    '</div>' +

    '<!-- PHẦN 5: KHU VỰC THẨM ĐỊNH & GHI CHÚ BÁC SĨ (CLINICAL ACTION WORKSPACE) -->' +
    '<div style="background:#f0fdf4;border:2px solid #16a34a;border-radius:8px;padding:16px 18px;margin-bottom:12px;">' +
      '<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">' +
        '<h5 style="margin:0;font-weight:bold;color:#166534;font-size:15px;"><i class="fa fa-user-md"></i> KHU VỰC THẨM ĐỊNH LÂM SÀNG CỦA BÁC SĨ / CARE ADVISOR</h5>' +
        '<div id="ajaxDoctorNoteStatus" style="font-size:12px;"></div>' +
      '</div>' +
      '<div class="row">' +
        '<div class="col-md-8 col-sm-12">' +
          '<label style="font-size:12.5px;color:#166534;font-weight:bold;display:block;margin-bottom:4px;">Nhận định lâm sàng / Ghi chú nội bộ Bác sĩ:</label>' +
          '<textarea id="modal_doctor_note" class="form-control" rows="3" placeholder="Nhập ghi chú tình trạng bệnh nhân, kết quả tư vấn, chỉ định xét nghiệm hoặc phác đồ..." style="font-size:13px;border-radius:4px;border:1px solid #86efac;">' + pDoctorNote + '</textarea>' +
        '</div>' +
        '<div class="col-md-4 col-sm-12">' +
          '<label style="font-size:12.5px;color:#166534;font-weight:bold;display:block;margin-bottom:4px;">Cập nhật trạng thái hồ sơ:</label>' +
          '<select id="modal_doctor_status" class="form-control" style="font-size:12.5px;margin-bottom:10px;border-radius:4px;border:1px solid #86efac;">' +
            '<option value="0"' + (data.nstatus == 0 ? ' selected' : '') + '>0. Mới tiếp nhận (Chưa gọi)</option>' +
            '<option value="1"' + (data.nstatus == 1 ? ' selected' : '') + '>1. Đã gọi điện tư vấn</option>' +
            '<option value="2"' + (data.nstatus == 2 ? ' selected' : '') + '>2. Bác sĩ khám trực tiếp 1:1</option>' +
            '<option value="3"' + (data.nstatus == 3 ? ' selected' : '') + '>3. Đã lên phác đồ điều trị</option>' +
            '<option value="4"' + (data.nstatus == 4 ? ' selected' : '') + '>4. Đã hủy / Không liên lạc được</option>' +
          '</select>' +
          '<button type="button" class="btn btn-success btn-block" onclick="saveDoctorNoteAjax(' + data.nid + ')" style="font-weight:bold;border-radius:4px;padding:7px 12px;background:#16a34a;border:none;">' +
            '<i class="fa fa-floppy-o"></i> Lưu Ghi Chú &amp; Cập Nhật' +
          '</button>' +
        '</div>' +
      '</div>' +
    '</div>' +

  '</div>';

  $('#modalFastTrackDetailBody').html(html);
  $('#modalFastTrackDetail').modal('show');
}

function saveDoctorNoteAjax(nid) {
  var note = $('#modal_doctor_note').val();
  var status = $('#modal_doctor_status').val();
  var statusDiv = $('#ajaxDoctorNoteStatus');

  statusDiv.html('<span class="text-muted"><i class="fa fa-spinner fa-spin"></i> Đang lưu...</span>');

  $.ajax({
    url: '<?php echo base_url(); ?>index.php/do_fast_track_listview/f_save_doctor_note',
    type: 'POST',
    dataType: 'json',
    data: {
      nid: nid,
      cdoctor_note: note,
      nstatus: status
    },
    success: function(res) {
      if (res && res.status === 'success') {
        statusDiv.html('<span style="color:#16a34a;font-weight:bold;"><i class="fa fa-check-circle"></i> ' + res.message + '</span>');
        // Cập nhật lại badge trạng thái trên table
        var statusLabelMap = {
          0: ['label-warning', 'Mới tiếp nhận'],
          1: ['label-info', 'Đã liên hệ'],
          2: ['label-primary', 'Đã khám 1:1'],
          3: ['label-success', 'Đã lên phác đồ'],
          4: ['label-danger', 'Đã hủy']
        };
        if (statusLabelMap[status]) {
          $('#status-badge-' + nid).attr('class', 'label ' + statusLabelMap[status][0]).text(statusLabelMap[status][1]);
        }
        if (currentFastTrackRecord) {
          currentFastTrackRecord.cdoctor_note = note;
          currentFastTrackRecord.nstatus = status;
        }
      } else {
        statusDiv.html('<span style="color:#dc2626;"><i class="fa fa-times-circle"></i> ' + (res.message || 'Lỗi khi lưu') + '</span>');
      }
    },
    error: function() {
      statusDiv.html('<span style="color:#dc2626;"><i class="fa fa-times-circle"></i> Lỗi kết nối tới máy chủ!</span>');
    }
  });
}

function printFastTrackRecord() {
  var printContent = document.getElementById('printableRecord');
  if (!printContent) return;
  var w = window.open('', '', 'width=900,height=800');
  w.document.write('<html><head><title>Hồ Sơ Sức Khỏe CHECK Plus - Gọn Khoẻ</title>');
  w.document.write('<link rel="stylesheet" href="<?php echo base_url(); ?>vendors/bootstrap/dist/css/bootstrap.min.css">');
  w.document.write('<style>body{padding:25px;font-family:Arial,sans-serif;color:#333;}.badge{padding:3px 8px;font-size:12px;border-radius:4px;}.btn{display:none !important;}textarea,select{border:none !important;background:none !important;font-weight:bold;resize:none;}</style>');
  w.document.write('</head><body>');
  w.document.write('<div style="border-bottom:2px solid #0E3B54;padding-bottom:12px;margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;">');
  w.document.write('<div><h2 style="margin:0;color:#0E3B54;font-weight:bold;">GỌN KHOẺ BY QCARE</h2><div style="font-size:12px;color:#666;">Trung Tâm Giảm Cân &amp; Sức Khỏe Chuyển Hóa • Hồ Sơ CHECK Plus</div></div>');
  w.document.write('<div style="text-align:right;"><span style="font-size:13px;font-weight:bold;background:#A2CF27;color:#0E3B54;padding:4px 10px;border-radius:4px;">HỒ SƠ TIỀN SỬ LÂM SÀNG</span></div>');
  w.document.write('</div>');
  w.document.write(printContent.innerHTML);
  w.document.write('<div style="margin-top:30px;border-top:1px dashed #ccc;padding-top:15px;display:flex;justify-content:space-between;font-size:12px;color:#777;">');
  w.document.write('<div>Hotline Y tế: 035.353.8887</div>');
  w.document.write('<div>Chữ ký Bác sĩ phụ trách: _______________________</div>');
  w.document.write('</div>');
  w.document.write('</body></html>');
  w.document.close();
  setTimeout(function() {
    w.print();
    w.close();
  }, 350);
}
</script>