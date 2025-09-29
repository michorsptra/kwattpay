</div>

<footer class="text-white" style="background-color: #386CAF;">
  <div class="container py-5">
    <div class="row">

      <div class="col-md-8 mb-3">
        <h5 class="mb-3">Menu</h5>
        <ul class="footer_list list-unstyled">
          <?php
          $logged_in = $this->session->userdata('logged_in');
          $level = $this->session->userdata('id_level');
          ?>

          <?php if ($logged_in && $level == 1): ?>
            <li class="mb-2"><a href="<?= base_url('admin/pelanggan') ?>" class="text-white text-decoration-none">Data
                Pelanggan</a></li>
            <li class="mb-2"><a href="<?= base_url('admin/tarif') ?>" class="text-white text-decoration-none">Data
                Tarif</a></li>
            <li><a href="<?= base_url('admin/tagihan') ?>" class="text-white text-decoration-none">Data
                Tagihan</a></li>
          <?php else: ?>
            <li class="mb-2"><a href="<?= base_url('tagihan/penggunaan') ?>"
                class="text-white text-decoration-none">Tagihan
                Listrik</a></li>
            <li><a href="<?= base_url('pembayaran/riwayat') ?>" class="text-white text-decoration-none">Riwayat
                Pembayaran</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div class="col-md-4">
        <h5 class="mb-3">Customer Service</h5>
        <p class="mb-2">
          <i class="fas fa-map-marker-alt me-2"></i>
          Jl. Listrik Indonesia No. 1, Jakarta, Indonesia
        </p>
        <p class="mb-2">
          <i class="fas fa-phone me-2"></i>
          021-1234-5678
        </p>
        <p class="mb-0">
          <i class="fas fa-envelope me-2"></i>
          support@kwattpay.com
        </p>
      </div>
    </div>
  </div>

  <hr class="border-top border-white m-0">
  <p class="text-center text-white py-3 mb-0" style="background-color: #386CAF;">
    © <?= date('Y') ?> KwattPay. All rights reserved.
  </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>