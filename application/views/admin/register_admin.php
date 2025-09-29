<div class="container d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 56px);">
  <div class="col-md-6">
    <div class="card shadow border-0">
      <div class="card-body p-4">
        <h3 class="mb-4 text-center fw-bold fs-2">Registrasi Admin</h3>

        <?php if ($this->session->flashdata('error')): ?>
        <div class=" alert alert-danger"><?= $this->session->flashdata('error') ?>
        </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('admin/register_admin') ?>">
          <div class="mb-3">
            <label class="form-label fw-bold">Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Nama Admin</label>
            <input type="text" name="nama_admin" class="form-control" required>
          </div>

          <div class="mb-4">
            <label class="form-label fw-bold">Level</label>
            <select name="id_level" class="form-select" required>
              <option value="">-- Pilih Level --</option>
              <?php foreach ($level as $l): ?>
              <option value="<?= $l['id_level'] ?>"><?= $l['nama_level'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <button type="submit" class="btn btn-primary w-100">Daftar Admin</button>
        </form>
      </div>
    </div>
  </div>
</div>