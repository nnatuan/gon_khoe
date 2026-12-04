<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dia_diem extends CI_Controller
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

    /**
     * Danh sách Cơ sở & Điểm đối tác (/dia-diem)
     * Tách rõ 2 nhóm: "Trung tâm Gọn Khỏe" và "Điểm đối tác"
     */
    public function index()
    {
        $data = $this->Site_data_model->get_common_data('dia-diem');
        $data['title']            = 'Cơ sở & Điểm đối tác – Gọn Khoẻ by Qcare';
        $data['center_locations'] = $this->Site_data_model->get_public_locations('center');
        $data['partner_locations'] = $this->Site_data_model->get_public_locations(array('gym', 'spa'));

        $this->load->view('dia_diem_list', $data);
    }

    /**
     * Trang chi tiết 1 điểm theo slug (/dia-diem/fitup-gym, /dia-diem/fitup-spa, /dia-diem/phu-my-hung)
     * Dùng chung 1 mẫu CMS; ẩn hoàn toàn nếu trạng thái draft; gắn noindex nếu demo (Minh họa)
     */
    public function detail($slug = '')
    {
        $slug = preg_replace('/[^a-zA-Z0-9\-_]/', '', strtolower(trim($slug)));
        if (empty($slug)) {
            redirect(base_url() . 'dia-diem');
            return;
        }

        $location = $this->Site_data_model->get_public_location_by_slug($slug);
        if (empty($location)) {
            show_404();
            return;
        }

        $data = $this->Site_data_model->get_common_data('dia-diem');
        $data['location'] = $location;
        $data['title']    = $location['ch1_title'] . ' – Gọn Khoẻ by Qcare';

        // Bản thử / Minh họa (demo) không được lập chỉ mục SEO (Trang 5 & 7 PDF)
        $data['meta_noindex'] = ($location['cstatus'] !== 'active');

        $services = !empty($location['cservices_json']) ? json_decode($location['cservices_json'], true) : array();
        $faqs     = !empty($location['cfaq_json']) ? json_decode($location['cfaq_json'], true) : array();

        $enabled_services = array();
        if (is_array($services)) {
            foreach ($services as $sv) {
                if (!empty($sv['enabled'])) {
                    $enabled_services[] = $sv;
                }
            }
        }

        $data['enabled_services'] = $enabled_services;
        $data['faqs']             = is_array($faqs) ? $faqs : array();
        $data['is_active']        = ($location['cstatus'] === 'active');
        $data['can_book']         = ($location['cstatus'] === 'active' && intval($location['nallow_booking']) === 1);

        $this->load->view('dia_diem_detail', $data);
    }
}
