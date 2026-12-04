<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class do_cat_product extends CI_Controller  
{
	var $m_nid_user_login 	= '';
	var $m_nid 				= '';
	var $m_event			= '';
	var $m_button_click		= '';
	var	$m_link_page  		= '';
	var $m_link_cancel 		= '';
	var $m_form_title 		= '';

	var $m_txt_ccode		= '';
	var $m_txt_ccat_products= '';
	var $m_txt_cnote		= '';
	var $m_txt_nstatus		= '1';
	var $m_error_msg 	    = ''; 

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
			
		$this->config->check_system_login = '1';
		$this->load->model('cat_product_model');
	}
	
	function f_edit($nid)
	{
		$this->m_event = 'edit';
		$this->m_nid   = $nid;		 	
		$this->do_process();
	}

	function f_update_edit()
	{	
		$this->m_event = 'update_edit';		
		$this->do_process();
	}

	function f_add()
	{				
		$this->m_event 	= 'add';
		$this->m_nid 	= '0';
		$this->do_process();
	}

	function f_update_add()
	{		
		$this->m_event = 'update_add';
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
		
		if (isset($_POST['txt_ccat_products']))
		{
			$this->m_txt_ccat_products = trim($_POST['txt_ccat_products']);
			$this->m_txt_ccode		   = isset($_POST['txt_ccode']) ? trim($_POST['txt_ccode']) : '';
			$this->m_txt_nstatus	   = isset($_POST['txt_nstatus']) ? intval($_POST['txt_nstatus']) : 1;
			$this->m_txt_cnote		   = isset($_POST['txt_cnote']) ? trim($_POST['txt_cnote']) : '';
		}
		
		if (isset($_POST['hidden_nid']))
			$this->m_nid = $_POST['hidden_nid'];
			
		if (isset($_POST['hidden_event']))
			$this->m_event = $_POST['hidden_event'];
			
		if (isset($_POST['hidden_button']))
			$this->m_button_click = $_POST['hidden_button'];
	}

	private function caculate_data()
	{
		$this->m_link_page   = base_url() . 'index.php/do_cat_product/f_update_edit';	
		$this->m_link_cancel = base_url() . 'index.php/do_cat_product_listview';		
		
		switch ($this->m_event)
		{
			case 'edit':	
				$this->m_form_title = 'Chỉnh sửa Nhóm Sản Phẩm / Dịch Vụ';
				$this->m_link_page 	= base_url() . 'index.php/do_cat_product/f_update_edit';	

				$cat = $this->cat_product_model->get_byid($this->m_nid);
				if ($cat) {
					$this->m_txt_ccat_products = isset($cat['ccat_products']) ? $cat['ccat_products'] : '';
					$this->m_txt_ccode		   = isset($cat['ccode']) ? $cat['ccode'] : '';
					$this->m_txt_nstatus	   = isset($cat['nstatus']) ? $cat['nstatus'] : '1';
					$this->m_txt_cnote		   = isset($cat['cnote']) ? $cat['cnote'] : '';
				}
				$this->m_event = 'update_edit';
				break;

			case 'add':
				$this->m_form_title = 'Thêm mới Nhóm Sản Phẩm / Dịch Vụ';
				$this->m_event 	    = 'update_add';
				$this->m_link_page  = base_url() . 'index.php/do_cat_product/f_update_add';
				break;

			case 'update_edit':
				$this->m_form_title = 'Chỉnh sửa Nhóm Sản Phẩm / Dịch Vụ';
				if ($this->m_button_click == 'btn_submit') {
					if ($this->update_data() == TRUE)
						redirect('do_cat_product_listview');
				}
				$this->m_link_page = base_url() . 'index.php/do_cat_product/f_update_edit';
				break;
			
			case 'update_add':
				$this->m_form_title = 'Thêm mới Nhóm Sản Phẩm / Dịch Vụ';
				if ($this->m_button_click == 'btn_submit') {
					if ($this->insert_data() == TRUE)
						redirect('do_cat_product_listview');
				}
				$this->m_link_page = base_url() . 'index.php/do_cat_product/f_update_add';
				break;
		}		
	}

	private function do_business()
	{
		$data['event'] 				= $this->m_event;
		$data['menu'] 				= Fget_menu_html($this->m_nid_user_login);
		$data['lbl_form_title'] 	= $this->m_form_title;
		$data['link_page'] 			= $this->m_link_page;
		$data['link_cancel'] 		= $this->m_link_cancel;		
		$data['btn_update'] 		= 'Xác nhận';
		$data['btn_cancel'] 		= 'Quay về';
		$data['m_message']			= $this->m_error_msg;

		$data['txt_ccat_products']	= $this->m_txt_ccat_products;
		$data['txt_ccode']			= $this->m_txt_ccode;
		$data['txt_nstatus']		= $this->m_txt_nstatus;
		$data['txt_cnote']			= $this->m_txt_cnote;
		$data['nid']				= $this->m_nid;
		$data['menu_active']		= 'cat_product';

		$this->load->view('cat_product_view/index.php', $data);
	}

	private function destroy_data()
    {
    }

	private function check_valid_not_null()
	{
		if ($this->m_txt_ccat_products == '')
		{
			$this->m_error_msg = 'Tên nhóm sản phẩm / dịch vụ không được để trống!';
			return FALSE;
		}
		return TRUE;
	}

	private function insert_data()
	{
		if ($this->check_valid_not_null() == TRUE)
		{
			$data = array(	
				'ccat_products' => $this->m_txt_ccat_products,
				'ccode'         => $this->m_txt_ccode,
				'nstatus'       => $this->m_txt_nstatus,
				'cnote'         => $this->m_txt_cnote,
				'ddate01'       => date('Y-m-d H:i:s'),
			);

			$this->cat_product_model->insert($data);
			return TRUE;
		}
		return FALSE;
	}

	private function update_data()
	{
		if ($this->check_valid_not_null() == TRUE)
		{
			$data = array(	
				'ccat_products' => $this->m_txt_ccat_products,
				'ccode'         => $this->m_txt_ccode,
				'nstatus'       => $this->m_txt_nstatus,
				'cnote'         => $this->m_txt_cnote,
			);

			$this->cat_product_model->update_bynid($this->m_nid, $data);
			return TRUE;
		}
		return FALSE;
	}
}
