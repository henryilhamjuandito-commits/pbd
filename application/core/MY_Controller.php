<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth_Controller
 *
 * Controller dasar untuk semua halaman yang WAJIB login (Dashboard,
 * Mahasiswa, Profil). Pengecekan session dilakukan di constructor,
 * sehingga seluruh method di controller turunan otomatis terlindungi
 * (lihat Pertemuan 10, slide "Melindungi Halaman Dashboard").
 */
class Auth_Controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		if ( ! $this->session->userdata('is_logged_in'))
		{
			$this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
			redirect('login');
		}

		// Cegah browser menyimpan cache halaman terlindungi (tombol Back setelah logout).
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
		$this->output->set_header('Pragma: no-cache');
	}
}
