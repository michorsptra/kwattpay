<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>KwattPay<?= isset($title) ? ' - ' . $title : '' ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Audiowide&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

  <style>
  body {
    font-family: "Inter", sans-serif;
  }

  .logo-font {
    font-family: 'Audiowide', cursive;
  }

  .footer_list {
    a.text-white:hover {
      text-decoration: underline !important;
    }
  }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color: #386CAF;">
    <div class="container-fluid">
      <a class="navbar-brand logo-font" href="<?= base_url('home') ?>">KwattPay</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php
          $logged_in      = $this->session->userdata('logged_in');
          $is_admin       = $this->session->userdata('id_level') == 1;
          $is_pelanggan   = $this->session->userdata('id_pelanggan') !== null;
          ?>

          <?php if ($logged_in && $is_admin): ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/pelanggan') ?>">Data Pelanggan</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/tarif') ?>">Data Tarif</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/tagihan') ?>">Data Tagihan</a></li>

          <?php elseif ($logged_in && $is_pelanggan): ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('penggunaan/index') ?>">Tagihan Listrik</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('pembayaran/riwayat') ?>">Riwayat Pembayaran</a>
          </li>

          <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('penggunaan/index') ?>">Tagihan Listrik</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('pembayaran/riwayat') ?>">Riwayat Pembayaran</a>
          </li>
          <?php endif; ?>

        </ul>

        <ul class="navbar-nav">
          <?php if ($logged_in): ?>
          <li class="nav-item d-flex align-items-center">
            <a class="nav-link" href="<?= $is_admin ? base_url('home') : base_url('pelanggan') ?>">
              <i class="fas fa-user-circle fa-lg me-2"></i>
              <?= $this->session->userdata('username') ?>
            </a>
            <a class="nav-link" href="<?= base_url('auth/logout') ?>">Logout</a>
          </li>
          <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('login') ?>">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('register') ?>">Register</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container">