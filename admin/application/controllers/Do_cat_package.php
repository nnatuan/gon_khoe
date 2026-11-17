<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class do_cat_package extends CI_Controller  
{
	var $m_nid_user_login 	= '';
	var $m_nid 				= '';
	var $m_event			= '';
	var $m_button_click		= '';
	var	$m_link_page  		= '';
	var $m_link_cancel 		= '';
	var $m_form_title 		= '';

	var $m_txt_cimage		= '';
	var $m_txt_ccode		= '';
	var $m_txt_ccat_package	= '';
	var $m_txt_cnote		= '';
	var $m_txt_nstatus		= '1';
	var $m_txt_cindex		= '1';
	var $m_hidden_image_old = '';
	var $m_txt_cthumb_img	= '';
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
		$this->load->model('cat_package_model');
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

	private function convert_webp($path)
    {
		if (function_exists('webpConvert2')) {
			$webp_img = webpConvert2($path);
			delfile($path);
			return basename($webp_img);
		}
		return basename($path);
	}

	private function get_data()
	{
		$this->m_nid_user_login = Fget_userdata('session_nid_user');
		$this->load->language('ap', 'eng');
			
		if (isset($_FILES["txt_cthumb_img"]) && $_FILES["txt_cthumb_img"]["name"] != '')
		{
		 	$path = '.././upload/images_product/cat/';
			if (!is_dir($path)) {
				mkdir($path, 0777, true);
			}
			$this->m_txt_cthumb_img = Fupload_resize_img($_FILES["txt_cthumb_img"], $path, 2000, 2000);
			if ($this->m_txt_cthumb_img != '') 
				$this->m_txt_cthumb_img = $this->convert_webp($path . $this->m_txt_cthumb_img);
		}
		
		if (isset($_POST['txt_ccat_package']))
		{
			$this->m_txt_ccat_package = trim($_POST['txt_ccat_package']);
			$this->m_txt_cindex		  = trim($_POST['txt_cindex']);
			$this->m_txt_ccode		  = trim($_POST['txt_ccode']);
		}
		elseif (isset($_POST['txt_ccat_products']))
		{
			$this->m_txt_ccat_package = trim($_POST['txt_ccat_products']);
			$this->m_txt_cindex		  = trim($_POST['txt_cindex']);
			$this->m_txt_ccode		  = trim($_POST['txt_ccode']);
		}
		
		if (isset($_POST['hidden_nid']))
			$this->m_nid = $_POST['hidden_nid'];
		
		if (isset($_POST['hidden_image_old']))
			$this->m_hidden_image_old = $_POST['hidden_image_old'];
			
		if (isset($_POST['hidden_event']))
			$this->m_event = $_POST['hidden_event'];
			
		if (isset($_POST['hidden_button']))
			$this->m_button_click = $_POST['hidden_button'];
	}

	private function caculate_data()
	{
		$this->m_link_page   = base_url() . 'index.php/do_cat_package/f_update_edit';	
		$this->m_link_cancel = base_url() . 'index.php/do_cat_package_listview';		
		
		switch ($this->m_event)
		{
			case 'edit':	
				$this->m_form_title = 'Chỉnh sửa Danh Mục Gói';
				$this->m_link_page 	= base_url() . 'index.php/do_cat_package/f_update_edit';	

				$cat = $this->cat_package_model->get_byid($this->m_nid);
				if ($cat) {
					$this->m_txt_cthumb_img   = isset($cat['cimage']) ? $cat['cimage'] : '';	
					$this->m_txt_ccat_package = isset($cat['ccat_package']) ? $cat['ccat_package'] : (isset($cat['ccat_products']) ? $cat['ccat_products'] : '');
					$this->m_txt_cnote		  = isset($cat['cnote']) ? $cat['cnote'] : '';
					$this->m_txt_ccode		  = isset($cat['ccode']) ? $cat['ccode'] : '';
					$this->m_txt_cindex		  = isset($cat['cindex']) ? $cat['cindex'] : '1';
					$this->m_txt_nstatus	  = isset($cat['nstatus']) ? $cat['nstatus'] : '1';
				}
				$this->m_event = 'update_edit';
				break;

			case 'add':
				$this->m_form_title = 'Thêm mới Danh Mục Gói';
				$this->m_event 	    = 'update_add';
				$this->m_link_page  = base_url() . 'index.php/do_cat_package/f_update_add';
				break;

			case 'update_edit':
				$this->m_form_title = 'Chỉnh sửa Danh Mục Gói';
				if ($this->m_button_click == 'btn_submit') {
					if ($this->update_data() == TRUE)
						redirect('do_cat_package_listview');
				}
				$this->m_link_page = base_url() . 'index.php/do_cat_package/f_update_edit';
				break;
			
			case 'update_add':
				$this->m_form_title = 'Thêm mới Danh Mục Gói';
				if ($this->m_button_click == 'btn_submit') {
					if ($this->insert_data() == TRUE)
						redirect('do_cat_package_listview');
				}
				$this->m_link_page = base_url() . 'index.php/do_cat_package/f_update_add';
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

		if ($this->m_txt_cthumb_img != '')
			$data['txt_cthumb_img'] = $this->m_txt_cthumb_img;
		else
			$data['txt_cthumb_img'] = $this->m_hidden_image_old;
		
		$data['fr_img']				= Fstr_replace('admin/', '', base_url());
		$data['txt_ccat_package']	= $this->m_txt_ccat_package;
		$data['txt_ccat_products']	= $this->m_txt_ccat_package;
		$data['txt_cindex']			= $this->m_txt_cindex;
		$data['txt_cnote']			= $this->m_txt_cnote;
		$data['txt_ccode']			= $this->m_txt_ccode;
		$data['nid']				= $this->m_nid;
		$data['menu_active']		= 'cat_package';

		$this->load->view('cat_package_view/index.php', $data);
	}

	private function destroy_data()
    {
    }

	private function check_valid_not_null()
	{
		if($this->m_txt_ccode == '')
		{
			$this->m_error_msg = 'Mã code không được rỗng!';
			return FALSE;
		}
		if($this->m_txt_ccat_package == '')
		{
			$this->m_error_msg = 'Tên danh mục gói không được rỗng!';
			return FALSE;
		}
		return TRUE;
	}

	private function check_valid_before_insert()
	{
		if ($this->check_valid_not_null() == FALSE)
			return FALSE;

		if (fbcheck_exists_key_addnew('tcat_package', 'ccode', $this->m_txt_ccode) == FALSE)
		{
			$this->m_error_msg = 'Mã code này đã tồn tại!';
			return FALSE;		
		}
		return TRUE;		
	}

	private function insert_data()
	{
		if ($this->check_valid_before_insert() == TRUE)
		{
			$data = array(	
				'cimage'   => $this->m_txt_cthumb_img,
				'ccode'    => $this->m_txt_ccode,
				'cindex'   => $this->m_txt_cindex,
				'nstatus'  => 1,
				'niduser01'=> $this->m_nid_user_login,
				'ddate01'  => date('Y-m-d H:i:s'),
			);

			if ($this->db->field_exists('ccat_package', Fget_ap_table('tcat_package'))) {
				$data['ccat_package'] = $this->m_txt_ccat_package;
			}
			if ($this->db->field_exists('ccat_products', Fget_ap_table('tcat_package'))) {
				$data['ccat_products'] = $this->m_txt_ccat_package;
			}

			$this->cat_package_model->insert($data);
			return TRUE;
		}
		return FALSE;
	}

	private function check_valid_before_update()
	{
		if ($this->check_valid_not_null() == FALSE)
			return FALSE;

		if (fbcheck_exists_key_update('tcat_package', 'ccode', $this->m_txt_ccode, 'nid', $this->m_nid) == FALSE)
		{
			$this->m_error_msg = 'Mã code này đã tồn tại!';
			return FALSE;
		}
		return TRUE;
	}

	private function update_data()
	{
		if ($this->check_valid_before_update() == TRUE)
		{
			$data = array(	
				'ccode'    => $this->m_txt_ccode,
				'cindex'   => $this->m_txt_cindex,
				'niduser02'=> $this->m_nid_user_login,
				'ddate02'  => date('Y-m-d H:i:s'),
			);

			if ($this->m_txt_cthumb_img != '') {
				$data['cimage'] = $this->m_txt_cthumb_img;
			}

			if ($this->db->field_exists('ccat_package', Fget_ap_table('tcat_package'))) {
				$data['ccat_package'] = $this->m_txt_ccat_package;
			}
			if ($this->db->field_exists('ccat_products', Fget_ap_table('tcat_package'))) {
				$data['ccat_products'] = $this->m_txt_ccat_package;
			}

			$this->cat_package_model->update_bynid($this->m_nid, $data);
			return TRUE;
		}
		return FALSE;
	}
}

