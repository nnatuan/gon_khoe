<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * =================================================================
 * Gọn Khỏe CMS - Customer Member Controller (do_member_listview)
 * Quản lý danh sách khách hàng thành viên (gon_khoe_tmember)
 * =================================================================
 */

class do_member_listview extends CI_Controller
{
	var $m_nid_user_login   = '';
	var $m_link_page        = '';
	var $m_event            = 'view';
	var $m_where_clause     = '';
	var $m_orderby_clause   = '';

	var $m_total_row        = 0;
	var $m_total_page       = 0;
	var $m_current_page     = 1;
	var $m_row_per_page     = 10; // Mặc định hiển thị 10 dòng / 1 trang

	// Bộ lọc tìm kiếm
	var $m_txtf_cname       = '';
	var $m_txtf_cphone      = '';
	var $m_txtf_ccode       = '';
	var $m_cbof_cbranch     = '';
	var $m_cbof_nstatus     = '';

	var $m_obj_data_view    = array();

	function __construct()
	{
		parent::__construct();
		session_start();
		$this->load->database();

		$this->load->helper('ap_db');
		$this->load->helper('ap_function');
		$this->load->helper('ap_html');
		$this->load->helper('ap_view');
		$this->load->helper('ap_object');

		$this->load->model('member_model');
		$this->m_link_page = base_url() . 'index.php/do_member_listview';

		// Kiểm tra đăng nhập
		$this->config->check_system_login = '1';
	}

	function index()
	{
		$this->do_process();
	}

	function f_set_status($nid, $status)
	{
		$data = array('nstatus' => intval($status));
		$this->member_model->update_bynid($nid, $data);
		redirect(base_url() . 'index.php/do_member_listview');
	}

	function f_delete_one($nid)
	{
		$this->member_model->delete_byid(intval($nid));
		redirect(base_url() . 'index.php/do_member_listview');
	}

	function f_save_ajax()
	{
		header('Content-Type: application/json; charset=utf-8');
		$nid = intval($this->input->post('nid'));
		if ($nid <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Mã khách hàng không hợp lệ.'));
			return;
		}

		$data = array(
			'cname'      => trim($this->input->post('cname')),
			'ccode'      => trim($this->input->post('ccode')),
			'cphone'     => trim($this->input->post('cphone')),
			'cgender'    => trim($this->input->post('cgender')),
			'cbranch'    => trim($this->input->post('cbranch')),
			'cgroup'     => trim($this->input->post('cgroup')),
			'csource'    => trim($this->input->post('csource')),
			'cnote'      => trim($this->input->post('cnote')),
			'nstatus'    => intval($this->input->post('nstatus')),
			'ddate02'    => date('Y-m-d H:i:s')
		);

		$join_date_raw = trim($this->input->post('djoin_date'));
		if (!empty($join_date_raw)) {
			$dt = DateTime::createFromFormat('Y-m-d H:i:s', $join_date_raw);
			if (!$dt) $dt = DateTime::createFromFormat('Y-m-d', $join_date_raw);
			if (!$dt) $dt = DateTime::createFromFormat('d/m/Y H:i:s', $join_date_raw);
			if (!$dt) $dt = DateTime::createFromFormat('d/m/Y', $join_date_raw);
			if ($dt) {
				$data['djoin_date'] = $dt->format('Y-m-d H:i:s');
			}
		}

		$this->member_model->update_bynid($nid, $data);
		echo json_encode(array('status' => 'success', 'message' => 'Cập nhật thông tin khách hàng thành công!'));
	}

