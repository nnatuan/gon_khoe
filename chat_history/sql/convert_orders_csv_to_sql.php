<?php
/**
 * ====================================================================
 * Gọn Khỏe by Qcare - Chuyển đổi Báo cáo Đơn hàng CSV sang SQL
 * 
 * Nguồn dữ liệu:
 *   1. data/bao_cao_chung_chi_nhanh_binh_duong.csv
 *   2. data/bao_cao_chung_chi_nhanh_hcm.csv
 *   3. data/bao_cao_chung_chi_nhanh_long_an.csv
 *   4. gon_khoe_tmember.sql (Đối chiếu mã KH / SĐT để map nid_member)
 * 
 * Đầu ra:
 *   - database_orders_schema.sql
 *   - import_1_categories.sql
 *   - import_2_products.sql
 *   - import_3_orders.sql
 *   - import_4_order_details.sql
 *   - import_all_orders.sql
 *   - BAO_CAO_TONG_HOP_DON_HANG_ORDERS.md
 * ====================================================================
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);
set_time_limit(0);
ini_set('memory_limit', '1024M');

$start_time = microtime(true);

$root_dir = __DIR__;
$data_dir = $root_dir . '/data';
$member_sql_path = $root_dir . '/gon_khoe_tmember.sql';

$csv_files = array(
    'Bình Dương' => $data_dir . '/bao_cao_chung_chi_nhanh_binh_duong.csv',
    'Hồ Chí Minh' => $data_dir . '/bao_cao_chung_chi_nhanh_hcm.csv',
    'Long An'     => $data_dir . '/bao_cao_chung_chi_nhanh_long_an.csv'
);

function clean_phone($phone) {
    $p = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($p) >= 9) {
        if (substr($p, 0, 2) === '84') {
            $p = '0' . substr($p, 2);
        }
    }
    return $p;
}

function parse_date_to_sql($date_raw) {
    $date_raw = trim($date_raw);
    if (empty($date_raw)) return 'NULL';
    if (preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})(\s+(\d{1,2}):(\d{1,2})(:(\d{1,2}))?)?#', $date_raw, $m)) {
        $day   = intval($m[1]);
        $month = intval($m[2]);
        $year  = intval($m[3]);
        $hour  = isset($m[5]) ? intval($m[5]) : 0;
        $min   = isset($m[6]) ? intval($m[6]) : 0;
        $sec   = isset($m[8]) ? intval($m[8]) : 0;
        return sprintf("'%04d-%02d-%02d %02d:%02d:%02d'", $year, $month, $day, $hour, $min, $sec);
    }
    $ts = strtotime($date_raw);
    if ($ts && $ts > 0) {
        return "'" . date('Y-m-d H:i:s', $ts) . "'";
    }
    return 'NULL';
}

function sql_escape($val) {
    if ($val === null) return 'NULL';
    $val = trim($val);
    if ($val === '') return "''";
    $search = array("\\", "\0", "\n", "\r", "\x1a", "'", '"');
    $replace = array("\\\\", "\\0", "\\n", "\\r", "\\Z", "\'", '\"');
    return "'" . str_replace($search, $replace, $val) . "'";
}

function clean_num($val) {
    if ($val === null || $val === '') return 0;
    $val = str_replace(array(',', ' '), '', trim($val));
    return is_numeric($val) ? floatval($val) : 0;
}

// ====================================================================
// BƯỚC 1: ĐỌC DỮ LIỆU TỪ gon_khoe_tmember.sql ĐỂ XÂY DỰNG BẢNG TRA CỨU
// ====================================================================
$member_code_to_id = array();
$member_phone_to_id = array();
$total_members = 0;

if (file_exists($member_sql_path)) {
    $h_mem = fopen($member_sql_path, 'r');
    if ($h_mem) {
        while (($line = fgets($h_mem)) !== false) {
            $line = trim($line);
            if (stripos($line, 'INSERT INTO `gon_khoe_tmember`') !== 0 && stripos($line, 'INSERT INTO gon_khoe_tmember') !== 0) {
                continue;
            }
            $pos = strpos($line, 'VALUES');
            if ($pos === false) continue;
            $val_str = substr($line, $pos + 6);
            $val_str = trim($val_str, " ();\r\n");
            $cols = str_getcsv($val_str, ',', "'");
            if (count($cols) >= 8) {
                $nid    = intval(trim($cols[0]));
                $ccode  = trim($cols[2]);
                $cphone = trim($cols[7]);

                if (!empty($ccode)) {
                    $member_code_to_id[strtoupper($ccode)] = $nid;
                }
                if (!empty($cphone)) {
                    $parts = preg_split('#[/,;|\s]+#', $cphone);
                    foreach ($parts as $part) {
                        $cp = clean_phone($part);
                        if (strlen($cp) >= 9) {
                            $member_phone_to_id[$cp] = $nid;
                        }
                    }
                }
                $total_members++;
            }
        }
        fclose($h_mem);
    }
}

// ====================================================================
// BƯỚC 2: QUÉT 3 FILE CSV ĐỂ TẬP HỢP DANH MỤC & SẢN PHẨM & ĐƠN HÀNG
// ====================================================================
$categories_map  = array(); // ccat_name => ['nid' => x, 'count' => y]
$products_map    = array(); // ccode => array(...)
$orders_map      = array(); // ccode => array( order_data, details => array() )
$branch_stats    = array();
$total_csv_rows  = 0;

$cat_id_counter = 1;
$prod_id_counter = 1;

foreach ($csv_files as $branch_name => $file_path) {
    if (!file_exists($file_path)) {
        continue;
    }

    $branch_stats[$branch_name] = array(
        'rows' => 0,
        'orders' => 0,
        'matched_members' => 0,
        'revenue' => 0.0
    );

    $h_csv = fopen($file_path, 'r');
    if (!$h_csv) continue;

    // Bỏ qua dòng tiêu đề
    $header = fgetcsv($h_csv, 0, ',');

    while (($row = fgetcsv($h_csv, 0, ',')) !== false) {
        $total_csv_rows++;
        $branch_stats[$branch_name]['rows']++;

        if (count($row) < 14) continue;

        $order_code   = trim($row[0]);
        if (empty($order_code)) continue;

        $date_raw     = trim($row[1]);
        $mem_code     = trim($row[2]);
        $mem_code2    = trim($row[3]);
        $cust_name    = trim($row[4]);
        $cust_group   = trim($row[5]);
        $cust_email   = trim($row[6]);
        $cust_phone   = trim($row[7]);
        $cust_address = trim($row[8]);
        $cust_source  = trim($row[9]);

        $prod_code2   = trim($row[10]);
        $prod_code    = trim($row[11]);
        $prod_name    = trim($row[12]);
        $cat_name     = trim($row[13]);
        $qty          = clean_num(isset($row[14]) ? $row[14] : 0);
        $so_buoi_lt   = clean_num(isset($row[15]) ? $row[15] : 0);
        $prod_price   = clean_num(isset($row[16]) ? $row[16] : 0);
        $prod_disc    = clean_num(isset($row[17]) ? $row[17] : 0);
        $prod_subtot  = clean_num(isset($row[18]) ? $row[18] : 0);

        $order_price  = clean_num(isset($row[19]) ? $row[19] : 0);
        $order_disc   = clean_num(isset($row[20]) ? $row[20] : 0);
        $order_vat    = clean_num(isset($row[21]) ? $row[21] : 0);
        $order_amount = clean_num(isset($row[22]) ? $row[22] : 0);

        $pay_atm      = clean_num(isset($row[23]) ? $row[23] : 0);
        $pay_transfer = clean_num(isset($row[24]) ? $row[24] : 0);
        $pay_momo     = clean_num(isset($row[25]) ? $row[25] : 0);
        $pay_mpos     = clean_num(isset($row[26]) ? $row[26] : 0);
        $pay_payon    = clean_num(isset($row[27]) ? $row[27] : 0);
        $pay_payoo    = clean_num(isset($row[28]) ? $row[28] : 0);
        $pay_payoo_qr = clean_num(isset($row[29]) ? $row[29] : 0);
        $pay_cash     = clean_num(isset($row[30]) ? $row[30] : 0);
        $pay_home_cr  = clean_num(isset($row[31]) ? $row[31] : 0);
        $pay_other    = clean_num(isset($row[32]) ? $row[32] : 0);
        $pay_tt       = clean_num(isset($row[33]) ? $row[33] : 0);
        $pay_reward   = clean_num(isset($row[34]) ? $row[34] : 0);

        $commission   = isset($row[35]) ? trim($row[35]) : '';
        $note         = isset($row[36]) ? trim($row[36]) : '';
        $branch       = isset($row[37]) && !empty(trim($row[37])) ? trim($row[37]) : ('Chi nhánh ' . $branch_name);

        // 1. Nhóm Dịch Vụ / Sản Phẩm (tcat_product)
        $cat_id = 0;
        if (!empty($cat_name)) {
            if (!isset($categories_map[$cat_name])) {
                $categories_map[$cat_name] = array(
                    'nid' => $cat_id_counter++,
                    'ccat_products' => $cat_name,
                    'count' => 0
                );
            }
            $categories_map[$cat_name]['count']++;
            $cat_id = $categories_map[$cat_name]['nid'];
        }

        // 2. Dịch Vụ / Sản Phẩm (tproducts)
        $prod_id = 0;
        if (!empty($prod_code) || !empty($prod_name)) {
            $pk = !empty($prod_code) ? $prod_code : ('AUTO-' . md5($prod_name));
            if (!isset($products_map[$pk])) {
                $products_map[$pk] = array(
                    'nid'              => $prod_id_counter++,
                    'ccode'            => $prod_code,
                    'ccode2'           => $prod_code2,
                    'cproducts'        => $prod_name,
                    'nid_cat_products' => $cat_id,
                    'ccat_name'        => $cat_name,
                    'fprice'           => $prod_price,
                    'nso_buoi_lt'      => intval($so_buoi_lt),
                    'nstatus'          => 1
                );
            } else {
                if ($prod_price > $products_map[$pk]['fprice']) {
                    $products_map[$pk]['fprice'] = $prod_price;
                }
                if ($so_buoi_lt > $products_map[$pk]['nso_buoi_lt']) {
                    $products_map[$pk]['nso_buoi_lt'] = intval($so_buoi_lt);
                }
                if (empty($products_map[$pk]['nid_cat_products']) && $cat_id > 0) {
                    $products_map[$pk]['nid_cat_products'] = $cat_id;
                    $products_map[$pk]['ccat_name'] = $cat_name;
                }
            }
            $prod_id = $products_map[$pk]['nid'];
        }

        // 3. Quản lý Đơn hàng (torder - Snapshot độc lập toàn bộ thông tin KH)
        if (!isset($orders_map[$order_code])) {
            $orders_map[$order_code] = array(
                'ccode'            => $order_code,
                'dorder_date'      => $date_raw,
                'cmember_code'     => $mem_code,
                'cmember_code2'    => $mem_code2,
                'cfullname'        => $cust_name,
                'cphone'           => $cust_phone,
                'cemail'           => $cust_email,
                'caddress'         => $cust_address,
                'csource'          => $cust_source,
                'cgroup'           => $cust_group,
                'cbranch'          => $branch,
                'ftotal_price'     => $order_price,
                'fdiscount'        => $order_disc,
                'fvat'             => $order_vat,
                'ftotal_amount'    => $order_amount,
                'fpay_atm'         => $pay_atm,
                'fpay_transfer'    => $pay_transfer,
                'fpay_momo'        => $pay_momo,
                'fpay_mpos'        => $pay_mpos,
                'fpay_payon'       => $pay_payon,
                'fpay_payoo'       => $pay_payoo,
                'fpay_payoo_qr'    => $pay_payoo_qr,
                'fpay_cash'        => $pay_cash,
                'fpay_home_credit' => $pay_home_cr,
                'fpay_other'       => $pay_other,
                'fpay_point_tt'    => $pay_tt,
                'fpay_point_reward'=> $pay_reward,
                'cnote'            => $note,
                'details'          => array()
            );
        } else {
            // Cập nhật giá trị tài chính nếu dòng này có số liệu lớn hơn
            if ($order_amount > 0 && $orders_map[$order_code]['ftotal_amount'] == 0) {
                $orders_map[$order_code]['ftotal_price']  = $order_price;
                $orders_map[$order_code]['fdiscount']     = $order_disc;
                $orders_map[$order_code]['fvat']          = $order_vat;
                $orders_map[$order_code]['ftotal_amount'] = $order_amount;
                $orders_map[$order_code]['fpay_atm']         = $pay_atm;
                $orders_map[$order_code]['fpay_transfer']    = $pay_transfer;
                $orders_map[$order_code]['fpay_momo']        = $pay_momo;
                $orders_map[$order_code]['fpay_mpos']        = $pay_mpos;
                $orders_map[$order_code]['fpay_payon']       = $pay_payon;
                $orders_map[$order_code]['fpay_payoo']       = $pay_payoo;
                $orders_map[$order_code]['fpay_payoo_qr']    = $pay_payoo_qr;
                $orders_map[$order_code]['fpay_cash']        = $pay_cash;
                $orders_map[$order_code]['fpay_home_credit'] = $pay_home_cr;
                $orders_map[$order_code]['fpay_other']       = $pay_other;
                $orders_map[$order_code]['fpay_point_tt']    = $pay_tt;
                $orders_map[$order_code]['fpay_point_reward']= $pay_reward;
            }
            if (empty($orders_map[$order_code]['cmember_code']) && !empty($mem_code)) {
                $orders_map[$order_code]['cmember_code'] = $mem_code;
            }
            if (empty($orders_map[$order_code]['cfullname']) && !empty($cust_name)) {
                $orders_map[$order_code]['cfullname'] = $cust_name;
            }
            if (empty($orders_map[$order_code]['cphone']) && !empty($cust_phone)) {
                $orders_map[$order_code]['cphone'] = $cust_phone;
            }
            if (empty($orders_map[$order_code]['cnote']) && !empty($note)) {
                $orders_map[$order_code]['cnote'] = $note;
            } else if (!empty($note) && strpos($orders_map[$order_code]['cnote'], $note) === false) {
                $orders_map[$order_code]['cnote'] .= "\n" . $note;
            }
        }

        // 5. Thêm Chi tiết Đơn hàng (torder_detail)
        if (!empty($prod_code) || !empty($prod_name) || $qty > 0 || $prod_subtot > 0) {
            $orders_map[$order_code]['details'][] = array(
                'nid_product'    => $prod_id,
                'cproduct_code'  => $prod_code,
                'cproduct_code2' => $prod_code2,
                'cproduct_name'  => $prod_name,
                'ccat_name'      => $cat_name,
                'nquantity'      => ($qty > 0) ? intval($qty) : 1,
                'nso_buoi_lt'    => intval($so_buoi_lt),
                'fprice'         => $prod_price,
                'fdiscount'      => $prod_disc,
                'fsubtotal'      => $prod_subtot,
                'ccommission'    => $commission,
                'cnote'          => $note,
                'dorder_date'    => $date_raw,
                'cbranch'        => $branch
            );
        }
    }
    fclose($h_csv);
}

// Thống kê doanh thu và đơn hàng theo chi nhánh
$total_orders = count($orders_map);
$total_matched_orders = 0;
$total_revenue = 0.0;
$total_details_count = 0;

$order_id_counter = 1;
foreach ($orders_map as $code => &$od) {
    $od['nid'] = $order_id_counter++;
    $br = $od['cbranch'];
    if (strpos($br, 'Bình Dương') !== false) {
        $br_key = 'Bình Dương';
    } else if (strpos($br, 'Hồ Chí Minh') !== false || strpos($br, 'HCM') !== false) {
        $br_key = 'Hồ Chí Minh';
    } else if (strpos($br, 'Long An') !== false) {
        $br_key = 'Long An';
    } else {
        $br_key = $br;
    }

    if (isset($branch_stats[$br_key])) {
        $branch_stats[$br_key]['orders']++;
        if (!empty($od['cmember_code'])) {
            $branch_stats[$br_key]['matched_members']++;
        }
        $branch_stats[$br_key]['revenue'] += $od['ftotal_amount'];
    }

    if (!empty($od['cmember_code'])) {
        $total_matched_orders++;
    }
    $total_revenue += $od['ftotal_amount'];
    $total_details_count += count($od['details']);
}
unset($od);

// ====================================================================
// BƯỚC 3: XUẤT CÁC FILE SQL
// ====================================================================

// 1. FILE NHÓM SẢN PHẨM: import_1_categories.sql
$fp_cat = fopen($root_dir . '/import_1_categories.sql', 'w');
fwrite($fp_cat, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n");
fwrite($fp_cat, "-- ----------------------------\n-- Records of gon_khoe_tcat_product (" . count($categories_map) . " items)\n-- ----------------------------\n");

$cat_rows = array();
foreach ($categories_map as $cat) {
    $cat_rows[] = sprintf(
        "(%d, %s, NULL, 1, current_timestamp(), NULL)",
        $cat['nid'],
        sql_escape($cat['ccat_products'])
    );
    if (count($cat_rows) >= 500) {
        fwrite($fp_cat, "INSERT INTO `gon_khoe_tcat_product` (`nid`, `ccat_products`, `ccode`, `nstatus`, `ddate01`, `cnote`) VALUES\n" . implode(",\n", $cat_rows) . ";\n");
        $cat_rows = array();
    }
}
if (!empty($cat_rows)) {
    fwrite($fp_cat, "INSERT INTO `gon_khoe_tcat_product` (`nid`, `ccat_products`, `ccode`, `nstatus`, `ddate01`, `cnote`) VALUES\n" . implode(",\n", $cat_rows) . ";\n");
}
fclose($fp_cat);

// 2. FILE SẢN PHẨM: import_2_products.sql
$fp_prod = fopen($root_dir . '/import_2_products.sql', 'w');
fwrite($fp_prod, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n");
fwrite($fp_prod, "-- ----------------------------\n-- Records of gon_khoe_tproducts (" . count($products_map) . " items)\n-- ----------------------------\n");

$prod_rows = array();
foreach ($products_map as $prod) {
    $prod_rows[] = sprintf(
        "(%d, %s, %s, %s, %d, %s, %s, %d, 1, current_timestamp())",
        $prod['nid'],
        sql_escape($prod['ccode']),
        sql_escape($prod['ccode2']),
        sql_escape($prod['cproducts']),
        $prod['nid_cat_products'],
        sql_escape($prod['ccat_name']),
        number_format($prod['fprice'], 2, '.', ''),
        $prod['nso_buoi_lt']
    );
    if (count($prod_rows) >= 500) {
        fwrite($fp_prod, "INSERT INTO `gon_khoe_tproducts` (`nid`, `ccode`, `ccode2`, `cproducts`, `nid_cat_products`, `ccat_name`, `fprice`, `nso_buoi_lt`, `nstatus`, `ddate01`) VALUES\n" . implode(",\n", $prod_rows) . ";\n");
        $prod_rows = array();
    }
}
if (!empty($prod_rows)) {
    fwrite($fp_prod, "INSERT INTO `gon_khoe_tproducts` (`nid`, `ccode`, `ccode2`, `cproducts`, `nid_cat_products`, `ccat_name`, `fprice`, `nso_buoi_lt`, `nstatus`, `ddate01`) VALUES\n" . implode(",\n", $prod_rows) . ";\n");
}
fclose($fp_prod);

// 3. FILE ĐƠN HÀNG: import_3_orders.sql
$fp_ord = fopen($root_dir . '/import_3_orders.sql', 'w');
fwrite($fp_ord, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n");
fwrite($fp_ord, "-- ----------------------------\n-- Records of gon_khoe_torder (" . count($orders_map) . " orders)\n-- ----------------------------\n");

$ord_rows = array();
foreach ($orders_map as $od) {
    $ord_rows[] = sprintf(
        "(%d, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, 1, current_timestamp())",
        $od['nid'],
        sql_escape($od['ccode']),
        parse_date_to_sql($od['dorder_date']),
        sql_escape($od['cmember_code']),
        sql_escape($od['cmember_code2']),
        sql_escape($od['cfullname']),
        sql_escape($od['cphone']),
        sql_escape($od['cemail']),
        sql_escape($od['caddress']),
        sql_escape($od['csource']),
        sql_escape($od['cgroup']),
        sql_escape($od['cbranch']),
        number_format($od['ftotal_price'], 2, '.', ''),
        number_format($od['fdiscount'], 2, '.', ''),
        number_format($od['fvat'], 2, '.', ''),
        number_format($od['ftotal_amount'], 2, '.', ''),
        number_format($od['fpay_atm'], 2, '.', ''),
        number_format($od['fpay_transfer'], 2, '.', ''),
        number_format($od['fpay_momo'], 2, '.', ''),
        number_format($od['fpay_mpos'], 2, '.', ''),
        number_format($od['fpay_payon'], 2, '.', ''),
        number_format($od['fpay_payoo'], 2, '.', ''),
        number_format($od['fpay_payoo_qr'], 2, '.', ''),
        number_format($od['fpay_cash'], 2, '.', ''),
        number_format($od['fpay_home_credit'], 2, '.', ''),
        number_format($od['fpay_other'], 2, '.', ''),
        number_format($od['fpay_point_tt'], 2, '.', ''),
        number_format($od['fpay_point_reward'], 2, '.', ''),
        sql_escape($od['cnote'])
    );
    if (count($ord_rows) >= 500) {
        fwrite($fp_ord, "INSERT INTO `gon_khoe_torder` (`nid`, `ccode`, `dorder_date`, `cmember_code`, `cmember_code2`, `cfullname`, `cphone`, `cemail`, `caddress`, `csource`, `cgroup`, `cbranch`, `ftotal_price`, `fdiscount`, `fvat`, `ftotal_amount`, `fpay_atm`, `fpay_transfer`, `fpay_momo`, `fpay_mpos`, `fpay_payon`, `fpay_payoo`, `fpay_payoo_qr`, `fpay_cash`, `fpay_home_credit`, `fpay_other`, `fpay_point_tt`, `fpay_point_reward`, `cnote`, `nstatus`, `ddate01`) VALUES\n" . implode(",\n", $ord_rows) . ";\n");
        $ord_rows = array();
    }
}
if (!empty($ord_rows)) {
    fwrite($fp_ord, "INSERT INTO `gon_khoe_torder` (`nid`, `ccode`, `dorder_date`, `cmember_code`, `cmember_code2`, `cfullname`, `cphone`, `cemail`, `caddress`, `csource`, `cgroup`, `cbranch`, `ftotal_price`, `fdiscount`, `fvat`, `ftotal_amount`, `fpay_atm`, `fpay_transfer`, `fpay_momo`, `fpay_mpos`, `fpay_payon`, `fpay_payoo`, `fpay_payoo_qr`, `fpay_cash`, `fpay_home_credit`, `fpay_other`, `fpay_point_tt`, `fpay_point_reward`, `cnote`, `nstatus`, `ddate01`) VALUES\n" . implode(",\n", $ord_rows) . ";\n");
}
fclose($fp_ord);

// 4. FILE CHI TIẾT ĐƠN HÀNG: import_4_order_details.sql
$fp_det = fopen($root_dir . '/import_4_order_details.sql', 'w');
fwrite($fp_det, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n");
fwrite($fp_det, "-- ----------------------------\n-- Records of gon_khoe_torder_detail (" . $total_details_count . " lines)\n-- ----------------------------\n");

$det_id_counter = 1;
$det_rows = array();

foreach ($orders_map as $od) {
    $order_id = $od['nid'];
    $order_code = $od['ccode'];

    foreach ($od['details'] as $item) {
        $det_rows[] = sprintf(
            "(%d, %d, %s, %d, %s, %s, %s, %s, %d, %d, %s, %s, %s, %s, %s, %s, %s, current_timestamp())",
            $det_id_counter++,
            $order_id,
            sql_escape($order_code),
            $item['nid_product'],
            sql_escape($item['cproduct_code']),
            sql_escape($item['cproduct_code2']),
            sql_escape($item['cproduct_name']),
            sql_escape($item['ccat_name']),
            $item['nquantity'],
            $item['nso_buoi_lt'],
            number_format($item['fprice'], 2, '.', ''),
            number_format($item['fdiscount'], 2, '.', ''),
            number_format($item['fsubtotal'], 2, '.', ''),
            sql_escape($item['ccommission']),
            sql_escape($item['cnote']),
            parse_date_to_sql($item['dorder_date']),
            sql_escape($item['cbranch'])
        );

        if (count($det_rows) >= 500) {
            fwrite($fp_det, "INSERT INTO `gon_khoe_torder_detail` (`nid`, `nid_order`, `corder_code`, `nid_product`, `cproduct_code`, `cproduct_code2`, `cproduct_name`, `ccat_name`, `nquantity`, `nso_buoi_lt`, `fprice`, `fdiscount`, `fsubtotal`, `ccommission`, `cnote`, `dorder_date`, `cbranch`, `ddate01`) VALUES\n" . implode(",\n", $det_rows) . ";\n");
            $det_rows = array();
        }
    }
}
if (!empty($det_rows)) {
    fwrite($fp_det, "INSERT INTO `gon_khoe_torder_detail` (`nid`, `nid_order`, `corder_code`, `nid_product`, `cproduct_code`, `cproduct_code2`, `cproduct_name`, `ccat_name`, `nquantity`, `nso_buoi_lt`, `fprice`, `fdiscount`, `fsubtotal`, `ccommission`, `cnote`, `dorder_date`, `cbranch`, `ddate01`) VALUES\n" . implode(",\n", $det_rows) . ";\n");
}
fclose($fp_det);

// 5. FILE GỘP TOÀN BỘ: import_all_orders.sql
$fp_all = fopen($root_dir . '/import_all_orders.sql', 'w');
fwrite($fp_all, "/*\n ====================================================================\n Gọn Khỏe by Qcare - Toàn Bộ Dữ Liệu Đơn Hàng & Sản Phẩm (All in One)\n Ngày sinh: " . date('Y-m-d H:i:s') . "\n ====================================================================\n*/\n\n");
fwrite($fp_all, file_get_contents($root_dir . '/database_orders_schema.sql') . "\n\n");
fwrite($fp_all, file_get_contents($root_dir . '/import_1_categories.sql') . "\n\n");
fwrite($fp_all, file_get_contents($root_dir . '/import_2_products.sql') . "\n\n");
fwrite($fp_all, file_get_contents($root_dir . '/import_3_orders.sql') . "\n\n");
fwrite($fp_all, file_get_contents($root_dir . '/import_4_order_details.sql') . "\n\n");
fwrite($fp_all, "SET FOREIGN_KEY_CHECKS = 1;\n");
fclose($fp_all);

