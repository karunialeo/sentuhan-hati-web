<?php $this->load->view('auth/header'); ?>
<div class="container">
    <div class="border-slider-top"></div>
	<br>
<div class="row clearfix">
		<div class="col-md-2 column">
		</div>
		<div class="col-md-8 column">
        <div class="bg-form">
			<form class="form-horizontal" action="https://payment.ipay88.co.id/epayment/entry.asp" method="post" id="form1" name="ePayment">
            	<div class="pendaftaran" align="center">PEMBAYARAN</div>
				
				<div class="form-group">
					<table class="table">
						<tr>
							<td>Lama Langganan</td>
							<td>Harga per tahun</td>
							<td>Sub Total</td>
							<td>Diskon</td>
							<td>Total</td>
						</tr>
						<tr>
							<td><?=$getData[0]['lama_berlangganan']; ?> Tahun</td>
							<td>120.000</td>
							<td><?php $subtotal = $getData[0]['lama_berlangganan']*120000; echo $subtotal  ?></td>
							<td><?php if($getData[0]['lama_berlangganan']=="3"){ $diskon=$subtotal*0.25; echo "25% ($diskon)";}elseif($getData[0]['lama_berlangganan']=="2"){ $diskon=$subtotal*0.10; echo "10% ($diskon)";}else{ $diskon=$subtotal*0; echo "0%";}?></td>
							<td><?php echo $total = $subtotal-$diskon; ?></td>
						</tr>
						<tr>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td>Rp. <?=$total?></td>
						</tr>
					</table>
						<INPUT type="hidden" name="MerchantCode"  value="ID00205_S0001"> 
						<INPUT type="hidden" name="RefNo"  value="<?=$getData[0]['id_user']; ?>"> 
						<INPUT type="hidden" name="Amount"  value="<?php echo $total ?>00"> 
						<INPUT type="hidden" name="Currency"  value="IDR"> 
						<INPUT type="hidden" name="ProdDesc"  value="<?=$getData[0]['nama_lengkap']; ?> (<?=$getData[0]['email']; ?>)"> 
						<INPUT type="hidden" name="UserName"  value="<?=$getData[0]['id_user'];?>"> 
						<INPUT type="hidden" name="UserEmail"  value="<?=$getData[0]['email'];?>"> 
						<INPUT type="hidden" name="UserContact"  value="<?=$getData[0]['mobile'];?>"> 
						<INPUT type="hidden" name="Remark"  value="<?=$getData[0]['lama_berlangganan']; ?>"> 
						<INPUT type="hidden" name="Lang"   value="UTF-8"> 
						<INPUT type="hidden" name="Signature"  value="<?php echo base64_encode(hex2bin(sha1($signature = "YKtrL8fFMhID00205_S0001".$getData[0]['id_user']."".$total."00IDR"))); ?>"> 
						<INPUT type="hidden" name="ResponseURL" value="<?php echo site_url(); ?>register/payment_response"> 
						<INPUT type="hidden" name="BackendURL" value="<?php echo site_url(); ?>register/backend_response">  
						
				</div>
				
				
				<br><br>
				<div class="form-group">
					<div class="col-md-4">
						<a href="<?=site_url(); ?>" class="btn btn-warning">Cancel</a>
					</div>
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
		<div class="col-md-2 column">
			
		</div>
	</div>
</div>
<br><br><br>
<?php $this->load->view('auth/footer'); ?>