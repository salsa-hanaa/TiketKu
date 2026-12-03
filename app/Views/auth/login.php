<?= $this->extend('auth/_layout') ?>
<?= $this->section('form') ?>
<h1 class="h4 fw-bold mb-1">Masuk ke TiketKu</h1>
<p class="text-secondary mb-4">Gunakan email dan password Anda.</p>
<form action="<?= base_url('auth/login') ?>" method="post" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required autofocus></div>
  <div class="mb-2"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
  <div class="text-end mb-3"><a href="<?= base_url('forgot-password') ?>" class="small">Lupa password?</a></div>
  <button class="btn btn-primary w-100 py-2">Masuk</button>
</form>
<p class="text-center mt-4 mb-0 small">Belum punya akun? <a href="<?= base_url('register') ?>">Daftar sekarang</a></p>
<?php if (ENVIRONMENT === 'development'): ?>
<div class="alert alert-info small mt-4 mb-0"><b>Akun demo</b> (password: <code>password123</code>)<br>admin@tiketin.test · organizer@tiketin.test · officer@tiketin.test · customer@tiketin.test</div>
<?php endif ?>
<?= $this->endSection() ?>
