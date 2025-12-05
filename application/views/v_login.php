<?php $this->load->view('auth/header'); ?>
<div class="container">
	 <div class="border-slider-top"></div>
	 <br><br><br>
<div class="row clearfix">
		<div class="col-md-4 column">
		</div>
		<div class="col-md-6 column">
        <div class="bg-form">
			<form class="form-horizontal" role="form" action="<?=site_url(); ?>login/process_login" id="form1" name="form1" method="post">
            	<div class="pendaftaran" align="center">LOGIN</div>
				<?=$this->session->flashdata('pesan')?>
				<div class="form-group">
					<div class="col-sm-2">
						<label for="inputEmail3" class="control-label">Email</label>
					</div>
					<div class="col-sm-10">
						<input name="Temail" type="text" class="form-control" id="Temail" />
					</div>
				</div>
				<div class="form-group">
					<div class="col-sm-2">
						<label for="inputPassword3" class="control-label">Password</label>
					</div>
					<div class="col-sm-10">
						<input name="Tpassword" type="password" class="form-control validate[required,length[3,30]]" id="Tpassword" />
					</div>
				</div>
				<div class="form-group">
					<label for="captcha" class="col-sm-2 control-label"></label>
					<div class="col-sm-6">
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
		
				
				<div class="form-group">
					<div class="col-sm-offset-2 col-sm-10">
						 <button type="submit" name="login" id="login" class="btn btn-primary">Masuk</button><a style="float:right" href="https://docs.google.com/forms/d/e/1FAIpQLSeOym0ODmzpBiBFZs0RYKXlxwctrXjYU5TBSAu_PXjtls0AwQ/viewform" class="btn btn-info">Daftar</a>
					</div>
				</div>
			</form>	
         </div>
		</div>
		<div class="col-md-4 column">
		</div>
		
	</div>
</div>
<br><br><br>
<?php $this->load->view('auth/footer'); ?>