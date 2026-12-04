<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3 style="font-size:21px;font-weight:bold;color:#0E3B54;"><i class="fa fa-map-marker"></i> QUẢN LÝ CƠ SỞ &amp; ĐIỂM ĐỐI TÁC</h3>
      </div>
    </div>
    <div class="clearfix"></div>

    <?php if (!empty($m_message)): ?>
    <div class="alert alert-success alert-dismissible" role="alert" style="margin-top:10px;">
      <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($m_message); ?>
      <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    <?php endif; ?>

    <div class="row">
      <div class="col-md-12 col-sm-12">
        <div class="x_panel" style="border-radius:8px;">
          <div class="x_title">
            <h2>Danh sách Trung tâm &amp; Điểm đối tác thí điểm</h2>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
              <div style="font-size:12.5px;color:#555;">
                <i class="fa fa-info-circle text-info"></i> Bật/tắt độc lập từng điểm: <strong>Nháp</strong> (ẩn hoàn toàn) • <strong>Minh họa</strong> (hiển thị mẫu, noindex, khóa đặt lịch) • <strong>Đang hoạt động</strong> (công khai chính thức).
              </div>
              <div>
                <button type="button" class="btn btn-primary btn-sm" onclick="openLocationModal(null);" style="margin:0;">
                  <i class="fa fa-plus"></i> Thêm điểm mới
                </button>
              </div>
            </div>

            <div class="table-responsive" style="overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:6px;border:1px solid #e5e7eb;">
              <table class="table table-striped table-bordered" style="width:100%;min-width:1180px;margin-bottom:0;font-size:13px;">
                <thead>
                  <tr style="background:#f8fafc;color:#334155;">
                    <th style="width:45px;text-align:center;white-space:nowrap;">#</th>
                    <th style="width:100px;white-space:nowrap;">Loại điểm</th>
                    <th style="min-width:180px;white-space:nowrap;">Tên &amp; Đường dẫn (Slug)</th>
                    <th style="min-width:220px;white-space:nowrap;">Tiêu đề H1 &amp; Địa chỉ</th>
                    <th style="width:120px;white-space:nowrap;">Nguồn CHECK</th>
                    <th style="width:155px;text-align:center;white-space:nowrap;">Trạng thái công bố</th>
                    <th style="width:130px;text-align:center;white-space:nowrap;">Nhận lịch hẹn</th>
                    <th style="width:95px;text-align:center;white-space:nowrap;">Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($locations)): $idx = 1; foreach ($locations as $loc):
                    $st = $loc['cstatus'];
                    $st_label = ($st === 'active') ? 'Đang hoạt động' : (($st === 'draft') ? 'Nháp (Ẩn)' : 'Minh họa');
                    $st_class = ($st === 'active') ? 'label-success' : (($st === 'draft') ? 'label-default' : 'label-warning');
                    $front_url = str_replace('admin/', '', base_url()) . 'dia-diem/' . $loc['cslug'];
                  ?>
                  <tr>
                    <td style="text-align:center;vertical-align:middle;"><?php echo $idx++; ?></td>
                    <td style="vertical-align:middle;white-space:nowrap;">
                      <span class="label <?php echo ($loc['clocation_type']==='center') ? 'label-primary' : 'label-info'; ?>">
                        <?php echo strtoupper(htmlspecialchars($loc['clocation_type'])); ?>
                      </span>
                    </td>
                    <td style="vertical-align:middle;">
                      <strong><?php echo htmlspecialchars($loc['cname']); ?></strong><br>
                      <a href="<?php echo htmlspecialchars($front_url); ?>" target="_blank" style="font-size:11.5px;color:#0E3B54;">
                        /dia-diem/<?php echo htmlspecialchars($loc['cslug']); ?> <i class="fa fa-external-link"></i>
                      </a>
                    </td>
                    <td style="vertical-align:middle;">
                      <div style="font-weight:600;color:#1e293b;"><?php echo htmlspecialchars($loc['ch1_title']); ?></div>
                      <div style="font-size:11.5px;color:#64748b;margin-top:2px;"><?php echo htmlspecialchars($loc['caddress']); ?></div>
                    </td>
                    <td style="vertical-align:middle;white-space:nowrap;">
                      <code><?php echo htmlspecialchars($loc['ccheck_src']); ?></code>
                    </td>
                    <td style="text-align:center;vertical-align:middle;white-space:nowrap;">
                      <div class="btn-group">
                        <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                          <span class="label <?php echo $st_class; ?>" style="margin-right:3px;"><?php echo $st_label; ?></span> <span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-right">
                          <li><a href="<?php echo base_url() . 'index.php/do_location_listview/f_set_status/' . $loc['nid'] . '/draft'; ?>"><span class="label label-default">Nháp</span> Ẩn khỏi web &amp; SEO</a></li>
                          <li><a href="<?php echo base_url() . 'index.php/do_location_listview/f_set_status/' . $loc['nid'] . '/demo'; ?>"><span class="label label-warning">Minh họa</span> Xem mẫu, khóa đặt lịch</a></li>
                          <li><a href="<?php echo base_url() . 'index.php/do_location_listview/f_set_status/' . $loc['nid'] . '/active'; ?>"><span class="label label-success">Hoạt động</span> Công khai chính thức</a></li>
                        </ul>
                      </div>
                    </td>
                    <td style="text-align:center;vertical-align:middle;white-space:nowrap;">
                      <?php if ($st !== 'active'): ?>
                        <span class="label label-default" title="Cần bật Đang hoạt động trước"><i class="fa fa-lock"></i> Đang khóa</span>
                      <?php elseif (intval($loc['nallow_booking']) === 1): ?>
                        <a href="<?php echo base_url() . 'index.php/do_location_listview/f_toggle_booking/' . $loc['nid'] . '/0'; ?>" class="btn btn-success btn-xs"><i class="fa fa-check"></i> Đang mở</a>
                      <?php else: ?>
                        <a href="<?php echo base_url() . 'index.php/do_location_listview/f_toggle_booking/' . $loc['nid'] . '/1'; ?>" class="btn btn-default btn-xs"><i class="fa fa-ban"></i> Đang tắt</a>
                      <?php endif; ?>
                    </td>
                    <td style="text-align:center;vertical-align:middle;white-space:nowrap;">
                      <div style="display:inline-flex;align-items:center;justify-content:center;gap:4px;">
                        <button type="button" onclick='openLocationModal(<?php echo htmlspecialchars(json_encode($loc), ENT_QUOTES, "UTF-8"); ?>)' class="btn btn-info btn-xs" style="margin:0;padding:3px 7px;" title="Chỉnh sửa"><i class="fa fa-pencil"></i></button>
                        <a href="<?php echo base_url() . 'index.php/do_location_listview/f_delete_one/' . $loc['nid']; ?>" onclick="return confirm('Xóa hồ sơ điểm này?');" class="btn btn-danger btn-xs" style="margin:0;padding:3px 7px;" title="Xóa"><i class="fa fa-trash"></i></a>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; else: ?>
                  <tr>
                    <td colspan="8" style="text-align:center;padding:25px;color:#888;">Chưa có dữ liệu điểm nào. Vui lòng chạy file SQL khởi tạo hoặc bấm "Thêm điểm mới".</td>
                  </tr>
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

