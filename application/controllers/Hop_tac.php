<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Hop_tac extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $this->load->database();
        $this->load->helper('ap_db');
        $this->load->helper('ap_object');
        $this->load->helper('ap_function');
        $this->load->helper('ap_view');
        $this->load->helper('ap_module');
        $this->load->model('Site_data_model');
    }

    public function index()
    {
        $data = $this->Site_data_model->get_common_data('hop-tac');
        $data['title']             = 'Hợp tác Gọn Khỏe (Partnership) cho Gym & Spa – Gọn Khoẻ by Qcare';
        $data['partner_locations'] = $this->Site_data_model->get_public_locations(array('gym', 'spa'));
        $this->load->view('hop_tac_page', $data);
    }
}
