<?php $this->load->view('auth/header'); 
	function limitWord($string, $word_limit) {
		$words = explode(" ", $string);
		return implode(" ", array_splice($words, 0, $word_limit));
	}
?>
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/calendar.css" />

<div class="container">
	<div class="row clearfix">
		<div class="border-slider-top"></div>	
		<div class="col-md-4 column">                       
			<?php echo $calendar ?>
         <hr>
		<?php if ($this->session->userdata('iduser')=="") { ?>
		<a class="login" href="<?=site_url(); ?>login"><img src="<?=site_url(); ?>assets/images/icon-login.png"></a>
		<?php }else{ echo "<div style='width:100%; padding:15px 15px; background:#02285f; color:#fff'>Welcome, <br>".$getUser[0]['nama_lengkap']."</div>"; } ?>
		</div>
		<div class="col-md-6 column">
        	<div class="tabbable" id="tabs-930528">
						<ul class="nav nav-tabs">
							<li class="active">
								<a href="#panel-664170" data-toggle="tab">Indonesia</a>
							</li>
							<li>
								<a href="#panel-228688" data-toggle="tab">English</a>
							</li>
							<?php if ($this->session->userdata('iduser')!="") { ?>
                            <li style="float:right">
								<a href="<?=site_url(); ?>login/logout">Logout</a>
							</li>
							<?php } ?>
						</ul>
                        
						<div class="tab-content">
							<div class="tab-pane active" id="panel-664170">
								<p>
									<span class="label label-default">
										<?php
											date_default_timezone_set('Asia/Jakarta');
											$day = date('N', strtotime($getdate));
											$tgl = date('d', strtotime($getdate));
											$month = date('n', strtotime($getdate));
											$thn = date('Y', strtotime($getdate));
											
											$array_hr= array(1=>"Senin","Selasa","Rabu","Kamis","Jumat","Sabtu","Minggu");
											$hr = $array_hr[$day];
											
											$array_bln = array(1=>"Januari","Februari","Maret", "April", "Mei","Juni","Juli","Agustus","September","Oktober", "November","Desember");
											$bln = $array_bln[$month];
											 
											echo "$hr, $tgl $bln $thn";
										?>
									</span><br>
									<?php if (empty($getDev)) { echo "<br><br><h4 align='center' style='color:#d20d16'>Renungan belum diterbitkan<br><em><small>Pastikan tanggal tidak melebihi tanggal hari ini</small></em><h4>"; }else{?>
									<span class="title"><?=$getDev[0]['devotional_judul']; ?></span>
									<span class="ayat"><?=$getDev[0]['devotional_ayat']; ?></span><br>
									<div align="justify" class="content-devotion">
										<?php
											if ($this->session->userdata('iduser')=="") {echo "".limitWord($getDev[0]['devotional_isi'],72)."...<a href='".site_url()."login'>Baca selengkapnya</a>";}else{ echo nl2br($getDev[0]['devotional_isi']); } 
										?>
										
									</div>
								<?php } ?>
								</p>
							</div>
                            
							<div class="tab-pane" id="panel-228688">
								<p>
									<span class="label label-default">
										<?php
											$days = date('N', strtotime($getdate));
											$date = date('d', strtotime($getdate));
											$month = date('F', strtotime($getdate));
											$year = date('Y', strtotime($getdate));
											
											$array_day= array(1=>"Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday");
											$day = $array_day[$days];
											
											echo "$day, $month $date, $year";
										?>
									</span><br>
									<?php if (empty($getDev)) { echo "<br><br><h4 align='center' style='color:#d20d16'>Devotion has not been published<br><em><small>Make sure the date does not exceed today's date</small></em><h4>"; }else{?>
									<span class="title"><?=$getDev[0]['devotional_title']; ?></span>
									<span class="ayat"><?=$getDev[0]['devotional_verse']; ?></span><br>
									<div align="justify" class="content-devotion">
										<?php
											if ($this->session->userdata('iduser')=="") {echo "".limitWord($getDev[0]['devotional_content'],72)."...<a href='".site_url()."login'>Baca selengkapnya</a>";}else{ echo nl2br($getDev[0]['devotional_content']); } 
										?>
										
									</div>
									<?php } ?>
								</p>
							</div>
                            
						</div>
					</div>
        
		</div>
		<div class="col-md-2 column" align="center">
        
        <div align="center" class="cover"><img width="225" height="298" src="<?=site_url(); ?>assets/images/Cover2016.jpg">
		<br><br>
		<a href="" data-toggle="modal" data-target="#panduan"><img src="<?=site_url();?>assets/images/tombol-panduan.jpg"></a>
		</div>
		
		
		<!---POP UP ORIGINAL NEW-->
			 <div class="modal fade" id="panduan" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<button type="button" class="close" data-dismiss="modal" style="margin-right:15px">&times;</button>
			  <div class="modal-dialog" role="document">
				<div class="modal-content" style="background-color: transparent;">
					<img class="img-responsive" src="<?=site_url(); ?>assets/images/panduan.png">		
				</div>
			</div>
			</div>
			
		</div>
	</div>
</div>
<br><br>
</div>
<?php $this->load->view('auth/footer'); ?>