<div class="container my-5">
  <h3 class="text-center fw-bold mb-4">Data Tarif Listrik</h3>

  <a href="<?= base_url('admin/tambah_tarif') ?>" class="btn btn-success mb-3">+ Tambah Tarif</a>

  <table class="table table-bordered text-center">
    <thead class="table-light">
      <tr>
        <th>No</th>
        <th>Daya (VA)</th>
        <th>Tarif per kWh</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1;
      foreach ($tarif as $t): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $t['daya'] ?> VA</td>
        <td>Rp <?= number_format($t['tarifperkwh'], 0, ',', '.') ?></td>
        <td>
          <a href="<?= base_url('admin/edit_tarif/' . $t['id_tarif']) ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="<?= base_url('admin/hapus_tarif/' . $t['id_tarif']) ?>" class="btn btn-danger btn-sm"
            onclick="return confirm('Yakin ingin menghapus tarif ini?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>