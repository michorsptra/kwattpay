<div class="container my-5">
  <h3 class="mb-4 text-center fw-bold">Profil Pelanggan</h3>

  <?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
  <?php endif; ?>

  <?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
  <?php endif; ?>

  <form method="post" action="<?= base_url('pelanggan/update') ?>">
    <div class="mb-3">
      <label for="username" class="form-label fw-bold">Username</label>
      <input type="text" class="form-control" value="<?= $pelanggan['username'] ?>" disabled>
    </div>

    <div class="mb-3">
      <label for="nomor_kwh" class="form-label fw-bold">Nomor KWH</label>
      <input type="text" class="form-control" name="nomor_kwh" value="<?= $pelanggan['nomor_kwh'] ?>" pattern="\d{8}"
        minlength="8" maxlength="8" title="Nomor KWH harus terdiri dari 8 digit angka" required>
    </div>

    <div class="mb-3">
      <label for="nama_pelanggan" class="form-label fw-bold">Nama Pelanggan</label>
      <input type="text" class="form-control" name="nama_pelanggan" value="<?= $pelanggan['nama_pelanggan'] ?>">
    </div>

    <div class="mb-3">
      <label for="alamat" class="form-label fw-bold">Alamat</label>
      <textarea name="alamat" class="form-control"><?= $pelanggan['alamat'] ?></textarea>
    </div>

    <div class="mb-4">
      <label for="id_tarif" class="form-label fw-bold">Daya (KWH)</label>
      <select name="id_tarif" class="form-select">
        <option value="">Silakan pilih daya</option>
        <?php foreach ($tarif as $t): ?>
        <option value="<?= $t['id_tarif'] ?>" <?= $pelanggan['id_tarif'] == $t['id_tarif'] ? 'selected' : '' ?>>
          <?= $t['daya'] ?> VA (Rp <?= number_format($t['tarifperkwh'], 2, ',', '.') ?>/kWh)
        </option>
        <?php endforeach; ?>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
  </form>
</div>