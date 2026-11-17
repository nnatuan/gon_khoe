<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class do_cat_product_listview extends CI_Controller
{ 	 
	var $m_nid_user_login   	= '';
	var	$m_link_page  			= '';
	var $m_link_export			= '';
	var $m_event         		= '';
	var $m_where_clause   		= '';
	var $m_orderby_clause 		= '';
	var $m_orderby_sort   		= '';
	var $m_sort_img   			= '';
		
	var $m_total_row  			= 0;
	var $m_total_page 			= 0;
	var $m_current_page  		= 0;
	var $m_previous_page 		= 0;
	var $m_next_page     		= 0;
	var $m_row_per_page     	= 10;
	var $m_message				= '';

	var $m_txtf_ccat_products	= '';
	var $m_txtf_ccode			= '';
	var $m_txtf_nstatus			= '';

	var $m_obj_data_view    	= '';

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
		
		$this->load->model('cat_product_model');
		$this->config->check_system_login = '1'; 
	}	

	function f_sort($field_name, $orderby_sort)
	{
		$this->m_orderby_clause = $field_name;
		$this->m_orderby_sort   = $orderby_sort;
		$this->do_process();
	}

	function f_print()
	{
		$this->m_event = 'print';
		$this->do_process();
	}

	private function f_set_cookie($cookie_name, $cookie_value)
	{ 
		return dbset_cookie('cookie_cat_product_listview_' . $cookie_name, $cookie_value);
	}

	private function f_get_cookie($cookie_name)
	{ 
		return dbget_cookie('cookie_cat_product_listview_' . $cookie_name);
	}

	function f_active($nid, $status)   
	{
		$status = ($status == '0') ? '1' : '0';
		$data = array('nstatus' => $status);
		$this->cat_product_model->update_bynid($nid, $data);		
		$this->do_process();
	} 

	function index()
	{
		$this->do_process();
	}

	function do_process()
	{
		$this->get_data();
		$this->caculate_data();
		$this->do_business();
		$this->destroy_data();
	}

	private function get_data()
	{
		$this->m_nid_user_login = Fget_userdata('session_nid_user');
		$this->load->language('ap', 'eng');
		
		if (isset($_POST['hidden_button']))
		{
			switch ($_POST['hidden_button'])
			{
				case "btn_filter":
					$this->m_txtf_ccat_products = isset($_POST['txtf_ccat_products']) ? trim($_POST['txtf_ccat_products']) : '';
					$this->m_txtf_ccode         = isset($_POST['txtf_ccode']) ? trim($_POST['txtf_ccode']) : '';
					$this->m_txtf_nstatus       = isset($_POST['txtf_nstatus']) ? trim($_POST['txtf_nstatus']) : '';
					$this->f_set_cookie('txtf_ccat_products', $this->m_txtf_ccat_products);
					$this->f_set_cookie('txtf_ccode', $this->m_txtf_ccode);
					$this->f_set_cookie('txtf_nstatus', $this->m_txtf_nstatus);
					$this->m_current_page = 1;
					break;
					
				case "btn_row_per_page":
					if (isset($_POST['txt_row_per_page']))
						$this->m_row_per_page = intval($_POST['txt_row_per_page']);
					$this->m_current_page = 1;
					break;
					
				case "btn_page_number":
					$this->m_current_page = isset($_POST['txt_current_page']) ? intval($_POST['txt_current_page']) : 1;
					break;
					
				case "btn_next":
					$this->m_current_page = (isset($_POST['txt_current_page']) ? intval($_POST['txt_current_page']) : 1) + 1;
					break;
					
				case "btn_previous":
					$this->m_current_page = (isset($_POST['txt_current_page']) ? intval($_POST['txt_current_page']) : 1) - 1;
					break;
					
				case "btn_add":
					redirect(base_url() . 'index.php/do_cat_product/f_add');
					break;
					
				case "btn_delete":
					$this->delete();
					break;
			}
		}
	}

	private function caculate_data()
	{	   
		$this->m_link_page = base_url() . 'index.php/do_cat_product_listview/';

		if (trim($this->m_orderby_clause) == '')
		{
			$this->m_orderby_clause = $this->f_get_cookie('m_orderby_clause');
			$this->m_orderby_sort   = $this->f_get_cookie('m_orderby_sort');
		}
		
		if (trim($this->m_orderby_clause) == '')
		{
			$this->m_orderby_clause = 'nid';
			$this->m_orderby_sort   = 'desc';			
		}
		
		$this->f_set_cookie('m_orderby_clause', $this->m_orderby_clause);
		$this->f_set_cookie('m_orderby_sort', $this->m_orderby_sort);		 

		$this->m_txtf_ccat_products = $this->f_get_cookie('txtf_ccat_products');
		$this->m_txtf_ccode         = $this->f_get_cookie('txtf_ccode');
		$this->m_txtf_nstatus       = $this->f_get_cookie('txtf_nstatus');
		
		$this->m_where_clause = $this->get_where_string();	
		$this->m_total_row    = $this->cat_product_model->get_count_listview($this->m_where_clause);		
		
		if ($this->m_row_per_page <= 0)
			$this->m_row_per_page = Fget_userdata('session_user_row_per_page');			
		else
			Fset_userdata('session_user_row_per_page', $this->m_row_per_page);			
	
		$this->m_total_page = Fget_total_page($this->m_row_per_page, $this->m_total_row);
		
		if ($this->m_current_page <= 0)
			$this->m_current_page = dbget_cookie('cookie_cat_product_listview_txt_current_page');
			
		if ($this->m_current_page <= 0)
			$this->m_current_page = 1;		
			
		if ($this->m_current_page > $this->m_total_page && $this->m_total_page > 0)
			$this->m_current_page = $this->m_total_page;
		
		dbset_cookie('cookie_cat_product_listview_txt_current_page', $this->m_current_page);	
		
		$this->m_obj_data_view = $this->cat_product_model->get_listview(
			$this->m_where_clause,
			$this->m_orderby_clause . ' ' . $this->m_orderby_sort, 
			$this->m_row_per_page, 
			$this->m_current_page, 
			$this->m_total_row
		);

		if (trim($this->m_orderby_sort) == 'asc' || trim($this->m_orderby_sort) == '')
			$this->m_orderby_sort = 'desc';			
		else
			$this->m_orderby_sort = 'asc';
		
		$this->m_sort_img = Fget_image_sort($this->m_orderby_sort);
		if ($this->m_event == '')
			$this->m_event = 'view';		
	}

	private function do_business()
	{	
		$data['orderby_field'] 		= $this->m_orderby_clause;
		$data['orderby_sort']   	= $this->m_orderby_sort;
		$data['sort_img']       	= $this->m_sort_img;
		$data['link_page']          = $this->m_link_page;
		$data['lbl_form_title']     = 'DANH MỤC NHÓM SẢN PHẨM / DỊCH VỤ';

		$data['btn_add'] 	        = 'Thêm mới';
		$data['btn_delete'] 	    = 'Xóa';
		$data['btn_choose'] 	    = 'Chọn';
		$data['btn_filter']         = 'Lọc';
		$data['msg_invalid_before_delete'] = 'Vui lòng chọn ít nhất một mục!';
		$data['msg_confirm_before_delete'] = 'Bạn có chắc chắn muốn xóa các mục đã chọn?';
		$data['lbl_rows_per_page'] 	= 'Số dòng/trang';
		
		$data['txt_row_per_page']   = $this->m_row_per_page;
		$data['txt_current_page']   = $this->m_current_page;
		$data['txt_total_page']     = $this->m_total_page;			
				
		$data['event']				= $this->m_event;
		$data['txtf_ccat_products']	= $this->m_txtf_ccat_products;
		$data['txtf_ccode']			= $this->m_txtf_ccode;
		$data['m_message']			= $this->m_message;
		$data['gen_cbo_status']		= Fget_combobox_yes_no('', 'txtf_nstatus', $this->m_txtf_nstatus, 'width:90px', 'Hoạt động', 'Tạm ngưng');
			
		$data['data_view']         	= $this->m_obj_data_view;
		$data['menu']               = Fget_menu_html($this->m_nid_user_login);
		$data['menu_active']		= 'cat_product';
		$this->load->view('cat_product_view/index.php', $data);
	}
	
	private function destroy_data()
	{
	}
	
	private function delete()
	{
		if (isset($_POST['chk']))
		{
			$arr_chk = $_POST['chk'];
			foreach ($arr_chk as $item)
			{
				$this->cat_product_model->delete_byid($item);
			}
		}
	}

	private function get_where_string()
	{
		$str_where = ' ';
		if (trim($this->m_txtf_ccat_products) != '')
		{
			$str_where .= " AND (ccat_products LIKE '%" . addslashes($this->m_txtf_ccat_products) . "%') ";
		}
		if (trim($this->m_txtf_ccode) != '')
		{
			$str_where .= " AND (ccode LIKE '%" . addslashes($this->m_txtf_ccode) . "%') ";
		}
		if (trim($this->m_txtf_nstatus) != '')
		{
			$str_where .= " AND nstatus = '" . addslashes($this->m_txtf_nstatus) . "' ";
		}
		return $str_where;
	}
}
