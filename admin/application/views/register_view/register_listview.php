<!-- page content -->
<form name="frm_main" method="post" action="<?php echo $link_page; ?>"> 
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3><small></small></h3>
              </div>

              <div class="title_right text-right">

              </div>
            </div>

            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>DANH SÁCH ĐĂNG KÝ XÉT NGHIỆM</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                     
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                      <div class="row">
                          <div class="col-sm-12">
                            <div class="card-box table-responsive">
							<table id="datatable" class="table table-striped table-bordered" style="width:100%">
							  <thead>
								<tr>
								  <th>#</th>
								  <th>Họ tên</th>
								  <th>SĐT</th>
								  <th>Mong muốn giảm cân</th>
								  <th>Ghi chú</th>
								  <th>Thời gian đăng ký</th>
								</tr>
							  </thead>
								<tbody>
								<?php $i=1; 
								foreach($data_view as $data){
								?>
								  <tr>
									 <td><?php echo $i; ?></td>
									 <td class="text-left"><?php echo $data['cname']; ?></td> 
									 <td class="text-left"><?php echo $data['cphone']; ?></td>
									 <td class="text-left"><?php echo $data['ccan_giam']; ?></td>
									 <td class="text-left"><?php echo $data['cnote']; ?></td>					 
									 <td><?php echo date('d/m/Y h:i:s',$data['ctime']); ?></td>
								  </tr>
								<?php $i++;} ?>
							  </tbody>
							</table>
						  </div>
						  </div>
					  </div>
					</div>
                </div>
              </div>

			</div>
          </div>
        </div>
		</form>
        <!-- /page content -->