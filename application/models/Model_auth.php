<?php

/**
 * Model_auth
 *
 * Model untuk menangani proses autentikasi user dan pelanggan.
 */
class Model_auth extends CI_Model
{
  /**
   * Proses login pelanggan.
   *
   * @param string $username Username pelanggan.
   * @param string $password Password pelanggan (plaintext).
   * @return array|false Data pelanggan jika berhasil login, false jika gagal.
   */
  public function login_pelanggan($username, $password)
  {
    $user = $this->db->get_where('pelanggan', ['username' => $username])->row_array();

    if ($user && password_verify($password, $user['password'])) {
      return $user;
    }

    return false;
  }

  /**
   * Proses registrasi pelanggan baru.
   *
   * @param array $data Data pelanggan yang akan disimpan.
   * @return bool True jika berhasil, false jika gagal.
   */
  public function register_pelanggan($data)
  {
    return $this->db->insert('pelanggan', $data);
  }

  /**
   * Proses login user/admin.
   *
   * @param string $username Username user.
   * @param string $password Password user (plaintext).
   * @return array|false Data user jika berhasil login, false jika gagal.
   */
  public function login_user($username, $password)
  {
    $user = $this->db->get_where('user', ['username' => $username])->row_array();

    if ($user && password_verify($password, $user['password'])) {
      return $user;
    }

    return false;
  }

  /**
   * Proses registrasi user/admin baru.
   *
   * @param array $data Data user yang akan disimpan.
   * @return bool True jika berhasil, false jika gagal.
   */
  public function register_user($data)
  {
    return $this->db->insert('user', $data);
  }
}