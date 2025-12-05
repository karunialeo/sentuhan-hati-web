<?php $this->load->view('auth/header'); ?>
<div class="container">
    <div class="border-slider-top"></div>
	<br>
<div class="row clearfix">
		<div class="col-md-2 column">
		</div>
		<div class="col-md-8 column">
        <div class="bg-form">
			<form class="form-horizontal" action="<?=site_url();?>register/trans" method="post" id="form1" name="ePayment">
            	<div class="pendaftaran" align="center">TRANSFER VIA <img src="<?=site_url();?>assets/images/logo_bca.png"></div>
				<br>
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
							<td>Rp. <b><?=$total?></b></td>
						</tr>
					</table>
						<INPUT type="hidden" name="MerchantCode"  value="Transfer BCA"> 
						<INPUT type="hidden" name="RefNo"  value="<?=$getData[0]['id_user']; ?>"> 
						<INPUT type="hidden" name="Amount"  value="<?php echo $total ?>"> 
						<INPUT type="hidden" name="Currency"  value="IDR"> 
						<INPUT type="hidden" name="ProdDesc"  value="<?=$getData[0]['nama_lengkap']; ?> (<?=$getData[0]['email']; ?>)"> 
						<INPUT type="hidden" name="UserName"  value="<?=$getData[0]['id_user'];?>"> 
						<INPUT type="hidden" name="UserEmail"  value="<?=$getData[0]['email'];?>"> 
						<INPUT type="hidden" name="UserContact"  value="<?=$getData[0]['mobile'];?>"> 
						<INPUT type="hidden" name="Remark"  value="Devotional"> 
						<INPUT type="hidden" name="Status"  value="11"> 
						<INPUT type="hidden" name="Lang"   value="UTF-8"> 
						<INPUT type="hidden" name="Signature"  value="<?=$getData[0]['id_user'];?>"> 
						
						<INPUT type="hidden" name="NamaLengkap"  value="<?=$getData[0]['nama_lengkap'];?>"> 
						<INPUT type="hidden" name="LamaBerlangganan"  value="<?=$getData[0]['lama_berlangganan'];?>"> 
						<INPUT type="hidden" name="Alamat"  value="<?=$getData[0]['alamat'];?>"> 
					<hr>
					
					Dapat ditransfer ke : <br>
					<b>BCA Kedoya Permai<br>
					A/N Yayasan Yaski<br>
					No. Acc. 372 301 6262</b> <br><br>

					Bukti transfer mohon konfirmasikan ke 021 59494223 (Pinkan) atau Fax. 021 59494228, Email Ke <a href="mailto:langganan@sentuhanhati.com">langganan@sentuhanhati.com</a><br><br>

					Donasi Anda akan kami gunakan untuk membantu pelayanan hamba-hamba Tuhan di pedalaman.<br><br>
					Mari, tumbuhkan iman percaya kepada Tuhan Yesus Kristus, bersama melayani, bertumbuh dan berbuah untuk kemuliaan nama-Nya. <br><br>

					Terimakasih atas segala bentuk bantuan dan dukungan Anda.<br>

						
				</div>
				
				
				<br><br>
				<div class="form-group">
					<div class="col-md-4">
						<a href="<?=site_url();?>register/pembayaran/<?=md5($getData[0]['iduser']); ?>" class="btn btn-warning">Kembali</a>
					</div>
					<div align="center" class="col-md-2">
						<input type="submit" class="btn btn-primary" name="save" id="save" value="Setuju">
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