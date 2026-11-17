<?php
/**
 * ====================================================================
 * Gọn Khỏe by Qcare - Chuyển đổi DSkhachang.csv sang gon_khoe_tmember
 * ====================================================================
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);
set_time_limit(300);

$csv_path = __DIR__ . '/DSkhachang.csv';
$sql_path = __DIR__ . '/import_members.sql';

if (!file_exists($csv_path)) {
    die("<h3 style='color:red;'>Không tìm thấy file {$csv_path}!</h3>");
}

// 1. Cấu trúc bảng gon_khoe_tmember chuẩn
$create_table_sql = "DROP TABLE IF EXISTS `gon_khoe_tmember`;
CREATE TABLE `gon_khoe_tmember` (
  `nid` int(11) NOT NULL AUTO_INCREMENT,
  `cname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Tên khách hàng',
  `ccode` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Mã khách hàng',
  `ccode2` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Mã khách hàng 2',
  `cbirthday` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Ngày sinh',
  `cgender` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Giới tính',
  `cemail` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Email',
  `cphone` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Số điện thoại',
  `djoin_date` datetime DEFAULT NULL COMMENT 'Ngày tham gia',
  `cgroup` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Nhóm khách hàng',
  `csource` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Nguồn khách hàng',
  `cbranch` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Chi nhánh',
  `cnote` text COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Ghi chú',
  `nstatus` int(11) NOT NULL DEFAULT 1 COMMENT '1: Hoạt động, 0: Tạm ngưng',
  `ddate01` datetime DEFAULT current_timestamp() COMMENT 'Ngày tạo',
  `ddate02` datetime DEFAULT NULL COMMENT 'Ngày cập nhật',
  PRIMARY KEY (`nid`),
  KEY `idx_ccode` (`ccode`),
  KEY `idx_cphone` (`cphone`),
  KEY `idx_cbranch` (`cbranch`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Danh sách khách hàng thành viên Gọn Khỏe';
";

// 2. Đọc và parse dữ liệu từ CSV
$handle = fopen($csv_path, 'r');
if (!$handle) {
    die("<h3 style='color:red;'>Không thể mở file CSV!</h3>");
}

// Đọc dòng tiêu đề (BOM UTF-8 nếu có)
$bom = fread($handle, 3);
if ($bom != "\xEF\xBB\xBF") {
    rewind($handle);
}
$header = fgetcsv($handle);

$rows = array();
$stats = array(
    'total' => 0,
    'branches' => array()
);

while (($data = fgetcsv($handle)) !== false) {
    if (empty(array_filter($data))) continue;

    $cname      = isset($data[0]) ? trim($data[0]) : '';
    $ccode      = isset($data[1]) ? trim($data[1]) : '';
    $ccode2     = isset($data[2]) ? trim($data[2]) : '';
    $cbirthday  = isset($data[3]) ? trim($data[3]) : '';
    $cgender    = isset($data[4]) ? trim($data[4]) : '';
    $cemail     = isset($data[5]) ? trim($data[5]) : '';
    $cphone     = isset($data[6]) ? trim($data[6]) : '';
    $raw_date   = isset($data[7]) ? trim($data[7]) : '';
    $cgroup     = isset($data[8]) ? trim($data[8]) : '';
    $csource    = isset($data[9]) ? trim($data[9]) : '';
    $cbranch    = isset($data[10]) ? trim($data[10]) : '';

    // Chuyển đổi định dạng ngày tham gia (dd/mm/YYYY HH:ii:ss -> YYYY-MM-DD HH:ii:ss)
    $djoin_date = 'NULL';
    if (!empty($raw_date)) {
        $dt = DateTime::createFromFormat('d/m/Y H:i:s', $raw_date);
        if ($dt) {
            $djoin_date = "'" . $dt->format('Y-m-d H:i:s') . "'";
        } else {
            $dt2 = DateTime::createFromFormat('d/m/Y', $raw_date);
            if ($dt2) {
                $djoin_date = "'" . $dt2->format('Y-m-d 00:00:00') . "'";
            } else {
                $djoin_date = "'" . addslashes($raw_date) . "'";
            }
        }
    }

    $b_name = $cbranch ? $cbranch : 'Chưa phân chi nhánh';
    if (!isset($stats['branches'][$b_name])) {
        $stats['branches'][$b_name] = 0;
    }
    $stats['branches'][$b_name] += 1;
    $stats['total']++;

    $rows[] = array(
        'cname'      => addslashes($cname),
        'ccode'      => addslashes($ccode),
        'ccode2'     => addslashes($ccode2),
        'cbirthday'  => addslashes($cbirthday),
        'cgender'    => addslashes($cgender),
        'cemail'     => addslashes($cemail),
        'cphone'     => addslashes($cphone),
        'djoin_date' => $djoin_date,
        'cgroup'     => addslashes($cgroup),
        'csource'    => addslashes($csource),
        'cbranch'    => addslashes($cbranch)
    );
}
fclose($handle);

// 3. Tạo nội dung file SQL hoàn chỉnh (phân cụm 100 dòng / câu lệnh INSERT)
$sql_content = "-- ========================================================\n";
$sql_content .= "-- File SQL Import Danh Sách Khách Hàng vào `gon_khoe_tmember`\n";
$sql_content .= "-- Tổng số bản ghi: " . number_format($stats['total']) . "\n";
$sql_content .= "-- Thời gian tạo: " . date('Y-m-d H:i:s') . "\n";
$sql_content .= "-- ========================================================\n\n";
$sql_content .= "SET NAMES utf8mb4;\n";
$sql_content .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";
$sql_content .= $create_table_sql . "\n\n";

$batch_size = 100;
$chunks = array_chunk($rows, $batch_size);

foreach ($chunks as $chunk) {
    $sql_content .= "INSERT INTO `gon_khoe_tmember` (`cname`, `ccode`, `ccode2`, `cbirthday`, `cgender`, `cemail`, `cphone`, `djoin_date`, `cgroup`, `csource`, `cbranch`, `nstatus`, `ddate01`) VALUES\n";
    $val_lines = array();
    foreach ($chunk as $r) {
        $val_lines[] = "('{$r['cname']}', '{$r['ccode']}', '{$r['ccode2']}', '{$r['cbirthday']}', '{$r['cgender']}', '{$r['cemail']}', '{$r['cphone']}', {$r['djoin_date']}, '{$r['cgroup']}', '{$r['csource']}', '{$r['cbranch']}', 1, NOW())";
    }
    $sql_content .= implode(",\n", $val_lines) . ";\n\n";
}
$sql_content .= "SET FOREIGN_KEY_CHECKS = 1;\n";

// Ghi ra file import_members.sql
file_put_contents($sql_path, $sql_content);

// 4. Nếu người dùng chọn thực thi import trực tiếp vào MySQL
$db_message = '';
$is_imported = false;

if (isset($_GET['do_import']) && $_GET['do_import'] == '1') {
    $db_host = 'localhost';
    $db_user = (isset($_SERVER['HTTP_HOST']) && (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false)) ? 'root' : 'demo';
    $db_pass = ($db_user == 'root') ? '' : '8XoynqWn2p0l5CfPOBQTMtPP1';
    $db_name = ($db_user == 'root') ? 'gon_khoe' : 'demo';

    $conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($conn->connect_error) {
        $db_message = "<div class='alert alert-danger'>Kết nối CSDL thất bại: " . $conn->connect_error . "</div>";
    } else {
        $conn->set_charset('utf8mb4');
        if ($conn->multi_query($sql_content)) {
            do {
                if ($res = $conn->store_result()) {
                    $res->free();
                }
            } while ($conn->more_results() && $conn->next_result());
            $is_imported = true;
            $db_message = "<div class='alert alert-success'><strong>Thành công!</strong> Đã tạo bảng <code>gon_khoe_tmember</code> và import trực tiếp <strong>" . number_format($stats['total']) . "</strong> khách hàng vào CSDL <code>{$db_name}</code>!</div>";
        } else {
            $db_message = "<div class='alert alert-danger'>Lỗi khi thực thi SQL: " . $conn->error . "</div>";
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chuyển đổi CSV sang CSDL gon_khoe_tmember</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 40px 20px; }
        .card { border-radius: 12px; border: none; box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
        .table-custom { font-size: 13px; }
    </style>
</head>
<body>
<div class="container" style="max-width: 900px;">
    <div class="card p-4">
        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
            <div>
                <h3 class="fw-bold text-primary mb-1">🎉 Tạo Bảng &amp; File SQL Thành Công!</h3>
                <div class="text-muted">Dữ liệu từ <code>DSkhachang.csv</code> &bull; Bảng đích: <code>gon_khoe_tmember</code></div>
            </div>
            <a href="import_members.sql" download class="btn btn-primary btn-lg shadow-sm">
                📥 Tải file import_members.sql
            </a>
        </div>

        <?php echo $db_message; ?>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="p-3 bg-light rounded text-center border">
                    <div class="text-muted small text-uppercase fw-bold">Tổng khách hàng</div>
                    <div class="fs-2 fw-bold text-success"><?php echo number_format($stats['total']); ?></div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="p-3 bg-light rounded border">
                    <div class="text-muted small text-uppercase fw-bold mb-2">Thống kê theo Chi nhánh</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach($stats['branches'] as $b => $cnt): ?>
                            <span class="badge bg-white text-dark border p-2">
                                <strong><?php echo htmlspecialchars($b); ?>:</strong> <?php echo number_format($cnt); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- HÀNH ĐỘNG IMPORT -->
        <div class="p-3 bg-primary-subtle rounded border border-primary-subtle mb-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="fw-bold text-primary mb-1">⚡ Thực thi Import tự động vào MySQL</h5>
                    <div class="text-secondary small">Tự động kết nối database <code>gon_khoe</code> và nạp toàn bộ <?php echo number_format($stats['total']); ?> khách hàng vào bảng.</div>
                </div>
                <a href="?do_import=1" class="btn btn-success fw-bold px-4 py-2" onclick="return confirm('Bạn có chắc chắn muốn nạp toàn bộ <?php echo number_format($stats['total']); ?> dòng vào CSDL không?');">
                    🚀 Bấm để Import vào CSDL ngay
                </a>
            </div>
        </div>

        <!-- XEM TRƯỚC 10 DÒNG -->
        <h5 class="fw-bold mb-2">Xem trước 10 bản ghi đầu tiên:</h5>
        <div class="table-responsive border rounded bg-white">
            <table class="table table-hover table-striped table-custom mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tên khách hàng</th>
                        <th>Mã KH</th>
                        <th>Số điện thoại</th>
                        <th>Ngày tham gia</th>
                        <th>Chi nhánh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for($i = 0; $i < min(10, count($rows)); $i++): $r = $rows[$i]; ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><strong><?php echo htmlspecialchars(stripslashes($r['cname'])); ?></strong></td>
                        <td><code><?php echo htmlspecialchars(stripslashes($r['ccode'])); ?></code></td>
                        <td class="text-danger fw-bold"><?php echo htmlspecialchars(stripslashes($r['cphone'])); ?></td>
                        <td><?php echo str_replace("'", "", $r['djoin_date']); ?></td>
                        <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars(stripslashes($r['cbranch'])); ?></span></td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-center text-muted small">
            Đường dẫn file SQL đã tạo sẵn trên máy: <code><?php echo htmlspecialchars($sql_path); ?></code>
        </div>
    </div>
</div>
</body>
</html>

