<div class="container my-5">
  <h3 class="fw-bold text-center mb-4"><?= isset($pelanggan) ? 'Edit' : 'Tambah' ?> Pelanggan</h3>

  <form method="post" class="w-75 mx-auto">
    <?php if (!isset($pelanggan)): ?>
    <div class="mb-3">
      <label class="form-label fw-bold">Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <?php endif; ?>

    <div class="mb-3">
      <label class="form-label fw-bold">Nomor KWH</label>
      <input type="text" name="nomor_kwh" class="form-control" required
        value="<?= isset($pelanggan) ? $pelanggan['nomor_kwh'] : '' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Nama Pelanggan</label>
      <input type="text" name="nama_pelanggan" class="form-control" required
        value="<?= isset($pelanggan) ? $pelanggan['nama_pelanggan'] : '' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label fw-bold">Alamat</label>
      <textarea name="alamat" class="form-control"
        required><?= isset($pelanggan) ? $pelanggan['alamat'] : '' ?></textarea>
    </div>

    <div class="mb-4">
      <label class="form-label fw-bold">Daya (Tarif)</label>
      <select name="id_tarif" class="form-select" required>
        <option value="">-- Pilih Daya --</option>
        <?php foreach ($tarif as $t): ?>
        <option value="<?= $t['id_tarif'] ?>"
          <?= isset($pelanggan) && $pelanggan['id_tarif'] == $t['id_tarif'] ? 'selected' : '' ?>>
          <?= $t['daya'] ?> VA (Rp <?= number_format($t['tarifperkwh'], 0, ',', '.') ?>/kWh)
        </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-primary"><?= isset($pelanggan) ? 'Update' : 'Simpan' ?></button>
    </div>
  </form>
</div>