<div class="container my-5">
  <h3 class="text-center fw-bold mb-4">Rincian Tagihan</h3>

  <div class="card mx-auto w-50 shadow">
    <div class="card-body">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-4 fw-bold py-1">Bulan:</div>
        <div class="col-sm-8 text-end py-1"><?= bulan_indonesia($bulan) ?></div>
      </div>

      <div class="row mb-2 align-items-center">
        <div class="col-sm-4 fw-bold py-1">Tahun:</div>
        <div class="col-sm-8 text-end py-1"><?= $tahun ?></div>
      </div>

      <div class="row mb-2 align-items-center">
        <div class="col-sm-4 fw-bold py-1">Jumlah Meter:</div>
        <div class="col-sm-8 text-end py-1"><?= $penggunaan['meter_akhir'] - $penggunaan['meter_awal'] ?> kWh</div>
      </div>

      <?php if ($tagihan): ?>
      <div class="row mb-2 align-items-center">
        <div class="col-sm-4 fw-bold py-1">Status:</div>
        <div class="col-sm-8 text-end py-1">
          <?php if ($tagihan['status'] === 'belum bayar'): ?>
          <span class="badge bg-danger">Belum Dibayar</span>
          <?php else: ?>
          <span class="badge bg-success">Sudah Dibayar</span>
          <?php endif; ?>
        </div>
      </div>
      <?php else: ?>
      <div class="alert alert-warning mt-3">Tagihan belum dibuat. Silakan tunggu beberapa saat.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Tombol aksi -->
  <div class="text-center mt-4">
    <?php if ($tagihan): ?>
    <?php if ($tagihan['status'] === 'belum bayar'): ?>
    <a href="<?= base_url('pembayaran/index/' . $tagihan['id_tagihan']) ?>" class="btn btn-primary">Bayar Sekarang</a>
    <?php else: ?>
    <a href="<?= base_url('home') ?>" class="btn btn-success">Kembali ke Home</a>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</div>