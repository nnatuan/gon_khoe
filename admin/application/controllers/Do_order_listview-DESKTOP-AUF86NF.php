<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * =================================================================
 * Gọn Khoẻ CMS - Controller: Danh Sách Đơn Hàng (Order List View)
 * =================================================================
 */
class do_order_listview extends CI_Controller
{ 	 
	var $m_nid_user_login   = '';
	var $m_link_page  		= '';
	var $m_event         	= '';
	var $m_where_clause   	= '';
	var $m_orderby_clause 	= '';
	var $m_orderby_sort   	= 'DESC';
	var $m_sort_img   		= '';
		
	var $m_total_row  		= 0;
	var $m_total_page 		= 0;
	var $m_current_page  	= 1;
	var $m_row_per_page     = 10;
	var $m_message			= '';

	// Bộ lọc tìm kiếm
	var $m_txtf_ccode		= '';
	var $m_txtf_cfullname	= '';
	var $m_txtf_cphone		= '';
	var $m_cbof_cbranch		= '';
	var $m_cbof_nstatus		= '';
	var $m_cdate_from		= '';
	var $m_cdate_to			= '';

	var $m_obj_data_view    = array();
	var $m_stats			= array();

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
		
		$this->load->model('order_model');
		$this->config->check_system_login = '1'; 
	}	

	function f_sort($field_name, $orderby_sort)
	{
		$this->m_orderby_clause = $field_name;
		$this->m_orderby_sort   = $orderby_sort;
		$this->do_process();
	}

	function index()
	{
		$this->do_process();
	}

	private function do_process()
	{
		$this->get_data();
		$this->calculate_data();
		$this->do_business();
		$this->destroy_data();
	}

	private function get_data()
	{
		$this->m_nid_user_login = Fget_userdata('session_nid_user');
		$this->m_link_page      = base_url() . 'index.php/do_order_listview';
		$this->m_event          = 'view';

		// Lấy số dòng trên trang
		if ($this->input->post('txt_row_per_page')) {
			$rpp = intval($this->input->post('txt_row_per_page'));
			if ($rpp > 0 && $rpp <= 500) {
				$this->m_row_per_page = $rpp;
			}
		}

		// Lấy trang hiện tại
		if ($this->input->post('txt_current_page')) {
			$cp = intval($this->input->post('txt_current_page'));
			if ($cp > 0) {
				$this->m_current_page = $cp;
			}
		}

		// Xử lý các nút bấm
		$btn = $this->input->post('hidden_button');
		if ($btn == 'btn_delete') {
			$this->delete();
		} elseif ($btn == 'btn_reset') {
			$this->m_txtf_ccode     = '';
			$this->m_txtf_cfullname  = '';
			$this->m_txtf_cphone     = '';
			$this->m_cbof_cbranch    = '';
			$this->m_cbof_nstatus    = '';
			$this->m_cdate_from      = '';
			$this->m_cdate_to        = '';
			$this->m_current_page    = 1;
		} elseif ($btn == 'btn_previous') {
			if ($this->m_current_page > 1) {
				$this->m_current_page--;
			}
		} elseif ($btn == 'btn_next') {
			$this->m_current_page++;
		} elseif ($btn == 'btn_filter') {
			$this->m_current_page = 1;
		}

		// Nhận giá trị filter nếu không phải reset
		if ($btn != 'btn_reset') {
			if ($this->input->post('txtf_ccode') !== FALSE) {
				$this->m_txtf_ccode = trim($this->input->post('txtf_ccode'));
			} elseif ($this->input->get('txtf_ccode') !== FALSE) {
				$this->m_txtf_ccode = trim($this->input->get('txtf_ccode'));
			}

			if ($this->input->post('txtf_cfullname') !== FALSE) {
				$this->m_txtf_cfullname = trim($this->input->post('txtf_cfullname'));
			} elseif ($this->input->get('txtf_cfullname') !== FALSE) {
				$this->m_txtf_cfullname = trim($this->input->get('txtf_cfullname'));
			}

			if ($this->input->post('txtf_cphone') !== FALSE) {
				$this->m_txtf_cphone = trim($this->input->post('txtf_cphone'));
			} elseif ($this->input->get('phone') !== FALSE) {
				$this->m_txtf_cphone = trim($this->input->get('phone'));
			} elseif ($this->input->get('txtf_cphone') !== FALSE) {
				$this->m_txtf_cphone = trim($this->input->get('txtf_cphone'));
			}

			if ($this->input->post('cbof_cbranch') !== FALSE) {
				$this->m_cbof_cbranch = trim($this->input->post('cbof_cbranch'));
			} elseif ($this->input->get('cbof_cbranch') !== FALSE) {
				$this->m_cbof_cbranch = trim($this->input->get('cbof_cbranch'));
			}

			if ($this->input->post('cbof_nstatus') !== FALSE) {
				$this->m_cbof_nstatus = trim($this->input->post('cbof_nstatus'));
			}
			if ($this->input->post('cdate_from') !== FALSE) {
				$this->m_cdate_from = trim($this->input->post('cdate_from'));
			}
			if ($this->input->post('cdate_to') !== FALSE) {
				$this->m_cdate_to = trim($this->input->post('cdate_to'));
			}
		}
	}

	private function get_where_string()
	{
		$str_where = ' WHERE 1=1 ';

		if ($this->m_txtf_ccode != '') {
			$str_where .= " AND (ccode LIKE '%" . addslashes($this->m_txtf_ccode) . "%') ";
			$str_where .= " AND (ccode LIKE '%" . addslashes($this->m_txtf_ccode) . "%' OR cmember_code LIKE '%" . addslashes($this->m_txtf_ccode) . "%' OR cmember_code2 LIKE '%" . addslashes($this->m_txtf_ccode) . "%') ";
		}
		if ($this->m_txtf_cfullname != '') {
			$str_where .= " AND (cfullname LIKE '%" . addslashes($this->m_txtf_cfullname) . "%') ";
		}
		if ($this->m_txtf_cphone != '') {
			$str_where .= " AND (cphone LIKE '%" . addslashes($this->m_txtf_cphone) . "%') ";
		}
		if ($this->m_cbof_cbranch != '') {
			$str_where .= " AND (cbranch = '" . addslashes($this->m_cbof_cbranch) . "') ";
		}
		if ($this->m_cbof_nstatus !== '') {
			$str_where .= " AND (nstatus = '" . addslashes($this->m_cbof_nstatus) . "') ";
		}
		if ($this->m_cdate_from != '') {
			$str_where .= " AND (dorder_date >= '" . addslashes($this->m_cdate_from) . " 00:00:00') ";
		}
		if ($this->m_cdate_to != '') {
			$str_where .= " AND (dorder_date <= '" . addslashes($this->m_cdate_to) . " 23:59:59') ";
		}

		return $str_where;
	}

	private function calculate_data()
	{
		$this->m_where_clause = $this->get_where_string();
		
		// Tổng số dòng
		$this->m_total_row = $this->order_model->get_count_listview($this->m_where_clause);
		
		// Tổng số trang
		if ($this->m_total_row > 0) {
			$this->m_total_page = ceil($this->m_total_row / $this->m_row_per_page);
		} else {
			$this->m_total_page = 0;
		}

		if ($this->m_current_page > $this->m_total_page && $this->m_total_page > 0) {
			$this->m_current_page = $this->m_total_page;
		}

		// Sắp xếp
		if ($this->m_orderby_clause == '') {
			$this->m_orderby_clause = 'dorder_date DESC, nid DESC';
		} else {
			$this->m_orderby_clause = $this->m_orderby_clause . ' ' . $this->m_orderby_sort;
		}

		// Lấy danh sách hiển thị
		$this->m_obj_data_view = $this->order_model->get_listview(
			$this->m_where_clause,
			$this->m_orderby_clause,
			$this->m_row_per_page,
			$this->m_current_page,
			$this->m_total_row
		);

		// Thống kê doanh thu bộ lọc
		$this->m_stats = $this->order_model->get_order_summary_stats($this->m_where_clause);
	}

	private function do_business()
	{
		$data = array();
		$data['link_page']          = $this->m_link_page;
		$data['txt_row_per_page']   = $this->m_row_per_page;
		$data['txt_current_page']   = $this->m_current_page;
		$data['txt_total_page']     = $this->m_total_page;
		$data['total_row']          = $this->m_total_row;
		
		$data['event']              = $this->m_event;
		$data['txtf_ccode']         = $this->m_txtf_ccode;
		$data['txtf_cfullname']     = $this->m_txtf_cfullname;
		$data['txtf_cphone']        = $this->m_txtf_cphone;
		$data['cbof_cbranch']       = $this->m_cbof_cbranch;
		$data['cbof_nstatus']       = $this->m_cbof_nstatus;
		$data['cdate_from']         = $this->m_cdate_from;
		$data['cdate_to']           = $this->m_cdate_to;
		
		$data['branch_list']        = $this->order_model->get_distinct_branches();
		$data['stats']              = $this->m_stats;
		$data['data_view']          = $this->m_obj_data_view;
		$data['m_message']          = $this->m_message;
		
		$data['menu']               = Fget_menu_html($this->m_nid_user_login);
		$data['menu_active']        = 'order';

		$this->load->view('order_view/index', $data);
	}

	private function destroy_data()
	{
	}

	private function delete()
	{
		if (isset($_POST['chk']) && is_array($_POST['chk'])) {
			$arr_chk = $_POST['chk'];
			$deleted_cnt = 0;
			foreach ($arr_chk as $item) {
				$item_id = intval($item);
				if ($item_id > 0) {
					$this->order_model->delete_byid($item_id);
					$deleted_cnt++;
				}
			}
			$this->m_message = "Đã xóa thành công {$deleted_cnt} đơn hàng được chọn.";
		}
	}
}
