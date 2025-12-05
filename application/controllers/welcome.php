<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
	
	public function __construct()
	{
		parent:: __construct();
		$this->load->model('m_frontend');
		$this->load->library('calendar');
		
	}
	
	public function index()
	{
		date_default_timezone_set('Asia/Jakarta');
		$today = date('Y-m-d');	
		$iduser = $this->session->userdata('iduser');
		$data['getdate'] = $today;
		$data['getDev'] = $this->m_frontend->getDevotion($today);
		$data['getUser'] = $this->m_frontend->getUser($iduser);
		
		
		$year = date('Y', time());
		$month = date('m', time());
		$d = date('d', time());
		$siteurl = site_url();
		
		for ($i=0; $i <$d; $i++)
			{
			  if($i<10){
			   $day[$i] = "".$siteurl."welcome/day/".$year."-".$month."-0".$i."";
			  }else{
				 $day[$i] = "".$siteurl."welcome/day/".$year."-".$month."-".$i.""; 
			  }
			}
		$data['calendar'] = $this->calendar
								 ->generate($year, $month, $day);
		$this->load->view('welcome_message', $data);
	}
	
	public function day($today)
	{
		
		$iduser = $this->session->userdata('iduser');
		$data['getdate'] = $today;
		$data['getDev'] = $this->m_frontend->getDevotion($today);
		$data['getUser'] = $this->m_frontend->getUser($iduser);
		
		$year = date('Y', time());
		$month = date('m', time());
		$d = date('d', time());
		$siteurl = site_url();
		
		for ($i=0; $i <$d; $i++)
			{
			  if($i<10){
			   $day[$i] = "".$siteurl."welcome/day/".$year."-".$month."-0".$i."";
			  }else{
				 $day[$i] = "".$siteurl."welcome/day/".$year."-".$month."-".$i.""; 
			  }
			}
		
		$data['calendar'] = $this->calendar
								 ->generate($year, $month, $day);
		
		$this->load->view('welcome_message', $data);
	}
	
}
