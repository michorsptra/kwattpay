<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Tagihan
 *
 * Mengelola tampilan rincian tagihan pelanggan berdasarkan penggunaan listrik.
 */
class Tagihan extends CI_Controller
{

  /**
   * Konstruktor
   *
   * Memuat model dan library yang dibutuhkan.
   */
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_penggunaan');
    $this->load->model('Model_tagihan');
    $this->load->library('session');
  }

  /**
   * Menampilkan rincian tagihan pelanggan berdasarkan bulan dan tahun.
   *
   * - Mengambil data penggunaan dari model `Model_penggunaan`.
   * - Jika tidak ada penggunaan, maka redirect ke halaman home.
   * - Mengambil tagihan dari model `Model_tagihan` berdasarkan ID penggunaan.
   *
   * @param int $bulan Bulan tagihan (format 2 digit, misalnya '07')
   * @param int $tahun Tahun tagihan (misalnya '2025')
   * @return void
   */
  public function index($bulan, $tahun)
  {
    $id_pelanggan = $this->session->userdata('id_pelanggan');

    // Ambil data penggunaan pelanggan pada bulan dan tahun tertentu
    $penggunaan = $this->Model_penggunaan->get_by_bulan_tahun($id_pelanggan, $bulan, $tahun);

    if (!$penggunaan) {
      redirect('home');
      return;
    }

    // Ambil data tagihan berdasarkan ID penggunaan
    $tagihan = $this->Model_tagihan->get_by_penggunaan($penggunaan['id_penggunaan']);

    $data = [
      'penggunaan' => $penggunaan,
      'tagihan'    => $tagihan,
      'bulan'      => $bulan,
      'tahun'      => $tahun,
      'title'      => 'Tagihan'
    ];

    $this->load->view('templates/header', $data);
    $this->load->view('tagihan/index', $data);
    $this->load->view('templates/footer');
  }
}