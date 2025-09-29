<div class="container my-5">
  <h3 class="text-center fw-bold mb-4"><?= isset($tarif) ? 'Edit' : 'Tambah' ?> Tarif</h3>

  <form method="post" class="w-50 mx-auto">
    <div class="mb-3">
      <label class="form-label fw-bold">Daya (VA)</label>
      <input type="number" name="daya" class="form-control" required value="<?= isset($tarif) ? $tarif['daya'] : '' ?>">
    </div>

    <div class="mb-4">
      <label class="form-label fw-bold">Tarif per kWh (Rp)</label>
      <input type="number" name="tarifperkwh" class="form-control" required
        value="<?= isset($tarif) ? $tarif['tarifperkwh'] : '' ?>">
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-primary"><?= isset($tarif) ? 'Update' : 'Simpan' ?></button>
    </div>
  </form>
</div>