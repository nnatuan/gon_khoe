<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

/**
 * =================================================================
 * Gọn Khoẻ CMS - Cat Package Model (Danh mục gói dịch vụ & giảm cân)
 * =================================================================
 */	
class cat_package_model extends CI_Model
{
	var $m_table_name = '';
	var $m_view_name = '';

	function __construct() 
	{	
		parent::__construct();
		$this->m_table_name = Fget_ap_table('tcat_package');
		$this->m_view_name 	= Vcat_package();
	}
	
	function get_byid($nid)
	{
		$this->db->where('nid', $nid);
		$obj_result = $this->db->get($this->m_table_name); 
		return $obj_result->row_array();
	}
	
	function insert($arr_data)
	{
		$this->db->insert($this->m_table_name, $arr_data);		
	}

	function update_bynid($num_nid, $arr_data)
	{
		$this->db->where('nid', $num_nid);
		$this->db->update($this->m_table_name, $arr_data);
	}

	private function checkvalid_delete($num_nid)	
	{	
		$field_cat_fk = $this->db->field_exists('nid_cat_package', Fget_ap_table('tpackage')) ? 'nid_cat_package' : 'nid_cat_products';
		$this->db->where($field_cat_fk, $num_nid);
		$obj_result = $this->db->get(Fget_ap_table('tpackage'));
		if($obj_result && $obj_result->num_rows() > 0)
			return FALSE;
		
		return TRUE;	
	}	

	function delete_byid($num_nid)
	{
		if($this->checkvalid_delete($num_nid) == TRUE)
		{
			$this->db->where('nid', $num_nid);
			$this->db->delete($this->m_table_name);			
		}
	}

	function get_listview_report($str_where_clause, $str_order_by_clause)	
	{
		$str_query = ' SELECT * FROM '.$this->m_view_name;
		$str_query .= ' ' . $str_where_clause . ' ';
		if (trim($str_order_by_clause) != '')
		{
			$str_query .= ' order by ' . $str_order_by_clause;
		}	
		$obj_result = $this->db->query($str_query);
		return $obj_result->result_array();
	}

	function get_count_listview($str_where_clause)
	{		
		$str_query = ' SELECT nid FROM '.$this->m_view_name;
		$str_query .= ' ' . $str_where_clause . ' ';
		$obj_result = $this->db->query($str_query);  
		return $obj_result ? $obj_result->num_rows() : 0;
	}

	function get_listview($str_where_clause, $str_order_by_clause, $num_row_per_page, $num_current_page, $num_total_row)
	{		
		$str_query = ' SELECT * FROM '.$this->m_view_name;
		$str_query .= ' ' . $str_where_clause . ' ';
		
		if (trim($str_order_by_clause) != '')
		{
			$str_query .= ' order by ' . $str_order_by_clause . ' ';
		}	
		
		if ($num_total_row > 0)
		{	
			$str_query .= ' limit ' . (($num_current_page - 1) * $num_row_per_page) . ' , ' . $num_row_per_page;		
		}
		
		$obj_result = $this->db->query($str_query);  
		return $obj_result ? $obj_result->result_array() : array();
	}
}

