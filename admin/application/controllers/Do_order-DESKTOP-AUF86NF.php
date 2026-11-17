<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * =================================================================
 * Gọn Khoẻ CMS - Controller: Chi Tiết & Chỉnh Sửa Đơn Hàng (Order Detail)
 * =================================================================
 */
class do_order extends CI_Controller
{
	var $m_nid_user_login   = '';
	var $m_nid              = '';
	var $m_event            = 'edit';
	var $m_link_page        = '';
	var $m_link_cancel      = '';
	var $m_message          = '';
	var $m_error_msg        = '';

	var $m_obj_order        = array();
	var $m_obj_order_detail = array();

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
		$this->load->model('order_model');
	}

	function index()
	{
		redirect(base_url() . 'index.php/do_order_listview');
	}

	function f_edit($nid)
	{
		$this->m_event = 'edit';
		$this->m_nid   = intval($nid);
		$this->do_process();
	}

	function f_update_edit()
	{
		$this->m_event = 'update_edit';
		$this->m_nid   = intval($this->input->post('hidden_nid'));
		$this->do_process();
	}

	function f_delete($nid)
	{
		$nid = intval($nid);
		if ($nid > 0) {
			$this->order_model->delete_byid($nid);
		}
		redirect(base_url() . 'index.php/do_order_listview');
	}

	private function do_process()
	{
		$this->m_nid_user_login = Fget_userdata('session_nid_user');
		$this->m_link_page      = base_url() . 'index.php/do_order/f_update_edit';
		$this->m_link_cancel    = base_url() . 'index.php/do_order_listview';

		if ($this->m_event == 'update_edit') {
			$this->save_data();
		}

		$this->load_data();
		$this->render_view();
	}

	private function save_data()
	{
		if ($this->m_nid <= 0) {
			redirect(base_url() . 'index.php/do_order_listview');
			return;
		}

		$nstatus = intval($this->input->post('nstatus'));
		$cnote   = trim($this->input->post('cnote'));

		$update_data = array(
			'nstatus' => $nstatus,
			'cnote'   => $cnote
		);

		$this->order_model->update_bynid($this->m_nid, $update_data);
		$this->m_message = 'Cập nhật trạng thái và ghi chú đơn hàng thành công!';
	}

	private function load_data()
	{
		if ($this->m_nid <= 0) {
			redirect(base_url() . 'index.php/do_order_listview');
			return;
		}

		$this->m_obj_order = $this->order_model->get_byid($this->m_nid);
		if (empty($this->m_obj_order)) {
			redirect(base_url() . 'index.php/do_order_listview');
			return;
		}

		$this->m_obj_order_detail = $this->order_model->get_details_by_order_id($this->m_nid);
	}

	private function render_view()
	{
		$data = array();
		$data['event']            = $this->m_event;
		$data['nid']              = $this->m_nid;
		$data['link_page']        = $this->m_link_page;
		$data['link_cancel']      = $this->m_link_cancel;
		$data['order']            = $this->m_obj_order;
		$data['order_detail']     = $this->m_obj_order_detail;
		$data['m_message']        = $this->m_message;
		$data['m_error_msg']      = $this->m_error_msg;

		$data['menu']             = Fget_menu_html($this->m_nid_user_login);
		$data['menu_active']      = 'order';

		$this->load->view('order_view/index', $data);
	}
}