	function f_get_orders_ajax($nid)
	{
		header('Content-Type: application/json; charset=utf-8');
		$nid = intval($nid);
		if ($nid <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Mã khách hàng không hợp lệ.'));
			return;
		}

		$member = $this->member_model->get_byid($nid);
		if (empty($member)) {
			echo json_encode(array('status' => 'error', 'message' => 'Không tìm thấy dữ liệu khách hàng.'));
			return;
		}

		$phone = !empty($member['cphone']) ? trim($member['cphone']) : '';
		$code  = !empty($member['ccode']) ? trim($member['ccode']) : '';
		$code2 = !empty($member['ccode2']) ? trim($member['ccode2']) : '';

		$res = $this->member_model->get_orders_and_details_by_member($phone, $code, $code2);

		// Format các đơn hàng
		$formatted_orders = array();
		foreach ($res['orders'] as $ord) {
			$payments = array();
			if ($ord['fpay_cash'] > 0) $payments[] = 'Tiền mặt: ' . number_format($ord['fpay_cash']);
			if ($ord['fpay_transfer'] > 0) $payments[] = 'CK: ' . number_format($ord['fpay_transfer']);
			if ($ord['fpay_atm'] > 0) $payments[] = 'ATM: ' . number_format($ord['fpay_atm']);
			if ($ord['fpay_mpos'] > 0) $payments[] = 'MPOS: ' . number_format($ord['fpay_mpos']);
			if ($ord['fpay_momo'] > 0) $payments[] = 'Momo: ' . number_format($ord['fpay_momo']);
			if ($ord['fpay_payon'] > 0) $payments[] = 'Payon: ' . number_format($ord['fpay_payon']);
			if ($ord['fpay_payoo'] > 0 || $ord['fpay_payoo_qr'] > 0) $payments[] = 'Payoo: ' . number_format($ord['fpay_payoo'] + $ord['fpay_payoo_qr']);
			if ($ord['fpay_home_credit'] > 0) $payments[] = 'HomeCredit: ' . number_format($ord['fpay_home_credit']);
			if ($ord['fpay_point_tt'] > 0) $payments[] = 'Điểm TT: ' . number_format($ord['fpay_point_tt']);
			if ($ord['fpay_other'] > 0) $payments[] = 'Khác: ' . number_format($ord['fpay_other']);

			$formatted_orders[] = array(
				'nid'             => $ord['nid'],
				'ccode'           => $ord['ccode'],
				'dorder_date'     => !empty($ord['dorder_date']) ? date('d/m/Y H:i', strtotime($ord['dorder_date'])) : '',
				'cbranch'         => $ord['cbranch'],
				'ftotal_price'    => number_format($ord['ftotal_price']) . ' đ',
				'fdiscount'       => ($ord['fdiscount'] > 0 ? ('-' . number_format($ord['fdiscount']) . ' đ') : '0 đ'),
				'ftotal_amount'   => number_format($ord['ftotal_amount']) . ' đ',
				'payments'        => !empty($payments) ? implode(', ', $payments) : 'Chưa ghi nhận',
				'nstatus'         => intval($ord['nstatus']),
				'status_label'    => ($ord['nstatus'] == 1 ? 'Hoàn tất' : 'Tạm hoãn'),
				'link_edit'       => base_url() . 'index.php/do_order/f_edit/' . $ord['nid']
			);
		}

		// Format các dịch vụ/sản phẩm chi tiết
		$formatted_details = array();
		foreach ($res['details'] as $det) {
			$formatted_details[] = array(
				'nid'             => $det['nid'],
				'corder_code'     => $det['corder_code'],
				'nid_order'       => $det['nid_order'],
				'cproduct_name'   => $det['cproduct_name'],
				'cproduct_code'   => $det['cproduct_code'],
				'ccat_name'       => $det['ccat_name'],
				'nquantity'       => $det['nquantity'],
				'nso_buoi_lt'     => $det['nso_buoi_lt'],
				'fprice'          => number_format($det['fprice']) . ' đ',
				'fdiscount'       => ($det['fdiscount'] > 0 ? ('-' . number_format($det['fdiscount']) . ' đ') : '0 đ'),
				'fsubtotal'       => number_format($det['fsubtotal']) . ' đ',
				'ccommission'     => $det['ccommission'],
				'cnote'           => $det['cnote'],
				'dorder_date'     => !empty($det['dorder_date']) ? date('d/m/Y H:i', strtotime($det['dorder_date'])) : '',
				'cbranch'         => $det['cbranch'],
				'link_order'      => base_url() . 'index.php/do_order/f_edit/' . $det['nid_order']
			);
		}

		echo json_encode(array(
			'status'                => 'success',
			'member'                => array(
				'nid'               => $member['nid'],
				'cname'             => $member['cname'],
				'cphone'            => $member['cphone'],
				'ccode'             => $member['ccode'],
				'cbranch'           => $member['cbranch']
			),
			'order_count'           => $res['order_count'],
			'service_count'         => $res['service_count'],
			'total_spent_formatted' => number_format($res['total_spent']) . ' đ',
			'orders'                => $formatted_orders,
			'details'               => $formatted_details,
			'order_filter_url'      => base_url() . 'index.php/do_order_listview?phone=' . urlencode($phone)
		));
	}