// ====================================================================
// BƯỚC 4: TẠO FILE TỔNG HỢP MARKDOWN (.md)
// ====================================================================
$md_content = "# BÁO CÁO TỔNG HỢP DỮ LIỆU ĐƠN HÀNG VÀ SẢN PHẨM GỌN KHỎE\n\n";
$md_content .= "> **Thời gian trích xuất & tổng hợp:** " . date('d/m/Y H:i:s') . "\n";
$md_content .= "> **Nguồn dữ liệu:** 3 Chi nhánh (Bình Dương, Hồ Chí Minh, Long An) & Danh sách khách hàng `gon_khoe_tmember`\n\n";

$md_content .= "---\n\n";
$md_content .= "## 1. TỔNG QUAN DỮ LIỆU ĐÃ TRÍCH XUẤT\n\n";
$md_content .= "| Chỉ số | Giá trị | Ghi chú |\n";
$md_content .= "| :--- | :--- | :--- |\n";
$md_content .= "| **Tổng số dòng CSV đã đọc** | **" . number_format($total_csv_rows) . "** dòng | Cả 3 file báo cáo chi nhánh |\n";
$md_content .= "| **Tổng số Đơn hàng (`torder`)** | **" . number_format($total_orders) . "** đơn | Đã gom nhóm theo `Mã đơn hàng` |\n";
$md_content .= "| **Tổng dòng Chi tiết Đơn hàng (`torder_detail`)** | **" . number_format($total_details_count) . "** dòng | Mỗi dòng là 1 dịch vụ / sản phẩm |\n";
$md_content .= "| **Số đơn hàng có Mã KH (`cmember_code`)** | **" . number_format($total_matched_orders) . "** đơn (" . round(($total_matched_orders / max(1, $total_orders)) * 100, 1) . "%) | Ghi nhận độc lập thông tin Snapshot |\n";
$md_content .= "| **Số nhóm Dịch vụ / Sản phẩm (`tcat_product`)** | **" . number_format(count($categories_map)) . "** nhóm | Tự động phân loại từ cột `Nhóm DV/SP` |\n";
$md_content .= "| **Số Dịch vụ / Sản phẩm (`tproducts`)** | **" . number_format(count($products_map)) . "** DV/SP | Tự động trích xuất từ cột `Mã DV/SP` |\n";
$md_content .= "| **Tổng doanh thu ghi nhận** | **" . number_format($total_revenue) . " VNĐ** | Căn cứ cột `Thành tiền ĐH/TLT` |\n\n";

