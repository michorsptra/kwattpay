<div class="container d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 56px);">
  <div class="col-md-6">
    <div class="card shadow border-0">
      <div class="card-body p-4">
        <h3 class="mb-4 text-center fw-bold fs-2">Daftar KwattPay</h3>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
          <?= $this->session->flashdata('error') ?>
        </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/register') ?>" method="post">
          <div class="mb-3">
            <label for="nama_pelanggan" class="form-label fw-bold">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama_pelanggan">
          </div>

          <div class="mb-3">
            <label for="username" class="form-label fw-bold">Username</label>
            <input type="text" class="form-control" name="username">
          </div>

          <div class="mb-4">
            <label for="password" class="form-label fw-bold">Password</label>
            <input type="password" class="form-control" name="password">
          </div>

          <button type="submit" class="btn w-100" style="background-color: #386CAF; color: #fff;">
            Daftar
          </button>
        </form>


        <p class="text-center mt-3">
          Sudah punya akun? <a href="<?= base_url('login') ?>" class="text-decoration-none fw-bold">Login di sini</a>
        </p>
      </div>
    </div>
  </div>
</div>