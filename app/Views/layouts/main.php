<!doctype html>
<html lang="id">
<head>
  <?= $this->include('partials/head') ?>
  <?= $this->renderSection('head') ?>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-tk sticky-top">
  <div class="container">
    <a class="navbar-brand brand" href="<?= base_url('/') ?>"><i class="bi bi-ticket-perforated-fill text-accent"></i> TiketKu<span class="dot">.</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('events') ?>">Jelajahi Acara</a></li>
        <?php if (current_user()): ?>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('customer/tickets') ?>">Tiket Saya</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= base_url('customer/bookings') ?>">Pesanan</a></li>
        <?php endif ?>
      </ul>
      <?php if ($u = current_user()): ?>
        <div class="dropdown">
          <a class="btn btn-light border dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> <?= esc(explode(' ', $u['name'])[0]) ?></a>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php if ($u['role'] !== 'customer'): ?><li><a class="dropdown-item" href="<?= base_url('admin/dashboard') ?>"><i class="bi bi-speedometer2"></i> Panel <?= role_label($u['role']) ?></a></li><li><hr class="dropdown-divider"></li><?php endif ?>
            <li><a class="dropdown-item" href="<?= base_url('customer/dashboard') ?>"><i class="bi bi-house"></i> Dashboard Saya</a></li>
            <li><a class="dropdown-item" href="<?= base_url('customer/tickets') ?>"><i class="bi bi-qr-code"></i> Tiket Saya</a></li>
            <li><a class="dropdown-item" href="<?= base_url('customer/bookings') ?>"><i class="bi bi-receipt"></i> Riwayat Pesanan</a></li>
            <li><a class="dropdown-item" href="<?= base_url('customer/profile') ?>"><i class="bi bi-gear"></i> Profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><form action="<?= base_url('logout') ?>" method="post"><?= csrf_field() ?><button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button></form></li>
          </ul>
        </div>
      <?php else: ?>
        <div class="d-flex gap-2">
          <a href="<?= base_url('login') ?>" class="btn btn-outline-primary">Masuk</a>
          <a href="<?= base_url('register') ?>" class="btn btn-primary">Daftar</a>
        </div>
      <?php endif ?>
    </div>
  </div>
</nav>

<?php if (empty($noContainerFlash)): ?><div class="container mt-3"><?= $this->include('partials/flash') ?></div><?php endif ?>

<main class="flex-grow-1"><?= $this->renderSection('content') ?></main>

<footer class="site-footer mt-5 py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5">
        <div class="brand text-white mb-2"><i class="bi bi-ticket-perforated-fill text-accent"></i> TiketKu</div>
        <p class="small mb-0">Platform pemesanan dan pengelolaan tiket digital yang mudah, aman, transparan, dan efisien.</p>
      </div>
      <div class="col-6 col-md-3">
        <h6 class="text-white">Jelajahi</h6>
        <ul class="list-unstyled small"><li><a href="<?= base_url('events') ?>">Semua Acara</a></li><li><a href="<?= base_url('events?date=week') ?>">Minggu Ini</a></li><li><a href="<?= base_url('events?sort=popular') ?>">Terpopuler</a></li></ul>
      </div>
      <div class="col-6 col-md-4">
        <h6 class="text-white">Bantuan</h6>
        <ul class="list-unstyled small"><li><i class="bi bi-envelope"></i> support@tiketin.test</li><li><i class="bi bi-whatsapp"></i> 0812-0000-0000</li></ul>
      </div>
    </div>
    <hr class="border-secondary"><div class="small">&copy; <?= date('Y') ?> TiketKu. Dibangun dengan CodeIgniter 4.</div>
  </div>
</footer>
<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
