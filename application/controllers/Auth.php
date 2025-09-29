<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Auth
 * Mengelola proses autentikasi untuk pelanggan: login, registrasi, dan logout.
 */
class Auth extends CI_Controller
{
  /**
   * Konstruktor
   * Memuat model dan library yang dibutuhkan.
   */
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_auth');
    $this->load->library('session');
  }

  /**
   * Menangani proses login pelanggan.
   * Jika login berhasil, session pelanggan akan diset dan diarahkan ke home.
   * Jika gagal, akan diarahkan kembali ke halaman login dengan pesan error.
   * @return void
   */
  public function login()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $username = $this->input->post('username');
      $password = $this->input->post('password');

      $user = $this->Model_auth->login_pelanggan($username, $password);

      if ($user) {
        $this->session->set_userdata([
          'id_pelanggan' => $user['id_pelanggan'],
          'username'     => $user['username'],
          'nama_admin'   => $user['nama_pelanggan'],
          'logged_in'    => true
        ]);
        redirect('home');
      } else {
        $this->session->set_flashdata('error', 'Username atau password salah.');
        redirect('login');
      }
    } else {
      $data['title'] = 'Login';
      $this->load->view('templates/header', $data);
      $this->load->view('auth/login');
      $this->load->view('templates/footer');
    }
  }

  /**
   * Menangani proses registrasi pelanggan baru.
   * Melakukan validasi input dan menyimpan data pelanggan ke database.
   * @return void
   */
  public function register()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $nama_pelanggan = $this->input->post('nama_pelanggan');
      $username       = $this->input->post('username');
      $password       = $this->input->post('password');

      // Validasi input
      if (empty($nama_pelanggan) || empty($username) || empty($password)) {
        $this->session->set_flashdata('error', 'Semua field harus diisi.');
        redirect('register');
      }

      $hashed_password = password_hash($password, PASSWORD_BCRYPT);

      $data = [
        'username'       => $username,
        'password'       => $hashed_password,
        'nama_pelanggan' => $nama_pelanggan,
        'alamat'         => '',
        'nomor_kwh'      => '',
        'id_tarif'       => null
      ];

      $insert = $this->Model_auth->register_pelanggan($data);

      if ($insert) {
        $this->session->set_flashdata('success', 'Registrasi berhasil. Silakan login.');
        redirect('login');
      } else {
        $this->session->set_flashdata('error', 'Registrasi gagal.');
        redirect('register');
      }
    } else {
      $data['title'] = 'Register';
      $this->load->view('templates/header', $data);
      $this->load->view('auth/register');
      $this->load->view('templates/footer');
    }
  }

  /**
   * Logout dari sistem dan hapus semua data session.
   * @return void
   */
  public function logout()
  {
    $this->session->sess_destroy();
    redirect('home');
  }
}