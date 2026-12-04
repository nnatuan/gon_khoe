<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class do_product extends CI_Controller
{
    var $m_nid_user_login = '';
    var $m_nid            = '';
    var $m_event          = '';
    var $m_button_click   = '';
    var $m_link_page      = '';
    var $m_link_cancel    = '';
    var $m_form_title     = '';

    // Fields
    var $m_txt_ccode           = '';
    var $m_txt_ccode2          = '';
    var $m_txt_cproducts       = '';
    var $m_cbo_nid_cat_products= '';
    var $m_txt_fprice          = '';
    var $m_txt_nso_buoi_lt     = '0';
    var $m_txt_nstatus         = 1;

    var $m_obj_cat_product_view= array();
    var $m_error_msg           = '';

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
        $this->load->model('product_model');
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
        $this->m_event = 'add';
        $this->m_nid   = '0';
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

        if (isset($_POST['txt_cproducts']) || isset($_POST['txt_ccode'])) {
            $this->m_txt_ccode           = isset($_POST['txt_ccode']) ? trim($_POST['txt_ccode']) : '';
            $this->m_txt_ccode2          = isset($_POST['txt_ccode2']) ? trim($_POST['txt_ccode2']) : '';
            $this->m_txt_cproducts       = isset($_POST['txt_cproducts']) ? trim($_POST['txt_cproducts']) : '';
            $this->m_cbo_nid_cat_products= isset($_POST['cbo_nid_cat_products']) ? $_POST['cbo_nid_cat_products'] : '';
            
            $raw_price                   = isset($_POST['txt_fprice']) ? trim($_POST['txt_fprice']) : '0';
            $this->m_txt_fprice          = str_replace(array('.', ','), '', $raw_price);
            
            $this->m_txt_nso_buoi_lt     = isset($_POST['txt_nso_buoi_lt']) ? intval($_POST['txt_nso_buoi_lt']) : 0;
            $this->m_txt_nstatus         = isset($_POST['txt_nstatus']) ? intval($_POST['txt_nstatus']) : 1;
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
        $this->m_link_page   = base_url() . 'index.php/do_product/f_update_edit';
        $this->m_link_cancel = base_url() . 'index.php/do_product_listview';

        switch ($this->m_event) {
            case 'edit':
                $obj_data = $this->product_model->get_byid($this->m_nid);
                if ($obj_data) {
                    $this->m_txt_ccode            = $obj_data['ccode'];
                    $this->m_txt_ccode2           = isset($obj_data['ccode2']) ? $obj_data['ccode2'] : '';
                    $this->m_txt_cproducts        = $obj_data['cproducts'];
                    $this->m_cbo_nid_cat_products = $obj_data['nid_cat_products'];
                    $this->m_txt_fprice           = $obj_data['fprice'];
                    $this->m_txt_nso_buoi_lt      = isset($obj_data['nso_buoi_lt']) ? $obj_data['nso_buoi_lt'] : 0;
                    $this->m_txt_nstatus          = $obj_data['nstatus'];
                }
                $this->m_link_page  = base_url() . 'index.php/do_product/f_update_edit';
                $this->m_form_title = 'Chỉnh sửa Sản Phẩm: <span style="color:#1ABB9C">' . htmlspecialchars($this->m_txt_cproducts) . '</span>';
                $this->m_event      = 'update_edit';
                break;

            case 'add':
                $this->m_form_title = 'Thêm mới Sản Phẩm / Dịch Vụ';
                $this->m_link_page  = base_url() . 'index.php/do_product/f_update_add';
                $this->m_event      = 'update_add';
                break;

            case 'update_edit':
                if ($this->m_button_click == 'btn_submit') {
                    if ($this->update_data() == TRUE) {
                        redirect('do_product_listview');
                    }
                }
                $this->m_form_title = 'Chỉnh sửa Sản Phẩm: <span style="color:#1ABB9C">' . htmlspecialchars($this->m_txt_cproducts) . '</span>';
                $this->m_link_page  = base_url() . 'index.php/do_product/f_update_edit';
                break;

            case 'update_add':
                if ($this->m_button_click == 'btn_submit') {
                    if ($this->insert_data() == TRUE) {
                        redirect('do_product_listview');
                    }
                }
                $this->m_link_page  = base_url() . 'index.php/do_product/f_update_add';
                $this->m_form_title = 'Thêm mới Sản Phẩm / Dịch Vụ';
                break;
        }

        $this->m_obj_cat_product_view = Obj_get_cat_product_list();
    }

    private function do_business()
    {
        $data['event']               = $this->m_event;
        $data['lbl_form_title']      = $this->m_form_title;
        $data['link_page']           = $this->m_link_page;
        $data['link_cancel']         = $this->m_link_cancel;
        $data['btn_update']          = 'Xác nhận';
        $data['btn_cancel']          = 'Quay về';

        $data['m_message']           = $this->m_error_msg;
        $data['nid']                 = $this->m_nid;
        $data['txt_ccode']           = $this->m_txt_ccode;
        $data['txt_ccode2']          = $this->m_txt_ccode2;
        $data['txt_cproducts']       = $this->m_txt_cproducts;
        $data['cbo_nid_cat_products']= $this->m_cbo_nid_cat_products;
        $data['cat_product_view']    = $this->m_obj_cat_product_view;
        $data['txt_fprice']          = $this->m_txt_fprice;
        $data['txt_nso_buoi_lt']     = $this->m_txt_nso_buoi_lt;
        $data['txt_nstatus']         = $this->m_txt_nstatus;

        $data['menu']                = Fget_menu_html($this->m_nid_user_login);
        $data['menu_active']         = 'product';

        $this->load->view('product_view/index', $data);
    }

    private function destroy_data()
    {
    }

    private function check_valid_not_null()
    {
        if ($this->m_txt_cproducts == '') {
            $this->m_error_msg = 'Tên sản phẩm / dịch vụ không được để trống!';
            return FALSE;
        }
        if ($this->m_txt_ccode == '') {
            $this->m_error_msg = 'Mã DV/SP không được để trống!';
            return FALSE;
        }
        return TRUE;
    }

    private function insert_data()
    {
        if ($this->check_valid_not_null() == TRUE) {
            $cat_name = get_cat_product_name($this->m_cbo_nid_cat_products);
            $data = array(
                'ccode'            => $this->m_txt_ccode,
                'ccode2'           => $this->m_txt_ccode2,
                'cproducts'        => $this->m_txt_cproducts,
                'nid_cat_products' => intval($this->m_cbo_nid_cat_products),
                'ccat_name'        => $cat_name,
                'fprice'           => !empty($this->m_txt_fprice) ? $this->m_txt_fprice : 0,
                'nso_buoi_lt'      => $this->m_txt_nso_buoi_lt,
                'nstatus'          => $this->m_txt_nstatus,
                'ddate01'          => date('Y-m-d H:i:s'),
            );

            $this->product_model->insert($data);
            return TRUE;
        }
        return FALSE;
    }

    private function update_data()
    {
        if ($this->check_valid_not_null() == TRUE) {
            $cat_name = get_cat_product_name($this->m_cbo_nid_cat_products);
            $data = array(
                'ccode'            => $this->m_txt_ccode,
                'ccode2'           => $this->m_txt_ccode2,
                'cproducts'        => $this->m_txt_cproducts,
                'nid_cat_products' => intval($this->m_cbo_nid_cat_products),
                'ccat_name'        => $cat_name,
                'fprice'           => !empty($this->m_txt_fprice) ? $this->m_txt_fprice : 0,
                'nso_buoi_lt'      => $this->m_txt_nso_buoi_lt,
                'nstatus'          => $this->m_txt_nstatus,
            );

            $this->product_model->update_bynid($this->m_nid, $data);
            return TRUE;
        }
        return FALSE;
    }
}
