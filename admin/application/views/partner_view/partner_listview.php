<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3 style="font-size:21px;font-weight:bold;color:#0E3B54;"><i class="fa fa-handshake-o"></i> HỢP TÁC B2B &amp; LỊCH TRẢI NGHIỆM ĐIỂM ĐỐI TÁC</h3>
      </div>
    </div>
    <div class="clearfix"></div>

    <div class="row">
      <div class="col-md-12">
        <div class="x_panel" style="border-radius:8px;">
          <div class="x_content">
            <ul class="nav nav-tabs bar_tabs" role="tablist">
              <li class="active"><a href="#tab-b2b" data-toggle="tab"><i class="fa fa-handshake-o"></i> Yêu cầu Hợp tác B2B (<?php echo count($partner_leads); ?>)</a></li>
              <li><a href="#tab-loc-bookings" data-toggle="tab"><i class="fa fa-calendar"></i> Lịch trải nghiệm tại điểm đối tác (<?php echo count($location_bookings); ?>)</a></li>
            </ul>

            <div class="tab-content" style="padding-top:15px;">
              <!-- TAB 1: YÊU CẦU HỢP TÁC B2B -->
              <div class="tab-pane active" id="tab-b2b">
                <p style="font-size:12.5px;color:#666;margin-bottom:12px;">
                  <i class="fa fa-shield text-success"></i> Đích nhận riêng cho Đội Phát triển Đối tác — chỉ chứa thông tin kinh doanh B2B, không chứa hồ sơ sức khỏe bệnh nhân.
                </p>
                <div class="table-responsive" style="overflow-x:auto;border:1px solid #e5e7eb;border-radius:6px;">
                  <table class="table table-striped table-bordered" style="width:100%;min-width:1100px;margin-bottom:0;font-size:13px;">
                    <thead>
                      <tr style="background:#f8fafc;">
                        <th style="width:45px;text-align:center;">#</th>
                        <th style="width:95px;white-space:nowrap;">Loại điểm</th>
                        <th style="min-width:180px;white-space:nowrap;">Tên Cơ sở / Thương hiệu</th>
                        <th style="min-width:160px;white-space:nowrap;">Người liên hệ &amp; SĐT</th>
                        <th style="width:150px;white-space:nowrap;">Khu vực</th>
                        <th style="min-width:180px;white-space:nowrap;">Ghi chú</th>
                        <th style="width:130px;text-align:center;white-space:nowrap;">Trạng thái</th>
                        <th style="width:130px;text-align:center;white-space:nowrap;">Ngày gửi</th>
                        <th style="width:70px;text-align:center;white-space:nowrap;">Thao tác</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (!empty($partner_leads)): $i = 1; foreach ($partner_leads as $row):
                        $st_map = array(
                          0 => array('Mới', 'label-warning'),
                          1 => array('Đã liên hệ', 'label-info'),
                          2 => array('Đang khảo sát', 'label-primary'),
                          3 => array('Đã ký hợp tác', 'label-success'),
                          4 => array('Hủy', 'label-danger')
                        );
                        $st = isset($st_map[$row['nstatus']]) ? $st_map[$row['nstatus']] : $st_map[0];
                      ?>
                      <tr>
                        <td style="text-align:center;"><?php echo $i++; ?></td>
                        <td style="white-space:nowrap;"><span class="label label-info"><?php echo strtoupper(htmlspecialchars($row['cpartner_type'])); ?></span></td>
                        <td><strong><?php echo htmlspecialchars($row['cbrand_name']); ?></strong></td>
                        <td>
                          <?php echo htmlspecialchars($row['ccontact_name']); ?><br>
                          <strong style="color:#d9534f;"><?php echo htmlspecialchars($row['cphone']); ?></strong>
                          <?php if (!empty($row['cemail'])) echo '<br><small class="text-muted">' . htmlspecialchars($row['cemail']) . '</small>'; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['carea']); ?></td>
                        <td style="font-size:12px;color:#555;"><?php echo nl2br(htmlspecialchars($row['cnote'])); ?></td>
                        <td style="text-align:center;white-space:nowrap;">
                          <div class="btn-group">
                            <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                              <span class="label <?php echo $st[1]; ?>"><?php echo $st[0]; ?></span> <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-right">
                              <?php foreach ($st_map as $k => $v): ?>
                              <li><a href="<?php echo base_url() . 'index.php/do_partner_listview/f_set_partner_status/' . $row['nid'] . '/' . $k; ?>"><span class="label <?php echo $v[1]; ?>"><?php echo $v[0]; ?></span></a></li>
                              <?php endforeach; ?>
                            </ul>
                          </div>
                        </td>
                        <td style="text-align:center;font-size:12px;white-space:nowrap;"><?php echo date('d/m/Y H:i', strtotime($row['ddate01'])); ?></td>
                        <td style="text-align:center;white-space:nowrap;">
                          <a href="<?php echo base_url() . 'index.php/do_partner_listview/f_delete_partner/' . $row['nid']; ?>" onclick="return confirm('Xóa yêu cầu hợp tác này?');" class="btn btn-danger btn-xs" title="Xóa"><i class="fa fa-trash"></i></a>
                        </td>
                      </tr>
                      <?php endforeach; else: ?>
                      <tr><td colspan="9" style="text-align:center;padding:24px;color:#888;">Chưa có yêu cầu hợp tác nào.</td></tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- TAB 2: LỊCH TRẢI NGHIỆM TẠI ĐIỂM ĐỐI TÁC -->
              <div class="tab-pane" id="tab-loc-bookings">
                <p style="font-size:12.5px;color:#666;margin-bottom:12px;">
                  <i class="fa fa-info-circle text-info"></i> Lịch trải nghiệm hành chính tại điểm đối tác (người phụ trách điểm chỉ nhận thông tin hành chính cần thiết, không kèm dữ liệu bệnh sử).
                </p>
                <div class="table-responsive" style="overflow-x:auto;border:1px solid #e5e7eb;border-radius:6px;">
                  <table class="table table-striped table-bordered" style="width:100%;min-width:1020px;margin-bottom:0;font-size:13px;">
                    <thead>
                      <tr style="background:#f8fafc;">
                        <th style="width:45px;text-align:center;">#</th>
                        <th style="width:140px;white-space:nowrap;">Điểm đối tác</th>
                        <th style="width:150px;white-space:nowrap;">Dịch vụ trải nghiệm</th>
                        <th style="min-width:180px;white-space:nowrap;">Khách hàng &amp; SĐT</th>
                        <th style="width:160px;white-space:nowrap;">Ngày / Khung giờ</th>
                        <th style="width:130px;text-align:center;white-space:nowrap;">Trạng thái</th>
                        <th style="width:130px;text-align:center;white-space:nowrap;">Ngày đăng ký</th>
                        <th style="width:70px;text-align:center;white-space:nowrap;">Thao tác</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (!empty($location_bookings)): $j = 1; foreach ($location_bookings as $b):
                        $bst_map = array(
                          0 => array('Mới', 'label-warning'),
                          1 => array('Đã xác nhận', 'label-info'),
                          2 => array('Đã đến', 'label-success'),
                          3 => array('Hủy', 'label-danger')
                        );
                        $bst = isset($bst_map[$b['nstatus']]) ? $bst_map[$b['nstatus']] : $bst_map[0];
                      ?>
                      <tr>
                        <td style="text-align:center;"><?php echo $j++; ?></td>
                        <td><strong><?php echo htmlspecialchars($b['clocation_slug']); ?></strong></td>
                        <td><code><?php echo htmlspecialchars($b['cservice_code']); ?></code></td>
                        <td>
                          <strong><?php echo htmlspecialchars($b['cfullname']); ?></strong><br>
                          <span style="color:#d9534f;font-weight:bold;"><?php echo htmlspecialchars($b['cphone']); ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($b['cpreferred_date'] . ' ' . $b['cpreferred_slot']); ?></td>
                        <td style="text-align:center;white-space:nowrap;">
                          <div class="btn-group">
                            <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                              <span class="label <?php echo $bst[1]; ?>"><?php echo $bst[0]; ?></span> <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-right">
                              <?php foreach ($bst_map as $k => $v): ?>
                              <li><a href="<?php echo base_url() . 'index.php/do_partner_listview/f_set_loc_booking_status/' . $b['nid'] . '/' . $k; ?>"><span class="label <?php echo $v[1]; ?>"><?php echo $v[0]; ?></span></a></li>
                              <?php endforeach; ?>
                            </ul>
                          </div>
                        </td>
                        <td style="text-align:center;font-size:12px;white-space:nowrap;"><?php echo date('d/m/Y H:i', strtotime($b['ddate01'])); ?></td>
                        <td style="text-align:center;white-space:nowrap;">
                          <a href="<?php echo base_url() . 'index.php/do_partner_listview/f_delete_loc_booking/' . $b['nid']; ?>" onclick="return confirm('Xóa lịch trải nghiệm này?');" class="btn btn-danger btn-xs" title="Xóa"><i class="fa fa-trash"></i></a>
                        </td>
                      </tr>
                      <?php endforeach; else: ?>
                      <tr><td colspan="8" style="text-align:center;padding:24px;color:#888;">Chưa có lịch trải nghiệm nào tại điểm đối tác.</td></tr>
                      <?php endif; ?>
                    </tbody>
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
<!-- /page content -->
