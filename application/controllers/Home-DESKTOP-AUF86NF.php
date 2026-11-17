<?php
class home extends CI_Controller
{
    var $data_view = '';
    var $title = '';
    var $tags = '';
    var $description = '';
    var $curr_page = '';
    var $row_per_page = '18';
    var $total_page = '';
    var $ntotal_row = 0;
	var $view_folder = '';
	var $nid_flash = '';
    function __construct()
	{ 
		parent::__construct();
        session_start();
        $this->load->database();
        $this->load->helper('ap_db');
        $this->load->helper('ap_object');
        $this->load->helper('ap_function');
        $this->load->helper('ap_view');
        $this->load->helper('ap_module');
        //$this->load->model('home_model');
        reset_page();
    }
	/*
    function add_cart($nid)
    {
        if (isset($_SESSION['cart'][$nid])) {
            $qty = $_SESSION['cart'][$nid] + 1;
        } else {
            $qty = 1;
        }
        $s                      = '';
        $_SESSION['cart'][$nid] = $qty;
        $_SESSION['back_link']  = base_url();
        redirect('home');
    }
    function delete_cart($nid)
    {
        if (isset($_SESSION['cart'][$nid]))
            unset($_SESSION['cart'][$nid]);
        $url = '';
        if (isset($_SESSION['back_link']))
            $url = $_SESSION['back_link'];
        else
            $url = base_url();
        redirect($url);
    } */
    function index()
    {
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
        //$this->load->language('ap', 'eng');
        //$_SESSION['back_link'] = base_url();
    }
    private function caculate_data()
    {
        $obj_data = get_config_byid(3);
        foreach ($obj_data as $data):
            $this->title = $data['cvalue'];
        endforeach;
        $obj_data = get_config_byid(2);
        foreach ($obj_data as $data):
            $this->tags = $data['cvalue'];
        endforeach;
        $obj_data = get_config_byid(4);
        foreach ($obj_data as $data):
            $this->description = $data['cvalue'];
        endforeach;
		
		/*
        if (isset($_SESSION['curr_page_product']))
            $this->curr_page = $_SESSION['curr_page_product'];
        if ($this->curr_page == '' OR $this->curr_page < 0)
            $this->curr_page = 1;
        $trow             = get_count_product_cat2();
        $this->ntotal_row = $trow;
        $this->total_page = round($trow / $this->row_per_page + 0.4);
		*/
		
		$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://"; 
	    $_SESSION['back_url'] = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
		
		$this -> load -> library('Mobile_Detect');
    	$detect = new Mobile_Detect();
    	if ($detect->isMobile() || $detect->isTablet() || $detect->isAndroidOS()) {
        	$this->view_folder ='mobile';
    	}else
    		$this->view_folder ='desktop';
		
		/*
		$time_search = strtotime(date("m/d/Y",time()));
		$flash = get_flash_today($time_search);
		if(isset($flash['nid'])) {
			$this->nid_flash = $flash['nid'];
		} else {
			$str = '';
			$list = get_product_random_flashsale(10);
			foreach ($list as $data) {
				$str .= $data['nid'].',';
			}
			
			$data           = array(
				"cvalue" => $str,
				"ctime" => strtotime(date("m/d/Y",time()))
			);
			$this->db->insert("tflash", $data);
			$this->nid_flash = dbget_identity();
		}
		*/
    }
    function set_page($page)
    {
        $this->curr_page               = $page;
        $_SESSION['curr_page_product'] = $page;
        $this->do_process();
    }
    private function do_business()
    {
        // 1. Nạp danh sách các gói dịch vụ từ CSDL (tproducts / therax_tproducts)
        $pkgs = array();
        $pkg_list = array();
        
        // Truy vấn dữ liệu sản phẩm gói dịch vụ
        $this->db->select('*');
        $this->db->from('tpackage');
        $this->db->where('nstatus', 1);
        $this->db->order_by('cindex', 'ASC');
        $res = $this->db->get();
        if ($res && $res->num_rows() > 0) {
            foreach ($res->result_array() as $row) {
                if (isset($row['cpackage']) && empty($row['cproducts'])) {
                    $row['cproducts'] = $row['cpackage'];
                } elseif (isset($row['cproducts']) && empty($row['cpackage'])) {
                    $row['cpackage'] = $row['cproducts'];
                }
                $code = !empty($row['ccode']) ? $row['ccode'] : ('pkg_'.$row['nid']);
                $pkgs[$code] = $row;
                $pkg_list[] = $row;
            }
        }

        // 2. Nạp cấu hình liên hệ cơ bản từ tconfig (Hotline, Địa chỉ, Email, Zalo)
        $hotline_data       = get_config_byid2(12);
        $address_data       = get_config_byid2(20);
        $email_data         = get_config_byid2(1);
        $zalo_data          = get_config_byid2(17);

        // 3. Nạp toàn bộ thông tin nội dung landing page từ bảng tmodule (Quản Lý Module)
        $m_check_fee        = get_module_bycode('check_fee');
        if (empty($m_check_fee)) $m_check_fee = get_module_byid(30);

        $m_stat_clients     = get_module_bycode('stat_clients');
        if (empty($m_stat_clients)) $m_stat_clients = get_module_byid(31);

        $m_stat_success     = get_module_bycode('stat_success');
        if (empty($m_stat_success)) $m_stat_success = get_module_byid(32);

        $m_stat_doctor      = get_module_bycode('stat_doctor');
        if (empty($m_stat_doctor)) $m_stat_doctor = get_module_byid(33);

        $m_doctor_name      = get_module_bycode('doctor_name');
        if (empty($m_doctor_name)) $m_doctor_name = get_module_byid(34);

        $m_doctor_spec      = get_module_bycode('doctor_spec');
        if (empty($m_doctor_spec)) $m_doctor_spec = get_module_byid(35);

        $m_hero_title       = get_module_bycode('hero_title');
        if (empty($m_hero_title)) $m_hero_title = get_module_byid(36);

        $m_hero_sub         = get_module_bycode('hero_subtitle');
        if (empty($m_hero_sub)) $m_hero_sub = get_module_byid(37);

        $m_hero_desc        = get_module_bycode('hero_description');
        if (empty($m_hero_desc)) $m_hero_desc = get_module_byid(38);

        $data['title']        = $this->title;
        $data['tags']         = $this->tags;
        $data['description']  = $this->description;
        $data['menu_sec']     = '';
        $data['menu_cat']     = '';
        $data['menu_top']     = 'home';
        $data['curr_page']    = $this->curr_page;
        $data['row_per_page'] = $this->row_per_page;
        $data['total_page']   = $this->total_page;
        $data['total_row']    = $this->ntotal_row;
        $data['data_view']    = $this->data_view;
        $data['g_ishome']     = 0;
        $data['view_folder']  = $this->view_folder;
        $data['nid_flash']    = $this->nid_flash;

        // Dynamic Data
        $data['packages']     = $pkgs;
        $data['pkg_list']     = $pkg_list;
        $data['hotline']      = !empty($hotline_data['cvalue']) ? $hotline_data['cvalue'] : '035.353.8887';
        $data['address']      = !empty($address_data['cvalue']) ? $address_data['cvalue'] : 'Số 1/05 Đường 0, Garden Court 2, Phường Tân Hưng, TP.HCM';
        $data['email']        = !empty($email_data['cvalue']) ? $email_data['cvalue'] : 'lienhe@gonkhoe.vn';
        $data['zalo']         = !empty($zalo_data['cvalue']) ? $zalo_data['cvalue'] : ('https://zalo.me/' . preg_replace('/[^0-9]/', '', $data['hotline']));

        // Lấy từ tmodule (trường cnote)
        $data['check_fee']    = !empty($m_check_fee['cnote']) ? intval(trim(strip_tags($m_check_fee['cnote']))) : 500000;
        $data['stat_clients'] = !empty($m_stat_clients['cnote']) ? trim(strip_tags($m_stat_clients['cnote'])) : '15000';
        $data['stat_success'] = !empty($m_stat_success['cnote']) ? trim(strip_tags($m_stat_success['cnote'])) : '92';
        $data['stat_doctor']  = !empty($m_stat_doctor['cnote']) ? trim(strip_tags($m_stat_doctor['cnote'])) : '1:1';
        $data['doctor_name']  = !empty($m_doctor_name['cnote']) ? trim(strip_tags($m_doctor_name['cnote'])) : 'ThS.BS Lê Minh Quang & Đội ngũ Chuyên gia';
        $data['doctor_spec']  = !empty($m_doctor_spec['cnote']) ? trim(strip_tags($m_doctor_spec['cnote'])) : 'Chuyên khoa Nội tiết • Tiểu đường • Y học chuyển hóa';
        $data['hero_title']   = !empty($m_hero_title['cnote']) ? $m_hero_title['cnote'] : 'GIẢM CÂN,<br><span class="text-[#0E3B54]">ĐÂU CẦN PHẢI KHỔ.</span>';
        $data['hero_sub']     = !empty($m_hero_sub['cnote']) ? trim(strip_tags($m_hero_sub['cnote'])) : 'Giảm cân & Sức khỏe chuyển hóa';
        $data['hero_desc']    = !empty($m_hero_desc['cnote']) ? trim(strip_tags($m_hero_desc['cnote'])) : 'Kế hoạch phù hợp với cuộc sống của bạn, do bác sĩ nội tiết đánh giá và theo dõi. Đăng ký nhanh, chăm sóc thuận tiện, cam kết hoàn phí nếu chưa đạt mục tiêu.';

        $this->load->view('home', $data);
    }
    private function destroy_data()
    {
    }
}