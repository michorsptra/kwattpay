<div class="container my-5">
  <h3 class="text-center fw-bold mb-4">Pembayaran Tagihan</h3>

  <div class="card mx-auto w-50 shadow">
    <div class="card-body">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-5 fw-bold">Tanggal Pembayaran:</div>
        <div class="col-sm-7 text-end"><?= date('d-m-Y') ?></div>
      </div>

      <div class="row mb-2 align-items-center">
        <div class="col-sm-5 fw-bold">Bulan Tagihan:</div>
        <div class="col-sm-7 text-end"><?= bulan_indonesia($tagihan['bulan']) ?></div>
      </div>

      <div class="row mb-2 align-items-center">
        <div class="col-sm-5 fw-bold">Tahun Tagihan:</div>
        <div class="col-sm-7 text-end"><?= $tagihan['tahun'] ?></div>
      </div>

      <div class="row mb-2 align-items-center">
        <div class="col-sm-5 fw-bold">Jumlah Meter:</div>
        <div class="col-sm-7 text-end"><?= $tagihan['jumlah_meter'] ?> kWh</div>
      </div>

      <div class="row mb-2 align-items-center">
        <div class="col-sm-5 fw-bold">Tarif / kWh:</div>
        <div class="col-sm-7 text-end">Rp <?= number_format($tarif_perkwh, 0, ',', '.') ?></div>
      </div>

      <div class="row mb-2 align-items-center">
        <div class="col-sm-5 fw-bold">Tagihan:</div>
        <div class="col-sm-7 text-end">Rp <?= number_format($jumlah_tagihan, 0, ',', '.') ?></div>
      </div>

      <div class="row mb-2 align-items-center">
        <div class="col-sm-5 fw-bold">Biaya Admin:</div>
        <div class="col-sm-7 text-end">Rp <?= number_format($biaya_admin, 0, ',', '.') ?></div>
      </div>

      <hr>

      <div class="row mb-2 align-items-center">
        <div class="col-sm-5 fw-bold">Total Bayar:</div>
        <div class="col-sm-7 text-end fw-bold text-success">Rp <?= number_format($total_bayar, 0, ',', '.') ?></div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <form action="<?= base_url('pembayaran/proses') ?>" method="post">
      <input type="hidden" name="id_tagihan" value="<?= $tagihan['id_tagihan'] ?>">
      <input type="hidden" name="id_pelanggan" value="<?= $id_pelanggan ?>">
      <input type="hidden" name="biaya_admin" value="<?= $biaya_admin ?>">
      <input type="hidden" name="total_bayar" value="<?= $total_bayar ?>">
      <button type="submit" class="btn btn-success">Bayar Sekarang</button>
    </form>
  </div>
</div>