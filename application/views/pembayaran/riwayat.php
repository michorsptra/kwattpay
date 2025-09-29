<div class="container my-5">
  <h3 class="text-center fw-bold mb-5">Riwayat Pembayaran Anda</h3>

  <?php if (empty($pembayaran)): ?>
  <div class="alert alert-info text-center">Belum ada riwayat pembayaran.</div>
  <?php else: ?>
  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead class="table-light">
        <tr>
          <th>No</th>
          <th>Tanggal Bayar</th>
          <th>Bulan</th>
          <th>Total Bayar</th>
          <th>Biaya Admin</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $no = 1;
          foreach ($pembayaran as $p):
          ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= date('d-m-Y', strtotime($p['tanggal_pembayaran'])) ?></td>
          <td><?= $p['bulan_bayar'] ?></td>
          <td>Rp <?= number_format($p['total_bayar'], 0, ',', '.') ?></td>
          <td>Rp <?= number_format($p['biaya_admin'], 0, ',', '.') ?></td>
          <td>
            <?php if ($p['status'] === 'sudah bayar'): ?>
            <span class="badge bg-success">Sudah Bayar</span>
            <?php elseif ($p['status'] === 'belum bayar'): ?>
            <span class="badge bg-warning text-dark">Belum Bayar</span>
            <?php else: ?>
            <span class="badge bg-secondary">Tidak Diketahui</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>

        <?php
          // Tambah baris kosong jika jumlah data < 5
          $sisa = 5 - count($pembayaran);
          for ($i = 0; $i < $sisa; $i++):
          ?>
        <tr>
          <td>&nbsp;</td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <?php endfor; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>