$md_content .= "---\n\n";
$md_content .= "## 2. PHÂN TÍCH THEO CHI NHÁNH\n\n";
$md_content .= "| Chi nhánh | Số dòng CSV | Số đơn hàng | Khớp khách hàng | Tỷ lệ khớp | Doanh thu ghi nhận (VNĐ) |\n";
$md_content .= "| :--- | :---: | :---: | :---: | :---: | :---: |\n";
foreach ($branch_stats as $b_name => $b_data) {
    $match_pct = round(($b_data['matched_members'] / max(1, $b_data['orders'])) * 100, 1);
    $md_content .= sprintf(
        "| **Chi nhánh %s** | %s | %s | %s | **%s%%** | **%s VNĐ** |\n",
        $b_name,
        number_format($b_data['rows']),
        number_format($b_data['orders']),
        number_format($b_data['matched_members']),
        $match_pct,
        number_format($b_data['revenue'])
    );
}
$md_content .= "\n---\n\n";

$md_content .= "## 3. CẤU TRÚC CÁC BẢNG DỮ LIỆU ĐÃ TẠO\n\n";
$md_content .= "### 3.1. Bảng `gon_khoe_tcat_product` (Nhóm Dịch Vụ / Sản Phẩm)\n";
$md_content .= "- **nid**: Khóa chính tự tăng\n";
$md_content .= "- **ccat_products**: Tên nhóm DV/SP (vd: `YONG HEE`, `Thẻ liệu trình`, `Triệt lông`, `Chăm sóc da`, `Giảm béo`...)\n";
$md_content .= "- **ccode**: Mã nhóm (nếu có)\n";
$md_content .= "- **nstatus**: Trạng thái (1: Hoạt động)\n";
$md_content .= "- **ddate01**: Ngày tạo\n\n";

