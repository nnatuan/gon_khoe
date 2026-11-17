<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * =================================================================
 * TheraX CMS - Booking Listview Controller
 * Quản lý danh sách khách hàng đặt lịch khám & tư vấn gói Gọn Khoẻ
 * =================================================================
 */   

class do_booking_listview extends CI_Controller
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

	// Bộ lọc tìm kiếm
	var $m_txtf_cfullname	= '';
	var $m_txtf_cphone		= '';
	var $m_cbof_cpackage	= '';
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
		
		$this->load->model('booking_model'); 	
		$this->m_link_page = base_url() . 'index.php/do_booking_listview';
		
		// Kiem tra dieu kien login theo ma so he thong 1.
		$this->config->check_system_login = '1'; 	
	}

	function index()
	{				
		$this->do_process();
	}

	function f_set_status($nid, $status)   
	{
		$data = array('nstatus' => intval($status));
		$this->booking_model->update_bynid($nid, $data);		
		redirect(base_url().'index.php/do_booking_listview');
	}

	function f_delete_one($nid)
	{
		$this->booking_model->delete_byid($nid);
		redirect(base_url().'index.php/do_booking_listview');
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
		return dbset_cookie('cookie_booking_listview_'.$cookie_name, $cookie_value);
	}

	private function f_get_cookie($cookie_name)
	{ 
		return dbget_cookie('cookie_booking_listview_'.$cookie_name);
	}

	private function get_data()
	{        
		$this->m_nid_user_login = Fget_userdata('session_nid_user');
		$this->m_event = 'view';
		$this->m_link_page = base_url() . 'index.php/do_booking_listview';

		// Khôi phục giá trị bộ lọc từ Cookie
		$this->m_txtf_cfullname = $this->f_get_cookie('m_txtf_cfullname');
		$this->m_txtf_cphone    = $this->f_get_cookie('m_txtf_cphone');
		$this->m_cbof_cpackage  = $this->f_get_cookie('m_cbof_cpackage');
		$this->m_cbof_nstatus   = $this->f_get_cookie('m_cbof_nstatus');

		if (isset($_POST['hidden_button']))
		{ 
			$hidden_button = $_POST['hidden_button'];
			switch ($hidden_button)
			{
				case "btn_filter":
					$this->m_txtf_cfullname = isset($_POST['txtf_cfullname']) ? trim($_POST['txtf_cfullname']) : '';
					$this->m_txtf_cphone    = isset($_POST['txtf_cphone']) ? trim($_POST['txtf_cphone']) : '';
					$this->m_cbof_cpackage  = isset($_POST['cbof_cpackage']) ? trim($_POST['cbof_cpackage']) : '';
					$this->m_cbof_nstatus   = isset($_POST['cbof_nstatus']) ? trim($_POST['cbof_nstatus']) : '';
					$this->m_current_page   = 1;

					$this->f_set_cookie('m_txtf_cfullname', $this->m_txtf_cfullname);
					$this->f_set_cookie('m_txtf_cphone', $this->m_txtf_cphone);
					$this->f_set_cookie('m_cbof_cpackage', $this->m_cbof_cpackage);
					$this->f_set_cookie('m_cbof_nstatus', $this->m_cbof_nstatus);
					break;			
	
				case "btn_delete":
					if (isset($_POST['chk']) && is_array($_POST['chk']))
					{
						foreach ($_POST['chk'] as $nid_item)
						{
							$this->booking_model->delete_byid(intval($nid_item));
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
		$where = ' WHERE nid > 0 ';

		if (!empty($this->m_txtf_cfullname))
		{
			$where .= " AND cfullname LIKE '%" . $this->db->escape_like_str($this->m_txtf_cfullname) . "%' ";
		}

		if (!empty($this->m_txtf_cphone))
		{
			$where .= " AND cphone LIKE '%" . $this->db->escape_like_str($this->m_txtf_cphone) . "%' ";
		}

		if (!empty($this->m_cbof_cpackage))
		{
			$where .= " AND cpackage = '" . $this->db->escape_str($this->m_cbof_cpackage) . "' ";
		}

		if ($this->m_cbof_nstatus !== '' && $this->m_cbof_nstatus !== null && $this->m_cbof_nstatus !== '-1')
		{
			$where .= " AND nstatus = " . intval($this->m_cbof_nstatus) . " ";
		}

		$this->m_where_clause = $where;
		$this->m_total_row = $this->booking_model->get_count_listview($this->m_where_clause);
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
		$this->m_obj_data_view = $this->booking_model->get_listview_page(
			$this->m_where_clause, 
			$this->m_orderby_clause, 
			$this->m_row_per_page, 
			$this->m_current_page
		);
	}

	private function do_business()
	{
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
		$data['cbof_cpackage']      = $this->m_cbof_cpackage;
		$data['cbof_nstatus']       = $this->m_cbof_nstatus;

		// Labels & buttons
		$data['btn_filter']         = 'Lọc';
		$data['btn_choose']         = 'Chọn';
		$data['lbl_rows_per_page']  = 'Số dòng/trang';
		$data['msg_confirm_before_delete'] = 'Bạn có chắc chắn muốn xóa các mục đã chọn?';
		$data['msg_invalid_before_delete'] = 'Vui lòng chọn ít nhất một mục để xóa.';

		$this->load->view('booking_view/index', $data);
	}

	private function destroy_data()
	{
	}
}
