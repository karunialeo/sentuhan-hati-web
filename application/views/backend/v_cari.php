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
		<form class="navbar-form navbar-left" role="search" action="<?=site_url(); ?>admin_sh/caridata">
			<div class="form-group">
				<input type="text" class="form-control" name="nama" id="nama" value="<?=$search?>" />
			</div> 
			<button type="submit" class="btn btn-primary">
				Cari
			</button>
		</form>
		<table class="table table-bordered table-hover">
			<tr class="success">
				<th>No.</th>
				<th>Nama</th>
				<th>Kelamin</th>
				<th>Kontak</th>
				<th>Tanggal Daftar</th>
				<th>Tanggal Aktif</th>
				<th>Status</th>
			</tr>
			<?php $no=1; foreach($getSearch->result_array() as $row ) {?>
			<tr>
				<td><?=$no++ ?></td>
				<td><a href="<?=site_url();?>admin_sh/detail/<?=$row['iduser']; ?>"><?php $namalengkap = strtolower($row['nama_lengkap']); echo "<span style='text-transform: capitalize'>$namalengkap</span>"; ?></a></td>
				<td><?=$row['jenis_kelamin'] ?></td>
				<td><?=$row['no_kontak'] ?></td>
				<td>
				<?php 					
					$insertdate = $row['inserted_date'];
					$tgl = date('d', strtotime($insertdate));
					$bln = date('m', strtotime($insertdate));
					$thn = date('Y', strtotime($insertdate));

				$date = date_create($insertdate);
				
				echo "$tgl-$bln-$thn - ".date_format($date, 'H:i:s')."";
				?>
				</td>
				<td>
				<?php
					$tglaktif = $row['tgl_aktif'];
					$tgl = date('d', strtotime($tglaktif));
					$bln = date('m', strtotime($tglaktif));
					$thn = date('Y', strtotime($tglaktif));
					
					$tglnonaktif = $row['tgl_nonaktif'];					
					$tgl2 = date('d', strtotime($tglnonaktif));
					$bln2 = date('m', strtotime($tglnonaktif));
					$thn2 = date('Y', strtotime($tglnonaktif));
				echo "$tgl-$bln-$thn - $tgl2-$bln2-$thn2";
				
				?></td>
				<td align="center"><?php if($row['status_active']=="1"){echo "<span style='font-size:15px;color:green' class='glyphicon glyphicon-ok-sign' aria-hidden='true'></span> |"; }else{echo "<span style='font-size:15px;color:red' class='glyphicon glyphicon-remove-sign' aria-hidden='true'></span> |";} ?>
				<?php 
					$getid = $row['iduser'];
					$url = site_url();
					if($row['status_active']=="1"){echo "<a href=\"$url/admin_sh/actived/$getid\" title='Non-Aktifkan'>Nonaktifkan</a>";
							}else{
								echo "<a href=\"$url/admin_sh/actived/$getid\" title='Aktifkan'>Aktifkan</a>";
							}
			?>
				</td>
			</tr>
			<?php } ?>
		</table>
		
	</div>
</div>
<br><br><br>
</body>
</html>