$md_content .= "### 3.2. Bảng `gon_khoe_tproducts` (Dịch Vụ & Sản Phẩm)\n";
$md_content .= "- **nid**: Khóa chính tự tăng\n";
$md_content .= "- **ccode**: Mã DV/SP (vd: `DV-00723`, `THE-LT-31145`, `DV-00192`...)\n";
$md_content .= "- **ccode2**: Mã DV/SP 2\n";
$md_content .= "- **cproducts**: Tên sản phẩm / dịch vụ\n";
$md_content .= "- **nid_cat_products**: Khóa ngoại liên kết `gon_khoe_tcat_product.nid`\n";
$md_content .= "- **ccat_name**: Tên nhóm để tra cứu nhanh\n";
$md_content .= "- **fprice**: Đơn giá niêm yết\n";
$md_content .= "- **nso_buoi_lt**: Số buổi liệu trình\n";
$md_content .= "- **nstatus**: Trạng thái (1: Đang kinh doanh)\n\n";

$md_content .= "### 3.3. Bảng `gon_khoe_torder` (Đơn Hàng & Doanh Thu - Dữ liệu Snapshot độc lập)\n";
$md_content .= "- **nid**: Khóa chính tự tăng\n";
$md_content .= "- **ccode**: Mã đơn hàng (vd: `ĐH-94079`)\n";
$md_content .= "- **dorder_date**: Ngày giờ lập đơn hàng\n";
$md_content .= "- **cmember_code**, **cmember_code2**: Mã khách hàng gốc (dùng để truy cứu lịch sử khi cần)\n";
$md_content .= "- **cfullname**, **cphone**, **cemail**, **caddress**: Thông tin khách hàng đóng băng tại thời điểm giao dịch\n";
$md_content .= "- **csource**, **cgroup**: Nguồn & nhóm khách hàng\n";
$md_content .= "- **cbranch**: Tên chi nhánh thực hiện\n";
$md_content .= "- **ftotal_price**, **fdiscount**, **fvat**, **ftotal_amount**: Tài chính đơn hàng\n";
$md_content .= "- **fpay_atm**, **fpay_transfer**, **fpay_momo**, **fpay_mpos**, **fpay_payon**, **fpay_payoo**, **fpay_payoo_qr**, **fpay_cash**, **fpay_home_credit**, **fpay_other**, **fpay_point_tt**, **fpay_point_reward**: Các phương thức thanh toán\n";
$md_content .= "- **cnote**: Ghi chú đơn hàng\n\n";

