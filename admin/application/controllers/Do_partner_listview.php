<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Do_partner_listview extends CI_Controller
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
        $this->db->from('tpartner_leads');
        $this->db->order_by('nid', 'DESC');
        $q1 = $this->db->get();

        $this->db->select('*');
        $this->db->from('tlocation_bookings');
        $this->db->order_by('nid', 'DESC');
        $q2 = $this->db->get();

        $data['partner_leads']     = ($q1 && $q1->num_rows() > 0) ? $q1->result_array() : array();
        $data['location_bookings'] = ($q2 && $q2->num_rows() > 0) ? $q2->result_array() : array();
        $data['menu_active']       = 'partner';

        $this->load->view('header');
        $this->load->view('header_end');
        $this->load->view('modules/mod_header');
        $this->load->view('partner_view/partner_listview', $data);
        $this->load->view('modules/mod_footer');
        $this->load->view('footer');
    }

    public function f_set_partner_status($nid = 0, $status = 0)
    {
        $this->db->where('nid', intval($nid));
        $this->db->update('tpartner_leads', array('nstatus' => intval($status), 'ddate02' => date('Y-m-d H:i:s')));
        redirect(base_url() . 'index.php/do_partner_listview');
    }

    public function f_delete_partner($nid = 0)
    {
        $this->db->where('nid', intval($nid));
        $this->db->delete('tpartner_leads');
        redirect(base_url() . 'index.php/do_partner_listview');
    }

    public function f_set_loc_booking_status($nid = 0, $status = 0)
    {
        $this->db->where('nid', intval($nid));
        $this->db->update('tlocation_bookings', array('nstatus' => intval($status), 'ddate02' => date('Y-m-d H:i:s')));
        redirect(base_url() . 'index.php/do_partner_listview#tab-loc-bookings');
    }

    public function f_delete_loc_booking($nid = 0)
    {
        $this->db->where('nid', intval($nid));
        $this->db->delete('tlocation_bookings');
        redirect(base_url() . 'index.php/do_partner_listview#tab-loc-bookings');
    }
}
