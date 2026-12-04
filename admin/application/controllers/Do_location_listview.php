<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Do_location_listview extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $this->load->database();
        $this->load->helper('ap_db');
        $this->load->helper('ap_function');
        $this->load->helper('ap_html');
        $this->load->helper('ap_view');
        $this->load->helper('ap_object');
        $this->config->check_system_login = '1';
    }

    public function index()
    {
        $this->db->select('*');
        $this->db->from('tlocations');
        $this->db->order_by('norder', 'ASC');
        $this->db->order_by('nid', 'ASC');
        $q = $this->db->get();

        $data['locations']   = ($q && $q->num_rows() > 0) ? $q->result_array() : array();
        $data['menu_active'] = 'location';
        $data['m_message']   = isset($_SESSION['loc_flash_msg']) ? $_SESSION['loc_flash_msg'] : '';
        unset($_SESSION['loc_flash_msg']);

        $this->load->view('header');
        $this->load->view('header_end');
        $this->load->view('modules/mod_header');
        $this->load->view('location_view/location_listview', $data);
        $this->load->view('modules/mod_footer');
        $this->load->view('footer');
    }

    public function f_set_status($nid = 0, $status = 'demo')
    {
        $nid = intval($nid);
        if (!in_array($status, array('draft', 'demo', 'active'))) {
            $status = 'demo';
        }
        $upd = array('cstatus' => $status, 'ddate02' => date('Y-m-d H:i:s'));
        if ($status !== 'active') {
            $upd['nallow_booking'] = 0; // Tắt luôn đặt lịch khi chuyển về Nháp / Minh họa
        }
        $this->db->where('nid', $nid);
        $this->db->update('tlocations', $upd);
        $_SESSION['loc_flash_msg'] = 'Đã cập nhật trạng thái công bố của điểm.';
        redirect(base_url() . 'index.php/do_location_listview');
    }

    public function f_toggle_booking($nid = 0, $allow = 0)
    {
        $nid   = intval($nid);
        $allow = intval($allow) === 1 ? 1 : 0;
        $this->db->where('nid', $nid);
        $this->db->update('tlocations', array('nallow_booking' => $allow, 'ddate02' => date('Y-m-d H:i:s')));
        $_SESSION['loc_flash_msg'] = $allow ? 'Đã BẬT tiếp nhận đặt lịch cho điểm.' : 'Đã TẮT tiếp nhận đặt lịch cho điểm.';
        redirect(base_url() . 'index.php/do_location_listview');
    }

    public function f_save()
    {
        $nid = isset($_POST['nid']) ? intval($_POST['nid']) : 0;
        $status = isset($_POST['cstatus']) ? trim($_POST['cstatus']) : 'demo';
        if (!in_array($status, array('draft', 'demo', 'active'))) {
            $status = 'demo';
        }
        $allow_booking = ($status === 'active' && isset($_POST['nallow_booking']) && intval($_POST['nallow_booking']) === 1) ? 1 : 0;

        $payload = array(
            'clocation_type'     => isset($_POST['clocation_type']) ? trim($_POST['clocation_type']) : 'gym',
            'cslug'              => isset($_POST['cslug']) ? preg_replace('/[^a-zA-Z0-9\-_]/', '', strtolower(trim($_POST['cslug']))) : '',
            'cname'              => isset($_POST['cname']) ? trim($_POST['cname']) : '',
            'ch1_title'          => isset($_POST['ch1_title']) ? trim($_POST['ch1_title']) : '',
            'cshort_desc'        => isset($_POST['cshort_desc']) ? trim($_POST['cshort_desc']) : '',
            'cdescription'       => isset($_POST['cdescription']) ? trim($_POST['cdescription']) : '',
            'cimage'             => isset($_POST['cimage']) ? trim($_POST['cimage']) : '',
            'cimage_alt'         => isset($_POST['cimage_alt']) ? trim($_POST['cimage_alt']) : '',
            'caddress'           => isset($_POST['caddress']) ? trim($_POST['caddress']) : '',
            'cmap_url'           => isset($_POST['cmap_url']) ? trim($_POST['cmap_url']) : '',
            'cworking_hours'     => isset($_POST['cworking_hours']) ? trim($_POST['cworking_hours']) : '',
            'ccontact_name'      => isset($_POST['ccontact_name']) ? trim($_POST['ccontact_name']) : '',
            'ccontact_phone'     => isset($_POST['ccontact_phone']) ? trim($_POST['ccontact_phone']) : '',
            'ccheck_src'         => isset($_POST['ccheck_src']) ? trim($_POST['ccheck_src']) : '',
            'ccta_booking_label' => isset($_POST['ccta_booking_label']) ? trim($_POST['ccta_booking_label']) : '',
            'cservices_json'     => isset($_POST['cservices_json']) ? trim($_POST['cservices_json']) : '[]',
            'cfaq_json'          => isset($_POST['cfaq_json']) ? trim($_POST['cfaq_json']) : '[]',
            'cstatus'            => $status,
            'nallow_booking'     => $allow_booking,
            'norder'             => isset($_POST['norder']) ? intval($_POST['norder']) : 0,
            'ddate02'            => date('Y-m-d H:i:s')
        );

        if ($nid > 0) {
            $this->db->where('nid', $nid);
            $this->db->update('tlocations', $payload);
            $_SESSION['loc_flash_msg'] = 'Đã cập nhật hồ sơ điểm thành công.';
        } else {
            $payload['ddate01'] = date('Y-m-d H:i:s');
            $this->db->insert('tlocations', $payload);
            $_SESSION['loc_flash_msg'] = 'Đã thêm hồ sơ điểm mới thành công.';
        }

        redirect(base_url() . 'index.php/do_location_listview');
    }

    public function f_delete_one($nid = 0)
    {
        $nid = intval($nid);
        if ($nid > 0) {
            $this->db->where('nid', $nid);
            $this->db->delete('tlocations');
            $_SESSION['loc_flash_msg'] = 'Đã xóa hồ sơ điểm.';
        }
        redirect(base_url() . 'index.php/do_location_listview');
    }
}
