<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * =================================================================
 * Gọn Khoẻ CMS - Fast Track Patient Medical History Controller
 * Quản lý danh sách bệnh nhân kê khai tiền sử y tế (tfast_track)
 * =================================================================
 */   

class do_fast_track_listview extends CI_Controller
{ 	 
	var $m_nid_user_login   = ''; 
	var $m_link_page  		= ''; 
	var $m_event         	= ''; 				
	var $m_where_clause   	= ''; 			
	var $m_orderby_clause 	= ''; 
	var $m_orderby_sort   	= ''; 
		
	var $m_total_row  		= 0;  				
	var $m_total_page 		= 0;  			
	
	var $m_current_page  	= 1; 			
	var $m_previous_page 	= 0; 			
	var $m_next_page     	= 0;				
	var $m_row_per_page     = 15;  
	
	var $m_message			= '';
	var $m_is_using_tfast_track = true;

	// Bộ lọc tìm kiếm
	var $m_txtf_cfullname	= '';
	var $m_txtf_cphone		= '';
	var $m_txtf_cintake_id	= '';
	var $m_cbof_triage_color= '';
	var $m_cbof_condition	= '';
	var $m_cbof_nstatus		= '';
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
		
		$this->load->model('fast_track_model');
		$this->load->model('booking_model'); 	
		$this->m_link_page = base_url() . 'index.php/do_fast_track_listview';
		
		// Kiem tra bang therax_tfast_track da ton tai hay chua
		$tbl_ft = Fget_ap_table('tfast_track');
		$this->m_is_using_tfast_track = ($this->db->table_exists('tfast_track') || $this->db->table_exists($tbl_ft));

