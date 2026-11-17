<?php 
	$this->load->view('header');
	$this->load->view('header_end');
	$this->load->view('modules/mod_header'); 
?>
<?php	
	
	switch ($event) 
	{
		case 'view':
			$this->load->view('code_sale_view/code_sale_listview');
			break;			
		case 'add':
			$this->load->view('code_sale_view/code_sale');
			break;
		case 'edit': 
			$this->load->view('code_sale_view/code_sale');
			break;	
		case 'update_add': 
			$this->load->view('code_sale_view/code_sale');
			break;		
		case 'update_edit': 
			$this->load->view('code_sale_view/code_sale');
			break;
			

		default:
			echo $event . 'invalid event view site. please cotact with admin site for more informations';
	}
?>	

<?php
	$this->load->view('modules/mod_footer');
	$this->load->view('footer');
?>