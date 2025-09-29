<?php

/**
 * Model_level
 *
 * Model ini digunakan untuk mengelola data level user dari tabel `level`.
 */
class Model_level extends CI_Model
{
  /**
   * Mengambil semua data level dari tabel `level`.
   *
   * @return array Array berisi semua data level.
   */
  public function get_all()
  {
    return $this->db->get('level')->result_array();
  }
}