		// Kiem tra dieu kien login theo ma so he thong 1
		$this->config->check_system_login = '1'; 	
	}

	function index()
	{				
		$this->do_process();
	}

	function f_set_status($nid, $status)   
	{
		$data = array('nstatus' => intval($status));
		if ($this->m_is_using_tfast_track) {
			$this->fast_track_model->update_bynid($nid, $data);
		} else {
			$this->booking_model->update_bynid($nid, $data);
		}
		redirect(base_url().'index.php/do_fast_track_listview');
	}

	function f_save_doctor_note()
	{
		header('Content-Type: application/json; charset=utf-8');
		$nid = intval($this->input->post('nid'));
		$doctor_note = trim($this->input->post('cdoctor_note'));
		$nstatus = $this->input->post('nstatus') !== null ? intval($this->input->post('nstatus')) : null;

		if ($nid > 0) {
			$update_data = array('cdoctor_note' => $doctor_note);
			if ($nstatus !== null && $nstatus >= 0) {
				$update_data['nstatus'] = $nstatus;
			}
			$tbl = Fget_ap_table('tfast_track');
			$this->db->where('nid', $nid)->update($tbl, $update_data);
			echo json_encode(array('status' => 'success', 'message' => 'Đã lưu ghi chú Bác sĩ thành công!'));
			return;
		}
		echo json_encode(array('status' => 'error', 'message' => 'Hồ sơ không hợp lệ.'));
	}

	function f_delete_one($nid)
	{
		if ($this->m_is_using_tfast_track) {
			$this->fast_track_model->delete_byid($nid);
		} else {
			$this->booking_model->delete_byid($nid);
		}
		redirect(base_url().'index.php/do_fast_track_listview');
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
		return dbset_cookie('cookie_fast_track_listview_'.$cookie_name, $cookie_value);
	}

	private function f_get_cookie($cookie_name)
	{ 
		return dbget_cookie('cookie_fast_track_listview_'.$cookie_name);
	}

	private function get_data()
	{        
		$this->m_nid_user_login = Fget_userdata('session_nid_user');
		$this->m_event = 'view';
		$this->m_link_page = base_url() . 'index.php/do_fast_track_listview';

		// Khôi phục giá trị bộ lọc từ Cookie
		$this->m_txtf_cfullname = $this->f_get_cookie('m_txtf_cfullname');
		$this->m_txtf_cphone    = $this->f_get_cookie('m_txtf_cphone');
		$this->m_txtf_cintake_id= $this->f_get_cookie('m_txtf_cintake_id');
		$this->m_cbof_triage_color = $this->f_get_cookie('m_cbof_triage_color');
		$this->m_cbof_condition = $this->f_get_cookie('m_cbof_condition');
		$this->m_cbof_nstatus   = $this->f_get_cookie('m_cbof_nstatus');

		if (isset($_POST['hidden_button']))
		{ 
			$hidden_button = $_POST['hidden_button'];
			switch ($hidden_button)
			{
				case "btn_filter":
					$this->m_txtf_cfullname = isset($_POST['txtf_cfullname']) ? trim($_POST['txtf_cfullname']) : '';
					$this->m_txtf_cphone    = isset($_POST['txtf_cphone']) ? trim($_POST['txtf_cphone']) : '';
					$this->m_txtf_cintake_id= isset($_POST['txtf_cintake_id']) ? trim($_POST['txtf_cintake_id']) : '';
					$this->m_cbof_triage_color = isset($_POST['cbof_triage_color']) ? trim($_POST['cbof_triage_color']) : '';
					$this->m_cbof_condition = isset($_POST['cbof_condition']) ? trim($_POST['cbof_condition']) : '';
					$this->m_cbof_nstatus   = isset($_POST['cbof_nstatus']) ? trim($_POST['cbof_nstatus']) : '';
					$this->m_current_page   = 1;

					$this->f_set_cookie('m_txtf_cfullname', $this->m_txtf_cfullname);
					$this->f_set_cookie('m_txtf_cphone', $this->m_txtf_cphone);
					$this->f_set_cookie('m_txtf_cintake_id', $this->m_txtf_cintake_id);
					$this->f_set_cookie('m_cbof_triage_color', $this->m_cbof_triage_color);
					$this->f_set_cookie('m_cbof_condition', $this->m_cbof_condition);
					$this->f_set_cookie('m_cbof_nstatus', $this->m_cbof_nstatus);
					break;			
	
				case "btn_delete":
					if (isset($_POST['chk']) && is_array($_POST['chk']))
					{
						foreach ($_POST['chk'] as $nid_item)
						{
							if ($this->m_is_using_tfast_track) {
								$this->fast_track_model->delete_byid(intval($nid_item));
							} else {
								$this->booking_model->delete_byid(intval($nid_item));
							}
						}
					}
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
		$model = $this->m_is_using_tfast_track ? $this->fast_track_model : $this->booking_model;
		
		if ($this->m_is_using_tfast_track) {
			$where = " WHERE nid > 0 ";
		} else {
			$where = " WHERE nid > 0 AND cpackage = 'FAST_TRACK' ";
		}

		if (!empty($this->m_txtf_cfullname))
		{
			$where .= " AND cfullname LIKE '%" . $this->db->escape_like_str($this->m_txtf_cfullname) . "%' ";
		}

		if (!empty($this->m_txtf_cphone))
		{
			$where .= " AND cphone LIKE '%" . $this->db->escape_like_str($this->m_txtf_cphone) . "%' ";
		}

		if (!empty($this->m_txtf_cintake_id))
		{
			$where .= " AND (cintake_id LIKE '%" . $this->db->escape_like_str($this->m_txtf_cintake_id) . "%' OR nid = " . intval($this->m_txtf_cintake_id) . ") ";
		}

		if (!empty($this->m_cbof_triage_color) && $this->m_cbof_triage_color !== '-1')
		{
			$where .= " AND ctriage_color = '" . $this->db->escape_str($this->m_cbof_triage_color) . "' ";
		}

		if (!empty($this->m_cbof_condition))
		{
			if ($this->m_is_using_tfast_track) {
				$cond = $this->db->escape_like_str($this->m_cbof_condition);
				$where .= " AND (cconditions LIKE '%{$cond}%' OR cconditions_other LIKE '%{$cond}%' OR cwarning_signs LIKE '%{$cond}%' OR cnote LIKE '%{$cond}%') ";
			} else {
				$where .= " AND cnote LIKE '%" . $this->db->escape_like_str($this->m_cbof_condition) . "%' ";
			}
		}

		if ($this->m_cbof_nstatus !== '' && $this->m_cbof_nstatus !== null && $this->m_cbof_nstatus !== '-1')
		{
			$where .= " AND nstatus = " . intval($this->m_cbof_nstatus) . " ";
		}

		$this->m_where_clause = $where;
		$this->m_total_row = $model->get_count_listview($this->m_where_clause);
		$this->m_total_page = ($this->m_total_row > 0) ? ceil($this->m_total_row / $this->m_row_per_page) : 1;

		if ($this->m_current_page > $this->m_total_page)
		{
			$this->m_current_page = $this->m_total_page;
		}
		if ($this->m_current_page < 1)
		{
			$this->m_current_page = 1;
		}

		$this->m_orderby_clause = ' nid DESC ';
		$this->m_obj_data_view = $model->get_listview_page(
			$this->m_where_clause, 
			$this->m_orderby_clause, 
			$this->m_row_per_page, 
			$this->m_current_page
		);
	}

	private function do_business()
	{
		$model = $this->m_is_using_tfast_track ? $this->fast_track_model : $this->booking_model;
		$base_cond = $this->m_is_using_tfast_track ? " WHERE nid > 0 " : " WHERE nid > 0 AND cpackage = 'FAST_TRACK' ";

		$data['is_using_tfast_track'] = $this->m_is_using_tfast_track;
		$data['stat_total']     = $model->get_count_listview($base_cond);
		$data['stat_urgent']    = $model->get_count_listview($base_cond . " AND ctriage_color IN ('RED', 'ORANGE') ");
		$data['stat_yellow']    = $model->get_count_listview($base_cond . " AND ctriage_color = 'YELLOW' ");
		$data['stat_green']     = $model->get_count_listview($base_cond . " AND ctriage_color = 'GREEN' ");
		$data['stat_new']       = $model->get_count_listview($base_cond . " AND nstatus = 0 ");
		$data['stat_contacted'] = $model->get_count_listview($base_cond . " AND nstatus = 1 ");
		$data['stat_done']      = $model->get_count_listview($base_cond . " AND nstatus IN (2, 3) ");

		$data['event']              = $this->m_event;
		$data['link_page']          = $this->m_link_page;
		$data['data_view']          = $this->m_obj_data_view;
		$data['total_row']          = $this->m_total_row;
		$data['txt_total_page']     = $this->m_total_page;
		$data['txt_current_page']   = $this->m_current_page;
		$data['txt_row_per_page']   = $this->m_row_per_page;

		// Bộ lọc inputs
		$data['txtf_cfullname']     = $this->m_txtf_cfullname;
		$data['txtf_cphone']        = $this->m_txtf_cphone;
		$data['txtf_cintake_id']    = $this->m_txtf_cintake_id;
		$data['cbof_triage_color']  = $this->m_cbof_triage_color;
		$data['cbof_condition']     = $this->m_cbof_condition;
		$data['cbof_nstatus']       = $this->m_cbof_nstatus;

		// Labels & buttons
		$data['btn_filter']         = 'Lọc';
		$data['btn_choose']         = 'Chọn';
		$data['lbl_rows_per_page']  = 'Số dòng/trang';
		$data['msg_confirm_before_delete'] = 'Bạn có chắc chắn muốn xóa các hồ sơ tiền sử đã chọn?';
		$data['msg_invalid_before_delete'] = 'Vui lòng chọn ít nhất một hồ sơ để xóa.';

		$this->load->view('fast_track_view/index', $data);
	}

	private function destroy_data()
	{
	}
}
