<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

/**
 * =================================================================
 * Tokaban Standard System.
 * CodeIniter Tokaban framework for PHP.
 *
 * @package		: CI-ap_ 
 * @author		: Tokaban R&D Team.
 * 				: an_hm87
 * @copyright	: Copyright (c) 2009, Tokaban, Inc.
 * @since		: Version 2.0
 * =================================================================
 */   

/**
 *------------------------------------------------------------------
 * member_model class
 *
 * 
 * @package		ap_standard_system
 * @subpackage	models
 * @category	
 * @author		Hoang Minh An
 *------------------------------------------------------------------
 */	
class member_model extends CI_Model
{
	var $m_table_name = ''; // ten table can su dung trong model.
	var $m_view_name='';	// ten view can su dung trong model.

function __construct() 
	{	
		parent::__construct();
		$this->m_table_name = Fget_ap_table('tmember');
		$this->m_view_name 	= Vmember_view();
	}
	
//
// Luu y cach su dung gia tri tra ve.
// Cach truy xuat gia tri tra ve $obj_row['nid']
function get_byid($nid)
		{
			$this->db->where('nid',$nid);
			$obj_result = $this->db->get($this->m_table_name);  
			//return $obj_result->result_array();
			return  $obj_result->row_array();
		}
		
//
//
//
function insert($arr_data)
	{
		$this->db->insert($this->m_table_name, $arr_data);		
	}

//
//
//
function update_bynid($num_nid, $arr_data)
	{
		$this->db->where('nid', $num_nid);
		$this->db->update($this->m_table_name, $arr_data);
	}

//
//
//
private function checkvalid_delete($num_nid)	
	{			
		if ($num_nid>3)
			return 	TRUE;
		else
			return FALSE;	
	}	

//
//
//
function delete_byid($num_nid)
	{

			$this->db->where('nid', $num_nid);
			$this->db->delete($this->m_table_name);			

	}

//
//
//		
function get_listview_report($str_where_clause, $str_order_by_clause)	
	{
		$str_query = ' SELECT * FROM  '.Vuser_view();
		$str_query = $str_query . ' ' . $str_where_clause . ' ';
		if (trim($str_order_by_clause)!= '')
		{
			$str_query = $str_query . ' order by ' . $str_order_by_clause ;
		}	
		$obj_result = $this->db->query($str_query);
		return $obj_result->result_array();
	}
//
//
//	
function get_count_listview($str_where_clause)
	{		
		$str_query = ' SELECT view.nid FROM '.$this->m_view_name;
		$str_query = $str_query . ' ' . $str_where_clause . ' ';
		$obj_result = $this->db->query($str_query);  
		return $obj_result->num_rows();
	}

/**
 *-------------------------------------------------------------------
 * @creator 		: Hoang Minh An- an_hm87@tokaban.com
 * @finished date	: 2009/11/09
 * @description		: Tra ve tong so dong tu cau lenh sql tuong ung
 * @access	        : public
 *
 * @param string	: $str_where_clause       : menh de where
 * 					: 
 * @return string	: $obj_result->num_rows() : tong so dong
 *-------------------------------------------------------------------
 * @editor   	    : 
 * @finished date	: 
 * @editing content	: 
 *-------------------------------------------------------------------
 */
function get_listview($str_where_clause, $str_order_by_clause, $num_row_per_page, $num_current_page, $num_total_row)
	{		
		$str_query = ' SELECT view.* FROM  '.$this->m_view_name;
		
		$str_query = $str_query . ' ' . $str_where_clause . ' ';
		
		if (trim($str_order_by_clause)!= '')
			{$str_query = $str_query . ' order by ' . $str_order_by_clause . ' ';}	
		
		if ($num_total_row > 0)
		{	
			$str_query = $str_query . ' limit '. ($num_current_page -1 )* $num_row_per_page . ' , ' . $num_row_per_page;		
		}
		
		$obj_result = $this->db->query($str_query);  
		return $obj_result->result_array();
	}

//
/**
 *-------------------------------------------------------------------
 * @creator 		: Cao An Phu - phu_ca86@tokaban.com
 * @finished date	: 2009/05/08
 * @description		: Xuat du lieu ra excel 
 * @access	        : public
 *
 * @param string	: $report_name    :  ten file excel
 * 					: $data           :  mang du lieu de xuat excel
 *
 * @return string	: 
 *-------------------------------------------------------------------
 * @editor   	    : Hoang Minh An - an_hm87@tokaban.com
 * @finished date	: 2009/11/11
 * @editing content	: 
 *-------------------------------------------------------------------
 */			
function export_excel($report_name,$data)	
	{
		header("Content-type: application/vnd.ms-excel"); 
		header("Content-Disposition: attachment; filename=".$report_name);
		header("Pragma: no-cache");
		header("Expires: 0");
		print ($this->load->view('member_view/ap_member_excel.php',$data));
	}
/**
 |====================================================================
 | DANH SACH CAC HAM DINH NGHIA THEM
 |====================================================================
 */
	function get_distinct_branches()
	{
		$str_query = 'SELECT DISTINCT cbranch FROM ' . $this->m_table_name . ' WHERE cbranch IS NOT NULL AND cbranch != "" ORDER BY cbranch ASC';
		$res = $this->db->query($str_query);
		return $res ? $res->result_array() : array();
	}

