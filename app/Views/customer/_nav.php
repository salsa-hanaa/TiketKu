<?php $p = uri_string(); $a = static fn ($s) => str_starts_with($p, $s) ? 'active' : ''; ?>
<ul class="nav nav-pills gap-1 mb-4 flex-nowrap overflow-auto">
  <li class="nav-item"><a class="nav-link <?= $a('customer/dashboard') ?>" href="<?= base_url('customer/dashboard') ?>"><i class="bi bi-house"></i> Dashboard</a></li>
  <li class="nav-item"><a class="nav-link <?= $a('customer/tickets') ?>" href="<?= base_url('customer/tickets') ?>"><i class="bi bi-qr-code"></i> Tiket Saya</a></li>
  <li class="nav-item"><a class="nav-link <?= $a('customer/bookings') . $a('customer/payments') ?>" href="<?= base_url('customer/bookings') ?>"><i class="bi bi-receipt"></i> Pesanan</a></li>
  <li class="nav-item"><a class="nav-link <?= $a('customer/profile') ?>" href="<?= base_url('customer/profile') ?>"><i class="bi bi-person"></i> Profil</a></li>
</ul>