<!-- MODAL THÊM / SỬA HỒ SƠ ĐIỂM -->
<div class="modal fade" id="locationEditModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form method="post" action="<?php echo base_url(); ?>index.php/do_location_listview/f_save" class="modal-content">
      <div class="modal-header" style="background:#0E3B54;color:#fff;display:flex;align-items:center;justify-content:space-between;">
        <h4 class="modal-title" id="locModalTitle" style="margin:0;"><i class="fa fa-map-marker"></i> Cập nhật hồ sơ Cơ sở / Điểm đối tác</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff;opacity:0.9;margin:0;padding:4px 8px;line-height:1;">&times;</button>
      </div>
      <div class="modal-body" style="max-height:72vh;overflow-y:auto;">
        <input type="hidden" name="nid" id="loc-nid" value="0">
        <div class="row">
          <div class="col-md-4 form-group">
            <label>Loại điểm</label>
            <select name="clocation_type" id="loc-type" class="form-control input-sm">
              <option value="center">Trung tâm Gọn Khỏe (center)</option>
              <option value="gym">Điểm đối tác Gym (gym)</option>
              <option value="spa">Điểm đối tác Spa (spa)</option>
            </select>
          </div>
          <div class="col-md-4 form-group">
            <label>Tên điểm *</label>
            <input type="text" name="cname" id="loc-name" required class="form-control input-sm">
          </div>
          <div class="col-md-4 form-group">
            <label>Đường dẫn Slug * (VD: fitup-gym)</label>
            <input type="text" name="cslug" id="loc-slug" required class="form-control input-sm">
          </div>
        </div>
        <div class="row">
          <div class="col-md-8 form-group">
            <label>Tiêu đề H1 trang chi tiết *</label>
            <input type="text" name="ch1_title" id="loc-h1" required class="form-control input-sm">
          </div>
          <div class="col-md-4 form-group">
            <label>Mã nguồn CHECK (src)</label>
            <input type="text" name="ccheck_src" id="loc-src" placeholder="fitup_gym" class="form-control input-sm">
          </div>
        </div>
        <div class="form-group">
          <label>Mô tả ngắn (trên thẻ Giới thiệu &amp; Danh sách)</label>
          <input type="text" name="cshort_desc" id="loc-short" class="form-control input-sm">
        </div>
        <div class="form-group">
          <label>Mô tả chi tiết đầu trang điểm</label>
          <textarea name="cdescription" id="loc-desc" rows="2" class="form-control input-sm"></textarea>
        </div>
        <div class="row">
          <div class="col-md-6 form-group">
            <label>Đường dẫn hình ảnh (VD: images/fitup-gym-demo.jpg)</label>
            <input type="text" name="cimage" id="loc-image" class="form-control input-sm">
          </div>
          <div class="col-md-6 form-group">
            <label>Mô tả ảnh (Alt chuẩn SEO)</label>
            <input type="text" name="cimage_alt" id="loc-alt" class="form-control input-sm">
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 form-group">
            <label>Địa chỉ</label>
            <input type="text" name="caddress" id="loc-address" class="form-control input-sm">
          </div>
          <div class="col-md-6 form-group">
            <label>Link bản đồ Google Maps</label>
            <input type="text" name="cmap_url" id="loc-map" class="form-control input-sm">
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 form-group">
            <label>Giờ mở cửa / tiếp nhận</label>
            <input type="text" name="cworking_hours" id="loc-hours" class="form-control input-sm">
          </div>
          <div class="col-md-4 form-group">
            <label>Đầu mối phụ trách</label>
            <input type="text" name="ccontact_name" id="loc-contact" class="form-control input-sm">
          </div>
          <div class="col-md-4 form-group">
            <label>SĐT liên hệ</label>
            <input type="text" name="ccontact_phone" id="loc-phone" class="form-control input-sm">
          </div>
        </div>
        <div class="row">
          <div class="col-md-4 form-group">
            <label>Trạng thái công bố</label>
            <select name="cstatus" id="loc-status" class="form-control input-sm">
              <option value="draft">Nháp (Ẩn hoàn toàn)</option>
              <option value="demo">Minh họa (Noindex, khóa đặt lịch)</option>
              <option value="active">Đang hoạt động (Công khai)</option>
            </select>
          </div>
          <div class="col-md-4 form-group">
            <label>Cho phép nhận lịch hẹn</label>
            <select name="nallow_booking" id="loc-allow" class="form-control input-sm">
              <option value="0">Tắt nhận lịch</option>
              <option value="1">Bật nhận lịch (khi Đang hoạt động)</option>
            </select>
          </div>
          <div class="col-md-4 form-group">
            <label>Nhãn nút đặt lịch phụ</label>
            <input type="text" name="ccta_booking_label" id="loc-cta" placeholder="Đặt lịch trải nghiệm" class="form-control input-sm">
          </div>
        </div>
        <div class="form-group">
          <label>Danh sách trải nghiệm / dịch vụ (JSON: đặt "enabled":1 để mở, 0 để ẩn)</label>
          <textarea name="cservices_json" id="loc-services" rows="4" class="form-control input-sm" style="font-family:monospace;font-size:12px;"></textarea>
        </div>
        <div class="form-group">
          <label>Câu hỏi thường gặp FAQ (JSON: [{"q":"...","a":"..."}])</label>
          <textarea name="cfaq_json" id="loc-faq" rows="3" class="form-control input-sm" style="font-family:monospace;font-size:12px;"></textarea>
        </div>
        <input type="hidden" name="norder" id="loc-order" value="1">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Đóng</button>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-save"></i> Lưu thay đổi</button>
      </div>
    </form>
  </div>
