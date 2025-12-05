<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
	
	public function __construct()
	{
		parent:: __construct();
		$this->load->model('m_frontend');	
		
	}
	
	public function index()
	{
		$this->load->helper(array('captcha','form'));
			$this->load->library('session');
			$vals = array(
			   'img_path' => './capimg/',
			   'img_url' => '/devotion/capimg/',
			   'font_path' => './system/fonts/HelveticaNeueBold.ttf',

			   'img_width' => 100,
			   'img_height' => 35,
			   'expiration' => 60
			);
			$cap = create_captcha($vals);
			$this->session->set_userdata('keycode',md5($cap['word']));
			$data['captcha_img'] = $cap['image'];
		$data['title'] = "Login";
		$this->load->view('v_login', $data);
	}
	
	
	public function process_login() {
		$this->load->helper(array('form','url'));
		$this->load->library('session');
		$captcha = $this->input->post('captcha');
		if(md5($captcha)==$this->session->userdata('keycode')){

		}else{
			redirect('login?cap_error=1','refresh');
		}
		
		$data = array('email' => $this->input->post('Temail', TRUE),
						'password' => $this->input->post('Tpassword', TRUE)
			);

		$hasil = $this->m_frontend->cek_user($data);
		$today = date('Y-m-j');	
		if ($hasil->num_rows() == 1) {
			foreach ($hasil->result() as $sess) {
				$sess_data['logged_in'] = 'Sudah Loggin';
				$sess_data['iduser'] = $sess->iduser;
				$sess_data['email'] = $sess->email;
				$sess_data['tgl_aktif'] = $sess->tgl_aktif;
				$sess_data['tgl_nonaktif'] = $sess->tgl_nonaktif;
				$sess_data['status_active'] = $sess->status_active;
				$this->session->set_userdata($sess_data);
			}
				redirect('./');
		}
		else {
			echo "<script>alert('ERROR: Please Check username and password!');history.go(-1);</script>";
		}
	}
	
	public function logout() {
		$this->session->unset_userdata('iduser');
		session_start();
		session_destroy();
		redirect('./');
	}
	
}