	function do_process()
	{
		$this->get_data();
		$this->caculate_data();
		$this->do_business();
		$this->destroy_data();
	}

	private function f_set_cookie($cookie_name, $cookie_value)
	{
		return dbset_cookie('cookie_member_listview_' . $cookie_name, $cookie_value);
	}

	private function f_get_cookie($cookie_name)
	{
		return dbget_cookie('cookie_member_listview_' . $cookie_name);
	}

	private function get_data()
	{
		$this->m_nid_user_login = Fget_userdata('session_nid_user');
		$this->m_event = 'view';
		$this->m_link_page = base_url() . 'index.php/do_member_listview';

		// Khôi phục giá trị bộ lọc từ Cookie
		$this->m_txtf_cname    = $this->f_get_cookie('m_txtf_cname');
		$this->m_txtf_cphone   = $this->f_get_cookie('m_txtf_cphone');
		$this->m_txtf_ccode    = $this->f_get_cookie('m_txtf_ccode');
		$this->m_cbof_cbranch  = $this->f_get_cookie('m_cbof_cbranch');
		$this->m_cbof_nstatus  = $this->f_get_cookie('m_cbof_nstatus');

		if (isset($_POST['hidden_button']))
		{
			$hidden_button = $_POST['hidden_button'];
			switch ($hidden_button)
			{
				case "btn_filter":
					$this->m_txtf_cname    = isset($_POST['txtf_cname']) ? trim($_POST['txtf_cname']) : '';
					$this->m_txtf_cphone   = isset($_POST['txtf_cphone']) ? trim($_POST['txtf_cphone']) : '';
					$this->m_txtf_ccode    = isset($_POST['txtf_ccode']) ? trim($_POST['txtf_ccode']) : '';
					$this->m_cbof_cbranch  = isset($_POST['cbof_cbranch']) ? trim($_POST['cbof_cbranch']) : '';
					$this->m_cbof_nstatus  = isset($_POST['cbof_nstatus']) ? trim($_POST['cbof_nstatus']) : '';
					$this->m_current_page  = 1;

					$this->f_set_cookie('m_txtf_cname', $this->m_txtf_cname);
					$this->f_set_cookie('m_txtf_cphone', $this->m_txtf_cphone);
					$this->f_set_cookie('m_txtf_ccode', $this->m_txtf_ccode);
					$this->f_set_cookie('m_cbof_cbranch', $this->m_cbof_cbranch);
					$this->f_set_cookie('m_cbof_nstatus', $this->m_cbof_nstatus);
					break;

				case "btn_delete":
					if (isset($_POST['chk']) && is_array($_POST['chk']))
					{
						foreach ($_POST['chk'] as $nid_item)
						{
							$this->member_model->delete_byid(intval($nid_item));
						}
					}
					break;

				case "btn_add":
					redirect(base_url() . 'index.php/do_member/f_add');
					break;

				case "btn_row_per_page":
					if (isset($_POST['txt_row_per_page']))
					{
						$this->m_row_per_page = max(1, Fconvert_to_int($_POST['txt_row_per_page']));
						$this->m_current_page = 1;
					}
					break;

				case "btn_page_number":
					$this->m_current_page = isset($_POST['txt_current_page']) ? max(1, Fconvert_to_int($_POST['txt_current_page'])) : 1;
					break;

				case "btn_next":
					$cur = isset($_POST['txt_current_page']) ? Fconvert_to_int($_POST['txt_current_page']) : 1;
					$this->m_current_page = $cur + 1;
					break;

				case "btn_previous":
					$cur = isset($_POST['txt_current_page']) ? Fconvert_to_int($_POST['txt_current_page']) : 1;
					$this->m_current_page = max(1, $cur - 1);
					break;
			}
		}
	}