$md_content .= "### 3.4. Bảng `gon_khoe_torder_detail` (Chi Tiết Đơn Hàng)\n";
$md_content .= "- **nid**: Khóa chính tự tăng\n";
$md_content .= "- **nid_order**: Khóa ngoại `gon_khoe_torder.nid`\n";
$md_content .= "- **corder_code**: Mã đơn hàng\n";
$md_content .= "- **nid_product**: Khóa ngoại `gon_khoe_tproducts.nid`\n";
$md_content .= "- **cproduct_code**, **cproduct_name**, **ccat_name**: Thông tin mặt hàng\n";
$md_content .= "- **nquantity**, **nso_buoi_lt**: Số lượng & số buổi\n";
$md_content .= "- **fprice**, **fdiscount**, **fsubtotal**: Đơn giá, giảm giá, thành tiền dòng\n";
$md_content .= "- **ccommission**: Commission nhân viên kỹ thuật\n";
$md_content .= "- **cnote**: Ghi chú dòng\n\n";

$md_content .= "---\n\n";
$md_content .= "## 4. DANH SÁCH FILE SQL ĐÃ SINH RA\n\n";
$md_content .= "Các file SQL đã được lưu trực tiếp vào thư mục gốc của dự án `c:\\xampp\\htdocs\\gon_khoe\\`:\n\n";
$md_content .= "1. **`database_orders_schema.sql`** : Lệnh tạo cấu trúc 4 bảng và các View alias.\n";
$md_content .= "2. **`import_1_categories.sql`** : Dữ liệu bảng nhóm sản phẩm/dịch vụ (`gon_khoe_tcat_product`).\n";
$md_content .= "3. **`import_2_products.sql`** : Dữ liệu bảng sản phẩm/dịch vụ (`gon_khoe_tproducts`).\n";
$md_content .= "4. **`import_3_orders.sql`** : Dữ liệu bảng đơn hàng (`gon_khoe_torder`) đã map `nid_member`.\n";
$md_content .= "5. **`import_4_order_details.sql`** : Dữ liệu chi tiết đơn hàng (`gon_khoe_torder_detail`).\n";
$md_content .= "6. **`import_all_orders.sql`** : File gộp toàn bộ (Cấu trúc + Toàn bộ dữ liệu) để import 1 lần duy nhất trong Navicat / phpMyAdmin.\n\n";

