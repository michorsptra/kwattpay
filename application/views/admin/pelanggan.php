<div class="container my-5">
  <h3 class="fw-bold text-center mb-4">Data Pelanggan</h3>

  <a href="<?= base_url('admin/tambah_pelanggan') ?>" class="btn btn-success mb-3">+ Tambah Pelanggan</a>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead class="table-light">
        <tr>
          <th>No</th>
          <th>Username</th>
          <th>Nomor KWH</th>
          <th>Nama</th>
          <th>Alamat</th>
          <th>Daya</th>
          <th>Tarif/Kwh</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1;
        foreach ($pelanggan as $p): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $p['username'] ?></td>
          <td><?= $p['nomor_kwh'] ?></td>
          <td><?= $p['nama_pelanggan'] ?></td>
          <td><?= $p['alamat'] ?></td>
          <td><?= $p['daya'] ?> VA</td>
          <td>Rp <?= number_format($p['tarifperkwh'], 0, ',', '.') ?></td>
          <td>
            <a href="<?= base_url('admin/edit_pelanggan/' . $p['id_pelanggan']) ?>"
              class="btn btn-warning btn-sm">Edit</a>
            <a href="<?= base_url('admin/hapus_pelanggan/' . $p['id_pelanggan']) ?>" class="btn btn-danger btn-sm"
              onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>