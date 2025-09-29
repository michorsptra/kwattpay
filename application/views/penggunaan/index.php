<div class="container my-5">

  <?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger text-center w-75 mx-auto">
    <?= $this->session->flashdata('error') ?>
  </div>
  <?php endif; ?>

  <?php if ($incomplete): ?>
  <div class="container d-flex flex-column justify-content-center align-items-center pt-3" style="height: 360px">
    <div class="alert alert-warning text-center w-75 mx-auto">
      <p class="mb-0 fs-5 fw-bold">Silakan lengkapi data profil Anda terlebih dahulu sebelum mengisi penggunaan
        listrik.</p>
    </div>
    <div class="w-75 text-end mt-2">
      <a href="<?= base_url('pelanggan') ?>" class="btn btn-primary">Lengkapi Data Profil</a>
    </div>
  </div>
  <?php else: ?>
  <h3 class="text-center fw-bold mb-4">Input Penggunaan Listrik</h3>

  <form method="post" action="<?= base_url('penggunaan/simpan') ?>" class="w-75 mx-auto">
    <div class="mb-3">
      <label class="form-label fw-bold">Nomor KWH</label>
      <input type="text" class="form-control" value="<?= $pelanggan['nomor_kwh'] ?>" disabled>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Bulan</label>
      <input type="text" class="form-control" value="<?= bulan_indonesia($bulan) ?>" disabled>
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Tahun</label>
      <input type="text" class="form-control" value="<?= $tahun ?>" disabled>
    </div>

    <div class="mb-3">
      <label for="meter_awal" class="form-label fw-bold">Meter Awal</label>
      <input type="number" class="form-control" name="meter_awal">
    </div>

    <div class="mb-4">
      <label for="meter_akhir" class="form-label fw-bold">Meter Akhir</label>
      <input type="number" class="form-control" name="meter_akhir">
    </div>

    <div class="d-flex justify-content-center">
      <button type="submit" class="btn btn-success w-25">Lihat Tagihan</button>
    </div>
  </form>
  <?php endif; ?>
</div>