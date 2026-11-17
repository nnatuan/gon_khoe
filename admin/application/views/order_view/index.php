<?php 
	$this->load->view('header');
	$this->load->view('header_end');
	$this->load->view('modules/mod_header'); 
?>
<?php	
	switch ($event) 
	{
		case 'view':
			$this->load->view('order_view/order_listview');
			break;		
		case 'edit': 
		case 'update_edit': 
			$this->load->view('order_view/order');
			break;
		default:
			$this->load->view('order_view/order_listview');
			break;
	}
?>
<?php
	$this->load->view('modules/mod_footer');
	$this->load->view('footer');
?>
