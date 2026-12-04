<!-- page content -->
<style>
.stat-card {
    background: #fff;
    border-radius: 8px;
    padding: 16px 20px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    border-left: 4px solid #10b981;
}
.stat-card.stat-orders { border-left-color: #3b82f6; }
.stat-card.stat-revenue { border-left-color: #10b981; }
.stat-card.stat-price { border-left-color: #8b5cf6; }
.stat-card.stat-discount { border-left-color: #f59e0b; }
.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-right: 15px;
}
.stat-orders .stat-icon { background: #eff6ff; color: #3b82f6; }
.stat-revenue .stat-icon { background: #ecfdf5; color: #10b981; }
.stat-price .stat-icon { background: #f5f3ff; color: #8b5cf6; }
.stat-discount .stat-icon { background: #fffbeb; color: #f59e0b; }
.stat-content h4 { margin: 0 0 4px; font-size: 13px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; }
.stat-content .stat-value { margin: 0; font-size: 20px; font-weight: bold; color: #111827; }
.filter-box {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 15px 20px;
    margin-bottom: 20px;
}
.badge-status {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}
.badge-status-completed { background: #d1fae5; color: #065f46; }
.badge-status-pending { background: #fef3c7; color: #92400e; }
.payment-tag {
    display: inline-block;
    background: #f3f4f6;
    color: #374151;
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 4px;
    margin: 1px;
}
.table-orders th {
    background: #f8fafc;
    color: #334155;
    font-weight: 600;
    font-size: 13px;
    vertical-align: middle !important;
    white-space: nowrap;
}
.table-orders td {
    vertical-align: middle !important;
    font-size: 13px;
}
</style>

<form name="frm_main" id="frm_main" method="post" action="<?php echo $link_page; ?>">
<div class="right_col" role="main">
  <div class="">
    
    <div class="page-title">
      <div class="title_left">
        <h3 style="font-size:22px;font-weight:bold;color:#0E3B54;"><i class="fa fa-shopping-cart"></i> QUẢN LÝ ĐƠN HÀNG &amp; DOANH THU</h3>
      </div>
      <div class="title_right text-right">
      </div>
    </div>

    <div class="clearfix"></div>

    <?php if (!empty($m_message)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top:10px;">
      <i class="fa fa-check-circle"></i> <?php echo $m_message; ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <?php endif; ?>

    <!-- Thống kê tổng quan -->
    <div class="row">
      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card stat-orders">
          <div class="stat-icon"><i class="fa fa-file-text-o"></i></div>
          <div class="stat-content">
            <h4>Tổng đơn hàng</h4>
            <p class="stat-value"><?php echo number_format(isset($stats['total_orders']) ? $stats['total_orders'] : $total_row); ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card stat-revenue">
          <div class="stat-icon"><i class="fa fa-money"></i></div>
          <div class="stat-content">
            <h4>Thực thu (Doanh thu)</h4>
            <p class="stat-value" style="color:#059669;"><?php echo number_format(isset($stats['total_revenue']) ? $stats['total_revenue'] : 0); ?> đ</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card stat-price">
          <div class="stat-icon"><i class="fa fa-tag"></i></div>
          <div class="stat-content">
            <h4>Tổng tiền trước CK</h4>
            <p class="stat-value"><?php echo number_format(isset($stats['total_price']) ? $stats['total_price'] : 0); ?> đ</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card stat-discount">
          <div class="stat-icon"><i class="fa fa-percent"></i></div>
          <div class="stat-content">
            <h4>Tổng chiết khấu</h4>
            <p class="stat-value" style="color:#d97706;"><?php echo number_format(isset($stats['total_discount']) ? $stats['total_discount'] : 0); ?> đ</p>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12 col-sm-12">
        <div class="x_panel" style="border-radius:8px;">
          <div class="x_title">
            <h2 style="font-weight:600;"><i class="fa fa-list"></i> Danh Sách Hóa Đơn Chi Nhánh</h2>
            <div class="clearfix"></div>
          </div>
          
          <div class="x_content">
            
            <!-- Bộ lọc tìm kiếm -->
            <div class="filter-box">
              <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:10px;">
                  <label style="font-size:12px;font-weight:600;color:#555;">Mã đơn hàng:</label>
                  <input type="text" name="txtf_ccode" class="form-control input-sm" placeholder="VD: ĐH-94079..." value="<?php echo htmlspecialchars($txtf_ccode); ?>">
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:10px;">
                  <label style="font-size:12px;font-weight:600;color:#555;">Tên khách hàng:</label>
                  <input type="text" name="txtf_cfullname" class="form-control input-sm" placeholder="Họ tên khách..." value="<?php echo htmlspecialchars($txtf_cfullname); ?>">
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:10px;">
                  <label style="font-size:12px;font-weight:600;color:#555;">Số điện thoại:</label>
                  <input type="text" name="txtf_cphone" class="form-control input-sm" placeholder="SĐT khách..." value="<?php echo htmlspecialchars($txtf_cphone); ?>">
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:10px;">
                  <label style="font-size:12px;font-weight:600;color:#555;">Chi nhánh:</label>
                  <select name="cbof_cbranch" class="form-control input-sm">
                    <option value="">-- Tất cả chi nhánh --</option>
                    <?php if(!empty($branch_list)): foreach($branch_list as $b): ?>
                    <option value="<?php echo htmlspecialchars($b['cbranch']); ?>" <?php if($cbof_cbranch == $b['cbranch']) echo 'selected'; ?>>
                      <?php echo htmlspecialchars($b['cbranch']); ?>
                    </option>
                    <?php endforeach; endif; ?>
                  </select>
                </div>
              </div>

              <div class="row" style="margin-top:5px;">
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:10px;">
                  <label style="font-size:12px;font-weight:600;color:#555;">Từ ngày:</label>
                  <input type="date" name="cdate_from" class="form-control input-sm" value="<?php echo htmlspecialchars($cdate_from); ?>">
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:10px;">
                  <label style="font-size:12px;font-weight:600;color:#555;">Đến ngày:</label>
                  <input type="date" name="cdate_to" class="form-control input-sm" value="<?php echo htmlspecialchars($cdate_to); ?>">
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:10px;">
                  <label style="font-size:12px;font-weight:600;color:#555;">Trạng thái:</label>
                  <select name="cbof_nstatus" class="form-control input-sm">
                    <option value="">-- Tất cả trạng thái --</option>
                    <option value="1" <?php if($cbof_nstatus === '1') echo 'selected'; ?>>Hoàn tất</option>
                    <option value="0" <?php if($cbof_nstatus === '0') echo 'selected'; ?>>Tạm hoãn</option>
                  </select>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12" style="margin-bottom:10px;padding-top:24px;">
                  <button type="button" class="btn btn-primary btn-sm" onclick="submitButton('btn_filter');">
                    <i class="fa fa-filter"></i> Tìm kiếm
                  </button>
                  <button type="button" class="btn btn-default btn-sm" onclick="submitButton('btn_reset');">
                    <i class="fa fa-refresh"></i> Làm mới
                  </button>
                </div>
              </div>
            </div>

            <!-- Nút thao tác hàng loạt & thông tin kết quả -->
            <div style="margin-bottom:15px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
              <div style="color:#666;font-size:13px;">
                <i class="fa fa-info-circle text-info"></i> Tìm thấy <strong><?php echo number_format($total_row); ?></strong> đơn hàng (Trang <?php echo $txt_current_page; ?> / <?php echo max(1, $txt_total_page); ?>)
              </div>
              <div>
                <button type="button" class="btn btn-danger btn-sm" onclick="deleteSelected();" style="margin:0;">
                  <i class="fa fa-trash"></i> Xóa các đơn đã chọn
                </button>
              </div>
            </div>

            <input type="hidden" name="hidden_button" id="hidden_button" value="" />

            <!-- Bảng dữ liệu có scroll ngang -->
            <div class="table-responsive" style="overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:6px;border:1px solid #e5e7eb;">
              <table class="table table-striped table-bordered table-orders" style="width:100%;min-width:1420px;margin-bottom:0;">
                <thead>
                  <tr>
                    <th style="width:40px;min-width:40px;text-align:center;">
                      <input type="checkbox" id="chk_all" onclick="toggleSelectAll(this);" />
                    </th>
                    <th style="width:45px;min-width:45px;text-align:center;">#</th>
                    <th style="width:120px;min-width:120px;">Mã đơn</th>
                    <th style="width:130px;min-width:130px;">Ngày lập</th>
                    <th style="min-width:220px;">Khách hàng</th>
                    <th style="width:110px;min-width:110px;">Số ĐT</th>
                    <th style="width:150px;min-width:150px;">Chi nhánh</th>
                    <th style="width:120px;min-width:120px;text-align:right;">Tổng tiền</th>
                    <th style="width:110px;min-width:110px;text-align:right;">Giảm giá</th>
                    <th style="width:125px;min-width:125px;text-align:right;">Thực thu</th>
                    <th style="width:170px;min-width:170px;">Thanh toán</th>
                    <th style="width:110px;min-width:110px;text-align:center;">Trạng thái</th>
                    <th style="width:90px;min-width:90px;text-align:center;">Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($data_view)): ?>
                    <?php 
                      $idx = ($txt_current_page - 1) * $txt_row_per_page + 1;
                      foreach ($data_view as $row): 
                    ?>
                    <tr>
                      <td style="text-align:center;">
                        <input type="checkbox" name="chk[]" value="<?php echo $row['nid']; ?>" class="chk_item" />
                      </td>
                      <td style="text-align:center;color:#888;"><?php echo $idx++; ?></td>
                      <td style="white-space:nowrap;">
                        <a href="<?php echo base_url(); ?>index.php/do_order/f_edit/<?php echo $row['nid']; ?>" style="font-weight:bold;color:#1e40af;">
                          <?php echo htmlspecialchars($row['ccode']); ?>
                        </a>
                      </td>
                      <td style="font-size:12px;color:#555;white-space:nowrap;">
                        <?php echo !empty($row['dorder_date']) ? date('d/m/Y H:i', strtotime($row['dorder_date'])) : ''; ?>
                      </td>
                      <td>
                        <strong><?php echo htmlspecialchars($row['cfullname']); ?></strong>
                        <?php if(!empty($row['cmember_code'])): ?>
                          <br><span style="font-size:11px;color:#6b7280;"><i class="fa fa-id-card-o"></i> <?php echo htmlspecialchars($row['cmember_code']); ?></span>
                        <?php endif; ?>
                      </td>
                      <td style="font-size:12px;white-space:nowrap;"><?php echo htmlspecialchars($row['cphone']); ?></td>
                      <td>
                        <span style="font-size:12px;font-weight:500;color:#374151;">
                          <?php echo htmlspecialchars($row['cbranch']); ?>
                        </span>
                      </td>
                      <td style="text-align:right;color:#6b7280;white-space:nowrap;">
                        <?php echo number_format($row['ftotal_price']); ?>&nbsp;đ
                      </td>
                      <td style="text-align:right;color:#d97706;white-space:nowrap;">
                        <?php if($row['fdiscount'] > 0) echo '-' . number_format($row['fdiscount']) . '&nbsp;đ'; else echo '0&nbsp;đ'; ?>
                      </td>
                      <td style="text-align:right;font-weight:bold;color:#059669;font-size:14px;white-space:nowrap;">
                        <?php echo number_format($row['ftotal_amount']); ?>&nbsp;đ
                      </td>
                      <td>
                        <?php 
                          $payments = array();
                          if ($row['fpay_cash'] > 0) $payments[] = 'Tiền mặt: ' . number_format($row['fpay_cash']);
                          if ($row['fpay_transfer'] > 0) $payments[] = 'CK: ' . number_format($row['fpay_transfer']);
                          if ($row['fpay_atm'] > 0) $payments[] = 'ATM: ' . number_format($row['fpay_atm']);
                          if ($row['fpay_mpos'] > 0) $payments[] = 'MPOS: ' . number_format($row['fpay_mpos']);
                          if ($row['fpay_momo'] > 0) $payments[] = 'Momo: ' . number_format($row['fpay_momo']);
                          if ($row['fpay_payon'] > 0) $payments[] = 'Payon: ' . number_format($row['fpay_payon']);
                          if ($row['fpay_payoo'] > 0 || $row['fpay_payoo_qr'] > 0) $payments[] = 'Payoo: ' . number_format($row['fpay_payoo'] + $row['fpay_payoo_qr']);
                          if ($row['fpay_home_credit'] > 0) $payments[] = 'HomeCredit: ' . number_format($row['fpay_home_credit']);
                          if ($row['fpay_point_tt'] > 0) $payments[] = 'Điểm TT: ' . number_format($row['fpay_point_tt']);
                          if ($row['fpay_other'] > 0) $payments[] = 'Khác: ' . number_format($row['fpay_other']);

                          if (empty($payments)) {
                            echo '<span style="color:#aaa;font-size:11px;">Chưa ghi nhận</span>';
                          } else {
                            foreach ($payments as $p) {
                              echo '<span class="payment-tag">' . htmlspecialchars($p) . '</span>';
                            }
                          }
                        ?>
                      </td>
                      <td style="text-align:center;white-space:nowrap;">
                        <?php if ($row['nstatus'] == 1): ?>
                          <span class="badge-status badge-status-completed"><i class="fa fa-check"></i> Hoàn tất</span>
                        <?php else: ?>
                          <span class="badge-status badge-status-pending"><i class="fa fa-clock-o"></i> Tạm hoãn</span>
                        <?php endif; ?>
                      </td>
                      <td style="text-align:center;white-space:nowrap;">
                        <div style="display:inline-flex;align-items:center;justify-content:center;gap:4px;">
                          <a href="<?php echo base_url(); ?>index.php/do_order/f_edit/<?php echo $row['nid']; ?>" class="btn btn-info btn-xs" style="margin:0;padding:3px 7px;" title="Chỉnh sửa / Chi tiết">
                            <i class="fa fa-pencil"></i>
                          </a>
                          <a href="javascript:void(0);" onclick="confirmDeleteOne(<?php echo $row['nid']; ?>);" class="btn btn-danger btn-xs" style="margin:0;padding:3px 7px;" title="Xóa đơn">
                            <i class="fa fa-trash"></i>
                          </a>
                        </div>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="13" style="text-align:center;padding:30px;color:#888;">
                        <i class="fa fa-folder-open-o" style="font-size:32px;display:block;margin-bottom:8px;color:#ccc;"></i>
                        Không tìm thấy đơn hàng nào phù hợp với bộ lọc.
                      </td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <!-- Phân trang -->
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;margin-top:15px;padding-top:15px;border-top:1px solid #eee;">
              <div style="display:flex;align-items:center;">
                <label style="margin:0 8px 0 0;font-size:13px;color:#555;">Số dòng / trang:</label>
                <select name="txt_row_per_page" class="form-control input-sm" style="width:75px;display:inline-block;" onchange="submitButton('btn_filter');">
                  <option value="10" <?php if($txt_row_per_page == 10) echo 'selected'; ?>>10</option>
                  <option value="25" <?php if($txt_row_per_page == 25) echo 'selected'; ?>>25</option>
                  <option value="50" <?php if($txt_row_per_page == 50) echo 'selected'; ?>>50</option>
                  <option value="100" <?php if($txt_row_per_page == 100) echo 'selected'; ?>>100</option>
                </select>
              </div>

              <div style="display:flex;align-items:center;">
                <?php if ($txt_current_page > 1): ?>
                  <button type="button" class="btn btn-default btn-sm" onclick="submitButton('btn_previous');" style="margin-right:5px;">
                    <i class="fa fa-chevron-left"></i> Trước
                  </button>
                <?php endif; ?>

                <span style="margin:0 10px;font-size:13px;color:#555;">
                  Trang 
                  <input type="text" name="txt_current_page" value="<?php echo $txt_current_page; ?>" style="width:45px;text-align:center;height:30px;border:1px solid #ccc;border-radius:4px;display:inline-block;" />
                  / <?php echo max(1, $txt_total_page); ?>
                </span>

                <button type="button" class="btn btn-default btn-sm" onclick="submitButton('btn_page_number');" style="margin-right:5px;">
                  Đi tới
                </button>

                <?php if ($txt_current_page < $txt_total_page): ?>
                  <button type="button" class="btn btn-default btn-sm" onclick="submitButton('btn_next');">
                    Tiếp <i class="fa fa-chevron-right"></i>
                  </button>
                <?php endif; ?>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>
</form>

<script>
function submitButton(btnName) {
    document.getElementById('hidden_button').value = btnName;
    document.forms['frm_main'].submit();
}

function toggleSelectAll(master) {
    var items = document.querySelectorAll('.chk_item');
    for (var i = 0; i < items.length; i++) {
        items[i].checked = master.checked;
    }
}

function deleteSelected() {
    var checked = document.querySelectorAll('.chk_item:checked');
    if (checked.length === 0) {
        alert('Vui lòng chọn ít nhất một đơn hàng để xóa!');
        return;
    }
    if (confirm('Bạn có chắc chắn muốn xóa ' + checked.length + ' đơn hàng đã chọn? Hành động này cũng sẽ xóa toàn bộ chi tiết hóa đơn liên quan.')) {
        submitButton('btn_delete');
    }
}

function confirmDeleteOne(nid) {
    if (confirm('Bạn có chắc chắn muốn xóa đơn hàng này?')) {
        window.location.href = '<?php echo base_url(); ?>index.php/do_order/f_delete/' + nid;
    }
}
</script>
<!-- /page content -->
