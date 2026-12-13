<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Auth
 *
 * Alur autentikasi berbasis session CodeIgniter 3:
 *   register -> login -> dashboard -> logout
 *   forgot password -> reset password -> login
 */
class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('user_model');
	}

	/** Halaman awal: arahkan sesuai status login. */
	public function index()
	{
		redirect($this->session->userdata('is_logged_in') ? 'dashboard' : 'login');
	}

	/* ------------------------------------------------------------------
	 * REGISTER
	 * ---------------------------------------------------------------- */
	public function register()
	{
		$this->_redirect_if_logged_in();

		$this->form_validation->set_rules('name', 'Nama', 'required|trim|min_length[3]|max_length[100]');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[100]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('passconf', 'Konfirmasi Password', 'required|matches[password]');

		if ($this->form_validation->run() === FALSE)
		{
			$this->_view('auth/register', 'Registrasi Akun');
			return;
		}

		$email = $this->input->post('email', TRUE);

		// Cek email duplikat (lapisan kedua setelah UNIQUE di database).
		if ($this->user_model->get_by_email($email))
		{
			$this->session->set_flashdata('error', 'Email sudah terdaftar!');
			redirect('register');
		}

		$this->user_model->create(
			$this->input->post('name', TRUE),
			$email,
			$this->input->post('password')
		);

		$this->session->set_flashdata('success', 'Registrasi berhasil. Silakan login.');
		redirect('login');
	}

	/* ------------------------------------------------------------------
	 * LOGIN - verifikasi password lalu buat session
	 * ---------------------------------------------------------------- */
	public function login()
	{
		$this->_redirect_if_logged_in();

		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() === FALSE)
		{
			$this->_view('auth/login', 'Login');
			return;
		}

		$email = $this->input->post('email', TRUE);
		$user  = $this->user_model->get_by_email($email);

		if ($user && password_verify($this->input->post('password'), $user->password))
		{
			// Ganti session ID setelah login untuk mencegah session fixation.
			$this->session->sess_regenerate(TRUE);

			// Hanya data non-sensitif yang disimpan di session (tanpa password).
			$this->session->set_userdata(array(
				'user_id'      => $user->id,
				'user_name'    => $user->name,
				'user_email'   => $user->email,
				'is_logged_in' => TRUE,
			));

			$this->session->set_flashdata('success', 'Login berhasil. Selamat datang, '.$user->name.'!');
			redirect('dashboard');
		}

		$this->session->set_flashdata('error', 'Email atau password salah!');
		redirect('login');
	}

	/* ------------------------------------------------------------------
	 * LOGOUT - hancurkan seluruh session
	 * ---------------------------------------------------------------- */
	public function logout()
	{
		$this->session->sess_destroy();
		redirect('login');
	}

	/* ------------------------------------------------------------------
	 * FORGOT PASSWORD - buat token reset (berlaku 1 jam)
	 * ---------------------------------------------------------------- */
	public function forgot_password()
	{
		$this->_redirect_if_logged_in();

		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');

		if ($this->form_validation->run() === FALSE)
		{
			$this->_view('auth/forgot_password', 'Lupa Password');
			return;
		}

		$user = $this->user_model->get_by_email($this->input->post('email', TRUE));

		if ( ! $user)
		{
			$this->session->set_flashdata('error', 'Email tidak terdaftar!');
			redirect('forgot-password');
		}

		$token = bin2hex(random_bytes(32));   // 64 karakter acak
		$this->user_model->set_reset_token($user->id, $token, date('Y-m-d H:i:s', time() + 3600));

		// Simulasi praktikum: link ditampilkan lewat flashdata (tanpa kirim email).
		$this->session->set_flashdata('reset_link', site_url('reset-password/'.$token));
		redirect('forgot-password');
	}

	/* ------------------------------------------------------------------
	 * RESET PASSWORD - password baru dengan token
	 * ---------------------------------------------------------------- */
	public function reset_password($token = '')
	{
		$this->_redirect_if_logged_in();

		$user = $this->user_model->get_by_reset_token($token);

		// Token tidak ada ATAU sudah kedaluwarsa -> tolak.
		if ( ! $user OR $user->reset_expires_at < date('Y-m-d H:i:s'))
		{
			$this->session->set_flashdata('error', 'Token tidak valid atau kedaluwarsa!');
			redirect('forgot-password');
		}

		$this->form_validation->set_rules('password', 'Password Baru', 'required|min_length[6]');
		$this->form_validation->set_rules('passconf', 'Konfirmasi Password', 'required|matches[password]');

		if ($this->form_validation->run() === FALSE)
		{
			$this->_view('auth/reset_password', 'Reset Password', array('token' => $token));
			return;
		}

		$this->user_model->update_password($user->id, $this->input->post('password'));

		$this->session->set_flashdata('success', 'Password berhasil diubah, silakan login.');
		redirect('login');
	}

	/* ------------------------------------------------------------------
	 * Helper privat
	 * ---------------------------------------------------------------- */

	/** Pengguna yang sudah login tidak perlu melihat form login/register. */
	private function _redirect_if_logged_in()
	{
		if ($this->session->userdata('is_logged_in'))
		{
			redirect('dashboard');
		}
	}

	private function _view($view, $title, $extra = array())
	{
		$data = array_merge(array('title' => $title), $extra);
		$this->load->view('templates/auth_header', $data);
		$this->load->view($view, $data);
		$this->load->view('templates/auth_footer');
	}
}
