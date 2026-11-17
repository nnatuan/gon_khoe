<!-- page content -->
<style>
.order-header-card {
    background: #fff;
    border-radius: 8px;
    padding: 20px 24px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    border-left: 5px solid #10b981;
}
.order-detail-card {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    border: 1px solid #e5e7eb;
}
.order-detail-card h3 {
    margin: 0 0 16px;
    font-size: 15px;
    font-weight: 700;
    color: #1f2937;
    border-bottom: 1px solid #f3f4f6;
    padding-bottom: 10px;
    display: flex;
    align-items: center;
}
.order-detail-card h3 i {
    margin-right: 8px;
    color: #3b82f6;
}
.info-row {
    display: flex;
    margin-bottom: 10px;
    font-size: 13px;
}
.info-label {
    width: 130px;
    font-weight: 600;
    color: #6b7280;
    flex-shrink: 0;
}
.info-value {
    color: #111827;
    font-weight: 500;
    word-break: break-word;
}
.pay-item {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px dashed #f3f4f6;
    font-size: 13px;
}
.pay-item:last-child {
    border-bottom: none;
}
.pay-label {
    color: #4b5563;
}
.pay-amount {
    font-weight: 600;
    color: #111827;
}
.pay-amount.highlight {
    color: #059669;
}
.table-items th {
    background: #f8fafc;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    vertical-align: middle !important;
}
.table-items td {
    vertical-align: middle !important;
    font-size: 13px;
}
.summary-box {
    background: #f8fafc;
    border-radius: 8px;
    padding: 16px;
    margin-top: 15px;
    border: 1px solid #e2e8f0;
}
.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    font-size: 14px;
}
.summary-row.total-row {
    border-top: 2px solid #cbd5e1;
    margin-top: 8px;
    padding-top: 12px;
    font-size: 18px;
    font-weight: bold;
    color: #059669;
}
</style>

