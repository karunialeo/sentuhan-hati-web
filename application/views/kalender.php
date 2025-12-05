<?php
	//error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));

	date_default_timezone_set('Asia/Jakarta');
	
	$todayformat = date('l, d F Y', time());
	$todaydate = date("Y-m-d",time());
	$todaymonth = date("m",time());

	$getj = date('Y', time());
	$getm = date('m', time());
	$getd = date('d', time());

	$todayj = date('Y', time());
	$todaym = date('m', time());
	$todayd = date('d', time());
	
	if ($getj=="") { $getj = $todayj; }
	if ($getm=="") { $getm = $todaym; }
	if ($getd=="") { $getd = $todayd; }

	$getdate = $getj."-".$getm."-".$getd;

	$getDATE = (mktime(0,0,0,$getm,$getd,$getj));
	$todayDATE = (mktime(0,0,0,$todaym,$todayd,$todayj));

	//function indonesian_date ($timestamp = '', $date_format = 'l, j F Y | H:i', $suffix = 'WIB') {
	function indonesian_date ($timestamp = '', $date_format = 'l, j F Y') {
		if (trim ($timestamp) == '') {
				$timestamp = time ();
		}
		elseif (!ctype_digit ($timestamp)) {
			$timestamp = strtotime ($timestamp);
		}
		# remove S (st,nd,rd,th) there are no such things in indonesia :p
		$date_format = preg_replace ("/S/", "", $date_format);
		$pattern = array (
			'/Mon[^day]/','/Tue[^sday]/','/Wed[^nesday]/','/Thu[^rsday]/',
			'/Fri[^day]/','/Sat[^urday]/','/Sun[^day]/','/Monday/','/Tuesday/',
			'/Wednesday/','/Thursday/','/Friday/','/Saturday/','/Sunday/',
			'/Jan[^uary]/','/Feb[^ruary]/','/Mar[^ch]/','/Apr[^il]/','/May/',
			'/Jun[^e]/','/Jul[^y]/','/Aug[^ust]/','/Sep[^tember]/','/Oct[^ober]/',
			'/Nov[^ember]/','/Dec[^ember]/','/January/','/February/','/March/',
			'/April/','/June/','/July/','/August/','/September/','/October/',
			'/November/','/December/',

		);
		$replace = array ( 'Sen','Sel','Rab','Kam','Jum','Sab','Min',
			'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu',
			'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des',
			'Januari','Februari','Maret','April','Juni','Juli','Agustus','Sepember',
			'Oktober','November','Desember',

		);

		$date = date ($date_format, $timestamp);
		$date = preg_replace ($pattern, $replace, $date);
		$date = "{$date} {$suffix}";
		return $date;
	}
	
	$todayformaten = date('l, j F Y', strtotime($getdate));

?>

 <?php
					if ($getj!="") {
						$j = $getj;

					}
					else {

						$j = date("Y",time());

					}

					if ($getm!="") {

						$m = $getm;

					}

					else {

						$m = date("n",time());

					}

					

					if ($getd!="") {

						$d = $getd;

					}

					else {

						$d = date("j",time());

					}

					

					$intDATE=(mktime(0,0,0,$m,$d,$j));

					$upM=mktime(0,0,0,($m+1),1,$j);

					$doM=mktime(0,0,0,($m-1),1,$j);

					

					function get_mARRAY() {

							global $intDATE;

							global $d;

							global $m;

							global $j;

							if (date("w",mktime(0,0,0,$m,1,$j))==1) { //if 1st of requested month is a monday - start with first

								$startDAY=mktime(0,0,0,$m,0,$j);

							}

							else {                                	  //if not then we look for the last monday of the previous month

								$startDAY=mktime(0,0,0,$m,0-date("w",mktime(0,0,0,$m,1-1,$j)),$j);

							}
							for ($i=1;$i<=42;$i++) {

							$marray[$i]=mktime(0,0,0,date("n",$startDAY),date("j",$startDAY)+$i,date("Y",$startDAY));

							}

					return $marray;

					}

					$mARRAY=get_mARRAY();

