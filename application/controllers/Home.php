<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Home
 * Menangani tampilan halaman beranda utama KwattPay.
 */
class Home extends CI_Controller
{

  /**
   * Konstruktor
   * Digunakan untuk inisialisasi jika diperlukan.
   */
  public function __construct()
  {
    parent::__construct();
  }

  /**
   * Menampilkan halaman utama (home/index).
   * Mengatur judul halaman dan memuat header, konten utama, dan footer.
   *
   * @return void
   */
  public function index()
  {
    $data['title'] = 'Home';
    $this->load->view('templates/header', $data);
    $this->load->view('home/index');
    $this->load->view('templates/footer');
  }
}