<div class="right_col" role="main">
  <div class="">

    <!-- Header bar -->
    <div class="order-header-card">
      <div>
        <h2 style="margin:0 0 6px;font-size:22px;font-weight:bold;color:#0E3B54;">
          <i class="fa fa-shopping-bag"></i> ĐƠN HÀNG #<?php echo htmlspecialchars($order['ccode']); ?>
        </h2>
        <div style="font-size:13px;color:#6b7280;">
          <span><i class="fa fa-calendar"></i> <?php echo !empty($order['dorder_date']) ? date('d/m/Y H:i', strtotime($order['dorder_date'])) : 'Chưa có'; ?></span>
          <span style="margin:0 10px;">•</span>
          <span><i class="fa fa-map-marker"></i> <strong><?php echo htmlspecialchars($order['cbranch']); ?></strong></span>
        </div>
      </div>
      <div style="text-align:right;">
        <?php if ($order['nstatus'] == 1): ?>
          <span style="display:inline-block;padding:6px 16px;border-radius:20px;background:#d1fae5;color:#065f46;font-size:13px;font-weight:700;">
            <i class="fa fa-check-circle"></i> ĐÃ HOÀN TẤT
          </span>
        <?php else: ?>
          <span style="display:inline-block;padding:6px 16px;border-radius:20px;background:#fef3c7;color:#92400e;font-size:13px;font-weight:700;">
            <i class="fa fa-clock-o"></i> TẠM HOÃN
          </span>
        <?php endif; ?>
        <div style="margin-top:8px;">
          <a href="<?php echo $link_cancel; ?>" class="btn btn-default btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại danh sách
          </a>
        </div>
      </div>
    </div>

    <?php if (!empty($m_message)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fa fa-check-circle"></i> <?php echo $m_message; ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <?php endif; ?>

    <div class="row">
      
      <!-- Cột trái: Thông tin khách hàng, Thanh toán, Cập nhật trạng thái -->
      <div class="col-md-5 col-sm-12 col-xs-12">
        
        <!-- Card 1: Khách hàng -->
        <div class="order-detail-card">
          <h3><i class="fa fa-user"></i> Thông Tin Khách Hàng (Snapshot Đơn)</h3>
          
          <div class="info-row">
            <div class="info-label">Họ và tên:</div>
            <div class="info-value" style="font-weight:bold;color:#1e40af;font-size:14px;">
              <?php echo htmlspecialchars($order['cfullname']); ?>
            </div>
          </div>
          <div class="info-row">
            <div class="info-label">Mã khách hàng:</div>
            <div class="info-value">
              <span class="badge" style="background:#e0f2fe;color:#0369a1;font-size:12px;font-weight:600;">
                <?php echo htmlspecialchars(!empty($order['cmember_code']) ? $order['cmember_code'] : 'Vãng lai'); ?>
              </span>
              <?php if(!empty($order['cmember_code2'])): ?>
                <span style="color:#888;font-size:11px;">(<?php echo htmlspecialchars($order['cmember_code2']); ?>)</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="info-row">
            <div class="info-label">Số điện thoại:</div>
            <div class="info-value">
              <?php if(!empty($order['cphone'])): ?>
                <a href="tel:<?php echo htmlspecialchars($order['cphone']); ?>" style="color:#059669;font-weight:bold;">
                  <i class="fa fa-phone"></i> <?php echo htmlspecialchars($order['cphone']); ?>
                </a>
              <?php else: ?>
                <span style="color:#aaa;">Chưa có</span>
              <?php endif; ?>
            </div>
          </div>
          <div class="info-row">
            <div class="info-label">Email:</div>
            <div class="info-value"><?php echo htmlspecialchars(!empty($order['cemail']) ? $order['cemail'] : 'Chưa có'); ?></div>
          </div>
          <div class="info-row">
            <div class="info-label">Địa chỉ:</div>
            <div class="info-value"><?php echo htmlspecialchars(!empty($order['caddress']) ? $order['caddress'] : 'Chưa có'); ?></div>
          </div>
          <div class="info-row">
            <div class="info-label">Nhóm khách:</div>
            <div class="info-value"><?php echo htmlspecialchars(!empty($order['cgroup']) ? $order['cgroup'] : 'Chưa phân nhóm'); ?></div>
          </div>
          <div class="info-row">
            <div class="info-label">Nguồn khách:</div>
            <div class="info-value"><?php echo htmlspecialchars(!empty($order['csource']) ? $order['csource'] : 'Tự nhiên / Tại phòng khám'); ?></div>
          </div>
        </div>

        <!-- Card 2: Chi tiết thanh toán -->
        <div class="order-detail-card">
          <h3><i class="fa fa-credit-card"></i> Phương Thức Thanh Toán Thực Tế</h3>
          
          <?php 
            $pay_channels = array(
              'Tiền mặt' => $order['fpay_cash'],
              'Chuyển khoản' => $order['fpay_transfer'],
              'Cà thẻ ATM' => $order['fpay_atm'],
              'MPOS (Visa/Master/ATM)' => $order['fpay_mpos'],
              'MOMO' => $order['fpay_momo'],
              'Payon (QR Code)' => $order['fpay_payon'],
              'Payoo' => $order['fpay_payoo'],
              'Payoo QR' => $order['fpay_payoo_qr'],
              'Home Credit (Trả góp)' => $order['fpay_home_credit'],
              'Điểm tài khoản TT' => $order['fpay_point_tt'],
              'Tài khoản thưởng' => $order['fpay_point_reward'],
              'Phương thức khác' => $order['fpay_other']
            );

            $has_pay = false;
            foreach ($pay_channels as $label => $amt):
              if ($amt > 0):
                $has_pay = true;
          ?>
            <div class="pay-item">
              <span class="pay-label"><i class="fa fa-check" style="color:#10b981;"></i> <?php echo $label; ?>:</span>
              <span class="pay-amount highlight"><?php echo number_format($amt); ?> đ</span>
            </div>
          <?php 
              endif;
            endforeach;

            if (!$has_pay):
          ?>
            <div style="color:#888;font-size:13px;padding:10px 0;text-align:center;">
              <i class="fa fa-info-circle"></i> Chưa ghi nhận phương thức thanh toán cụ thể.
            </div>
          <?php endif; ?>
        </div>

        <!-- Card 3: Cập nhật trạng thái & ghi chú -->
        <form method="post" action="<?php echo $link_page; ?>">
          <input type="hidden" name="hidden_nid" value="<?php echo $order['nid']; ?>" />
          
          <div class="order-detail-card" style="border-top:3px solid #3b82f6;">
            <h3><i class="fa fa-pencil-square-o"></i> Quản Lý &amp; Ghi Chú Đơn Hàng</h3>
            
            <div class="form-group" style="margin-bottom:15px;">
              <label style="font-size:13px;font-weight:600;color:#374151;">Trạng thái đơn hàng:</label>
              <select name="nstatus" class="form-control" style="font-weight:600;">
                <option value="1" <?php if($order['nstatus'] == 1) echo 'selected'; ?>>✔ Hoàn tất</option>
                <option value="0" <?php if($order['nstatus'] == 0) echo 'selected'; ?>>⏳ Tạm hoãn</option>
              </select>
            </div>

            <div class="form-group" style="margin-bottom:20px;">
              <label style="font-size:13px;font-weight:600;color:#374151;">Ghi chú đơn hàng:</label>
              <textarea name="cnote" class="form-control" rows="4" placeholder="Nhập ghi chú hoặc yêu cầu đặc biệt của đơn hàng..."><?php echo htmlspecialchars($order['cnote']); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="font-weight:bold;padding:10px;">
              <i class="fa fa-save"></i> CẬP NHẬT ĐƠN HÀNG
            </button>
          </div>
        </form>

      </div>

      <!-- Cột phải: Danh sách sản phẩm/dịch vụ mua & Tổng kết -->
      <div class="col-md-7 col-sm-12 col-xs-12">
        <div class="order-detail-card">
          <h3><i class="fa fa-list-alt"></i> Danh Mục Dịch Vụ &amp; Sản Phẩm Trong Đơn</h3>

          <div class="table-responsive">
            <table class="table table-bordered table-striped table-items" style="width:100%;">
              <thead>
                <tr>
                  <th style="width:35px;text-align:center;">#</th>
                  <th>Sản phẩm / Dịch vụ</th>
                  <th style="width:110px;text-align:right;">Đơn giá</th>
                  <th style="width:50px;text-align:center;">SL</th>
                  <th style="width:90px;text-align:right;">Giảm giá</th>
                  <th style="width:115px;text-align:right;">Thành tiền</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($order_detail)): ?>
                  <?php $idx = 1; foreach ($order_detail as $item): ?>
                  <tr>
                    <td style="text-align:center;color:#888;"><?php echo $idx++; ?></td>
                    <td>
                      <strong style="color:#0f172a;"><?php echo htmlspecialchars($item['cproduct_name']); ?></strong>
                      <?php if (!empty($item['cproduct_code'])): ?>
                        <br><span style="font-size:11px;color:#64748b;">Mã: <?php echo htmlspecialchars($item['cproduct_code']); ?></span>
                      <?php endif; ?>
                      <?php if (!empty($item['ccat_name'])): ?>
                        <span style="font-size:11px;color:#2563eb;margin-left:6px;"><i class="fa fa-folder-o"></i> <?php echo htmlspecialchars($item['ccat_name']); ?></span>
                      <?php endif; ?>
                      <?php if (!empty($item['nso_buoi_lt']) && $item['nso_buoi_lt'] > 0): ?>
                        <span class="badge" style="background:#e0e7ff;color:#4338ca;font-size:10px;margin-left:4px;">
                          <?php echo $item['nso_buoi_lt']; ?> buổi LT
                        </span>
                      <?php endif; ?>
                      <?php if (!empty($item['ccommission'])): ?>
                        <br><span style="font-size:11px;color:#16a34a;"><i class="fa fa-user-md"></i> <?php echo htmlspecialchars($item['ccommission']); ?></span>
                      <?php endif; ?>
                      <?php if (!empty($item['cnote'])): ?>
                        <br><span style="font-size:11px;color:#d97706;font-style:italic;"><i class="fa fa-info-circle"></i> <?php echo htmlspecialchars($item['cnote']); ?></span>
                      <?php endif; ?>
                    </td>
                    <td style="text-align:right;color:#475569;">
                      <?php echo number_format($item['fprice']); ?> đ
                    </td>
                    <td style="text-align:center;font-weight:600;">
                      <?php echo $item['nquantity']; ?>
                    </td>
                    <td style="text-align:right;color:#d97706;">
                      <?php if ($item['fdiscount'] > 0) echo '-' . number_format($item['fdiscount']) . ' đ'; else echo '0 đ'; ?>
                    </td>
                    <td style="text-align:right;font-weight:bold;color:#059669;">
                      <?php echo number_format($item['fsubtotal']); ?> đ
                    </td>
                  </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" style="text-align:center;padding:25px;color:#888;">
                      <i class="fa fa-inbox" style="font-size:24px;display:block;margin-bottom:5px;color:#ccc;"></i>
                      Không có sản phẩm/dịch vụ chi tiết nào cho đơn hàng này.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <!-- Tổng kết tài chính đơn hàng -->
          <div class="summary-box">
            <div class="summary-row">
              <span style="color:#64748b;">Tổng tiền hàng (trước giảm giá):</span>
              <span style="font-weight:600;color:#334155;"><?php echo number_format($order['ftotal_price']); ?> đ</span>
            </div>
            <div class="summary-row">
              <span style="color:#64748b;">Chiết khấu / Giảm giá:</span>
              <span style="font-weight:600;color:#d97706;">- <?php echo number_format($order['fdiscount']); ?> đ</span>
            </div>
            <?php if ($order['fvat'] > 0): ?>
            <div class="summary-row">
              <span style="color:#64748b;">Thuế VAT:</span>
              <span style="font-weight:600;color:#334155;">+ <?php echo number_format($order['fvat']); ?> đ</span>
            </div>
            <?php endif; ?>
            <div class="summary-row total-row">
              <span>TỔNG THỰC THU (THÀNH TIỀN):</span>
              <span><?php echo number_format($order['ftotal_amount']); ?> đ</span>
            </div>
          </div>

        </div>
      </div>

    </div>

  </div>
</div>
<!-- /page content -->
