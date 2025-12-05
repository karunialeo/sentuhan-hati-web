<?php $this->load->view('auth/header'); ?>
<div class="container">
    <div class="border-slider-top"></div>
	<br>
<div class="row clearfix">
		<div class="col-md-1 column">
		</div>
		<div class="col-md-10 column">
        <div class="bg-form">
			<form class="form-horizontal" action="https://payment.ipay88.co.id/epayment/entry.asp" method="post" id="form1" name="ePayment">
            	<h2 align="center" style="color:green">D O N A S I</h2>
				<hr><br>
				
				<div class="form-group">
					<?php
						$nominaldonasi = $getData[0]['nominal_donasi'];
						$nominallain = $getData[0]['nominal_lain'];
						if($nominaldonasi=="more"){ $donateamount=$nominallain;}else{ $donateamount=$nominaldonasi;}
					?>
					<table class="table">
						<tr>
							<th><div align="center">Nama Donatur</div></th>
							<th><div align="center">Email</div></th>
							<th><div align="center">Nominal Donasi</div></th>
						</tr>
						<tr>
							<td><h4><?=$getData[0]['nama_lengkap']; ?></h4></td>
							<td><h4><?=$getData[0]['email']; ?></h4></td>
							<td>Rp. <h2><?=number_format($donateamount);?></h2></td>
							
						</tr>
					</table>
						<INPUT type="hidden" name="MerchantCode"  value="ID00205_S0001"> 
						<INPUT type="hidden" name="RefNo"  value="<?=$getData[0]['id_user']; ?>"> 
						<INPUT type="hidden" name="Amount"  value="<?=$donateamount;?>00"> 
						<INPUT type="hidden" name="Currency"  value="IDR"> 
						<INPUT type="hidden" name="ProdDesc"  value="<?=$getData[0]['nama_lengkap']; ?> (<?=$getData[0]['email']; ?>)"> 
						<INPUT type="hidden" name="UserName"  value="<?=$getData[0]['id_user'];?>"> 
						<INPUT type="hidden" name="UserEmail"  value="<?=$getData[0]['email'];?>"> 
						<INPUT type="hidden" name="UserContact"  value="<?=$getData[0]['mobile'];?>"> 
						<INPUT type="hidden" name="Remark"  value="Donasi"> 
						<INPUT type="hidden" name="Lang"   value="UTF-8"> 
						<INPUT type="hidden" name="Signature"  value="<?php echo base64_encode(hex2bin(sha1($signature = "YKtrL8fFMhID00205_S0001".$getData[0]['id_user']."".$donateamount."00IDR"))); ?>"> 
						<INPUT type="hidden" name="ResponseURL" value="<?php echo site_url(); ?>register/payment_response"> 
						<INPUT type="hidden" name="BackendURL" value="<?php echo site_url(); ?>register/backend_response">  						
				</div>				
				<br><br>
				<div class="form-group">
					<div align="center" class="col-md-2">
						<input type="submit" class="btn btn-primary" name="save" id="save" value="Kartu Kredit">
					</div>
					<div align="center" class="col-md-2">
						<a href="<?=site_url(); ?>register/transfer/<?=md5($getData[0]['iduser']); ?>" class="btn btn-info">Transfer Bank</a>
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