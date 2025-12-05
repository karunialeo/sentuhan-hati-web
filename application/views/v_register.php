<?php $this->load->view('auth/header'); ?>
<?php $this->load->view('auth/date'); ?>
<script language="javascript">
			function amount()
			{
				if(document.form1.txtlamalangganan.value=='1'){
					document.getElementById("amountid1").style.display = '';
					document.getElementById("amountid2").style.display = 'none';
					document.getElementById("amountid3").style.display = 'none';
				}
				else if(document.form1.txtlamalangganan.value== '2'){				
					document.getElementById("amountid1").style.display = 'none';
					document.getElementById("amountid2").style.display = '';
					document.getElementById("amountid3").style.display = 'none';
					
					
				}	
				else if(document.form1.txtlamalangganan.value== '3'){				
					document.getElementById("amountid1").style.display = 'none';
					document.getElementById("amountid2").style.display = 'none';
					document.getElementById("amountid3").style.display = '';	
					
				}else{
					document.getElementById("amountid1").style.display = 'none';
					document.getElementById("amountid2").style.display = 'none';
					document.getElementById("amountid3").style.display = 'none';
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
			<h2 align="center" style="color:green">
				REGISTRASI
			</h2><hr><br><?=$this->session->flashdata('pesan')?>
			<form class="form-horizontal" method="post" action="<?=site_url(); ?>register/add_user">
				<div class="form-group">
					<label for="nama" class="col-sm-4 control-label">Nama Lengkap<span style="color:#FF0000">*</span></label>
					<div class="col-sm-7">
						<input type="text" class="form-control" id="txtnamalengkap" name="txtnamalengkap" placeholder="Nama lengkap">
					</div>
				</div>
				<div class="form-group">
					<label for="nama" class="col-sm-4 control-label">Jenis Kelamin<span style="color:#FF0000">*</span></label>
					<div class="col-sm-6">
						<label class="radio-inline">
							<input type="radio" name="txtjeniskelamin" id="txtjeniskelamin" value="M" checked> Laki-laki
						</label>
						<label class="radio-inline">
							<input type="radio" name="txtjeniskelamin" id="txtjeniskelamin" value="F"> Perempuan
						</label>
					</div>
				</div>
				<div class="form-group">
					<label for="nama" class="col-sm-4 control-label">Tanggal Lahir<span style="color:#FF0000">*</span></label>
					<div class="col-sm-8">
						<div class="col-sm-4">
						<select name="txttgl" id="txttgl" class="form-control">
							<option value="">Tgl</option>
							
							<?php for($i=1; $i<=31; $i++){ if($i<=9){ $tgl = "0$i";}else{ $tgl=$i;} echo "<option value='$tgl'>$tgl</option>";}?>
						</select>
					 </div>
					 <div class="col-sm-4">
						<select name="txtbln" id="txtbln" class="form-control">
							<option value="">Bln</option>
							<option value="01">Januari</option>
							<option value="02">Februari</option>
							<option value="03">Maret</option>
							<option value="04">April</option>
							<option value="05">Mei</option>
							<option value="06">Juni</option>
							<option value="07">Juli</option>
							<option value="08">Agustus</option>
							<option value="09">September</option>
							<option value="10">Oktober</option>
							<option value="11">November</option>
							<option value="12">Desember</option>
							
						</select>
					 </div>
					 <div class="col-sm-3">
					 <input type="text" class="form-control" name="txtthn" id="txtthn" maxlength="4" placeholder="Tahun" />
					 </div>
					</div>
				</div>
				<div class="form-group">
					<label for="nama" class="col-sm-4 control-label">No. Telp</label>
					<div class="col-sm-6">
						<input type="text" class="form-control" id="txttelepon" name="txttelepon" placeholder="Masukkan nomor telp.">
					</div>
				</div>
				<div class="form-group">
					<label for="nama" class="col-sm-4 control-label">Mobile<span style="color:#FF0000">*</span></label>
					<div class="col-sm-6">
						<input type="text" class="form-control" id="txtmobile" name="txtmobile" placeholder="Masukkan nomor mobile">
					</div>
				</div>
				<div class="form-group">
					<label for="inputEmail3" class="col-sm-4 control-label">Alamat</label>
					<div class="col-sm-6">
						<textarea class="form-control" rows="2" id="txtalamat" name="txtalamat"></textarea>
					</div>
				</div>
				<div class="form-group">
					<label for="inputEmail3" class="col-sm-4 control-label">Email<span style="color:#FF0000">*</span></label>
					<div class="col-sm-6">
						<div class="input-group">
							<div class="input-group-addon">@</div>
							<input type="email" class="form-control" id="txtemail" name="txtemail" placeholder="Email">
						</div>
					</div>
				</div>
				<div class="form-group">
					<label for="inputEmail3" class="col-sm-4 control-label">Username<span style="color:#FF0000">*</span></label>
					<div class="col-sm-6">
						<div class="input-group">
							<div class="input-group-addon"><i class="fa fa-user"></i></span></div>
							<input type="text" class="form-control" id="txtusername" name="txtusername" placeholder="Username">
						</div>
					</div>
				</div>
				<div class="form-group">
					<label for="inputEmail3" class="col-sm-4 control-label">Password<span style="color:#FF0000">*</span></label>
					<div class="col-sm-6">
						<div class="input-group">
							<div class="input-group-addon"><i class="fa fa-key"></i></div>
							<input type="password" class="form-control" id="txtpassword" name="txtpassword" placeholder="Password">
						</div>
					</div>
				</div>
				<div class="form-group">
					<label for="inputEmail3" class="col-sm-4 control-label">Ketik Ulang Password<span style="color:#FF0000">*</span></label>
					<div class="col-sm-6">
						<div class="input-group">
							<div class="input-group-addon"><i class="fa fa-key"></i></div>
							<input type="password" class="form-control" id="txtpassword2" name="txtpassword2" placeholder="Password">
						</div>
					</div>
				</div>
				
				    <div class="form-group">
						<label for="inputEmail3" class="col-sm-4 control-label"></label>
						<div class="col-sm-4">
							<div class="input-group">
								<?php echo $captcha_img;?><br>
								<small>Masukkan kode pada gambar</small>
								<input name="captcha" class="form-control">	
									 <?php
										$wrong = $this->input->get('cap_error');
										  if($wrong){
									?>
										  <span style="color:red;"><small>Kode captcha salah</small></span>
									<?php
										  }
									?>
							</div>
						</div>
					</div> 
					<div class="form-group">
						<div class="col-sm-6">
							<span style="color:#FF0000">*</span> <em>wajib diisi</em>
						</div>
					</div>
					<div class="form-group">
						<div class="col-sm-offset-4 col-sm-8"><br><br>
							<button type="reset" class="btn btn-default btn-lg">Reset</button>
							<button type="submit" class="btn btn-success btn-lg">Lanjut</button>			
						</div>
					</div>
				</form>
			
            </div>
		</div>
		<div class="col-md-1 column">
		</div>
	</div>
</div>
<br><br><br>
<?php $this->load->view('auth/footer'); ?>