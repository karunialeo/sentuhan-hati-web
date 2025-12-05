<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {
	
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
		$data['title'] = "Register";
		$this->load->view('v_register', $data);
	}
	
	public function add_user()
	{
		$today = date('Y-m-d H:i:s',time());
		$tgl = $this->input->post('txttgl');
		$bln = $this->input->post('txtbln');
		$thn = $this->input->post('txtthn');
		$tgllahir = $thn-$bln-$tgl;
		
		$password = $this->input->post('txtpassword');
		$password2 = $this->input->post('txtpassword2');
		
		$username = $this->input->post('txtusername');
		$email = $this->input->post('txtemail');
		
		$this->db->select_max('iduser', 'getid');
		$query = $this->db->get('user');	
		$row = $query->row();
		$getid = $row->getid+1;
		$getidmd5 = md5($getid);
		
		$this->db->where('email', $email);
		$this->db->from('user');
		$cekemail = $this->db->count_all_results();
		
		$this->db->where('id_user', $username);
		$this->db->from('user');
		$cekuser = $this->db->count_all_results();
		
		$captcha = $this->input->post('captcha');
		if(md5($captcha)==$this->session->userdata('keycode')){
			if($password==""){
				$this->session->set_flashdata("pesan","<div class=\"alert alert-danger\">Password tidak boleh kosong</div>");
				redirect('register');
			
			}elseif($cekemail>0){
				$this->session->set_flashdata("pesan","<div class=\"alert alert-danger\">Email sudah digunakan</div>");
				redirect('register');
			}elseif($cekuser>0){
				$this->session->set_flashdata("pesan","<div class=\"alert alert-danger\">Username sudah digunakan</div>");
				redirect('register');
			}elseif($password==$password2){
				$data = array(
						'iduser' => $getid,
						'nama_lengkap' => $this->input->post('txtnamalengkap'),
						'jenis_kelamin' => $this->input->post('txtjeniskelamin'),
						'tgl_lahir' => $tgllahir,
						'no_kontak' => $this->input->post('txttelepon'),
						'mobile' => $this->input->post('txtmobile'),
						'alamat' => $this->input->post('txtalamat'),
						'email' => $email,
						'id_user' => $username,
						'password' => $password,
						'inserted_date' => $today			
				);
				
				$this->db->insert('user', $data);
				redirect("register/donasi/$getidmd5");
			}else{
				$this->session->set_flashdata("pesan","<div class=\"alert alert-danger\">Password tidak sesuai atau username sudah digunakan</div>");
				redirect('register');
			}
		}else{
			redirect('register?cap_error=1','refresh');
		}
		
		
	}
	
	public function donasi($getid)
	{
		$data['title'] = "Pembayaran";
		$data['getData']= $this->m_frontend->bayar($getid);
		$this->load->view('v_donasi', $data);
	}
	
	public function updatedonasi($getid)
	{
		$today = date('Y-m-d H:i:s',time());
		$donasi = $this->input->post('txtdonasi');
		
		if($donasi=="1"){
			$data=array(
					'donasi' => $donasi,
					'status_active' => 1,
					'nominal_donasi' => $this->input->post('txtamount'),
					'nominal_lain' => $this->input->post('txtamount2')
					);
			$this->db->where('md5(iduser)', $getid);
			$this->db->update('user', $data);
			redirect("register/getdonasi/$getid");
		}else{
			$data=array('donasi' => $donasi, 'status_active'=>1);
			$this->db->where('md5(iduser)', $getid);
			$this->db->update('user', $data);
			
			?><script>alert('Akun Anda berhasil dibuat, silahkan login! ');</script><?php
			echo "<meta http-equiv='refresh' content='0; url=".base_url()."login'>";			
		}
		
	}
	
	public function getdonasi($getid)
	{
		$data['title'] = "Donasi";
		$data['getData']= $this->m_frontend->bayar($getid);
		$this->load->view('v_donasicc', $data);
	}
	
	public function payment_response()
	{
		$MerchantCode = $_REQUEST["MerchantCode"]; 
		$paymentid  = $_REQUEST["PaymentId"]; 
		$RefNo  = $_REQUEST["RefNo"]; 
		$Amount  = $_REQUEST["Amount"]; 
		$ecurrency  = $_REQUEST["Currency"]; 
		$remark  = $_REQUEST["Remark"]; 
		$transid  = $_REQUEST["TransId"]; 
		$authcode  = $_REQUEST["AuthCode"]; 
		$estatus  = $_REQUEST["Status"]; 
		$errdesc  = $_REQUEST["ErrDesc"]; 
		$signature  = $_REQUEST["Signature"]; 
			
			$data = array(
				'MerchantCode' => $MerchantCode,
				'PaymentId' => $paymentid,
				'RefNo' => $RefNo,
				'Amount' => $Amount,
				'Currency' => $ecurrency,
				'Remark' => $remark,
				'TransId' => $transid,
				'AuthCode' => $authcode,
				'Status' => $estatus,
				'ErrDesc' => $errdesc,
				'Signature' => $signature
			);
			
			$this->db->insert('user_paymentresponse', $data);
		
			
			if($estatus=="0"){
				?>
				<script>
					alert('CANCEL ');
				</script>
				<?php
				echo "<meta http-equiv='refresh' content='0; url=".base_url()."login'>";
			}elseif($estatus=="1"){
				?>
				<script>
					alert('Succes, Silahkan login! ');
				</script>
				<?php
				echo "<meta http-equiv='refresh' content='0; url=".base_url()."login'>";
			}elseif($estatus=="11"){
				redirect('payment_receipt');
			}else{
				?>
				<script>
					alert('PENDING ');
				</script>
				<?php
				echo "<meta http-equiv='refresh' content='0; url=".base_url()."login'>";
			}	
	}
	
	function backend_response()
	{
		?>
		<script>
			alert('RECEIVE OK');
		</script>
		<?php
		echo "<meta http-equiv='refresh' content='0; url=".base_url()."'>";
	}
	
	public function transfer($getid)
	{
		$data['title'] = "Transfer";
		$data['getData']= $this->m_frontend->bayar($getid);
		$this->load->view('v_transfer', $data);
	}
	
	public function trans()
	{
		$MerchantCode = $_REQUEST["MerchantCode"]; 
		$RefNo  = $_REQUEST["RefNo"]; 
		$Amount  = $_REQUEST["Amount"]; 
		$ecurrency  = $_REQUEST["Currency"]; 
		$Status  = $_REQUEST["Status"]; 
		$remark  = $_REQUEST["Remark"]; 
		$errdesc  = $_REQUEST["ProdDesc"]; 

		$sender_email  = $_REQUEST["UserEmail"];
		$NamaLengkap  = $_REQUEST["NamaLengkap"];
		$Alamat  = $_REQUEST["Alamat"];		
		$LamaBerlangganan = $_REQUEST["LamaBerlangganan"];
		
		$data = array(
				'MerchantCode' => $MerchantCode,
				'RefNo' => $RefNo,
				'Amount' => $Amount,
				'Currency' => $ecurrency,
				'Remark' => $remark,
				'Status' => $Status,
				'ErrDesc' => $errdesc
			);
			
		$this->db->insert('user_paymentresponse', $data);	

		$config = array(
					'mailtype' => 'html',
					'wordwrap' => TRUE
				);
			
				$this->load->library('email', $config);
				$this->email->from('langganan@sentuhanhati.com', 'Sentuhan Hati');
				$this->email->to($sender_email); 
				$this->email->cc('redaksi@sentuhanhati.com');
				$this->email->bcc('webmaster@heartline.co.id');

				$this->email->subject('Langganan Sentuhan Hati');		
				$this->email->message("
					Terimakasih karena Anda ingin menjadi pembaca setia Renungan Sentuhan Hati<br>
					Terimakasih juga Anda terus mendukung kami dengan berlangganan edisi cetak, maupun web : www.sentuhanhati.com
					<br><br>
					Sentuhan Hati sudah menjadi berkat bagi banyak orang.<br>
					Sentuhan Hati menjadi penuntun pembacaan Firman Tuhan lengkap dengan renungan harian.<br>
					Sentuhan Hati senantiasa setia hadir setiap hari, sepanjang minggu, setiap bulan. 
					<br><br>
					Hanya ada satu tujuan, agar Anda mudah mengerti dan memahami Firman Tuhan dan mempraktikkannya dalam kehidupan sehari-hari. Sentuhan Hati, dikupas lebih jelas.
					<br><br>
					Anda diberkati dan ingin menjadi saluran berkat?
					<br><br>
					Dukungan dalam bentuk donasi dibawah ini :<br>
					________________________________________<br><br>
					Nama : $NamaLengkap<br>
					Alamat : $Alamat<br>
					Lama Langganan : $LamaBerlangganan Tahun<br>
					Total Bayar : Rp. $Amount<br>
					________________________________________<br><br>

					Dapat ditransfer ke : <br>
					<b>BCA Kedoya Permai<br>
					A/N Yayasan Yaski<br>
					No. Acc. 372 301 6262</b><br>
					<br><br>
					Bukti transfer mohon konfirmasikan ke 021 59494223 (Pinkan) atau Fax. 021 59494228, Email Ke langganan@sentuhanhati.com
					<br><br>
					Donasi Anda akan kami gunakan untuk membantu pelayanan hamba-hamba Tuhan di pedalaman.
					Mari, tumbuhkan iman percaya kepada Tuhan Yesus Kristus, bersama melayani, bertumbuh dan berbuah untuk kemuliaan nama-Nya. 

					<br><br><br>
					Terimakasih atas segala bentuk bantuan dan dukungan Anda.,

					<br><br><br>
					Tuhan Yesus memberkati.

				");

				$this->email->send();
				
				redirect('./');
	}
}
