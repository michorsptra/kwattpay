<?php

/**
 * Model_pelanggan
 *
 * Model ini digunakan untuk mengelola data pelanggan dari tabel `pelanggan`.
 */
class Model_pelanggan extends CI_Model
{
  /**
   * Mengambil data pelanggan berdasarkan ID.
   *
   * @param int $id ID pelanggan.
   * @return array|null Data pelanggan atau null jika tidak ditemukan.
   */
  public function get_by_id($id)
  {
    return $this->db->get_where('pelanggan', ['id_pelanggan' => $id])->row_array();
  }

  /**
   * Mengupdate data pelanggan berdasarkan ID.
   *
   * @param int   $id   ID pelanggan.
   * @param array $data Data yang akan diupdate.
   * @return bool True jika berhasil, false jika gagal.
   */
  public function update($id, $data)
  {
    $this->db->where('id_pelanggan', $id);
    return $this->db->update('pelanggan', $data);
  }

  /**
   * Mengambil data tarif berdasarkan ID tarif.
   *
   * @param int $id_tarif ID tarif.
   * @return array|null Data tarif atau null jika tidak ditemukan.
   */
  public function get_tarif_by_id($id_tarif)
  {
    return $this->db->get_where('tarif', ['id_tarif' => $id_tarif])->row_array();
  }

  /**
   * Mengambil semua data pelanggan beserta informasi tarif.
   *
   * @return array Daftar pelanggan dan tarif terkait.
   */
  public function get_all_with_tarif()
  {
    $this->db->select('p.*, t.daya, t.tarifperkwh');
    $this->db->from('pelanggan p');
    $this->db->join('tarif t', 'p.id_tarif = t.id_tarif', 'left');
    return $this->db->get()->result_array();
  }

  /**
   * Menyimpan data pelanggan baru ke dalam tabel.
   *
   * @param array $data Data pelanggan yang akan disimpan.
   * @return bool True jika berhasil, false jika gagal.
   */
  public function insert($data)
  {
    return $this->db->insert('pelanggan', $data);
  }

  /**
   * Menghapus data pelanggan berdasarkan ID.
   *
   * @param int $id ID pelanggan.
   * @return bool True jika berhasil, false jika gagal.
   */
  public function delete($id)
  {
    $this->db->where('id_pelanggan', $id);
    return $this->db->delete('pelanggan');
  }
}