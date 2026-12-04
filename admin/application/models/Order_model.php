<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

/**
 * =================================================================
 * Gọn Khoẻ CMS - Order Model (Quản lý đơn hàng & chi tiết hóa đơn)
 * =================================================================
 */
class order_model extends CI_Model
{
	var $m_table_name 	= '';
	var $m_table_detail = '';
	var $m_view_name	= '';

	function __construct() 
	{	
		parent::__construct();
		$this->m_table_name   = Fget_ap_table('torder');
		$this->m_table_detail = Fget_ap_table('torder_detail');
		$this->m_view_name 	  = Vorder();
	}
	
	function get_byid($nid)
	{
		$this->db->where('nid', $nid);
		$obj_result = $this->db->get($this->m_table_name); 
		return $obj_result ? $obj_result->row_array() : array();
	}

	function get_by_code($ccode)
	{
		$this->db->where('ccode', $ccode);
		$obj_result = $this->db->get($this->m_table_name); 
		return $obj_result ? $obj_result->row_array() : array();
	}
	
	function insert($arr_data)
	{
		$this->db->insert($this->m_table_name, $arr_data);
		return $this->db->insert_id();
	}

	function update_bynid($num_nid, $arr_data)
	{
		$this->db->where('nid', $num_nid);
		$this->db->update($this->m_table_name, $arr_data);
	}

	function delete_byid($num_nid)
	{
		$this->db->where('nid_order', $num_nid);
		$this->db->delete($this->m_table_detail);

		$this->db->where('nid', $num_nid);
		$this->db->delete($this->m_table_name);
	}
	
	function delete_order_detail_byid($num_nid)
	{
		$this->db->where('nid_order', $num_nid);
		$this->db->delete($this->m_table_detail);
	}

	function get_details_by_order_id($nid_order)
	{
		$this->db->where('nid_order', $nid_order);
		$this->db->order_by('nid', 'ASC');
		$obj_result = $this->db->get($this->m_table_detail);
		return $obj_result ? $obj_result->result_array() : array();
	}

	function get_distinct_branches()
	{
		$this->db->distinct();
		$this->db->select('cbranch');
		$this->db->where('cbranch IS NOT NULL');
		$this->db->where("cbranch != ''");
		$this->db->order_by('cbranch', 'ASC');
		$obj_result = $this->db->get($this->m_table_name);
		return $obj_result ? $obj_result->result_array() : array();
	}

	function get_count_listview($str_where_clause)
	{		
		$str_query = ' SELECT COUNT(nid) as total_cnt FROM '.$this->m_view_name;
		$str_query .= ' ' . $str_where_clause . ' ';
		$obj_result = $this->db->query($str_query);  
		if ($obj_result && $row = $obj_result->row_array()) {
			return intval($row['total_cnt']);
		}
		return 0;
	}

	function get_listview($str_where_clause, $str_order_by_clause, $num_row_per_page, $num_current_page, $num_total_row)
	{		
		$str_query = ' SELECT * FROM '.$this->m_view_name;
		$str_query .= ' ' . $str_where_clause . ' ';
		
		if (trim($str_order_by_clause) != '') {
			$str_query .= ' ORDER BY ' . $str_order_by_clause . ' ';
		} else {
			$str_query .= ' ORDER BY dorder_date DESC, nid DESC ';
		}
		
		if ($num_total_row > 0 && $num_row_per_page > 0) {
			$offset = max(0, ($num_current_page - 1) * $num_row_per_page);
			$str_query .= ' LIMIT ' . $offset . ', ' . intval($num_row_per_page);
		}
		
		$obj_result = $this->db->query($str_query);  
		return $obj_result ? $obj_result->result_array() : array();
	}

	function get_order_summary_stats($str_where_clause)
	{
		$str_query = ' SELECT COUNT(nid) as total_orders, 
							  IFNULL(SUM(ftotal_amount), 0) as total_revenue, 
							  IFNULL(SUM(ftotal_price), 0) as total_price, 
							  IFNULL(SUM(fdiscount), 0) as total_discount 
					   FROM ' . $this->m_view_name;
		$str_query .= ' ' . $str_where_clause . ' ';
		$obj_result = $this->db->query($str_query);
		if ($obj_result && $row = $obj_result->row_array()) {
			return $row;
		}
		return array('total_orders' => 0, 'total_revenue' => 0, 'total_price' => 0, 'total_discount' => 0);
	}

	function get_listview_report($str_where_clause, $str_order_by_clause)	
	{
		$str_query = ' SELECT * FROM '.$this->m_view_name;
		$str_query .= ' ' . $str_where_clause . ' ';
		if (trim($str_order_by_clause) != '') {
			$str_query .= ' ORDER BY ' . $str_order_by_clause;
		} else {
			$str_query .= ' ORDER BY dorder_date DESC, nid DESC ';
		}
		$obj_result = $this->db->query($str_query);
		return $obj_result ? $obj_result->result_array() : array();
	}
}
