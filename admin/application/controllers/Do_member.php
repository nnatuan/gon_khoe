<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * =================================================================
 * Gọn Khỏe CMS - Member Edit Controller (do_member)
 * Thêm / Chỉnh sửa chi tiết thông tin khách hàng (gon_khoe_tmember)
 * =================================================================
 */

class do_member extends CI_Controller
{
	var $m_nid_user_login = '';
	var $m_event          = 'edit';
	var $m_nid            = 0;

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
		$this->config->check_system_login = '1';
	}

	function index()
	{
		redirect(base_url() . 'index.php/do_member_listview');
	}

	function f_edit($nid)
	{
		$this->m_nid = intval($nid);
		$this->m_event = 'edit';
		$member = $this->member_model->get_byid($this->m_nid);

		if (empty($member)) {
			redirect(base_url() . 'index.php/do_member_listview');
			return;
		}

		$data['event']        = 'edit';
		$data['member']       = $member;
		$data['nid']          = $this->m_nid;
		$data['link_page']    = base_url() . 'index.php/do_member/f_update';
		$data['link_cancel']  = base_url() . 'index.php/do_member_listview';
		$data['branches']     = $this->member_model->get_distinct_branches();
		$data['error_message']= '';

		$this->load->view('member_view/index', $data);
	}

	function f_add()
	{
		$data['event']        = 'add';
		$data['member']       = array(
			'nid'        => 0,
			'cname'      => '',
			'ccode'      => '',
			'cphone'     => '',
			'cgender'    => '',
			'cbranch'    => '',
			'cgroup'     => '',
			'csource'    => '',
			'djoin_date' => date('Y-m-d H:i:s'),
			'cnote'      => '',
			'nstatus'    => 1
		);
		$data['nid']          = 0;
		$data['link_page']    = base_url() . 'index.php/do_member/f_update';
		$data['link_cancel']  = base_url() . 'index.php/do_member_listview';
		$data['branches']     = $this->member_model->get_distinct_branches();
		$data['error_message']= '';

		$this->load->view('member_view/index', $data);
	}

	function f_update()
	{
		$nid = intval($this->input->post('hidden_nid'));
		$cname = trim($this->input->post('cname'));
		$cphone = trim($this->input->post('cphone'));

		if (empty($cname) || empty($cphone)) {
			$data['event']        = ($nid > 0) ? 'edit' : 'add';
			$data['member']       = $this->input->post();
			$data['nid']          = $nid;
			$data['link_page']    = base_url() . 'index.php/do_member/f_update';
			$data['link_cancel']  = base_url() . 'index.php/do_member_listview';
			$data['branches']     = $this->member_model->get_distinct_branches();
			$data['error_message']= 'Vui lòng nhập đầy đủ Tên khách hàng và Số điện thoại!';
			$this->load->view('member_view/index', $data);
			return;
		}

		$data_update = array(
			'cname'      => $cname,
			'ccode'      => trim($this->input->post('ccode')),
			'cphone'     => $cphone,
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
				$data_update['djoin_date'] = $dt->format('Y-m-d H:i:s');
			}
		}

		if ($nid > 0) {
			$this->member_model->update_bynid($nid, $data_update);
		} else {
			$data_update['ddate01'] = date('Y-m-d H:i:s');
			$this->member_model->insert($data_update);
		}

		redirect(base_url() . 'index.php/do_member_listview');
	}
}
