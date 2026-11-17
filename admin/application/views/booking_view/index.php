<?php 
	$this->load->view('header');
	$this->load->view('header_end');
	$this->load->view('modules/mod_header'); 
?>
<?php	
	switch ($event) 
	{
		case 'view':
			$this->load->view('booking_view/booking_listview');
			break;			
		default:
			$this->load->view('booking_view/booking_listview');
	}
?>
<?php
	$this->load->view('modules/mod_footer');
	$this->load->view('footer');
?>
