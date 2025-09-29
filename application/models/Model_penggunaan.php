<?php

/**
 * Model_penggunaan
 *
 * Model ini menangani operasi database terkait tabel `penggunaan`.
 */
class Model_penggunaan extends CI_Model
{
  /**
   * Menyisipkan data penggunaan listrik ke tabel `penggunaan`.
   *
   * @param array $data Data penggunaan yang akan dimasukkan.
   * @return bool True jika berhasil, false jika gagal.
   */
  public function insert($data)
  {
    return $this->db->insert('penggunaan', $data);
  }

  /**
   * Mengecek apakah data penggunaan sudah ada berdasarkan ID pelanggan, bulan, dan tahun.
   *
   * @param int $id_pelanggan ID pelanggan.
   * @param string $bulan Bulan penggunaan (format dua digit, misalnya '07').
   * @param string $tahun Tahun penggunaan (format empat digit).
   * @return array|null Data penggunaan jika ada, null jika tidak ditemukan.
   */
  public function cek_penggunaan($id_pelanggan, $bulan, $tahun)
  {
    return $this->db->get_where('penggunaan', [
      'id_pelanggan' => $id_pelanggan,
      'bulan' => $bulan,
      'tahun' => $tahun
    ])->row_array();
  }

  /**
   * Mengambil data penggunaan berdasarkan ID pelanggan, bulan, dan tahun.
   *
   * @param int $id_pelanggan ID pelanggan.
   * @param string $bulan Bulan penggunaan.
   * @param string $tahun Tahun penggunaan.
   * @return array|null Data penggunaan jika ditemukan, null jika tidak.
   */
  public function get_by_bulan_tahun($id_pelanggan, $bulan, $tahun)
  {
    return $this->db->get_where('penggunaan', [
      'id_pelanggan' => $id_pelanggan,
      'bulan' => $bulan,
      'tahun' => $tahun
    ])->row_array();
  }

  /**
   * Mengambil data penggunaan berdasarkan ID penggunaan.
   *
   * @param int $id_penggunaan ID penggunaan.
   * @return array|null Data penggunaan jika ditemukan, null jika tidak.
   */
  public function get_by_id($id_penggunaan)
  {
    return $this->db->get_where('penggunaan', ['id_penggunaan' => $id_penggunaan])->row_array();
  }
}