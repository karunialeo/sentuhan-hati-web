<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_sh extends CI_Controller {
	
	public function __construct()
	{
		parent:: __construct();
		$this->load->model('m_backend');	
		$this->load->helper(array('captcha','form'));
		$this->load->library('session');
		
	}
	
	public function index()
	{			
			$vals = array(
			   'img_path' => './capimg/',
			   'img_url' => '/devotion/capimg/',
			   'font_path' => './system/fonts/HelveticaNeueBold.ttf',
			   'img_width' => 150,
			   'img_height' => 35,
			   'expiration' => 60
			);
			$cap = create_captcha($vals);
			$this->session->set_userdata('keycode',md5($cap['word']));
			$data['captcha_img'] = $cap['image'];
		
		
			if ($this->session->userdata('Username')!=""){
				redirect('admin_sh/data');
			
			}else{
				$data['title'] = "Login";
				$this->load->view('backend/v_login', $data);
			}
		
	}
	
	public function data()
	{		
		if ($this->session->userdata('Username')!=""){
			if($this->uri->segment(3)==""){
					$offset=0;
				}else{
				$offset=$this->uri->segment(3);
				}
				$limit = 20; 
				$data['title'] = "Admin SH";		
				$admin = $this->session->userdata('Username');
				$data['getAdmin'] = $this->m_backend->getAdmin($admin);
				$data['getUser'] = $this->m_backend->getUser($offset, $limit);
				$data['count'] = $this->m_backend->countUser(); 		
				$config = array();
				$config['base_url'] = base_url(). "admin_sh/data";
				$config['per_page'] = $limit;
				$config['uri_segment'] = 3;
				$config['num_links'] = 3;  
				$config['first_tag_open'] = '<li>';
				$config['first_link'] = 'First';
				$config['first_tag_close'] = '</li>';
				$config['prev_link'] = 'Prev';
				$config['prev_tag_open'] = '<li>';
				$config['prev_tag_close'] = '</li>';
				$config['cur_tag_open'] = '<li class="active"><a href>';
				$config['cur_tag_close'] = '</a></li>';
				$config['next_link'] = 'Next';
				$config['next_tag_open'] = '<li>';
				$config['next_tag_close'] = '</li>';
				$config['num_tag_open'] = '<li>';
				$config['num_tag_close'] = '</li>';
				$config['last_tag_open'] = '<li>';
				$config['last_link'] = 'Last';
				$config['last_tag_close'] = '</li>';
				$config['total_rows'] = $data['count'];
				$this->pagination->initialize($config);
				$data['error'] = "";    
				$this->load->model('m_backend');  
				$this->load->view('backend/v_home', $data);
			}else{
				redirect('admin_sh');
			}
	}
	
	public function detail($iduser)
	{		
		if ($this->session->userdata('Username')!=""){
			$data['title'] = "Detail";
			$admin = $this->session->userdata('Username');
			$data['getAdmin'] = $this->m_backend->getAdmin($admin);
			$data['getById'] = $this->m_backend->getById($iduser);
			$this->load->view('backend/v_detail', $data);
		}else{
				redirect('admin_sh');
			}
	}
	
	public function process_login() {
		$this->load->helper(array('form','url'));
		$this->load->library('session');
		$captcha = $this->input->post('captcha');
		if(md5($captcha)==$this->session->userdata('keycode')){

		}else{
			redirect('admin_sh?cap_error=1','refresh');
		}
		
		$data = array('Username' => $this->input->post('Tusername', TRUE),
						'Password' => md5($this->input->post('Tpassword', TRUE))
			);

		$hasil = $this->m_backend->cek_user($data);
		$today = date('Y-m-j');	
		if ($hasil->num_rows() == 1) {
			foreach ($hasil->result() as $sess) {
				$sess_data['logged_in'] = 'Sudah Loggin';
				$sess_data['IDadmin'] = $sess->IDadmin;
				$sess_data['Username'] = $sess->Username;
				$sess_data['Level'] = $sess->Level;
				$this->session->set_userdata($sess_data);
			}
			if ($this->session->userdata('Level')=='1') {				
				redirect('admin_sh');
			}else{			
				$this->session->set_flashdata("pesan","<div class=\"alert alert-danger\" align=\"center\">ERROR</div>");
				redirect('admin_sh');
			}	
		}
		else {
			echo "<script>alert('ERROR: Please Check username and password!');history.go(-1);</script>";
		}
	}
	
	public function actived($iduser)
	{
		$this->db->where('iduser', $iduser);
		$query = $this->db->get('user');
		$row = $query->row();
		if($row->status_active=="1"){
			$data = array('status_active'=>0);
			$this->db->where('iduser', $iduser);
			$this->db->update('user', $data);
			$this->session->set_flashdata("pesan","<div class=\"alert alert-danger\" align=\"center\">Dinonaktifkan</div>");
		}else{
			$data = array('status_active'=>1);
			$this->db->where('iduser', $iduser);
			$this->db->update('user', $data);
			$this->session->set_flashdata("pesan","<div class=\"alert alert-success\" align=\"center\">Diaktifkan</div>");
		}
		echo "<script>history.go(-1);</script>";
	}
	
	public function actived2($iduser)
	{
		$this->db->where('iduser', $iduser);
		$query = $this->db->get('user');
		$row = $query->row();
		
		if($row->status_active=="1"){
			$data = array('status_active'=>0);
			$this->db->where('iduser', $iduser);
			$this->db->update('user', $data);
			$this->session->set_flashdata("pesan","<div class=\"alert alert-danger\" align=\"center\">Dinonaktifkan</div>");
		}else{
			$todayDate = date("Y-m-d");
			$now = strtotime(date("Y-m-d"));
			if($row->lama_berlangganan=="1"){
				$nextdate = date('Y-m-j', strtotime('+1 year', $now));
			}elseif($row->lama_berlangganan=="2"){
				$nextdate = date('Y-m-j', strtotime('+2 year', $now));
			}elseif($row->lama_berlangganan=="3"){
				$nextdate = date('Y-m-j', strtotime('+3 year', $now));
			}
			$data = array(
				'status_active'=>1,
				'tgl_aktif' => $todayDate,
				'tgl_nonaktif' =>$nextdate
			);
			$this->db->where('iduser', $iduser);
			$this->db->update('user', $data);
			$this->session->set_flashdata("pesan","<div class=\"alert alert-success\" align=\"center\">Diaktifkan</div>");
		}
		
		redirect("admin_sh/detail/$iduser");
	}
	
	function cariData()
	{
		$nama = $this->input->get('nama');
		$data['search'] = $this->input->get('nama');
		$admin = $this->session->userdata('Username');
		$data['title'] = "Cari data";
		$data['getAdmin'] = $this->m_backend->getAdmin($admin);
		$data['getSearch']=$this->m_backend->cariData($nama);
		
		$this->load->view('backend/v_cari',$data);
	}
	
	public function logout() {
		$this->session->unset_userdata('Username');
		session_start();
		session_destroy();
		redirect('admin_sh');
	}
	
}
