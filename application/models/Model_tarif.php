<?php

/**
 * Model_tarif
 *
 * Model ini menangani semua operasi database terkait tabel `tarif`.
 */
class Model_tarif extends CI_Model
{
  /**
   * Mengambil semua data dari tabel `tarif`.
   *
   * @return array Daftar semua data tarif.
   */
  public function get_all()
  {
    return $this->db->get('tarif')->result_array();
  }

  /**
   * Mengambil data tarif berdasarkan ID.
   *
   * @param int $id ID dari tarif.
   * @return array|null Data tarif jika ditemukan, null jika tidak.
   */
  public function get_by_id($id)
  {
    return $this->db->get_where('tarif', ['id_tarif' => $id])->row_array();
  }

  /**
   * Menambahkan data baru ke dalam tabel `tarif`.
   *
   * @param array $data Data yang akan dimasukkan (daya, tarifperkwh).
   * @return bool True jika berhasil, false jika gagal.
   */
  public function insert($data)
  {
    return $this->db->insert('tarif', $data);
  }

  /**
   * Memperbarui data tarif berdasarkan ID.
   *
   * @param int $id ID dari tarif yang ingin diperbarui.
   * @param array $data Data baru untuk tarif.
   * @return bool True jika berhasil diperbarui, false jika gagal.
   */
  public function update($id, $data)
  {
    $this->db->where('id_tarif', $id);
    return $this->db->update('tarif', $data);
  }

  /**
   * Menghapus data tarif berdasarkan ID.
   *
   * @param int $id ID dari tarif yang ingin dihapus.
   * @return bool True jika berhasil dihapus, false jika gagal.
   */
  public function delete($id)
  {
    $this->db->where('id_tarif', $id);
    return $this->db->delete('tarif');
  }
}