<?php
$u    = current_user();
$path = trim(uri_string(), '/');
$is   = static fn (string $p) => str_starts_with($path, $p) ? 'active' : '';
?>
<!doctype html>
<html lang="id">
<head>
  <?= $this->include('partials/head') ?>
  <link href="<?= base_url('assets/vendor/datatables/dataTables.bootstrap5.min.css') ?>" rel="stylesheet">
  <?= $this->renderSection('head') ?>
</head>
<body>
<div class="admin-wrap">
  <aside class="sidebar p-3">
    <a class="brand d-block mb-3 px-2" href="<?= base_url('admin/dashboard') ?>"><i class="bi bi-ticket-perforated-fill text-accent"></i> TiketKu</a>
    <div class="small px-2 mb-2"><span class="badge text-bg-warning"><?= role_label($u['role']) ?></span></div>
    <nav class="nav flex-column gap-1">
      <a class="nav-link <?= $is('admin/dashboard') ?>" href="<?= base_url('admin/dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <?php if (has_role('admin', 'organizer')): ?>
        <div class="nav-heading">Acara & Tiket</div>
        <a class="nav-link <?= $is('admin/events') . $is('admin/tickets') ?>" href="<?= base_url('admin/events') ?>"><i class="bi bi-calendar-event"></i> Data Acara</a>
        <?php if (has_role('admin')): ?><a class="nav-link <?= $is('admin/categories') ?>" href="<?= base_url('admin/categories') ?>"><i class="bi bi-tags"></i> Kategori Acara</a><?php endif ?>
        <div class="nav-heading">Transaksi</div>
        <a class="nav-link <?= $is('admin/bookings') ?>" href="<?= base_url('admin/bookings') ?>"><i class="bi bi-cart-check"></i> Pemesanan</a>
        <a class="nav-link <?= $is('admin/payments') ?>" href="<?= base_url('admin/payments') ?>"><i class="bi bi-credit-card"></i> Pembayaran</a>
        <a class="nav-link <?= $is('admin/etickets') ?>" href="<?= base_url('admin/etickets') ?>"><i class="bi bi-ticket-detailed"></i> E-Ticket</a>
      <?php endif ?>
      <div class="nav-heading">Check-in</div>
      <a class="nav-link <?= $is('admin/checkin') ?>" href="<?= base_url('admin/checkin') ?>"><i class="bi bi-qr-code-scan"></i> Scan / Validasi QR</a>
      <?php if (has_role('admin', 'organizer')): ?>
        <div class="nav-heading">Laporan</div>
        <a class="nav-link <?= $is('admin/reports') ?>" href="<?= base_url('admin/reports') ?>"><i class="bi bi-bar-chart-line"></i> Laporan</a>
      <?php endif ?>
      <?php if (has_role('admin')): ?>
        <div class="nav-heading">Sistem</div>
        <a class="nav-link <?= $is('admin/users') ?>" href="<?= base_url('admin/users') ?>"><i class="bi bi-people"></i> Pengguna</a>
        <a class="nav-link <?= $is('admin/activity-logs') ?>" href="<?= base_url('admin/activity-logs') ?>"><i class="bi bi-journal-text"></i> Log Aktivitas</a>
        <a class="nav-link <?= $is('admin/payment-logs') ?>" href="<?= base_url('admin/payment-logs') ?>"><i class="bi bi-shield-check"></i> Log Callback</a>
        <a class="nav-link <?= $is('admin/settings') ?>" href="<?= base_url('admin/settings') ?>"><i class="bi bi-sliders"></i> Pengaturan</a>
      <?php endif ?>
      <div class="nav-heading">Lainnya</div>
      <a class="nav-link" href="<?= base_url('/') ?>" target="_blank"><i class="bi bi-globe"></i> Lihat Situs</a>
    </nav>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar px-3 px-lg-4 py-2 d-flex align-items-center gap-2">
      <button class="btn btn-light d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
      <h1 class="h5 mb-0 fw-bold text-truncate"><?= esc($title ?? '') ?></h1>
      <div class="ms-auto dropdown">
        <a class="btn btn-light border dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> <span class="d-none d-sm-inline"><?= esc($u['name']) ?></span></a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?= base_url('admin/profile') ?>"><i class="bi bi-person"></i> Profil</a></li>
          <li><a class="dropdown-item" href="<?= base_url('customer/dashboard') ?>"><i class="bi bi-bag"></i> Mode Customer</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><form action="<?= base_url('logout') ?>" method="post"><?= csrf_field() ?><button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button></form></li>
        </ul>
      </div>
    </header>
    <div class="p-3 p-lg-4">
      <?= $this->include('partials/flash') ?>
      <?= $this->renderSection('content') ?>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/datatables/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/datatables/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
