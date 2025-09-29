<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Pelanggan
 *
 * Mengelola halaman profil pelanggan dan proses penyimpanan data pelanggan.
 */
class Pelanggan extends CI_Controller
{

  /**
   * Konstruktor
   *
   * Meload model dan library yang dibutuhkan untuk pengelolaan data pelanggan.
   */
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_pelanggan');
    $this->load->model('Model_tarif');
    $this->load->library('session');
  }

  /**
   * Menampilkan halaman profil pelanggan.
   *
   * Mengambil data pelanggan berdasarkan session login dan menampilkan halaman profil.
   *
   * @return void
   */
  public function index()
  {
    $id = $this->session->userdata('id_pelanggan');

    $data['pelanggan'] = $this->Model_pelanggan->get_by_id($id);
    $data['tarif'] = $this->Model_tarif->get_all();
    $data['title'] = 'Profil Pelanggan';

    $this->load->view('templates/header', $data);
    $this->load->view('pelanggan/index', $data);
    $this->load->view('templates/footer');
  }

  /**
   * Menyimpan perubahan data pelanggan.
   *
   * Melakukan validasi input dan menyimpan perubahan ke database.
   * Jika validasi gagal, akan diarahkan kembali ke halaman profil dengan pesan error.
   *
   * @return void
   */
  public function update()
  {
    $id = $this->session->userdata('id_pelanggan');

    $nomor_kwh      = $this->input->post('nomor_kwh');
    $nama_pelanggan = $this->input->post('nama_pelanggan');
    $alamat         = $this->input->post('alamat');
    $id_tarif       = $this->input->post('id_tarif');

    // Validasi apakah semua field diisi
    if (empty($nomor_kwh) || empty($nama_pelanggan) || empty($alamat) || empty($id_tarif)) {
      $this->session->set_flashdata('error', 'Semua field harus diisi.');
      redirect('pelanggan');
      return;
    }

    // Validasi nomor KWH harus 8 digit angka
    if (!preg_match('/^\d{8}$/', $nomor_kwh)) {
      $this->session->set_flashdata('error', 'Nomor KWH harus terdiri dari tepat 8 digit angka.');
      redirect('pelanggan');
      return;
    }

    $data = [
      'nomor_kwh'      => $nomor_kwh,
      'nama_pelanggan' => $nama_pelanggan,
      'alamat'         => $alamat,
      'id_tarif'       => $id_tarif
    ];

    $this->Model_pelanggan->update($id, $data);
    $this->session->set_flashdata('success', 'Data berhasil disimpan.');
    redirect('pelanggan');
  }
}