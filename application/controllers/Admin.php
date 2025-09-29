<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Admin
 * Mengelola fitur login admin, registrasi admin, dan manajemen data pelanggan, tarif, serta tagihan listrik.
 */
class Admin extends CI_Controller
{
  /**
   * Konstruktor: Memuat library dan model yang dibutuhkan.
   */
  public function __construct()
  {
    parent::__construct();
    $this->load->library('session');
    $this->load->model('Model_auth');
  }

  /**
   * Menangani proses login untuk admin.
   * Hanya admin (id_level == 1) yang diizinkan login di sini.
   * @return void
   */
  public function login_admin()
  {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $username = $this->input->post('username');
      $password = $this->input->post('password');

      $user = $this->Model_auth->login_user($username, $password);

      if ($user && $user['id_level'] == 1) {
        $this->session->set_userdata([
          'id_user'    => $user['id_user'],
          'username'   => $user['username'],
          'nama_admin' => $user['nama_admin'],
          'id_level'   => $user['id_level'],
          'logged_in'  => true
        ]);
        redirect('home');
      } else {
        $this->session->set_flashdata('error', 'Login gagal atau bukan admin.');
        redirect('admin/login_admin');
      }
    } else {
      $data['title'] = 'Login Admin';
      $this->load->view('templates/header', $data);
      $this->load->view('admin/login_admin');
      $this->load->view('templates/footer');
    }
  }

  /**
   * Menangani proses registrasi admin baru.
   * @return void
   */
  public function register_admin()
  {
    $this->load->model('Model_auth');

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $username = $this->input->post('username');
      $password = $this->input->post('password');
      $nama     = $this->input->post('nama_admin');
      $id_level = $this->input->post('id_level');

      if (empty($username) || empty($password) || empty($nama) || empty($id_level)) {
        $this->session->set_flashdata('error', 'Semua field wajib diisi.');
        redirect('admin/register_admin');
      }

      $hashed = password_hash($password, PASSWORD_BCRYPT);

      $data = [
        'username'   => $username,
        'password'   => $hashed,
        'nama_admin' => $nama,
        'id_level'   => $id_level
      ];

      $this->Model_auth->register_user($data);
      $this->session->set_flashdata('success', 'Registrasi berhasil.');
      redirect('admin/login');
    } else {
      $this->load->model('Model_level');
      $data['title'] = 'Register Admin';
      $data['level'] = $this->Model_level->get_all();
      $this->load->view('templates/header', $data);
      $this->load->view('admin/register_admin', $data);
      $this->load->view('templates/footer');
    }
  }

  /**
   * Logout admin dan hapus sesi login.
   * @return void
   */
  public function logout()
  {
    $this->session->sess_destroy();
    redirect('admin/login_admin');
  }

  /**
   * Menampilkan data pelanggan (khusus admin).
   * @return void
   */
  public function pelanggan()
  {
    if (!$this->session->userdata('logged_in') || $this->session->userdata('id_level') != 1) {
      redirect('admin/loginm');
    }

    $this->load->model('Model_pelanggan');
    $data['title'] = 'Data Pelanggan';
    $data['pelanggan'] = $this->Model_pelanggan->get_all_with_tarif();
    $this->load->view('templates/header', $data);
    $this->load->view('admin/pelanggan', $data);
    $this->load->view('templates/footer');
  }

  /**
   * Form tambah pelanggan dan proses penyimpanan.
   * @return void
   */
  public function tambah_pelanggan()
  {
    $this->load->model(['Model_pelanggan', 'Model_tarif']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = [
        'username'        => $this->input->post('username'),
        'nomor_kwh'       => $this->input->post('nomor_kwh'),
        'nama_pelanggan'  => $this->input->post('nama_pelanggan'),
        'alamat'          => $this->input->post('alamat'),
        'id_tarif'        => $this->input->post('id_tarif')
      ];
      $this->Model_pelanggan->insert($data);
      redirect('admin/pelanggan');
    }

    $data['title'] = 'Tambah Pelanggan';
    $data['tarif'] = $this->Model_tarif->get_all();
    $this->load->view('templates/header', $data);
    $this->load->view('admin/form_pelanggan', $data);
    $this->load->view('templates/footer');
  }

  /**
   * Form edit pelanggan dan proses update.
   * @param int $id
   * @return void
   */
  public function edit_pelanggan($id)
  {
    $this->load->model(['Model_pelanggan', 'Model_tarif']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = [
        'nomor_kwh'       => $this->input->post('nomor_kwh'),
        'nama_pelanggan'  => $this->input->post('nama_pelanggan'),
        'alamat'          => $this->input->post('alamat'),
        'id_tarif'        => $this->input->post('id_tarif')
      ];
      $this->Model_pelanggan->update($id, $data);
      redirect('admin/pelanggan');
    }

    $data['title'] = 'Edit Pelanggan';
    $data['pelanggan'] = $this->Model_pelanggan->get_by_id($id);
    $data['tarif'] = $this->Model_tarif->get_all();
    $this->load->view('templates/header', $data);
    $this->load->view('admin/form_pelanggan', $data);
    $this->load->view('templates/footer');
  }

  /**
   * Menghapus data pelanggan.
   * @param int $id
   * @return void
   */
  public function hapus_pelanggan($id)
  {
    $this->load->model('Model_pelanggan');
    $this->Model_pelanggan->delete($id);
    redirect('admin/pelanggan');
  }

  /**
   * Menampilkan data tarif (khusus admin).
   * @return void
   */
  public function tarif()
  {
    if (!$this->session->userdata('logged_in') || $this->session->userdata('id_level') != 1) {
      redirect('admin/loginm');
    }

    $this->load->model('Model_tarif');
    $data['title'] = 'Data Tarif';
    $data['tarif'] = $this->Model_tarif->get_all();
    $this->load->view('templates/header', $data);
    $this->load->view('admin/tarif', $data);
    $this->load->view('templates/footer');
  }

  /**
   * Form tambah tarif dan simpan ke database.
   * @return void
   */
  public function tambah_tarif()
  {
    $this->load->model('Model_tarif');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = [
        'daya' => $this->input->post('daya'),
        'tarifperkwh' => $this->input->post('tarifperkwh')
      ];
      $this->Model_tarif->insert($data);
      redirect('admin/tarif');
    }

    $data['title'] = 'Tambah Tarif';
    $this->load->view('templates/header', $data);
    $this->load->view('admin/form_tarif');
    $this->load->view('templates/footer');
  }

  /**
   * Form edit tarif dan update ke database.
   * @param int $id
   * @return void
   */
  public function edit_tarif($id)
  {
    $this->load->model('Model_tarif');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $data = [
        'daya' => $this->input->post('daya'),
        'tarifperkwh' => $this->input->post('tarifperkwh')
      ];
      $this->Model_tarif->update($id, $data);
      redirect('admin/tarif');
    }

    $data['title'] = 'Edit Tarif';
    $data['tarif'] = $this->Model_tarif->get_by_id($id);
    $this->load->view('templates/header', $data);
    $this->load->view('admin/form_tarif', $data);
    $this->load->view('templates/footer');
  }

  /**
   * Menghapus data tarif dari database.
   * @param int $id
   * @return void
   */
  public function hapus_tarif($id)
  {
    $this->load->model('Model_tarif');
    $this->Model_tarif->delete($id);
    redirect('admin/tarif');
  }

  /**
   * Menampilkan daftar tagihan pelanggan (hanya admin).
   * @return void
   */
  public function tagihan()
  {
    if (!$this->session->userdata('logged_in') || $this->session->userdata('id_level') != 1) {
      redirect('admin/loginm');
    }

    $this->load->model('Model_tagihan');
    $data['title'] = 'Data Tagihan Pelanggan';
    $data['tagihan'] = $this->Model_tagihan->get_all_with_detail();
    $this->load->view('templates/header', $data);
    $this->load->view('admin/tagihan', $data);
    $this->load->view('templates/footer');
  }
}