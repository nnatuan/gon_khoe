<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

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
    var $m_txt_nid             = '';
    var $m_txt_ccode           = '';
    var $m_txt_cproducts       = '';
    var $m_cbo_nid_cat_products= '';
    var $m_txt_fprice          = '';
    var $m_txt_fprice_sale     = '';
    var $m_txt_ctag            = '';
    var $cgioi_thieu           = '';
    var $m_txt_cnote           = '';
    var $nphobien              = 0;
    var $nhome                 = 1;
    var $m_txt_nstatus         = 1;
    var $m_txt_cindex          = 1;
    var $m_txt_cdescription    = '';
    var $m_txt_cdetail         = '';
    var $m_txt_cimage          = '';
    var $m_hidden_image_old    = '';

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

    private function m_language_key($str_key)
    {
        return $this->lang->line('lbl.product.' . $str_key);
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

        if (isset($_FILES["txt_cimage"])) {
            if ($_FILES["txt_cimage"]["name"] != '') {
                $path_full          = '../upload/images_product/full_images/';
                if (!is_dir($path_full)) {
                    mkdir($path_full, 0777, true);
                }
                $this->m_txt_cimage = Fupload_resize_img($_FILES["txt_cimage"], $path_full, 2000, 2000);
                if ($this->m_txt_cimage != '') {
                    $this->m_hidden_image_old = $this->m_txt_cimage;
                } else {
                    $this->m_hidden_image_old = isset($_POST['hidden_image_old']) ? $_POST['hidden_image_old'] : '';
                }
            }
        }

        if (isset($_POST['txt_cproducts'])) {
            $this->m_txt_ccode           = isset($_POST['txt_ccode']) ? trim($_POST['txt_ccode']) : '';
            $this->m_txt_cproducts       = isset($_POST['txt_cproducts']) ? trim($_POST['txt_cproducts']) : '';
            $this->m_cbo_nid_cat_products= isset($_POST['cbo_nid_cat_products']) ? $_POST['cbo_nid_cat_products'] : '';
            $this->m_txt_fprice          = isset($_POST['txt_fprice']) ? trim($_POST['txt_fprice']) : '';
            $this->m_txt_fprice_sale     = isset($_POST['txt_fprice_sale']) ? trim($_POST['txt_fprice_sale']) : '';
            $this->m_txt_ctag            = isset($_POST['txt_ctag']) ? trim($_POST['txt_ctag']) : '';
            $this->cgioi_thieu           = isset($_POST['cgioi_thieu']) ? trim($_POST['cgioi_thieu']) : '';
            $this->m_txt_cnote           = isset($_POST['txt_cnote']) ? trim($_POST['txt_cnote']) : '';
            $this->nphobien              = isset($_POST['nphobien']) ? intval($_POST['nphobien']) : 0;
            $this->nhome                 = isset($_POST['nhome']) ? intval($_POST['nhome']) : 1;
            $this->m_txt_nstatus         = isset($_POST['txt_nstatus']) ? intval($_POST['txt_nstatus']) : 1;
            $this->m_txt_cindex          = isset($_POST['txt_cindex']) ? trim($_POST['txt_cindex']) : '1';
            $this->m_txt_cdescription    = isset($_POST['txt_cdescription']) ? trim($_POST['txt_cdescription']) : '';
            $this->m_txt_cdetail         = isset($_POST['txt_cdetail']) ? trim($_POST['txt_cdetail']) : '';
        }

        if (isset($_POST['hidden_nid']))
            $this->m_nid = $_POST['hidden_nid'];
        if (isset($_POST['hidden_event']))
            $this->m_event = $_POST['hidden_event'];
        if (isset($_POST['hidden_button']))
            $this->m_button_click = $_POST['hidden_button'];
        if (isset($_POST['hidden_image_old']))
            $this->m_hidden_image_old = $_POST['hidden_image_old'];
    }

    private function caculate_data()
    {
        $this->m_link_page   = base_url() . 'index.php/do_product/f_update_edit';
        $this->m_link_cancel = base_url() . 'index.php/do_product_listview';

        switch ($this->m_event) {
            case 'edit':
                $obj_data                     = $this->product_model->get_byid($this->m_nid);
                if ($obj_data) {
                    $this->m_txt_ccode            = $obj_data['ccode'];
                    $this->m_txt_cproducts        = $obj_data['cproducts'];
                    $this->m_cbo_nid_cat_products = $obj_data['nid_cat_products'];
                    $this->m_txt_fprice           = $obj_data['fprice'];
                    $this->m_txt_fprice_sale      = $obj_data['fprice_sale'];
                    $this->m_txt_ctag             = $obj_data['ctag'];
                    $this->cgioi_thieu            = isset($obj_data['cgioi_thieu']) ? $obj_data['cgioi_thieu'] : '';
                    $this->m_txt_cnote            = $obj_data['cnote'];
                    $this->nphobien               = isset($obj_data['nphobien']) ? $obj_data['nphobien'] : 0;
                    $this->nhome                  = isset($obj_data['nhome']) ? $obj_data['nhome'] : 1;
                    $this->m_txt_nstatus          = $obj_data['nstatus'];
                    $this->m_txt_cindex           = $obj_data['cindex'];
                    $this->m_txt_cdescription     = $obj_data['cdescription'];
                    $this->m_txt_cdetail          = $obj_data['cdetail'];
                    $this->m_txt_cimage           = $obj_data['cimage'];
                }
                $this->m_link_page  = base_url() . 'index.php/do_product/f_update_edit';
                $this->m_form_title = 'Chỉnh sửa gói: <span style="color:#1ABB9C">' . $this->m_txt_cproducts . '</span>';
                $this->m_event      = 'update_edit';
                break;

            case 'add':
                $this->m_form_title = 'Thêm mới gói giảm cân / dịch vụ';
                $this->m_link_page  = base_url() . 'index.php/do_product/f_update_add';
                $this->m_event      = 'update_add';
                break;

            case 'update_edit':
                if ($this->m_button_click == 'btn_submit') {
                    if ($this->update_data() == TRUE) {
                        redirect('do_product_listview');
                    }
                }
                $this->m_form_title = 'Chỉnh sửa gói: <span style="color:#1ABB9C">' . $this->m_txt_cproducts . '</span>';
                $this->m_link_page  = base_url() . 'index.php/do_product/f_update_edit';
                break;

            case 'update_add':
                if ($this->m_button_click == 'btn_submit') {
                    if ($this->insert_data() == TRUE) {
                        redirect('do_product_listview');
                    }
                }
                $this->m_link_page  = base_url() . 'index.php/do_product/f_update_add';
                $this->m_form_title = 'Thêm mới gói giảm cân / dịch vụ';
                break;
        }

        // Lấy danh mục gói
        $this->m_obj_cat_product_view = Obj_get_cat_product_list($this->m_nid_user_login);
    }

    private function do_business()
    {
        $data['event']               = $this->m_event;
        $data['lbl_form_title']      = $this->m_form_title;
        $data['link_page']           = $this->m_link_page;
        $data['link_cancel']         = $this->m_link_cancel;
        $data['btn_update']          = 'Xác nhận';
        $data['btn_cancel']          = 'Quay về';
        $data['fr_img']              = Fstr_replace('admin/', '', base_url());

        $data['m_message']           = $this->m_error_msg;
        $data['nid']                 = $this->m_nid;
        $data['txt_ccode']           = $this->m_txt_ccode;
        $data['txt_cproducts']       = $this->m_txt_cproducts;
        $data['cbo_nid_cat_products']= $this->m_cbo_nid_cat_products;
        $data['cat_product_view']    = $this->m_obj_cat_product_view;
        $data['txt_fprice']          = $this->m_txt_fprice;
        $data['txt_fprice_sale']     = $this->m_txt_fprice_sale;
        $data['txt_ctag']            = $this->m_txt_ctag;
        $data['cgioi_thieu']         = $this->cgioi_thieu;
        $data['txt_cnote']           = $this->m_txt_cnote;
        $data['nphobien']            = $this->nphobien;
        $data['nhome']               = $this->nhome;
        $data['txt_nstatus']         = $this->m_txt_nstatus;
        $data['txt_cindex']          = $this->m_txt_cindex;
        $data['txt_cdescription']    = $this->m_txt_cdescription;
        $data['txt_cdetail']         = $this->m_txt_cdetail;

        if ($this->m_txt_cimage == '') {
            $this->m_txt_cimage = $this->m_hidden_image_old;
        }
        $data['txt_cimage']          = $this->m_txt_cimage;
        $data['menu_active']         = 'product';

        $this->load->view('product_view/index', $data);
    }

    private function destroy_data()
    {
    }

    private function check_valid_not_null()
    {
        if (empty($this->m_txt_ccode)) {
            $this->m_error_msg = 'Mã code gói không được để trống.';
            return FALSE;
        }
        if (empty($this->m_txt_cproducts)) {
            $this->m_error_msg = 'Tên gói không được để trống.';
            return FALSE;
        }
        return TRUE;
    }

    private function check_valid_before_insert()
    {
        if ($this->check_valid_not_null() == FALSE) {
            return FALSE;
        }
        if (fbcheck_exists_key_addnew('tproducts', 'ccode', $this->m_txt_ccode) == FALSE) {
            $this->m_error_msg = 'Mã code gói đã tồn tại, vui lòng chọn mã khác.';
            return FALSE;
        }
        return TRUE;
    }

    private function insert_data()
    {
        if ($this->check_valid_before_insert() == TRUE) {
            $data = array(
                'ccode'            => $this->m_txt_ccode,
                'cproducts'        => $this->m_txt_cproducts,
                'nid_cat_products' => !empty($this->m_cbo_nid_cat_products) ? intval($this->m_cbo_nid_cat_products) : 1,
                'fprice'           => !empty($this->m_txt_fprice) ? floatval(str_replace(array('.', ',', ' '), '', $this->m_txt_fprice)) : 0,
                'fprice_sale'      => !empty($this->m_txt_fprice_sale) ? floatval(str_replace(array('.', ',', ' '), '', $this->m_txt_fprice_sale)) : 0,
                'ctag'             => $this->m_txt_ctag,
                'cgioi_thieu'      => $this->cgioi_thieu,
                'cnote'            => $this->m_txt_cnote,
                'nphobien'         => $this->nphobien,
                'nhome'            => $this->nhome,
                'nstatus'          => $this->m_txt_nstatus,
                'cindex'           => $this->m_txt_cindex,
                'cdescription'     => $this->m_txt_cdescription,
                'cdetail'          => $this->m_txt_cdetail,
                'cimage'           => $this->m_txt_cimage,
                'niduser01'        => $this->m_nid_user_login,
                'niduser02'        => $this->m_nid_user_login,
                'ddate01'          => dbget_current_date(),
                'ddate02'          => dbget_current_date()
            );
            $this->product_model->insert($data);
            return TRUE;
        }
        return FALSE;
    }

    private function check_valid_before_update()
    {
        if ($this->check_valid_not_null() == FALSE)
            return FALSE;
        if (fbcheck_exists_key_update('tproducts', 'ccode', $this->m_txt_ccode, $this->m_nid) == FALSE) {
            $this->m_error_msg = 'Mã code gói đã trùng với bản ghi khác.';
            return FALSE;
        }
        return TRUE;
    }

    private function update_data()
    {
        if ($this->check_valid_before_update() == TRUE) {
            $data = array(
                'ccode'            => $this->m_txt_ccode,
                'cproducts'        => $this->m_txt_cproducts,
                'nid_cat_products' => !empty($this->m_cbo_nid_cat_products) ? intval($this->m_cbo_nid_cat_products) : 1,
                'fprice'           => !empty($this->m_txt_fprice) ? floatval(str_replace(array('.', ',', ' '), '', $this->m_txt_fprice)) : 0,
                'fprice_sale'      => !empty($this->m_txt_fprice_sale) ? floatval(str_replace(array('.', ',', ' '), '', $this->m_txt_fprice_sale)) : 0,
                'ctag'             => $this->m_txt_ctag,
                'cgioi_thieu'      => $this->cgioi_thieu,
                'cnote'            => $this->m_txt_cnote,
                'nphobien'         => $this->nphobien,
                'nstatus'          => $this->m_txt_nstatus,
                'cindex'           => $this->m_txt_cindex,
                'cdescription'     => $this->m_txt_cdescription,
                'cdetail'          => $this->m_txt_cdetail,
                'niduser02'        => $this->m_nid_user_login,
                'ddate02'          => dbget_current_date()
            );
            if ($this->m_txt_cimage != '') {
                $data['cimage'] = $this->m_txt_cimage;
            }
            $this->product_model->update_bynid($this->m_nid, $data);
            return TRUE;
        }
        return FALSE;
    }
}
