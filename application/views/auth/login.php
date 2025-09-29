<div class="container d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 56px);">
  <div class="col-md-6">
    <div class="card shadow border-0">
      <div class="card-body p-4">
        <h3 class="mb-4 text-center fw-bold fs-2">Login KwattPay</h3>

        <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
          <?= $this->session->flashdata('error') ?>
        </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
          <?= $this->session->flashdata('success') ?>
        </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/login') ?>" method="post">
          <div class="mb-3">
            <label for="username" class="form-label fw-bold">Username</label>
            <input type="text" class="form-control" name="username" required>
          </div>

          <div class="mb-4">
            <label for="password" class="form-label fw-bold">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>

          <button type="submit" class="btn w-100" style="background-color: #386CAF; color: #fff;">
            Login
          </button>
        </form>

        <p class="text-center mt-3">
          Belum punya akun? <a href="<?= base_url('register') ?>" class="text-decoration-none fw-bold">Daftar di
            sini</a>
        </p>
      </div>
    </div>
  </div>
</div>