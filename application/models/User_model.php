<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * User_model - akses tabel `users` untuk fitur autentikasi.
 */
class User_model extends CI_Model {

	protected $table = 'users';

	public function get_by_email($email)
	{
		return $this->db->get_where($this->table, array('email' => $email))->row();
	}

	public function get_by_reset_token($token)
	{
		return $this->db->get_where($this->table, array('reset_token' => $token))->row();
	}

	public function create($name, $email, $password)
	{
		return $this->db->insert($this->table, array(
			'name'     => $name,
			'email'    => $email,
			'password' => password_hash($password, PASSWORD_DEFAULT),
		));
	}

	public function set_reset_token($user_id, $token, $expires_at)
	{
		$this->db->where('id', $user_id)->update($this->table, array(
			'reset_token'      => $token,
			'reset_expires_at' => $expires_at,
		));
	}

	/** Simpan password baru (hash) dan hapus token agar tidak bisa dipakai ulang. */
	public function update_password($user_id, $password)
	{
		$this->db->where('id', $user_id)->update($this->table, array(
			'password'         => password_hash($password, PASSWORD_DEFAULT),
			'reset_token'      => NULL,
			'reset_expires_at' => NULL,
		));
	}
}
