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
	<link href="<?=site_url(); ?>assets/css/pagination.css" rel="stylesheet">


  <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
  <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
  <![endif]-->
 
	<script type="text/javascript" src="<?=site_url(); ?>assets/js/jquery.min.js"></script>
	<script type="text/javascript" src="<?=site_url(); ?>assets/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="<?=site_url(); ?>assets/js/bootstrap.js"></script>

</head>
<div class="container">
	<div class="row">
		<nav class="navbar navbar-default" role="navigation">
				<div class="navbar-header">
					 <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1"> <span class="sr-only">Toggle navigation</span>							<span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button> 
                     <a class="navbar-brand" href="<?=site_url();?>"><img src="<?=site_url(); ?>assets/images/sh-logo-web-grayscale.png" width="200"></a>
				</div>
				
				<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
					<ul class="nav navbar-nav">
												
                        <li>
							<a>Welcome, <?=$getAdmin[0]['Username']?></a>
						</li>
						<li>
							<a href="<?=site_url();?>admin_sh">HOME</a>
						</li>
                        <li>
							<a href="<?=site_url();?>admin_sh/logout">LOG OUT</a>
						</li>
						
					</ul>
					
				</div>				
			</nav>
	</div>
</div>

<div class="container">
	<div class="row">
		<div class="col-md-7">
		<?=$this->session->flashdata('pesan')?>
		<table class="table">
			<tr>
				<td>Nama</td>
				<td>:</td>
				<td><?=$getById[0]['nama_lengkap']; ?></td>
			</tr>
			<tr>
				<td>Jenis Kelamin</td>
				<td>:</td>
				<td><?php if($getById[0]['jenis_kelamin']=="M"){echo "Laki-laki";}else{ echo "Perempuan";} ?></td>
			</tr>
			<tr>
				<td>Kontak</td>
				<td>:</td>
				<td><?=$getById[0]['no_kontak']; ?></td>
			</tr>
			<tr>
				<td>Email</td>
				<td>:</td>
				<td><?=$getById[0]['email']; ?></td>
			</tr>
			<tr>
				<td>Lama Berlangganan</td>
				<td>:</td>
				<td><?=$getById[0]['lama_berlangganan']; ?> Tahun</td>
			</tr>
			<tr>
				<td>Tanggal Aktif</td>
				<td>:</td>
				<td>
				<?php 
					$tglaktif = $getById[0]['tgl_aktif'];
					$tgl = date('d', strtotime($tglaktif));
						$month = date('n', strtotime($tglaktif));
						$array_bln = array(1=>"Januari","Februari","Maret", "April", "Mei","Juni","Juli","Agustus","September","Oktober", "November","Desember");
					$bln = $array_bln[$month];
					$thn = date('Y', strtotime($tglaktif));
					
					$tglnonaktif = $getById[0]['tgl_nonaktif'];					
					$tgl2 = date('d', strtotime($tglnonaktif));
						$month2 = date('n', strtotime($tglnonaktif));
						$array_bln = array(1=>"Januari","Februari","Maret", "April", "Mei","Juni","Juli","Agustus","September","Oktober", "November","Desember");
					$bln2 = $array_bln[$month2];
					$thn2 = date('Y', strtotime($tglnonaktif));
															
					if($tglaktif=="0000-00-00"){echo "<span style='color:red'>Belum Aktif</span>";
					}else{ echo "$tgl $bln $thn - $tgl2 $bln2 $thn2"; }?></td>
			</tr>
			
		</table>
		</div>
		<div class="col-md-5">
			<?php 
			$getid = $getById[0]['iduser'];
			$url = site_url();
			if($getById[0]['status_active']=="1"){echo "<a href=\"".$url."admin_sh/actived2/$getid\" title='Non-Aktifkan'><span style='font-size:15px;color:red' class='glyphicon glyphicon-remove-sign' aria-hidden='true'></span> Non-Aktifkan</a>";
					}else{
						echo "<a href=\"".$url."admin_sh/actived2/$getid\" title='Aktifkan'><span style='font-size:15px;color:green' class='glyphicon glyphicon-ok-sign' aria-hidden='true'></span> Aktifkan</a>";
					}
			?>
			
			
		</div>
	</div>
</div>
<br><br><br>
</body>
</html>