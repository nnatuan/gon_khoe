<div id="ContentMessage">
	<div id="NoteContentMessage">
		<?php //echo $get_message_notnull ?>
	</div>
	
	<div id="ErrorContentMessage">
		<?php //echo $lbl_error_msg; ?>
	</div>
</div>		
<form  name='form_main' id="form_main" method="post" action="" enctype="multipart/form-data">	
<div id="SiteContent_main">			
	
	
	<div id="EditContent">
		<table class="EditStyle01" >
			<tbody>		
				<tr>
						<td class="key" width="150" align="right">
						<?php echo "Số lượng phát sinh"; ?>				</td>
						<td width="400">
							<select id="sl-ma-giam-gia" style="width:180px">
								<option selected="selected" value="10">10</option>
								<option value="20">20</option>
								<option value="30">30</option>
								<option value="40">40</option>
								<option value="50">50</option>
							</select>
						</td>
				</tr>
				<tr>
						<td class="key" width="150" align="right">
						<?php echo "Phần trăm giảm"; ?>					</td>
						<td width="400">
							<input style="width:180px;box-sizing: border-box;" type="text" id="cper" value="5">				
						</td>
				</tr>
				<?php /*
				<tr>
						<td class="key" width="150" align="right">
						<?php echo "Cho tất cả SP"; ?>					</td>
						<td width="400">
							<select id="call" style="width:180px">
								<option selected="selected" value="1">Yes</option>
								<option value="0">No</option>
							</select>			
						</td>
				</tr>
				*/ ?>
				<tr>
						<td class="key" width="150" align="right">
						<?php echo "Loại"; ?>					</td>
						<td width="400">
							<select id="ctype" style="width:180px">
								<option selected="selected" value="1">Sử dụng 1 lần</option>
								<option value="0">Sử dụng nhiều lần</option>
							</select>			
						</td>
				</tr>				
				<tr>
						<td class="key" width="150" align="right">&nbsp;</td>
						<td>			
							<input type="button" name="btn_submit" style="width:80px;" value ="Xác nhận" 
								onclick="phat_sinh_ma_giam_gia();" class="button"/>
													   
							<input name="btn_cancel" style="width:80px;" type="button" 
							   value = "Quay lại"
							   onclick="location.href='<?php echo base_url(); ?>index.php/do_code_sale_listview '" class="button" />						
						</td>
				</tr>
			
			</tbody>				
		</table>
	</div>

	<input name="hidden_event" type="hidden" value = "<?php echo $event; ?>"  />
	<input type="hidden" name="hidden_button_click"  value = "" />	
</div>
</form>

<!-- BAT BUOC CAC FORM NHAP LIEU DEU PHAI DUNG SCRIPT NAY. -->

<script type="text/javascript" >
function phat_sinh_ma_giam_gia()
{
	var _sl = $("#sl-ma-giam-gia").val();
	var _cper = $("#cper").val();
	var _ctype = $("#ctype").val();
	var _call = $("#call").val();
	$.ajax({
		type: "POST",
		url: "<?php echo base_url()?>index.php/ajax_actions/phat_sinh_ma_giam_gia",
		data: { sl: _sl, cper: _cper, ctype: _ctype, call: _call },
		success: function(msg) {
			location.href = "<?php echo base_url()?>index.php/do_code_sale_listview";
		}
	});
}
function js_SetSubmitButtonClick(obj_form, btn_name) 
	{
		obj_form.hidden_button_click.value = btn_name;
		obj_form.submit();		
	}	

</script>