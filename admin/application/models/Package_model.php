<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

/**
 * =================================================================
 * Gọn Khoẻ CMS - Package Model (Gói dịch vụ & giảm cân)
 * =================================================================
 */	
class package_model extends CI_Model
{
	var $m_table_name = '';
	var $m_view_name = '';

	function __construct() 
	{	
		parent::__construct();
		$this->m_table_name = Fget_ap_table('tpackage');
		$this->m_view_name 	= Vpackage();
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
		$this->load->database();
		$this->db->where('nid', $num_nid);
		$this->db->update($this->m_table_name, $arr_data);
	}

	private function checkvalid_delete($num_nid)	
	{	
		return TRUE;	
	}	

	function delete_byid($num_nid)
	{
		if($this->checkvalid_delete($num_nid) == TRUE)
		{
			$obj_data = $this->get_byid($num_nid);		
			if (!empty($obj_data['cimage']))
			{
				$path = '.././upload/images_product/full_images/';
				if(file_exists($path.$obj_data['cimage']))
					delfile($path.$obj_data['cimage']);
			}							
			if (!empty($obj_data['cimage_resize']))
			{
				$path = '.././upload/images_product/resize_images/';
				if(file_exists($path.$obj_data['cimage_resize']))
					delfile($path.$obj_data['cimage_resize']);
			}	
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

