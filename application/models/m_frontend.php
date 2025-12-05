<?php 
class M_frontend extends CI_Model
{
	public function cek_user($data) {
		$query = $this->db->get_where('user', $data);
		return $query;
		
	}
	
	public function getUser($iduser)
	{
		$q = $this->db->query("select * from user where iduser='$iduser'");		
		$row = $q->result_array();
		
		return $row;
	}
	
	public function getDevotion($today)
	{
		date_default_timezone_set('Asia/Jakarta');
		$todaylast = date('Y-m-d');	
		$q = $this->db->query("select * from devotional where devotional_date='$today' 
			and devotional_date<='$todaylast'");		
		
		$row = $q->result_array();
		
		return $row;
	}
	
	public function bayar($getid)
	{
		$q = $this->db->query("select * from user where md5(iduser)='$getid'");
		$row = $q->result_array();
		
		return $row;
	}
	 
}