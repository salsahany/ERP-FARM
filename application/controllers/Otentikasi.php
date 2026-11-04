<?php 

class Otentikasi extends CI_Controller{

	function __construct(){
		parent::__construct();		
		$this->load->model('Otentikasi_model');

	}

	function index(){
        $data["title"] = "Login - Wafiq Farm";
		$this->load->view('otentikasi/login',$data);
	}

	function aksi_login(){
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$user = $this->Otentikasi_model->get($username);
		
		if(empty($user)){
			$this->session->set_flashdata('message', 'Username tidak ditemukan');
			redirect('otentikasi');
		}else{
			if(password_verify($password, $user->password)){
				// Logika Owner (Level 0) bisa mengakses semua cabang (id_cabang default NULL atau handling khusus)
				// Jika Level != 0, maka id_cabang diambil dari user
				
				$id_cabang = $user->id_cabang;
				
				// Optional: Force NULL jika owner, jika ingin eksplisit
				if($user->level == 0) {
					// $id_cabang = NULL; // Biarkan sesuai database, atau paksa NULL jika business rule mengharuskan
				}

				$session = array(
					'authenticated'=>true,
					'status'=>'MASUK',
					'id_user'=>$user->id_user,
					'username'=>$user->username,
					'nama'=>$user->nama,
					'level'=>$user->level,
					'foto'=>$user->foto,
					'id_cabang' => $id_cabang
				);
				
				$this->session->set_userdata($session); // Buat session sesuai $session
				redirect('overview'); // Redirect ke halaman welcome
			}else{
				$this->session->set_flashdata('message', 'Password salah'); // Buat session flashdata
				redirect('otentikasi'); // Redirect ke halaman login
			}
		}
	}

	function logout(){
		$this->session->sess_destroy();
		redirect(base_url('login'));
	}
}