	function get_orders_and_details_by_member($member_phone, $member_code = '', $member_code2 = '')
	{
		$tbl_order  = Fget_ap_table('torder');
		$tbl_detail = Fget_ap_table('torder_detail');

		$conds = array();
		if (!empty($member_phone)) {
			$clean_phone = preg_replace('/[^0-9]/', '', $member_phone);
			$conds[] = "a.cphone = '" . $this->db->escape_str($member_phone) . "'";
			if (!empty($clean_phone) && $clean_phone != $member_phone) {
				$conds[] = "a.cphone LIKE '%" . $this->db->escape_like_str($clean_phone) . "%'";
			}
		}
		if (!empty($member_code)) {
			$conds[] = "a.cmember_code = '" . $this->db->escape_str($member_code) . "'";
			$conds[] = "a.cmember_code2 = '" . $this->db->escape_str($member_code) . "'";
		}
		if (!empty($member_code2)) {
			$conds[] = "a.cmember_code = '" . $this->db->escape_str($member_code2) . "'";
			$conds[] = "a.cmember_code2 = '" . $this->db->escape_str($member_code2) . "'";
		}

		if (empty($conds)) {
			return array(
				'orders' => array(),
				'details' => array(),
				'total_spent' => 0,
				'order_count' => 0,
				'service_count' => 0
			);
		}

		$where_sql = implode(' OR ', $conds);

		// 1. Lấy danh sách đơn hàng
		$sql_orders = "SELECT a.* FROM {$tbl_order} as a WHERE ({$where_sql}) ORDER BY a.dorder_date DESC, a.nid DESC";
		$q_orders = $this->db->query($sql_orders);
		$orders = $q_orders ? $q_orders->result_array() : array();

		// 2. Lấy chi tiết dịch vụ/sản phẩm
		$order_ids = array();
		$total_spent = 0;
		foreach ($orders as $ord) {
			$order_ids[] = intval($ord['nid']);
			$total_spent += floatval($ord['ftotal_amount']);
		}

		$details = array();
		if (!empty($order_ids)) {
			$ids_str = implode(',', $order_ids);
			$sql_details = "SELECT d.* FROM {$tbl_detail} as d WHERE d.nid_order IN ({$ids_str}) ORDER BY d.dorder_date DESC, d.nid ASC";
			$q_details = $this->db->query($sql_details);
			$details = $q_details ? $q_details->result_array() : array();
		}

		return array(
			'orders' => $orders,
			'details' => $details,
			'total_spent' => $total_spent,
			'order_count' => count($orders),
			'service_count' => count($details)
		);
	}

}
