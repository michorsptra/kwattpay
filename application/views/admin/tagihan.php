<div class="container my-5">
  <h3 class="text-center fw-bold mb-4">Data Tagihan Pelanggan</h3>

  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead class="table-light">
        <tr>
          <th>No</th>
          <th>Username</th>
          <th>Bulan</th>
          <th>Tahun</th>
          <th>Meter Awal</th>
          <th>Meter Akhir</th>
          <th>Jumlah Meter</th>
          <th>Tarif / kWh</th>
          <th>Total Tagihan</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1;
        foreach ($tagihan as $t): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $t['username'] ?></td>
          <td><?= bulan_indonesia($t['bulan']) ?></td>
          <td><?= $t['tahun'] ?></td>
          <td><?= $t['meter_awal'] ?></td>
          <td><?= $t['meter_akhir'] ?></td>
          <td><?= $t['meter_akhir'] - $t['meter_awal'] ?> kWh</td>
          <td>Rp <?= number_format($t['tarifperkwh'], 0, ',', '.') ?></td>
          <td>Rp <?= number_format($t['jumlah_meter'] * $t['tarifperkwh'], 0, ',', '.') ?></td>
          <td>
            <?php if ($t['status'] === 'sudah bayar'): ?>
            <span class="badge bg-success">Sudah Bayar</span>
            <?php elseif ($t['status'] === 'belum bayar'): ?>
            <span class="badge bg-warning text-dark">Belum Bayar</span>
            <?php else: ?>
            <span class="badge bg-secondary">Tidak Diketahui</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>