	private function caculate_data()
	{
		$where = " WHERE view.nid > 0 ";

		if (!empty($this->m_txtf_cname))
		{
			$where .= " AND view.cname LIKE '%" . $this->db->escape_like_str($this->m_txtf_cname) . "%' ";
		}

		if (!empty($this->m_txtf_cphone))
		{
			$where .= " AND view.cphone LIKE '%" . $this->db->escape_like_str($this->m_txtf_cphone) . "%' ";
		}

		if (!empty($this->m_txtf_ccode))
		{
			$where .= " AND view.ccode LIKE '%" . $this->db->escape_like_str($this->m_txtf_ccode) . "%' ";
		}

		if (!empty($this->m_cbof_cbranch) && $this->m_cbof_cbranch !== '-1')
		{
			$where .= " AND view.cbranch = '" . $this->db->escape_str($this->m_cbof_cbranch) . "' ";
		}

		if ($this->m_cbof_nstatus !== '' && $this->m_cbof_nstatus !== null && $this->m_cbof_nstatus !== '-1')
		{
			$where .= " AND view.nstatus = " . intval($this->m_cbof_nstatus) . " ";
		}

		$this->m_where_clause = $where;
		$this->m_total_row = $this->member_model->get_count_listview($this->m_where_clause);
		$this->m_total_page = ($this->m_total_row > 0) ? ceil($this->m_total_row / $this->m_row_per_page) : 1;

		if ($this->m_current_page > $this->m_total_page)
		{
			$this->m_current_page = $this->m_total_page;
		}
		if ($this->m_current_page < 1)
		{
			$this->m_current_page = 1;
		}

		$this->m_orderby_clause = ' view.nid DESC ';
		$this->m_obj_data_view = $this->member_model->get_listview(
			$this->m_where_clause,
			$this->m_orderby_clause,
			$this->m_row_per_page,
			$this->m_current_page,
			$this->m_total_row
		);
	}

	private function do_business()
	{
		$base_cond = " WHERE view.nid > 0 ";
		$data['stat_total']    = $this->member_model->get_count_listview($base_cond);
		$data['stat_active']   = $this->member_model->get_count_listview($base_cond . " AND view.nstatus = 1 ");
		$data['stat_inactive'] = $this->member_model->get_count_listview($base_cond . " AND view.nstatus = 0 ");

		// Danh sách chi nhánh cho bộ lọc
		$data['branches']      = $this->member_model->get_distinct_branches();

		$data['event']              = $this->m_event;
		$data['link_page']          = $this->m_link_page;
		$data['data_view']          = $this->m_obj_data_view;
		$data['total_row']          = $this->m_total_row;
		$data['txt_total_page']     = $this->m_total_page;
		$data['txt_current_page']   = $this->m_current_page;
		$data['txt_row_per_page']   = $this->m_row_per_page;

		// Bộ lọc inputs
		$data['txtf_cname']         = $this->m_txtf_cname;
		$data['txtf_cphone']        = $this->m_txtf_cphone;
		$data['txtf_ccode']         = $this->m_txtf_ccode;
		$data['cbof_cbranch']       = $this->m_cbof_cbranch;
		$data['cbof_nstatus']       = $this->m_cbof_nstatus;

		// Labels & buttons
		$data['btn_filter']         = 'Lọc';
		$data['btn_choose']         = 'Chọn';
		$data['lbl_rows_per_page']  = 'Số dòng/trang';
		$data['msg_confirm_before_delete'] = 'Bạn có chắc chắn muốn xóa các khách hàng đã chọn?';
		$data['msg_invalid_before_delete'] = 'Vui lòng chọn ít nhất một khách hàng để xóa.';

		$this->load->view('member_view/index', $data);
	}

	private function destroy_data()
	{
	}
}
