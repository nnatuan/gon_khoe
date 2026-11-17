<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

/**
 * =================================================================
 * Gọn Khoẻ CMS - Fast Track Model
 * Quản lý hồ sơ kê khai tiền sử bệnh nhân (tfast_track)
 * =================================================================
 */   

class fast_track_model extends CI_Model
{
	var $m_table_name = '';
	var $m_view_name  = '';

	function __construct() 
	{	
		parent::__construct();
		$this->m_table_name = Fget_ap_table('tfast_track');
		$this->m_view_name 	= Vfast_track_view();
	}
	
	function get_byid($nid)
	{
		$this->db->where('nid', $nid);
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
		$this->db->where('nid', $num_nid);
		$this->db->delete($this->m_table_name);			
	}

	function get_listview_report($str_where_clause, $str_order_by_clause)	
	{
		$str_query = ' SELECT * FROM '.$this->m_view_name;
		$str_query = $str_query . ' ' . $str_where_clause . ' ';
		if (trim($str_order_by_clause) != '')
		{
			$str_query = $str_query . ' ORDER BY ' . $str_order_by_clause ;
		}	
		$obj_result = $this->db->query($str_query);
		return $obj_result ? $obj_result->result_array() : array();
	}

	function get_count_listview($str_where_clause)
	{		
		$str_query = ' SELECT nid FROM '.$this->m_view_name;
		$str_query = $str_query . ' ' . $str_where_clause . ' ';
		$obj_result = $this->db->query($str_query);  
		return $obj_result ? $obj_result->num_rows() : 0;
	}

	function get_listview_page($str_where_clause, $str_order_by_clause, $num_row_per_page, $num_current_page)
	{
		$str_query = ' SELECT * FROM '.$this->m_view_name;
		$str_query = $str_query . ' ' . $str_where_clause . ' ';
		
		if (trim($str_order_by_clause) != '')
		{
			$str_query = $str_query . ' ORDER BY ' . $str_order_by_clause ;
		}
		else
		{
			$str_query = $str_query . ' ORDER BY nid DESC ';
		}
		
		if ($num_current_page <= 1)
		{
			$str_query = $str_query . ' LIMIT 0, ' . $num_row_per_page ;
		}
		else
		{
			$start = ($num_current_page - 1) * $num_row_per_page;
			$str_query = $str_query . ' LIMIT ' . $start . ', ' . $num_row_per_page ;
		}	
		
		$obj_result = $this->db->query($str_query);  
		return $obj_result ? $obj_result->result_array() : array();
	}
}