$md_content .= "---\n\n";
$md_content .= "## 5. HƯỚNG DẪN IMPORT VÀO CƠ SỞ DỮ LIỆU\n\n";
$md_content .= "### Cách 1: Import 1 lần qua file gộp (Khuyến nghị)\n";
$md_content .= "1. Mở Navicat / phpMyAdmin / DBeaver và chọn database `gon_khoe`.\n";
$md_content .= "2. Chạy file **`import_all_orders.sql`** (File này đã tích hợp sẵn DDL tạo bảng và dữ liệu 4 bảng theo đúng thứ tự).\n\n";
$md_content .= "### Cách 2: Import từng phần\n";
$md_content .= "1. Chạy `database_orders_schema.sql` để tạo cấu trúc 4 bảng.\n";
$md_content .= "2. Chạy lần lượt `import_1_categories.sql` -> `import_2_products.sql` -> `import_3_orders.sql` -> `import_4_order_details.sql`.\n";

file_put_contents($root_dir . '/BAO_CAO_TONG_HOP_DON_HANG_ORDERS.md', $md_content);

$exec_time = round(microtime(true) - $start_time, 2);

// ====================================================================
// BƯỚC 5: HIỂN THỊ GIAO DIỆN TRANG WEB KHI USER TRUY CẬP
// ====================================================================
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xử Lý Báo Cáo Đơn Hàng Sang SQL - Gọn Khỏe</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body { background: #f0f4f8; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 25px 0; }
        .card { border-radius: 10px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .card-header { background: #0E3B54; color: #fff; font-weight: bold; border-radius: 10px 10px 0 0 !important; }
        .stat-card { border-left: 4px solid #3498db; background: #fff; border-radius: 8px; padding: 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
        .stat-card .count { font-size: 26px; font-weight: bold; color: #0E3B54; }
        .stat-card .label { font-size: 13px; color: #6c757d; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fa fa-database"></i> XỬ LÝ &amp; SINH FILE SQL ĐƠN HÀNG THÀNH CÔNG!</span>
            <span class="badge badge-success px-3 py-2"><i class="fa fa-clock-o"></i> Thời gian xử lý: <?php echo $exec_time; ?>s</span>
        </div>
        <div class="card-body">
            <div class="alert alert-success">
                <h5><i class="fa fa-check-circle"></i> Đã xử lý hoàn tất dữ liệu từ 3 Chi Nhánh và đối chiếu Khách Hàng Thành Viên!</h5>
                Toàn bộ các file SQL và file tài liệu Markdown đã được tạo tại thư mục <code>c:\xampp\htdocs\gon_khoe\</code>.
            </div>

            <!-- HÀNG THỐNG KÊ NHANH -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #3498db;">
                        <div class="label">Tổng dòng CSV xử lý</div>
                        <div class="count"><?php echo number_format($total_csv_rows); ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #2ecc71;">
                        <div class="label">Tổng số đơn hàng (torder)</div>
                        <div class="count"><?php echo number_format($total_orders); ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #f39c12;">
                        <div class="label">Đơn có Mã KH (cmember_code)</div>
                        <div class="count"><?php echo number_format($total_matched_orders); ?> <small style="font-size:14px;color:#27ae60;">(<?php echo round(($total_matched_orders / max(1, $total_orders)) * 100, 1); ?>%)</small></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #e74c3c;">
                        <div class="label">Tổng doanh thu (VNĐ)</div>
                        <div class="count" style="font-size: 20px;"><?php echo number_format($total_revenue); ?></div>
                    </div>
                </div>
            </div>

            <!-- PHÂN TÍCH THEO CHI NHÁNH -->
            <h5 class="mb-3 font-weight-bold"><i class="fa fa-map-marker text-danger"></i> Chi tiết theo Chi Nhánh:</h5>
            <table class="table table-bordered table-striped table-hover mb-4">
                <thead class="thead-light">
                    <tr>
                        <th>Chi nhánh</th>
                        <th class="text-center">Số dòng CSV</th>
                        <th class="text-center">Số đơn hàng</th>
                        <th class="text-center">Khớp khách hàng</th>
                        <th class="text-center">Tỷ lệ khớp</th>
                        <th class="text-right">Doanh thu ghi nhận</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($branch_stats as $b_name => $b_data): 
                        $pct = round(($b_data['matched_members'] / max(1, $b_data['orders'])) * 100, 1);
                    ?>
                    <tr>
                        <td><strong>Chi nhánh <?php echo htmlspecialchars($b_name); ?></strong></td>
                        <td class="text-center"><?php echo number_format($b_data['rows']); ?></td>
                        <td class="text-center font-weight-bold text-primary"><?php echo number_format($b_data['orders']); ?></td>
                        <td class="text-center text-success"><?php echo number_format($b_data['matched_members']); ?></td>
                        <td class="text-center"><span class="badge badge-info"><?php echo $pct; ?>%</span></td>
                        <td class="text-right font-weight-bold text-danger"><?php echo number_format($b_data['revenue']); ?> VNĐ</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- DANH SÁCH FILE SQL ĐÃ XUẤT -->
            <h5 class="mb-3 font-weight-bold"><i class="fa fa-file-code-o text-primary"></i> Các file SQL và Tài liệu đã sinh ra:</h5>
            <ul class="list-group mb-4">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><i class="fa fa-file-text-o text-success"></i> import_all_orders.sql</strong>
                        <div class="text-muted small">File gộp toàn bộ cấu trúc bảng và tất cả dữ liệu (Khuyến nghị dùng để import 1 lần)</div>
                    </div>
                    <span class="badge badge-success badge-pill"><?php echo number_format(filesize($root_dir . '/import_all_orders.sql') / 1024 / 1024, 2); ?> MB</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><i class="fa fa-table text-primary"></i> database_orders_schema.sql</strong>
                        <div class="text-muted small">Cấu trúc 4 bảng: gon_khoe_tcat_product, gon_khoe_tproducts, gon_khoe_torder, gon_khoe_torder_detail + Views</div>
                    </div>
                    <span class="badge badge-primary badge-pill"><?php echo round(filesize($root_dir . '/database_orders_schema.sql') / 1024, 1); ?> KB</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><i class="fa fa-tags text-warning"></i> import_1_categories.sql</strong>
                        <div class="text-muted small">Dữ liệu nhóm dịch vụ / sản phẩm (<?php echo count($categories_map); ?> nhóm)</div>
                    </div>
                    <span class="badge badge-warning badge-pill"><?php echo round(filesize($root_dir . '/import_1_categories.sql') / 1024, 1); ?> KB</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><i class="fa fa-cubes text-info"></i> import_2_products.sql</strong>
                        <div class="text-muted small">Dữ liệu dịch vụ, sản phẩm &amp; thẻ liệu trình (<?php echo count($products_map); ?> sản phẩm)</div>
                    </div>
                    <span class="badge badge-info badge-pill"><?php echo round(filesize($root_dir . '/import_2_products.sql') / 1024, 1); ?> KB</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><i class="fa fa-shopping-cart text-danger"></i> import_3_orders.sql</strong>
                        <div class="text-muted small">Dữ liệu đơn hàng, doanh thu, thanh toán, đã map nid_member (<?php echo number_format($total_orders); ?> đơn)</div>
                    </div>
                    <span class="badge badge-danger badge-pill"><?php echo number_format(filesize($root_dir . '/import_3_orders.sql') / 1024 / 1024, 2); ?> MB</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><i class="fa fa-list-alt text-secondary"></i> import_4_order_details.sql</strong>
                        <div class="text-muted small">Dữ liệu chi tiết từng sản phẩm / dịch vụ của đơn hàng (<?php echo number_format($total_details_count); ?> dòng)</div>
                    </div>
                    <span class="badge badge-secondary badge-pill"><?php echo number_format(filesize($root_dir . '/import_4_order_details.sql') / 1024 / 1024, 2); ?> MB</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><i class="fa fa-book text-dark"></i> BAO_CAO_TONG_HOP_DON_HANG_ORDERS.md</strong>
                        <div class="text-muted small">Tài liệu báo cáo tổng hợp thông tin, cấu trúc bảng và phân tích chi tiết</div>
                    </div>
                    <span class="badge badge-dark badge-pill"><?php echo round(filesize($root_dir . '/BAO_CAO_TONG_HOP_DON_HANG_ORDERS.md') / 1024, 1); ?> KB</span>
                </li>
            </ul>

            <div class="text-center mt-3">
                <a href="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . '/gon_khoe/admin/index.php/do_member_listview'; ?>" class="btn btn-outline-primary mr-2">
                    <i class="fa fa-arrow-left"></i> Quay lại CMS Admin
                </a>
                <button type="button" class="btn btn-success" onclick="location.reload();">
                    <i class="fa fa-refresh"></i> Chạy lại xuất file
                </button>
            </div>
        </div>
    </div>
</div>
</body>
</html>