?>
<table class="cal-container">
						  <tr>
							<td colspan="7" align="center" valign="middle"><table width="100%" border="0" cellspacing="0" cellpadding="0" class="mont">
								<tr>
								  <td width="3%" height="25" align="center" valign="middle" bgcolor="">&nbsp;</td>
								  <td width="17%" height="25" align="center" valign="middle" bgcolor="" class="arial-blue-14"></td>
								  <td width="60%" height="25" align="center" valign="middle" bgcolor="" class="arial-blue-14"><span style="text-transform:uppercase">
									<?php

										echo date("F",$intDATE) . "&nbsp;&nbsp;" . date("Y",$intDATE);
									?>
								  </span></td>
								  <td width="17%" height="25" align="center" valign="middle" bgcolor="" class="arial-blue-14"></td>
								  <td width="3%" height="25" align="center" valign="middle" bgcolor="">&nbsp;</td>
								</tr>
							</table></td>
						  </tr>
						  <tr>
							<td width="9%" height="20" align="center" valign="middle" class="week">M</td>
							<td width="9%" height="20" align="center" valign="middle" class="week">T</td>
							<td width="9%" height="20" align="center" valign="middle" class="week">W</td>
							<td width="9%" height="20" align="center" valign="middle" class="week">T</td>
							<td width="9%" height="20" align="center" valign="middle" class="week">F</td>
							<td width="9%" height="20" align="center" valign="middle" class="week">S</td>
							<td width="9%" height="20" align="center" valign="middle" class="week">S</td>
						  </tr>
						  <tbody>
							<?php
												$countDAYS=1;
												for ($w=1;$w<=5;$w++) {
												echo '<tr>';
														for ($d=1;$d<=7;$d++) {
																if ($mARRAY[$countDAYS]==$todayDATE) {
																	echo '<td height="" align="center" valign="middle" class="today">';
																}
																else {
																	echo '<td align="center" valign="middle" class="day">';
																}
																echo '<div align="center" style="width:20px">';

																echo '<table width="100%" border="0">';

																  echo '<tr>';

																  $checkdate = date("Y",$mARRAY[$countDAYS])."-".date("m",$mARRAY[$countDAYS])."-".date("d",$mARRAY[$countDAYS]);

																	if ($checkdate==$todaydate || $checkdate==$getdate) {

																		echo '<td align="center" valign="top"  class="actived">';
																	}
																	else {
																		echo '<td align="center" valign="top">';
																	}
																if (((date("j",$mARRAY[$countDAYS])>7) & ($w==1)) | ((date("j",$mARRAY[$countDAYS])<=14) & ($w>=5))) {

																	//echo '<a href="devotion.php?j=' . date("Y",$mARRAY[$countDAYS]) . '&m=' . date("n",$mARRAY[$countDAYS]) . '&d=' . date("j",$mARRAY[$countDAYS]) . '" class="normal-darkergray12">';

																	echo '<span class="normal">';

																	echo date("j",$mARRAY[$countDAYS]);

																	echo '</span>';

																	//echo '</a>';
																}
																else {
																	if (date("j",$mARRAY[$countDAYS])==date("j")) {
																		echo '<a href="'.site_url().'welcome/day/'.date('Y', time()).'-'.date('m', time()).'-'.date("d",$mARRAY[$countDAYS]).'" class="aktif">';
																	}
																	elseif (date("j",$mARRAY[$countDAYS])>date("j")) {
																		echo '<span class="nextday">';
																	}
																	else {

																		echo '<a href="'.site_url().'welcome/day/'.date('Y', time()).'-'.date('m', time()).'-'.date("d",$mARRAY[$countDAYS]).'" class="actived">';

																	}

																										

																	echo date("j",$mARRAY[$countDAYS]);					

																	

																	if ($mARRAY[$countDAYS]==$todayDATE || $mARRAY[$countDAYS]==$getDATE) {

																		echo '</a>';

																	}

																	elseif ($mARRAY[$countDAYS]>$todayDATE) {

																		echo '</span>';

																	}

																	else {

																		echo '</a>';

																	}

																	//echo '</a>';

																}

											

																	echo '</td>';

																  echo '</tr>';

																echo '</table>';

																echo '</div>';				

										

																echo '</td>';

																

														$countDAYS=++$countDAYS;

														}

												echo '</tr>';        

												}

										?>
						  </tbody>
						</table>