</div>

<script>
function openLocationModal(loc) {
  document.getElementById('loc-nid').value      = loc ? loc.nid : 0;
  document.getElementById('loc-type').value     = loc ? loc.clocation_type : 'gym';
  document.getElementById('loc-name').value     = loc ? loc.cname : '';
  document.getElementById('loc-slug').value     = loc ? loc.cslug : '';
  document.getElementById('loc-h1').value       = loc ? loc.ch1_title : '';
  document.getElementById('loc-src').value      = loc ? (loc.ccheck_src || '') : '';
  document.getElementById('loc-short').value    = loc ? (loc.cshort_desc || '') : '';
  document.getElementById('loc-desc').value     = loc ? (loc.cdescription || '') : '';
  document.getElementById('loc-image').value    = loc ? (loc.cimage || '') : '';
  document.getElementById('loc-alt').value      = loc ? (loc.cimage_alt || '') : '';
  document.getElementById('loc-address').value  = loc ? (loc.caddress || '') : '';
  document.getElementById('loc-map').value      = loc ? (loc.cmap_url || '') : '';
  document.getElementById('loc-hours').value    = loc ? (loc.cworking_hours || '') : '';
  document.getElementById('loc-contact').value  = loc ? (loc.ccontact_name || '') : '';
  document.getElementById('loc-phone').value    = loc ? (loc.ccontact_phone || '') : '';
  document.getElementById('loc-status').value   = loc ? (loc.cstatus || 'demo') : 'demo';
  document.getElementById('loc-allow').value    = loc ? (loc.nallow_booking || '0') : '0';
  document.getElementById('loc-cta').value      = loc ? (loc.ccta_booking_label || '') : '';
  document.getElementById('loc-services').value = loc ? (loc.cservices_json || '[]') : '[]';
  document.getElementById('loc-faq').value      = loc ? (loc.cfaq_json || '[]') : '[]';
  document.getElementById('loc-order').value    = loc ? (loc.norder || 1) : 10;
  $('#locationEditModal').modal('show');
}
</script>
<!-- /page content -->
