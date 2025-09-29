<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Pembayaran
 *
 * Mengelola proses pembayaran tagihan listrik pelanggan,
 * termasuk perhitungan tagihan, penyimpanan pembayaran,
 * riwayat, dan tampilan sukses.
 */
class Pembayaran extends CI_Controller
{

  /**
   * Konstruktor
   *
   * Meload model dan library yang dibutuhkan untuk pembayaran.
   */
  public function __construct()
  {
    parent::__construct();
    $this->load->model('Model_tagihan');
    $this->load->model('Model_pembayaran');
    $this->load->model('Model_penggunaan');
    $this->load->model('Model_pelanggan');
    $this->load->library('session');
  }

  /**
   * Menampilkan halaman pembayaran dengan rincian tagihan.
   *
   * @param int $id_tagihan ID tagihan yang akan dibayar.
   * @return void
   */
  public function index($id_tagihan)
  {
    $tagihan = $this->Model_tagihan->get_by_id($id_tagihan);
    $penggunaan = $this->Model_penggunaan->get_by_id($tagihan['id_penggunaan']);
    $pelanggan = $this->Model_pelanggan->get_by_id($tagihan['id_pelanggan']);
    $tarif = $this->Model_pelanggan->get_tarif_by_id($pelanggan['id_tarif']);

    $jumlah_meter = $penggunaan['meter_akhir'] - $penggunaan['meter_awal'];
    $jumlah_tagihan = $jumlah_meter * $tarif['tarifperkwh'];
    $biaya_admin = 2500;
    $total_bayar = $jumlah_tagihan + $biaya_admin;

    $data = [
      'tagihan'        => $tagihan,
      'jumlah_tagihan' => $jumlah_tagihan,
      'biaya_admin'    => $biaya_admin,
      'total_bayar'    => $total_bayar,
      'id_pelanggan'   => $tagihan['id_pelanggan'],
      'tarif_perkwh'   => $tarif['tarifperkwh']
    ];
    $data['title'] = 'Pembayaran';

    $this->load->view('templates/header', $data);
    $this->load->view('pembayaran/index', $data);
    $this->load->view('templates/footer');
  }

  /**
   * Memproses pembayaran dan menyimpan ke database.
   *
   * Juga mengubah status tagihan menjadi 'sudah bayar' dan
   * menampilkan halaman sukses.
   *
   * @return void
   */
  public function proses()
  {
    $this->load->helper('string');

    $data = [
      'id_tagihan'         => $this->input->post('id_tagihan'),
      'id_pelanggan'       => $this->input->post('id_pelanggan'),
      'tanggal_pembayaran' => date('Y-m-d'),
      'bulan_bayar'        => date('F'),
      'biaya_admin'        => $this->input->post('biaya_admin'),
      'total_bayar'        => $this->input->post('total_bayar'),
      'id_user'            => $this->session->userdata('id_user')
    ];

    $this->Model_pembayaran->insert($data);
    $this->Model_tagihan->update_status($data['id_tagihan'], 'sudah bayar');

    $this->session->set_flashdata('success', 'Pembayaran berhasil disimpan.');
    redirect('pembayaran/sukses');
  }

  /**
   * Menampilkan riwayat pembayaran milik pelanggan yang sedang login.
   *
   * @return void
   */
  public function riwayat()
  {
    if (!$this->session->userdata('logged_in')) {
      $this->session->set_flashdata('error', 'Silakan login terlebih dahulu untuk melihat riwayat pembayaran Anda.');
      redirect('login');
    }

    $id_pelanggan = $this->session->userdata('id_pelanggan');
    $data['title'] = 'Riwayat Pembayaran';
    $data['pembayaran'] = $this->Model_pembayaran->get_by_pelanggan($id_pelanggan);

    $this->load->view('templates/header', $data);
    $this->load->view('pembayaran/riwayat', $data);
    $this->load->view('templates/footer');
  }

  /**
   * Menampilkan halaman sukses setelah pembayaran berhasil.
   *
   * @return void
   */
  public function sukses()
  {
    if (!$this->session->userdata('logged_in')) {
      redirect('login');
    }

    $data['title'] = 'Pembayaran Berhasil';
    $this->load->view('templates/header', $data);
    $this->load->view('pembayaran/sukses');
    $this->load->view('templates/footer');
  }
}