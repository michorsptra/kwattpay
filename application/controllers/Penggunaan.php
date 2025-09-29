<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Penggunaan
 *
 * Mengelola input dan penyimpanan data penggunaan listrik pelanggan.
 */
class Penggunaan extends CI_Controller
{

  /**
   * Konstruktor
   *
   * Memuat model dan library yang diperlukan.
   */
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_pelanggan');
    $this->load->model('Model_penggunaan');
    $this->load->library('session');
  }

  /**
   * Menampilkan halaman form input penggunaan listrik.
   * 
   * Cek login dan validasi apakah profil pelanggan sudah lengkap.
   *
   * @return void
   */
  public function index()
  {
    if (!$this->session->userdata('logged_in')) {
      $this->session->set_flashdata('error', 'Silakan login terlebih dahulu untuk mengakses penggunaan listrik.');
      redirect('login');
    }

    $id = $this->session->userdata('id_pelanggan');
    $pelanggan = $this->Model_pelanggan->get_by_id($id);

    if (empty($pelanggan['nomor_kwh']) || empty($pelanggan['alamat']) || empty($pelanggan['id_tarif'])) {
      $data['incomplete'] = true;
    } else {
      $data['incomplete'] = false;
      $data['pelanggan'] = $pelanggan;

      $tanggal = new DateTime('first day of last month');
      $data['bulan'] = $tanggal->format('m');
      $data['tahun'] = $tanggal->format('Y');
    }

    $data['title'] = 'Input Penggunaan';
    $this->load->view('templates/header', $data);
    $this->load->view('penggunaan/index', $data);
    $this->load->view('templates/footer');
  }

  /**
   * Menyimpan data penggunaan listrik pelanggan ke database.
   *
   * Validasi input termasuk cek meter akhir > meter awal
   * dan apakah sudah mengisi data bulan tersebut sebelumnya.
   *
   * @return void
   */
  public function simpan()
  {
    $id_pelanggan = $this->session->userdata('id_pelanggan');
    $meter_awal_input = $this->input->post('meter_awal');
    $meter_akhir_input = $this->input->post('meter_akhir');

    // Validasi form kosong
    if ($meter_awal_input === '' || $meter_akhir_input === '') {
      $this->session->set_flashdata('error', 'Meter awal dan meter akhir harus diisi.');
      redirect('penggunaan');
      return;
    }

    $meter_awal = (int) $meter_awal_input;
    $meter_akhir = (int) $meter_akhir_input;

    // Validasi logika meter
    if ($meter_akhir <= $meter_awal) {
      $this->session->set_flashdata('error', 'Meter akhir harus lebih besar dari meter awal.');
      redirect('penggunaan');
      return;
    }

    // Cek tanggal bulan lalu
    $tanggal = new DateTime('first day of last month');
    $bulan = $tanggal->format('m');
    $tahun = $tanggal->format('Y');

    // Cek apakah data penggunaan untuk bulan & tahun tsb sudah ada
    $cek = $this->Model_penggunaan->cek_penggunaan($id_pelanggan, $bulan, $tahun);
    if ($cek) {
      $this->session->set_flashdata('error', 'Anda sudah mengisi penggunaan untuk bulan ini.');
      redirect('penggunaan');
      return;
    }

    // Simpan ke database
    $this->Model_penggunaan->insert([
      'id_pelanggan' => $id_pelanggan,
      'bulan'        => $bulan,
      'tahun'        => $tahun,
      'meter_awal'   => $meter_awal,
      'meter_akhir'  => $meter_akhir
    ]);

    $this->session->set_flashdata('success', 'Data penggunaan berhasil disimpan.');
    redirect('tagihan/index/' . $bulan . '/' . $tahun);
  }
}