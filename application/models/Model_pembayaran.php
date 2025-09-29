<?php

/**
 * Model_pembayaran
 *
 * Model ini digunakan untuk mengelola data pembayaran dari tabel `pembayaran`.
 */
class Model_pembayaran extends CI_Model
{
  /**
   * Menyimpan data pembayaran ke dalam tabel `pembayaran`.
   *
   * @param array $data Data pembayaran yang akan disimpan.
   * @return bool True jika berhasil, false jika gagal.
   */
  public function insert($data)
  {
    return $this->db->insert('pembayaran', $data);
  }

  /**
   * Mengambil riwayat pembayaran berdasarkan ID pelanggan.
   * Data juga mencakup status tagihan dari tabel `tagihan`.
   *
   * @param int $id_pelanggan ID pelanggan.
   * @return array Daftar riwayat pembayaran dengan status tagihan.
   */
  public function get_by_pelanggan($id_pelanggan)
  {
    $this->db->select('p.*, t.status');
    $this->db->from('pembayaran p');
    $this->db->join('tagihan t', 't.id_tagihan = p.id_tagihan');
    $this->db->where('p.id_pelanggan', $id_pelanggan);
    $this->db->order_by('p.tanggal_pembayaran', 'DESC');
    return $this->db->get()->result_array();
  }
}