<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?=$title?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="">

	<!--link rel="stylesheet/less" href="less/bootstrap.less" type="text/css" /-->
	<!--link rel="stylesheet/less" href="less/responsive.less" type="text/css" /-->
	<!--script src="js/less-1.3.3.min.js"></script-->
	<!--append ‘#!watch’ to the browser URL, then refresh the page. -->
	
	<link href="<?=site_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?=site_url(); ?>assets/css/bootstrap.css" rel="stylesheet">
	<link href="<?=site_url(); ?>assets/css/style.css" rel="stylesheet">
    <link href="<?=site_url(); ?>assets/css/calendar.css" rel="stylesheet" type="text/css" />
	 <link href="<?=site_url(); ?>assets/validator/style.css" rel="stylesheet" type="text/css" />
	 <link href="<?=site_url(); ?>assets/validator/css/bootstrap-responsive.min.css" rel="stylesheet">

  <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
  <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
  <![endif]-->
 
	<script type="text/javascript" src="<?=site_url(); ?>assets/js/jquery.min.js"></script>
	<script type="text/javascript" src="<?=site_url(); ?>assets/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="<?=site_url(); ?>assets/js/bootstrap.js"></script>
	<script type="text/javascript" src="<?=site_url(); ?>assets/validator/scripts.js"></script>
	<script type="text/javascript" src="<?=site_url(); ?>assets/validator/js/jquery.validate.js"></script>
	<script type="text/javascript" src="<?=site_url(); ?>assets/validator/js/jquery.validate.min.js"></script>
	<script type="text/javascript" src="<?=site_url(); ?>assets/validator/js/jquery-1.7.1.min.js"></script>
</head>
<div class="container">
	 <br><br><br>
<div class="row clearfix">
		<div class="col-md-4 column">
		</div>
		<div class="col-md-6 column">
        <div class="bg-form">
			<form class="form-horizontal" role="form" action="<?=site_url(); ?>admin_sh/process_login" id="form1" name="form1" method="post">
            	<div class="pendaftaran" align="center">LOGIN</div>
				<div align="center"><img src="<?=site_url(); ?>assets/images/sh-logo-web-grayscale.png"><br><br></div>
				<?=$this->session->flashdata('pesan')?>
				<div class="form-group">
					 <label for="inputEmail3" class="col-sm-2 control-label">User</label>
					<div class="col-sm-10">
						<input name="Tusername" type="text" class="form-control" id="Tusername" />
					</div>
				</div>
				<div class="form-group">
					 <label for="inputPassword3" class="col-sm-2 control-label">Password</label>
					<div class="col-sm-10">
						<input name="Tpassword" type="password" class="form-control" id="Tpassword" />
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
						 <button type="submit" name="login" id="login" class="btn btn-primary">Masuk</button><a style="float:right" href="<?=site_url(); ?>register" class="btn btn-info">Daftar</a>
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
</body>
</html>