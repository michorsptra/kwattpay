<?php

/**
 * Model_tagihan
 *
 * Model untuk menangani operasi database yang berhubungan dengan tabel `tagihan`.
 */
class Model_tagihan extends CI_Model
{
  /**
   * Mengambil data tagihan berdasarkan ID penggunaan.
   *
   * @param int $id_penggunaan ID dari penggunaan listrik.
   * @return array|null Data tagihan jika ditemukan, null jika tidak.
   */
  public function get_by_penggunaan($id_penggunaan)
  {
    return $this->db->get_where('tagihan', [
      'id_penggunaan' => $id_penggunaan
    ])->row_array();
  }

  /**
   * Mengambil data tagihan berdasarkan ID tagihan.
   *
   * @param int $id_tagihan ID dari tagihan.
   * @return array|null Data tagihan jika ditemukan, null jika tidak.
   */
  public function get_by_id($id_tagihan)
  {
    return $this->db->get_where('tagihan', ['id_tagihan' => $id_tagihan])->row_array();
  }

  /**
   * Memperbarui status dari tagihan tertentu.
   *
   * @param int $id_tagihan ID dari tagihan.
   * @param string $status Status baru untuk tagihan (misal: 'sudah bayar', 'belum bayar').
   * @return bool True jika berhasil diperbarui, false jika gagal.
   */
  public function update_status($id_tagihan, $status)
  {
    $this->db->where('id_tagihan', $id_tagihan);
    return $this->db->update('tagihan', ['status' => $status]);
  }

  /**
   * Mengambil seluruh data tagihan lengkap dengan informasi pelanggan dan penggunaan.
   *
   * @return array List data tagihan beserta username pelanggan, meter awal dan akhir, serta tarif per kWh.
   */
  public function get_all_with_detail()
  {
    $this->db->select('t.*, p.username, g.meter_awal, g.meter_akhir, tr.tarifperkwh');
    $this->db->from('tagihan t');
    $this->db->join('penggunaan g', 't.id_penggunaan = g.id_penggunaan');
    $this->db->join('pelanggan p', 'g.id_pelanggan = p.id_pelanggan');
    $this->db->join('tarif tr', 'p.id_tarif = tr.id_tarif', 'left');
    $this->db->order_by('t.tahun', 'DESC');
    $this->db->order_by('t.bulan', 'DESC');
    return $this->db->get()->result_array();
  }
}