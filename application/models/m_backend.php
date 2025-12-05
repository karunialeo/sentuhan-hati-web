<?php 
class M_backend extends CI_Model
{
	public function cek_user($data) {
		$query = $this->db->get_where('admin', $data);
		return $query;
		
	}
	
	public function getAdmin($admin)
	{
		$q = $this->db->query("select * from admin where Username='$admin'");		
		$row = $q->result_array();
		
		return $row;
	}
	
	public function getUser($offset, $limit)
	{
		$q = $this->db->query("select * from user order by iduser desc limit $offset, $limit");		
		
		return $q;
	}
	
	
	public function countUser()
	{
		$q = $this->db->query("select * from user order by iduser");		
		
		return $q->num_rows();
	}
	
	public function getById($iduser)
	{
		$q = $this->db->query("select * from user where iduser='$iduser'");
		
		$row = $q->result_array();
		return $row;
	}
	
	public function cariData($nama)
	{
		$q = $this->db->query("select * from user where nama_lengkap like '%$nama%'  ");
		
		return $q;
	}
}