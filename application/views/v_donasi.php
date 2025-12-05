<?php $this->load->view('auth/header'); ?>
<script language="javascript">
			function getdonasi()
			{
				if(document.ePayment.donasi.value=='1'){
					document.getElementById("formdonasi").style.display = '';
				}
				else if(document.ePayment.donasi.value== '0'){				
					document.getElementById("formdonasi").style.display = 'none';
				}	
				else{
					document.getElementById("formdonasi").style.display = 'none';
				}				
												
			}
			
			function getmore()
			{
				if(document.ePayment.txtamount.value=='more'){
					document.getElementById("displaymore").style.display = '';
					document.ePayment.txtamount2.disabled=0;
				}
				else if(document.ePayment.txtamount.value!= 'more'){				
					document.getElementById("displaymore").style.display = 'none';
					document.ePayment.txtamount2.disabled=1;
				}else{
					document.getElementById("displaymore").style.display = 'none';
					document.ePayment.txtamount2.disabled=1;
				}				
												
			}
</script>
<div class="container">
    <div class="border-slider-top"></div>
	<br>
<div class="row clearfix">
		<div class="col-md-1 column">
		</div>
		<div class="col-md-10 column">
        <div class="bg-form">
			<form class="form-horizontal" action="<?=site_url(); ?>register/updatedonasi/<?=md5($getData[0]['iduser']); ?>" method="post" id="form1" name="ePayment">
            	<h2 align="center" style="color:green">D O N A S I</h2>
				<hr><br>
				
				<div class="form-group">
				<b>Anda diberkati melalui buku Renungan Sentuhan Hati?<br>Jadilah berkat dengan mendukung pelayanan kami.</b>
					<div class="radio">
					 <label>
						<input type="radio" name="txtdonasi" id="donasi" value="1" onchange="getdonasi()">
						<b>Ya</b>, saya ingin memberikan donasi
					  </label>
					</div>
					<div class="radio" style="display:none" id="formdonasi">
						<div class="radio">
							<div class="col-sm-12">
							  <label>
								<input type="radio" name="txtamount" id="txtamount" value="250000" onchange="getmore()">
								Rp. 250.000
							  </label>
							</div>
						</div>
						<div class="radio">
							<div class="col-sm-12">
							  <label>
								<input type="radio" name="txtamount" id="txtamount" value="500000" onchange="getmore()">
								Rp. 500.000
							  </label>
							 </div>
						</div>
						<div class="radio">
							<div class="col-sm-12">
							  <label>
								<input type="radio" name="txtamount" id="txtamount" value="1000000" onchange="getmore()">
								Rp. 1.000.000
							  </label>
							 </div>
						</div>
						<div class="radio">
							<div class="col-sm-12">
								<label>
								<input type="radio" name="txtamount" id="txtamount" value="more" onchange="getmore()">
								Nominal lain
								</label>
							</div>
							<div class="input-group col-sm-12" style="display:none" id="displaymore">
								<div class="input-group-addon">Rp.</div>
								<input style="width:200px" type="text" class="form-control" id="txtamount2" name="txtamount2" disabled placeholder="2000000">
							</div>
						</div>
					</div>
					
					<div class="radio col-sm-12">
					  <label>
						<input type="radio" name="txtdonasi" id="donasi" value="0" onchange="getdonasi()">
						<b>Lain Waktu</b>, saya hanya ingin membaca renungan sentuhan hati
					  </label>
					</div>					
				</div>
				
				
				<br><br>
				<div class="form-group">
					<div align="center" class="col-md-2">
						<button class="btn btn-primary btn-lg" type="submit">Lanjut <i class="fa fa-angle-double-right"></i><i class="fa fa-angle-double-right"></i></button>
					</div>
				</div>
				<br><br>
			</form>
            </div>
		</div>
		<div class="col-md-1 column">
			
		</div>
	</div>
</div>
<br><br><br>
<?php $this->load->view('auth/footer'); ?>