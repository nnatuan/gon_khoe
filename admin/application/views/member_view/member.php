<?php
$cname      = isset($member['cname']) ? $member['cname'] : '';
$ccode      = isset($member['ccode']) ? $member['ccode'] : '';
$cphone     = isset($member['cphone']) ? $member['cphone'] : '';
$cgender    = isset($member['cgender']) ? $member['cgender'] : '';
$cbranch    = isset($member['cbranch']) ? $member['cbranch'] : '';
$cgroup     = isset($member['cgroup']) ? $member['cgroup'] : '';
$csource    = isset($member['csource']) ? $member['csource'] : '';
$cnote      = isset($member['cnote']) ? $member['cnote'] : '';
$nstatus    = isset($member['nstatus']) ? intval($member['nstatus']) : 1;
$djoin_date = isset($member['djoin_date']) ? $member['djoin_date'] : date('Y-m-d H:i:s');
?>
<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3><i class="fa fa-users text-primary"></i> QUẢN LÝ KHÁCH HÀNG THÀNH VIÊN</h3>
      </div>
      <div class="title_right text-right">
        <?php if ($event != 'add' && !empty($cphone)): ?>
          <a href="<?php echo base_url(); ?>index.php/do_order_listview?phone=<?php echo urlencode($cphone); ?>" target="_blank" class="btn btn-success btn-sm" style="margin-right:5px;">
            <i class="fa fa-shopping-cart"></i> Xem đơn hàng &amp; dịch vụ
          </a>
        <?php endif; ?>
        <a href="<?php echo $link_cancel; ?>" class="btn btn-default btn-sm">
          <i class="fa fa-arrow-left"></i> Quay lại danh sách
        </a>
      </div>
    </div>
    <div class="clearfix"></div>

    <?php if (!empty($error_message)): ?>
      <div class="alert alert-danger alert-dismissible fade in" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
        <i class="fa fa-exclamation-triangle"></i> <?php echo $error_message; ?>
      </div>
    <?php endif; ?>

    <div class="row">
      <div class="col-md-12 col-sm-12">
        <div class="x_panel">
          <div class="x_title">
            <h2>
              <?php echo ($event == 'add') ? '<i class="fa fa-plus-circle text-success"></i> Thêm mới khách hàng' : '<i class="fa fa-pencil text-warning"></i> Chỉnh sửa thông tin khách hàng: <strong>' . htmlspecialchars($cname) . '</strong>'; ?>
            </h2>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <br />
            <form name="form_main" id="form_main" method="post" action="<?php echo $link_page; ?>" class="form-horizontal form-label-left">
              
              <!-- Mã khách hàng -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="ccode">
                  Mã khách hàng
                </label>
                <div class="col-md-6 col-sm-6">
                  <input type="text" id="ccode" name="ccode" class="form-control" placeholder="VD: KH0001..." value="<?php echo htmlspecialchars($ccode); ?>">
                </div>
              </div>

              <!-- Họ và tên -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="cname">
                  Họ và tên khách hàng <span class="required" style="color:red;">*</span>
                </label>
                <div class="col-md-6 col-sm-6">
                  <input type="text" id="cname" name="cname" required="required" class="form-control" placeholder="Nhập tên khách hàng" value="<?php echo htmlspecialchars($cname); ?>">
                </div>
              </div>

              <!-- Số điện thoại -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="cphone">
                  Số điện thoại <span class="required" style="color:red;">*</span>
                </label>
                <div class="col-md-6 col-sm-6">
                  <input type="text" id="cphone" name="cphone" required="required" class="form-control" placeholder="VD: 0901234567" value="<?php echo htmlspecialchars($cphone); ?>">
                </div>
              </div>

              <!-- Giới tính -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="cgender">
                  Giới tính
                </label>
                <div class="col-md-6 col-sm-6">
                  <select name="cgender" id="cgender" class="form-control">
                    <option value="" <?php echo (empty($cgender) || $cgender == 'Chưa xác định') ? 'selected' : ''; ?>>-- Chưa xác định --</option>
                    <option value="Nam" <?php echo ($cgender == 'Nam') ? 'selected' : ''; ?>>Nam</option>
                    <option value="Nữ" <?php echo ($cgender == 'Nữ') ? 'selected' : ''; ?>>Nữ</option>
                    <option value="Khác" <?php echo ($cgender == 'Khác') ? 'selected' : ''; ?>>Khác</option>
                  </select>
                </div>
              </div>

              <!-- Chi nhánh -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="cbranch">
                  Chi nhánh
                </label>
                <div class="col-md-6 col-sm-6">
                  <input type="text" list="branch_list" id="cbranch" name="cbranch" class="form-control" placeholder="Chọn hoặc nhập chi nhánh" value="<?php echo htmlspecialchars($cbranch); ?>">
                  <datalist id="branch_list">
                    <?php if (!empty($branches)): ?>
                      <?php foreach ($branches as $br): 
                        $br_val = is_array($br) ? (isset($br['cbranch']) ? $br['cbranch'] : '') : $br;
                        if (!empty($br_val)):
                      ?>
                        <option value="<?php echo htmlspecialchars($br_val); ?>">
                      <?php endif; endforeach; ?>
                    <?php endif; ?>
                  </datalist>
                </div>
              </div>

              <!-- Nhóm khách hàng -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="cgroup">
                  Nhóm khách hàng
                </label>
                <div class="col-md-6 col-sm-6">
                  <input type="text" id="cgroup" name="cgroup" class="form-control" placeholder="VD: Hội viên, Khách lẻ..." value="<?php echo htmlspecialchars($cgroup); ?>">
                </div>
              </div>

              <!-- Nguồn khách hàng -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="csource">
                  Nguồn tiếp cận
                </label>
                <div class="col-md-6 col-sm-6">
                  <input type="text" id="csource" name="csource" class="form-control" placeholder="VD: Facebook, Giới thiệu, Website..." value="<?php echo htmlspecialchars($csource); ?>">
                </div>
              </div>

              <!-- Ngày tham gia -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="djoin_date">
                  Ngày tham gia
                </label>
                <div class="col-md-6 col-sm-6">
                  <input type="text" id="djoin_date" name="djoin_date" class="form-control" placeholder="YYYY-MM-DD HH:mm:ss" value="<?php echo htmlspecialchars($djoin_date); ?>">
                  <small class="text-muted">Định dạng: Năm-Tháng-Ngày Giờ:Phút:Giây (VD: 2026-03-15 10:30:00)</small>
                </div>
              </div>

              <!-- Trạng thái -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="nstatus">
                  Trạng thái hoạt động
                </label>
                <div class="col-md-6 col-sm-6">
                  <select name="nstatus" id="nstatus" class="form-control">
                    <option value="1" <?php echo ($nstatus == 1) ? 'selected' : ''; ?>>Đang hoạt động</option>
                    <option value="0" <?php echo ($nstatus == 0) ? 'selected' : ''; ?>>Tạm ngưng</option>
                  </select>
                </div>
              </div>

              <!-- Ghi chú -->
              <div class="item form-group">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="cnote">
                  Ghi chú
                </label>
                <div class="col-md-6 col-sm-6">
                  <textarea id="cnote" name="cnote" class="form-control" rows="4" placeholder="Nhập ghi chú hoặc thông tin bổ sung..."><?php echo htmlspecialchars($cnote); ?></textarea>
                </div>
              </div>

              <div class="ln_solid"></div>

              <!-- Nút bấm submit -->
              <div class="item form-group">
                <div class="col-md-6 col-sm-6 offset-md-3" style="margin-top: 10px;">
                  <button type="submit" class="btn btn-primary" style="padding: 8px 24px; font-weight: 600;">
                    <i class="fa fa-save"></i> Lưu cập nhật
                  </button>
                  <a href="<?php echo $link_cancel; ?>" class="btn btn-default" style="padding: 8px 18px;">
                    <i class="fa fa-times"></i> Hủy bỏ
                  </a>
                </div>
              </div>

              <input name="hidden_nid" type="hidden" value="<?php echo $nid; ?>" />
              <input name="hidden_event" type="hidden" value="<?php echo $event; ?>" />
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- /page content -->
